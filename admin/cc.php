<?php
include('include/config.php');
function numberToWords($num) {
    $ones = [
        0 => "zero", 1 => "one", 2 => "two", 3 => "three", 4 => "four",
        5 => "five", 6 => "six", 7 => "seven", 8 => "eight", 9 => "nine",
        10 => "ten", 11 => "eleven", 12 => "twelve", 13 => "thirteen", 
        14 => "fourteen", 15 => "fifteen", 16 => "sixteen",
        17 => "seventeen", 18 => "eighteen", 19 => "nineteen"
    ];
    $tens = [
        20 => "twenty", 30 => "thirty", 40 => "forty", 50 => "fifty",
        60 => "sixty", 70 => "seventy", 80 => "eighty", 90 => "ninety"
    ];

    if ($num < 20) return $ones[$num];
    elseif ($num < 100) {
        return $tens[floor($num / 10) * 10] . (($num % 10) ? "-" . $ones[$num % 10] : "");
    } elseif ($num < 1000) {
        return $ones[floor($num / 100)] . " hundred" . (($num % 100) ? " " . numberToWords($num % 100) : "");
    } elseif ($num < 1000000) {
        return numberToWords(floor($num / 1000)) . " thousand" . (($num % 1000) ? " " . numberToWords($num % 1000) : "");
    }
    return $num;
}

function dateToWords($date) {
    if (empty($date)) return '';

    $timestamp = strtotime($date);
    if (!$timestamp) return '';

    $day = date('j', $timestamp);
    $month = date('F', $timestamp);
    $year = date('Y', $timestamp);

    return ucfirst(numberToWords($day)) . " " . $month . " " . ucfirst(numberToWords($year));
}
function generateCCNumber($conn) {
    // 1. Current academic session (e.g. 2025-26)
    $currentYear = date("Y");
    $nextYear = $currentYear + 1;
    $session = $currentYear . "-" . substr($nextYear, -2);

    // 2. Get the last CC number for this session
    $query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
    $row_session=mysqli_fetch_assoc($query_session);
    $session=$row_session['session'];
   $getLast = mysqli_query($conn, "SELECT cc_no FROM cc 
            ORDER BY cc_request_id DESC LIMIT 1");
    if ($getLast && mysqli_num_rows($getLast) > 0) {
        $lastRow = mysqli_fetch_assoc($getLast);
        $lastNo = intval(substr($lastRow['cc_no'], -4)); // last 4 digits
        $nextNo = str_pad($lastNo + 1, 4, "0", STR_PAD_LEFT);
    } else {
        $nextNo = "0001";
    }
    $newCC = "CC/" . $session . "/" . $nextNo;
    return $newCC;
}

if(isset($_POST['admission_no'])){
    $admission_no = mysqli_real_escape_string($conn, $_POST['admission_no']);

    $sql = "SELECT * FROM master_student_details WHERE admission_no = '$admission_no' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
$dobWords = dateToWords($row['dob']);
        // Use input fields with readonly
        $cc_number = generateCCNumber($conn);
      echo '<table class="table table-bordered">';
       echo '<tr><td>1. CC Number </td><td><input type="text" class="form-control" name="school_code" value="'.$cc_number.'" readonly></td></tr>';
      echo '<tr><td>2. School Code </td><td><input type="text" class="form-control" name="school_code" value="66366" readonly></td></tr>';
                echo '<tr><td>3. Admission No.</td><td><input type="text" class="form-control" name="admission_no" value="'.$row['admission_no'].'" '.(!empty($row['admission_no']) ? 'readonly' : '').'></td></tr>';
                echo '<tr><td>4. Student Name</td><td><input type="text" class="form-control" name="student_name" value="'.$row['student_name'].'" '.(!empty($row['student_name']) ? 'readonly' : '').'></td></tr>';
                echo '<tr><td>5. Father’s Name</td><td><input type="text" class="form-control" name="father_name" value="'.$row['father_name'].'" '.(!empty($row['father_name']) ? 'readonly' : '').'></td></tr>';
                echo '<tr><td>6. Studying From</td><td><input type="date" class="form-control mb-2" name="from_date" required> To <input type="date" class="form-control" name="to_date" required></td></tr>';
                echo '<tr><td>7. Class</td><td><input type="text" class="form-control" name="class" value="'.$row['class'].'" '.(!empty($row['class']) ? 'readonly' : '').'></td></tr>';
                echo '<tr><td>8. Examination</td><td><input type="text" class="form-control" name="exam"></td></tr>';
                echo '<tr><td>9. Division</td><td><input type="text" class="form-control" name="division"></td></tr>';
                echo '<tr><td>10. Character</td><td><input type="text" class="form-control" name="character" value="Good" required></td></tr>';
                echo '<tr><td>11. Date of issue of TC</td><td><input type="date" class="form-control" name="issue_date" value="'.(!empty($row['approved_on']) ? date("d-m-Y", strtotime($row['approved_on'])) : '').'" '.(!empty($row['approved_on']) ? 'readonly' : '').'></td></tr>';
                 echo '<tr><td>12. Remarks</td><td><textarea class="form-control" name="remarks"></textarea></td></tr>';
echo '</table>';
         

    } else {
        echo "<div class='alert alert-danger'>No record found for Admission No: $admission_no</div>";
    }
    exit;
}
// Handle Save (form submit)
if (isset($_POST['save'])) {

    $admission_no          = $_POST['admission_no'];
    $student_name          = $_POST['student_name'];
    $father_name           = $_POST['father_name'];
    $nationality           = $_POST['nationality'];
    $caste                 = $_POST['caste'];
    $date_of_admission     = $_POST['date_of_admission'];
    $admission_class       = $_POST['admission_class'];
    $dob                   = $_POST['dob'];
    $last_class            = $_POST['last_class'];
    $annual_exam_result    = $_POST['annual_exam_result'];
    $whether_failed        = $_POST['whether_failed'];
    $subjects_studied      = $_POST['subjects_studied'];
    $qualified_for_promotion = $_POST['qualified_for_promotion'];
    $dues_paid_upto        = $_POST['dues_paid_upto'];
    $fee_concession        = $_POST['fee_concession'];
    $total_working_days    = $_POST['total_working_days'];
    $days_present          = $_POST['days_present'];
    $ncc_scout_guide       = $_POST['ncc_scout_guide'];
    $extra_curricular      = $_POST['extra_curricular'];
    $general_conduct       = $_POST['general_conduct'];
    $reason                = $_POST['reason'];
    $remarks               = $_POST['remarks'];
    $status                = "pending";

    $sql = "INSERT INTO tc_request 
    (admission_no, student_name, father_name, nationality, caste, date_of_admission, admission_class, dob, last_class, annual_exam_result, whether_failed, subjects_studied, qualified_for_promotion, dues_paid_upto, fee_concession, total_working_days, days_present, ncc_scout_guide, extra_curricular, general_conduct, reason, remarks, status, applied_on) 
    VALUES 
    ('$admission_no','$student_name','$father_name','$nationality','$caste','$date_of_admission','$admission_class','$dob','$last_class','$annual_exam_result','$whether_failed','$subjects_studied','$qualified_for_promotion','$dues_paid_upto','$fee_concession','$total_working_days','$days_present','$ncc_scout_guide','$extra_curricular','$general_conduct','$reason','$remarks','$status',NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ TC Request submitted successfully!'); window.location='tc.php';</script>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
