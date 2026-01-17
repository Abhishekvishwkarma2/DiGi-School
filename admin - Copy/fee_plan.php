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
                                <h4 class="text-center mt-3">Fee Heads</h4>
                            </div>
                            <div class="card-body">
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