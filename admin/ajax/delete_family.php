<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['family_id'])) {
   $family_id = $_POST['family_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_family` WHERE `family_id` = '$family_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Family Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Family !',
      );
}
} else {
   $data = array(
      'status'=>'Family ID not provided !',
   );
}
?>
