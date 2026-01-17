<?php
// attendance.php

header('Content-Type: application/json');

// Database connection
include('../include/config.php');

// Student details (these can be passed via POST in a real app)
$roll_no = $_POST['roll_no'] ?? '';
$section = $_POST['section'] ?? '';
$class = $_POST['class'] ?? '';

$month = date('m');
$year = date('Y');

$sql = "SELECT 
            SUM(attendance = 'P') AS present_days,
            SUM(attendance = 'A') AS absent_days
        FROM attendance
        WHERE roll_no = '$roll_no' AND section = '$section' AND class = '$class'
        AND MONTH(attendance_date) = '$month' AND YEAR(attendance_date) = '$year'";
$query=mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($query);

echo json_encode([
    "present" => $data['present_days'] ?? 0,
    "absent" => $data['absent_days'] ?? 0
]);
?>
