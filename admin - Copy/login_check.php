<?php
   if (!isset($_SESSION["admin_id"])) {
    // If session not set → go to login
    header("Location: index.php");
    exit;
}
// else {
//     // If session exists → go to dashboard
//     header("Location: dashboard.php");
//     exit;
// }
?>