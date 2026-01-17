<?php
include_once('include/config.php');
$msg = "";
$data = [];

if (isset($_POST['filter'])) {
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date   = mysqli_real_escape_string($conn, $_POST['end_date']);

    // Query: Sum cash and bank between selected dates
    $sql = "
        SELECT SUM(cash) AS total_cash, SUM(online) AS total_bank FROM fee_transactions
        WHERE DATE(transaction_date) BETWEEN '$start_date' AND '$end_date'
    ";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $data = [
            'from'       => $start_date,
            'to'         => $end_date,
            'total_cash' => $row['total_cash'] ?? 0,
            'total_bank' => $row['total_bank'] ?? 0
        ];
    } else {
        $msg = "<div class='alert alert-warning'>No records found!</div>";
    }
//payment
      $sql_payment = "
        SELECT SUM(CASE WHEN payment_mode = 'Cash' THEN amounts ELSE 0 END) AS cash, SUM(CASE WHEN payment_mode <> 'Cash' THEN amounts ELSE 0 END) AS bank FROM payment_voucher WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    ";
    $res_payment = mysqli_query($conn, $sql_payment);

    if ($res_payment && mysqli_num_rows($res) > 0) {
        $row_payment = mysqli_fetch_assoc($res_payment);
        $data_payment = [
            'from'       => $start_date,
            'to'         => $end_date,
            'total_cash' => $row_payment['cash'] ?? 0,
            'total_bank' => $row_payment['bank'] ?? 0
        ];
    } else {
        $msg = "<div class='alert alert-warning'>No records found!</div>";
    }
    //receipt
     $sql_receipt = "
        SELECT SUM(CASE WHEN receipt_mode = 'Cash' THEN amounts ELSE 0 END) AS cash, SUM(CASE WHEN receipt_mode <> 'Cash' THEN amounts ELSE 0 END) AS bank FROM receipt_voucher WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    ";
    $res_receipt = mysqli_query($conn, $sql_receipt);

    if ($res_receipt && mysqli_num_rows($res) > 0) {
        $row_receipt = mysqli_fetch_assoc($res_receipt);
        $data_receipt = [
            'from'       => $start_date,
            'to'         => $end_date,
            'total_cash' => $row_receipt['cash'] ?? 0,
            'total_bank' => $row_receipt['bank'] ?? 0
        ];
    } else {
        $msg = "<div class='alert alert-warning'>No records found!</div>";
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
						<h3 class="fw-bold mb-3">Daily Cash/Bank</h3>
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
								<a href="#">Daily Cash/Bank</a>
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
                                    <form method="post" autocomplete="off">
                    				    <div class="row align-items-end">
                            				<div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                     <input class="form-control" type="date" id="start_date" name="start_date" 
                                           value="<?= isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                   <input class="form-control" type="date" id="end_date" name="end_date" 
                                           value="<?= isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-3">
                        					    <div class="form-group">
                                                   <button name="filter" class="btn btn-info btn-user" id="filter">Get Data</button>
                                                </div>
                                            </div>
									    </div>
                                    </form>
						 			<div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table id="basic-datatables" class="display table table-striped table-hover" >
												  <thead>
                                        <tr>
                                            <th>Mode</th>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Cash</th>
                                            <th>Bank</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($data)) { ?>
                                            <tr>
                                                <td>Fees</td>
                                                <td><?= htmlspecialchars($data['from']); ?></td>
                                                <td><?= htmlspecialchars($data['to']); ?></td>
                                                <td><?= number_format($data['total_cash'], 2); ?></td>
                                                <td><?= number_format($data['total_bank'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Receipt</td>
                                                <td><?= htmlspecialchars($data['from']); ?></td>
                                                <td><?= htmlspecialchars($data['to']); ?></td>
                                                <td><?= number_format($data_receipt['total_cash'], 2); ?></td>
                                                <td><?= number_format($data_receipt['total_bank'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Payment</td>
                                                <td><?= htmlspecialchars($data['from']); ?></td>
                                                <td><?= htmlspecialchars($data['to']); ?></td>
                                                <td><?= number_format($data_payment['total_cash'], 2); ?></td>
                                                <td><?= number_format($data_payment['total_bank'], 2); ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-right">Total</th>
                                            <th></th> <!-- Cash Total -->
                                            <th></th> <!-- Bank Total -->
                                        </tr>
                                    </tfoot>
                        						</table>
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
$(document).ready(function () {
    $('#salaryTable').DataTable({
        dom: 'Bfrtip',  // Show buttons on top
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Daily_Cash_Bank_Report',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'print',
                title: 'Daily Cash/Bank Report',
                text: '<i class="fas fa-print"></i> Print',
                className: 'btn btn-primary btn-sm'
            }
        ],
        paging: false,   // No pagination (since you just show totals)
        searching: false,
        ordering: false,
          footerCallback: function (row, data, start, end, display) {
        var api = this.api();
        var intVal = function (i) {
            return typeof i === 'string'
                ? i.replace(/[\$,]/g, '') * 1
                : typeof i === 'number'
                ? i
                : 0;
        };

        var totalCash = api.column(3, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);
        var totalBank = api.column(4, { page: 'current' }).data().reduce((a, b) => intVal(a) + intVal(b), 0);

        $(api.column(3).footer()).html(totalCash.toFixed(2));
        $(api.column(4).footer()).html(totalBank.toFixed(2));
    }
    });
});
</script>
</body>
</html>