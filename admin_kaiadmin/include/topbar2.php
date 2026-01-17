 <?php
    include_once('include/config.php');
    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo`,`session` FROM `master_company_info` WHERE `company_id`=1");
    $row_school=mysqli_fetch_assoc($query_school);
?>
 <nav class="navbar navbar-light bg-white fixed-top shadow-sm d-flex justify-content-between align-items-center px-3">
  <div class="d-flex align-items-center">
    <button class="btn btn-light d-lg-none me-3" id="sidebarToggle">
      <i class="fas fa-bars"></i>
    </button>
      <!-- Logo -->
      <div class="col-auto">
        <img src="images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:60px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <!-- <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small> -->
      </div>
  </div>

  <ul class="navbar-nav d-flex flex-row align-items-center mb-0">
    <li class="nav-item d-none d-lg-block mr-4">
  <a class="nav-link" href="#"> Current Session : <?php echo $row_school['session']; ?></a>
</li>
<li class="nav-item">
  <a class="nav-link p-0 ms-4" href="logout.php" title="User Profile">
    <i class="fas fa-power-off fa-sm fa-fw text-danger"></i>
  </a>
</li>
  </ul>
</nav>