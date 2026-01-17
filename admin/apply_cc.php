<?php
include_once('include/config.php');

// ========== Fetch student ==========
if (isset($_POST['action']) && $_POST['action'] == 'get_student') {
    $admission_no = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $sql = "SELECT * FROM master_student_details WHERE admission_number = '$admission_no' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode(['success'=>true,'row'=>$row]);
    } else {
        echo json_encode(['success'=>false,'message'=>'No student found']);
    }
    exit;
}

// ========== Save TC Request ==========
if (isset($_POST['action']) && $_POST['action'] == 'save_tc') {
       $cc_no         = mysqli_real_escape_string($conn, $_POST['cc_no'] ?? '');
    $admission_no  = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $student_name  = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name   = mysqli_real_escape_string($conn, $_POST['father_name']);
    $studying_from = mysqli_real_escape_string($conn, $_POST['studying_from']);
    $studying_to   = mysqli_real_escape_string($conn, $_POST['studying_to']);
    $class         = mysqli_real_escape_string($conn, $_POST['class']);
    $examination   = mysqli_real_escape_string($conn, $_POST['examination']);
    $division      = mysqli_real_escape_string($conn, $_POST['division']);
    $character     = mysqli_real_escape_string($conn, $_POST['character']);
    $issue_date    = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $remarks       = mysqli_real_escape_string($conn, $_POST['remarks']);
    $applied_on    = date("Y-m-d H:i:s");
    $approved_on   = NULL;
    $approved_by   = $_SESSION['username'] ?? 'system';
    $status="approved";
    $sql = "INSERT INTO cc 
    (cc_no, admission_no, student_name, father_name, studying_from, studying_to, class, examination, division, character, issue_date, remarks, status, applied_on, approved_on, approved_by) 
    VALUES 
    ('$cc_no','$admission_no','$student_name','$father_name','$studying_from','$studying_to','$class','$examination','$division','$character','$issue_date','$remarks','$status','$applied_on','$approved_on','$approved_by')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success'=>true, 'message'=>"✅ TC Request submitted successfully!"]);
    } else {
        echo json_encode(['success'=>false, 'message'=>"❌ Error: " . mysqli_error($conn)]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <h4 class="text-center mt-3">Generate Character Certificate</h4>
                    </div>
                    <div class="card-body">
                       <div class="mb-3 row">
    <label class="col-sm-2 col-form-label">Admission No</label>
    <div class="col-sm-4">
        <input type="text" id="admission_no" class="form-control">
    </div>
    <div class="col-sm-2">
        <button id="getStudent" class="btn btn-primary">Get</button>
    </div>
</div>

<form id="tcForm">
    <div id="studentDetails"></div>
    <div class="mt-3">
        <button type="button" id="saveTC" class="btn btn-success">Save Character Certifcate</button>
    </div>
</form>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once('include/footer.php');?>
    </div>
</div>
<?php include_once('include/scrolltotop.php');?>
<?php include_once('include/script.php');?>

<script>
    $('#saveTC').hide();
$(document).on("click", "#getStudent", function(){
    let admission_no = $("#admission_no").val();
    if(admission_no == ""){
        alert("Enter Admission No");
        return;
    }
    $.post("cc.php", { admission_no: admission_no }, function(data){
        $("#studentDetails").html(data);
            $('#saveTC').show();
    });
});

$(document).on("click", "#saveTC", function(){
    // Serialize the form data
    var formData = $("#tcForm").serialize();
    console.log(formData);
    $.ajax({
        url: "ajax/save_cc.php",
        type: "POST",
        data: $("#tcForm").serialize(),
        success: function(response){
            console.log(response);
            if(response.trim() === "success"){
                alert("CC Saved Successfully!");
                location.reload(); // 🔄 reloads the page after clicking OK
            } else {
               alert("Error: " + response);
               // console.log(response);
            }
        }
    });
});

</script>
</body>
</html>
