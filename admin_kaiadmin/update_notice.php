<?php
    include_once('include/config.php');

    $msg="";

    if(isset($_POST['update'])){
      $notice_id = $_POST['notice_id'];
        $title = mysqli_real_escape_string($conn,$_POST['title']);
     
      $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
    
    //   $attachement = $_FILES['attachement']['name'];
    //   $attachement_tmp = $_FILES['attachement']['tmp_name'];
    //   $attachement_size = $_FILES['attachement']['size'];
    //   $ext_attachement =pathinfo($attachement,PATHINFO_EXTENSION);
    //   $attachement_allowed_types = ['jpg', 'jpeg', 'png'];
    //   $rename_attachement=date("ymdhis").'_'.$title.'.'.$ext_attachement;
    //   $folder_attachement="images/".$rename_attachement;
    //   $move_attachement=move_uploaded_file($attachement_tmp,$folder_attachement);
$updated_at=date('Y-m-d h:i:s');
    $sql = "UPDATE `master_notice` SET `title`='$title',`description`='$remarks',`updated_at`='$updated_at' WHERE `notice_id`='$notice_id'";


    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      echo "<script>
        alert('Update successful!');
        window.location.href = 'notice.php'; // or any other page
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
						<h3 class="fw-bold mb-3">Notice</h3>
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
								<a href="#">Notice</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Notice</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#"> Update Notice</a>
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
                                    <?php
                                        $notice_id=$_GET['notice_id'];
                                        $query=mysqli_query($conn,"SELECT * FROM master_notice WHERE `notice_id`='$notice_id'");
                                        $row=mysqli_fetch_assoc($query);
                                    ?>             
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label>Notice ID</label>
                                            <input type="text" class="form-control" name="notice_id" placeholder="Enter Title" value="<?php echo $row['notice_id']; ?>" readonly>
                                        </div>  
                                        <div class="col-md-8">
                                            <label>Title</label>
                                            <input type="text" class="form-control" name="title" placeholder="Enter Title" value="<?php echo $row['title']; ?>" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Date</label>
                                            <input type="date" class="form-control" name="posted_date" value="<?php echo date('Y-m-d', strtotime($row['date'])); ?>" disabled>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Description</label>
                                            <textarea id="remarks" name="remarks" class="form-control"><?php echo isset($row['description']) ? $row['description'] : ''; ?></textarea>
                                        </div>
                                    </div>
                                    <?php
                                        if($row['attachement'] != ''){
                                    ?>
                                    <div class="row mt-2">
                                        <div class="col-md-4">
                                            <a href="resources/<?php echo $row['attachement']; ?>" target="_blank">Attachement</a>
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                    <div class="mt-3">
                                        <button class="btn btn-primary" name="update">Update</button>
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
    handlePhotoChange('attachement', 'previewImage');
    handlePhotoChange('father_photo', 'previewFather');
    handlePhotoChange('mother_photo', 'previewMother');
    

        });
               
    </script>

</body>
</html>