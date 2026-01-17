<?php
    include_once('include/config.php');

    $msg="";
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
                                <h4 class="text-center mt-3">View Company / Firm / Organisation</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <?php
                                    $company_id=base64_decode($_GET['company_id']);
                                    $sql="SELECT * FROM `master_company_info` WHERE `company_id`='$company_id'";
                                    $query=mysqli_query($conn,$sql);
                                    $row=mysqli_fetch_assoc($query);
                                ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                    <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Basic Details</h6></div>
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
                                        <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Enter Name of Company / Oganisation / Firm" value="<?php echo $row['company_name']; ?>" readonly>    
                                    </div>
                                    <div class="form-group">
                                        <label>Address</label><span class="text text-danger">*</span>
                                        <textarea class="form-control" name="address" id="address" placeholder="Enter Full Address" readonly><?php echo $row['address']; ?></textarea>    
                                    </div>
                                    <div class="form-group">
                                        <label>Country (ISD)</label>
                                        <input type="text" class="form-control" name="country" id="country" placeholder="Enter Country" value="<?php echo $row['country']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>State</label>
                                        <input type="text" class="form-control" name="state" id="state" placeholder="Enter State" value="<?php echo $row['state']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>City</label>
                                        <input type="text" class="form-control" name="city" id="city" placeholder="Enter City" value="<?php echo $row['city']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Pin Code</label>
                                        <input type="text" class="form-control" name="pincode" id="pincode" placeholder="Enter Pincode" value="<?php echo $row['pincode']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Tax No (GSTIN / VAT No.)</label>
                                        <input type="text" class="form-control" name="tax_no" id="tax_no" placeholder="Enter TAX No" value="<?php echo $row['tax_no']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>PAN No.</label>
                                        <input type="text" class="form-control" name="pan_no" id="pan_no" placeholder="Enter PAN No." value="<?php echo $row['pan_no']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Mobile</label>
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile" value="<?php echo $row['mobile']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Phone" value="<?php echo $row['phone']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email" value="<?php echo $row['email']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Website</label>
                                        <input type="text" class="form-control" name="website" id="website" placeholder="Enter Website" value="<?php echo $row['website']; ?>" readonly>  
                                    </div>
                                    <div class="form-group">
                                        <label>Session</label>
                                        <input type="text" class="form-control" name="session" id="session" placeholder="Enter Session" value="<?php echo $row['session']; ?>" readonly>  
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Books Start On</label>
                                            <input type="date" class="form-control" name="books_start_on" id="books_start_on" value="<?php echo $row['books_start_on']; ?>" readonly>  
                                        </div>
                                        <div class="form-group col-xs-6 col-sm-6 col-md-6">
                                            <label>Year Closing Date</label>
                                            <input type="date" class="form-control" name="year_closing_date" id="year_closing Date" value="<?php echo $row['year_closing_date']; ?>" readonly>  
                                        </div>   
                                    </div>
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