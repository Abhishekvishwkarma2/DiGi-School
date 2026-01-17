<?php
    include_once('include/config.php');

   $msg = "";
   // === Generate Voucher Number ===

// Step 1: Find financial year (April - March)
// $month = date('m');
// $year = date('Y');
// if ($month >= 4) {
//     $fin_year = $year . '-' . ($year + 1);
// } else {
//     $fin_year = ($year - 1) . '-' . $year;
// }
// echo $fin_year;
$query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
$row_session=mysqli_fetch_assoc($query_session);
$fin_year=$row_session['session'];
// Step 2: Get last voucher number for this financial year
$sql = "SELECT voucher_no FROM payment_voucher 
        WHERE session_year='$fin_year' 
        ORDER BY voucher_id DESC LIMIT 1";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);

    // Extract last 4 digits
    preg_match('/(\d{4})$/', $row['voucher_no'], $matches);
    $last_no = isset($matches[1]) ? (int)$matches[1] : 0;

    $next_no = str_pad($last_no + 1, 4, '0', STR_PAD_LEFT);
} else {
    $next_no = "0001";
}

// Step 3: Build new voucher number
$voucher_no = $fin_year . "/" . $next_no;
if (isset($_POST['register'])) {
  $account_head = $_POST['account_head'];  
  $voucher_no = $_POST['voucher_no'];
    $voucher_date = $_POST['voucher_date'];
    $session_year = $_POST['session_year'];
    $payment_mode = $_POST['payment_mode'];

    $payee_name = $_POST['payee_name'];
    $payee_contact = $_POST['payee_contact'];
    $payment_reason = $_POST['payment_reason'];

    $bank_name = $_POST['bank_name'];
    $branch_name = $_POST['branch_name'];
    $account_ifsc = $_POST['account_ifsc'];
    $transaction_id = $_POST['transaction_id'];
    $transaction_date = $_POST['transaction_date'];

    $particulars = $_POST['particulars'];
    $amounts = $_POST['amounts'];
   
    $prepared_by = $_POST['prepared_by'];
    $approved_by = $_POST['approved_by'];
    $received_by = $_POST['received_by'];
    $remarks = $_POST['remarks'];

    $gst_details = $_POST['gst_details'];
    $supporting_doc = $_POST['supporting_doc'];
    $narration = $_POST['narration'];

    $sql = "INSERT INTO payment_voucher (
                voucher_no, voucher_date, session_year, payment_mode,
                payee_name, payee_contact, payment_reason,
                bank_name, branch_name, account_ifsc, transaction_id, transaction_date,
                particulars, amounts, total_amount, net_amount,
                prepared_by, approved_by, received_by, remarks,
                gst_details, supporting_doc, narration,account_head
            ) VALUES (
                '$voucher_no', '$voucher_date', '$session_year', '$payment_mode',
                '$payee_name', '$payee_contact', '$payment_reason',
                '$bank_name', '$branch_name', '$account_ifsc', '$transaction_id', '$transaction_date',
                '$particulars', '$amounts','$amounts','$amounts',
                '$prepared_by', '$approved_by', '$received_by', '$remarks',
                '$gst_details', '$supporting_doc', '$narration','$account_head'
            )";

    // ✅ 3. Execute query and check result
   if (mysqli_query($conn, $sql)) {
    $last_id = mysqli_insert_id($conn); // get auto id
    header("Location: payment_voucher_print.php?id=" . $last_id);
    exit();
} else {
    $msg = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
}

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
 
    <?php include_once('include/header.php'); ?>
       <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
     <style>
     .ui-autocomplete {
    z-index: 9999 !important;
    background: #fff;
    border: 1px solid #ccc;
    max-height: 200px;
    overflow-y: auto;
}
</style>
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
                                <h4 class="text-center mt-3">Payment Voucher</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
    <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Voucher Information</legend>
      <div class="form-row">
        <div class="form-group col-md-3">
          <label>Account Head</label>
          <select class="form-control" name="account_head">
            <option label="Select Account Head"></option>
          <?php
            $quey_account_head=mysqli_query($conn,"SELECT * FROM `master_account_head` WHERE `type`='Payment'");
            while($row_account_head=mysqli_fetch_assoc($quey_account_head)){
          ?>
          <option value="<?php echo $row_account_head['account_head']; ?>"><?php echo $row_account_head['account_head']; ?></option>
          <?php
            }
          ?>
          </select>
        </div>
        <div class="form-group col-md-3">
          <label>Voucher No.</label>
          <input type="text" class="form-control" name="voucher_no" value="<?php echo $voucher_no; ?>" readonly>
        </div>
        <div class="form-group col-md-3">
          <label>Voucher Date</label>
          <input type="date" class="form-control" name="voucher_date" required>
        </div>
        <div class="form-group col-md-3">
          <label>Session / Financial Year</label>
          <select class="form-control" name="session_year" required>
            <option value="">Select</option>
            <?php
              $query_session=mysqli_query($conn,"SELECT `session` FROM `master_company_info` WHERE `company_id`=1");
              while($row_session=mysqli_fetch_assoc($query_session)){
            ?>
            <option value="<?php echo $row_session['session']; ?>"><?php echo $row_session['session']; ?></option>
            <?php
              }
            ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Payment Mode</label>
        <select class="form-control" name="payment_mode" required>
          <option value="">Select</option>
          <option value="Cash">Cash</option>
          <option value="Bank">Bank</option>
        </select>
      </div>
  </fieldset>
      <!-- 2. Payee Details -->
           <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Payee Details</legend>
      <div class="form-group">
        <label>Payee Name</label>
        <input type="text" class="form-control" name="payee_name" required>
      </div>
      <div class="form-group">
        <label>Payee Address / Contact No.</label>
        <input type="text" class="form-control" name="payee_contact">
      </div>
      <div class="form-group">
        <label>Payment Purpose / Reason</label>
        <textarea class="form-control" name="payment_reason"></textarea>
      </div>
  </fieldset>
      <!-- 3. Bank / Transaction Details -->
           <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Bank / Transaction Details (if not Cash)</legend>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Bank Name</label>
          <input type="text" class="form-control" name="bank_name">
        </div>
        <div class="form-group col-md-6">
          <label>Branch Name</label>
          <input type="text" class="form-control" name="branch_name">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Account No. / IFSC</label>
          <input type="text" class="form-control" name="account_ifsc">
        </div>
        <div class="form-group col-md-6">
          <label>Cheque No. / UTR / Transaction ID</label>
          <input type="text" class="form-control" name="transaction_id">
        </div>
      </div>
      <div class="form-group">
        <label>Cheque / Transaction Date</label>
        <input type="date" class="form-control" name="transaction_date">
      </div>
  </fieldset>
      <!-- 4. Payment Details -->
              <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Payment Details</legend>
      <div id="particularsSection">
        <div class="form-row mb-2">
          <div class="col-md-8">
            <input type="text" class="form-control" name="particulars" placeholder="Particulars">
          </div>
          <div class="col-md-4">
            <input type="number" class="form-control" name="amounts" placeholder="Amount Paid">
          </div>
        </div>
      </div>
    
  </fieldset>
      <!-- 5. Authorization & Acknowledgement -->
                     <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Authorization & Acknowledgement</legend>
      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Prepared By</label>
          <input type="text" class="form-control" name="prepared_by" value="<?php echo $_SESSION['username']; ?>">
        </div>
        <div class="form-group col-md-4">
          <label>Approved By</label>
          <input type="text" class="form-control" name="approved_by">
        </div>
        <div class="form-group col-md-4">
          <label>Received By</label>
          <input type="text" class="form-control" name="received_by">
        </div>
      </div>
      <div class="form-group">
        <label>Remarks / Notes</label>
        <textarea class="form-control" name="remarks"></textarea>
      </div>
  </fieldset>
      <!-- Optional Enhancements -->
                            <fieldset class="border p-3 mb-3">
      <legend class="w-auto px-2">Optional</legend>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>GST / Tax Details</label>
          <input type="text" class="form-control" name="gst_details">
        </div>
        <div class="form-group col-md-6">
          <label>Supporting Document No.</label>
          <input type="text" class="form-control" name="supporting_doc">
        </div>
      </div>
      <div class="form-group">
        <label>Narration</label>
        <textarea class="form-control" name="narration"></textarea>
      </div>
  </fieldset>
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
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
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

     $("#payee_name").autocomplete({
        source: "ajax/get_payees.php",
        minLength: 2,
        select: function (event, ui) {
            // Autofill address & contact on select
            $("#payee_address").val(ui.item.address);
            $("#payee_contact").val(ui.item.contact);
        }
    });
        });
               
    </script>

</body>

</html>