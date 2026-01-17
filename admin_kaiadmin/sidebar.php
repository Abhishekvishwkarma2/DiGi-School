<style>
    /* .sidebar-dark .nav-item.active .nav-link {
        color: #000 !important;
        background-color: #fff !important;
        border-top-left-radius: 30px;
        border-bottom-left-radius: 30px;
    }
    .sidebar-dark .nav-item.active .nav-link i {
        color: #000 !important;
    }    */
   .sidebar {
        overflow-y: auto;
        max-height: 100vh;
        position: sticky;
        top: 0;
        width:290px !important;
    }
    .sidebar .nav-item .collapse .collapse-inner .collapse-item, .sidebar .nav-item .collapsing .collapse-inner .collapse-item {
        padding: .5rem 1rem;
        margin: 0 .5rem;
        display: block;
        color: #3a3b45;
        text-decoration: none;
        border-radius: .35rem;
        white-space: nowrap;
        border-top-left-radius: 30px;
        border-bottom-left-radius: 30px;
    }
    @media (max-width: 768px) {
        .sidebar .collapse {
            position: relative !important;
            width: 100% !important;
            top: 0 !important;
            left: 0 !important;
            z-index: 1;
            box-shadow: none;
            background: #fff;
            border-radius: 0.35rem;
            margin-left: 0 !important;
        }
        .sidebar .collapse-inner {
            padding: 0.5rem 1rem;
            background-color: #f8f9fc; /* Optional: light background for collapse */
        }
        .sidebar .nav-item .collapse-item {
            color: #4e73df !important;
            display: block;
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
        }
        .sidebar .nav-link.collapsed[aria-expanded="true"] {
            background-color: #e3e6f0; /* Optional: indicate open item */
        }
    }
</style>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
<div class="sidebar-brand-text mx-3 text-center">
    <!-- <img src="images/jmada_logo.png" /> -->
                    <span class="text-white" style="font-size: 20px;
                    font-weight: 600;">DiGi-School</span>
                    
                </div>
            <!-- Sidebar - Brand -->
              
               

            <!-- </a> -->

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="change_password.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Change Password</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="student_fee.php?admission_no=<?php echo $_SESSION['admission_no']; ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Pay fee</span>
                </a>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link" href="print_receipt.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Print Receipt</span>
                </a>
            </li> -->
            <li class="nav-item">
                <a class="nav-link" href="fee_report.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Fee Report</span>
                </a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="apply_tc.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Apply TC</span>
                </a>
            </li>
        </ul>