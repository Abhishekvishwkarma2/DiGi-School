<?php
include_once('../include/config.php');

if(isset($_POST['admission_no'])){
    $book_no      = mysqli_real_escape_string($conn, $_POST['book_no']);
    $tc_no      = mysqli_real_escape_string($conn, $_POST['tc_no']);
    $admission_no      = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $student_name      = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name       = mysqli_real_escape_string($conn, $_POST['father_name']);
    //$mother_name       = mysqli_real_escape_string($conn, $_POST['mother_name']);
    $dob               = mysqli_real_escape_string($conn, $_POST['dob']);
    //$gender            = mysqli_real_escape_string($conn, $_POST['gender']);
    //$class             = mysqli_real_escape_string($conn, $_POST['class']);
    //$section           = mysqli_real_escape_string($conn, $_POST['section']);
    // $admission_date    = mysqli_real_escape_string($conn, $_POST['admission_date']);
    // $leaving_date      = mysqli_real_escape_string($conn, $_POST['leaving_date']);
    // $reason_for_leaving= mysqli_real_escape_string($conn, $_POST['reason_for_leaving']);
   // $conduct           = mysqli_real_escape_string($conn, $_POST['conduct']);
    $remarks           = mysqli_real_escape_string($conn, $_POST['remarks']);
// $mother_name       = isset($_POST['mother_name']) ? $_POST['mother_name'] : '';
// $gender            = isset($_POST['gender']) ? $_POST['gender'] : '';
// $class             = isset($_POST['class']) ? $_POST['class'] : '';
// $section           = isset($_POST['section']) ? $_POST['section'] : '';
$admission_date    = isset($_POST['date_of_admission']) ? $_POST['date_of_admission'] : '';
$leaving_date      = isset($_POST['leaving_date']) ? $_POST['leaving_date'] : '';
$reason_for_leaving = isset($_POST['approved_on']) ? $_POST['approved_on'] : '';
//$conduct           = isset($_POST['conduct']) ? $_POST['conduct'] : '';
$status="approved";
    $sql = "INSERT INTO tc_request 
            (book_no,tc_no,admission_no, student_name, father_name, dob, date_of_admission, approved_on, reason, remarks,status) 
            VALUES 
            ('$book_no','$tc_no','$admission_no','$student_name','$father_name','$dob','$admission_date','$leaving_date','$reason_for_leaving','$remarks','$status')";
    
    if(mysqli_query($conn, $sql)){
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>
