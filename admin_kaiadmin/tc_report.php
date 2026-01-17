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
    SELECT tr.*, s.*
    FROM tc_request tr
    JOIN master_student_details s 
        ON TRIM(tr.admission_no) = TRIM(s.admission_no)
    WHERE tr.tc_request_id=$id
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
                                    $query_school=mysqli_query($conn,"SELECT `company_name`,`address`,`city`,`state`,`country`,`pincode`,`school_logo` FROM `master_company_info` WHERE `company_id`=1");
                                    $row_school=mysqli_fetch_assoc($query_school);
                                    // convert logo to base64
$logoPath = __DIR__ . "/images/" . $row_school['school_logo'];
$base64Logo = '';
if (file_exists($logoPath)) {
    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
    $data = file_get_contents($logoPath);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
                                ?>
      <!-- Logo -->
      <div class="school-header" style="text-align:center;">
    <?php if (!empty($base64Logo)): ?>
        <img src="<?= $base64Logo ?>" style="height:80px;"><br>
    <?php else: ?>
        <span>[School Logo Missing]</span><br>
    <?php endif; ?>
    <h2><?= $row_school['company_name'] ?></h2>
    <small><?= $row_school['address'] . ', ' . $row_school['city'] . ', ' . $row_school['state'] . ', ' . $row_school['country'] . ' - ' . $row_school['pincode'] ?></small>
</div>
    </div>
    <hr class="mt-2 mb-3">
        <h3 style="text-align:center;">School Transfer Certificate</h3>
        <p><b>1. Book No:</b> <?= $row['book_no'] ?></p>
        <p><b>2. TC No:</b> <?= $row['tc_no'] ?></p>
        <p><b>3. Admission No:</b> <?= $row['admission_no'] ?></p>
        <p><b>4. Name of Pupil:</b> <?= $row['student_name'] ?></p>
<p><b>5. Father’s / Guardian’s Name:</b> <?= $row['father_name'] ?></p>
<p><b>6. Nationality:</b> Indian</p>
<p><b>7. Whether SC/ST:</b> <?= $row['caste'] ?></p>
<p><b>8. Date of first admission with class:</b> <?= $row['date_of_admission'] ?> (Class <?= $row['class'] ?>)</p>
<p><b>9. Date of Birth:</b> <?= $row['dob'] ?></p>
<p><b>10. Class last studied:</b> <?= $row['class'].' '.$row['section'] ?></p>
<p><b>11. Annual exam result:</b> Pass</p>
<p><b>12. Whether failed:</b></p>
<p><b>13. Subjects studied:</b> Hindi, English, Maths</p>
<p><b>14. Qualified for promotion:</b></p>
<p><b>15. Dues paid upto:</b> March-2025</p>
<p><b>16. Fee concession:</b> NA</p>
<p><b>17. Total working days:</b> 255</p>
<p><b>18. Days present:</b> 240</p>
<p><b>19. NCC/Scout/Guide:</b> No</p>
<p><b>20. Games/Extra Curricular:</b> No</p>
<p><b>21. General Conduct:</b> No</p>
<p><b>22. Date of application for TC:</b> <?= date("d-m-Y", strtotime($row['applied_on'])) ?></p>
<p><b>23. Date of issue of TC:</b> <?= date("d-m-Y", strtotime($row['approved_on'])) ?></p>
<p><b>24. Reason for leaving:</b> <?= $row['reason'] ?></p>
<p><b>25. Any other remarks:</b> <?= $row['remarks'] ?></p>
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
            $mail->Username = 'inext.acompleteitgroup.008@gmail.com';
            $mail->Password = 'eroi azmv zpdm pvzi'; // Google App Password
            $mail->SMTPSecure = "tls";
            $mail->Port       = 587;

            $mail->setFrom("inext.acompleteitgroup.008@gmail.com", "Sanskar Gyanpeeth");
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
						<h3 class="fw-bold mb-3">TC Report</h3>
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
								<a href="#">Transfer Certifiacate</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">TC Register</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">TC Report</a>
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
                                            SELECT tr.*, s.*
                                                FROM tc_request tr
                                                JOIN master_student_details s 
                                                    ON TRIM(tr.admission_no) = TRIM(s.admission_no)
                                                WHERE tr.tc_request_id=$id
                                            ");
                                            $row = mysqli_fetch_assoc($res);
                                        ?>
                                        <h3 style="text-align:center;">TRANSFER CERTIFICATE</h3>
                                        <div class="table-responsive">
                                            <table id="basic-datatables" class="display table table-borderedtable-striped table-hover" >
                                                <thead>
                                                    <tr><td>1. Book No</td><td><?php echo $row['book_no']; ?></td></tr>
                                                    <tr><td>2. TC NO</td><td><?php echo $row['tc_no']; ?></td></tr>
                                                    <tr><td>3. Name of Pupil</td><td><?php echo $row['student_name']; ?></td></tr>
                                                    <tr><td>4. Father’s / Guardian’s Name</td><td><?php echo $row['father_name']; ?></td></tr>
                                                    <tr><td>5. Nationality</td><td>Indian</tr>
                                                    <tr><td>6. Whether SC/ST</td><td><?php echo $row['caste']; ?></td></tr>
                                                    <tr><td>7. Date of first admission with class</td><td><?php echo $row['date_of_admission']; ?> (Class <?php echo $row['class']; ?>)</td></tr>
                                                    <tr><td>8. Date of Birth</td><td><?php echo $row['dob']; ?></td></tr>
                                                    <tr><td>9. Class last studied</td><td><?php echo $row['class'].' '.$row['section']; ?></td></tr>
                                                    <tr><td>10. Annual exam result</td><td>Pass</td></tr>
                                                    <tr><td>10. Whether failed</td><td></td></tr>
                                                    <tr><td>11. Subjects studied</td><td>Hindi,Engish,Maths</td></tr>
                                                    <tr><td>12. Qualified for promotion</td><td></td></tr>
                                                    <tr><td>13. Dues paid upto</td><td>March-2025</td></tr>
                                                    <tr><td>14. Fee concession</td><td>NA</tr>
                                                    <tr><td>15. Total working days</td><td>255</tr>
                                                    <tr><td>16. Days present</td><td>240</tr>
                                                    <tr><td>17. NCC/Scout/Guide</td><td>No</tr>
                                                    <tr><td>18. Games/Extra Curricular</td><td>No</td></tr>
                                                    <tr><td>19. General Conduct</td><td>No</td></tr>
                                                    <tr><td>20. Date of application for TC</td><td><?php echo date("d-m-Y", strtotime($row['applied_on'])); ?></td></tr>
                                                    <tr><td>21. Date of issue of TC</td><td><?php echo date("d-m-Y", strtotime($row['approved_on'])); ?></td></tr>
                                                    <tr><td>22. Reason for leaving</td><td><?php echo $row['reason']; ?></td></tr>
                                                    <tr><td>23. Any other remarks</td><td><?php echo $row['remarks']; ?></td></tr>
                                                </thead>
                        					</table>
                                            <p><b>Principal Signature: _____________</b></p>
                                        </div>
                                        <button type="submit" name="send_email" class="btn btn-success">Send TC by Email</button>
                                        <button type="button" onclick="printDiv('tc-box')" class="btn btn-primary">Print / Save PDF</button>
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
	      
</body>
</html>