<?php
    include_once('include/config.php');

    $msg="";
    if(isset($_POST['register'])){
        $admin_id = mysqli_real_escape_string($conn,$_POST['admin_id']);
        $name = mysqli_real_escape_string($conn,$_POST['name']);
        $email = mysqli_real_escape_string($conn,$_POST['email']);
        $updated_at=date('Y-m-d h:i:s');
        // ✅ Insert into DB
        $sql = "UPDATE `master_admin` SET `name`='$name',`email`='$email',`updated_at`='$updated_at' WHERE `admin_id`='$admin_id'";
        // ✅ 3. Execute query and check result
        if (mysqli_query($conn, $sql)) {
             echo "<script>
        alert('Update successful!');
        window.location.href = 'admin.php'; // or any other page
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
						<h3 class="fw-bold mb-3">Update User</h3>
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
								<a href="#">User Management</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Update User</a>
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
                                           <?php
                                    $admin_id=base64_decode($_GET['admin_id']);
                                    $sql="SELECT * FROM `master_admin` WHERE `admin_id`='$admin_id'";
                                    $query=mysqli_query($conn,$sql);
                                    $row=mysqli_fetch_assoc($query);
                                ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                             
      <div class="row">
      <div class="col-md-4">
          <label>User ID</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="admin_id" placeholder="Enter Name" value="<?php echo $row['admin_id']; ?>" readonly>
        </div>
      <div class="col-md-4">
          <label>Name</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="name" placeholder="Enter Name" value="<?php echo $row['name']; ?>">
        </div>
        <div class="col-md-4">
          <label>Email</label><span class="text text-danger">*</span>
          <input type="email" class="form-control" name="email"  placeholder="Enter Email" value="<?php echo $row['email']; ?>">
        </div>
         <div class="col-md-4">
          <label>Username</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="username" id="username" placeholder="Enter Usernameame" value="<?php echo $row['username']; ?>" readonly>
            <small id="username_status"></small>
        </div>
        <div class="col-md-4">
          <label>Role</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="role" value="<?php echo $row['role']; ?>" readonly>
        </div>
  </div>
    </fieldset>

    <div class="mt-3">
      <button class="btn btn-primary" name="register">Update</button>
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
    
  $("#username").on("keyup blur", function() {
        var username = $(this).val().trim();

        if (username.length > 0) {
            $.ajax({
                url: "ajax/check_username.php",
                type: "POST",
                data: {username: username},
                success: function(response) {
                    if (response === "taken") {
                        $("#username_status").html("<span style='color:red;font-weight:bold;'>❌ Username not available</span>");
                        $("button[name='register']").prop("disabled", true);
                    } else {
                        $("#username_status").html("<span style='color:green;font-weight:bold;'>✔ Username available</span>");
                        $("button[name='register']").prop("disabled", false);
                    }
                }
            });
        } else {
            $("#username_status").html("");
            $("button[name='register']").prop("disabled", false);
        }
    });
        });
               
    </script>



</body>
</html>