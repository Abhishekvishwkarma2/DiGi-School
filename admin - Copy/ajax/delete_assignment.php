<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['assignment_id'])) {
   $assignment_id = $_POST['assignment_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_assignment` WHERE `assignment_id` = '$assignment_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Assignment Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Assignment !',
      );
}
} else {
   $data = array(
      'status'=>'Assignment ID not provided !',
   );
}
?>
