<?php
include_once('../include/config.php');
session_start();
$response = ['status' => 'error', 'message' => 'No data received'];

if(isset($_POST['attendanceData']) && is_array($_POST['attendanceData'])){
    $class   = mysqli_real_escape_string($conn, $_POST['class_id'] ?? '');
    $section = mysqli_real_escape_string($conn, $_POST['section'] ?? '');
    $attendance_date = mysqli_real_escape_string($conn, $_POST['attendance_date'] ?? '');
    $created_by=$_SESSION['username'];
    foreach($_POST['attendanceData'] as $row){
        $roll_no    = mysqli_real_escape_string($conn, $row['roll_no']);
        $name       = mysqli_real_escape_string($conn, $row['name']);
        $attendance = mysqli_real_escape_string($conn, $row['attendance']);

        // ✅ 1. Check if record already exists
        $check_sql = "SELECT attendance_id FROM attendance 
                      WHERE roll_no='$roll_no' 
                      AND class='$class' 
                      AND section='$section' 
                      AND attendance_date='$attendance_date'";
        $check_query = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_query) > 0) {
            // ✅ 2. Update existing record
            $update_sql = "UPDATE attendance 
                           SET attendance='$attendance'
                           WHERE roll_no='$roll_no' 
                           AND class='$class' 
                           AND section='$section' 
                           AND attendance_date='$attendance_date'";
            mysqli_query($conn, $update_sql);
        } else {
            // ✅ 3. Insert new record
            $insert_sql = "INSERT INTO attendance 
                           (name, class, section, roll_no, attendance, attendance_date, created_by) 
                           VALUES ('$name', '$class', '$section', '$roll_no', '$attendance', '$attendance_date', '$created_by')";
            mysqli_query($conn, $insert_sql);
        }
    }

    $response = ['status' => 'success', 'message' => 'Attendance saved successfully'];
}

echo json_encode($response);
exit;

