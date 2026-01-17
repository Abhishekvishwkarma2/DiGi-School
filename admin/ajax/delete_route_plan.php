<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['route_plan_id'])) {
   $route_plan_id = $_POST['route_plan_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `route_fee_plan` WHERE `plan_id` = '$route_plan_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Route Plan  Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Route Plan  !',
      );
}
} else {
   $data = array(
      'status'=>'Route Plan  ID not provided !',
   );
}
?>
