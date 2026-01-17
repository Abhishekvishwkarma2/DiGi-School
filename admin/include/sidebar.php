
<?php
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT `role` FROM `master_admin` WHERE `username`='$username'");
$row = mysqli_fetch_assoc($query);
$role = $row['role'];
?>
<nav id="sidebar">
       <div class="sidebar-brand-text">
    <a href="#" style="color: white; font-weight: 600; font-size: 20px; padding-left: 20px; text-decoration: none; user-select: none;">
      DiGi-School <small style="font-weight: normal; font-size: 12px; display: block;margin-left:32px;">by IDS PVT LTD</small>
    </a>
  </div>
      <ul class="nav flex-column accordion" id="accordionSidebar">
         <li class="nav-item">
        <a class="nav-link" href="dashboard">
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Configuration Master - only admin -->
    <?php if ($role === 'admin') { ?>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo">
            <span>Configuration Master</span>
        </a>
        <div id="collapseTwo" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="company">Company</a>
                <a class="collapse-item" href="class">Class</a>
                <a class="collapse-item" href="section">Section</a>
                <a class="collapse-item" href="category">Fee Category</a>
                <a class="collapse-item" href="house">House</a>
                <a class="collapse-item" href="caste">Caste</a>
                <a class="collapse-item" href="family">Family</a>
                <a class="collapse-item" href="vehicle">Vehicle</a>
                <a class="collapse-item" href="route">Route</a>
                <a class="collapse-item" href="fee_heads">Fee Head</a>
                <a class="collapse-item" href="printer">Printer</a>
                <a class="collapse-item" href="account_head">Account Head</a>
            </div>
        </div>
    </li>
    <?php } ?>

    <!-- Fee Configuration -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePlan">
            <span>Fee Configuration</span>
        </a>
        <div id="collapsePlan" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <?php if ($role === 'admin') { ?>
                    <a class="collapse-item" href="fee_plan">Fee Setup</a>
                    <a class="collapse-item" href="route_plan">Transport</a>
                    <a class="collapse-item" href="fee_details">Fee Details</a>
                <?php } else { ?>
                    <a class="collapse-item" href="fee_details">Fee Details</a>
                <?php } ?>
            </div>
        </div>
    </li>

    <!-- Notice -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNotice">
            <span>Notice</span>
        </a>
        <div id="collapseNotice" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="add_notice">Add Notice</a>
                <a class="collapse-item" href="notice">Notice</a>
            </div>
        </div>
    </li>

    <!-- Enquiry -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseEnquiry">
            <span>Enquiry Section</span>
        </a>
        <div id="collapseEnquiry" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="enquiry_form">Enquiry Form</a>
                <a class="collapse-item" href="enquiry">Enquiry Register</a>
            </div>
        </div>
    </li>

    <!-- Admins -->
    <?php if ($role === 'admin') { ?>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAdmin">
            <span>User Management</span>
        </a>
        <div id="collapseAdmin" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="add_admin">New User</a>
                <a class="collapse-item" href="admin">Manage User</a>
            </div>
        </div>
    </li>
    <?php } ?>
        <?php if ($role === 'admin') { ?>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTeacher">
            <span>Teacher Management</span>
        </a>
        <div id="collapseTeacher" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="add_teacher">Add Teacher</a>
                <a class="collapse-item" href="teacher">Manage Teacher</a>
            </div>
        </div>
    </li>
    <?php } ?>
     <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAttendance">
            <span>Attendance</span>
        </a>
        <div id="collapseAttendance" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="attendance">Atendance</a>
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
    <!-- Student Details -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudent">
            <span>Student Details</span>
        </a>
        <div id="collapseStudent" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="add_student">New Student</a>
                <a class="collapse-item" href="student">Manage Student</a>
                <a class="collapse-item" href="student_register">Student Register</a>
            </div>
        </div>
    </li>

    <!-- Reports -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReport">
            <span>Pay Fees & Reports</span>
        </a>
        <div id="collapseReport" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="student_fee">Pay Fees</a>
                <a class="collapse-item" href="outstanding_dues">Outstanding Dues</a>
                <a class="collapse-item" href="fee_report">Fee Report</a>
                <a class="collapse-item" href="fee_head_report">Fee Head Report</a>
                <a class="collapse-item" href="fee_deleted_report">Fee Deleted Report</a>
                <a class="collapse-item" href="collection_register">Collection Register</a>
                <a class="collapse-item" href="class_collection_register">Class wise Collection Register</a>
                <a class="collapse-item" href="student_collection_register">Student wise Collection Register</a>
                <a class="collapse-item" href="dues_defaulter_list">Dues / Defaulter List</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="daily_cash_bank">
            <span>Daily Cash/Bank</span>
        </a>
    </li>

    <!-- TC -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTC">
            <span>Transfer Certificate (TC)</span>
        </a>
        <div id="collapseTC" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="apply_tc">Generte TC</a>
                <a class="collapse-item" href="tc_request">TC Register</a>
                <!-- <a class="collapse-item" href="tc_request">TC request</a>
                <a class="collapse-item" href="tc_report">TC Report</a> -->
            </div>
        </div>
    </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCC">
            <span>Character Certificate (CC)</span>
        </a>
        <div id="collapseCC" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="apply_cc">Generte Character Certificate</a>
                <a class="collapse-item" href="cc_request">Character Certificate Register</a>
                <!-- <a class="collapse-item" href="tc_request">TC request</a>
                <a class="collapse-item" href="tc_report">TC Report</a> -->
            </div>
        </div>
    </li>

    <!-- Payment Voucher -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePaymentVoucher">
            <span>Payment Voucher</span>
        </a>
        <div id="collapsePaymentVoucher" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="payment_voucher">Gen. Pay. Voucher</a>
                <a class="collapse-item" href="payment_voucher_report">Pay. Voucher Report</a>
            </div>
        </div>
    </li>

    <!-- Receipt Voucher -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReceiptVoucher">
            <span>Receipt Voucher</span>
        </a>
        <div id="collapseReceiptVoucher" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="receipt_voucher">Gen. Rec. Voucher</a>
                <a class="collapse-item" href="receipt_voucher_report">Rec. Voucher Report</a>
            </div>
        </div>
    </li>

    <!-- Tools -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTools">
            <span>Tools</span>
        </a>
        <div id="collapseTools" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <?php if ($role === 'admin') { ?>
                    <a class="collapse-item" href="create_session">Create Session</a>
                    <a class="collapse-item" href="session_upgrade">Session Upgrade</a>
                <?php } ?>
                <a class="collapse-item" href="backup.php">Backup</a>
            </div>
        </div>
    </li>
      </ul>
    </nav>
