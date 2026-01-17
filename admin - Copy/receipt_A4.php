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
    $number_parts = array();
    $i = 0;

    // Indian Numbering System
    while ($no > 0) {
        if ($i == 0) {
            $divider = 100;
        } elseif ($i == 1) {
            $divider = 10;
        } else {
            $divider = 100;
        }

        $number_chunk = $no % $divider;
        $no = floor($no / $divider);

        if ($number_chunk) {
            $chunk_text = "";
            if ($number_chunk < 21) {
                $chunk_text = $words[$number_chunk];
            } else {
                $chunk_text = $words[floor($number_chunk / 10) * 10] . " " . $words[$number_chunk % 10];
            }
            $number_parts[] = trim($chunk_text . " " . $digits[$i]);
        } else {
            $number_parts[] = "";
        }
        $i++;
    }

    $number_parts = array_reverse($number_parts);
    $result = implode(" ", array_filter($number_parts));
    $points = ($decimal) ? " and " . $words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10] . " Paise" : '';

    return trim($result) . " Rupees" . $points . " Only";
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
    .form-box { background: #eef; padding: 15px; margin: 20px 0; width: 50%; }
        /* Print Styles */
    @media print {
        @page {
            size: A4;
            margin: 20mm; /* Adjust margins if needed */
        }
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            font-size: 14px;
        }
        .btn, .card-header, .navbar, .sidebar, .topbar, footer {
            display: none !important; /* hide UI elements */
        }
        #receiptArea {
            width: 100% !important;
        }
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
                                                  <?php
    $transaction_no = $_REQUEST['txn_no'];
$query = mysqli_query($conn, "
    SELECT *,fee_transactions.class AS fee_class,fee_transactions.remarks AS fee_remarks FROM `fee_transactions` 
    INNER JOIN master_student_details 
        ON master_student_details.admission_no = fee_transactions.admission_number 
    WHERE `transaction_id` = '$transaction_no'
");
$row = mysqli_fetch_assoc($query);
?>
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
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
      <!-- Logo -->
      <div class="col-auto">
        <img src="images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:80px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
    </div>
    <hr class="mt-2 mb-3">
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
            <td><?= htmlspecialchars($row['fee_class']) ?> / <?= htmlspecialchars($row['section']) ?> / <?= htmlspecialchars($row['roll_no']) ?></td>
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
    <hr class="mt-2 mb-3">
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
                                    
                                </tbody>
                               
                                <tfoot>
                                    <tr>
                                        <td style="text-align:right">Amount:</th>
                                        <td>₹<span id="monthlyFee"><?= number_format($monthlyFee, 2, '.', '') ?></span></td>
                                    </tr>
                                      <tr class="bg-danger text-white">
                                        <td style="text-align:right">Prev. Due Amount:</th>
                                        <td>₹<span id="dueAmount"><?= $row['dues'] ? $row['dues'] : 0; ?></span></th>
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
                                        <td style="text-align:right"><strong>Dues</strong></td>
                                        <td>₹<span id="dues"><?= $row['dues']; ?></span></td>
                                    </tr>
                                
                                </tfoot>
                            </table>
                               <!-- Collected By & Authorized Signatory -->
                            <div style="margin-top:50px;">
                                <p><strong>Online Transaction No :</strong> <?= $row['online_txn_no']; ?></p>
                                <p><strong>Amount in words :</strong> 
   <?= amount_in_words($row['total_amount']); ?>
</p>
 <p><strong>Remarks :</strong><span><?= $row['fee_remarks']; ?></span></p>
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
                            <div style="margin-top:20px; font-size:14px;">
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
