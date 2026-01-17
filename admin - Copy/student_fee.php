<?php
include_once('include/config.php'); // expects $conn as mysqli connection

$student = null;
$fees = [];
$selected_months = isset($_GET['months']) && is_array($_GET['months']) ? $_GET['months'] : [];
$months_list = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];

// Fetch paid months if admission number provided
$paid_months = [];

if (!empty($_GET['admission_no'])) {
    $admission_no_for_paid = mysqli_real_escape_string($conn, $_GET['admission_no']);
    $paid_sql = "SELECT GROUP_CONCAT(months_paid) AS paid_months
                 FROM fee_transactions
                 WHERE admission_number = '$admission_no_for_paid'";
    $paid_res = mysqli_query($conn, $paid_sql);
    if ($paid_res && mysqli_num_rows($paid_res) > 0) {
        $paid_row = mysqli_fetch_assoc($paid_res);
        if (!empty($paid_row['paid_months'])) {
            $paid_months = array_unique(array_map('trim', explode(",", $paid_row['paid_months'])));
        }
    }
}

if (isset($_GET['admission_no']) && !empty($selected_months)) {
    $admission_no = mysqli_real_escape_string($conn, $_GET['admission_no']);

    // Fetch student
    $student_sql = "SELECT * FROM master_student_details WHERE admission_no = '$admission_no' LIMIT 1";
    $res = mysqli_query($conn, $student_sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $student = mysqli_fetch_assoc($res);
        // Fetch fees for student's class and category
        $class_id = $student['class'];
        $category_id = $student['category'];
        $adm_cate = strtolower(trim($student['adm_cate'])); // new / old etc.
            $sql = "SELECT fh.fee_head, fh.frequency, fh.month, fpc.fee_value
                FROM fee_plan_config fpc
                JOIN master_fee_head_group fh 
                  ON fh.fee_head_group_id = fpc.fee_head_id
                WHERE fpc.class_id = '$class_id' AND fpc.category_id = '$category_id'";

        $fees_res = mysqli_query($conn, $sql);
        if ($fees_res && mysqli_num_rows($fees_res) > 0) {
            while ($fee = mysqli_fetch_assoc($fees_res)) {
                  // ✅ Skip Annual Fee if student is NEW (first time admission)
        if ($adm_cate === 'New' && stripos($fee['fee_head'], 'Annual Fee') !== false) {
            continue;
        }
        // ✅ Skip Admission Fee if student is OLD
        if ($adm_cate === 'Old' && stripos($fee['fee_head'], 'Admission Fee') !== false) {
            continue;
        }

                $applicable_months = array_filter(array_map('trim', explode(",", $fee['month'])));
                $matched_months = array_values(array_intersect($selected_months, $applicable_months));
                if (!empty($matched_months)) {
                    $month_count = count($matched_months);
                    $fees[] = [
                        'fee_head'       => $fee['fee_head'],
                        'fee_value'      => (float)$fee['fee_value'] * $month_count,
                        'months_applied' => implode(", ", $matched_months)
                    ];
                }
            }
        }

        // Transport fee (if any)
        if (!empty($student['route_id'])) {
            $route_id = (int)$student['route_id'];
            $route_sql = "SELECT r.route_name, rfp.frequency, rfp.months, rfp.fee_value
                          FROM route_fee_plan rfp
                          JOIN routes r ON r.route_id = rfp.route_id
                          WHERE rfp.route_id = $route_id
                          LIMIT 1";
            $route_res = mysqli_query($conn, $route_sql);
            if ($route_res && mysqli_num_rows($route_res) > 0) {
                $route_fee = mysqli_fetch_assoc($route_res);
                $applicable_months = array_filter(array_map('trim', explode(",", $route_fee['months'])));
                $matched_months = array_values(array_intersect($selected_months, $applicable_months));
                if (!empty($matched_months)) {
                    $month_count = count($matched_months);
                    $fees[] = [
                        'fee_head'       => "Transport Fee ({$route_fee['route_name']})",
                        'fee_value'      => (float)$route_fee['fee_value'] * $month_count,
                        'months_applied' => implode(", ", $matched_months)
                    ];
                }
            }
        }
        
    }
}
?>
<!DOCTYPE html>
<html>
<?php include_once('include/header.php'); ?>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    body { font-family: Arial; }
    table { border-collapse: collapse; width: 90%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background: #f4f4f4; }
    .form-box { background: #eef; padding: 15px; margin: 20px 0; width: 100%; }
</style>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Fee Payment</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
   <div class="row">
                            <div class="col-md-6">
                <div class="form-box">
                    <form method="get">
                     
                        <div class="group-group">
                            <label>Admission No:</label>
                            <input type="text" name="admission_no" required
                                id="admission_no"  value="<?= isset($_GET['admission_no']) ? htmlspecialchars($_GET['admission_no']) : '' ?>">
                            <input type="date" name="transaction_date" id="transaction_date" 
       value="<?php echo isset($_GET['transaction_date']) ? $_GET['transaction_date'] : date('Y-m-d'); ?>">
                            <div class="mb-3">
                                  <button type="submit" id="get" class="btn btn-secondary">Get</button></br>
                                    <div id="hidediv">
                                        <label><strong>Select Months</strong></label>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                Choose Months
                                            </button>
                                            <ul class="dropdown-menu p-3" style="max-height:300px; width:250px;">
                                            <?php
                                            foreach ($months_list as $i => $month) {
                                                $is_paid = in_array($month, $paid_months);
                                                $checked = in_array($month, $selected_months) ? "checked" : "";
                                                $attr = $is_paid ? "checked disabled" : $checked;
                                                echo "<li>
                                                        <div class='form-check'>
                                                            <input class='form-check-input month-check' type='checkbox' name='months[]' value='".htmlspecialchars($month, ENT_QUOTES)."' id='month_$i' $attr>
                                                            <label class='form-check-label' for='month_$i'>".htmlspecialchars($month)."</label>
                                                        </div>
                                                    </li>";
                                            }
                                            ?>
                                            </ul>
                                        </div>
                                        <div class="mt-2">
                                            <strong>Selected:</strong>
                                            <span id="monthRangeText" class="text-success">
                                                <?= empty($selected_months) ? "None" : htmlspecialchars(implode(", ", $selected_months)) ?>
                                            </span>
                                        </div>
                                        <button type="submit" class="btn btn-secondary">Fetch Fees</button>
                                    </div>
                        </div>
                        
                                    </div>
                    </form>
                    
                </div>
 </div>
                            <div class="col-md-6">
                                 
    <div class="form-box">
        <h6 class="text-center">Student Search</h6>
        <input type="text" id="studentSearchInput" class="form-control mb-2" placeholder="Enter Student Name">
        <button type="button" id="searchStudentBtn" class="btn btn-primary btn-sm">Get</button>
        <div id="studentSearchResults" class="mt-3 table-responsive" style="max-height:300px;">
            <!-- Results will appear here -->
        </div>
    </div>
                            </div>
                        </div>
                <?php if ($student): ?>
                    <!-- Hidden fields used by AJAX -->
                    <input type="hidden" id="student_id" value="<?= htmlspecialchars($student['student_id']) ?>">
                    <input type="hidden" id="admission_no" value="<?= htmlspecialchars($student['admission_no']) ?>">
                    <input type="hidden" id="class_id" value="<?= htmlspecialchars($student['class']) ?>">

                    <h6>
                        Admission Number: <?= htmlspecialchars($student['admission_no']) ?></br>
                        Student: <?= htmlspecialchars($student['student_name']) ?></br>
                        Class / Section: <?= htmlspecialchars($student['class']) .' / '.htmlspecialchars($student['section'])?></br>
                        Father Name: <?= htmlspecialchars($student['father_name'])?></br>
                        Mobile Number: <?= htmlspecialchars($student['contact_no']) ?>
                    </h6>
                    <!-- <h6>Months: <span id="months_paid"><?= htmlspecialchars(implode(", ", $selected_months)) ?><span></h6> -->

                    <table>
                        <thead>
                        <tr>
                            <th>Fee Head</th>
                            <th>Amount (₹)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($fees as $fee): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($fee['fee_head']) ?>
                                    <?php if (!empty($fee['months_applied'])): ?>
                                        <small>(<?= htmlspecialchars($fee['months_applied']) ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= number_format((float)$fee['fee_value'], 2) ?></td>
                            </tr>
                            <?php $total += (float)$fee['fee_value']; ?>
                        <?php endforeach; ?>
                        <?php if (empty($fees)): ?>
                            <tr><td colspan="2">No fees applicable for selected months.</td></tr>
                        <?php endif; ?>
                        </tbody>

                        <?php if (!empty($fees)): ?>
                            <?php
                            $due_amount = 0.00;
                            $adm_for_due = isset($admission_no) ? $admission_no : (isset($_GET['admission_no']) ? mysqli_real_escape_string($conn, $_GET['admission_no']) : '');
                            if ($adm_for_due !== '') {
                                $due_sql = "SELECT dues AS total_due FROM fee_transactions WHERE admission_number = '$adm_for_due' ORDER BY `fee_transactions`.`id` DESC LIMIT 1";
                                $due_res = mysqli_query($conn, $due_sql);
                                if ($due_res) {
                                    $due_row = mysqli_fetch_assoc($due_res);
                                    $due_amount = (float)($due_row['total_due'] ?? 0);
                                }
                            }
                         // Late fine per delayed month
                         $query_late_fine=mysqli_query($conn,"SELECT `fee_value` FROM `late_fine` WHERE `late_fine_id`=1");
                         $row_late_fine=mysqli_fetch_assoc($query_late_fine);
$late_fine_per_month = $row_late_fine['fee_value'];

// Current month
$current_month = date('M'); // e.g., "Oct"

// Month order for fee system (Apr to Mar)
$months_order = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];

// Filter selected months **before current month**
$selected_months_before_current = array_filter($selected_months, function($m) use ($months_order, $current_month) {
    return array_search($m, $months_order) < array_search($current_month, $months_order);
});

// Late fine = ₹100 per month before current month
$late_fine = count($selected_months_before_current) * $late_fine_per_month;


$grand_total = $total + $due_amount + $late_fine;
                            ?>
                            <tfoot>
                            <tr>
                                <th style="text-align:right">Amount:</th>
                                <th>₹<span id="monthlyFee"><?= number_format($total, 2, '.', '') ?></span></th>
                            </tr>
                            <tr class="bg-danger text-white">
                                <td style="text-align:right">Prev. Due Amount:</th>
                                <td>₹<span id="dueAmount"><?= number_format($due_amount, 2, '.', '') ?></span></th>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Other Charges (₹)</strong></td>
                                <td><input type="number" id="other_charges" value="0" min="0"></td>
                            </tr>
                            <tr>
                                <th style="text-align:right">Late Fine:</th>
                                <th>₹<span id="lateFine"><?= number_format($late_fine, 2, '.', '') ?></span></th>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Discount (₹)</strong></td>
                                <td><input type="number" id="discountInput" value="0" min="0"></td>
                            </tr>
                            <tr>
                                <th style="text-align:right">Total Amount to be Paid:</th>
                                <th>₹<span id="grandTotal"><?= number_format($grand_total, 2, '.', '') ?></span></th>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Pay Recd. (Cash)</strong></td>
                                <td><input type="number" id="payCash" value="0" min="0" required></td>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Pay Recd. (Online)</strong></td>
                                <td><input type="number" id="payOnline" value="0" min="0" required></td>
                            </tr>
                            <tr>
                                <th style="text-align:right"><strong>Amount Paid (₹)</strong></th>
                                <th><input type="number" id="amountPaidInput" value="<?= number_format($grand_total, 2, '.', '') ?>" step="0.01" min="0" disabled></th>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Online Txn No.</strong></td>
                                <td><input type="text" id="onlinetxnNumber" value=""></td>
                            </tr>
                            <!-- <tr>
                                <th style="text-align:right">Total Paid:</th>
                                <th>₹<span id="totalPaidDisplay"><?= number_format($grand_total, 2, '.', '') ?></span></th>
                            </tr> -->
                            <tr>
                                <th style="text-align:right"><strong>Balance (₹)</strong></th>
                                <th><input type="text" id="balanceAmount" readonly value="0.00" disabled></th>
                            </tr>
                            <tr>
                                <td style="text-align:right"><strong>Remarks</strong></td>
                                <td><textarea id="remarks"></textarea></td>
                            </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>

                    <button type="button" id="payFeeBtn" class="btn btn-success mt-2">Pay Fee</button>
                <?php elseif (isset($_GET['admission_no'])): ?>
                    <p style="color:red;">Student not found or no fees for selected months.</p>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
  </div>
                        </div>
                    </div>
                    <!-- Blank Page -->
                                </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- For Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function recalculateAll() {
    const monthlyFee  = parseFloat($("#monthlyFee").text()) || 0;
    const dueAmount   = parseFloat($("#dueAmount").text()) || 0;
    const lateFine    = parseFloat($("#lateFine").text()) || 0;
    const discount    = parseFloat($("#discountInput").val()) || 0;
    const other_charges    = parseFloat($("#other_charges").val()) || 0;
    const cashPaid    = parseFloat($("#payCash").val()) || 0;
    const onlinePaid  = parseFloat($("#payOnline").val()) || 0;

    const totalPayable = monthlyFee + dueAmount + lateFine + other_charges;
    const grandTotal = Math.max(totalPayable - discount, 0);
    const totalReceived = cashPaid + onlinePaid;
    const balance = Math.max(grandTotal - totalReceived, 0);
    

    $("#grandTotal").text(grandTotal.toFixed(2));
    $("#amountPaidInput").val(totalReceived.toFixed(2));
    // $("#totalPaidDisplay").text(totalReceived.toFixed(2));
    $("#balanceAmount").val(balance.toFixed(2));
}

document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("discountInput")) document.getElementById("discountInput").addEventListener("input", recalculateAll);
    if (document.getElementById("amountPaidInput")) document.getElementById("amountPaidInput").addEventListener("input", recalculateAll);

    document.querySelectorAll(".month-check").forEach(function (checkbox) {
        checkbox.addEventListener("change", function () {
            let selected = [];
            document.querySelectorAll(".month-check:checked:not(:disabled)").forEach(cb => selected.push(cb.value));
            document.getElementById("monthRangeText").innerText = selected.length > 0 ? selected.join(", ") : "None";
        });
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll(".month-checkbox");

    checkboxes.forEach(cb => {
        cb.addEventListener("change", function () {
            const allMonths = Array.from(checkboxes);
            const checkedIndexes = allMonths
                .map((c, i) => c.checked ? i : -1)
                .filter(i => i !== -1);

            if (checkedIndexes.length >= 1) {
                const first = Math.min(...checkedIndexes);
                const lastClicked = allMonths.indexOf(this);

                if (this.checked) {
                    let start = Math.min(first, lastClicked);
                    let end = Math.max(first, lastClicked);
                    for (let i = start; i <= end; i++) {
                        allMonths[i].checked = true;
                    }
                }
            }
        });
    });
});
$(function () {
$('#hidediv').hide();
    $("#discountInput, #payCash, #payOnline, #other_charges").on("input", recalculateAll);
    recalculateAll();
    // On focusout of Admission No input
    $('#get').click(function(e){
e.preventDefault();
            let admissionNo = $('#admission_no').val().trim();
            if (admissionNo === "") return;

            $.ajax({
                url: "ajax/get_paid_months.php",
                type: "POST",
                data: { admission_no: admissionNo },
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        // First, reset all checkboxes
                        $(".month-check").prop("checked", false).prop("disabled", false);

                        // Then mark paid months as checked and disabled
                        res.paid_months.forEach(function (month) {
                            $(".month-check[value='" + month + "']")
                                .prop("checked", true)
                                .prop("disabled", true);
                        });

                        // Update the Selected months text
                        let selected = [];
                        $(".month-check:checked:not(:disabled)").each(function () {
                            selected.push($(this).val());
                        });
                        $("#monthRangeText").text(selected.length > 0 ? selected.join(", ") : "None");
                        // ✅ Show hidden div after operation
                    $("#hidediv").fadeIn();   // or .show()
                    }
                }
            });
   
    });
   $(document).on("change", ".month-check", function () {
    let monthsOrder = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];
    let month = $(this).val();  
    let index = monthsOrder.indexOf(month);

    if ($(this).is(":checked")) {
        // ✅ Always start from April and check continuously till selected month
        for (let i = 0; i <= index; i++) {
            let cb = $(".month-check[value='" + monthsOrder[i] + "']");
            if (!cb.prop("disabled")) { 
                cb.prop("checked", true);
            }
        }
    } else {
        // ✅ If user unchecks a month, uncheck all months after it
        for (let i = index; i < monthsOrder.length; i++) {
            let cb = $(".month-check[value='" + monthsOrder[i] + "']");
            if (!cb.prop("disabled")) {
                cb.prop("checked", false);
            }
        }
    }

    // ✅ Update selected text
    let selected = [];
    $(".month-check:checked:not(:disabled)").each(function () {
        selected.push($(this).val());
    });
    $("#monthRangeText").text(selected.length > 0 ? selected.join(", ") : "None");
});

    $("#payFeeBtn").on("click", function () {
        let selectedMonths = [];
        $(".month-check:checked:not(:disabled)").each(function () {
            selectedMonths.push($(this).val());
        });

        if (selectedMonths.length === 0) {
            alert("Please select at least one month.");
            return;
        }
        let totalPaid = $('#amountPaidInput').val();
        let totalPayable = $("#grandTotal").text();
    // ✅ Validation
    if (totalPaid <= 0) {
        alert("Invalid Amount");
        return;
    }
    if (totalPaid > totalPayable) {
        alert("Invalid Amount");
        return;
    }
        let feeDetails = [];
$("table tbody tr").each(function () {
    let head = $(this).find("td:first").text().trim();
    let amount = parseFloat($(this).find("td:last").text().replace(/,/g,'')) || 0;
    if (head !== "" && amount > 0) {
        let monthsApplied = $(this).find("small").text().replace(/[()]/g, "").trim();
        feeDetails.push({
            fee_head: head,
            months_applied: monthsApplied,
            amount: amount
        });
    }
});

        const data = {
            student_id: $("#student_id").val(),
            transaction_date: $("#transaction_date").val(),
            admission_no: $("#admission_no").val(),
            class: $("#class_id").val(),
            months_paid: selectedMonths.join(","),
            amount_paid: $("#amountPaidInput").val(),
            discount: $("#discountInput").val(),
            cash: $("#payCash").val(),
            online: $("#payOnline").val(),
            online_txn_id: $("#onlinetxnNumber").val(),
            mode: (parseFloat($("#payOnline").val() || "0") > 0) ? "Online" : "Cash",
            remarks: "Fee Payment",
            total_amount: $("#monthlyFee").text(),
            remarks: $("#remarks").val(),
            other_charges: $("#other_charges").val(), 
            grandTotal: $("#grandTotal").text(),
            dues: $("#balanceAmount").val(),
            previous_dues: $("#dueAmount").text(),
            late_fine: $("#lateFine").text(),
            

            fee_details: JSON.stringify(feeDetails)   // ✅ send breakdown
        };
        $.ajax({
            url: "ajax/save_fee_payment.php",
            type: "POST",
            data: data,
            success: function (response) {

                let res = {};
                try { res = JSON.parse(response); } catch (e) {}
                if (response.status === "success") {
                    alert("Fee Paid Successfully");
                    window.location.href = "receipt.php?txn_no=" + response.transaction_id;
                      // window.location.href = response.redirect_page + "?txn_no=" + response.transaction_id;
                } else {
                    alert("❌ " + (response.message || "Unexpected server response."));
                }
            },
            error: function () {
                alert("❌ Error connecting to server.");
            }
        });
    });
    // Search student by name
$("#searchStudentBtn").on("click", function () {
    let keyword = $("#studentSearchInput").val().trim();
    if (keyword === "") {
        alert("Please enter a student name");
        return;
    }

    $.ajax({
        url: "ajax/search_students.php",
        type: "POST",
        data: { keyword: keyword },
        success: function (res) {
            $("#studentSearchResults").html(res);
        },
        error: function () {
            alert("Error while searching students.");
        }
    });
});

// Click admission number → Fill in fee section input
$(document).on("click", ".select-admission", function (e) {
    e.preventDefault();
    let admissionNo = $(this).data("adm");
    $("input[name='admission_no']").val(admissionNo).focus();

    // Auto trigger fetch (optional: auto-submit form)
    // $("form").submit();
});
});
</script>
</body>
</html>
