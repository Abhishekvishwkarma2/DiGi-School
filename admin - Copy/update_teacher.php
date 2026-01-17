<?php
    include_once('include/config.php');

    $msg="";
   
    if(isset($_POST['register'])){
   // Example: escape all POST inputs before using in query
  // 1. Collect data
    $teacher_id = $_POST['teacher_id'];
    $name = $_POST['name'];
    $class = $_POST['class'];
        $section = $_POST['section'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $blood_group = $_POST['blood_group'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address_present = $_POST['address_present'];
    $address_permanent = $_POST['address_permanent'];
    $emergency_contact = $_POST['emergency_contact'];

    $employee_code = strtoupper("TCH" . date("ymdhis")); // auto-generate code
    $date_of_joining = $_POST['date_of_joining'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $subject_specialization = $_POST['subject_specialization'];
    $qualification = $_POST['qualification'];
    $experience_years = $_POST['experience_years'];
    $previous_school = $_POST['previous_school'];

    $bank_name = $_POST['bank_name'];
    $account_number = $_POST['account_number'];
    $ifsc_code = $_POST['ifsc_code'];
    $pan_number = $_POST['pan_number'];
    $aadhaar_number = $_POST['aadhaar_number'];

    $username = $_POST['username'];
    $role = $_POST['role'];
  
    $query = mysqli_query($conn, "SELECT `photo`,`resume` FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
    $row   = mysqli_fetch_assoc($query);
    $old_photo = $row['photo'];
    $old_resume = $row['resume'];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_size = $_FILES['photo']['size'];
        $ext_photo =pathinfo($photo,PATHINFO_EXTENSION);
        $photo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_photo=date("ymdhis").'_'.$name.'.'.$ext_photo;
        $folder_photo="images/".$rename_photo;
        $move_photo=move_uploaded_file($photo_tmp,$folder_photo);
    } else {
        $rename_photo = $old_photo;
    }

     if (!empty($_FILES['resume']['name'])) {
        $resume = $_FILES['resume']['name'];
        $resume_tmp = $_FILES['resume']['tmp_name'];
        $resume_size = $_FILES['resume']['size'];
        $ext_resume =pathinfo($resume,PATHINFO_EXTENSION);
        $resume_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_resume=date("ymdhis").'_'.$resume.'.'.$ext_father_photo;
        $folder_resume="images/".$rename_resumeo;
        $move_resume=move_uploaded_file($resume_tmp,$folder_resume);
    } else {
        $rename_resume = $old_resume; 
    }

   
        echo $sql = "UPDATE master_teacher SET 
    name = '$name',
    gender = '$gender',
    dob = '$dob',
    blood_group = '$blood_group',
    photo = '$rename_photo',
    mobile = '$mobile',
    email = '$email',
    address_present = '$address_present',
    address_permanent = '$address_permanent',
    emergency_contact = '$emergency_contact',
    employee_code = '$employee_code',
    date_of_joining = '$date_of_joining',
    department = '$department',
    designation = '$designation',
    subject_specialization = '$subject_specialization',
    qualification = '$qualification',
    experience_years = '$experience_years',
    previous_school = '$previous_school',
    resume = '$rename_resume',
    bank_name = '$bank_name',
    account_number = '$account_number',
    ifsc_code = '$ifsc_code',
    pan_number = '$pan_number',
    aadhaar_number = '$aadhaar_number',
    username = '$username',
    password = '$password',
    role = '$role',
    class = '$class',
    section='$section',
    updated_at = NOW()
WHERE teacher_id = '$teacher_id'";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
       // echo "updated";
    echo "<script>
        alert('Update successful!');
        window.location.href = 'teacher.php'; // or any other page
    </script>";
    } else {
      //echo "not saved";
      $msg = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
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
                                <h4 class="text-center mt-3">Update Profile</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                  <?php 
                    $teacher_id=base64_decode($_GET['teacher_id']);
    $query=mysqli_query($conn,"SELECT * FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
    $row=mysqli_fetch_assoc($query);
              ?>                    
                                   
       <fieldset class="border p-3 mb-3">
            <legend>Personal Information</legend>
            <div class="row">
                                <div class="col-md-3">
                                     <img src="images/<?php echo !empty($row['photo']) ? $row['photo'] : 'img_avatar.png'; ?>" style="width:200px;"/>
          <input type="file" class="form-control" name="photo">
                                </div>
                <div class="col-md-3"><label>Teacher ID</label><input type="text" name="teacher_id" class="form-control" value="<?php echo $row['teacher_id']; ?>" readonly></div>
                                <div class="col-md-3"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>"></div>
                <div class="col-md-2">
          <label>Class</label><span class="text text-danger">*</span>
          <select class="form-control" name="class" required>
            <option value="<?php echo !empty($row['class']) ? $row['class'] : ''; ?>">
    <?php echo !empty($row['class']) ? $row['class'] : 'NA'; ?>
</option>
<option>-----------</option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_class` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['class']?>"><?php echo $row_class['class']?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Section</label>
          <select class="form-control" name="section">
             <option value="<?php echo !empty($row['section']) ? $row['section'] : ''; ?>">
    <?php echo !empty($row['section']) ? $row['section'] : 'NA'; ?>
</option>
<option>-----------</option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_section` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['section']?>"><?php echo $row_class['section']?></option>
            <?php
              }
            ?>
          </select>
        </div>
                <div class="col-md-3"><label>Gender</label>
                    <select name="gender" class="form-control">
                         <option value="<?php echo !empty($row['gender']) ? $row['gender'] : ''; ?>">
    <?php echo !empty($row['gender']) ? $row['gender'] : 'NA'; ?>
</option>
<option>-----------</option>
                        <option>Male</option><option>Female</option><option>Other</option>
                    </select>
                </div>
                <div class="col-md-3"><label>DOB</label><input type="date" name="dob" class="form-control" value="<?php echo $row['dob']?>"></div>
                <div class="col-md-3"><label>Blood Group</label><input type="text" name="blood_group" class="form-control" value="<?php echo $row['blood_group']?>"></div>

                <div class="col-md-4"><label>Mobile</label><input type="text" name="mobile" class="form-control" value="<?php echo $row['mobile']?>"></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo $row['email']?>" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6"><label>Present Address</label><textarea name="address_present" class="form-control"><?php echo $row['address_present']?></textarea></div>
                <div class="col-md-6"><label>Permanent Address</label><textarea name="address_permanent" class="form-control"><?php echo $row['address_permanent']?></textarea></div>
                <div class="col-md-4"><label>Emergency Contact</label><input type="text" name="emergency_contact" class="form-control" value="<?php echo $row['emergency_contact']?>"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Professional Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Date of Joining</label><input type="date" name="date_of_joining" class="form-control" value="<?php echo $row['date_of_joining']?>"></div>
                <div class="col-md-3"><label>Department</label><input type="text" name="department" class="form-control" value="<?php echo $row['department']?>"></div>
                <div class="col-md-3"><label>Designation</label><input type="text" name="designation" class="form-control" value="<?php echo $row['designation']?>"></div>
                <div class="col-md-3"><label>Subject Specialization</label><input type="text" name="subject_specialization" class="form-control" value="<?php echo $row['subject_specialization']?>"></div>
                <div class="col-md-3"><label>Qualification</label><input type="text" name="qualification" class="form-control" value="<?php echo $row['qualification']?>"></div>
                <div class="col-md-3"><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control" value="<?php echo $row['experience_years']?>"></div>
                <div class="col-md-3"><label>Previous School</label><input type="text" name="previous_school" class="form-control" value="<?php echo $row['previous_school']?>"></div>
                
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Bank Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" value="<?php echo $row['bank_name']?>"></div>
                <div class="col-md-3"><label>Account Number</label><input type="text" name="account_number" class="form-control" value="<?php echo $row['account_number']?>"></div>
                <div class="col-md-3"><label>IFSC Code</label><input type="text" name="ifsc_code" class="form-control" value="<?php echo $row['ifsc_code']?>"></div>
                <div class="col-md-3"><label>PAN Number</label><input type="text" name="pan_number" class="form-control" value="<?php echo $row['pan_number']?>"></div>
                <div class="col-md-3"><label>Aadhaar Number</label><input type="text" name="aadhaar_number" class="form-control" value="<?php echo $row['aadhaar_number']?>"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Login Credentials</legend>
            <div class="row">
                <div class="col-md-4"><label>Username</label><input type="text" name="username" class="form-control" value="<?php echo $row['username']?>" ></div>

                <div class="col-md-4"><label>Role</label>
                    <select name="role" class="form-control">
                                    <option value="<?php echo !empty($row['role']) ? $row['role'] : ''; ?>">
    <?php echo !empty($row['role']) ? $row['role'] : 'NA'; ?>
</option>
<option>-----------</option>
                        <option value="Teacher">Teacher</option>
                        <option value="HOD">HOD</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-3">
                    
                <label>Resume</label>
                  <input type="file" name="resume" class="form-control">

    <?php if (!empty($row['resume'])) { ?>
        <a href="images/<?php echo $row['resume']; ?>" 
           target="_blank" 
           class="btn btn-sm btn-info mt-2">
           Resume
        </a>
    <?php } ?>
            </div>
            </div>
        </fieldset>
  <div class="mt-3">
      <button class="btn btn-primary" name="register">Update</button>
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