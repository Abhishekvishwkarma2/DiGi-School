<?php
include_once('../include/config.php');

if (isset($_POST['admission_no'])) {
    // Required fields
    $admission_no   = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $student_name   = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name    = mysqli_real_escape_string($conn, $_POST['father_name']);
    $studying_from  = mysqli_real_escape_string($conn, $_POST['from_date']);
    $studying_to    = mysqli_real_escape_string($conn, $_POST['to_date']);
    $class          = mysqli_real_escape_string($conn, $_POST['class']);
    $examination    = mysqli_real_escape_string($conn, $_POST['exam']);
    $division       = mysqli_real_escape_string($conn, $_POST['division']);
    $character      = mysqli_real_escape_string($conn, $_POST['character']);
    $issue_date     = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $remarks        = mysqli_real_escape_string($conn, $_POST['remarks']);

    // Generate CC Number (CC/YEAR/0001 format)
    $sessionYear = date("Y");
    $getLast = mysqli_query($conn, "SELECT cc_no FROM cc ORDER BY cc_request_id DESC LIMIT 1");
    if ($getLast && mysqli_num_rows($getLast) > 0) {
        $lastRow = mysqli_fetch_assoc($getLast);
        $lastNo = intval(substr($lastRow['cc_no'], -4));
        $nextNo = str_pad($lastNo + 1, 4, "0", STR_PAD_LEFT);
    } else {
        $nextNo = "0001";
    }
    $cc_no = "CC/" . $sessionYear . "/" . $nextNo;

    // Default values
    $status     = "approved";
    $approved_on = date("Y-m-d H:i:s");
    $approved_by = isset($_SESSION['username']) ? $_SESSION['username'] : 'System';

    // Insert
    $sql = "INSERT INTO cc 
            (cc_no, admission_no, student_name, father_name, studying_from, studying_to, class, examination, division, `character`, issue_date, remarks, status, applied_on, approved_on, approved_by) 
            VALUES 
            ('$cc_no','$admission_no','$student_name','$father_name','$studying_from','$studying_to','$class','$examination','$division','$character','$issue_date','$remarks','$status',NOW(),'$approved_on','$approved_by')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>
