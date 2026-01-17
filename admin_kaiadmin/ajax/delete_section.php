<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['section_id'])) {
   $section_id = $_POST['section_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_section` WHERE `section_id` = '$section_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'Section Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete Section !',
      );
}
} else {
   $data = array(
      'status'=>'Section ID not provided !',
   );
}
?>
