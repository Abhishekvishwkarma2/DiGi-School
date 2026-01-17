<?php
    include_once('include/config.php');

    $msg="";
// Fetch fee heads, classes, categories
$fee_heads = mysqli_query($conn,"SELECT * FROM master_fee_head_group");
$classes = mysqli_query($conn,"SELECT * FROM master_class");
$categories = $conn->query("SELECT * FROM master_category");
if (isset($_POST['save'])) {
    $fee_head_id = $_POST['fee_head_id'];
    $fee_value = $_POST['fee_value'];
    $class_ids = $_POST['class_ids'] ?? [];
    $category_ids = $_POST['category_ids'] ?? [];
    foreach ($class_ids as $class_id) {
        foreach ($category_ids as $category_id) {
            // Check duplicate
            $check=mysqli_query($conn,"SELECT id FROM fee_plan_config WHERE fee_head_id='$fee_head_id' AND class_id='$class_id' AND category_id='$category_id'");

            if (mysqli_num_rows($check) == 0) {
                $stmt = mysqli_query($conn,"INSERT INTO fee_plan_config (fee_head_id, class_id, category_id, fee_value) VALUES ('$fee_head_id','$class_id','$category_id','$fee_value')");
            }
        }
    }
    echo "<script>alert('Fee plan saved successfully!'); window.location='fee_plan.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
    <style>
        .school_logo{
        width:50px;
    }
    </style>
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
						<h3 class="fw-bold mb-3">Fee Setup</h3>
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
								<a href="#">Fee Configuration</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Setup</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add Class
</button>
								</div> -->
                  				<div class="card-body">
                                       <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12 ms-md-auto py-2 py-md-0">
 <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                  <label>Select Fees Heading</label>
        <select name="fee_head_id" required>
            <option value="">-- Select --</option>
            <?php while($row = $fee_heads->fetch_assoc()): ?>
                <option value="<?= $row['fee_head_group_id'] ?>"><?= $row['fee_head'] ?></option>
            <?php endwhile; ?>
        </select>
            
        <label>Fees Value</label>
        <input type="number" name="fee_value" step="0.01" required>

        <div class="box">
            <label>Choose Classes</label>
            </br>
            <?php while($row = mysqli_fetch_assoc($classes)){ ?>
                <input type="checkbox" name="class_ids[]" value="<?= $row['class'] ?>"><?= $row['class'] ?><br>
            <?php } ?>
        </div>

        <div class="box">
            <label>Choose Categories</label></br>
            <?php while($row = mysqli_fetch_assoc($categories)){ ?>
                <input type="checkbox" name="category_ids[]" value="<?= $row['category'] ?>"> <?= $row['category'] ?><br>
            <?php } ?>
        </div>

                                    <button name="save" class="btn btn-info btn-user btn-block">Save Fee Plan</button>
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
    <!-- Add Modal -->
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