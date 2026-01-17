<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['house_id'])) {
   $house_id = $_POST['house_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_house` WHERE `house_id` = '$house_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'House Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete House !',
      );
}
} else {
   $data = array(
      'status'=>'House ID not provided !',
   );
}
?>
