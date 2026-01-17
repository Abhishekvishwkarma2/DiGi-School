<?php
$sql="SELECT * FROM `master_payu_details` WHERE `payu_id`='1'";
$query=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($query);
$MERCHANT_KEY = $row['merchant_key'];
$SALT = $row['salt'];
$PAYU_BASE_URL = $row['payu_base_url']; // Change to https://secure.payu.in for LIVE
?>
