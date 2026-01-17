<?php
    include_once('include/config.php');
    date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
    session_start();
    $msg="";
    $admission_no = isset($_GET['admission_no']) ? $_GET['admission_no'] : '';
    if(isset($_POST['login'])){
        $admission_no=mysqli_real_escape_string($conn,$_POST['admission_no']);
        $password=mysqli_real_escape_string($conn,$_POST['password']);
        $sql_rs1="SELECT * FROM `master_student_details` WHERE `admission_no`='$admission_no' AND `password`='$password'";
        $query_rs1=mysqli_query($conn,$sql_rs1);
        if(mysqli_num_rows($query_rs1)>0){
            $row=mysqli_fetch_assoc($query_rs1);
            //$verify=password_verify($password,$row['password']);
            //if($verify==1){
                $_SESSION['student_id']=$row['student_id'];
                $_SESSION['student_name']=$row['student_name'];
                $_SESSION['admission_no']=$row['admission_no'];
                header('Location:dashboard.php');
            // }
            // else{
            //     $msg='<div class="alert alert-danger">Invalid Username / Password</div>';
            // }
        }
        else{
            $msg='<div class="alert alert-danger">Invalid Username / Password</div>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php');?>
    <style>
.login-row {
    display: flex;
    min-height: 80vh;
}

#background {
    background-image: url('images/login_icon.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 563px;
}
/* Optional: better scaling for smaller devices */
@media (max-width: 768px) {
  .login-section {
    background-position: center top;
  }
}
    </style>
</head>
<body style="background: linear-gradient(to bottom, #32b5e4 0%, #12dbac 100%););">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="mt-2"><?php echo $msg;?></div>
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row login-row">
                            <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5 text-center" id="background">
                           
                            </div> 
                            <div class="col-xs-7 col-sm-7 col-md-7 col-lg-7 m-auto d-block">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4" style="FONT-SIZE: 26px !important;font-weight: bold;margin-top: 15px;">Student Login</h1>
                                    </div>
                                    
                                    <form method="post" action="index.php" autocomplete="off">
                                        <div class="form-group">
                                            <input type="text" name="admission_no" class="form-control form-control-user" id="admissionno"   value="<?php echo htmlspecialchars($admission_no); ?>" placeholder="Enter Admission Number">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user" name="password" id="Password" placeholder="Enter Your Password">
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