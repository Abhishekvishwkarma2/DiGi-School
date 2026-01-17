<?php
    session_start();  
    $host="localhost";
    $username="root";
    $password="";
    //$_SESSION['session_db'];
   // If user already selected a session DB (after login)
if (isset($_SESSION['session_db'])) {
    $dbname = $_SESSION['session_db'];
    //$dbname = "digi_school";
} else {
    // Default: before login (maybe master DB or show login page)
    $dbname = "digi_school"; // master or fallback
}
$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>