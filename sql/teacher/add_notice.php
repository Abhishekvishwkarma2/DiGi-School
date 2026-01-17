<?php
    include_once('include/config.php');

    $msg="";
    if(isset($_POST['register'])){
      $title = mysqli_real_escape_string($conn,$_POST['title']);
      $posted_date = mysqli_real_escape_string($conn,$_POST['posted_date']);
      $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
    
      $attachement = $_FILES['attachement']['name'];
      $attachement_tmp = $_FILES['attachement']['tmp_name'];
      $attachement_size = $_FILES['attachement']['size'];
      $ext_attachement =pathinfo($attachement,PATHINFO_EXTENSION);
      $attachement_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_attachement=date("ymdhis").'_'.$title.'.'.$ext_attachement;
      $folder_attachement="resources/".$rename_attachement;
      $move_attachement=move_uploaded_file($attachement_tmp,$folder_attachement);
        $sql = "INSERT INTO `master_notice`(`title`, `date`, `description`, `attachement`) VALUES ('$title','$posted_date','$remarks','$rename_attachement')";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      //echo "saved";
      $msg = "<div class='alert alert-success'>Notice inserted successfully!</div>";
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
                                <h4 class="text-center mt-3">Add Notice</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                             
      <div class="row">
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
    

        });
               
    </script>

</body>

</html>