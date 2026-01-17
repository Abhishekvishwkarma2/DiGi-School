      <?php
include_once('include/config.php');

$msg = "";

use Dompdf\Dompdf;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // dompdf + phpmailer autoload

// $id = intval($_GET['id']);
$id = $_REQUEST['id'];
$res = mysqli_query($conn, "
SELECT cc.*, s.* FROM cc cc JOIN master_student_details s ON TRIM(cc.admission_no) = TRIM(s.admission_no) WHERE cc.cc_request_id='$id'
");
$row = mysqli_fetch_assoc($res);

if (isset($_POST['send_email'])) {
    $admission_no = $row['admission_no'];
    $student_name = $row['student_name'];
    $email_to     = $row['email']; // must exist in DB

    if (empty($email_to)) {
        $msg = "<div class='alert alert-danger'>No email found for this student.</div>";
    } else {
        // Capture TC HTML
        ob_start();
        ?>
         <div class="row align-items-center justify-content-center text-center">
                                <?php
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=3");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
      <!-- Logo -->
      <div class="col-auto">
        <img src="images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:80px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
    </div>
    <hr class="mt-2 mb-3">
        <h3 style="text-align:center;">School Transfer Certificate</h3>
        <p><b>Student Name:</b> <?= $student_name ?></p>
        <p><b>Admission No:</b> <?= $admission_no ?></p>
        <p><b>Class:</b> <?= $row['class']."-".$row['section'] ?></p>
        <p><b>Father's / Guardian's Name:</b> <?= $row['father_name'] ?></p>
        <p><b>Mother's Name:</b> <?= $row['mother_name'] ?></p>
        <p><b>Date of Birth:</b> <?= $row['dob'] ?></p>
        <p><b>Reason for TC:</b> <?= $row['reason'] ?></p>
        <p><b>Approved On:</b> <?= $row['approved_on'] ?></p>
        <p><b>Status:</b> Approved</p>
        <br>
        <p style="text-align:center;"><b>INFORMATION</b></p>
        <p>This is to certify that the above information is in accordance with the school register.</p>
        <br><br>
        <p><b>Principal Signature: _____________</b></p>
        <?php
        $html = ob_get_clean();

        // Generate PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdfOutput = $dompdf->output();

        $pdfFilePath = "tc_" . $admission_no . ".pdf";
        file_put_contents($pdfFilePath, $pdfOutput);

        // Send Email with PHPMailer
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = "smtp.gmail.com";
            $mail->SMTPAuth   = true;
            $mail->Username   = "babbluabhi@gmail.com";
            $mail->Password   = "dpsr zgjv khie zbwl";   // Gmail app password
            $mail->SMTPSecure = "tls";
            $mail->Port       = 587;

            $mail->setFrom("babbluabhi@gmail.com", "Sanskar Gyanpeeth");
            $mail->addAddress($email_to, $student_name);

            $mail->isHTML(true);
            $mail->Subject = "Transfer Certificate - $student_name";
            $mail->Body    = "Dear Parent,<br><br>
                Please find attached the Transfer Certificate for your ward <b>$student_name</b>.<br><br>
                Regards,<br>School";

            $mail->addAttachment($pdfFilePath);

            if ($mail->send()) {
                $msg = "<div class='alert alert-success'>✅ TC sent to $email_to successfully.</div>";
            } else {
                $msg = "<div class='alert alert-danger'>❌ Failed to send email.</div>";
            }
        } catch (Exception $e) {
            $msg = "<div class='alert alert-danger'>Mailer Error: {$mail->ErrorInfo}</div>";
        }

        // Delete temp PDF file after sending
        if (file_exists($pdfFilePath)) {
            unlink($pdfFilePath);
        }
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
						<h3 class="fw-bold mb-3">Character Report</h3>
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
								<a href="#">Character Report</a>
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
                                      <div id="msg"><?php echo $msg; ?></div>
                        <form method="post" enctype="multipart/form-data" autocomplete="off">
                            <div id="tc-box">
                                 <div class="row align-items-center justify-content-center text-center">
                                <?php
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                ?>
      <!-- Logo -->
      <div class="col-auto">
        <img src="images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:80px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
    </div>
    <hr class="mt-2 mb-3">
    <?php
    $id = $_REQUEST['id'];
$res = mysqli_query($conn, "
   SELECT cc.*, s.*,cc.class AS passed_class,cc.remarks AS character_remarks FROM cc cc JOIN master_student_details s ON TRIM(cc.admission_no) = TRIM(s.admission_no) WHERE cc.cc_request_id=$id
");
$row = mysqli_fetch_assoc($res);
    ?>
                              <h3 style="text-align:center;">Character Certificate</h3>

        <div class="content">
            <p>This is to certify that <strong><?php echo $row['student_name']; ?></strong>, 
            son/daughter of <strong><?php echo $row['father_name']; ?></strong> and 
            <strong><?php echo $row['mother_name']; ?></strong>, was a student of our school from 
            <strong><?php echo date("d-m-Y", strtotime($row['date_of_admission'])); ?></strong> to 
            <strong><?php echo date("d-m-Y", strtotime($row['approved_on'])); ?></strong>.</p>

            <p>He/She studied in class <strong><?php echo $row['passed_class'] . " " . $row['section']; ?></strong> 
            and appeared in the final examination conducted in the academic year.</p>

            <p>He/She has been placed in <strong><?php echo $row['division']; ?></strong> division and, <?php echo $row['character_remarks']; ?>.</p>

            <p>We wish him/her all the best in future endeavors.</p>

            <br><br>
            <p class="center"><strong>Principal's Signature</strong></p>

                            </div>
                            <!-- <button type="submit" name="send_email" class="btn btn-success">Send TC by Email</button> -->
                            <button type="button" onclick="printDiv('tc-box')" class="btn btn-primary">Print / Save PDF</button>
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
function printDiv(divId) {
    var content = document.getElementById(divId).innerHTML;
    var myWindow = window.open('', '', 'width=800,height=600');
    myWindow.document.write('<html><head><title>Transfer Certificate</title>');
    myWindow.document.write('<style>body{font-family:Arial, sans-serif; line-height:1.6; padding:20px;} .text-center{text-align:center;} </style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write(content);
    myWindow.document.write('</body></html>');
    myWindow.document.close();
    myWindow.print();
}
</script>
</body>
</html>