<?php
    include_once('include/config.php');
    session_start();
    $msg="";
    if(isset($_POST['register'])){
      $class = mysqli_real_escape_string($conn,$_POST['class']);
      $section = mysqli_real_escape_string($conn,$_POST['section']);
        $title = mysqli_real_escape_string($conn,$_POST['title']);
      $posted_date = mysqli_real_escape_string($conn,$_POST['posted_date']);
      $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
      $attachement = "";
if (isset($_FILES['attachement']) && $_FILES['attachement']['error'] == 0) {
      $attachement = $_FILES['attachement']['name'];
      $attachement_tmp = $_FILES['attachement']['tmp_name'];
      $attachement_size = $_FILES['attachement']['size'];
      $ext_attachement =pathinfo($attachement,PATHINFO_EXTENSION);
      $attachement_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_attachement=date("ymdhis").'_'.$title.'.'.$ext_attachement;
      $folder_attachement="resources/".$rename_attachement;
      $move_attachement=move_uploaded_file($attachement_tmp,$folder_attachement);
      $attachement = $rename_attachement; 
}else{
  $attachement = "";  
}
      $created_by = $_SESSION['username'];
        $sql = "INSERT INTO `master_assignment`(`class`, `section`, `title`, `date`, `description`, `attachement`,`created_by`) VALUES ('$class','$section','$title','$posted_date','$remarks','$attachement','$created_by')";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      //echo "saved";
      echo "<script>
            alert('✅ Assignment inserted successfully!');
            window.location.href = 'assignment.php';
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
						<h3 class="fw-bold mb-3">Add Home Work / Assignment</h3>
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
								<a href="#">Home Work / Assignment</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Add Home Work / Assignment</a>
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
        <div class="col-md-6">
             <label>Class</label><span class="text text-danger">*</span>
          <select class="form-control" name="class" required>
            
            <?php
              echo $teacher_id=$_SESSION['teacher_id'];
              echo "SELECT `class` AS teacher_class FROM `master_teacher` WHERE `teacher_id`='$teacher_id'";
              $query_teacher_class=mysqli_query($conn,"SELECT `class` AS teacher_class FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
              $row_teacher_class=mysqli_fetch_assoc($query_teacher_class);
            ?>
              <option value="<?php echo $row_teacher_class['teacher_class']; ?>" selected><?php echo $row_teacher_class['teacher_class']; ?></option>
                <option>---------------</option>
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
        <div class="col-md-6">
            <label>Section</label>
          <select class="form-control" name="section">
            <?php
              $teacher_id=$_SESSION['teacher_id'];
              $query_teacher_section=mysqli_query($conn,"SELECT `section` AS teacher_section FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
              $row_teacher_section=mysqli_fetch_assoc($query_teacher_section);
            ?>
              <option value="<?php echo $row_teacher_section['teacher_section']; ?>" selected><?php echo $row_teacher_section['teacher_section']; ?></option>
                <option>---------------</option>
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
        <div class="col-md-8">
          <label>Title</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="title" placeholder="Enter Title" required>
        </div>
        <div class="col-md-4">
          <label>Date</label><span class="text text-danger">*</span>
          <input type="date" class="form-control" name="posted_date"  value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-12">
          <label>Description</label><span class="text text-danger">*</span>
          <textarea id="remarks" name="remarks" class="form-control" required></textarea>
        </div>
  </div>
      <div class="row mt-2">
        <div class="col-md-4">
          <label>Attachement</label><br>
          <input type="file" class="form-control" name="attachement" id="attachement">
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
            // const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            const maxSize = 3 * 1024 * 1024; // 3MB

            if (!file) {
                alert('Please select a file.');
                return;
            }

            // if (!allowedTypes.includes(file.type)) {
            //     alert('Only JPG, JPEG, and PNG formats are allowed.');
            //     this.value = ''; // Clear input
            //     $(`#${previewId}`).attr('src', 'images/img_avatar.png');
            //     return;
            // }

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
    handlePhotoChange('attachement', 'previewImage');
    handlePhotoChange('father_photo', 'previewFather');
    handlePhotoChange('mother_photo', 'previewMother');
    

        });
               
    </script>


</body>
</html>