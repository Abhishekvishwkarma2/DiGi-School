<?php
include_once('include/config.php'); // expects $conn as mysqli connection

// ====== Define months list (Apr to Mar) ======
$months_list = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];

// ====== Handle form submission ======
if (isset($_POST['save_fee'])) {
    $admission_no = mysqli_real_escape_string($conn, $_POST['admission_no']);
    $dues = !empty($_POST['dues']) ? floatval($_POST['dues']) : 0;
    $months = isset($_POST['months']) ? $_POST['months'] : [];

    if (!empty($admission_no) && !empty($months)) {
        $months_str = implode(",", $months);

        // Fetch student_id from master_student_details
        $student_sql = "SELECT student_id,class FROM master_student_details WHERE admission_no = '$admission_no' LIMIT 1";
        $res = mysqli_query($conn, $student_sql);
        $student_id = 0;
        if ($res && mysqli_num_rows($res) > 0) {
            $student = mysqli_fetch_assoc($res);
            $student_id = $student['student_id'];
            $class = $student['class'];
        }
        // Insert into fee_transactions
        $sql = "INSERT INTO fee_transactions 
                ( `student_id`, `admission_number`, `class`, `months_paid`, `transaction_date`, `dues`)
                VALUES 
                ('$student_id', '$admission_no', '$class', '$months_str', NOW(), '$dues')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Fee saved successfully!'); window.location.href='outstanding_dues.php?admission_no=$admission_no';</script>";
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Please enter admission no, dues and select months');</script>";
    }
}

// ====== Fetch paid months (to disable already paid months) ======
$paid_months = [];
if (!empty($_GET['admission_no'])) {
    $admission_no_for_paid = mysqli_real_escape_string($conn, $_GET['admission_no']);
    $paid_sql = "SELECT GROUP_CONCAT(months_paid) AS paid_months 
                 FROM fee_transactions 
                 WHERE admission_number = '$admission_no_for_paid'";
    $paid_res = mysqli_query($conn, $paid_sql);
    if ($paid_res && mysqli_num_rows($paid_res) > 0) {
        $paid_row = mysqli_fetch_assoc($paid_res);
        if (!empty($paid_row['paid_months'])) {
            $paid_months = array_unique(array_map('trim', explode(",", $paid_row['paid_months'])));
        }
    }
}
?>
<!DOCTYPE html>
<html>
<?php include_once('include/header.php'); ?>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    body { font-family: Arial; }
    table { border-collapse: collapse; width: 90%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background: #f4f4f4; }
    .form-box { background: #eef; padding: 15px; margin: 20px 0; width: 100%; }
</style>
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
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Outsatanding Dues
                            </h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
   <div class="row">
                            <div class="col-md-6">
                <div class="form-box">
                      <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                      <div class="mb-3">
                    <label class="form-label">Admission No:</label>
                    <input type="text" class="form-control" name="admission_no" 
                           value="<?= isset($_GET['admission_no']) ? htmlspecialchars($_GET['admission_no']) : '' ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Outstanding Dues:</label>
                    <input type="number" step="0.01" class="form-control" name="dues" placeholder="Enter Outstanding Dues" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Select Months</strong></label>
                    <div class="row">
                        <?php foreach ($months_list as $i => $month): 
                            $is_paid = in_array($month, $paid_months);
                        ?>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="months[]" value="<?= htmlspecialchars($month, ENT_QUOTES) ?>" 
                                       id="month_<?= $i ?>" 
                                       <?= $is_paid ? "checked disabled" : "" ?>>
                                <label class="form-check-label" for="month_<?= $i ?>">
                                    <?= htmlspecialchars($month) ?>
                                </label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" name="save_fee" class="btn btn-success">Save Fee</button>
                    </form>
                    
                </div>
 </div>
                            <div class="col-md-6">
                                 
    <div class="form-box">
        <h6 class="text-center">Student Search</h6>
        <input type="text" id="studentSearchInput" class="form-control mb-2" placeholder="Enter Student Name">
        <button type="button" id="searchStudentBtn" class="btn btn-primary btn-sm">Get</button>
        <div id="studentSearchResults" class="mt-3 table-responsive" style="max-height:300px;">
            <!-- Results will appear here -->
        </div>
    </div>
                            </div>
                        </div>
            
                    </div>
                    <!-- Blank Page -->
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
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- For Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
     $(document).ready(function() {
         $(document).on("change", ".month-check", function () {
    let monthsOrder = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];
    let month = $(this).val();  
    let index = monthsOrder.indexOf(month);

    if ($(this).is(":checked")) {
        // ✅ Always start from April and check continuously till selected month
        for (let i = 0; i <= index; i++) {
            let cb = $(".month-check[value='" + monthsOrder[i] + "']");
            if (!cb.prop("disabled")) { 
                cb.prop("checked", true);
            }
        }
    } else {
        // ✅ If user unchecks a month, uncheck all months after it
        for (let i = index; i < monthsOrder.length; i++) {
            let cb = $(".month-check[value='" + monthsOrder[i] + "']");
            if (!cb.prop("disabled")) {
                cb.prop("checked", false);
            }
        }
    }

    // ✅ Update selected text
    let selected = [];
    $(".month-check:checked:not(:disabled)").each(function () {
        selected.push($(this).val());
    });
    $("#monthRangeText").text(selected.length > 0 ? selected.join(", ") : "None");
});

        // Search student by name
$("#searchStudentBtn").on("click", function () {
    let keyword = $("#studentSearchInput").val().trim();
    if (keyword === "") {
        alert("Please enter a student name");
        return;
    }

    $.ajax({
        url: "ajax/search_students.php",
        type: "POST",
        data: { keyword: keyword },
        success: function (res) {
            $("#studentSearchResults").html(res);
        },
        error: function () {
            alert("Error while searching students.");
        }
    });
});
});
</script>
</body>
</html>
