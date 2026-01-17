<?php
    include_once('include/config.php');

   $msg = "";
   // === Generate Voucher Number ===
if (!isset($_GET['id'])) {
    die("Invalid request");
}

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
						<h3 class="fw-bold mb-3">Receipt Voucher Print</h3>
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
								<a href="#">Receipt Voucher</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Receipt Voucher Print</a>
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
                                    <?php echo $msg; ?>
                                    <?php 
                                        $id = intval($_GET['id']);
                                        $sql = "SELECT * FROM receipt_voucher WHERE receipt_voucher_id='$id'";
                                        $res = mysqli_query($conn, $sql);
                                        $row = mysqli_fetch_assoc($res);
                                    ?>
                                    <div class="voucher-box">
                                        <h2>Receipt Voucher</h2>
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <tr>
                                            <td><b>Account Heaad:</b> <?= $row['account_head']; ?></td>    
                                            <td><b>Voucher No:</b> <?= $row['voucher_no']; ?></td>
                                                
                                            </tr>
                                            <tr>
                                                <td><b>Date:</b> <?= $row['voucher_date']; ?></td>
                                                <td><b>Session:</b> <?= $row['session_year']; ?></td>
                                            </tr>
                                        </table>

                                        <h3>Payer Details</h3>
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <tr><td><b>Name:</b></td><td><?= $row['payer_name']; ?></td></tr>
                                            <tr><td><b>Contact:</b></td><td><?= $row['payer_contact']; ?></td></tr>
                                            <tr><td><b>Purpose:</b></td><td><?= $row['payment_reason']; ?></td></tr>
                                        </table>
                                        <?php if ($row['receipt_mode'] != "Cash") { ?>
                                        <h3>Bank / Transaction Details</h3>
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <tr><td><b>Bank:</b></td><td><?= $row['bank_name']; ?></td></tr>
                                            <tr><td><b>Branch:</b></td><td><?= $row['branch_name']; ?></td></tr>
                                            <tr><td><b>IFSC:</b></td><td><?= $row['account_ifsc']; ?></td></tr>
                                            <tr><td><b>Transaction ID:</b></td><td><?= $row['transaction_id']; ?></td></tr>
                                            <tr><td><b>Txn Date:</b></td><td><?= $row['transaction_date']; ?></td></tr>
                                        </table>
                                        <?php } ?>
                                        <h3>Receipt Details</h3>
                                        <table id="basic-datatables" class="display table table-striped table-hover">    
                                            <tr>
                                                <td><b>Total Amount</b></td>
                                                <td class="amount"><?= number_format($row['amounts'], 2); ?></td>
                                            </tr>
                                            <!-- <tr>
                                                <td><b>Advance/Adjustment</b></td>
                                                <td class="amount"><?= number_format($row['advance_adjustment'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td><b>Net Amount</b></td>
                                                <td class="amount"><b><?= number_format($row['net_amount'], 2); ?></b></td>
                                            </tr> -->
                                        </table>
                                        <div>
                                            <p><b>Prepared By:</b> <?= $row['prepared_by']; ?></p>
                                            <p><b>Remarks:</b> <?= $row['remarks']; ?></p>
                                            <p style="text-align:right;"><i>Authorized Signatory</i></p>
                                        </div>
                                    </div>
                                    <br>
                                    <center><button class="btn btn-success" onclick="printVoucher()">Print Receipt</button></center>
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
function printVoucher() {
    var printContents = document.querySelector('.voucher-box').outerHTML;

    var printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Receipt Voucher</title>');
    printWindow.document.write('<style>');
    
    /* === A5 Paper Print Setup === */
    printWindow.document.write('@page { size: A5 portrait; margin: 10mm; }');
    printWindow.document.write('body{ font-family: Arial, sans-serif; margin:0; padding:0;}');
    printWindow.document.write('.voucher-box { border:2px solid #000; padding:15px; width:100%; box-sizing:border-box;}');
    printWindow.document.write('h2 { text-align:center; margin-bottom:10px;}');
    printWindow.document.write('table { width:100%; border-collapse: collapse; margin-top:10px;}');
    printWindow.document.write('td,th { padding:6px; border:1px solid #000; font-size:12px;}');
    printWindow.document.write('.amount { text-align:right;}');
    printWindow.document.write('.footer { margin-top:20px; font-size:12px;}');
    
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContents);
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    // Trigger print
    printWindow.print();
}
               
    </script>
</body>
</html>