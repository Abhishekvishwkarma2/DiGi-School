<?php
include_once('include/config.php');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php';

// Get txn no
$transaction_no = $_REQUEST['txn_no'] ?? null;
if (!$transaction_no) {
    die("Transaction number is required");
}

// Fetch school/company info
$query_school = mysqli_query($conn,"
    SELECT company_name, address, city, state, country, pincode, school_logo 
    FROM master_company_info 
    WHERE company_id=1
");
$row_school = mysqli_fetch_assoc($query_school);
// Fetch transaction + student details
$query = mysqli_query($conn,"
    SELECT ft.*, s.student_name, s.email, s.roll_no, s.class, s.section, s.father_name, s.f_contact_no
    FROM fee_transactions ft 
    JOIN master_student_details s 
      ON ft.admission_number = s.admission_no 
    WHERE ft.transaction_id='$transaction_no'
");
$row = mysqli_fetch_assoc($query);
$student_email = $row['email'];

// Fetch fee heads
$query_fee_head = mysqli_query($conn,"
    SELECT * FROM fee_payment_details 
    WHERE transaction_id='$transaction_no'
");
$monthlyFee = 0;
$fee_rows = '';
while ($row_fee_head = mysqli_fetch_assoc($query_fee_head)) {
    $amount = (float)$row_fee_head['amount'];
    $monthlyFee += $amount;
    $fee_rows .= "
        <tr>
            <td>".htmlspecialchars($row_fee_head['fee_head'])."</td>
            <td>".number_format($amount, 2, '.', '')."</td>
        </tr>";
}

// Amount in words function
function amount_in_words($number) {
    $no = floor($number);
    $words = array(
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
        5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight',
        9 => 'Nine', 10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
        13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
        16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 =>'Nineteen',
        20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
        60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    );
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    $str = [];
    $i = 0;
    while ($no > 0) {
        $divider = ($i == 1) ? 10 : 100;
        $number = $no % $divider;
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? '' : null;
            $str [] = ($number < 21) ? $words[$number] . " " . $digits[$counter] . $plural :
                $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digits[$counter] . $plural;
        } else {
            $str[] = null;
        }
    }
    return implode(' ', array_reverse($str));
}

// Build Email Body
$email_body = '
<div style="font-family: Arial, sans-serif;">
    <div style="text-align:center;">
        <img src="http://localhost/digi_school/admin/images/Guru%20Nanak%20Public%20School.png" style="height:80px;">
        <h3 style="margin:5px 0;">'.htmlspecialchars($row_school['company_name']).'</h3>
        <p>'.htmlspecialchars($row_school['address']).' ,'.
            htmlspecialchars($row_school['city']).' ,'.
            htmlspecialchars($row_school['state']).' ,'.
            htmlspecialchars($row_school['country']).' - '.
            htmlspecialchars($row_school['pincode']).'</p>
    </div>
    <hr>
    <table width="100%" cellpadding="5">
        <tr>
            <th>Receipt No:</th>
            <td>'.$row['transaction_id'].'</td>
            <th>Date</th>
            <td>'.date('d-m-Y', strtotime($row['transaction_date'])).'</td>
        </tr>
        <tr>
            <th>Admission No:</th>
            <td>'.$row['admission_number'].'</td>
            <th>Time</th>
            <td>'.date("H:i:s", strtotime($row['transaction_date'])).'</td>
        </tr>
        <tr>
            <th>Student Name</th>
            <td>'.$row['student_name'].'</td>
            <th>Roll No</th>
            <td>'.$row['roll_no'].'</td>
        </tr>
        <tr>
            <th>Class</th>
            <td>'.$row['class'].'</td>
            <th>Section</th>
            <td>'.$row['section'].'</td>
        </tr>
        <tr>
            <th>Father\'s Name</th>
            <td>'.$row['father_name'].'</td>
            <th>Mobile</th>
            <td>'.$row['f_contact_no'].'</td>
        </tr>
        <tr>
            <th>Paid Month Upto</th>
            <td>'.$row['months_paid'].'</td>
            <td></td><td></td>
        </tr>
    </table>
    <hr>
    <table border="1" cellpadding="6" cellspacing="0" width="100%" style="border-collapse: collapse;">
        <thead style="background:#f2f2f2;">
            <tr><th>Fee Head</th><th>Amount</th></tr>
        </thead>
        <tbody>'.$fee_rows.'</tbody>
        <tfoot>
            <tr><td align="right">Amount</td><td>'.number_format($monthlyFee,2).'</td></tr>
            <tr><td align="right">Prev. Due Amount:</td><td>'.($row['dues'] ?: 0).'</th></tr>
            <tr><td align="right">Late Fine</td><td>'.($row['late_fine'] ?: 0).'</td></tr>
            <tr><td align="right">Discount</td><td>'.$row['discount_applied'].'</td></tr>
            <tr><td align="right"><strong>Total Amount to be Paid</strong></td><td><strong>'.$row['total_amount'].'</strong></td></tr>
            <tr><td align="right">Pay Recd. (Cash)</td><td>'.$row['cash'].'</td></tr>
            <tr><td align="right">Pay Recd. (Online)</td><td>'.$row['online'].'</td></tr>
            <tr><td align="right">Dues</td><td>'.$row['dues'].'</td></tr>
        </tfoot>
    </table>
    <p><strong>Online Transaction Number:</strong> '.$row['online_txn_no'].'</p>
    <p><strong>Amount in Words:</strong> '.amount_in_words($row['amount_paid']).' Rupees</p>
    <p><strong>Remarks:</strong> '.$row['remarks'].'</p>
    <div style="margin-top:50px; text-align:right; margin-right:30px;">
        <p><strong>Collected By:</strong> '.($_SESSION['username'] ?? 'System').'</p>
        <p style="margin-top:60px;"><strong>Authorized Signatory</strong></p>
    </div>
    <div style="margin-top:20px; font-size:13px;">
        <strong>Notes:</strong>
        <ul>
            <li>Fees once paid will not be refunded.</li>
            <li>Please retain this receipt for future reference.</li>
            <li>Late fine is applicable after due date.</li>
        </ul>
    </div>
</div>';

// Send Mail
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com"; // your smtp
    $mail->SMTPAuth = true;
    $mail->Username = 'inext.acompleteitgroup.008@gmail.com';
    $mail->Password = 'eroi azmv zpdm pvzi'; // Google App Password
    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->setFrom("inext.acompleteitgroup.008@gmail.com", $row_school['company_name']);
    $mail->addAddress($student_email, $row['student_name']);  

    $mail->isHTML(true);
    $mail->Subject = "Fee Receipt - ".$row['student_name']." (".$row['admission_number'].")";
    $mail->Body    = $email_body;

    $mail->send();
     echo  "<script>window.location.href = 'dashboard.php';alert('Email Sent Successfully!');</script>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
