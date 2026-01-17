<?php
    include_once('include/config.php');

    $msg="";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <style>
@media print {
  [class*="col-"] {
    flex: 0 0 100% !important;
    max-width: 100% !important;
  }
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
                                <h4 class="text-center mt-3">View Profile</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
               <?php 
                    $teacher_id=base64_decode($_GET['teacher_id']);
    $query=mysqli_query($conn,"SELECT * FROM `master_teacher` WHERE `teacher_id`='$teacher_id'");
    $row=mysqli_fetch_assoc($query);
              ?>                    
                                   
       <fieldset class="border p-3 mb-3">
            <legend>Personal Information</legend>
            <div class="row">
                                <div class="col-md-3">
                                     <img src="images/<?php echo !empty($row['photo']) ? $row['photo'] : 'img_avatar.png'; ?>" style="width:200px;"/>
          <input type="file" class="form-control" name="photo">
                                </div>
                <div class="col-md-3"><label>Teacher ID</label><input type="text" name="teacher_id" class="form-control" value="<?php echo $row['teacher_id']; ?>" readonly></div>
                                <div class="col-md-3"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>"></div>
                <div class="col-md-2">
          <label>Class</label><span class="text text-danger">*</span>
          <select class="form-control" name="class" required>
            <option value="<?php echo !empty($row['class']) ? $row['class'] : ''; ?>">
    <?php echo !empty($row['class']) ? $row['class'] : 'NA'; ?>
</option>
<option>-----------</option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_class` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['class']?>"><?php echo $row_class['class']?></option>
            <?php
              }
            ?>
          </select>
        </div>
        <div class="col-md-2">
          <label>Section</label>
          <select class="form-control" name="section">
             <option value="<?php echo !empty($row['section']) ? $row['section'] : ''; ?>">
    <?php echo !empty($row['section']) ? $row['section'] : 'NA'; ?>
</option>
<option>-----------</option>
            <?php
              $query_class=mysqli_query($conn,"SELECT * FROM `master_section` WHERE 1");
              while($row_class=mysqli_fetch_assoc($query_class)){
            ?>
            <option value="<?php echo $row_class['section']?>"><?php echo $row_class['section']?></option>
            <?php
              }
            ?>
          </select>
        </div>
                <div class="col-md-3"><label>Gender</label>
                    <select name="gender" class="form-control">
                         <option value="<?php echo !empty($row['gender']) ? $row['gender'] : ''; ?>">
    <?php echo !empty($row['gender']) ? $row['gender'] : 'NA'; ?>
</option>
<option>-----------</option>
                        <option>Male</option><option>Female</option><option>Other</option>
                    </select>
                </div>
                <div class="col-md-3"><label>DOB</label><input type="date" name="dob" class="form-control" value="<?php echo $row['dob']?>"></div>
                <div class="col-md-3"><label>Blood Group</label><input type="text" name="blood_group" class="form-control" value="<?php echo $row['blood_group']?>"></div>

                <div class="col-md-4"><label>Mobile</label><input type="text" name="mobile" class="form-control" value="<?php echo $row['mobile']?>"></div>
                <div class="col-md-4"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo $row['email']?>" required></div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6"><label>Present Address</label><textarea name="address_present" class="form-control"><?php echo $row['address_present']?></textarea></div>
                <div class="col-md-6"><label>Permanent Address</label><textarea name="address_permanent" class="form-control"><?php echo $row['address_permanent']?></textarea></div>
                <div class="col-md-4"><label>Emergency Contact</label><input type="text" name="emergency_contact" class="form-control" value="<?php echo $row['emergency_contact']?>"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Professional Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Date of Joining</label><input type="date" name="date_of_joining" class="form-control" value="<?php echo $row['date_of_joining']?>"></div>
                <div class="col-md-3"><label>Department</label><input type="text" name="department" class="form-control" value="<?php echo $row['department']?>"></div>
                <div class="col-md-3"><label>Designation</label><input type="text" name="designation" class="form-control" value="<?php echo $row['designation']?>"></div>
                <div class="col-md-3"><label>Subject Specialization</label><input type="text" name="subject_specialization" class="form-control" value="<?php echo $row['subject_specialization']?>"></div>
                <div class="col-md-3"><label>Qualification</label><input type="text" name="qualification" class="form-control" value="<?php echo $row['qualification']?>"></div>
                <div class="col-md-3"><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control" value="<?php echo $row['experience_years']?>"></div>
                <div class="col-md-3"><label>Previous School</label><input type="text" name="previous_school" class="form-control" value="<?php echo $row['previous_school']?>"></div>
                
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Bank Details</legend>
            <div class="row">
                <div class="col-md-3"><label>Bank Name</label><input type="text" name="bank_name" class="form-control" value="<?php echo $row['bank_name']?>"></div>
                <div class="col-md-3"><label>Account Number</label><input type="text" name="account_number" class="form-control" value="<?php echo $row['account_number']?>"></div>
                <div class="col-md-3"><label>IFSC Code</label><input type="text" name="ifsc_code" class="form-control" value="<?php echo $row['ifsc_code']?>"></div>
                <div class="col-md-3"><label>PAN Number</label><input type="text" name="pan_number" class="form-control" value="<?php echo $row['pan_number']?>"></div>
                <div class="col-md-3"><label>Aadhaar Number</label><input type="text" name="aadhaar_number" class="form-control" value="<?php echo $row['aadhaar_number']?>"></div>
            </div>
        </fieldset>

        <fieldset class="border p-3 mb-3">
            <legend>Login Credentials</legend>
            <div class="row">
                <div class="col-md-4"><label>Username</label><input type="text" name="username" class="form-control" value="<?php echo $row['previous_school']?>" ></div>

                <div class="col-md-4"><label>Role</label>
                    <select name="role" class="form-control">
                                    <option value="<?php echo !empty($row['role']) ? $row['role'] : ''; ?>">
    <?php echo !empty($row['role']) ? $row['role'] : 'NA'; ?>
</option>
<option>-----------</option>
                        <option value="Teacher">Teacher</option>
                        <option value="HOD">HOD</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-3">
                    
                <label>Resume</label>
                  <input type="file" name="resume" class="form-control">

    <?php if (!empty($row['resume'])) { ?>
        <a href="images/<?php echo $row['resume']; ?>" 
           target="_blank" 
           class="btn btn-sm btn-info mt-2">
           Resume
        </a>
    <?php } ?>
            </div>
            </div>
        </fieldset>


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
             // All inputs readonly
    $("input").attr("readonly", true);

    // All textareas readonly
    $("textarea").attr("readonly", true);

    // Disable selects
    $("select").attr("disabled", true);

    // Disable file inputs
    $("input[type='file']").attr("disabled", true);

    // Disable submit button
    $("button[type='submit']").attr("disabled", true);
        });

function printDiv(divId) {
    var divContents = document.getElementById(divId).innerHTML;
    var printWindow = window.open('', '', 'height=800,width=1000');
    printWindow.document.write('<html><head><title>Print Profile</title>');
    printWindow.document.write('<style>');
    printWindow.document.write(`
        body { font-family: Arial, sans-serif; margin:20px; }
        table { border-collapse: collapse; width:100%; }
        table, th, td { border:1px solid #000; padding:8px; }
        h3 { text-align:center; }
        img { max-width:150px; margin:10px; }
    `);
    printWindow.document.write('</style></head><body>');
    printWindow.document.write(divContents);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}
</script>
  

</body>

</html>