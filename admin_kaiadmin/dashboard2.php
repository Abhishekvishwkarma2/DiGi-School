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
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
          <div class="container-fluid mt-4">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>
                    <div id="notification"></div>
                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xs-4 col-sm-4 col-md- mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                                Total Student</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $student; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                          <div class="col-xs-4 col-sm-4 col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                              Total Male</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $male; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4 col-sm-4 col-md- mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                                Total Female</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $female; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                    <div class="row">
                        <div class="col-xl-4 col-sm-4 col-md-4 col-lg-4 mb-4">
                            <div class="card shadow p-4">
                                <canvas id="collectionChart" width="400" height="400"></canvas>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-4 col-md-4 col-lg-4 mb-4">
                            <div class="card shadow p-4">
                                <canvas id="voucherChart" width="400" height="400"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- <div class="col-xl-12 col-sm-12 col-md-12 col-lg-12 mb-4">
                            <div class="card shadow p-4">
                                <div id="chartsContainer"></div>
                            </div>
                        </div> -->
                    </div>
                    <div class="row">
                        <div class="col-xl-12 col-md-12 mb-4">
                            <canvas id="classChart" width="400" height="400"></canvas>
                        </div>  
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>


var myBarChart = new Chart(barChart, {
			type: 'bar',
			data: {
				labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
				datasets : [{
					label: "Sales",
					backgroundColor: 'rgb(23, 125, 255)',
					borderColor: 'rgb(23, 125, 255)',
					data: [3, 2, 9, 5, 4, 6, 4, 6, 7, 8, 7, 4],
				}],
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true
						}
					}]
				},
			}
		});


$(document).ready(function() {
    $.ajax({
        url: 'ajax/get_students_per_class.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            const ctx = document.getElementById('classChart').getContext('2d');
            const classChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Students per Class',
                        data: data.counts,
                        backgroundColor: '#36A2EB'
                    }]
                },
                options: {
				responsive: true, 
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true
						}
					}]
				},
			}
                }
            });
        },
        error: function(err) {
            console.error('AJAX Error:', err);
        }
    });
    $.ajax({
        url: "ajax/get_collection.php",
        method: "GET",
        dataType: "json",
        success: function(data) {
            let totalCash = data.total_cash ? parseFloat(data.total_cash) : 0;
            let totalOnline = data.total_online ? parseFloat(data.total_online) : 0;

            let ctx = document.getElementById("collectionChart").getContext("2d");

            new Chart(ctx, {
                type: "pie",
                data: {
                    labels: ["Cash", "Online"],
                    datasets: [{
                        data: [totalCash, totalOnline],
                        backgroundColor: ["#28a745", "#007bff"],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: "bottom",
                        },
                        title: {
                            display: true,
                            text: "Today's Fee Collection"
                        }
                    }
                }
            });
        }
    });
      $.ajax({
        url: "ajax/get_vouchers.php",
        method: "GET",
        dataType: "json",
        success: function(data) {
            let payment = data.payment_total ? parseFloat(data.payment_total) : 0;
            let receipt = data.receipt_total ? parseFloat(data.receipt_total) : 0;

            let ctx = document.getElementById("voucherChart").getContext("2d");

            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: ["Payment Voucher", "Receipt Voucher"],
                    datasets: [{
                        label: "Total Amount",
                        data: [payment, receipt],
                        backgroundColor: ["#dc3545", "#28a745"] // red, green
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: "Today's Voucher Totals"
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    });
   
});
</script>

</body>

</html>