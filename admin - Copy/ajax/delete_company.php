<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['company_id'])) {
   $company_id = $_POST['company_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `employee_profile` WHERE `id` = '$company_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Company / Firm / Organisation Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Company / Firm / Organisatio !',
      );
}
} else {
   $data = array(
      'status'=>'ID not provided !',
   );
}
?>
