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
    FROM tc_requests tr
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
                                ?>
        <div class="row align-items-center justify-content-center text-center">
        <!-- Logo -->
        <div class="col-auto">
            <img src="../admin/images/<?php echo $row_school['school_logo']; ?>" 
                 alt="School Logo" 
                 style="height:80px;">
        </div>
        <!-- School Name + Address -->
        <div class="col-auto">
            <h3 class="mb-0 font-weight-bold text-uppercase">
                <?php echo $row_school['company_name']; ?>
            </h3>
            <small class="d-block">
                <?php echo $row_school['address'] .', '. $row_school['city'] .', '. 
                           $row_school['state'] .', '. $row_school['country'] .' - '. 
                           $row_school['pincode']; ?>
            </small>
        </div>
    </div>
    <hr class="mt-2 mb-3">
    <h3 style="text-align:center;">TRANSFER CERTIFICATE</h3>
    <table style="width:100%; border-collapse:collapse; line-height:1.6;" border="1" cellpadding="6">
        <tr><td>1. Name of Pupil</td><td><?php echo $row['student_name']; ?></td></tr>
        <tr><td>2. Father’s / Guardian’s Name</td><td><?php echo $row['father_name']; ?></td></tr>
        <tr><td>3. Nationality</td><td>Indian</td></tr>
        <tr><td>4. Whether SC/ST</td><td><?php echo $row['caste']; ?></td></tr>
        <tr><td>5. Date of first admission with class</td><td><?php echo $row['date_of_admission']; ?> (Class <?php echo $row['class']; ?>)</td></tr>
        <tr><td>6. Date of Birth</td><td><?php echo $row['dob']; ?></td></tr>
        <tr><td>7. Class last studied</td><td><?php echo $row['class'].' '.$row['section']; ?></td></tr>
        <tr><td>8. Annual exam result</td><td>Pass</td></tr>
        <tr><td>9. Whether failed</td><td></td></tr>
        <tr><td>10. Subjects studied</td><td>Hindi, English, Maths</td></tr>
        <tr><td>11. Qualified for promotion</td><td></td></tr>
        <tr><td>12. Dues paid upto</td><td>March-2025</td></tr>
        <tr><td>13. Fee concession</td><td>NA</td></tr>
        <tr><td>14. Total working days</td><td>255</td></tr>
        <tr><td>15. Days present</td><td>240</td></tr>
        <tr><td>16. NCC/Scout/Guide</td><td>No</td></tr>
        <tr><td>17. Games/Extra Curricular</td><td>No</td></tr>
        <tr><td>18. General Conduct</td><td>No</td></tr>
        <tr><td>19. Date of application for TC</td><td><?php echo date("d-m-Y", strtotime($row['applied_on'])); ?></td></tr>
        <tr><td>20. Date of issue of TC</td><td><?php echo date("d-m-Y", strtotime($row['approved_on'])); ?></td></tr>
        <tr><td>21. Reason for leaving</td><td><?php echo $row['reason']; ?></td></tr>
        <tr><td>22. Any other remarks</td><td><?php echo $row['remarks']; ?></td></tr>
    </table>
    <br>
    <p><b>Principal Signature: _____________</b></p>
</div>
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
<body id="page-top">
<div id="wrapper">
    <?php include_once('include/sidebar.php'); ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>
            <div class="container-fluid">
                <div class="card shadow mb-4 mt-2">
                    <div class="card-header py-3">
                        <h4 class="mt-2 text-center">Transfer Certificate</h4>
                    </div>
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
        <img src="../admin/images/<?php echo $row_school['school_logo']; ?>" alt="School Logo" class="img-fluid" style="height:80px;">
      </div>
      <!-- School Name + Address -->
      <div class="col-auto">
        <h3 class="mb-0 font-weight-bold text-uppercase"><?php echo $row_school['company_name']; ?></h3>
        <small class="d-block"><?php echo $row_school['address'] .' ,'. $row_school['city'] .' ,'. $row_school['state'] .' ,'. $row_school['country'] .' - '. $row_school['pincode']; ?></small>
      </div>
    </div>
    <hr class="mt-2 mb-3">
                              <h3 style="text-align:center;">TRANSFER CERTIFICATE</h3>
<table style="width:100%; border-collapse:collapse; line-height:1.6;">
<tr><td>1. Name of Pupil</td><td><?php echo $row['student_name']; ?></td></tr>
<tr><td>2. Father’s / Guardian’s Name</td><td><?php echo $row['father_name']; ?></td></tr>
<tr><td>3. Nationality</td><td>Indian</tr>
<tr><td>4. Whether SC/ST</td><td><?php echo $row['caste']; ?></td></tr>
<tr><td>5. Date of first admission with class</td><td><?php echo $row['date_of_admission']; ?> (Class <?php echo $row['class']; ?>)</td></tr>
<tr><td>6. Date of Birth</td><td><?php echo $row['dob']; ?></td></tr>
<tr><td>7. Class last studied</td><td><?php echo $row['class'].' '.$row['section']; ?></td></tr>
<tr><td>8. Annual exam result</td><td>Pass</td></tr>
<tr><td>9. Whether failed</td><td></td></tr>
<tr><td>10. Subjects studied</td><td>Hindi,Engish,Maths</td></tr>
<tr><td>11. Qualified for promotion</td><td></td></tr>
<tr><td>12. Dues paid upto</td><td>March-2025</td></tr>
<tr><td>13. Fee concession</td><td>NA</tr>
<tr><td>14. Total working days</td><td>255</tr>
<tr><td>15. Days present</td><td>240</tr>
<tr><td>16. NCC/Scout/Guide</td><td>No</tr>
<tr><td>17. Games/Extra Curricular</td><td>No</td></tr>
<tr><td>18. General Conduct</td><td>No</td></tr>
<tr><td>19. Date of application for TC</td><td><?php echo date("d-m-Y", strtotime($row['applied_on'])); ?></td></tr>
<tr><td>20. Date of issue of TC</td><td><?php echo date("d-m-Y", strtotime($row['approved_on'])); ?></td></tr>
<tr><td>21. Reason for leaving</td><td><?php echo $row['reason']; ?></td></tr>
<tr><td>22. Any other remarks</td><td><?php echo $row['remarks']; ?></td></tr>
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
        <?php include_once('include/footer.php');?>
    </div>
</div>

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
