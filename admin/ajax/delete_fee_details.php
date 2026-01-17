<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['fee_plan_id'])) {
   $fee_plan_id = $_POST['fee_plan_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `fee_plan_config` WHERE `id` = '$fee_plan_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Fee Details Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Fee Details !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
