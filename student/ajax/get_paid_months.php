<?php
include_once('../include/config.php'); // adjust path if needed

$admission_no = isset($_POST['admission_no']) ? mysqli_real_escape_string($conn, $_POST['admission_no']) : '';

$paid_months = [];
if (!empty($admission_no)) {
    $sql = "SELECT GROUP_CONCAT(months_paid) AS paid_months
            FROM fee_transactions
            WHERE admission_number = '$admission_no'";
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if (!empty($row['paid_months'])) {
            $paid_months = array_unique(array_map('trim', explode(",", $row['paid_months'])));
        }
    }
}

echo json_encode([
    "status" => "success",
    "paid_months" => $paid_months
]);
