<?php
    date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
    session_start();
   // Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Require PHPMailer files
require '../vendor/autoload.php';

$msg = "";
// // ✅ Capture IP & MAC
    //     echo $ip_address = $_SERVER['REMOTE_ADDR'] .'</br>';
    //     echo $mac_address = exec('getmac').'</br>';
    //    echo $mac_address = shell_exec("arp -n $ip | awk '{print $3}' | head -n 1").'</br>';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sessionDB = $_POST['session'];
    $host = "localhost";
    $dbuser = "root";
    $dbpass = "";

    // Connect to MySQL
    $conn = mysqli_connect($host, $dbuser, $dbpass, $sessionDB);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql_rs1 = "SELECT * FROM `master_admin` WHERE `username`='$username' AND `password`='$password'";
    $query_rs1 = mysqli_query($conn, $sql_rs1);
    if (mysqli_num_rows($query_rs1) > 0) {
        $row = mysqli_fetch_assoc($query_rs1);
// ✅ Capture IP & MAC
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $mac_address = exec('getmac');
        $mac_address = strtok($mac_address, ' ');

        // ✅ If IP + MAC already saved & match → direct login
        if (!empty($row['ip_address']) && !empty($row['mac_address']) 
            && $row['ip_address'] == $ip_address 
            && $row['mac_address'] == $mac_address) {

            $_SESSION['admin_id'] = $row['admin_id']; 
            $_SESSION['name'] = $row['name'];
            $_SESSION['username'] = $row['username']; 
            $_SESSION['session_db'] = $sessionDB;

            // $_SESSION['admin'] = [
            //     'admin_id' => $row['admin_id'],
            //     'name' => $row['name'],
            //     'username' => $row['username'],
            //     'email' => $row['email'],
            //     'session_db' => $sessionDB
            // ];
            header("Location: dashboard.php");
            exit;

        } else {
        // ✅ Generate OTP
        $otp = rand(100000, 999999);

        // Save OTP & user info in session
        $_SESSION['pending_user'] = [
            'admin_id' => $row['admin_id'],
            'name' => $row['name'],
            'username' => $row['username'],
            'email' => $row['email'],
            'session_db' => $sessionDB
        ];
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_expire'] = time() + 300; // OTP valid for 5 minutes

     // ✅ Send Email with OTP
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'babbluabhi@gmail.com';
    $mail->Password = 'dpsr zgjv khie zbwl'; // Google App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('babbluabhi@gmail.com', 'DiGi-School');
    $mail->addAddress($row['email']); // User email
    $mail->isHTML(true);
    $mail->Subject = "Your Login OTP";
    $mail->Body = "Dear ".$row['name'].",<br><br>
                   Your OTP is: <b>".$otp."</b><br><br>
                   This OTP will expire in 5 minutes.";

    $mail->send();
    header("Location: otp_verify.php");
  exit;
            } catch (Exception $e) {
                $msg = '<div class="alert alert-danger">Mailer Error: ' . $mail->ErrorInfo . '</div>';
            }
        }
    } else {
        $msg = '<div class="alert alert-danger">Invalid Username / Password</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php');?>
</head>
<body style="background: linear-gradient(to bottom, #e5f3f8 0%, #C4FCEF 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="mt-2"><?php echo $msg;?></div>
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row" style="height:490px;">
                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 text-center" id="background" style="border-right:1px solid black;">
                                <img src="images/Sanskar Gyanpeeth.png" class="mt-5" style="width:75%">
                                <h4 class="text-center">Sanskar Gyanpeeth</h4>
                                <hr>
                                <h6 class="text-center">DiGi-School</h6>
                            </div> 
                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 m-auto d-block">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4" style="FONT-SIZE: 26px !important;font-weight: bold;margin-top: 15px;">Admin Login</h1>
                                    </div>
                                    
                                    <form method="post" action="index.php" autocomplete="off">
                                        <div class="form-group">
                                            <input type="text" name="username" class="form-control form-control-user" id="username" placeholder="Enter Your Username">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" name="password" id="Password" placeholder="Enter Your Password">
                                        </div>
                                        <div class="form-group">
                                            <select class="form-control form-control-user" name="session" id="session">
                                                <option value="digi_school" selected>2025-26</option> 
                                                <option value="2205_26">2025_26</option> 
                                                <option value="2024_24">2024-25</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="showpassword">
                                                <label class="custom-control-label" for="showpassword">Show Password</label>
                                            </div>
                                        </div>
                                        <button class="btn btn-info btn-user btn-block" name="login">Login</button>
                                        <a href="reset_password.php" class="btn btn-secondary btn-user btn-block" name="login">Reset Password</a>
                                    </form>
                                    <!-- <hr>
                                    <div class="text-center">
                                        <a class="btn btn-success btn-user btn-block" href="#">Register</a>
                                    </div> -->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JavaScript-->
    <?php include_once('include/script.php');?>
    <script>
        $(document).ready(function(){
            function showPassword(){
                var passInput=$("#Password");
                if(passInput.attr('type')==='password')
                {
                    passInput.attr('type','text');
                }else{
                    passInput.attr('type','password');
                }
            }
            $('#showpassword').click(function(){
                showPassword();    
            });

        });
    </script>
</body>
</html>