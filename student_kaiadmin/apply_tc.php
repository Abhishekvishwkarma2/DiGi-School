<?php
include_once('include/config.php');
session_start();
$msg="";
$admission_no = $_SESSION['admission_no'];
$checkQuery = mysqli_query($conn,"SELECT * FROM tc_requests WHERE admission_no='$admission_no' ORDER BY tc_request_id DESC LIMIT 1");
$request = mysqli_fetch_assoc($checkQuery);

if(isset($_POST['apply'])){
    $reason=mysqli_real_escape_string($conn,$_POST['reason']);
    $status="Pending";

    // Insert only if no pending/approved request
    if(!$request){
        $query=mysqli_query($conn,"INSERT INTO tc_requests(admission_no, reason, status) VALUES('$admission_no','$reason','$status')");
        if($query){
            $msg='<div class="alert alert-success">TC Applied Successfully!</div>';
        }else{
            $msg='<div class="alert alert-danger">TC Not Applied!</div>';    
        }
    } else {
        $msg='<div class="alert alert-warning">You already have a TC request ('.$request['status'].').</div>';
    }
}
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

<body id="page-top">
<div id="wrapper">
    <?php include_once('include/sidebar.php'); ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>
            <div class="container-fluid">
                <div class="card shadow mb-4 mt-2">
                    <div class="card-header py-3">
                        <h4 class="text-center mt-3">Apply for TC</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $msg; ?>
                       
                            <form method="post" action="" autocomplete="off">
                                <div class="mb-3">
                                    <label class="form-label">Reason for TC</label>
                                    <textarea name="reason" class="form-control" required></textarea>
                                </div>
                                <button name="apply" class="btn btn-primary btn-user btn-block">Apply</button>
                            </form>
                   
                        <?php if($request && $request['status'] == 'approved'){ ?>
    <div class="alert alert-success text-center">
        Your TC request is approved.
    </div>

    <form method="post" action="">
        <button type="submit" name="send_email" class="btn btn-success btn-block mb-2">📧 Send TC by Email</button>
    </form>

    <a href="tc_report.php?id=<?php echo $request['tc_request_id']; ?>" 
       class="btn btn-primary btn-block mb-2" target="_blank">
        📄 Download Transfer Certificate (TC)
    </a>

    <a href="character_report.php?id=<?php echo $request['tc_request_id']; ?>" 
       class="btn btn-secondary btn-block" target="_blank">
        📄 Download Character Certificate
    </a>
<?php } ?>

                    </div>
                </div>
            </div>
        </div>
        <?php include_once('include/footer.php');?>
    </div>
</div>
<?php include_once('include/scrolltotop.php');?>
<?php include_once('include/script.php');?>
</body>
</html>
