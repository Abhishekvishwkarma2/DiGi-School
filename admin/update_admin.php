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

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Add User</h4>
                            </div>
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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>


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