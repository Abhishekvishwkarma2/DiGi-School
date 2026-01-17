<?php
include('../include/config.php');

$id = $_POST['id'];
$status = $_POST['status'];

if(!empty($id) && !empty($status)){
    $sql = "UPDATE master_printer SET status='$status' WHERE printer_id='$id'";
    if(mysqli_query($conn, $sql)){
        echo "success";
    } else {
        echo "error";
    }
}
?>
