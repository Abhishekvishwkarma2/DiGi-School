<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <div class="container-fluid">
        <!-- Sidebar Toggle (Mobile Only) -->
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
        </button>
  <?php
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
        <!-- School Info -->
        <div class="row w-100 align-items-center">
            <!-- Logo -->
            <div class="col-12 col-md-auto text-center text-md-left mb-2 mb-md-0">
                <img src="../admin/images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:70px;">
            </div>

            <!-- Name & Address -->
            <div class="col-12 col-md text-center text-md-left mb-2 mb-md-0">
                       <h3 class="mb-0 font-weight-bold text-uppercase">DiGi School</h3>
        <small class="d-block">Bihar , Jharkhand</small>
            </div>

            <!-- User Avatar -->
            <div class="col-12 col-md-auto text-center text-md-right">
                             <?php
                    $student_id = $_SESSION['student_id'];
                    $sql="SELECT `student_photo` FROM `master_student_details` WHERE `student_id`='$student_id'";
                    $query=mysqli_query($conn,$sql);
                    $row=mysqli_fetch_assoc($query);
                ?>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown no-arrow">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="img-profile rounded-circle" src="../admin/images/<?php echo !empty($row['student_photo']) ? $row['student_photo'] : 'images/img_avatar.png'; ?>" 
                     onerror="this.onerror=null; this.src='images/img_avatar.png';" style="height:40px; width:40px;">
            </a>
<!--             
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <img class="img-profile rounded-circle" src="images/img_avatar.png" style="height:40px; width:40px;">
                        </a> -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            
                        <a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile
                            </a>
                            <a class="dropdown-item" href="change_password.php">
                                <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i> Change Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>