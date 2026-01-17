<?php
require('../vendor/autoload.php');
use Razorpay\Api\Api;

include_once('include/config.php');
session_start();

$keyId     = "rzp_test_xxxxx";  // 🔑 Your Razorpay Key ID
$keySecret = "xxxxxxxx";        // 🔑 Your Razorpay Secret
$api = new Api($keyId, $keySecret);

// Amount from frontend (₹ to paise)
$amount = floatval($_POST['amount']) * 100;

$order = $api->order->create([
    'receipt'         => 'FEE-'.time(),
    'amount'          => $amount,
    'currency'        => 'INR',
    'payment_capture' => 1 // auto-capture
]);

echo json_encode([
    "order_id"   => $order['id'],
    "amount"     => $amount,
    "key"        => $keyId,
    "student_id" => $_POST['student_id'],
    "data"       => $_POST // forward all fee data
]);
