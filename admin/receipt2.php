<?php
include_once('include/config.php'); // expects $conn as mysqli connection


// Function: Convert number to words (Indian Rupees)
function amount_in_words($number) {
    $no = floor($number);
    $decimal = round($number - $no, 2) * 100; // Paise
    $words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
        40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
        70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    $str = array();
    $i = 0;

    while ($no > 0) {
        $divider = ($i == 1) ? 10 : 100;
        $number_chunk = $no % $divider;
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;

        if ($number_chunk) {
            $plural = (count($str) && $number_chunk > 9) ? '' : null;
            $hundred = (count($str) == 1 && $str[0]) ? ' and ' : null;
            if ($number_chunk < 21) {
                $str[] = $words[$number_chunk] . " " . $digits[count($str)];
            } else {
                $str[] = $words[floor($number_chunk / 10) * 10] . " " . $words[$number_chunk % 10] . " " . $digits[count($str)];
            }
        } else {
            $str[] = null;
        }
    }
    $str = array_reverse($str);
    $result = implode(' ', $str);
    $points = ($decimal) ? " and " . $words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10] . " Paise" : '';

    return trim($result) . " Rupees" . $points . " Only";
}



$transaction_no = $_REQUEST['txn_no'];
$query = mysqli_query($conn, "
    SELECT * FROM `fee_transactions` 
    INNER JOIN master_student_details 
        ON master_student_details.admission_no = fee_transactions.admission_number 
    WHERE `transaction_id` = '$transaction_no'
");
$row = mysqli_fetch_assoc($query);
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
    .form-box { background: #eef; padding: 15px; margin: 20px 0; width: 50%; }
    #receiptArea{
        font-size:12px;
    }
</style>
<body id="page-top">

<div id="wrapper">
    <?php include_once('include/sidebar.php'); ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>

            <div class="container-fluid">
                <div class="card shadow mb-4 mt-2">
                    <div class="card-header py-3">
                        <h4 class="mt-2 text-center">Fee Receipt</h4>
                        <button class="btn btn-primary btn-sm" onclick="printReceipt()">🖨️ Print</button>
                         <a href="send_receipt.php?txn_no=<?= urlencode($row['transaction_id']) ?>" 
   class="btn btn-warning btn-sm">📧 Send Email</a>
   <a href="student_fee.php" 
   class="btn btn-success btn-sm">New (Pay Fees)</a>
                    </div>
                    <div class="table-responsive" id="receiptArea">
                        <div class="card-body">
                              <div class="row align-items-center justify-content-center text-center">
                                <?php
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=3");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
      <!-- Logo -->
      <div class="col-auto">
        <img src="images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:50px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h6 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h6>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
</div>

    <table>
        <tr>
            <th>Receipt No:</th>
            <td><?= htmlspecialchars($row['transaction_id']) ?></td>
            <th>Transaction Date</th>
            <td><?= htmlspecialchars(date('d-m-Y', strtotime($row['transaction_date']))) ?></td>
        </tr>
        <tr>
            <th>Admission Number:</th>
            <td><?= htmlspecialchars($row['admission_no']) ?></td>
            <th>Student Name</th>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
        </tr>
        <tr>
            <th>Class / Sec / Roll No</th>
            <td><?= htmlspecialchars($row['class']) ?> / <?= htmlspecialchars($row['section']) ?> / <?= htmlspecialchars($row['roll_no']) ?></td>
            <th>Father's Name / Contact No</th>
            <td><?= htmlspecialchars($row['father_name']) ?> / <?= htmlspecialchars($row['f_contact_no']) ?></td>
        </tr>
        <tr>
            <th>Paid Month Upto</th>
            <td><?= htmlspecialchars($row['months_paid']) ?></td>
            <th></th>
            <td></td>
        </tr>
    </table>
                            <!-- <h5>
                                Student Name: <?= htmlspecialchars($row['student_name']) ?><br>
                                Admission Number : <?= htmlspecialchars($row['admission_no']) ?><br>
                                Paid Month : <?= htmlspecialchars($row['months_paid']) ?><br>
                                Transaction Number : <?= htmlspecialchars($row['transaction_id']) ?><br>
                                Transaction Date Time : <?= htmlspecialchars($row['transaction_date']) ?><br>
                            </h5> -->
                            <table>
                                <thead>
                                    <tr>
                                        <th>Fee Head</th>
                                        <th>Amount (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query_fee_head = mysqli_query($conn, "SELECT * FROM `fee_payment_details` WHERE `transaction_id`='$transaction_no'");
                                    $monthlyFee = 0;
                                    while ($row_fee_head = mysqli_fetch_assoc($query_fee_head)) {
                                        $amount = (float)$row_fee_head['amount'];
                                        $monthlyFee += $amount;
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row_fee_head['fee_head']) ?></td>
                                            <td><?= number_format($amount, 2, '.', '') ?></td>
                                        </tr>
                                    <?php } ?>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                    <tr>
                                        <td>Tuition Fees</td>
                                        <td>800</td>
                                    </tr>
                                </tbody>
                               
                                <tfoot>
                                    <tr>
                                        <td style="text-align:right">Amount:</th>
                                        <td>₹<span id="monthlyFee"><?= number_format($monthlyFee, 2, '.', '') ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right">Late Fine:</th>
                                        <td>₹<span id="lateFine"><?= $row['late_fine'] ? $row['late_fine'] : 0; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Discount (₹)</strong></td>
                                        <td>₹<span id="discount"><?= $row['discount_applied']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right">Total Amount to be Paid:</th>
                                        <td>₹<span id="grandTotal"><?= $row['total_amount']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Pay Recd. (Cash)</strong></td>
                                        <td>₹<span id="cash"><?= $row['cash']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Pay Recd. (Online)</strong></td>
                                        <td>₹<span id="online"><?= $row['online']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Amount Paid (₹)</strong></td>
                                        <td>₹<span id="online"><?= $row['amount_paid']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Online Txn No.</strong></td>
                                        <td>₹<span id="online"><?= $row['online_txn_no']; ?></span></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right"><strong>Dues</strong></td>
                                        <td>₹<span id="dues"><?= $row['dues']; ?></span></td>
                                    </tr>
                                </tfoot>
                            </table>
                               <!-- Collected By & Authorized Signatory -->
                            <div style="margin-top:50px;">
                                <p><strong>Amount in words :</strong> 
   <?= amount_in_words($row['amount_paid']); ?>
</p>
                            </div>
                            <div style="margin-top:50px; text-align:right; margin-right:50px;">
                                <p><strong>Collected By:</strong> 
                                    <?= htmlspecialchars($_SESSION['username'] ?? 'System') ?>
                                </p>
                                <p style="margin-top:60px;">
                                    <strong>Authorized Signatory</strong>
                                </p>
                            </div>
                             <!-- Notes Section -->
                            <div style="margin-top:20px; font-size:12px;">
                                <strong>Notes:</strong>
                                <ul style="margin-top:5px; padding-left:20px;">
                                    <li>Fees once paid will not be refunded.</li>
                                    <li>Please retain this receipt for future reference.</li>
                                    <li>Late fine is applicable after due date.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once('include/footer.php'); ?>
    </div>
</div>

<?php include_once('include/scrolltotop.php'); ?>
<?php include_once('include/script.php'); ?>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function printReceipt() {
    var printContents = document.getElementById("receiptArea").innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // reload to restore scripts
}
</script>
</body>
</html>
