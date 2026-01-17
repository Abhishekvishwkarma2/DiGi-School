<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['enquiry_id'])) {
   $enquiry_id = $_POST['enquiry_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_enquiry_details` WHERE `enquiry_id` = '$enquiry_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Enquiry Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Enquiry !',
      );
}
} else {
   $data = array(
      'status'=>'Enquiry ID not provided !',
   );
}
?>
