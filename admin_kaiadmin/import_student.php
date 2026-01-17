<?php
require '../vendor/autoload.php';
include_once("include/config.php");
$msg="";
use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['upload'])) {
    $file = $_FILES['excel_file']['tmp_name'];

    if ($file) {
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Skip header row (first row)
        foreach ($rows as $index => $row) {
            if ($index == 0) continue;

    $admission_no        = mysqli_real_escape_string($conn, $row[0]);
$student_name        = mysqli_real_escape_string($conn, $row[1]);
$class               = mysqli_real_escape_string($conn, $row[2]);
$section             = mysqli_real_escape_string($conn, $row[3]);
$roll_no             = mysqli_real_escape_string($conn, $row[4]);
$route               = mysqli_real_escape_string($conn, $row[5]);
$bus_no              = mysqli_real_escape_string($conn, $row[6]);
$caste               = mysqli_real_escape_string($conn, $row[7]);
$category            = mysqli_real_escape_string($conn, $row[8]);
$house               = mysqli_real_escape_string($conn, $row[9]);
$address             = mysqli_real_escape_string($conn, $row[10]);
$state               = mysqli_real_escape_string($conn, $row[11]);
$city                = mysqli_real_escape_string($conn, $row[12]);
$pincode             = mysqli_real_escape_string($conn, $row[13]);
$contact_no          = mysqli_real_escape_string($conn, $row[14]);
$email               = mysqli_real_escape_string($conn, $row[15]);
$dob                 = mysqli_real_escape_string($conn, $row[16]);
$gender              = mysqli_real_escape_string($conn, $row[17]);

$father_name         = mysqli_real_escape_string($conn, $row[18]);
$f_contact_no        = mysqli_real_escape_string($conn, $row[19]);
$f_qualification     = mysqli_real_escape_string($conn, $row[20]);
$f_occupation        = mysqli_real_escape_string($conn, $row[21]);
$f_dob               = mysqli_real_escape_string($conn, $row[22]);

$mother_name         = mysqli_real_escape_string($conn, $row[23]);
$m_contact_no        = mysqli_real_escape_string($conn, $row[24]);
$m_qualification     = mysqli_real_escape_string($conn, $row[25]);
$m_occupation        = mysqli_real_escape_string($conn, $row[26]);
$m_dob               = mysqli_real_escape_string($conn, $row[27]);

$parent_wedding_date = mysqli_real_escape_string($conn, $row[28]);
$student_photo       = mysqli_real_escape_string($conn, $row[29]);
$father_photo        = mysqli_real_escape_string($conn, $row[30]);
$mother_photo        = mysqli_real_escape_string($conn, $row[31]);

$last_school_name    = mysqli_real_escape_string($conn, $row[32]);
$last_exam_given     = mysqli_real_escape_string($conn, $row[33]);
$year                = mysqli_real_escape_string($conn, $row[34]);
$marks               = mysqli_real_escape_string($conn, $row[35]);
$board_university    = mysqli_real_escape_string($conn, $row[36]);

$tc                  = mysqli_real_escape_string($conn, $row[37]);
$cc                  = mysqli_real_escape_string($conn, $row[38]);
$report              = mysqli_real_escape_string($conn, $row[39]);
$dob_certificate     = mysqli_real_escape_string($conn, $row[40]);
$affidevit           = mysqli_real_escape_string($conn, $row[41]);
$remarks             = mysqli_real_escape_string($conn, $row[42]);
$status              = mysqli_real_escape_string($conn, $row[43]);

$blood_group         = mysqli_real_escape_string($conn, $row[44]);
$vision_left         = mysqli_real_escape_string($conn, $row[45]);
$vision_right        = mysqli_real_escape_string($conn, $row[46]);
$height              = mysqli_real_escape_string($conn, $row[47]);
$weight              = mysqli_real_escape_string($conn, $row[48]);
$dental_hygiene      = mysqli_real_escape_string($conn, $row[49]);

$hostel_room_no      = mysqli_real_escape_string($conn, $row[50]);
$bed_no              = mysqli_real_escape_string($conn, $row[51]);
$scholarship_no      = mysqli_real_escape_string($conn, $row[52]);
$admission_form_no   = mysqli_real_escape_string($conn, $row[53]);
$date_of_admission   = mysqli_real_escape_string($conn, $row[54]);
$ledger_balance      = mysqli_real_escape_string($conn, $row[55]);

$aadhar              = mysqli_real_escape_string($conn, $row[56]);
$biometric_rfid_no   = mysqli_real_escape_string($conn, $row[57]);
$child_unique_id     = mysqli_real_escape_string($conn, $row[58]);
$gr_no               = mysqli_real_escape_string($conn, $row[59]);
$family              = mysqli_real_escape_string($conn, $row[60]);
$status_in_school    = mysqli_real_escape_string($conn, $row[61]);
$discontinue_date    = mysqli_real_escape_string($conn, $row[62]);
$adm_cate            = mysqli_real_escape_string($conn, $row[63]);
$route_id            = mysqli_real_escape_string($conn, $row[64]);
$password           = mysqli_real_escape_string($conn, $row[65]);
$session           = mysqli_real_escape_string($conn, $row[66]);


            $query = "INSERT INTO master_student_details (admission_no, student_name, class, section, roll_no, route, bus_no, caste, category, house, address, state, city, pincode, contact_no, email, dob, gender,
                father_name, f_contact_no, f_qualification, f_occupation, f_dob,
                mother_name, m_contact_no, m_qualification, m_occupation, m_dob,
                parent_wedding_date, student_photo, father_photo, mother_photo,
                last_school_name, last_exam_given, year, marks, board_university,
                tc, cc, report, dob_certificate, affidevit, remarks, status,
                blood_group, vision_left, vision_right, height, weight, dental_hygiene,
                hostel_room_no, bed_no, scholarship_no, admission_form_no, date_of_admission, ledger_balance,
                aadhar, biometric_rfid_no, child_unique_id, gr_no, family, status_in_school, discontinue_date, adm_cate,route_id,password,session
            ) VALUES (
                '$admission_no','$student_name','$class','$section','$roll_no','$route','$bus_no','$caste','$category','$house','$address','$state','$city','$pincode','$contact_no','$email','$dob','$gender',
                '$father_name','$f_contact_no','$f_qualification','$f_occupation','$f_dob',
                '$mother_name','$m_contact_no','$m_qualification','$m_occupation','$m_dob',
                '$parent_wedding_date','$student_photo','$father_photo','$mother_photo',
                '$last_school_name','$last_exam_given','$year','$marks','$board_university',
                '$tc','$cc','$report','$dob_certificate','$affidevit','$remarks','$status',
                '$blood_group','$vision_left','$vision_right','$height','$weight','$dental_hygiene',
                '$hostel_room_no','$bed_no','$scholarship_no','$admission_form_no','$date_of_admission','$ledger_balance',
                '$aadhar','$biometric_rfid_no','$child_unique_id','$gr_no','$family','$status_in_school','$discontinue_date','$adm_cate','$route_id','$password','$session'
            )";

            mysqli_query($conn, $query);
        }

        echo "Excel data imported successfully!";
    } else {
        echo "Please upload a valid file!";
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
                                <h4 class="text-center mt-3">Import Student</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                <input type="file" name="excel_file" accept=".xlsx,.xls">
    <button type="submit" name="upload">Upload</button>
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