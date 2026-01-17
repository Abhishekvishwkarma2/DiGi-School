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
       $cc_no         = mysqli_real_escape_string($conn, $_POST['cc_no'] ?? '');
    $admission_no  = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $student_name  = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name   = mysqli_real_escape_string($conn, $_POST['father_name']);
    $studying_from = mysqli_real_escape_string($conn, $_POST['studying_from']);
    $studying_to   = mysqli_real_escape_string($conn, $_POST['studying_to']);
    $class         = mysqli_real_escape_string($conn, $_POST['class']);
    $examination   = mysqli_real_escape_string($conn, $_POST['examination']);
    $division      = mysqli_real_escape_string($conn, $_POST['division']);
    $character     = mysqli_real_escape_string($conn, $_POST['character']);
    $issue_date    = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $remarks       = mysqli_real_escape_string($conn, $_POST['remarks']);
    $applied_on    = date("Y-m-d H:i:s");
    $approved_on   = NULL;
    $approved_by   = $_SESSION['username'] ?? 'system';
    $status="approved";
    $sql = "INSERT INTO cc 
    (cc_no, admission_no, student_name, father_name, studying_from, studying_to, class, examination, division, character, issue_date, remarks, status, applied_on, approved_on, approved_by) 
    VALUES 
    ('$cc_no','$admission_no','$student_name','$father_name','$studying_from','$studying_to','$class','$examination','$division','$character','$issue_date','$remarks','$status','$applied_on','$approved_on','$approved_by')";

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
						<h3 class="fw-bold mb-3">Generate CC</h3>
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
								<a href="#">Character Certificate</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Generate CC</a>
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
        <button type="button" id="saveTC" class="btn btn-success">Save CC</button>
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
    $.post("cc.php", { admission_no: admission_no }, function(data){
        $("#studentDetails").html(data);
            $('#saveTC').show();
    });
});

$(document).on("click", "#saveTC", function(){
    // Serialize the form data
    var formData = $("#tcForm").serialize();
    console.log(formData);
    $.ajax({
        url: "ajax/save_cc.php",
        type: "POST",
        data: $("#tcForm").serialize(),
        success: function(response){
            console.log(response);
            if(response.trim() === "success"){
                alert("CC Saved Successfully!");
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