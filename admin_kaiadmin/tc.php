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
function generateTCNumber($conn) {
    // 1. Current academic session (e.g. 2025-26)
    $currentYear = date("Y");
    $nextYear = $currentYear + 1;
    $session = $currentYear . "-" . substr($nextYear, -2);

    // 2. Get the last CC number for this session
    $query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
    $row_session=mysqli_fetch_assoc($query_session);
    $session=$row_session['session'];
   $getLast = mysqli_query($conn, "SELECT tc_no FROM tc_request 
            ORDER BY tc_request_id DESC LIMIT 1");
    if ($getLast && mysqli_num_rows($getLast) > 0) {
        $lastRow = mysqli_fetch_assoc($getLast);
        $lastNo = intval(substr($lastRow['tc_no'], -4)); // last 4 digits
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
        $tc_number = generateTCNumber($conn);
      echo '<table class="table table-bordered">';
echo '<tr><td>1. Book No </td><td><input type="text" class="form-control" name="book_no" value=""></td></tr>';
echo '<tr><td>2. TC NO </td><td><input type="text" class="form-control" name="tc_no" value="'.$tc_number.'" readonly></td></tr>';
      echo '<tr><td>3. Admission Number</td><td><input type="text" class="form-control" name="admission_no" value="'.$row['admission_no'].'" '.(!empty($row['admission_no']) ? 'readonly' : '').'></td></tr>';
      echo '<tr><td>4. Name of Pupil</td><td><input type="text" class="form-control" name="student_name" value="'.$row['student_name'].'" '.(!empty($row['student_name']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>5. Father’s / Guardian’s Name</td><td><input type="text" class="form-control" name="father_name" value="'.$row['father_name'].'" '.(!empty($row['father_name']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>6. Mother’s Name</td><td><input type="text" class="form-control" name="mother_name" value="'.$row['mother_name'].'" '.(!empty($row['mother_name']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>7. Nationality</td><td><input type="text" class="form-control" name="nationality" value="Indian" readonly></td></tr>';
echo '<tr><td>8. Whether SC/ST</td><td><input type="text" class="form-control" name="caste" value="'.$row['caste'].'"></td></tr>';
echo '<tr><td>9. Date of first admission with class</td><td><input type="date" name="date_of_admission" class="form-control" value="'.(!empty($row['date_of_admission']) ? $row['date_of_admission'].' (Class '.$row['class'].')' : '').'" '.(!empty($row['date_of_admission']) ? 'readonly' : '').'></td></tr>';
echo '<tr>
        <td>10. Date of Birth</td>
        <td>
            <input type="text" class="form-control mb-2" name="dob" placeholder="DD-MM-YYYY" value="'.(!empty($row['dob']) ? date("d-m-Y", strtotime($row['dob'])) : '').'" readonly>
            <input type="text" class="form-control" name="dob_words" placeholder="Date of Birth in words" value="'.$dobWords.'" readonly>
        </td>
      </tr>';
echo '<tr><td>11. Class last studied</td><td><input type="text" class="form-control" name="last_class" value="'.(!empty($row['class']) ? $row['class'].' '.$row['section'] : '').'" '.(!empty($row['class']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>12. Annual exam result</td><td><input type="text" class="form-control" name="annual_exam_result" value="Pass" readonly></td></tr>';
echo '<tr><td>13. Whether failed</td><td><input type="text" class="form-control" name="whether_failed" value="" ></td></tr>';
echo '<tr><td>14. Subjects studied</td><td><input type="text" class="form-control" name="subjects_studied"></td></tr>';
echo '<tr><td>15. Qualified for promotion</td><td><input type="text" class="form-control" name="qualified_for_promotion" value="" ></td></tr>';
echo '<tr><td>16. Dues paid upto</td><td><input type="text" class="form-control" name="dues_paid_upto" value="March-2025" readonly></td></tr>';
echo '<tr><td>17. Fee concession</td><td><input type="text" class="form-control" name="fee_concession" value="NA" readonly></td></tr>';
echo '<tr><td>18. Total working days</td><td><input type="text" class="form-control" name="total_working_days" value="255" readonly></td></tr>';
echo '<tr><td>19. Days present</td><td><input type="text" class="form-control" name="days_present" value="240" readonly></td></tr>';
echo '<tr><td>20. NCC/Scout/Guide</td><td><input type="text" class="form-control" name="ncc_scout_guide" value="No" readonly></td></tr>';
echo '<tr><td>21. Games/Extra Curricular</td><td><input type="text" class="form-control" name="extra_curricular" value="No" readonly></td></tr>';
echo '<tr><td>22. General Conduct</td><td><input type="text" class="form-control" name="general_conduct"></td></tr>';
echo '<tr><td>23. Date of application for TC</td><td><input type="date" class="form-control" name="applied_on" value="'.(!empty($row['applied_on']) ? date("Y-m-d", strtotime($row['applied_on'])) : '').'" '.(!empty($row['applied_on']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>24. Date of issue of TC</td><td><input type="date" class="form-control" name="approved_on" value="'.(!empty($row['approved_on']) ? date("d-m-Y", strtotime($row['approved_on'])) : '').'" '.(!empty($row['approved_on']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>25. Reason for leaving</td><td><input type="text" class="form-control" name="reason" value="'.(!empty($row['reason']) ? $row['reason'] : '').'" '.(!empty($row['reason']) ? 'readonly' : '').'></td></tr>';
echo '<tr><td>26. Any other remarks</td><td><input type="text" class="form-control" name="remarks" value="'.(!empty($row['remarks']) ? $row['remarks'] : '').'" '.(!empty($row['remarks']) ? 'readonly' : '').'></td></tr>';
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
