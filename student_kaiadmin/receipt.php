<?php
include_once('include/config.php'); // expects $conn as mysqli connection
session_start();

/**
 * Convert number to words (Indian Rupees)
 */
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

    $points = '';
    if ($decimal) {
        if ($decimal < 21) {
            $points = " and " . $words[$decimal] . " Paise";
        } else {
            $points = " and " . $words[floor($decimal / 10) * 10] . " " . $words[$decimal % 10] . " Paise";
        }
    }

    return ($result ? trim($result) : "Zero") . " Rupees" . $points . " Only";
}

// ---------------- Transaction Data ----------------
$transaction_no = $_REQUEST['txn_no'] ?? '';
$query = mysqli_query($conn, "
    SELECT fee_transactions.*,
           master_student_details.admission_no AS stu_adm_no,
           master_student_details.student_name,
           master_student_details.class,
           master_student_details.section,
           master_student_details.roll_no,
           master_student_details.father_name,
           master_student_details.f_contact_no
    FROM `fee_transactions`
    INNER JOIN master_student_details 
        ON master_student_details.admission_no = fee_transactions.admission_number 
    WHERE fee_transactions.transaction_id = '" . mysqli_real_escape_string($conn, $transaction_no) . "'
");
$row = mysqli_fetch_assoc($query);

// School Info
$query_school = mysqli_query($conn, "SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
$row_school = mysqli_fetch_assoc($query_school);

$amountPaid = (float)($row['amount_paid'] ?? 0);
$collectedBy = $_SESSION['username'] ?? 'System Generated';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
</head>
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<?php include_once('include/sidebar.php'); ?>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="main-header">
				<div class="main-header-logo">
					<!-- Logo Header -->
					<?php include_once('include/logo_header.php'); ?>
					<!-- End Logo Header -->
				</div>
				<!-- Navbar Header -->
				<?php include_once('include/topbar.php'); ?>
				<!-- End Navbar -->
			</div>
			
			<div class="container">
				<div class="page-inner">
                    <div class="page-header">
						<h3 class="fw-bold mb-3">Fee Reports</h3>
						<ul class="breadcrumbs mb-3">
							<li class="nav-home">
								<a href="#">
									<i class="icon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Reports</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Receipt</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<div class="card-title">Form Elements</div>
								</div> -->
                  				<div class="card-body">
                    				<div class="row">
                      					<div class="col-md-4 col-lg-4">
                        					<button class="btn btn-primary btn-sm" onclick="printReceipt()">🖨️ Print</button>
                        					<a href="send_receipt.php?txn_no=<?= urlencode($row['transaction_id']) ?>" class="btn btn-primary btn-sm">📧 Send Email</a>
										</div>
									</div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive" id="receiptArea">
                                                 <!-- School Logo & Info -->
                            <div class="row align-items-center justify-content-center text-center">
                                <div class="col-auto">
                                    <img src="../admin/images/<?= htmlspecialchars($row_school['school_logo']) ?>" alt="School Logo" class="img-fluid" style="height:80px;">
                                </div>
                                <div class="col-auto">
                                    <h3 class="mb-0 font-weight-bold text-uppercase"><?= htmlspecialchars($row_school['company_name']) ?></h3>
                                    <small class="d-block">
                                        <?= htmlspecialchars($row_school['address'] . ', ' . $row_school['city'] . ', ' . $row_school['state'] . ', ' . $row_school['country'] . ' - ' . $row_school['pincode']) ?>
                                    </small>
                                </div>
                            </div>
                            <hr class="mt-2 mb-3">
<?php
                             $transaction_no = $_REQUEST['txn_no'] ?? '';
$query = mysqli_query($conn, "
    SELECT fee_transactions.*,
           master_student_details.admission_no AS stu_adm_no,
           master_student_details.student_name,
           master_student_details.class,
           master_student_details.section,
           master_student_details.roll_no,
           master_student_details.father_name,
           master_student_details.f_contact_no
    FROM `fee_transactions`
    INNER JOIN master_student_details 
        ON master_student_details.admission_no = fee_transactions.admission_number 
    WHERE fee_transactions.transaction_id = '" . mysqli_real_escape_string($conn, $transaction_no) . "'
");
$row = mysqli_fetch_assoc($query);
?>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Receipt No:</th>
                                    <td><?= htmlspecialchars($row['transaction_id']) ?></td>
                                    <th>Transaction Date</th>
                                    <td><?= htmlspecialchars(date('d-m-Y', strtotime($row['transaction_date']))) ?></td>
                                </tr>
                                <tr>
                                    <th>Admission Number:</th>
                                    <td><?= htmlspecialchars($row['stu_adm_no']) ?></td>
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
                            <hr class="mt-2 mb-3">

                            <!-- Fee Heads -->
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Fee Head</th>
                                        <th>Amount (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query_fee_head = mysqli_query($conn, "SELECT * FROM `fee_payment_details` WHERE `transaction_id`='" . mysqli_real_escape_string($conn, $transaction_no) . "'");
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
                                        <td style="text-align:right">Amount:</td>
                                        <td>₹<?= number_format($monthlyFee, 2, '.', '') ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right">Late Fine:</td>
                                        <td>₹<?= number_format((float)($row['late_fine'] ?? 0), 2, '.', '') ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right">Discount (₹)</td>
                                        <td>₹<?= number_format((float)($row['discount_applied'] ?? 0), 2, '.', '') ?></td>
                                    </tr>
                                    <tr>
                                        <td style="text-align:right">Total Amount to be Paid:</td>
                                        <td>₹<?= number_format((float)($row['total_amount'] ?? 0), 2, '.', '') ?></td>
                                    </tr>
                                    <!-- <tr>
                                        <td style="text-align:right">Pay Recd. (Cash)</td>
                                        <td>₹<?= number_format((float)($row['cash'] ?? 0), 2, '.', '') ?></td>
                                    </tr> -->
                                    <tr>
                                        <td style="text-align:right">Pay Recd. (Online)</td>
                                        <td>₹<?= number_format((float)($row['online'] ?? 0), 2, '.', '') ?></td>
                                    </tr>
                                    <!-- <tr>
                                        <td style="text-align:right"><strong>Amount Paid (₹)</strong></td>
                                        <td>₹<?= number_format($amountPaid, 2, '.', '') ?></td>
                                    </tr> -->
                                    <!-- <tr>
                                        <td style="text-align:right"><strong>Online Txn No.</strong></td>
                                        <td><?= htmlspecialchars($row['online_txn_no'] ?? 'N/A') ?></td>
                                    </tr> -->
                                    <!-- <tr>
                                        <td style="text-align:right"><strong>Dues</strong></td>
                                        <td>₹<?= number_format((float)($row['dues'] ?? 0), 2, '.', '') ?></td>
                                    </tr> -->
                                     <tr>
                                        <td style="text-align:right"><strong>Remarks</strong></td>
                                        <td><?= $row['remarks']; ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <!-- Amount in words -->
                            <div style="margin-top:50px;">
                                <p><strong>Amount in words :</strong> <?= amount_in_words($amountPaid); ?></p>
                            </div>

                            <!-- Collected By & Signature -->
                            <!-- <div style="margin-top:50px; text-align:right; margin-right:50px;">
                                <p><strong>Collected By:</strong> <?= htmlspecialchars($collectedBy) ?></p>
                                <p style="margin-top:60px;"><strong>Authorized Signatory</strong></p>
                            </div> -->

                            <!-- Notes -->
                            <div style="margin-top:20px; font-size:14px;">
                                <strong>Notes:</strong>
                                <ul style="margin-top:5px; padding-left:20px;">
                                    <li>Fees once paid will not be refunded.</li>
                                    <li>Please retain this receipt for future reference.</li>
                                    <li>Late fine is applicable after due date.</li>
                                    <li>This is a system generated receipt hence it is not any signature.</li>
                                </ul>
                            </div>
                                            </div>
                                        </div>
                                    </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>
	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
    <script>
function printReceipt() {
    var printContents = document.getElementById("receiptArea").innerHTML;
    var w = window.open('', '', 'height=800,width=1000');
    w.document.write('<html><head><title>Fee Receipt</title>');
    w.document.write('<style>body{font-family:Arial;} table{border-collapse:collapse;width:100%;} th,td{border:1px solid #ccc;padding:6px;text-align:left;} th{background:#f4f4f4;}</style>');
    w.document.write('</head><body>');
    w.document.write(printContents);
    w.document.write('</body></html>');
    w.document.close();
    w.print();
}
</script>

</body>
</html>