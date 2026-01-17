<?php
include('../include/config.php'); // adjust your path as needed
include_once('../get_ip.php');
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Step 1: Fetch employee data by ID
    $fetchQuery = mysqli_query($conn, "SELECT * FROM `fee_transactions` WHERE `id` = '$id'");
    if ($fetchQuery && mysqli_num_rows($fetchQuery) > 0) {
        $row = mysqli_fetch_assoc($fetchQuery);

        // Extract data from fetched row
        $student_id = $row['student_id'];
        $admission_number = $row['admission_number'];
        $class = $row['class'];
        $fee_head_id = $row['fee_head_id'];
        $amount_paid = $row['amount_paid'];
        $total_amount = $row['total_amount'];
        $discount_applied = $row['discount_applied'];
        $payment_date = $row['payment_date'];
        $remarks = $row['remarks'];
        $months_paid = $row['months_paid'];
        $transaction_date = $row['transaction_date'];
        $transaction_id = $row['transaction_id'];
        $mode = $row['mode'];
        $cash = $row['cash'];
        $online = $row['online'];
        $online_txn_no = $row['online_txn_no'];
        $late_fine = $row['late_fine'];
        $dues = $row['dues'];
         // ✅ Insert into log table
    $logQuery = "INSERT INTO log_deleted_fee_transactions
        (student_id, admission_number, class, fee_head_id, amount_paid, total_amount,
        discount_applied, payment_date, remarks, months_paid, transaction_date, 
        transaction_id, mode, cash, online, online_txn_no, late_fine, dues)
        VALUES (
        '".mysqli_real_escape_string($conn, $student_id)."',
        '".mysqli_real_escape_string($conn, $admission_number)."',
        '".mysqli_real_escape_string($conn, $class)."',
        '".mysqli_real_escape_string($conn, $fee_head_id)."',
        '".mysqli_real_escape_string($conn, $amount_paid)."',
        '".mysqli_real_escape_string($conn, $total_amount)."',
        '".mysqli_real_escape_string($conn, $discount_applied)."',
        '".mysqli_real_escape_string($conn, $payment_date)."',
        '".mysqli_real_escape_string($conn, $remarks)."',
        '".mysqli_real_escape_string($conn, $months_paid)."',
        '".mysqli_real_escape_string($conn, $transaction_date)."',
        '".mysqli_real_escape_string($conn, $transaction_id)."',
        '".mysqli_real_escape_string($conn, $mode)."',
        '".mysqli_real_escape_string($conn, $cash)."',
        '".mysqli_real_escape_string($conn, $online)."',
        '".mysqli_real_escape_string($conn, $online_txn_no)."',
        '".mysqli_real_escape_string($conn, $late_fine)."',
        '".mysqli_real_escape_string($conn, $dues)."'
    )";
        if (mysqli_query($conn, $logQuery)) {
            // Step 3: Delete from original table
            $delQuery = mysqli_query($conn, "DELETE FROM `fee_transactions` WHERE `id` = '$id'");
            if ($delQuery) {
               $data = array(
                  'status'=>'Fee Trasaction Deleted Successfully !',
               );
            } else {
               $data = array(
                  'status'=>'Failed to delete Fee Trasaction !',
               );
            }
        } else {
          $data = array(
                  'status'=>'Failed to log deleted Fee Trasaction !',
               );
        }
    } else {
      $data = array(
                  'status'=>'Employee not found !',
               );
    }
} else {
   $data = array(
                  'status'=>'ID not provided !',
               );
}
?>
