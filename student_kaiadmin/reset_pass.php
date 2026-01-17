<?php
    date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
    include_once('include/config.php');
    session_start();
$msg="";
if (isset($_POST['login'])) {
    $email=$_SESSION['email'];
    $password=mysqli_real_escape_string($conn,$_POST['password']);
    $confirm_password=mysqli_real_escape_string($conn,$_POST['confirm_password']);
    $updated_at=date('Y-m-d h:i:s');
    $sql_rs1 = "UPDATE `master_student_details` SET `password`='$password',`updated_at`='$updated_at' WHERE `email`='$email'";
    $query_rs1 = mysqli_query($conn, $sql_rs1);
    if($query_rs1){
             echo "<script>
            alert('✅ Password Reset successfully!');
            window.location.href = 'index.php';
          </script>";
        }else{
            $msg='<div alert alert-danger>Password Not Changed!</div>';    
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
                            <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5 text-center" id="background" style="border-right:1px solid black; background-image: url('images/login_icon.jpeg');">
                                
                            </div> 
                            <div class="col-xs-7 col-sm-7 col-md-7 col-lg-7 m-auto d-block">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4" style="FONT-SIZE: 26px !important;font-weight: bold;margin-top: 15px;">Reset Password</h1>
                                    </div>
                                    
                                    <form method="post" action="reset_pass.php" autocomplete="off">
                                        <div class="form-group position-relative">
                                            <input type="password" name="password" class="form-control form-control-user" id="passwordField" placeholder="Enter Your Password">
                                            <!-- Eye Icon -->
    <span id="togglePassword"
        style="position:absolute; right:0px; top:8px; cursor:pointer; font-size:18px;">
        👁️
    </span>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="confirm_password" class="form-control form-control-user" id="passwordField1" placeholder="Confirm Password">
                                             <span id="togglePassword1"
        style="position:absolute; right:59px; top:177px; cursor:pointer; font-size:18px;">
        👁️
    </span>
                                        </div>
                                        
                              
                                        <button class="btn btn-info btn-user btn-block" name="login">Reset Password</button>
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
document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordField = document.getElementById('passwordField');
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);

    // Change icon emoji
    this.textContent = type === 'password' ? '👁️' : '🙈';
});

document.getElementById('togglePassword1').addEventListener('click', function () {
    const passwordField = document.getElementById('passwordField1');
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);

    // Change icon emoji
    this.textContent = type === 'password' ? '👁️' : '🙈';
});
    </script>
</body>
</html>