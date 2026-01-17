<?php
    include_once('include/config.php');

    $msg="";
    if(isset($_POST['register'])){
        $name = mysqli_real_escape_string($conn,$_POST['name']);
        $username = mysqli_real_escape_string($conn,$_POST['username']);
        $password = mysqli_real_escape_string($conn,$_POST['password']);
        $email = mysqli_real_escape_string($conn,$_POST['email']);
        $role = mysqli_real_escape_string($conn,$_POST['role']);
        // ✅ Get IP address
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip_address = $_SERVER['REMOTE_ADDR'];
        }

        // ⚠️ MAC address (only works if client and server are same LAN + ARP is allowed)
        // $mac_address = '';
        // if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        //     // Windows server
        //     $arp = `arp -a $ip_address`;
        //     $lines = explode("\n", $arp);
        //     foreach ($lines as $line) {
        //         if (strpos($line, $ip_address) !== false) {
        //             $parts = preg_split('/\s+/', trim($line));
        //             $mac_address = $parts[1] ?? '';
        //             break;
        //         }
        //     }
        // } else {
        //     // Linux server
        //     $arp = `arp -n $ip_address`;
        //     if (preg_match('/..:..:..:..:..:../', $arp, $matches)) {
        //         $mac_address = $matches[0];
        //     }
        // }
        // Get server MAC (works everywhere)
$server_mac = '';
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $server_mac = exec('getmac');
} else {
    $server_mac = exec('cat /sys/class/net/eth0/address'); // adjust interface name (eth0, ens33 etc.)
}

        // ✅ Insert into DB
        $sql = "INSERT INTO `master_admin`
                (`name`, `username`, `password`, `role`, `email`, `ip_address`, `mac_address`)
                VALUES
                ('$name', '$username', '$password', '$role', '$email', '$ip_address', '$server_mac')";


        // ✅ 3. Execute query and check result
        if (mysqli_query($conn, $sql)) {
        //echo "saved";
        $msg = "<div class='alert alert-success'>Admin inserted successfully!</div>";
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
						<h3 class="fw-bold mb-3">View User</h3>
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
								<a href="#">View User</a>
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
          <label>Name</label><span class="text text-danger">*</span>
          <input type="text" class="form-control" name="name" placeholder="Enter Name" value="<?php echo $row['name']; ?>" readonly>
        </div>
        <div class="col-md-4">
          <label>Email</label><span class="text text-danger">*</span>
          <input type="email" class="form-control" name="email"  placeholder="Enter Email" value="<?php echo $row['email']; ?>" readonly>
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