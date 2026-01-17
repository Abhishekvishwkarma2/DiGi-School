<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                      <div class="row align-items-center justify-content-center text-center">
                                <?php
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
      <!-- Logo -->
      <div class="col-auto">
        <img src="../admin/images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:70px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
    </div>
                     <!-- Topbar Search -->
                     <!-- <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


                        <!-- Nav Item - User Information -->
                <?php
                    $teacher_id = $_SESSION['teacher_id'];
                    $sql="SELECT `photo` FROM `master_teacher` WHERE `teacher_id`='$teacher_id'";
                    $query=mysqli_query($conn,$sql);
                    $row=mysqli_fetch_assoc($query);
                ?>
                        <li class="nav-item dropdown no-arrow mx-2">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="img-profile rounded-circle" src="../admin/images/<?php echo !empty($row['photo']) ? $row['photo'] : 'images/img_avatar.png'; ?>" 
                     onerror="this.onerror=null; this.src='../admin/images/img_avatar.png';" style="height:40px; width:40px;">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="profile.php">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>
                <a class="dropdown-item" href="change_password.php">
                    <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                    Change Password
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="logout.php">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                    Logout
                </a>
            </div>
        </li>
                    </ul>

                </nav>