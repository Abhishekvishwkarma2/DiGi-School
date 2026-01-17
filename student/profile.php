<?php
    include_once('include/config.php');
    session_start();
    $msg="";

    if(isset($_POST['register'])){
      $admission_no = $_POST['admission_no'];
      $student_name = $_POST['student_name'];
      $class = $_POST['class'];
      $section = $_POST['section'];
      $roll_no = $_POST['roll_no'];
      $route = $_POST['route'];
      $bus_no = $_POST['bus_no'];
      $caste = $_POST['caste'];
      $category = $_POST['category'];
      $house = $_POST['house'];
      $address = $_POST['address'];
      $state = $_POST['state'];
      $city = $_POST['city'];
      $pincode = $_POST['pincode'];
      $contact_no = $_POST['contact_no'];
      $email = $_POST['email'];
      $dob = $_POST['dob'];
      $gender = $_POST['gender'];

      $father_name = $_POST['father_name'];
      $f_contact_no = $_POST['f_contact_no'];
      $f_qualification = $_POST['f_qualification'];
      $f_occupation = $_POST['f_occupation'];
      $f_dob = $_POST['f_dob'];

      $mother_name = $_POST['mother_name'];
      $m_contact_no = $_POST['m_contact_no'];
      $m_qualification = $_POST['m_qualification'];
      $m_occupation = $_POST['m_occupation'];
      $m_dob = $_POST['m_dob'];

      $parent_wedding_date = $_POST['parent_wedding_date'];

      // Upload file handling (use earlier example or default empty string)
      $student_photo = ''; 
      $father_photo = ''; 
      $mother_photo = ''; 

      $last_school_name = $_POST['last_school_name'];
      $last_exam_given = $_POST['last_exam_given'];

      $year = $_POST['year'];
      // $staus = $_POST['staus'];
      $marks = $_POST['marks'];
      $board_university = $_POST['board_university'];

      $tc = $_POST['tc'];
      $cc = $_POST['cc'];
      $report = $_POST['report'];
      $dob_certificate = $_POST['dob_certificate'];
      $affidevit = $_POST['affidevit'];
      $remarks = $_POST['remarks'];

      $remarks = $_POST['remarks'];
      $last_exam_given = $_POST['last_exam_given'];
      $year = $_POST['year'];
      $status = $_POST['status'];
      $marks = $_POST['marks'];
      $board_university = $_POST['board_university'];

      $blood_group = $_POST['blood_group'];
      $vision_left = $_POST['vision_left'];
      $vision_right = $_POST['vision_right'];
      $height = $_POST['height'];
      $weight = $_POST['weight'];
      $dental_hygiene = $_POST['dental_hygiene'];

      $hostel_room_no = $_POST['hostel_room_no'];
      $bed_no = $_POST['bed_no'];
      $scholarship_no = $_POST['scholarship_no'];
      $admission_form_no = $_POST['admission_form_no'];
      $date_of_admission = $_POST['date_of_admission'];
      $ledger_balance = $_POST['ledger_balance'];
      // $commnents = $_POST['commnents'];

      $aadhar = $_POST['aadhar'];
      $biometric_rfid_no = $_POST['biometric_rfid_no'];
      $child_unique_id = $_POST['child_unique_id'];
      $gr_no = $_POST['gr_no'];
      $family = $_POST['family'];
      $status_in_school = $_POST['status_in_school'];
      $discontinue_date = $_POST['discontinue_date'];
      $adm_cate = $_POST['adm_cate'];

        $sql = "INSERT INTO master_student_details (
        admission_no, student_name, class, section, roll_no, route, bus_no, caste, category, house,
        address, state, city, pincode, contact_no, email, dob, gender,
        father_name, f_contact_no, f_qualification, f_occupation, f_dob,
        mother_name, m_contact_no, m_qualification, m_occupation, m_dob,
        parent_wedding_date, student_photo, father_photo, mother_photo,
        last_school_name, tc, cc, report, dob_certificate, affidevit, remarks,
        last_exam_given, year, status, marks, board_university,
        blood_group, vision_left, vision_right, height, weight, dental_hygiene,
        hostel_room_no, bed_no, scholarship_no, admission_form_no,
        date_of_admission, ledger_balance,
        aadhar, biometric_rfid_no, child_unique_id, gr_no, family,
        status_in_school, discontinue_date,adm_cate,route_id
    ) VALUES (
        '$admission_no', '$student_name', '$class', '$section', '$roll_no', '$route', '$bus_no', '$caste', '$category', '$house',
        '$address', '$state', '$city', '$pincode', '$contact_no', '$email', '$dob', '$gender',
        '$father_name', '$f_contact_no', '$f_qualification', '$f_occupation', '$f_dob',
        '$mother_name', '$m_contact_no', '$m_qualification', '$m_occupation', '$m_dob',
        '$parent_wedding_date', '$student_photo', '$father_photo', '$mother_photo',
        '$last_school_name', '$tc', '$cc', '$report', '$dob_certificate', '$affidevit', '$remarks',
        '$last_exam_given', '$year', '$status', '$marks', '$board_university',
        '$blood_group', '$vision_left', '$vision_right', '$height', '$weight', '$dental_hygiene',
        '$hostel_room_no', '$bed_no', '$scholarship_no', '$admission_form_no',
        '$date_of_admission', '$ledger_balance',
        '$aadhar', '$biometric_rfid_no', '$child_unique_id', '$gr_no', '$family',
        '$status_in_school', '$discontinue_date','$adm_cate','$route'
    )";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      //echo "saved";
      $msg = "<div class='alert alert-success'>Student record inserted successfully!</div>";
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
                                <h4 class="text-center mt-3">Profile</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                 <?php
                                   $student_id=$_SESSION['student_id'];
    $query=mysqli_query($conn,"SELECT * FROM `master_student_details` WHERE `student_id`='$student_id'");
    $row=mysqli_fetch_assoc($query);
    ?>
                                <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Student Info</legend>
      <div class="row">
        <div class="col-md-4">
          <label>Admission No</label>
          <input type="text" class="form-control" name="admission_no" value="<?php echo $row['admission_no']; ?>">
        </div>
        <div class="col-md-4">
          <label>Admission Category</label>
          <input type="text" class="form-control" name="adm_cate" value="<?php echo $row['adm_cate']; ?>" readonly>
        </div>
        <div class="col-md-4">
          <label>Student Name</label>
          <input type="text" class="form-control" name="student_name" value="<?php echo $row['student_name']; ?>">
        </div>
        <div class="col-md-2">
          <label>Class</label>
          <input type="text" class="form-control" name="class" value="<?php echo $row['class']; ?>" readonly>
        </div>
        <div class="col-md-2">
          <label>Section</label>
          <input type="text" class="form-control" name="section" value="<?php echo $row['section']; ?>" readonly>
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-2">
          <label>Roll No</label>
          <input type="text" class="form-control" name="roll_no" value="<?php echo $row['roll_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>Route</label>
          <input type="text" class="form-control" name="route" value="<?php echo $row['route_id']; ?>">
        </div>
        <div class="col-md-2">
          <label>Bus No</label>
          <input type="text" class="form-control" name="bus_no" value="<?php echo $row['bus_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>Caste</label>
           <select class="form-control" name="caste">
            <option label="Choose Class"></option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_caste` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['caste']?>"><?php echo $row_class['caste']?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Category</label>
           <select class="form-control" name="category">
            <option label="Choose Class"></option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_category` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['category']?>"><?php echo $row_class['category']?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>House</label>
          <select class="form-control" name="house">
            <option label="Choose Class"></option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_house` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['house']?>"><?php echo $row_class['house']?></option>
            <?php
              }
            ?>
          </select>
        </div>
      </div>
    </fieldset>

    <!-- Contact -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Contact Details</legend>
      <div class="row">
        <div class="col-md-4">
          <label>Address</label>
          <textarea class="form-control" name="address"><?php echo $row['address']; ?></textarea>
        </div>
        <div class="col-md-2">
          <label>State</label>
          <input type="text" class="form-control" name="state" value="<?php echo $row['state']; ?>">
        </div>
        <div class="col-md-2">
          <label>City</label>
          <input type="text" class="form-control" name="city" value="<?php echo $row['city']; ?>">
        </div>
        <div class="col-md-2">
          <label>Pincode</label>
          <input type="text" class="form-control" name="pincode" value="<?php echo $row['pincode']; ?>">
        </div>
        <div class="col-md-2">
          <label>Contact No</label>
          <input type="text" class="form-control" name="contact_no" value="<?php echo $row['contact_no']; ?>">
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Email</label>
          <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
        </div>
        <div class="col-md-2">
          <label>Date of Birth</label>
          <input type="date" class="form-control" name="dob" value="<?php echo $row['dob']; ?>">
        </div>
        <div class="col-md-2">
          <label>Gender</label>
          <select class="form-control" name="gender">
            <option value="Male" <?php if ($row['gender'] === 'Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($row['gender'] === 'Female') echo 'selected'; ?>>Female</option>
            <option value="Other" <?php if ($row['gender'] === 'Other') echo 'selected'; ?>>Other</option>
          </select>
        </div>
      </div>
    </fieldset>

    <!-- Parent Info -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Parent Details</legend>
      <div class="row">
        <div class="col-md-3">
          <label>Father's Name</label>
          <input type="text" class="form-control" name="father_name" value="<?php echo $row['father_name']; ?>">
        </div>
        <div class="col-md-2">
          <label>F Contact No</label>
          <input type="text" class="form-control" name="f_contact_no" value="<?php echo $row['f_contact_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>F Qualification</label>
          <input type="text" class="form-control" name="f_qualification" value="<?php echo $row['f_qualification']; ?>">
        </div>
        <div class="col-md-2">
          <label>F Occupation</label>
          <input type="text" class="form-control" name="f_occupation" value="<?php echo $row['f_occupation']; ?>">
        </div>
        <div class="col-md-2">
          <label>F DOB</label>
          <input type="date" class="form-control" name="f_dob" value="<?php echo $row['f_dob']; ?>">
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-3">
          <label>Mother's Name</label>
          <input type="text" class="form-control" name="mother_name" value="<?php echo $row['mother_name']; ?>">
        </div>
        <div class="col-md-2">
          <label>M Contact No</label>
          <input type="text" class="form-control" name="m_contact_no" value="<?php echo $row['m_contact_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>M Qualification</label>
          <input type="text" class="form-control" name="m_qualification" value="<?php echo $row['m_qualification']; ?>">
        </div>
        <div class="col-md-2">
          <label>M Occupation</label>
          <input type="text" class="form-control" name="m_occupation" value="<?php echo $row['m_occupation']; ?>">
        </div>
        <div class="col-md-2">
          <label>M DOB</label>
          <input type="date" class="form-control" name="m_dob" value="<?php echo $row['m_dob']; ?>">
        </div>
        <div class="col-md-3 mt-2">
          <label>Parent Wedding Date</label>
          <input type="date" class="form-control" name="parent_wedding_date" value="<?php echo $row['parent_wedding_date']; ?>">
        </div>
      </div>
    </fieldset>

    <!-- Admission Info -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Admission Info</legend>
      <div class="row">
        <div class="col-md-3">
          <label>Last School Name</label>
          <input type="text" class="form-control" name="last_school_name" value="<?php echo $row['last_school_name']; ?>">
        </div>
        <div class="col-md-3">
          <label>Remarks</label>
          <textarea class="form-control" name="remarks"><?php echo $row['remarks']; ?></textarea>
        </div>
        <div class="col-md-3">
          <label>Last Exam Given</label>
          <input type="text" class="form-control" name="last_exam_given" value="<?php echo $row['last_exam_given']; ?>">
        </div>
        <div class="col-md-3">
          <label>Year</label>
          <input type="text" class="form-control" name="year" value="<?php echo $row['year']; ?>">
        </div>
        <div class="col-md-3">
          <label>Status</label>
          <input type="text" class="form-control" name="status" value="<?php echo $row['status']; ?>">
        </div>
        <div class="col-md-3">
          <label>Marks (%)</label>
          <input type="text" class="form-control" name="marks" value="<?php echo $row['marks']; ?>">
        </div>
            <div class="col-md-3">
          <label>Board / University</label>
          <input type="text" class="form-control" name="board_university" value="<?php echo $row['board_university']; ?>">
        </div>
        <div class="col-md-2">
          <label>Admission Form No</label>
          <input type="text" class="form-control" name="admission_form_no" value="<?php echo $row['admission_form_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>Date of Admission</label>
          <input type="date" class="form-control" name="date_of_admission" value="<?php echo $row['date_of_admission']; ?>">
        </div>
        <div class="col-md-2">
          <label>Status in School</label>
          <input type="text" class="form-control" name="status_in_school" value="<?php echo $row['status_in_school']; ?>">
        </div>
        <div class="col-md-2">
          <label>Discontinue Date</label>
          <input type="date" class="form-control" name="discontinue_date" value="<?php echo $row['discontinue_date']; ?>">
        </div>
      </div>
    </fieldset>

    <!-- Documents -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Documents</legend>
      <div class="row">
        <div class="col-md-2"><label>TC</label><input type="text" class="form-control" name="tc" value="<?php echo $row['tc']; ?>"></div>
        <div class="col-md-2"><label>CC</label><input type="text" class="form-control" name="cc" value="<?php echo $row['cc']; ?>"></div>
        <div class="col-md-2"><label>Report</label><input type="text" class="form-control" name="report" value="<?php echo $row['report']; ?>"></div>
        <div class="col-md-2"><label>DOB Certificate</label><input type="text" class="form-control" name="dob_certificate" value="<?php echo $row['dob_certificate']; ?>"></div>
        <div class="col-md-2"><label>Affidavit</label><input type="text" class="form-control" name="affidevit" value="<?php echo $row['affidevit']; ?>"></div>
        <div class="col-md-2"><label>Remarks</label><input type="text" class="form-control" name="remarks" value="<?php echo $row['remarks']; ?>"></div>
      </div>
    </fieldset>

    <!-- Health -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Health & Hostel</legend>
      <div class="row">
        <div class="col-md-2"><label>Blood Group</label><input type="text" class="form-control" name="blood_group" value="<?php echo $row['blood_group']; ?>"></div>
        <div class="col-md-2"><label>Vision Left</label><input type="text" class="form-control" name="vision_left" value="<?php echo $row['vision_left']; ?>"></div>
        <div class="col-md-2"><label>Vision Right</label><input type="text" class="form-control" name="vision_right" value="<?php echo $row['vision_right']; ?>"></div>
        <div class="col-md-2"><label>Height</label><input type="text" class="form-control" name="height" value="<?php echo $row['height']; ?>"></div>
        <div class="col-md-2"><label>Weight</label><input type="text" class="form-control" name="weight" value="<?php echo $row['weight']; ?>"></div>
        <div class="col-md-2"><label>Dental Hygiene</label><input type="text" class="form-control" name="dental_hygiene" value="<?php echo $row['dental_hygiene']; ?>"></div>
      </div>

      <div class="row mt-2">
        <div class="col-md-2"><label>Hostel Room No</label><input type="text" class="form-control" name="hostel_room_no" value="<?php echo $row['hostel_room_no']; ?>"></div>
        <div class="col-md-2"><label>Bed No</label><input type="text" class="form-control" name="bed_no" value="<?php echo $row['bed_no']; ?>"></div>
        <div class="col-md-2"><label>Scholarship No</label><input type="text" class="form-control" name="scholarship_no" value="<?php echo $row['scholarship_no']; ?>"></div>
        <div class="col-md-2"><label>Ledger Balance</label><input type="text" class="form-control" name="ledger_balance" value="<?php echo $row['ledger_balance']; ?>"></div>
      </div>
    </fieldset>

    <!-- Other -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Other Info</legend>
      <div class="row">
        <div class="col-md-2"><label>Aadhar</label><input type="text" class="form-control" name="aadhar" value="<?php echo $row['aadhar']; ?>"></div>
        <div class="col-md-2"><label>RFID No</label><input type="text" class="form-control" name="biometric_rfid_no" value="<?php echo $row['biometric_rfid_no']; ?>"></div>
        <div class="col-md-2"><label>Child Unique ID</label><input type="text" class="form-control" name="child_unique_id" value="<?php echo $row['child_unique_id']; ?>"></div>
        <div class="col-md-2"><label>GR No</label><input type="text" class="form-control" name="gr_no" value="<?php echo $row['gr_no']; ?>"></div>
        <div class="col-md-2"><label>Family</label><input type="text" class="form-control" name="family" value="<?php echo $row['family']; ?>"></div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Student Photo</label></br>
          <img src="../admin/images/<?php echo !empty($row['student_photo']) ? $row['student_photo'] : 'img_avatar.png'; ?>" style="width:150px;height:150px;border-radius:10px;"/>
          <input type="file" class="form-control" name="student_photo">
        </div>
        <div class="col-md-4">
          <label>Father Photo</label></br>
           <img src="../admin/images/<?php echo !empty($row['father_photo']) ? $row['father_photo'] : 'img_avatar.png'; ?>" style="width:150px;height:150px;border-radius:10px;"/>
          <input type="file" class="form-control" name="father_photo">
        </div>
        <div class="col-md-4">
          <label>Mother Photo</label></br>
           <img src="../admin/images/<?php echo !empty($row['mother_photo']) ? $row['mother_photo'] : 'img_avatar.png'; ?>" style="width:150px;height:150px;border-radius:10px;"/>
          <input type="file" class="form-control" name="mother_photo">
        </div>
      </div>
    </fieldset>

    <div class="mt-3">
      <button class="btn btn-primary" name="register">Submit</button>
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