<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['student_id'])) {
   $student_id = $_POST['student_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_student_details` WHERE `student_id` = '$student_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Student Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Student !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
