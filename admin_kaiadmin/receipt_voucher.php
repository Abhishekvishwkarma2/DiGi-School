<?php
include_once('include/config.php');

$msg = "";

// === Generate Voucher Number ===
// Step 1: Find financial year (April - March)
$query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
$row_session=mysqli_fetch_assoc($query_session);
$fin_year=$row_session['session'];
// Step 2: Get last receipt number for this financial year
$sql = "SELECT voucher_no FROM receipt_voucher 
        WHERE session_year='$fin_year' 
        ORDER BY receipt_voucher_id DESC LIMIT 1";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);

    // Extract last 4 digits
    preg_match('/(\d{4})$/', $row['voucher_no'], $matches);
    $last_no = isset($matches[1]) ? (int)$matches[1] : 0;

    $next_no = str_pad($last_no + 1, 4, '0', STR_PAD_LEFT);
} else {
    $next_no = "0001";
}

// Step 3: Build new receipt voucher number
$voucher_no =  $fin_year . "/" . $next_no;

if (isset($_POST['register'])) {
    $account_head = $_POST['account_head'];
    $voucher_no = $_POST['voucher_no'];
    $voucher_date = $_POST['voucher_date'];
    $session_year = $_POST['session_year'];
    $receipt_mode = $_POST['receipt_mode'];

    $payer_name = $_POST['payer_name'];
    $payer_contact = $_POST['payer_contact'];
    $payment_reason = $_POST['payment_reason'];

    $bank_name = $_POST['bank_name'];
    $branch_name = $_POST['branch_name'];
    $account_ifsc = $_POST['account_ifsc'];
    $transaction_id = $_POST['transaction_id'];
    $transaction_date = $_POST['transaction_date'];

    $particulars = $_POST['particulars'];
    $amounts = $_POST['amounts'];
  

    $prepared_by = $_POST['prepared_by'];
    $verified_by = $_POST['verified_by'];
    $received_from = $_POST['received_from'];
    $remarks = $_POST['remarks'];

    $gst_details = $_POST['gst_details'];
    $reference_doc = $_POST['reference_doc'];
    $narration = $_POST['narration'];

    $sql = "INSERT INTO receipt_voucher (
                voucher_no, voucher_date, session_year, receipt_mode,
                payer_name, payer_contact, payment_reason,
                bank_name, branch_name, account_ifsc, transaction_id, transaction_date,
                particulars, amounts, total_amount, net_amount, 
                prepared_by, verified_by, received_from, remarks,
                gst_details, reference_doc, narration,account_head
            ) VALUES (
                '$voucher_no', '$voucher_date', '$session_year', '$receipt_mode',
                '$payer_name', '$payer_contact', '$payment_reason',
                '$bank_name', '$branch_name', '$account_ifsc', '$transaction_id', '$transaction_date',
                '$particulars', '$amounts','$amounts','$amounts',
                '$prepared_by', '$verified_by', '$received_from', '$remarks',
                '$gst_details', '$reference_doc', '$narration','$account_head'
            )";

    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        header("Location: receipt_voucher_print.php?id=" . $last_id);
        exit;
    } else {
        $msg = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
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
						<h3 class="fw-bold mb-3">Receipt Voucher</h3>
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
								<a href="#">Generate Receipt Voucher</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Receipt Voucher</a>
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
                                        <div class="col-md-12">
                                           <?php echo $msg; ?>
                                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                                                <!-- 1. Voucher Information -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Voucher Information</legend>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-3">
                                                            <label>Account Head</label>
                                                            <select class="form-control" name="account_head">
                                                                <option label="Select Account Head"></option>
                                                            <?php
                                                                $quey_account_head=mysqli_query($conn,"SELECT * FROM `master_account_head` WHERE `type`='Receipt'");
                                                                while($row_account_head=mysqli_fetch_assoc($quey_account_head)){
                                                            ?>
                                                            <option value="<?php echo $row_account_head['account_head']; ?>"><?php echo $row_account_head['account_head']; ?></option>
                                                            <?php
                                                                }
                                                            ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Voucher No.</label>
                                                            <input type="text" class="form-control" name="voucher_no" value="<?php echo $voucher_no; ?>" readonly>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Voucher Date</label>
                                                            <input type="date" class="form-control" name="voucher_date" required>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Session / Financial Year</label>
                                                            <select class="form-control" name="session_year" required>
                                                                <option value="">Select</option>
                                                                <?php
                                                                $query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
                                                                while($row_session=mysqli_fetch_assoc($query_session)){
                                                                ?>
                                                                <option value="<?php echo $row_session['session']; ?>"><?php echo $row_session['session']; ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Receipt Mode</label>
                                                        <select class="form-control" name="receipt_mode" required>
                                                            <option value="">Select</option>
                                                            <option value="Cash">Cash</option>
                                                            <option value="Bank">Bank</option>
                                                        </select>
                                                    </div>
                                                </fieldset>

                                                <!-- 2. Payer Details -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Payer Details</legend>
                                                    <div class="form-group">
                                                        <label>Received By</label>
                                                        <input type="text" class="form-control" name="payer_name" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Address / Contact No.</label>
                                                        <input type="text" class="form-control" name="payer_contact">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Payment Purpose / Reason</label>
                                                        <textarea class="form-control" name="payment_reason"></textarea>
                                                    </div>
                                                </fieldset>

                                                <!-- 3. Bank / Transaction Details -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Bank / Transaction Details (if not Cash)</legend>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>Bank Name</label>
                                                            <input type="text" class="form-control" name="bank_name">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Branch Name</label>
                                                            <input type="text" class="form-control" name="branch_name">
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>Account No. / IFSC</label>
                                                            <input type="text" class="form-control" name="account_ifsc">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Cheque No. / UTR / Transaction ID</label>
                                                            <input type="text" class="form-control" name="transaction_id">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Cheque / Transaction Date</label>
                                                        <input type="date" class="form-control" name="transaction_date">
                                                    </div>
                                                </fieldset>

                                                <!-- 4. Receipt Details -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Receipt Details</legend>
                                                    <div id="particularsSection">
                                                        <div class="form-row mb-2">
                                                            <div class="col-md-8">
                                                                <input type="text" class="form-control" name="particulars" placeholder="Particulars (e.g. Tuition Fees)">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="number" class="form-control" name="amounts" placeholder="Amount">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <!-- 5. Authorization & Acknowledgement -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Authorization & Acknowledgement</legend>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-4">
                                                            <label>Prepared By</label>
                                                            <input type="text" class="form-control" name="prepared_by" value="<?php echo $_SESSION['username']; ?>">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Verified / Approved By</label>
                                                            <input type="text" class="form-control" name="verified_by">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>Received From (Payer’s Signature)</label>
                                                            <input type="text" class="form-control" name="received_from">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Remarks / Notes</label>
                                                        <textarea class="form-control" name="remarks"></textarea>
                                                    </div>
                                                </fieldset>

                                                <!-- Optional -->
                                                <fieldset class="border p-3 mb-3">
                                                    <legend class="w-auto px-2">Optional</legend>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>GST / Tax Details</label>
                                                            <input type="text" class="form-control" name="gst_details">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Reference Document (Invoice / Admission / Bill No.)</label>
                                                            <input type="text" class="form-control" name="reference_doc">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Narration</label>
                                                        <textarea class="form-control" name="narration"></textarea>
                                                    </div>
                                                </fieldset>

                                                <div class="mt-3">
                                                    <button class="btn btn-primary" name="register">Submit</button>
                                                </div>
                                            </form>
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
</body>
</html>