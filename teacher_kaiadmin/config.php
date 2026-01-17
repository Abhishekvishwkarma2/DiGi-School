<?php
$host = "localhost"; 
$username = "gnpsgomo_digi_user"; 
$password = "x3ji5~Qxn7Fd"; 
$db = "gnpsgomo_digi_school_online"; 

$conn = mysqli_connect($host, $username, $password, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>