<?php
// attendance.php

header('Content-Type: application/json');

// Database connection
include('../include/config.php');
session_start();
$teacher_id=$_SESSION['teacher_id'];
$query_teacher=mysqli_query($conn,"SELECT `class`,`section` FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
$row_teacher=mysqli_fetch_assoc($query_teacher);
// Student details (these can be passed via POST in a real app)
$section = $row_teacher['section'] ?? '';
$class = $row_teacher['class'] ?? '';

$month = date('m');
$year = date('Y');

$sql = "SELECT 
            SUM(attendance = 'P') AS present_days,
            SUM(attendance = 'A') AS absent_days
        FROM attendance
        WHERE section = '$section' AND class = '$class'
        AND MONTH(attendance_date) = '$month' AND YEAR(attendance_date) = '$year'";
$query=mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($query);

echo json_encode([
    "present" => $data['present_days'] ?? 0,
    "absent" => $data['absent_days'] ?? 0
]);
?>
