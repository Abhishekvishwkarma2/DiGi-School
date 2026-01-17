<?php
ob_clean();
session_start();
include_once('include/config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

require('vendor/autoload.php'); // Make sure Razorpay SDK is installed
date_default_timezone_set('Asia/Kolkata');

// Your Razorpay Keys
$api_key = "rzp_test_eCy5pQMbIsU1rM";
$api_secret = "rNFRxMkZdIPaeiGLhHC25Tin";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_id = $_POST['razorpay_payment_id'];
    $order_id = $_POST['razorpay_order_id'];
    $signature = $_POST['razorpay_signature'];

    $api = new Api($api_key, $api_secret);

    // Verify Signature
    $attributes = [
        'razorpay_order_id' => $order_id,
        'razorpay_payment_id' => $payment_id,
        'razorpay_signature' => $signature
    ];

    try {
        $api->utility->verifyPaymentSignature($attributes);
        // Signature Verified
        // Now update your database
        $transaction_datetime=date('Y-m-d h:i:s');
        $status="Success";
        $transaction_id=$payment_id;
        echo $sql = "UPDATE `transaction` SET `transaction_id`='$transaction_id',`transaction_status`='$status',`transaction_datetime`='$transaction_datetime' WHERE `order_id`='$order_id'";
        $query = mysqli_query($conn, $sql);
        if ($query) {
            echo "SELECT `email` FROM `transaction` WHERE `order_id`='$order_id'";
            $query_email=mysqli_query($conn,"SELECT `email` FROM `transaction` WHERE `order_id`='$order_id'");
            $row_email=mysqli_fetch_assoc($query_email);
            $email=$row_email['email'];
            echo $sql_rs2="SELECT * FROM `temp_registration_form` WHERE `email`='$email'";
            $query_rs2=mysqli_query($conn,$sql_rs2);
            $row_rs2=mysqli_fetch_assoc($query_rs2);
            $name=$row_rs2['name'];
            $fathers_name=$row_rs2['fathers_name'];
            $mothers_name=$row_rs2['mothers_name'];
            $dob=$row_rs2['dob'];
            $mobile_number=$row_rs2['mobile_number'];
            $present_address=$row_rs2['present_address'];
            $admission_in_class=$row_rs2['admission_in_class'];
            $previous_school_name=$row_rs2['previous_school_name'];
            $looking_for=$row_rs2['looking_for'];
                $query_application=mysqli_query($conn,"SELECT `application_number` FROM `registration_form` ORDER BY `application_number` desc LIMIT 1");
    if($rowcount_application=mysqli_num_rows($query_application) > 0){
        $row_application=mysqli_fetch_assoc($query_application);
     $lastAppNo = $row_application['application_number'];
     $parts = explode('/', $lastAppNo);
     $lastNumber = intval($parts[2]);
     $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
     $application_number = "XIS/2025-26/" . $newNumber;
    // } 
    }else{
    $application_number = "XIS/2025-26/0001";
    //$application_number = "SGP/2025-26/" . $newNumber;
    }
            // $application_number=$row_rs2['application_number'];
            $gender=$row_rs2['gender'];
            $photo=$row_rs2['photo'];
            $user_status="Active";
            $sql_rs3="INSERT INTO `registration_form`( `name`, `fathers_name`, `mothers_name`, `dob`, `mobile_number`, `email`, `present_address`, `admission_in_class`, `previous_school_name`, `looking_for`, `status`,`application_number`,`gender`,`photo`) VALUES ('$name','$fathers_name','$mothers_name','$dob','$mobile_number','$email','$present_address','$admission_in_class','$previous_school_name','$looking_for','$user_status','$application_number','$gender','$photo')";
            $query_rs3=mysqli_query($conn,$sql_rs3);
            if($query_rs3){
                $query_mail=mysqli_query($conn,"SELECT * FROM `email_config` WHERE `id`='1'");
                $row_mail=mysqli_fetch_assoc($query_mail);
                $email_body = '
                <!DOCTYPE html>
                    <html>
                    <head>
                        <meta charset="UTF-8">
                    </head>
                    <body>
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;border:1px solid #ddd;font-family:Arial,Helvetica,sans-serif;color:black;background: #f9fffa;">
                        <tbody>
                           <tr>
                               <td style="padding:10px 15px;font-family:Arial,Helvetica,sans-serif">
                                    <p style="color:black;font-size:14px">GGCET ST XAVIERS INTERNATIONAL SCHOOL</p>
                                    <p style="color:black;font-size:14px">SHRI RAM KUNJ, NAWADIH, BHULI-HIRAK ROAD, DHANBAD - 828130</p>
                                    </hr>
                                   <p style="color:black;font-size:14px">Dear '.$name.',</p>
                                   <p style="color:black;font-size:14px">Thank you for completing your online admission form for Class - '.$admission_in_class.' at GGCET ST XAVIERS INTERNATIONAL SCHOOL.</p>
                                   <p style="color:black;font-size:14px">Here are your account details:</p>
                                   <p style="color:black;font-size:14px">Email: <b>'.$email.'</b></p>
                                    <p style="color:black;font-size:14px">Application Number: <b>'.$application_number.'</b></p>
                                   <p style="color:black;font-size:14px"><a href="https://e-admission.in/ggcet_online_admission/index.php">Login to Your Account</a></p>
                                   <p style="color:black;font-size:10px">Note:  Please don’t reply this email. This is system generated email. </p>
                               </td>
                            </tr>
                        </tbody>
                    </table>
                    </body>
</html>
                ';
                //Mail
                $mail = new PHPMailer(true);
                try {
                //Server settings
                    $mail->SMTPDebug = false;                      //Enable verbose debug output
                    $mail->isSMTP();
                    $mail->SMTPAuth   = true;  
                    $mail->SMTPSecure = "ssl";                                         //Send using SMTP
                    $mail->Host       = $row_mail['host'];                     //Set the SMTP server to send through                           //Enable SMTP authentication
                    $mail->Username   = $row_mail['username'];                     //SMTP username
                    $mail->Password   = $row_mail['password'];                               //SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
                
                    //Recipients
                    $mail->setFrom($row_mail['username'], "XIS Online Admission");
                    $mail->addAddress($email, $name);     //Add a recipient
                    //$mail->addAddress($row_mail['username'], "XIS Online Admission");               //Name is optional
                    $mail->addReplyTo($row_mail['username'], "XIS Online Admission");
                    // $mail->addCC('cc@example.com');
                    // $mail->addBCC('bcc@example.com');
                
                    //Attachments
                    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
                    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
                
                    //Content
                    $content = '';
                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->Subject = 'Admission Form Submitted & Payment Received – GGCET ST XAVIERS INTERNATIONAL SCHOOL';
                    $mail->Body    = $email_body;
                    $mail->CharSet = 'UTF-8';

                        // Email Priority
    $mail->Priority = 1;
    $mail->addCustomHeader('X-MSMail-Priority', 'High');
    $mail->addCustomHeader('Importance', 'High');
    $mail->addCustomHeader('X-Priority', '1');

                    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
                             $mail->send();
                }catch (Exception $e) {
                        echo '<p style="color: white;">Email Error: ' . $mail->ErrorInfo . '</p>';
                } 
               echo  "<script>window.location.href = 'receipt_details.php?id=".$order_id."';alert('Thank You for Submission ! Check Your Inbox');</script>";
            } else {
                echo '<p style="color: white;">Registration Insert Failed: ' . mysqli_error($conn) . '</p>';
            }
        } else {
            echo '<p style="color: white;">Transaction Update Failed</p>';
        }
    } catch (SignatureVerificationError $e) {
        echo '<h2 style="color:white;">Payment Verification Failed</h2>';
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
} else {
    echo "Invalid Access.";
}
?>