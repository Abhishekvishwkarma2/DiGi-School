<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['account_head_id'])) {
   $account_head_id = $_POST['account_head_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_account_head` WHERE `account_head_id` = '$account_head_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Account Head Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Account Head !',
      );
}
} else {
   $data = array(
      'status'=>'Account Head ID not provided !',
   );
}
?>
