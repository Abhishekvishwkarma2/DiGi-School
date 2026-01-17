<?php
    include_once('include/config.php');

    $msg="";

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
						<h3 class="fw-bold mb-3">View Enquiry</h3>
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
								<a href="#">Enquiry Register</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">View Enquiry</a>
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
                                            <?php
                                                $enquiry_id=base64_decode($_GET['enquiry_id']);
                                                $sql="SELECT * FROM `master_enquiry_details` WHERE `enquiry_id`='$enquiry_id'";
                                                $query=mysqli_query($conn,$sql);
                                                $row=mysqli_fetch_assoc($query);
                                            ?>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Enquiry Date</label>
                                                    <input type="date" class="form-control" name="enquiry_date" value="<?php echo $row['enquiry_date']?>" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Mode of Enquiry</label>
                                                    <select class="form-control" name="enquiry_mode" readonly>
                                                        <option label="Choose Mode of Enquiry"></option>
                                                        <option value="Walk-in" <?php if ($row['enquiry_mode'] === 'Walk-in') echo 'selected'; ?>>Walk-in</option>
                                                        <option value="Phone" <?php if ($row['enquiry_mode'] === 'Phone') echo 'selected'; ?>>Phone</option>
                                                        <option value="Website" <?php if ($row['enquiry_mode'] === 'Website') echo 'selected'; ?>>Website</option>
                                                        <option value="Social Media" <?php if ($row['enquiry_mode'] === 'Social Media') echo 'selected'; ?>>Social Media</option>
                                                        <option value="Reference" <?php if ($row['enquiry_mode'] === 'Reference') echo 'selected'; ?>>Reference</option>
                                                        <option value="Other" <?php if ($row['enquiry_mode'] === 'Other') echo 'selected'; ?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Reference Name</label>
                                                    <input type="text" class="form-control" name="reference_name" value="<?php echo $row['reference_name']?>" readonly>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Student Information</legend>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Student Name</label>
                                                    <input type="text" class="form-control" name="student_name" value="<?php echo $row['student_name']?>" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Gender</label>
                                                    <select class="form-control" name="gender">
                                                        <option label="Choose Gender"></option>
                                                        <option value="Male" <?php if ($row['gender'] === 'Male') echo 'selected'; ?>>Male</option>
                                                        <option value="Female" <?php if ($row['gender'] === 'Female') echo 'selected'; ?>>Female</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Date of Birth</label>
                                                    <input type="date" class="form-control" name="dob" value="<?php echo $row['dob']?>" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Class seeking admission to</label>
                                                    <input type="text" class="form-control" name="class_seeking_to_admission" value="<?php echo $row['class_seeking_to_admission']?>" readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Previous School (if applicable)</label>
                                                    <input type="text" class="form-control" name="previous_school" value="<?php echo $row['previous_school']?>" readonly>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Parent Details</legend>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Father's Name</label>
                                                    <input type="text" class="form-control" name="father_name" value="<?php echo $row['father_name']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Contact No</label>
                                                    <input type="text" class="form-control" name="f_contact_no" value="<?php echo $row['f_contact_no']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Email</label>
                                                    <input type="text" class="form-control" name="f_email" value="<?php echo $row['f_email']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Father Occupation</label>
                                                    <input type="text" class="form-control" name="f_occupation" value="<?php echo $row['f_occupation']?>" readonly>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3">
                                                    <label>Mother's Name</label>
                                                    <input type="text" class="form-control" name="mother_name" value="<?php echo $row['mother_name']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>M Contact No</label>
                                                    <input type="text" class="form-control" name="m_contact_no" value="<?php echo $row['m_contact_no']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Mather Email</label>
                                                    <input type="text" class="form-control" name="m_email" value="<?php echo $row['m_email']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>M Occupation</label>
                                                    <input type="text" class="form-control" name="m_occupation" value="<?php echo $row['m_occupation']?>" readonly>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Address</label>
                                                    <textarea class="form-control" name="address" readonly><?php echo $row['address']?></textarea>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>State</label>
                                                    <input type="text" class="form-control" name="state" value="<?php echo $row['state']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>City</label>
                                                    <input type="text" class="form-control" name="city" value="<?php echo $row['city']?>" readonly>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>Pincode</label>
                                                    <input type="text" class="form-control" name="pincode" value="<?php echo $row['pincode']?>" readonly>
                                            </div>
                                        </fieldset>
                                        <fieldset class="border p-3 mb-3">
                                            <legend class="w-auto px-2">Additional Details</legend>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label>Sibling In School</label>
                                                    <select class="form-control" name="sibling_in_school" readonly>
                                                        <option value="Yes" <?php if ($row['sibling_in_school'] === 'Yes') echo 'selected'; ?>>Yes</option>
                                                        <option value="No" <?php if ($row['sibling_in_school'] === 'No') echo 'selected'; ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Admission Number</label>
                                                    <input type="text" class="form-control" name="sibling_admission_no" value="<?php echo $row['sibling_admission_no']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Name</label>
                                                    <input type="text" class="form-control" name="sibling_name" value="<?php echo $row['sibling_name']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Class</label>
                                                     <select class="form-control" name="sibling_class" readonly>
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
                                                     <select class="form-control" name="category" readonly>
                                                        <option value="General" <?php if ($row['category'] === 'General') echo 'selected'; ?>>General</option>
                                                        <option value="OBC" <?php if ($row['category'] === 'OBC') echo 'selected'; ?>>OBC</option>
                                                        <option value="SC" <?php if ($row['category'] === 'SC') echo 'selected'; ?>>SC</option>
                                                        <option value="ST" <?php if ($row['category'] === 'ST') echo 'selected'; ?>>ST</option>
                                                        <option value="Other" <?php if ($row['category'] === 'Other') echo 'selected'; ?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Transport Requirement</label>
                                                    <select class="form-control" name="transport_requirement" readonly>
                                                        <option value="Yes" <?php if ($row['transport_requirement'] === 'Yes') echo 'selected'; ?>>Yes</option>
                                                        <option value="No" <?php if ($row['transport_requirement'] === 'No') echo 'selected'; ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Pickup Location</label>
                                                    <input type="text" class="form-control" name="pickup_location" value="<?php echo $row['pickup_location']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Hostel Requirement</label>
                                                    <select class="form-control" name="hostel_requirement" readonly>
                                                        <option value="Yes" <?php if ($row['hostel_requirement'] === 'Yes') echo 'selected'; ?>>Yes</option>
                                                        <option value="No" <?php if ($row['hostel_requirement'] === 'No') echo 'selected'; ?>>No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Follow up / Status</label>
                                                    <input type="text" class="form-control" name="followup_status" value="<?php echo $row['followup_status']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Counsellor / Staff Name (Who Handled Enquiry)</label>
                                                    <input type="text" class="form-control" name="counsellor_name" value="<?php echo $row['counsellor_name']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Remarks / Notes</label>
                                                    <textarea class="form-control" name="remarks" readonly><?php echo $row['remarks']?></textarea>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Next follow up Date</label>
                                                    <input type="date" class="form-control" name="next_followup_date" value="<?php echo $row['next_followup_date']?>" readonly>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Enquiry Status</label>
                                                    <select class="form-control" name="enquiry_status" readonly>
                                                        <option value="New" <?php if ($row['enquiry_status'] === 'New') echo 'selected'; ?>>New</option>
                                                        <option value="In Process" <?php if ($row['enquiry_status'] === 'In Process') echo 'selected'; ?>>In Process</option>
                                                        <option value="Intrested" <?php if ($row['enquiry_status'] === 'Intrested') echo 'selected'; ?>>Intrested</option>
                                                        <option value="Not Intrested" <?php if ($row['enquiry_status'] === 'Not Intrested') echo 'selected'; ?>>Not Intrested</option>
                                                        <option value="Converted to Admission" <?php if ($row['enquiry_status'] === 'Converted to Admission') echo 'selected'; ?>>Converted to Admission</option>
                                                    </select>
                                                </div>
                                        </fieldset>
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