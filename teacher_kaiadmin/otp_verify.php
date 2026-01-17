<?php
    include_once('include/config.php');
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php';

if (!isset($_SESSION['pending_user'])) {
    header("Location: index.php");
    exit;
}

$msg = "";

// ✅ Connect to database
// $host = "localhost";
//    $dbuser = "root";
//     $dbpass = "";
// $dbname = $_SESSION['pending_user']['session_db'];
// $conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

// if (!$conn) {
//     die("Database connection failed: " . mysqli_connect_error());
// }

// ✅ Verify OTP
if (isset($_POST['verify'])) {
    $enteredOtp = trim($_POST['otp']);

    if (isset($_SESSION['otp']) && $_SESSION['otp'] == $enteredOtp && time() < $_SESSION['otp_expire']) {
        $user = $_SESSION['pending_user'];
        // Secure values before query
// // ✅ Capture IP & MAC
//         $ip = $_SERVER['REMOTE_ADDR'];
//         $mac_address = exec('getmac');
//         $mac = strtok($mac_address, ' ');
// // Get admin_id from array
// $admin_id = (int)$user['admin_id']; // typecast to integer for safety
//         $sql = "UPDATE master_admin 
//                 SET ip_address='$ip', 
//                     mac_address='$mac',
//                     updated_at=NOW() 
//                 WHERE admin_id='$admin_id'";
                
//         mysqli_query($conn, $sql);

        // ✅ Direct login
      //  $_SESSION['admin'] = $user;
        $_SESSION['teacher_id'] = $_SESSION['pending_user']['teacher_id']; 
        $_SESSION['name'] = $_SESSION['pending_user']['name'];
        $_SESSION['username'] = $_SESSION['pending_user']['username']; 
        $_SESSION['email'] = $_SESSION['pending_user']['email']; 
        //$_SESSION['session_db'] = $_SESSION['pending_user']['session_db'];
        unset($_SESSION['pending_user'], $_SESSION['otp'], $_SESSION['otp_expire']);

        header("Location: reset_pass.php");
        exit;
    } else {
        $msg = '<div class="alert alert-danger">Invalid or Expired OTP</div>';
    }
}

// ✅ Resend OTP
if (isset($_POST['resend'])) {
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expire'] = time() + 300; // 5 minutes
    $user = $_SESSION['pending_user'];

    // Send email again
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'babbluabhi@gmail.com';
        $mail->Password = 'dpsr zgjv khie zbwl'; // ⚠️ App Password, not Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('babbluabhi@gmail.com', 'DiGi-School');
        $mail->addAddress($user['email']);
        $mail->isHTML(true);
        $mail->Subject = "Your Login OTP";
        $mail->Body = "Dear " . htmlspecialchars($user['name']) . ",<br><br>
                       Your new OTP is: <b>$otp</b><br><br>
                       This OTP will expire in 5 minutes.";

        $mail->send();
        $msg = '<div class="alert alert-success">A new OTP has been sent to your email.</div>';
    } catch (Exception $e) {
        $msg = '<div class="alert alert-danger">Mailer Error: ' . $mail->ErrorInfo . '</div>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center">Enter OTP</h3>
        <?php echo $msg; ?>
        <form method="post">
            <div class="form-group">
                <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" required>
            </div>
            <button type="submit" name="verify" class="btn btn-success btn-block">Verify OTP</button>
        </form>
        <form method="post" class="mt-3">
            <button type="submit" name="resend" class="btn btn-warning btn-block">Resend OTP</button>
        </form>
    </div>
</div>
</body>
</html>
