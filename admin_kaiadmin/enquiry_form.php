<?php
    include_once('include/config.php');

    $msg="";
    if(isset($_POST['register'])){
        $enquiry_date = mysqli_real_escape_string($conn,$_POST['enquiry_date']);
        $enquiry_mode = mysqli_real_escape_string($conn,$_POST['enquiry_mode']);
        $reference_name = mysqli_real_escape_string($conn,$_POST['reference_name']);
        $student_name = mysqli_real_escape_string($conn,$_POST['student_name']);
        $gender = mysqli_real_escape_string($conn,$_POST['gender']);
        $dob = mysqli_real_escape_string($conn,$_POST['dob']);
        $class_seeking_to_admission = mysqli_real_escape_string($conn,$_POST['class_seeking_to_admission']);
        $previous_school = mysqli_real_escape_string($conn,$_POST['previous_school']);
        $father_name = mysqli_real_escape_string($conn,$_POST['father_name']);
        $f_contact_no = mysqli_real_escape_string($conn,$_POST['f_contact_no']);
        $f_email = mysqli_real_escape_string($conn,$_POST['f_email']);
        $f_occupation = mysqli_real_escape_string($conn,$_POST['f_occupation']);
        $mother_name = mysqli_real_escape_string($conn,$_POST['mother_name']);
        $m_contact_no = mysqli_real_escape_string($conn,$_POST['m_contact_no']);
        $m_email = mysqli_real_escape_string($conn,$_POST['m_email']);
        $m_occupation = mysqli_real_escape_string($conn,$_POST['m_occupation']);
        $address = mysqli_real_escape_string($conn,$_POST['address']);
        $state = mysqli_real_escape_string($conn,$_POST['state']);
        $city = mysqli_real_escape_string($conn,$_POST['city']);
        $pincode = mysqli_real_escape_string($conn,$_POST['pincode']);
        $category = mysqli_real_escape_string($conn,$_POST['category']);
        $sibling_in_school = mysqli_real_escape_string($conn,$_POST['sibling_in_school']);
        $sibling_name = mysqli_real_escape_string($conn,$_POST['sibling_name']);
        $sibling_admission_no = mysqli_real_escape_string($conn,$_POST['sibling_admission_no']);
        $sibling_class = mysqli_real_escape_string($conn,$_POST['sibling_class']);
        $transport_requirement = mysqli_real_escape_string($conn,$_POST['transport_requirement']);
        $pickup_location = mysqli_real_escape_string($conn,$_POST['pickup_location']);
        $hostel_requirement = mysqli_real_escape_string($conn,$_POST['hostel_requirement']);
        $followup_status = mysqli_real_escape_string($conn,$_POST['followup_status']);
        $counsellor_name = mysqli_real_escape_string($conn,$_POST['counsellor_name']);
        $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
        $next_followup_date = mysqli_real_escape_string($conn,$_POST['next_followup_date']);
        $enquiry_status = mysqli_real_escape_string($conn,$_POST['enquiry_status']);

    $sql = "INSERT INTO `master_enquiry_details`(`enquiry_date`, `enquiry_mode`, `reference_name`, `student_name`, `gender`, `dob`, `class_seeking_to_admission`, `previous_school`, `father_name`, `f_occupation`, `f_contact_no`, `f_email`, `mother_name`, `m_occupation`, `m_contact_no`, `m_email`, `address`, `state`, `city`, `pincode`, `category`, `sibling_in_school`, `sibling_name`, `sibling_admission_no`, `sibling_class`, `transport_requirement`, `pickup_location`, `hostel_requirement`, `followup_status`, `counsellor_name`, `remarks`, `next_followup_date`, `enquiry_status`) VALUES ('$enquiry_date','$enquiry_mode','$reference_name','$student_name','$gender','$dob','$class_seeking_to_admission','$previous_school','$father_name','$f_occupation','$f_contact_no','$f_email','$mother_name','$m_occupation','$m_contact_no','$m_email','$address','$state','$city','$pincode','$category','$sibling_in_school','$sibling_name','$sibling_admission_no','$sibling_class','$transport_requirement','$pickup_location','$hostel_requirement','$followup_status','$counsellor_name','$remarks','$next_followup_date','$enquiry_status')";
    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      //echo "saved";
      $msg = "<div class='alert alert-success'>Enquiry  inserted successfully!</div>";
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
						<h3 class="fw-bold mb-3">Enquiry Form</h3>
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
								<a href="#">Enquiry Section</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Enquiry Form</a>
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
                                        <legend class="w-auto px-2">Enquiry Details</legend>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Enquiry Date</label>
                                                    <input type="date" class="form-control" name="enquiry_date" >
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Mode of Enquiry</label>
                                                    <select class="form-control" name="enquiry_mode">
                                                        <option label="Choose Mode of Enquiry"></option>
                                                        <option value="Walk-in">Walk-in</option>
                                                        <option value="Phone">Phone</option>
                                                        <option value="Website">Website</option>
                                                        <option value="Social Media">Social Media</option>
                                                        <option value="Reference">Reference</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Reference Name</label>
                                                    <input type="text" class="form-control" name="reference_name" >
                                                </div>
                                                
                                            </div>
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Student Information</legend>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Student Name</label>
                                                    <input type="text" class="form-control" name="student_name" >
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Gender</label>
                                                    <select class="form-control" name="gender">
                                                        <option label="Choose Gender"></option>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Date of Birth</label>
                                                    <input type="date" class="form-control" name="dob">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Class seeking admission to</label>
                                                     <select class="form-control" name="class_seeking_to_admission">
                                                        <option label="Choose Class"></option>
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
                                                <div class="col-md-4">
                                                    <label>Previous School (if applicable)</label>
                                                    <input type="text" class="form-control" name="previous_school">
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Parent Details</legend>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Father's Name</label>
                                                    <input type="text" class="form-control" name="father_name" >
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Contact No</label>
                                                    <input type="text" class="form-control" name="f_contact_no">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Email</label>
                                                    <input type="text" class="form-control" name="f_email">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Occupation</label>
                                                    <input type="text" class="form-control" name="f_occupation">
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
                                                    <label>Mother Email</label>
                                                    <input type="text" class="form-control" name="m_email">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>M Occupation</label>
                                                    <input type="text" class="form-control" name="m_occupation">
                                                </div>
                                            </div>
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
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Additional Details</legend>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Sibling In School</label>
                                                    <select class="form-control" name="sibling_in_school">
                                                        <option label="Choose Yes/No"></option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Admission Number</label>
                                                    <input type="text" class="form-control" name="sibling_admission_no">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Name</label>
                                                    <input type="text" class="form-control" name="sibling_name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Class</label>
                                                     <select class="form-control" name="sibling_class">
                                                        <option label="Choose Class"></option>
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
                                                <div class="col-md-3">
                                                    <label>Category</label>
                                                     <select class="form-control" name="category">
                                                        <option label="Choose Categroy"></option>
                                                        <option value="General">General</option>
                                                        <option value="OBC">OBC</option>
                                                        <option value="SC">SC</option>
                                                        <option value="ST">ST</option>
                                                        <option value="other">other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Transport Requirement</label>
                                                    <select class="form-control" name="transport_requirement">
                                                        <option label="Choose Yes/No"></option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Pickup Location</label>
                                                    <input type="text" class="form-control" name="pickup_location">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Hostel Requirement</label>
                                                    <select class="form-control" name="hostel_requirement">
                                                        <option label="Choose Yes/No"></option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Follow up / Status</label>
                                                    <input type="text" class="form-control" name="followup_status">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Counsellor / Staff Name (Who Handled Enquiry)</label>
                                                    <input type="text" class="form-control" name="counsellor_name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Remarks / Notes</label>
                                                    <textarea class="form-control" name="remarks"></textarea>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Next follow up Date</label>
                                                    <input type="date" class="form-control" name="next_followup_date">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Enquiry Status</label>
                                                    <select class="form-control" name="enquiry_status">
                                                        <option label="Choose"></option>
                                                        <option value="New">New</option>
                                                        <option value="In Process">In Process</option>
                                                        <option value="Intrested">Intrested</option>
                                                        <option value="Not Intrested">Not Intrested</option>
                                                         <option value="Converted to Admission">Converted to Admission</option>
                                                    </select>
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