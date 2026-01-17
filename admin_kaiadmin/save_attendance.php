<?php
include_once('../include/config.php');
session_start();
$response = ['status' => 'error', 'message' => 'No data received'];

if(isset($_POST['attendanceData']) && is_array($_POST['attendanceData'])){
    $class   = mysqli_real_escape_string($conn, $_POST['class_id'] ?? '');
    $section = mysqli_real_escape_string($conn, $_POST['section'] ?? '');
    $created_by=$_SESSION['username'];
    foreach($_POST['attendanceData'] as $row){
        $roll_no    = mysqli_real_escape_string($conn, $row['roll_no']);
        $name       = mysqli_real_escape_string($conn, $row['name']);
        $attendance = mysqli_real_escape_string($conn, $row['attendance']);

        $sql = "INSERT INTO attendance 
                (name, class, section, roll_no, attendance, created_by) 
                VALUES ('$name', '$class', '$section', '$roll_no', '$attendance', '$created_by')";
        mysqli_query($conn, $sql);
    }

    $response = ['status' => 'success', 'message' => 'Attendance saved successfully'];
}

echo json_encode($response);
exit;
