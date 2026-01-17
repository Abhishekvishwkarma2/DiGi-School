<?php
	include_once('include/config.php');
	session_start();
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
                        					<div class="form-group">
												<input
													type="date"
													class="form-control"
													name="attendance_from_date"
													id="attendance_from_date"
												/>
                        					</div>
										</div>
                                        <div class="col-md-4 col-lg-4">
                        					<div class="form-group">
												<input
													type="date"
													class="form-control"
													name="attendance_to_date"
													id="attendance_to_date"
												/>
                        					</div>
										</div>
                                        <div class="col-md-4 col-lg-4">
                        					<div class="form-group">
                          						<button name="filter" class="btn btn-info btn-user" id="filter">Get Data</button>
                        					</div>
										</div>
									</div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table id="basic-datatables" class="display table table-striped table-hover" >
                                                    <thead>
                                                        <tr>
                                                            <th>SL No</th>
                                                            <th>Month Paid</th>
                                                            <th>Transaction No</th>
                                                            <th>Transaction Date</th>
                                                            <th>Total Amount</th>
                                                            <th>Amount Paid</th>
                                                            <th>Dues</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>SL No</th>
                                                            <th>Month Paid</th>
                                                            <th>Transaction No</th>
                                                            <th>Transaction Date</th>
                                                            <th>Total Amount</th>
                                                            <th>Amount Paid</th>
                                                            <th>Dues</th>
                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
                                                      
                                                    </tbody>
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
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>
	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
    <script>
        $(document).ready(function() {
            function datatable(){
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                var table = $('#basic-datatables').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/fee_report.php",
                    type: "POST",
                     data: {
                        start_date: start_date,
                        end_date: end_date,
                    }
                },
                "order": [[ 0, "desc" ]], //or asc 
                // "scrollY": "400px", // scroll height for tbody
                "scrollCollapse": true,
                "paging": true,
                "columnDefs":[
                    {
                        "targets":[0,1,2,3],
                        "orderable":false, //true sorting enable
                    },
                ],
               
                "pageLength": 20000,
                "lengthMenu": [ [10, 25, 50,100, 20000], [10, 25, 50,100, "All"] ],
                "oLanguage": {
                    "sSearch": "Search By Transaction Number",
                },
                "searchPanes": {
                    "viewTotal": true, // Optional: adds total count of records
                }
                });

            }
            $('#filter').click(function(e){
                e.preventDefault();
                $('#salaryTable').DataTable().destroy();
                datatable();
            });
        });
    </script>

</body>
</html>