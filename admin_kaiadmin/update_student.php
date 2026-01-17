<?php
    include_once('include/config.php');

    $msg="";
   
    if(isset($_POST['register'])){
   // Example: escape all POST inputs before using in query
$student_id          = mysqli_real_escape_string($conn, $_POST['student_id']);
$admission_no        = mysqli_real_escape_string($conn, $_POST['admission_no']);
$student_name        = mysqli_real_escape_string($conn, $_POST['student_name']);
$class               = mysqli_real_escape_string($conn, $_POST['class']);
$section             = mysqli_real_escape_string($conn, $_POST['section']);
$roll_no             = mysqli_real_escape_string($conn, $_POST['roll_no']);
$route               = mysqli_real_escape_string($conn, $_POST['route']);
$bus_no              = mysqli_real_escape_string($conn, $_POST['bus_no']);
$caste               = mysqli_real_escape_string($conn, $_POST['caste']);
$category            = mysqli_real_escape_string($conn, $_POST['adm_cate']);
$house               = mysqli_real_escape_string($conn, $_POST['house']);
$address             = mysqli_real_escape_string($conn, $_POST['address']);
$state               = mysqli_real_escape_string($conn, $_POST['state']);
$city                = mysqli_real_escape_string($conn, $_POST['city']);
$pincode             = mysqli_real_escape_string($conn, $_POST['pincode']);
$contact_no          = mysqli_real_escape_string($conn, $_POST['contact_no']);
$email               = mysqli_real_escape_string($conn, $_POST['email']);
$dob                 = mysqli_real_escape_string($conn, $_POST['dob']);
$gender              = mysqli_real_escape_string($conn, $_POST['gender']);

$father_name         = mysqli_real_escape_string($conn, $_POST['father_name']);
$f_contact_no        = mysqli_real_escape_string($conn, $_POST['f_contact_no']);
$f_qualification     = mysqli_real_escape_string($conn, $_POST['f_qualification']);
$f_occupation        = mysqli_real_escape_string($conn, $_POST['f_occupation']);
$f_dob               = mysqli_real_escape_string($conn, $_POST['f_dob']);

$mother_name         = mysqli_real_escape_string($conn, $_POST['mother_name']);
$m_contact_no        = mysqli_real_escape_string($conn, $_POST['m_contact_no']);
$m_qualification     = mysqli_real_escape_string($conn, $_POST['m_qualification']);
$m_occupation        = mysqli_real_escape_string($conn, $_POST['m_occupation']);
$m_dob               = mysqli_real_escape_string($conn, $_POST['m_dob']);

$parent_wedding_date = mysqli_real_escape_string($conn, $_POST['parent_wedding_date']);

$student_photo       = ''; // अगर file upload कर रहे हो तो अलग से handle करना पड़ेगा
$father_photo        = '';
$mother_photo        = '';

$last_school_name    = mysqli_real_escape_string($conn, $_POST['last_school_name']);
$last_exam_given     = mysqli_real_escape_string($conn, $_POST['last_exam_given']);
$year                = mysqli_real_escape_string($conn, $_POST['year']);
$marks               = mysqli_real_escape_string($conn, $_POST['marks']);
$board_university    = mysqli_real_escape_string($conn, $_POST['board_university']);

$tc                  = mysqli_real_escape_string($conn, $_POST['tc']);
$cc                  = mysqli_real_escape_string($conn, $_POST['cc']);
$report              = mysqli_real_escape_string($conn, $_POST['report']);
$dob_certificate     = mysqli_real_escape_string($conn, $_POST['dob_certificate']);
$affidevit           = mysqli_real_escape_string($conn, $_POST['affidevit']);
$remarks             = mysqli_real_escape_string($conn, $_POST['remarks']);
$status              = mysqli_real_escape_string($conn, $_POST['status']);

$blood_group         = mysqli_real_escape_string($conn, $_POST['blood_group']);
$vision_left         = mysqli_real_escape_string($conn, $_POST['vision_left']);
$vision_right        = mysqli_real_escape_string($conn, $_POST['vision_right']);
$height              = mysqli_real_escape_string($conn, $_POST['height']);
$weight              = mysqli_real_escape_string($conn, $_POST['weight']);
$dental_hygiene      = mysqli_real_escape_string($conn, $_POST['dental_hygiene']);

$hostel_room_no      = mysqli_real_escape_string($conn, $_POST['hostel_room_no']);
$bed_no              = mysqli_real_escape_string($conn, $_POST['bed_no']);
$scholarship_no      = mysqli_real_escape_string($conn, $_POST['scholarship_no']);
$admission_form_no   = mysqli_real_escape_string($conn, $_POST['admission_form_no']);
$date_of_admission   = mysqli_real_escape_string($conn, $_POST['date_of_admission']);
$ledger_balance      = mysqli_real_escape_string($conn, $_POST['ledger_balance']);

$aadhar              = mysqli_real_escape_string($conn, $_POST['aadhar']);
$biometric_rfid_no   = mysqli_real_escape_string($conn, $_POST['biometric_rfid_no']);
$child_unique_id     = mysqli_real_escape_string($conn, $_POST['child_unique_id']);
$gr_no               = mysqli_real_escape_string($conn, $_POST['gr_no']);
$family              = mysqli_real_escape_string($conn, $_POST['family']);
$status_in_school    = mysqli_real_escape_string($conn, $_POST['status_in_school']);
$discontinue_date    = mysqli_real_escape_string($conn, $_POST['discontinue_date']);
$adm_cate            = mysqli_real_escape_string($conn, $_POST['adm_cate']);
  
    $query = mysqli_query($conn, "SELECT student_photo,father_photo,mother_photo FROM master_student_details WHERE admission_no='$admission_no'");
    $row   = mysqli_fetch_assoc($query);
    $old_student_photo = $row['student_photo'];
    $old_father_photo = $row['father_photo'];
    $old_mother_photo = $row['mother_photo'];

    if (!empty($_FILES['student_photo']['name'])) {
        $student_photo = $_FILES['student_photo']['name'];
        $student_photo_tmp = $_FILES['student_photo']['tmp_name'];
        $student_photo_size = $_FILES['student_photo']['size'];
        $ext_student_photo =pathinfo($student_photo,PATHINFO_EXTENSION);
        $student_photo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_student_photo=date("ymdhis").'_'.$student_name.'.'.$ext_student_photo;
        $folder_student_photo="images/".$rename_student_photo;
        $move_student_photo=move_uploaded_file($student_photo_tmp,$folder_student_photo);
    } else {
        $rename_student_photo = $old_student_photo;
    }
     if (!empty($_FILES['father_photo']['name'])) {
        $father_photo = $_FILES['father_photo']['name'];
        $father_photo_tmp = $_FILES['father_photo']['tmp_name'];
        $father_photo_size = $_FILES['father_photo']['size'];
        $ext_father_photo =pathinfo($father_photo,PATHINFO_EXTENSION);
        $father_photo_allowed_types = ['jpg', 'jpeg', 'png'];
        $rename_father_photo=date("ymdhis").'_'.$father_name.'.'.$ext_father_photo;
        $folder_father_photo="images/".$rename_father_photo;
        $move_father_photo=move_uploaded_file($father_photo_tmp,$folder_father_photo);
    } else {
        $rename_father_photo = $old_father_photo; 
    }
     if (!empty($_FILES['mother_photo']['name'])) {
        $mother_photo = $_FILES['mother_photo']['name'];
      $mother_photo_tmp = $_FILES['mother_photo']['tmp_name'];
      $mother_photo_size = $_FILES['mother_photo']['size'];
      $ext_mother_photo =pathinfo($mother_photo,PATHINFO_EXTENSION);
      $mother_photo_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_mother_photo=date("ymdhis").'_'.$mother_name.'.'.$ext_mother_photo;
      $folder_mother_photo="images/".$rename_mother_photo;
      $move_mother_photo=move_uploaded_file($mother_photo_tmp,$folder_mother_photo);
    } else {
        $rename_mother_photo = $old_mother_photo; 
    }

        $sql = "UPDATE master_student_details SET admission_no='$admission_no', student_name='$student_name', class='$class', section='$section', roll_no='$roll_no', route='$route', bus_no='$bus_no', caste='$caste', category='$category', house='$house', address='$address', state='$state', city='$city', pincode='$pincode', contact_no='$contact_no', email='$email', dob='$dob', gender='$gender', father_name='$father_name', f_contact_no='$f_contact_no', f_qualification='$f_qualification', f_occupation='$f_occupation', f_dob='$f_dob', mother_name='$mother_name', m_contact_no='$m_contact_no', m_qualification='$m_qualification', m_occupation='$m_occupation', m_dob='$m_dob', parent_wedding_date='$parent_wedding_date', student_photo='$rename_student_photo', father_photo='$rename_father_photo', mother_photo='$rename_mother_photo', last_school_name='$last_school_name', tc='$tc', cc='$cc', report='$report', dob_certificate='$dob_certificate', affidevit='$affidevit', remarks='$remarks', last_exam_given='$last_exam_given', year='$year', status='$status', marks='$marks', board_university='$board_university', blood_group='$blood_group', vision_left='$vision_left', vision_right='$vision_right', height='$height', weight='$weight', dental_hygiene='$dental_hygiene', hostel_room_no='$hostel_room_no', bed_no='$bed_no', scholarship_no='$scholarship_no', admission_form_no='$admission_form_no', date_of_admission='$date_of_admission', ledger_balance='$ledger_balance', aadhar='$aadhar', biometric_rfid_no='$biometric_rfid_no', child_unique_id='$child_unique_id', gr_no='$gr_no', family='$family', status_in_school='$status_in_school', discontinue_date='$discontinue_date', adm_cate='$adm_cate',route_id='$route' WHERE student_id='$student_id';
";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
     echo "<script>
        alert('Update successful!');
        window.location.href = 'student.php'; // or any other page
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
						<h3 class="fw-bold mb-3">Manage Student</h3>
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
								<a href="#">Manage Student</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Update Student</a>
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
                                   <?php $student_id=base64_decode($_GET['student_id']);
    $query=mysqli_query($conn,"SELECT * FROM master_student_details WHERE `student_id`='$student_id'");
    $row=mysqli_fetch_assoc($query);
    ?>
                                 <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Student Info</legend>
      <div class="row">
        <div class="col-md-4">
          <label>Student ID</label>
          <input type="text" class="form-control" name="student_id" value="<?php echo $row['student_id']; ?>" readonly>
        </div>
        <div class="col-md-4">
          <label>Admission No</label>
          <input type="text" class="form-control" name="admission_no" value="<?php echo $row['admission_no']; ?>" readonly>
        </div>
        <div class="col-md-4">
          <label>Fee Category</label>
          <input type="text" class="form-control" name="adm_cate" value="<?php echo $row['adm_cate']; ?>" readonly>
        </div>
        <div class="col-md-4">
          <label>Student Name</label>
          <input type="text" class="form-control" name="student_name" value="<?php echo $row['student_name']; ?>" readonly>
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
          <input type="text" class="form-control" name="roll_no" value="<?php echo $row['roll_no']; ?>" readonly>
        </div>
        <div class="col-md-2">
          <label>Route</label>
          <select class="form-control" name="route">
            <option value="<?php echo !empty($row['route_id']) ? $row['route_id'] : ''; ?>"><?php echo !empty($row['route_name']) ? $row['route_name'] : ''; ?>Choose Route</option>
            <option label="...">...</option>
        <?php
// Fetch all routes from database
$routeQuery = mysqli_query($conn, "SELECT route_id, route_name,start_point FROM routes");
while ($route = mysqli_fetch_assoc($routeQuery)) {
    $selected = ($row['route_id'] == $route['route_id']) ? 'selected' : '';
    echo "<option value='{$route['route_id']}' $selected>{$route['route_name']}</option>";
}
?>
    </select>
        </div>
        <div class="col-md-2">
          <label>Vehicle No</label>
          <input type="text" class="form-control" name="bus_no" value="<?php echo $row['bus_no']; ?>" placeholder="Enter Vehicle No">
        </div>
        <div class="col-md-2">
          <label>Caste</label>
          <select class="form-control" name="caste">
               <option value="<?php echo !empty($row['caste']) ? $row['caste'] : ''; ?>"><?php echo !empty($row['caste']) ? $row['caste'] : ''; ?>Choose Caste</option>
            <option label="...">...</option>
            <?php
// Fetch all routes from database
$casteQuery = mysqli_query($conn, "SELECT caste_id,caste FROM master_caste");
while ($caste = mysqli_fetch_assoc($casteQuery)) {
    $selected = ($row['caste'] == $caste['caste']) ? 'selected' : '';
    echo "<option value='{$caste['caste']}' $selected>{$caste['caste']}</option>";
}
?>
    </select>
        </div>
        <div class="col-md-2">
          <label>House</label>
          <select class="form-control" name="house">
               <option value="<?php echo !empty($row['house']) ? $row['house'] : ''; ?>"><?php echo !empty($row['house']) ? $row['house'] : ''; ?>Choose House</option>
            <option label="...">...</option>
              <?php
// Fetch all routes from database
$houseQuery = mysqli_query($conn, "SELECT house_id,house FROM master_house");
while ($house = mysqli_fetch_assoc($houseQuery)) {
    $selected = ($row['house'] == $house['house']) ? 'selected' : '';
    echo "<option value='{$house['house']}' $selected>{$house['house']}</option>";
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
          <textarea class="form-control" name="address" placeholder="Enter Address"><?php echo $row['address']; ?></textarea>
        </div>
        <div class="col-md-2">
          <label>State</label>
          <input type="text" class="form-control" name="state" placeholder="Enter State" value="<?php echo $row['state']; ?>">
        </div>
        <div class="col-md-2">
          <label>City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter City" value="<?php echo $row['city']; ?>">
        </div>
        <div class="col-md-2">
          <label>Pincode</label>
          <input type="text" class="form-control" name="pincode" placeholder="Enter Pincode" value="<?php echo $row['pincode']; ?>">
        </div>
        <div class="col-md-2">
          <label>Contact No</label>
          <input type="text" class="form-control" name="contact_no" placeholder="Enter Contact Number" value="<?php echo $row['contact_no']; ?>">
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-md-4">
          <label>Email</label>
          <input type="email" class="form-control" name="email" placeholder="Enter Email" value="<?php echo $row['email']; ?>">
        </div>
        <div class="col-md-2">
          <label>Date of Birth</label>
          <input type="date" class="form-control" name="dob" value="<?php echo $row['dob']; ?>">
        </div>
        <div class="col-md-2">
          <label>Gender</label>
          <select class="form-control" name="gender">
            <option value="" <?php if ($row['gender'] === '') echo 'selected'; ?>>Choose Gender</option>
            <option>...</option>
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
          <label>Father Name</label>
          <input type="text" class="form-control" name="father_name" placeholder="Enter Father Name" value="<?php echo $row['father_name']; ?>">
        </div>
        <div class="col-md-2">
          <label>Father Contact No</label>
          <input type="text" class="form-control" name="f_contact_no" placeholder="Enter Father Contact No" value="<?php echo $row['f_contact_no']; ?>">
        </div>
        <div class="col-md-2">
          <label>Father Qualification</label>
          <input type="text" class="form-control" name="f_qualification" placeholder="Enter Father Qualification" value="<?php echo $row['f_qualification']; ?>">
        </div>
        <div class="col-md-2">
          <label>Father Occupation</label>
          <input type="text" class="form-control" name="f_occupation" placeholder="Enter Father Occupation" value="<?php echo $row['f_occupation']; ?>">
        </div>
        <div class="col-md-2">
          <label>Father DOB</label>
          <input type="date" class="form-control" name="f_dob" placeholder="Enter Father DOB" value="<?php echo $row['f_dob']; ?>">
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
          <img src="images/<?php echo !empty($row['student_photo']) ? $row['student_photo'] : 'img_avatar.png'; ?>" style="width:200px;"/>
          <input type="file" class="form-control" name="student_photo">
        </div>
        <div class="col-md-4">
          <label>Father Photo</label></br>
           <img src="../admin/images/<?php echo !empty($row['father_photo']) ? $row['father_photo'] : 'img_avatar.png'; ?>" style="width:200px;"/>
          <input type="file" class="form-control" name="father_photo">
        </div>
        <div class="col-md-4">
          <label>Mother Photo</label></br>
           <img src="../admin/images/<?php echo !empty($row['mother_photo']) ? $row['mother_photo'] : 'img_avatar.png'; ?>" style="width:200px;"/>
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