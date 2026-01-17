<?php
include_once('include/config.php');

// ========== Fetch student ==========
if (isset($_POST['action']) && $_POST['action'] == 'get_student') {
    $admission_no = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $sql = "SELECT * FROM master_student_details WHERE admission_number = '$admission_no' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(['success'=>true,'row'=>$row]);
    } else {
        echo json_encode(['success'=>false,'message'=>'No student found']);
    }
    exit;
}

// ========== Save TC Request ==========
if (isset($_POST['action']) && $_POST['action'] == 'save_tc') {
       $admission_no = $_POST['admission_no'];
    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $nationality = $_POST['nationality'];
    $caste = $_POST['caste'];
    $date_of_admission = $_POST['date_of_admission'];
    $admission_class = $_POST['last_class']; // adjust field names
    $dob = $_POST['dob'];
    $dob_words = $_POST['dob_words'];
    $last_class = $_POST['last_class'];
    $annual_exam_result = $_POST['annual_exam_result'];
    $whether_failed = $_POST['whether_failed'];
    $subjects_studied = $_POST['subjects_studied'];
    $qualified_for_promotion = $_POST['qualified_for_promotion'];
    $dues_paid_upto = $_POST['dues_paid_upto'];
    $fee_concession = $_POST['fee_concession'];
    $total_working_days = $_POST['total_working_days'];
    $days_present = $_POST['days_present'];
    $ncc_scout_guide = $_POST['ncc_scout_guide'];
    $extra_curricular = $_POST['extra_curricular'];
    $general_conduct = $_POST['general_conduct'];
    $reason = $_POST['reason'];
    $remarks = $_POST['remarks'];
    $status = "pending";

    $sql = "INSERT INTO tc_request 
    (admission_no, student_name, father_name, nationality, caste, date_of_admission, admission_class, dob, dob_words, last_class, annual_exam_result, whether_failed, subjects_studied, qualified_for_promotion, dues_paid_upto, fee_concession, total_working_days, days_present, ncc_scout_guide, extra_curricular, general_conduct, reason, remarks, status, applied_on) 
    VALUES 
    ('$admission_no','$student_name','$father_name','$nationality','$caste','$date_of_admission','$admission_class','$dob','$dob_words','$last_class','$annual_exam_result','$whether_failed','$subjects_studied','$qualified_for_promotion','$dues_paid_upto','$fee_concession','$total_working_days','$days_present','$ncc_scout_guide','$extra_curricular','$general_conduct','$reason','$remarks','$status',NOW())";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success'=>true, 'message'=>"✅ TC Request submitted successfully!"]);
    } else {
        echo json_encode(['success'=>false, 'message'=>"❌ Error: " . mysqli_error($conn)]);
    }
    exit;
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
						<h3 class="fw-bold mb-3">Generate TC</h3>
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
								<a href="#">Transfer Certificate</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Generate TC</a>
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
                                    <form id="tcForm">
                    				    <div class="row align-items-end">
                            				<div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                    <label>Admission No</label>
                                                    <input type="text" id="admission_no" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                  <button id="getStudent" class="btn btn-primary">Get</button>
                                                </div>
                                            </div>
									    </div>
						 			<div class="row">
                                        <div class="col-md-12">
    <div id="studentDetails"></div>
    <div class="mt-3">
        <button type="button" id="saveTC" class="btn btn-success">Save TC</button>
    </div>
</form>
                                            
										</div>
									</div>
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
    $('#saveTC').hide();
$(document).on("click", "#getStudent", function(e){
    e.preventDefault();
    let admission_no = $("#admission_no").val();
    if(admission_no == ""){
        alert("Enter Admission No");
        return;
    }
    $.post("tc.php", { admission_no: admission_no }, function(data){
        $("#studentDetails").html(data);
            $('#saveTC').show();
    });
});

$(document).on("click", "#saveTC", function(){
    // Serialize the form data
    var formData = $("#tcForm").serialize();
    console.log(formData);
    $.ajax({
        url: "ajax/save_tc.php",
        type: "POST",
        data: $("#tcForm").serialize(),
        success: function(response){
            console.log(response);
            if(response.trim() === "success"){
                alert("TC Saved Successfully!");
                location.reload(); // 🔄 reloads the page after clicking OK
            } else {
               alert("Error: " + response);
               // console.log(response);
            }
        }
    });
});

</script>
</body>
</html>