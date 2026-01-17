<?php
include_once('../include/config.php');

// Fetch all classes
$classes = [];
$result = $conn->query("SELECT class_id, class FROM master_class ORDER BY class_id ASC");
while ($row = $result->fetch_assoc()) {
    $classes[] = $row;
}

// Fetch attendance data for each class
$attendanceData = [];
foreach ($classes as $class) {
    $classId = $class['class_id'];

   
    $query = " SELECT attendance_date, SUM(CASE WHEN `attendance`='P' THEN 1 ELSE 0 END) as present_count, SUM(CASE WHEN `attendance`='A' THEN 1 ELSE 0 END) as absent_count FROM attendance WHERE class='$classId' GROUP BY attendance_date ORDER BY `attendance_date` ASC
    ";

    $res = $conn->query($query);
    $attendanceData[$class['class']] = [];
    while ($row = $res->fetch_assoc()) {
        $attendanceData[$class['class']][] = $row;
    }
}

// Return JSON
echo json_encode($attendanceData);
