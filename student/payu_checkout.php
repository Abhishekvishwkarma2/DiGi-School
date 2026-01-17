<?php
include_once("include/config.php");
include_once("payu_config.php");
session_start();

$sql="SELECT * FROM `master_payu_details` WHERE `payu_id`='1'";
$query=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($query);
// Use POSTed fee data
$posted = $_POST;

// Generate unique transaction ID
$txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);

// Amount must be formatted with 2 decimals
$amount = number_format((float)$posted['grandTotal'], 2, '.', '');
//$amount = "1.00"; // Example amount
// Customer info
$firstname = $posted['student_name'];
$email     = $posted['email']; // fetch from DB or POST
$productinfo = "Fee Payment for Admission No " . $posted['admission_no'];

// Store full fee data in temporary table for verification later
$student_id   = $posted['student_id'];
$admission_no = $posted['admission_no'];
$fee_json     = mysqli_real_escape_string($conn, json_encode($posted, JSON_UNESCAPED_SLASHES));

$sql_temp = "INSERT INTO temp_payments (txnid, student_id, admission_no, data_json) 
             VALUES ('$txnid', '$student_id', '$admission_no', '$fee_json')";
mysqli_query($conn, $sql_temp);

// Use simple values in udf1/udf2
$udf1 = $student_id;
$udf2 = $admission_no;
$udf3 = $udf4 = $udf5 = '';

// Generate request hash (PayU request)
$hash_string = $MERCHANT_KEY . '|' . $txnid . '|' . $amount . '|' .
               $productinfo . '|' . $firstname . '|' . $email . '|' .
               $udf1 . '|' . $udf2 . '|' . $udf3 . '|' . $udf4 . '|' . $udf5 .
               '||||||' . $SALT;

$hash = strtolower(hash('sha512', $hash_string));
?>

<form id="payuForm" method="post" action="<?= $PAYU_BASE_URL; ?>/_payment">
    <input type="hidden" name="key" value="<?= $MERCHANT_KEY ?>" />
    <input type="hidden" name="txnid" value="<?= $txnid ?>" />
    <input type="hidden" name="amount" value="<?= $amount ?>" />
    <input type="hidden" name="productinfo" value="<?= $productinfo ?>" />
    <input type="hidden" name="firstname" value="<?= $firstname ?>" />
    <input type="hidden" name="email" value="<?= $email ?>" />
    <input type="hidden" name="surl" value="<?= $row['payu_success_url']?>" />
    <input type="hidden" name="furl" value="<?= $row['payu_failure_url']?>" />
    <input type="hidden" name="hash" value="<?= $hash ?>" />
    <input type="hidden" name="udf1" value="<?= htmlspecialchars($udf1, ENT_QUOTES) ?>" />
    <input type="hidden" name="udf2" value="<?= htmlspecialchars($udf2, ENT_QUOTES) ?>" />
    <input type="hidden" name="udf3" value="<?= $udf3 ?>" />
    <input type="hidden" name="udf4" value="<?= $udf4 ?>" />
    <input type="hidden" name="udf5" value="<?= $udf5 ?>" />
</form>

<script>
    document.getElementById("payuForm").submit();
</script>
