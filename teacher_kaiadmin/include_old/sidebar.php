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
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance">
                    <span>Attendance</span>
                </a>
                <div id="collapseAttendance" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="attendance">Attendance</a>
                        <a class="collapse-item" href="view_attendance">View Attendance</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAssignment">
                    <span>Home Work / Assignment</span>
                </a>
                <div id="collapseAssignment" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="add_assignment">Add Assignment</a>
                        <a class="collapse-item" href="assignment">Assignment</a>
                    </div>
                </div>
            </li>
            <!-- <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNotice">
                    <span>Notice</span>
                </a>
                <div id="collapseNotice" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="add_notice">Add Notice</a>
                        <a class="collapse-item" href="notice">Notice</a>
                    </div>
                </div>
            </li> -->
        </ul>