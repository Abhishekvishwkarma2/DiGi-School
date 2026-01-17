<?php
    include_once('include/config.php');
    date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)

    $msg="";
    if(isset($_POST['register'])){
        $company_id=mysqli_real_escape_string($conn,$_POST['company_id']);
        $company_name=mysqli_real_escape_string($conn,$_POST['company_name']);
        $address=mysqli_real_escape_string($conn,$_POST['address']);
        $country=mysqli_real_escape_string($conn,$_POST['country']);
        $state=mysqli_real_escape_string($conn,$_POST['state']);
        $city=mysqli_real_escape_string($conn,$_POST['city']);
        $pincode=mysqli_real_escape_string($conn,$_POST['pincode']);
        $tax_no=mysqli_real_escape_string($conn,$_POST['tax_no']);
        $pan_no=mysqli_real_escape_string($conn,$_POST['pan_no']);
        $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
        $phone=mysqli_real_escape_string($conn,$_POST['phone']);
        $email=mysqli_real_escape_string($conn,$_POST['email']);
        $website=mysqli_real_escape_string($conn,$_POST['website']);
        $session=mysqli_real_escape_string($conn,$_POST['session']);
        $books_start_on=mysqli_real_escape_string($conn,$_POST['books_start_on']);
        $year_closing_date=mysqli_real_escape_string($conn,$_POST['year_closing_date']);

    $query = mysqli_query($conn, "SELECT `school_logo` FROM `master_company_info` WHERE `company_id`=1");
    $row   = mysqli_fetch_assoc($query);
    $old_school_photo = $row['school_logo'];

    if (!empty($_FILES['school_logo']['name'])) {
       $school_logo = $_FILES['school_logo']['name'];
        $school_logo_tmp = $_FILES['school_logo']['tmp_name'];
        $school_logo_size = $_FILES['school_logo']['size'];
        $ext_school_logo =pathinfo($school_logo,PATHINFO_EXTENSION);
        $school_logo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_school_logo=$company_name.'.'.$ext_school_logo;
        $folder_school_logo="images/".$rename_school_logo;
        $move_school_logo=move_uploaded_file($school_logo_tmp,$folder_school_logo);
    } else {
        $rename_school_logo = $old_school_photo;
    }

        $updated_at=date('Y-m-d h:i:s');
     

        $sql="UPDATE `master_company_info` SET `company_name`='$company_name',`address`='$address',`country`='$country',`state`='$state',`city`='$city',`pincode`='$pincode',`tax_no`='$tax_no',`pan_no`='$pan_no',`mobile`='$mobile',`phone`='$phone',`email`='$email',`website`='$website',`session`='$session',`books_start_on`='$books_start_on',`year_closing_date`='$year_closing_date', `school_logo`='$rename_school_logo',`updated_at`='$updated_at' WHERE `company_id`=$company_id";
        $query=mysqli_query($conn,$sql);
        if($query){
               echo "<script>
                alert('Company Info Updated Successfully!');
                window.location.href='company.php'; // Redirect page
              </script>";
        }else{
            $msg = '<div class="alert alert-danger">Company Info Not Saved</div>';    
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Update Company / Firm / Organisation</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                    <?php
                                        $company_id=base64_decode($_GET['company_id']);
                                        $sql="SELECT * FROM `master_company_info` WHERE `company_id`='$company_id'";
                                        $query=mysqli_query($conn,$sql);
                                        $row=mysqli_fetch_assoc($query);
                                    ?>
                                    <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Basic Details</h6></div>
                                    <input type="hidden" class="form-control" name="company_id" id="company_id" value="<?php echo $row['company_id']; ?>">    
                                      <div class="form-group">
                                        <label>School Logo<span class="text text-danger">*</span>
                                            <span>(Upload Only JPG, JPEG, PNG)</span>
                                        </label><br>
                                                                                                                <img src="images/<?php echo $row['school_logo']; ?>" 
     id="previewImage" 
     onerror="this.onerror=null; this.src='images/img_avatar.png';" 
     style="width:150px;height:150px;border-radius:10px;">
                                        <br>
                                        <input type="file" id="myFile" name="school_logo" accept="image/jpg, image/jpeg, image/png" onchange="validateFile_photo()">
                                    </div>
                                    <div class="form-group">
                                        <label>Enter Name of Company / Firm / Organisation</label><span class="text text-danger">*</span>
                                        <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Enter Name of Company / Oganisation / Firm" value="<?php echo $row['company_name']; ?>">    
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label><span class="text text-danger">*</span>
                                        <textarea class="form-control" name="address" id="address" placeholder="Enter Full Address"><?php echo $row['address']; ?></textarea>    
                                    </div>
                                    <div class="form-group">
                                        <label>Country (ISD)</label>
                                        <input type="text" class="form-control" name="country" id="country" placeholder="Enter Country" value="<?php echo $row['country']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>State</label>
                                        <input type="text" class="form-control" name="state" id="state" placeholder="Enter State" value="<?php echo $row['state']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>City</label>
                                        <input type="text" class="form-control" name="city" id="city" placeholder="Enter City" value="<?php echo $row['city']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Pin Code</label>
                                        <input type="text" class="form-control" name="pincode" id="pincode" placeholder="Enter Pincode" value="<?php echo $row['pincode']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Tax No (GSTIN / VAT No.)</label>
                                        <input type="text" class="form-control" name="tax_no" id="tax_no" placeholder="Enter TAX No" value="<?php echo $row['tax_no']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>PAN No.</label>
                                        <input type="text" class="form-control" name="pan_no" id="pan_no" placeholder="Enter PAN No." value="<?php echo $row['pan_no']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Mobile</label>
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile" value="<?php echo $row['mobile']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Phone" value="<?php echo $row['phone']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email" value="<?php echo $row['email']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Website</label>
                                        <input type="text" class="form-control" name="website" id="website" placeholder="Enter Website" value="<?php echo $row['website']; ?>">  
                                    </div>
                                    <div class="form-group">
                                        <label>Session</label>
                                        <input type="text" class="form-control" name="session" id="session" placeholder="Enter Session" value="<?php echo $row['session']; ?>">  
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Books Start On</label>
                                            <input type="date" class="form-control" name="books_start_on" id="books_start_on" value="<?php echo $row['books_start_on']; ?>">  
                                        </div>
                                        <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Year Closing Date</label>
                                            <input type="date" class="form-control" name="year_closing_date" id="year_closing Date" value="<?php echo $row['year_closing_date']; ?>">  
                                        </div>   
                                    </div>
                                    <button name="register" class="btn btn-info btn-user btn-block">Update Company Info</button>
                                </form>
                             </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            // function validateMobile() {
            //     let mobile = document.getElementById("m").value;
            //     let message = document.getElementById("mobile_validate");
                
            //     if (/^\d{10}$/.test(mobile)) {
            //         message.innerText = "";
            //     } else {
            //         message.style.color = "red";
            //         message.innerText = "Invalid Mobile Number! Please Enter 10 Digit Mobile Number";
            //     }
            // }
        
            // $('#contact').keyup(function(){
            //     validateMobile();
            // });

            // $("#email").on("keyup", function() {
            //     var email = $(this).val();

            //     if (email.length >= 3) { // Only check when the username is at least 3 characters long
            //         $.ajax({
            //             url: "ajax/check_email.php",
            //             type: "POST",
            //             data: { email: email },
            //             success: function(response) {
            //                 if (response == 'taken') {
            //                     $("#availability_email_check").text("Email already Exist!").css("color", "red");
                               
            //                 } else {
            //                     $("#availability_email_check").text("Email is available.").css("color", "green");
            //                 }
            //             }
            //         });
            //     } else {
            //         $("#availability_email_check").text(""); // Clear status if username is less than 3 characters
            //     }
            // });
            $('#myFile').on('change', function () {
                const file = this.files[0];
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 200 * 1024; // 200KB

                if (!file) {
                alert('Please select a file.');
                return;
                }

                if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, JPEG, and PNG formats are allowed.');
                this.value = ''; // Clear input
                $('#previewImage').attr('src', 'images/img_avatar.png');
                return;
                }

                if (file.size > maxSize) {
                alert('File size should be less than 200KB.');
                this.value = ''; // Clear input
                $('#previewImage').attr('src', 'images/img_avatar.png');
                return;
                }

                // Preview the image
                const reader = new FileReader();
                reader.onload = function (e) {
                $('#previewImage').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
            });

        
        });
               
    </script>

</body>

</html>