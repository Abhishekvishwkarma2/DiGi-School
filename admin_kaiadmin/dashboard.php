<?php
    include_once('include/config.php');
    include_once('login_check.php');
    
    $msg="";
    $query_student = mysqli_query($conn,"SELECT COUNT(*) AS student FROM `master_student_details` WHERE 1");
    $row_student = mysqli_fetch_assoc($query_student);
    $student = $row_student['student'];

    $query_male = mysqli_query($conn,"SELECT COUNT(*) AS male FROM `master_student_details` WHERE `gender`='Male'");
    $row_male = mysqli_fetch_assoc($query_male);
    $male = $row_male['male'];

    $query_female = mysqli_query($conn,"SELECT COUNT(*) AS female FROM `master_student_details` WHERE `gender`='Female'");
    $row_female = mysqli_fetch_assoc($query_female);
    $female = $row_female['female'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
	<style>
		.chart-container {
    height: 350px !important;
    position: relative !important;
    width: 100% !important;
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
					<div class="row">
						
						<div class="col-sm-6 col-md-4">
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
												<p class="card-category">Total Student</p>
												<h4 class="card-title"><?php echo $student; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-4">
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
												<p class="card-category">Total Male</p>
												<h4 class="card-title"><?php echo $male; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-4">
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
												<p class="card-category">Total Female</p>
												<h4 class="card-title"><?php echo $female; ?></h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Today's Fee Collection</div>
								</div>
								<div class="card-body">
									<div class="chart-container">
                                		<canvas id="fee_collection_chart" width="400" height="400"></canvas>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Today's Voucher Total</div>
								</div>
								<div class="card-body">
									<div class="chart-container">
                                		<canvas id="voucher_total" width="400" height="400"></canvas>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">Bar Chart</div>
								</div>
								<div class="card-body">
									<div class="chart-container">
										<h2>Attendance for <span id="monthText"></span></h2>
                                		<canvas id="attendanceChart"></canvas>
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
$(document).ready(function() {
    $.ajax({
        url: 'ajax/get_students_per_class.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            doughnutChart = document.getElementById('attendanceChart').getContext('2d');
		var myDoughnutChart = new Chart(doughnutChart, {
			type: 'bar',
			data: {
				datasets: [{
                        label: 'Students per Class',
                        data: data.counts,
                        backgroundColor: '#36A2EB'
                    }],

				labels: data.labels
			},
			options: {
				responsive: true, 
				scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Number of Students'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Class'
                            }
                        }
                    },
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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
        error: function(err) {
            console.error('AJAX Error:', err);
        }
    });
	//Fee Collection
    $.ajax({
        url: "ajax/get_collection.php",
        method: "GET",
        dataType: "json",
        success: function(data) {
			let totalCash = data.total_cash ? parseFloat(data.total_cash) : 0;
            let totalOnline = data.total_online ? parseFloat(data.total_online) : 0;
           	var pieChart = document.getElementById('fee_collection_chart').getContext('2d');
			var myPieChart = new Chart(pieChart, {
			type: 'doughnut',
			data: {
				datasets: [{
                        data: [totalCash, totalOnline],
                        backgroundColor: ["#28a745", "#007bff"],
                    }],
				labels: ['Cash', 'Online'] 
			},
			options : {
				responsive: true, 
				maintainAspectRatio: false,
				legend: {
					position : 'bottom',
					labels : {
						fontColor: 'rgb(154, 154, 154)',
						fontSize: 11,
						usePointStyle : true,
						padding: 20
					}
				},
                title: {
                            display: true,
                            text: "Today's Fee Collection"
                        },
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				tooltips: false,
				layout: {
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				}
			}
		})
        }
    });

	  $.ajax({
        url: "ajax/get_vouchers.php",
        method: "GET",
        dataType: "json",
        success: function(data) {
            let payment = data.payment_total ? parseFloat(data.payment_total) : 0;
            let receipt = data.receipt_total ? parseFloat(data.receipt_total) : 0;

             var barChart = document.getElementById('voucher_total').getContext('2d');
    var myBarChart = new Chart(barChart, {
			type: 'bar',
			data: {
				labels: ["Payment Voucher", "Receipt Voucher"],
				datasets: [{
                        label: "Total Amount",
                        data: [payment, receipt],
                        backgroundColor: ["#dc3545", "#28a745"] // red, green
                }],
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
                  plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: "Today's Voucher Totals"
                        }
                    },
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true
						}
					}]
				},
			}
		});
        }
    });


   
   
});
</script>


	
</body>
</html>