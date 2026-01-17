<?php
include_once("../include/config.php");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admission_no   = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $transaction_date   = mysqli_real_escape_string($conn, $_POST['transaction_date']);
    $student_id     = (int)$_POST['student_id'];
    $class_id       = mysqli_real_escape_string($conn, $_POST['class']);
    $months_paid    = mysqli_real_escape_string($conn, $_POST['months_paid']);
    $amount_paid    = (float)$_POST['amount_paid'];
    $discount       = (float)$_POST['discount'];
    $cash           = (float)$_POST['cash'];
    $online         = (float)$_POST['online'];
    $online_txn_id  = mysqli_real_escape_string($conn, $_POST['online_txn_id']);
    $mode           = mysqli_real_escape_string($conn, $_POST['mode']);
    $remarks        = mysqli_real_escape_string($conn, $_POST['remarks']);
    $dues           = mysqli_real_escape_string($conn, $_POST['dues']);
    $previous_dues  = mysqli_real_escape_string($conn, $_POST['previous_dues']);
    $grandTotal     = mysqli_real_escape_string($conn, $_POST['grandTotal']);
    $other_charges     = mysqli_real_escape_string($conn, $_POST['other_charges']);
    $late_fine     = mysqli_real_escape_string($conn, $_POST['late_fine']);
    
    $total_amount   = (float)$_POST['total_amount'];
    $transaction_id = "TXN" . date("YmdHis");
  $collected_by=$_SESSION['name'];
    mysqli_begin_transaction($conn);

    try {
        // ✅ Insert into main fee_transactions
        $sql = "INSERT INTO fee_transactions 
                (student_id, admission_number, class, months_paid, transaction_date, amount_paid, discount_applied, transaction_id, cash, online, online_txn_no, late_fine, mode, remarks, total_amount, dues,collected_by,other_charges,previous_dues)
                VALUES 
                ($student_id, '$admission_no', '$class_id', '$months_paid', '$transaction_date', $amount_paid, $discount, '$transaction_id', $cash, $online, '$online_txn_id', '$late_fine', '$mode', '$remarks', '$grandTotal', '$dues','$collected_by','$other_charges','$previous_dues')";
        mysqli_query($conn, $sql);

        // ✅ Update or Insert dues
        $dues_check = mysqli_query($conn, "SELECT * FROM `fee_dues` WHERE `admission_number`='$admission_no'");
        if (mysqli_num_rows($dues_check) > 0) {
            $updated_at = date('Y-m-d H:i:s');
            mysqli_query($conn, "UPDATE `fee_dues` 
                                 SET `amount_to_be_paid`='$grandTotal',
                                     `amount_paid`='$amount_paid',
                                     `due_amount`='$dues',
                                     `months`='$months_paid',
                                     `updated_at`='$updated_at' 
                                 WHERE `admission_number`='$admission_no'");
        } else {
            mysqli_query($conn, "INSERT INTO `fee_dues`(`admission_number`,`amount_to_be_paid`, `amount_paid`, `due_amount`, `months`) 
                                 VALUES ('$admission_no','$grandTotal','$amount_paid','$dues','$months_paid')");
        }

        // ✅ Insert fee details
        if (!empty($_POST['fee_details'])) {
            $feeDetails = json_decode($_POST['fee_details'], true);
            if (is_array($feeDetails)) {
                foreach ($feeDetails as $fd) {
                    $fee_head = mysqli_real_escape_string($conn, $fd['fee_head']);
                    $months_applied = mysqli_real_escape_string($conn, $fd['months_applied']);
                    $amount = (float)$fd['amount'];

                    $sql2 = "INSERT INTO fee_payment_details (transaction_id, admission_no, fee_head, months_applied, amount)
                             VALUES ('$transaction_id', '$admission_no', '$fee_head', '$months_applied', $amount)";
                    mysqli_query($conn, $sql2);
                }
            }
        }

        // ✅ Commit transaction
        mysqli_commit($conn);

        // ✅ Get active printer page
        $active_page = "receipt.php"; // fallback default
        $res = mysqli_query($conn, "SELECT page FROM master_printer WHERE status = 'Active' LIMIT 1");
        if ($row = mysqli_fetch_assoc($res)) {
            $active_page = $row['page'];
        }

        echo json_encode([
            "status" => "success",
            "transaction_id" => $transaction_id,
            "redirect_page" => $active_page
        ]);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
