<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['caste_id'])) {
   $caste_id = $_POST['caste_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_caste` WHERE `caste_id` = '$caste_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Caste Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Caste !',
      );
}
} else {
   $data = array(
      'status'=>'Caste ID not provided !',
   );
}
?>
