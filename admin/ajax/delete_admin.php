<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['admin_id'])) {
   $admin_id = $_POST['admin_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_admin` WHERE `admin_id` = '$admin_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'User Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete User !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
