<?php
    include_once('include/config.php');

    $msg="";
    // ✅ Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../vendor/autoload.php'; // make sure PHPMailer is installed via Composer

if (isset($_POST['register'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {

        // ✅ Setup PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = "smtp.gmail.com";   // Gmail SMTP server
            $mail->SMTPAuth   = true;
            $mail->Username   = "babbluabhi@gmail.com"; // 🔑 your Gmail
            $mail->Password   = "dpsr zgjv khie zbwl";  // 🔑 Gmail App Password (not Gmail login)
            $mail->SMTPSecure = "tls";
            $mail->Port       = 587;

            // Sender & Recipient
            $mail->setFrom($email, $name);
            $mail->addAddress("babbluabhi@gmail.com", "Admin"); // ✅ Your receiving email

            // Content
            $mail->isHTML(true);
            $mail->Subject = "Enquiry: " . $subject;
            $mail->Body    = "
                <h3>New Enquiry Form Submission</h3>
                <p><b>Name:</b> {$name}</p>
                <p><b>Email:</b> {$email}</p>
                <p><b>Subject:</b> {$subject}</p>
                <p><b>Message:</b><br>{$message}</p>
            ";

            $mail->send();
            $msg = "<div class='alert alert-success'>✅ Your enquiry has been sent successfully!</div>";

        } catch (Exception $e) {
            $msg = "<div class='alert alert-danger'>❌ Mail could not be sent. Error: {$mail->ErrorInfo}</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning'>⚠️ Please fill all fields!</div>";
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
                                <h4 class="text-center mt-3">Enquiry Form</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
      <div class="row">
        <div class="col-md-12">
          <label>Name</label>
          <input type="text" class="form-control" name="name" >
        </div>
          <div class="col-md-12">
          <label>Email</label>
          <input type="email" class="form-control" name="email" >
        </div>
          <div class="col-md-12">
          <label>Subject</label>
          <input type="text" class="form-control" name="subject" >
        </div>
          <div class="col-md-12">
          <label>Message</label>
          <textarea class="form-control" name="message"></textarea>
        </div>
       
      </div>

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
    handlePhotoChange('student_photo', 'previewImage');
    handlePhotoChange('father_photo', 'previewFather');
    handlePhotoChange('mother_photo', 'previewMother');
        });
               
    </script>

</body>

</html>