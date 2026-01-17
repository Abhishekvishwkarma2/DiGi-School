<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['notice_id'])) {
   $notice_id = $_POST['notice_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_notice` WHERE `notice_id` = '$notice_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Notice Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Notice !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
