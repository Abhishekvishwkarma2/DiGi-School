<?php
require_once("../include/config.php");
$admission_no = $_POST['admission_no'];

// 1. Get Student info
$student_query = mysqli_query($conn,"SELECT `admission_no`,`student_name`,`class`,`category` FROM `master_student_details` WHERE `admission_no`='$admission_no'");
$student_data = [];
if (mysqli_num_rows($student_query) == 0) {
    echo "Student not found.";
}
$row_student = mysqli_fetch_assoc($student_query);
$student_data[] = $row_student ;

echo json_encode([
    'student' => $student_data
]);

?>