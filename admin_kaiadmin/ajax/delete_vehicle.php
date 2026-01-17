<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['vehicle_id'])) {
$vehicle_id = $_POST['vehicle_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_vehicle` WHERE `vehicle_id` = '$vehicle_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Vehicle Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Vehicle !',
      );
}
} else {
   $data = array(
      'status'=>'Vehicle ID not provided !',
   );
}
?>
