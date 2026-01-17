<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['class_id'])) {
   $company_id = $_POST['class_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_class` WHERE `class_id` = '$company_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Class Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Class !',
      );
}
} else {
   $data = array(
      'status'=>'Class ID not provided !',
   );
}
?>
