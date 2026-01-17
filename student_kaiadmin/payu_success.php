<?php
include_once("include/config.php"); // $conn = mysqli connection
include_once("payu_config.php");

session_start();

// -------------------------
// ✅ Fetch POST data safely
// -------------------------
$status       = $_POST["status"]      ?? '';
$txnid        = $_POST["txnid"]       ?? '';
$amount       = $_POST["amount"]      ?? '';
$posted_hash  = $_POST["hash"]        ?? '';
$key          = $_POST["key"]         ?? '';
$productinfo  = $_POST["productinfo"] ?? '';
$email        = $_POST["email"]       ?? '';
$firstname    = $_POST["firstname"]   ?? '';
$udf1         = $_POST["udf1"]        ?? '';
$udf2         = $_POST["udf2"]        ?? '';

// -------------------------
// ✅ Verify response hash
// -------------------------
$hash_seq = $SALT.'|'.$status.'||||||'.($_POST["udf5"] ?? '').'|'.($_POST["udf4"] ?? '').'|'.($_POST["udf3"] ?? '').'|'.$udf2.'|'.$udf1.'|'.$email.'|'.$firstname.'|'.$productinfo.'|'.$amount.'|'.$txnid.'|'.$MERCHANT_KEY;
$calc_hash = strtolower(hash('sha512', $hash_seq));

if ($calc_hash !== strtolower($posted_hash)) {
    die("<h2 style='color:red;text-align:center'>❌ Hash Verification Failed</h2>");
}

// -------------------------
// ✅ Fetch original temp payment record
// -------------------------
$res = mysqli_query($conn, "SELECT data_json FROM temp_payments WHERE txnid='" . mysqli_real_escape_string($conn, $txnid) . "'");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    die("<h2 style='color:red;text-align:center'>❌ No Temp Record Found. Contact Support.</h2>");
}

$payment_data = json_decode($row['data_json'], true);
// -------------------------
// ✅ Extract values
// -------------------------
$student_id   = mysqli_real_escape_string($conn, $payment_data["student_id"]);
$admission_no = mysqli_real_escape_string($conn, $payment_data["admission_no"]);
$class        = mysqli_real_escape_string($conn, $payment_data["class"] ?? '');
$fee_head_id  = mysqli_real_escape_string($conn, $payment_data["fee_head_id"] ?? '');
$total_amount = mysqli_real_escape_string($conn, $payment_data["grandTotal"] ?? $amount);
$discount     = mysqli_real_escape_string($conn, $payment_data["discount"] ?? 0);
$months_paid  = mysqli_real_escape_string($conn, $payment_data["months_paid"] ?? '');
$remarks      = "Amount Paid by Student (Online)";
$fee_details  = $payment_data["fee_details"] ?? [];
$fee_details_json = mysqli_real_escape_string($conn, json_encode($fee_details));
if (!empty($fee_details) && is_string($fee_details)) {
    $fee_details = json_decode($fee_details, true);
}
if (empty($fee_details) || !is_array($fee_details)) {
    $fee_details = [];
}
$transaction_date = date("Y-m-d H:i:s");
$payment_date     = date("Y-m-d");
$mode             = "Online";
$cash             = 0;
$online           = $amount;
$online_txn_no    = $txnid;
$late_fine        = mysqli_real_escape_string($conn, $payment_data["late_fine"] ?? 0);
$dues             = mysqli_real_escape_string($conn, $payment_data["dues"] ?? 0);
$status_db        = "Paid";
$updated_at       = date("Y-m-d H:i:s");
$collected_by        = "student";
// -------------------------
// ✅ Insert into fee_transactions
// -------------------------
$sql = "INSERT INTO fee_transactions 
        (student_id, admission_number, class, fee_head_id, amount_paid, total_amount, discount_applied, 
         payment_date, remarks, months_paid, transaction_date, transaction_id, mode, cash, online, 
         online_txn_no, late_fine, dues, status, updated_at, fee_details,collected_by) 
        VALUES (
            '$student_id', '$admission_no', '$class', '$fee_head_id', '$amount', '$total_amount', '$discount',
            '$payment_date', '$remarks', '$months_paid', '$transaction_date', '$txnid', '$mode', '$cash',
            '$online', '$online_txn_no', '$late_fine', '$dues', '$status_db', '$updated_at', '$fee_details_json','$collected_by'
        )";

if (mysqli_query($conn, $sql)) {

    // ✅ Insert fee_details into child table
   if (!empty($fee_details) && is_array($fee_details)) {
    foreach ($fee_details as $fee) {
          $fee_head       = mysqli_real_escape_string($conn, $fee['fee_head'] ?? '');
          $months_applied = mysqli_real_escape_string($conn, $fee['months_applied'] ?? '');
          $fd_amount      = mysqli_real_escape_string($conn, $fee['amount'] ?? 0);

            $sql2 = "INSERT INTO fee_payment_details 
                (transaction_id, admission_no, fee_head, months_applied, amount)
             VALUES 
                ('$txnid', '$admission_no', '$fee_head', '$months_applied', '$fd_amount')";
    
            if (mysqli_query($conn, $sql2)) {
              error_log("✅ Child Insert Success: $sql2");
            } else {
              error_log("❌ Child Insert Error: " . mysqli_error($conn) . " | SQL: $sql2");
            }
      
        }
      }
      mysqli_query($conn, "DELETE FROM temp_payments WHERE txnid='" . mysqli_real_escape_string($conn, $txnid) . "'");
    } else {
      die("<h2 style='color:red;text-align:center'>❌ DB Error: " . mysqli_error($conn) . "</h2>");
    }

// -------------------------
// ✅ Save session
// -------------------------
$_SESSION['student_name'] = $firstname;
$_SESSION['admission_no'] = $admission_no;
$query_mobile=mysqli_query($conn,"SELECT `contact_no` FROM `master_student_details` WHERE `admission_no`='$admission_no'");
$row_mobile=mysqli_fetch_assoc($query_mobile);
$mobile=$row_mobile['contact_no'];
    // ✅ Prepare Dynamic Variables
    $var1 = $firstname;
    $var2 = date('d-m-Y', strtotime($payment_date)) . " Rs " . $amount;
    $var3 = $txnid;

    // -------------------------
    // ✅ Fast2SMS API Integration
    // -------------------------
    if (!empty($mobile)) {

        // Replace with your approved TEMPLATE_ID
        $template_id = "201918";  
        $apiKey = "LfZXtV7UuFyJlSc23ikd9CbHsMgPpxY6TIaRzNKw0oqWvnAEB53jRT1zvHkIgVcOqn0hA6C9Z5ruXlLG";

        $fields = [
            
            "sender_id" => "IDSCOM",
            "message" => $template_id,
            "variables_values" => "$var1|$var2|$var3",
            "route" => "dlt",
            "numbers" => $mobile
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($fields),
            CURLOPT_HTTPHEADER => [
                "authorization: $apiKey",
                "accept: */*",
                "cache-control: no-cache",
                "content-type: application/json"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        // ✅ Log SMS status
        if ($err) {
            $sms_status = 'FAILED';
            $sms_response = $err;
        } else {
            $sms_status = 'SENT';
            $sms_response = $response;
        }
        mysqli_query($conn, "INSERT INTO sms_logs(txnid, mobile, message, status, response) 
            VALUES('$txnid','$mobile','Fast2SMS Template: $template_id','$sms_status','$sms_response')");
    }

    // ✅ Display Success to user
    // echo "<h2>Payment Successful!</h2>";
    // echo "<p>Dear <b>$firstname</b>, your fee of Rs <b>$amount</b> has been received successfully.<br>Transaction No: <b>$txnid</b> on <b>$payment_date</b>.</p>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Success</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f9f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
    .success-card { max-width: 550px; padding: 30px; border-radius: 20px; text-align: center; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .success-icon { font-size: 60px; color: #28a745; margin-bottom: 15px; }
    .details { text-align: left; margin-top: 20px; }
    .details p { margin: 5px 0; font-size: 16px; }
  </style>
</head>
<body>
  <div class="success-card">
    <div class="success-icon">✅</div>
    <h2 class="text-success">Payment Successful!</h2>
    <p class="text-muted">Thank you, <strong><?php echo htmlspecialchars($firstname); ?></strong>. Your transaction was completed successfully.</p>
    
    <div class="details">
      <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($txnid); ?></p>
      <p><strong>Amount Paid:</strong> ₹<?php echo htmlspecialchars($amount); ?></p>
      <p><strong>Product Info:</strong> <?php echo htmlspecialchars($productinfo); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Status:</strong> <span class="text-success"><?php echo htmlspecialchars($status); ?></span></p>
    </div>
    <a href="receipt.php?txn_no=<?php echo urlencode($txnid); ?>" class="btn btn-outline-primary mt-3">📄 Download Receipt</a>
  </div>
</body>
</html>
