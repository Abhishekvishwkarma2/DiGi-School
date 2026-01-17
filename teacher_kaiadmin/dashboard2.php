<?php
    include_once('include/config.php');
    //include_once('login_check.php');
    session_start();
    $msg="";
    $query_student = mysqli_query($conn,"SELECT COUNT(*) AS student FROM `master_student_details` WHERE 1");
    $row_student = mysqli_fetch_assoc($query_student);
    $student = $row_student['student'];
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
					<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
						<div>
							<h3 class="fw-bold mb-3">Dashboard</h3>
							<!-- <h6 class="op-7 mb-2">Free Bootstrap 5 Admin Dashboard</h6> -->
						</div>
						<!-- <div class="ms-md-auto py-2 py-md-0">
							<a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
							<a href="#" class="btn btn-primary btn-round">Add Customer</a>
						</div> -->
					</div>
					<!-- <div class="row">
						
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body ">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-primary bubble-shadow-small">
												<i class="fas fa-users"></i>
											</div>
										</div>
										<div class="col col-stats ms-3 ms-sm-0">
											<div class="numbers">
												<p class="card-category">Visitors</p>
												<h4 class="card-title">1,294</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-info bubble-shadow-small">
												<i class="fas fa-user-check"></i>
											</div>
										</div>
										<div class="col col-stats ms-3 ms-sm-0">
											<div class="numbers">
												<p class="card-category">Subscribers</p>
												<h4 class="card-title">1303</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-success bubble-shadow-small">
												<i class="fas fa-luggage-cart"></i>
											</div>
										</div>
										<div class="col col-stats ms-3 ms-sm-0">
											<div class="numbers">
												<p class="card-category">Sales</p>
												<h4 class="card-title">$ 1,345</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-sm-6 col-md-3">
							<div class="card card-stats card-round">
								<div class="card-body">
									<div class="row align-items-center">
										<div class="col-icon">
											<div class="icon-big text-center icon-secondary bubble-shadow-small">
												<i class="far fa-check-circle"></i>
											</div>
										</div>
										<div class="col col-stats ms-3 ms-sm-0">
											<div class="numbers">
												<p class="card-category">Order</p>
												<h4 class="card-title">576</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> -->
					<div class="row">
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Doughnut Chart</div>
								</div>
								<div class="card-body">
									<div class="chart-container">
										<h2>Attendance for <span id="monthText"></span></h2>
                                		<canvas id="attendanceChart" width="400" height="400"></canvas>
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
	<!-- Chart JS -->
	<script src="assets/js/plugin/chart.js/chart.min.js"></script>
		<!-- Chart Circle -->
	<script src="assets/js/plugin/chart-circle/circles.min.js"></script>
	<script>
$(document).ready(function () {
    // Set current month
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    const now = new Date();
    $('#monthText').text(`${monthNames[now.getMonth()]} ${now.getFullYear()}`);

    // Send AJAX request to get attendance data
    $.ajax({
        url: 'ajax/pie_attendance.php',
        type: 'POST',
        data: {
            roll_no: '71',      // Replace dynamically
            section: 'A',
            class: 'II'
        },
        dataType: 'json',
        success: function (response) {
            doughnutChart = document.getElementById('doughnutChart').getContext('2d');
            	var myDoughnutChart = new Chart(doughnutChart, {
			type: 'doughnut',
			data: {
				datasets: [{
                        data: [response.present, response.absent],
                        backgroundColor: ['#4CAF50', '#F44336'],
                        borderColor: ['#388E3C', '#D32F2F'],
                        borderWidth: 1
                    }],

				labels: ['Present', 'Absent'],
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
				},
				 title: {
                            display: true,
                            text: `Attendance Summary - ${monthNames[now.getMonth()]} ${now.getFullYear()}`
                        },
				layout: {
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				}
			}
		});
        },
        error: function () {
            alert("Failed to fetch attendance data.");
        }
    });
});
</script>
</body>
</html>