<?php
    include_once('include/config.php');
    $msg="";
    if(isset($_POST['register'])){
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
        $school_logo = $_FILES['school_logo']['name'];
        $school_logo_tmp = $_FILES['school_logo']['tmp_name'];
        $school_logo_size = $_FILES['school_logo']['size'];
        $ext_school_logo =pathinfo($school_logo,PATHINFO_EXTENSION);
        $school_logo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_school_logo=$company_name.'.'.$ext_school_logo;
        $folder_school_logo="images/".$rename_school_logo;
        $move_school_logo=move_uploaded_file($school_logo_tmp,$folder_school_logo);
        $sql="INSERT INTO `master_company_info`(`company_name`, `address`, `country`, `state`, `city`, `pincode`, `tax_no`, `pan_no`, `mobile`, `phone`, `email`, `website`, `session`, `books_start_on`, `year_closing_date`, `school_logo`) VALUES ('$company_name','$address','$country','$state','$city','$pincode','$tax_no','$pan_no','$mobile','$phone','$email','website','$session','$books_start_on','$year_closing_date','$rename_school_logo')";
        $query=mysqli_query($conn,$sql);
        if($query){
            $msg = '<div class="alert alert-success">Company Info Saved Successfully</div>';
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
                                <h4 class="text-center mt-3">Student Register</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                 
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