<?php
include_once('../include/config.php');

$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// ✅ Step 1: Get all unique fee heads (cleaned)
$heads_query = mysqli_query($conn, "
    SELECT DISTINCT TRIM(SUBSTRING_INDEX(fee_head, '(', 1)) AS fee_head
    FROM fee_payment_details
    ORDER BY fee_head
");

$fee_heads = [];
while ($h = mysqli_fetch_assoc($heads_query)) {
    $fee_heads[] = trim($h['fee_head']);
}

// ✅ Step 2: Fetch transactions in date range
$sql = "
    SELECT ft.transaction_id, 
           TRIM(SUBSTRING_INDEX(fpd.fee_head, '(', 1)) AS fee_head, 
           fpd.amount
    FROM fee_transactions ft
    JOIN fee_payment_details fpd ON ft.transaction_id = fpd.transaction_id
    WHERE DATE(ft.transaction_date) BETWEEN '$start_date' AND '$end_date'
";

$result = mysqli_query($conn, $sql);

// ✅ Step 3: Organize data by transaction
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $txn = $row['transaction_id'];
    $head = trim($row['fee_head']);

    if (!isset($data[$txn])) {
        $data[$txn] = [
            "transaction_number" => $txn,
        ];
        // Initialize all heads with 0
        foreach ($fee_heads as $fh) {
            $data[$txn][$fh] = 0;
        }
    }

    // Assign the correct amount to the proper fee head
    $data[$txn][$head] += floatval($row['amount']);
}

// ✅ Step 4: Format data for DataTables
$finalData = [];
$sl = 1;
foreach ($data as $txn => $row) {
    $temp = [];
    $temp[] = $sl++; // SL No
    $temp[] = $row['transaction_number'];

    foreach ($fee_heads as $fh) {
        $temp[] = $row[$fh];
    }

    $finalData[] = $temp;
}

echo json_encode([
    "draw" => intval($_GET['draw'] ?? 1),
    "recordsTotal" => count($finalData),
    "recordsFiltered" => count($finalData),
    "data" => $finalData
]);
?>
