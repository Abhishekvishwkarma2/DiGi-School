<?php
include_once('../include/config.php');

// Today's date
$today = date("Y-m-d");

// Query to get totals
$sql = "SELECT SUM(`cash`) AS total_cash,SUM(`online`) AS total_online FROM `fee_transactions` WHERE `transaction_date` = '$today'";

$result = $conn->query($sql);
$data = $result->fetch_assoc();

echo json_encode($data);
