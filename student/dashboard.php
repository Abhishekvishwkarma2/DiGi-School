<?php
    include_once('include/config.php');
    //include_once('login_check.php');
    session_start();
    $msg="";
    $admission_no=$_SESSION['admission_no'];
    $query = mysqli_query($conn,"SELECT *  FROM `master_student_details` WHERE admission_no='$admission_no'");
    $row = mysqli_fetch_assoc($query);
    $class=$row['class'];
    $section=$row['section'];
    $roll_no=$row['roll_no']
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
          <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>
                    <div id="notification"></div>
                    <!-- Content Row -->
                     <input type="hidden" id="class_id" value="<?php echo $class; ?>">
                     <input type="hidden" id="section" value="<?php echo $section; ?>">
                     <input type="hidden" id="roll_no" value="<?php echo $roll_no; ?>">
                    <div class="row">
                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                           
<h4>Attendance for <span id="monthText"></span></h4>
<canvas id="attendanceChart" width="400" height="400"></canvas>

                        </div>
                        <!-- Earnings (Monthly) Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                                <a href="employee_working.php" class="text-primary">Student</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $student; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Earnings (Monthly) Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                <a href="employee_retired.php" class="text-success">Employee (Retired)</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $retired; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users-slash fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        
                        <!-- Earnings (Monthly) Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                <a href="employee_death.php" class="text-info">Employee (Death)</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $death; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users-slash fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Earnings (Monthly) Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Salary Period Completed Total Employee</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $salary_paid; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users-slash fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-secondary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                             <a href="manage_pension_employee.php" class="text-secondary">Retiral Dues Employee</a></div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $running_pensioner; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users-slash fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
<!-- 
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Pensioner Completed Employee</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $completed_pensioner; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users-slash fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Earnings (Monthly) Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tasks
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">50%</div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- Pending Requests Card Example -->
                        <!-- <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pending Requests</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->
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
$(document).ready(function () {
    // Set current month
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    const now = new Date();
    $('#monthText').text(`${monthNames[now.getMonth()]} ${now.getFullYear()}`);
    // 🔄 Get dynamic values from inputs
    const roll_no = $('#roll_no').val();
    const section = $('#section').val();
    const class_name = $('#class_id').val();
    // Send AJAX request to get attendance data
    $.ajax({
        url: 'ajax/pie_attendance.php',
        type: 'POST',
        data: {
          roll_no: roll_no,
            section: section,
            class: class_name
        },
        dataType: 'json',
        success: function (response) {
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Present', 'Absent'],
                    datasets: [{
                        data: [response.present, response.absent],
                        backgroundColor: ['#4CAF50', '#F44336'],
                        borderColor: ['#388E3C', '#D32F2F'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        title: {
                            display: true,
                            text: `Attendance Summary - ${monthNames[now.getMonth()]} ${now.getFullYear()}`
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