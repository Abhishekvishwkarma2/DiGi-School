<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['teacher_id'])) {
   $teacher_id = $_POST['teacher_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_teacher` WHERE `teacher_id` = '$teacher_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Teacher Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Teacher !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
