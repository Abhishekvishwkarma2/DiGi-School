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
						<h3 class="fw-bold mb-3">Attendance</h3>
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
								<a href="#">Attendance</a>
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
                                                            <th>Roll No</th>
                                                            <th>Name</th>
                                                            <th>Attendance</th>
                                                            <th>Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>SL No</th>
                                                            <th>Roll No</th>
                                                            <th>Name</th>
                                                            <th>Attendance</th>
                                                            <th>Date</th>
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
                var attendance_from_date = $('#attendance_from_date').val(); // ✅ use .val()
                var attendance_to_date = $('#attendance_to_date').val(); // ✅ use .val()
                $('#basic-datatables').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        url :"ajax/attendance.php",
                        type: "POST",
                        data: {
                            attendance_from_date: attendance_from_date,
                            attendance_to_date: attendance_to_date
                        }
                    },
                    "order": [[ 0, "asc" ]],
                    "columnDefs":[
                        {"targets":[0,1,2,3],"orderable":false},
                    ],
                    "pageLength": 20000,
                    "destroy": true
                });
            }
            //datatable();
            $('#filter').click(function(e){
                e.preventDefault();
                datatable();
            });
        });
    </script>

</body>
</html>