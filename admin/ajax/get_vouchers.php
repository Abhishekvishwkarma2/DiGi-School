<?php
include_once('../include/config.php');

// Today's date (you can remove WHERE clause if you want all-time totals)
$today = date("Y-m-d");

// Get sum of Payment Voucher
$sql1 = "SELECT SUM(amounts) AS payment_total FROM `payment_voucher` WHERE `voucher_date` = '$today'";
$result1 = $conn->query($sql1);
$row1 = $result1->fetch_assoc();
$payment_total = $row1['payment_total'] ?? 0;

// Get sum of Receipt Voucher
$sql2 = "SELECT SUM(amounts) AS receipt_total FROM `receipt_voucher` WHERE `voucher_date` = '$today'";
$result2 = $conn->query($sql2);
$row2 = $result2->fetch_assoc();
$receipt_total = $row2['receipt_total'] ?? 0;

echo json_encode([
    "payment_total" => $payment_total,
    "receipt_total" => $receipt_total
]);
