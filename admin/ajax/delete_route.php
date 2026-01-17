<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['route_id'])) {
   $route_id = $_POST['route_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `routes` WHERE `route_id`='$route_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Route Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Route !',
      );
}
} else {
   $data = array(
      'status'=>'Route ID not provided !',
   );
}
?>
