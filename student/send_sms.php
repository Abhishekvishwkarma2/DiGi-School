<?php
$fields = array(
    "sender_id" => "IDSCOM",
    "message" => "Dear {#var#}, your school fee has been successfully received on dated {#var#}. Trans. No: {#var#}. Thank you for your payment. IDS PVT. LTD.",
    "route" => "dlt",
    "numbers" => "9708266110",
    "dlt_template_id" => "1201159393055861116", // ✅ Use the correct DLT Template ID here
    "variables_values" => "Abhishek|05-11-2025 Rs 5000|TXN20251105"
);

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_SSL_VERIFYHOST => 0,
  CURLOPT_SSL_VERIFYPEER => 0,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => json_encode($fields),
  CURLOPT_HTTPHEADER => array(
    "authorization: LfZXtV7UuFyJlSc23ikd9CbHsMgPpxY6TIaRzNKw0oqWvnAEB53jRT1zvHkIgVcOqn0hA6C9Z5ruXlLG",
    "accept: */*",
    "cache-control: no-cache",
    "content-type: application/json"
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
  echo "cURL Error #:" . $err;
} else {
  echo $response;
}
?>