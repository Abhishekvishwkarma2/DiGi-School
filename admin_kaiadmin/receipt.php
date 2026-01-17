<?php
include_once('include/config.php'); // expects $conn as mysqli connection

$msg="";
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
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
    <style>
        .school_logo{
        width:50px;
    }
    </style>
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
						<h3 class="fw-bold mb-3">Receipt</h3>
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
								<a href="#">Pay Fees & Report</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Report</a>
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
                                    <div id="msg"><?php echo $msg; ?></div>
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                            <div class="row mb-3">
                                                <div class="col-md-12 ms-md-auto py-2 py-md-0">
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
                                                <button class="btn btn-primary btn-sm" onclick="printReceipt()">🖨️ Print</button>
                                                <a href="send_receipt.php?txn_no=<?= urlencode($row['transaction_id']) ?>" 
                                                class="btn btn-warning btn-sm">📧 Send Email</a>
                                                <a href="student_fee.php" 
                                                class="btn btn-success btn-sm">New (Pay Fees)</a> 
                                            </div>
                                        </div>
                                        <div class="table-responsive" id="receiptArea">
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
                                        <div class="row">
                                            <div class="col-md-12">
                                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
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
                                            </div>
                                        </div>   
                                        <hr class="mt-2 mb-3">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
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
                                                        <td>₹<span id="dueAmount"><?= $row['previous_dues'] ? $row['previous_dues'] : 0; ?></span></th>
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
                                        </div>
                                        <!-- Collected By & Authorized Signatory -->
                                        <div style="margin-top:50px;">
                                            <p><strong>Online Transaction No :</strong> <?= $row['online_txn_no']; ?></p>
                                            <p><strong>Amount in words :</strong> 
                                                <?= amount_in_words($row['total_amount']); ?>
                                            </p>
                                            <p><strong>Remarks :</strong><span><?= $row['fee_remarks']; ?></span></p>
                                        </div>
                                        <?php 
                                            if($row['collected_by'] != 'student'){
                                        ?>
                                            <div style="margin-top:50px; text-align:right; margin-right:50px;">
                                                <p><strong>Collected By:</strong> 
                                                    <?= htmlspecialchars($_SESSION['username'] ?? 'System') ?>
                                                </p>
                                                <p style="margin-top:60px;">
                                                    <strong>Authorized Signatory</strong>
                                                </p>
                                            </div>
                                        <?php } ?>
                                        <!-- Notes Section -->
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
                                </form>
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
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // reload to restore scripts
}
</script>
</body>
</html>