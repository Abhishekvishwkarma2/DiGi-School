<?php
include_once('include/config.php');

$msg = "";
if (isset($_POST['register'])) {
    // 1. Collect data
    $name = $_POST['name'];
    $class = $_POST['class'];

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
    $password = $_POST['password']; 
    $role = $_POST['role'];

    // 2. File upload - Photo
    $photo = "";
    if (!empty($_FILES['photo']['name'])) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = "teacher_" . time() . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $photo);
    }

    // Resume upload
    $resume = "";
    if (!empty($_FILES['resume']['name'])) {
        $ext = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        $resume = "resume_" . time() . "." . $ext;
        move_uploaded_file($_FILES['resume']['tmp_name'], "images/" . $resume);
    }

    // 3. Insert into DB
    $sql = "INSERT INTO master_teacher 
        (`name`, gender, dob, blood_group, photo, mobile, email, 
         address_present, address_permanent, emergency_contact,
         employee_code, date_of_joining, department, designation, subject_specialization, qualification, 
         experience_years, previous_school, resume, 
         bank_name, account_number, ifsc_code, pan_number, aadhaar_number,
         username, password, role)
    VALUES 
        ('$name','$gender','$dob','$blood_group','$photo',
         '$mobile','$email','$address_present','$address_permanent','$emergency_contact',
         '$employee_code','$date_of_joining','$department','$designation','$subject_specialization','$qualification',
         '$experience_years','$previous_school','$resume',
         '$bank_name','$account_number','$ifsc_code','$pan_number','$aadhaar_number',
         '$username','$password','$role')";

    if (mysqli_query($conn, $sql)) {
        $msg = "<div class='alert alert-success'>Teacher registered successfully!</div>";
    } else {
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
						<h3 class="fw-bold mb-3">Add Teacher</h3>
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
								<a href="#">Teacher Management</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Add Teacher</a>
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
                             
       <fieldset class="border p-3 mb-3">
            <legend>Personal Information</legend>
            <div class="row">
                <div class="col-md-6"><label>Name</label><input type="text" name="name" class="form-control" required></div>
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
                <div class="col-md-3"><label>Gender</label>
                    <select name="gender" class="form-control">
                        <option>Male</option><option>Female</option><option>Other</option>
                    </select>
                </div>
                <div class="col-md-3"><label>DOB</label><input type="date" name="dob" class="form-control"></div>
                <div class="col-md-3"><label>Blood Group</label><input type="text" name="blood_group" class="form-control"></div>
                <div class="col-md-3"><label>Photo</label><input type="file" name="photo" id="photo" class="form-control"></div>
                <div class="col-md-4"><label>Mobile</label><input type="text" name="mobile" class="form-control"></div>
                <div class="col-md-4"><label>Email</label><span class="text text-danger">*</span><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6"><label>Present Address</label><textarea name="address_present" class="form-control"></textarea></div>
                <div class="col-md-6"><label>Permanent Address</label><textarea name="address_permanent" class="form-control"></textarea></div>
                <div class="col-md-4"><label>Emergency Contact</label><input type="text" name="emergency_contact" class="form-control"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Professional Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Date of Joining</label><input type="date" name="date_of_joining" class="form-control"></div>
                <div class="col-md-3"><label>Department</label><input type="text" name="department" class="form-control"></div>
                <div class="col-md-3"><label>Designation</label><input type="text" name="designation" class="form-control"></div>
                <div class="col-md-3"><label>Subject Specialization</label><span class="text text-danger">*</span><input type="text" name="subject_specialization" class="form-control" required></div>
                <div class="col-md-3"><label>Qualification</label><input type="text" name="qualification" class="form-control"></div>
                <div class="col-md-3"><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control"></div>
                <div class="col-md-3"><label>Previous School</label><input type="text" name="previous_school" class="form-control"></div>
                <div class="col-md-3"><label>Resume</label><input type="file" name="resume" class="form-control"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Bank Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Bank Name</label><input type="text" name="bank_name" class="form-control"></div>
                <div class="col-md-3"><label>Account Number</label><input type="text" name="account_number" class="form-control"></div>
                <div class="col-md-3"><label>IFSC Code</label><input type="text" name="ifsc_code" class="form-control"></div>
                <div class="col-md-3"><label>PAN Number</label><input type="text" name="pan_number" class="form-control"></div>
                <div class="col-md-3"><label>Aadhaar Number</label><input type="text" name="aadhaar_number" class="form-control"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Login Credentials</legend>
            <div class="row">
                <div class="col-md-4"><label>Username</label><span class="text text-danger">*</span><input type="text" name="username" class="form-control" required></div>
                <div class="col-md-4"><label>Password</label><span class="text text-danger">*</span><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-4"><label>Role</label>
                    <select name="role" class="form-control">
                        <option value="Teacher">Teacher</option>
                    </select>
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
            $("#photo").on('change', function () {
                const file = this.files[0];
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 200 * 1024; // 200KB

                if (!file) return;

                if (!allowedTypes.includes(file.type)) {
                    alert('Only JPG, JPEG, and PNG formats are allowed.');
                    this.value = '';
                    return;
                }

                if (file.size > maxSize) {
                    alert('File size should be less than 200KB.');
                    this.value = '';
                    return;
                }
            });
        });
    </script>



</body>
</html>