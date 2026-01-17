<?php
include_once("../include/config.php");

$draw   = $_POST['draw'] ?? 1;
$start  = $_POST['start'] ?? 0;
$length = $_POST['length'] ?? 10;

$current_session = "2025-26"; 
$month_list = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];

// --- Get filters ---
$selected_month = $_POST['selected_month'] ?? 'Mar';  
$class_id       = $_POST['class_id'] ?? '';           
$searchValue    = $_POST['search']['value'] ?? '';

// --- Months filter (Apr → selected_month) ---
$endIndex = array_search($selected_month, $month_list);
if ($endIndex === false) {
    $endIndex = count($month_list) - 1;
}
$filtered_months = array_slice($month_list, 0, $endIndex + 1);

// --- Build WHERE clause ---
$whereParts = [];
if (!empty($class_id)) {
    $whereParts[] = "ms.class = '".mysqli_real_escape_string($conn, $class_id)."'";
}
if (!empty($searchValue)) {
    $searchValue = mysqli_real_escape_string($conn, $searchValue);
    $whereParts[] = "(ms.admission_no LIKE '%$searchValue%' 
                     OR ms.student_name LIKE '%$searchValue%')";
}
$where = "";
if (count($whereParts) > 0) {
    $where = "WHERE " . implode(" AND ", $whereParts);
}

// --- Count students ---
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM master_student_details ms $where");
$totalRecords = mysqli_fetch_assoc($totalQuery)['total'] ?? 0;

// --- Fetch students ---
$sql = "SELECT ms.student_id, ms.admission_no, ms.student_name, ms.adm_cate, ms.class, ms.route_id, ms.f_contact_no
        FROM master_student_details ms
        $where
        LIMIT $start, $length";
$query = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $student_id   = $row['student_id'];
    $admission_no = $row['admission_no'];
    $category_id  = $row['adm_cate'];
    $class_id     = $row['class'];
    $route_id     = $row['route_id'] ?? null;

    $total_due = 0;
    $month_rows = "";

    // --- Fetch Fee Heads ---
    $fee_heads = [];
    $fee_sql = "SELECT DISTINCT fh.fee_head_group_id, fh.fee_head, fpc.fee_value, fh.frequency, fh.month
                FROM master_fee_head_group fh
                INNER JOIN fee_plan_config fpc ON fpc.fee_head_id = fh.fee_head_group_id
                WHERE fpc.category_id='$category_id' AND fpc.class_id='$class_id'";
    $fee_q = mysqli_query($conn, $fee_sql);
    while ($f = mysqli_fetch_assoc($fee_q)) {
        $months_allowed = [];
        if (!empty($f['month'])) {
            foreach (explode(',', $f['month']) as $mm) {
                $mm = trim($mm);
                if (in_array($mm, $month_list)) {
                    $months_allowed[] = $mm;
                }
            }
        }
        $f['months_allowed'] = $months_allowed;
        $fee_heads[] = $f;
    }

    // --- Transport Fee (if any) ---
    $transport_fee = null;
    if (!empty($route_id)) {
        $route_sql = "SELECT r.route_name, rfp.frequency, rfp.months, rfp.fee_value
                      FROM route_fee_plan rfp
                      JOIN routes r ON r.route_id = rfp.route_id
                      WHERE rfp.route_id = '".mysqli_real_escape_string($conn,$route_id)."'
                      LIMIT 1";
        $route_res = mysqli_query($conn, $route_sql);
        if ($route_res && mysqli_num_rows($route_res) > 0) {
            $transport_fee = mysqli_fetch_assoc($route_res);
            $transport_fee['months_allowed'] = [];
            if (!empty($transport_fee['months'])) {
                foreach (explode(",", $transport_fee['months']) as $mm) {
                    $mm = trim($mm);
                    if (in_array($mm, $month_list)) {
                        $transport_fee['months_allowed'][] = $mm;
                    }
                }
            }
        }
    }

    // --- Month loop ---
    foreach ($filtered_months as $m) {
        $month_due_heads = [];
        $month_total_due = 0;

        // Tuition/academic fee heads
        foreach ($fee_heads as $f) {
            $fee_head       = $f['fee_head'];
            $fee_value      = $f['fee_value'];
            $frequency      = strtolower($f['frequency']);
            $months_allowed = $f['months_allowed'];

            $apply = false;
            if (!empty($months_allowed)) {
                if (in_array($m, $months_allowed)) $apply = true;
            } else {
                if ($frequency == "monthly") $apply = true;
                elseif ($frequency == "quarterly" && in_array($m, ['Apr','Jul','Oct','Jan'])) $apply = true;
                elseif ($frequency == "half-yearly" && in_array($m, ['Apr','Oct'])) $apply = true;
                elseif ($frequency == "annual" && $m == "Apr") $apply = true;
                elseif ($frequency == "admission" && $m == "Apr" && strtolower($row['adm_cate']) == "new") $apply = true;
            }

            if ($apply) {
                $paid_sql = "SELECT total_amount, months_paid 
                             FROM fee_transactions ft
                             WHERE admission_number='$admission_no'
                               AND FIND_IN_SET('$m', ft.months_paid) > 0
                             ORDER BY ft.transaction_date DESC
                             LIMIT 1";
                $paid_q = mysqli_query($conn, $paid_sql);
                $paid_row = mysqli_fetch_assoc($paid_q);

                if ($paid_row) {
                    // Month exists → mark Paid regardless of total_amount
                    $month_due_heads[] = "$fee_head: Paid";
                } else {
                    $due = $fee_value;
                    $month_due_heads[] = "$fee_head: ₹$due";
                    $month_total_due  += $due;
                    $total_due        += $due;
                }
            }
        }

        // Transport Fee
        if ($transport_fee) {
            $t_head   = "Transport ({$transport_fee['route_name']})";
            $t_value  = $transport_fee['fee_value'];
            $t_months = $transport_fee['months_allowed'] ?? [];

            if (in_array($m, $t_months)) {
                $paid_sql = "SELECT total_amount, months_paid 
                             FROM fee_transactions ft
                             WHERE admission_number='$admission_no'
                               AND FIND_IN_SET('$m', ft.months_paid) > 0
                             ORDER BY ft.transaction_date DESC
                             LIMIT 1";
                $paid_q = mysqli_query($conn, $paid_sql);
                $paid_row = mysqli_fetch_assoc($paid_q);

                if ($paid_row) {
                    $month_due_heads[] = "$t_head: Paid";
                } else {
                    $due = $t_value;
                    $month_due_heads[] = "$t_head: ₹$due";
                    $month_total_due  += $due;
                    $total_due        += $due;
                }
            }
        }

        // Build inner <tr><td>
        $status = ($month_total_due > 0) ? "<span class='unpaid'>(Unpaid)</span>" : "<span class='paid'>(Paid)</span>";
        $month_rows .= "<tr>
                           <td><b>$m</b></td>
                           <td>".implode("<br>", $month_due_heads)."</td>
                           <td>$status</td>
                        </tr>";
    }

    // Wrap inner rows into sub-table
    $innerTable = "<table class='table table-sm table-bordered mb-0'>
                     <thead>
                       <tr>
                         <th>Month</th>
                         <th>Fee Heads</th>
                         <th>Status</th>
                       </tr>
                     </thead>
                     <tbody>$month_rows</tbody>
                   </table>";

    $data[] = [
        $admission_no,
        $row['student_name'],
        $row['class'],
        $row['f_contact_no'],
        $innerTable,
        "₹".$total_due
    ];
}

// --- JSON output ---
$response = [
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalRecords),
    "data" => $data
];

header('Content-Type: application/json');
echo json_encode($response);
