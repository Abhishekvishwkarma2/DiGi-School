<?php
include_once('config.php');
$student = null;
$fees = [];
$selected_month = $_GET['month'] ?? '';
$months_list = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

if (isset($_GET['admission_no']) && $selected_month) {
    $admission_no = $_GET['admission_no'];

    // Fetch student
    $stmt = $conn->prepare("SELECT * FROM students WHERE admission_no = ?");
    $stmt->bind_param("s", $admission_no);
    $stmt->execute();
    $res = $stmt->get_result();
    $student = $res->fetch_assoc();

    if ($student) {
        // Fetch fees for student's class and category
        $sql = "SELECT fh.fee_heading, fh.frequency, fh.months, fpc.fee_value
                FROM fee_plan_config fpc
                JOIN fee_heads fh ON fh.id = fpc.fee_head_id
                WHERE fpc.class_id = ? AND fpc.category_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $student['class_id'], $student['category_id']);
        $stmt->execute();
        $all_fees = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Filter by selected month
        foreach ($all_fees as $fee) {
            $applicable_months = explode(",", $fee['months']);
            if (in_array($selected_month, $applicable_months)) {
                $fees[] = $fee;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Fee Details</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 90%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .form-box { background: #eef; padding: 15px; margin: 20px 0; width: 50%; }
    </style>
</head>
<body>

<h2>Student Fees by Month</h2>

<div class="form-box">
    <form method="get">
        <label>Admission No:</label>
        <input type="text" name="admission_no" required value="<?= htmlspecialchars($_GET['admission_no'] ?? '') ?>">

        <label>Select Month:</label>
        <select name="month" required>
            <option value="">-- Select Month --</option>
            <?php foreach ($months_list as $month): ?>
                <option value="<?= $month ?>" <?= ($selected_month == $month) ? 'selected' : '' ?>><?= $month ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Fetch Fees</button>
    </form>
</div>

<?php if ($student): ?>
    <h3>Student: <?= htmlspecialchars($student['name']) ?> (<?= htmlspecialchars($student['admission_no']) ?>)</h3>
    <h4>Month: <?= $selected_month ?></h4>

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
                    <td><?= htmlspecialchars($fee['fee_heading']) ?></td>
                    <td><?= number_format($fee['fee_value'], 2) ?></td>
                </tr>
                <?php $total += $fee['fee_value']; ?>
            <?php endforeach; ?>
            <?php if (empty($fees)): ?>
                <tr><td colspan="4">No fees applicable for selected month.</td></tr>
            <?php endif; ?>
        </tbody>
        <?php if ($fees): ?>
            <?php
$due_amount = 0;

// Fetch fee dues
$stmt = $conn->prepare('SELECT SUM(due_amount) as total_due FROM fee_dues WHERE admission_number = ?');
$stmt->bind_param("s", $admission_no);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$due_amount = $result['total_due'] ?? 0;


                         // Late fine per delayed month
$late_fine_per_month = 100;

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

// Define grand total to prevent "undefined variable" error
$grand_total = $total + $due_amount + $late_fine;
?>
<tfoot>
    <tr>
        <th style="text-align:right">Amount:</th>
        <th>₹<span id="totalPayable"><?= number_format($total, 2, '.', '') ?></span></th>
    </tr>
    <tr>
        <th style="text-align:right">Prev. Due Amount:</th>
        <th>₹<span id="dueAmount"><?= number_format($due_amount, 2, '.', '') ?></span></th>
    </tr>
    <tr>
        <th style="text-align:right">Late Fine:</th>
        <th>₹<span id="lateFine"><?= number_format($late_fine, 2, '.', '') ?></span></th>
    </tr>
    <tr>
        <th style="text-align:right">Total Amount to be Paid:</th>
        <th>₹<span id="grandTotal"><?= number_format($grand_total, 2, '.', '') ?></span></th>
    </tr>
    <tr>
        <td style="text-align:right"><strong>Discount (₹)</strong></td>
        <td><input type="number" id="discountInput" value="0" min="0" /></td>
    </tr>
    
    
    <tr>
        <td style="text-align:right"><strong>Pay Recd.(Cash)</strong></td>
        <td><input type="text" id="balanceAmount" readonly value="0" /></td>
    </tr>
    <tr>
        <td style="text-align:right"><strong>Pay Recd.(Online)</strong></td>
        <td><input type="text" id="balanceAmount" readonly value="0" /></td>
    </tr>
    <tr>
        <td style="text-align:right"><strong>Amount Paid (₹)</strong></td>
        <td><input type="text" id="amountPaidInput" value="<?= number_format($grand_total, 2, '.', '') ?>" step="0.01" readonly></td>
    </tr>
    <tr>
        <td style="text-align:right"><strong>Online Txn No.</strong></td>
        <td><input type="text" id="balanceAmount" readonly value="0" /></td>
    </tr>
    <tr>
        <th style="text-align:right">Total Paid:</th>
        <th>₹<span id="totalPaidDisplay"><?= number_format($grand_total, 2, '.', '') ?></span></th>
    </tr>
    <tr>
        <td style="text-align:right"><strong>Balance (₹)</strong></td>
        <td><input type="text" id="balanceAmount" readonly value="0" /></td>
    </tr>
     <tr>
        <th style="text-align:right">Total Paid (in words):</th>
        <th>One Thousand Rupees Only</th>
    </tr>
</tfoot>

        <?php endif; ?>
    </table>
<?php elseif(isset($_GET['admission_no'])): ?>
    <p style="color:red;">Student not found or no fees for selected month.</p>
<?php endif; ?>

</body>
<script>
function recalculateAll() {
    let monthlyFee = parseFloat(document.getElementById("monthlyFee").innerText) || 0;
    let dueAmount = parseFloat(document.getElementById("dueAmount").innerText) || 0;
    let totalPayable = monthlyFee + dueAmount;

    let discount = parseFloat(document.getElementById("discountInput").value) || 0;
    let amountPaid = parseFloat(document.getElementById("amountPaidInput").value) || 0;

    // Clamp discount
    if (discount > totalPayable) discount = totalPayable;
    if (amountPaid < 0) amountPaid = 0;

    let grandTotal = totalPayable - discount;
    let balance = grandTotal - amountPaid;
    if (balance < 0) balance = 0;

    // Update display
    document.getElementById("netPayable").innerText = grandTotal.toFixed(2);
    document.getElementById("balanceAmount").value = balance.toFixed(2);
    document.getElementById("totalPaid").innerText = amountPaid.toFixed(2);
}

// Event listeners
document.getElementById("discountInput").addEventListener("input", recalculateAll);
document.getElementById("amountPaidInput").addEventListener("input", recalculateAll);

// Initial calculation on load
recalculateAll();
$('#discountInput').on('input', function () {
    recalculateAll();
});

</script>


</html>
