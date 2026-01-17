<?php
    include_once('include/config.php');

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

      $student_photo = $_FILES['student_photo']['name'];
      $student_photo_tmp = $_FILES['student_photo']['tmp_name'];
      $student_photo_size = $_FILES['student_photo']['size'];
      $ext_student_photo =pathinfo($student_photo,PATHINFO_EXTENSION);
      $student_photo_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_student_photo=date("ymdhis").'_'.$student_name.'.'.$ext_student_photo;
      $folder_student_photo="images/".$rename_student_photo;
      $move_student_photo=move_uploaded_file($student_photo_tmp,$folder_student_photo);

      $father_photo = $_FILES['father_photo']['name'];
      $father_photo_tmp = $_FILES['father_photo']['tmp_name'];
      $father_photo_size = $_FILES['father_photo']['size'];
      $ext_father_photo =pathinfo($father_photo,PATHINFO_EXTENSION);
      $father_photo_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_father_photo=date("ymdhis").'_'.$father_name.'.'.$ext_father_photo;
      $folder_father_photo="images/".$rename_father_photo;
      $move_father_photo=move_uploaded_file($father_photo_tmp,$folder_father_photo);

      $mother_photo = $_FILES['mother_photo']['name'];
      $mother_photo_tmp = $_FILES['mother_photo']['tmp_name'];
      $mother_photo_size = $_FILES['mother_photo']['size'];
      $ext_mother_photo =pathinfo($mother_photo,PATHINFO_EXTENSION);
      $mother_photo_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_mother_photo=date("ymdhis").'_'.$mother_name.'.'.$ext_mother_photo;
      $folder_mother_photo="images/".$rename_mother_photo;
      $move_mother_photo=move_uploaded_file($mother_photo_tmp,$folder_mother_photo);
      $password="123456";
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
        status_in_school, discontinue_date,adm_cate,route_id,`password`
    ) VALUES (
        '$admission_no', '$student_name', '$class', '$section', '$roll_no', '$route', '$bus_no', '$caste', '$category', '$house',
        '$address', '$state', '$city', '$pincode', '$contact_no', '$email', '$dob', '$gender',
        '$father_name', '$f_contact_no', '$f_qualification', '$f_occupation', '$f_dob',
        '$mother_name', '$m_contact_no', '$m_qualification', '$m_occupation', '$m_dob',
        '$parent_wedding_date', '$rename_student_photo', '$rename_father_photo', '$rename_mother_photo',
        '$last_school_name', '$tc', '$cc', '$report', '$dob_certificate', '$affidevit', '$remarks',
        '$last_exam_given', '$year', '$status', '$marks', '$board_university',
        '$blood_group', '$vision_left', '$vision_right', '$height', '$weight', '$dental_hygiene',
        '$hostel_room_no', '$bed_no', '$scholarship_no', '$admission_form_no',
        '$date_of_admission', '$ledger_balance',
        '$aadhar', '$biometric_rfid_no', '$child_unique_id', '$gr_no', '$family',
        '$status_in_school', '$discontinue_date','$category','$route','$password'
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
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<?php include_once('include/sidebar.php'); ?>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="main-header">
				<div class="main-header-logo">
					<!-- Logo Header -->
					<?php include_once('include/logo_header.php'); ?>
					<!-- End Logo Header -->
				</div>
				<!-- Navbar Header -->
				<?php include_once('include/topbar.php'); ?>
				<!-- End Navbar -->
			</div>
			
			<div class="container">
				<div class="page-inner">
					<div class="page-header">
						<h3 class="fw-bold mb-3">Add Student</h3>
						<ul class="breadcrumbs mb-3">
							<li class="nav-home">
								<a href="#">
									<i class="icon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Student Details</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">New Student</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<div class="card-title">Form Elements</div>
								</div> -->
                  				<div class="card-body">
                                  <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                             
      <div class="row">
        <div class="col-md-4">
          <label>Admission No</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="admission_no" placeholder="Enter Admission Number" required>
        </div>
        <div class="col-md-2">
          <label>Fee Category</label><span class="text text-danger">*</span>
           <select class="form-control" name="category" required>
            <option value="" disabled selected hidden>Choose Fee Category</option>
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
        <div class="col-md-4">
          <label>Student Name</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="student_name" placeholder="Enter Student Name" required>
        </div>
        <div class="col-md-2">
          <label>Class</label><span class="text text-danger">*</span>
          <select class="form-control" name="class" required>
            <option value="" disabled selected hidden>Choose Class</option>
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
            <option label="Choose Section"></option>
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
      </div>

      <div class="row mt-2">
        <div class="col-md-2">
          <label>Roll No</label>
          <input type="text" class="form-control" name="roll_no" >
        </div>
        <div class="col-md-2">
          <label>Route</label>
          <select class="form-control" name="route">
            <option label="Choose Route"></option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `routes` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['route_id']?>"><?php echo $row_class['route_name']?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Vehicle No</label>
          <input type="text" class="form-control" name="bus_no">
        </div>
        <div class="col-md-2">
          <label>Caste</label>
           <select class="form-control" name="caste">
            <option label="Choose Caste"></option>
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
          <label>House</label>
          <select class="form-control" name="house">
            <option label="Choose House"></option>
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
      <legend class="w-auto px-2 text-primary">Contact Details</legend>
      <div class="row">
        <div class="col-md-4">
          <label>Address</label>
          <textarea class="form-control" name="address" ></textarea>
        </div>
        <div class="col-md-2">
          <label>State</label>
          <input type="text" class="form-control" name="state">
        </div>
        <div class="col-md-2">
          <label>City</label>
          <input type="text" class="form-control" name="city">
        </div>
        <div class="col-md-2">
          <label>Pincode</label>
          <input type="text" class="form-control" name="pincode">
        </div>
        <div class="col-md-2">
          <label>Contact No</label>
          <input type="text" class="form-control" name="contact_no" >
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Email</label>
          <input type="email" class="form-control" name="email">
        </div>
        <div class="col-md-2">
          <label>Date of Birth</label>
          <input type="date" class="form-control" name="dob">
        </div>
        <div class="col-md-2">
          <label>Gender</label>
          <select class="form-control" name="gender">
            <option value="">Choose Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
    </fieldset>

    <!-- Parent Info -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2 text-primary">Parent Details</legend>
      <div class="row">
        <div class="col-md-3">
          <label>Father's Name</label>
          <input type="text" class="form-control" name="father_name" >
        </div>
        <div class="col-md-2">
          <label>F Contact No</label>
          <input type="text" class="form-control" name="f_contact_no">
        </div>
        <div class="col-md-2">
          <label>F Qualification</label>
          <input type="text" class="form-control" name="f_qualification">
        </div>
        <div class="col-md-2">
          <label>F Occupation</label>
          <input type="text" class="form-control" name="f_occupation">
        </div>
        <div class="col-md-2">
          <label>F DOB</label>
          <input type="date" class="form-control" name="f_dob">
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-3">
          <label>Mother's Name</label>
          <input type="text" class="form-control" name="mother_name">
        </div>
        <div class="col-md-2">
          <label>M Contact No</label>
          <input type="text" class="form-control" name="m_contact_no">
        </div>
        <div class="col-md-2">
          <label>M Qualification</label>
          <input type="text" class="form-control" name="m_qualification">
        </div>
        <div class="col-md-2">
          <label>M Occupation</label>
          <input type="text" class="form-control" name="m_occupation">
        </div>
        <div class="col-md-2">
          <label>M DOB</label>
          <input type="date" class="form-control" name="m_dob">
        </div>
        <div class="col-md-3 mt-2">
          <label>Parent Wedding Date</label>
          <input type="date" class="form-control" name="parent_wedding_date">
        </div>
      </div>
    </fieldset>

    <!-- Admission Info -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2 text-primary">Admission Info</legend>
      <div class="row">
        <div class="col-md-3">
          <label>Last School Name</label>
          <input type="text" class="form-control" name="last_school_name">
        </div>
        <div class="col-md-3">
          <label>Remarks</label>
          <textarea class="form-control" name="remarks"></textarea>
        </div>
        <div class="col-md-3">
          <label>Last Exam Given</label>
          <input type="text" class="form-control" name="last_exam_given">
        </div>
        <div class="col-md-3">
          <label>Year</label>
          <input type="text" class="form-control" name="year">
        </div>
        <div class="col-md-3">
          <label>Status</label>
          <input type="text" class="form-control" name="status">
        </div>
        <div class="col-md-3">
          <label>Marks (%)</label>
          <input type="text" class="form-control" name="marks">
        </div>
            <div class="col-md-3">
          <label>Board / University</label>
          <input type="text" class="form-control" name="board_university">
        </div>
        <div class="col-md-2">
          <label>Admission Form No</label>
          <input type="text" class="form-control" name="admission_form_no">
        </div>
        <div class="col-md-2">
          <label>Date of Admission</label>
          <input type="date" class="form-control" name="date_of_admission">
        </div>
        <div class="col-md-2">
          <label>Status in School</label>
          <input type="text" class="form-control" name="status_in_school">
        </div>
        <div class="col-md-2">
          <label>Discontinue Date</label>
          <input type="date" class="form-control" name="discontinue_date">
        </div>
      </div>
    </fieldset>

    <!-- Documents -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2 text-primary">Documents</legend>
      <div class="row">
        <div class="col-md-2"><label>TC</label><input type="text" class="form-control" name="tc"></div>
        <div class="col-md-2"><label>CC</label><input type="text" class="form-control" name="cc"></div>
        <div class="col-md-2"><label>Report</label><input type="text" class="form-control" name="report"></div>
        <div class="col-md-2"><label>DOB Certificate</label><input type="text" class="form-control" name="dob_certificate"></div>
        <div class="col-md-2"><label>Affidavit</label><input type="text" class="form-control" name="affidevit"></div>
        <div class="col-md-2"><label>Remarks</label><input type="text" class="form-control" name="remarks"></div>
      </div>
    </fieldset>

    <!-- Health -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2 text-primary">Health & Hostel</legend>
      <div class="row">
        <div class="col-md-2"><label>Blood Group</label><input type="text" class="form-control" name="blood_group"></div>
        <div class="col-md-2"><label>Vision Left</label><input type="text" class="form-control" name="vision_left"></div>
        <div class="col-md-2"><label>Vision Right</label><input type="text" class="form-control" name="vision_right"></div>
        <div class="col-md-2"><label>Height</label><input type="text" class="form-control" name="height"></div>
        <div class="col-md-2"><label>Weight</label><input type="text" class="form-control" name="weight"></div>
        <div class="col-md-2"><label>Dental Hygiene</label><input type="text" class="form-control" name="dental_hygiene"></div>
      </div>

      <div class="row mt-2">
        <div class="col-md-2"><label>Hostel Room No</label><input type="text" class="form-control" name="hostel_room_no"></div>
        <div class="col-md-2"><label>Bed No</label><input type="text" class="form-control" name="bed_no"></div>
        <div class="col-md-2"><label>Scholarship No</label><input type="text" class="form-control" name="scholarship_no"></div>
        <div class="col-md-2"><label>Ledger Balance</label><input type="text" class="form-control" name="ledger_balance"></div>
      </div>
    </fieldset>

    <!-- Other -->
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2 text-primary">Other Info</legend>
      <div class="row">
        <div class="col-md-2"><label>Aadhar</label><input type="text" class="form-control" name="aadhar"></div>
        <div class="col-md-2"><label>RFID No</label><input type="text" class="form-control" name="biometric_rfid_no"></div>
        <div class="col-md-2"><label>Child Unique ID</label><input type="text" class="form-control" name="child_unique_id"></div>
        <div class="col-md-2"><label>GR No</label><input type="text" class="form-control" name="gr_no"></div>
        <div class="col-md-2"><label>Family</label><input type="text" class="form-control" name="family"></div>
      </div>

      <div class="row mt-2">
      <div class="col-md-4">
  <label>Student Photo</label><br>
  <img src="images/img_avatar.png" id="previewImage" style="width:150px;height:150px;border-radius:10px;">
  <br>
  <input type="file" class="form-control" name="student_photo" id="student_photo" accept="image/jpg, image/jpeg, image/png">
</div>

<div class="col-md-4">
  <label>Father Photo</label><br>
  <img src="images/img_avatar.png" id="previewFather" style="width:150px;height:150px;border-radius:10px;">
  <br>
  <input type="file" class="form-control" name="father_photo" id="father_photo" accept="image/jpg, image/jpeg, image/png">
</div>

<div class="col-md-4">
  <label>Mother Photo</label><br>
  <img src="images/img_avatar.png" id="previewMother" style="width:150px;height:150px;border-radius:10px;">
  <br>
  <input type="file" class="form-control" name="mother_photo" id="mother_photo" accept="image/jpg, image/jpeg, image/png">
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
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>
	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
 <script>
        $(document).ready(function() {
           // ✅ Reusable function
    function handlePhotoChange(inputId, previewId) {
        $(`#${inputId}`).on('change', function () {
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
                $(`#${previewId}`).attr('src', 'images/img_avatar.png');
                return;
            }

            if (file.size > maxSize) {
                alert('File size should be less than 200KB.');
                this.value = ''; // Clear input
                $(`#${previewId}`).attr('src', 'images/img_avatar.png');
                return;
            }

            // ✅ Preview image
            const reader = new FileReader();
            reader.onload = function (e) {
                $(`#${previewId}`).attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        });
    }

    // ✅ Apply function to all three photos
    handlePhotoChange('student_photo', 'previewImage');
    handlePhotoChange('father_photo', 'previewFather');
    handlePhotoChange('mother_photo', 'previewMother');
        });
               
    </script>
</body>
</html>