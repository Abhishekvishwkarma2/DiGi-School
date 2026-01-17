<?php
include('../include/config.php'); // adjust your path as needed
if (isset($_POST['category_id'])) {
   $category_id = $_POST['category_id'];
   $delQuery = mysqli_query($conn, "DELETE FROM `master_category` WHERE `category_id` = '$category_id'");
   if ($delQuery) {
      $data = array(
         'status'=>'category Deleted Successfully !',
      );
   } else {
      $data = array(
         'status'=>'Failed to delete category !',
      );
}
} else {
   $data = array(
      'status'=>'category ID not provided !',
   );
}
?>
