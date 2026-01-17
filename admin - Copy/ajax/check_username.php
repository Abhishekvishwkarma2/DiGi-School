<?php
include_once('../include/config.php');

if (isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);

 $query = "SELECT admin_id FROM master_admin WHERE username LIKE '%$username%' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "taken";   // already exists
    } else {
        echo "available";  // free to use
    }
}
?>
