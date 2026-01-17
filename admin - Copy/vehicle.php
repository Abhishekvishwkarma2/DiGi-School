<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $vehicle_no = mysqli_real_escape_string($conn, $_POST['vehicle_no']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $insurance_date = mysqli_real_escape_string($conn, $_POST['insurance_date']);
    $driver_name = mysqli_real_escape_string($conn, $_POST['driver_name']);
    $driver_mobile = mysqli_real_escape_string($conn, $_POST['driver_mobile']);
    $licence_no = mysqli_real_escape_string($conn, $_POST['licence_no']);
    $licence_renew_date = mysqli_real_escape_string($conn, $_POST['licence_renew_date']);
    $conductor_name = mysqli_real_escape_string($conn, $_POST['conductor_name']);
    $conductor_mobile = mysqli_real_escape_string($conn, $_POST['conductor_mobile']);
    $vehicle_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $sql = "INSERT INTO `master_vehicle`( `vehicle_no`, `registration_no`, `insurance_due_date`, `driver_name`, `driver_mobile`, `licence_no`, `licence_renew_date`, `conductor_name`, `conductor_mobile`, `type`) VALUES ('$vehicle_no','$reg_no','$insurance_date','$driver_name','$driver_mobile','$licence_no','$licence_renew_date','$conductor_name','$conductor_mobile','$vehicle_type')";
    $query=mysqli_query($conn,$sql);
     if ($query) {
        $msg='<div class="alert alert-success">Vehicle Added Successfully! </div>';
    } else {
        $msg='<div class="alert alert-success">Vehicle Not Added </div>';
    }
}
if (isset($_POST['update'])) {
    $vehicle_id = mysqli_real_escape_string($conn, $_POST['update_vehicle_id']);
    $vehicle_no = mysqli_real_escape_string($conn, $_POST['update_vehicle_no']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['update_reg_no']);
    $insurance_date = mysqli_real_escape_string($conn, $_POST['update_insurance_date']);
    $driver_name = mysqli_real_escape_string($conn, $_POST['update_driver_name']);
    $driver_mobile = mysqli_real_escape_string($conn, $_POST['update_driver_mobile']);
    $licence_no = mysqli_real_escape_string($conn, $_POST['update_licence_no']);
    $licence_renew_date = mysqli_real_escape_string($conn, $_POST['update_licence_renew_date']);
    $conductor_name = mysqli_real_escape_string($conn, $_POST['update_conductor_name']);
    $conductor_mobile = mysqli_real_escape_string($conn, $_POST['update_conductor_mobile']);
    $vehicle_type = mysqli_real_escape_string($conn, $_POST['update_vehicle_type']);
    $updated_at = date('Y-m-d h:i:s');

    $sql = "UPDATE `master_vehicle` SET `vehicle_no`='$vehicle_no',`registration_no`='$reg_no',`insurance_due_date`='$insurance_date',`driver_name`='$driver_name',`driver_mobile`='$driver_mobile',`licence_no`='$licence_no',`licence_renew_date`='$licence_renew_date',`conductor_name`='$conductor_name',`conductor_mobile`='$conductor_mobile',`type`='$vehicle_type' WHERE `vehicle_id`='$vehicle_id'";
    $query=mysqli_query($conn,$sql);

    if ($query) {
        $msg='<div class="alert alert-success">Vehicle Updated Successfully! </div>';
    } else {
        $msg='<div class="alert alert-success">Vehicle Not updated </div>';
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- Required for modal to work -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-responsive {
            max-height: 500px; /* Set height as per your requirement */
            overflow-y: auto;
            overflow-x: auto;
        }

    #salaryTable thead th {
        position: sticky;
        top: 0;
        background-color: #fff; /* or use #f8f9fc for SB Admin style */
        z-index: 10;
        border-bottom: 1px solid #ddd;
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
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Manage Vehicle</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12"><!-- Add Class Button -->
<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add Vehicle
</button>
                                        <!-- <a href="import.php" name="imaport" class="btn btn-primary mt-1 float-right"><i class="fas fa-file-import"></i> Import as Excel </a> -->
                                        <!-- <a href="resources/export.xlsx" name="imaport" class="btn btn-primary mt-1 float-right" download><i class="fas fa-file-import"></i> Export as Excel </a> -->
                                    </div>
                                </div>
        
                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Vehicle Reg. No</th>
                                            <th>Driver Name</th>
                                            <th>Driver Mobile No</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     
                                    </tbody>
                                </table>
                            </form>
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
<div class="modal fade" id="addClassModal" tabindex="-1" role="dialog" aria-labelledby="addClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addClassForm" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Vehicle</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 close button -->
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Vehicle Number</label>
                <input type="text" class="form-control" id="vehicle_no" name="vehicle_no" required>
            </div>
            <div class="form-group">
                <label for="class_name">Registration Number</label>
                <input type="text" class="form-control" id="reg_no" name="reg_no" required>
            </div>
            <div class="form-group">
                <label for="class_name">Insurance Date</label>
                <input type="date" class="form-control" id="insurance_date" name="insurance_date" required>
            </div>
            <div class="form-group">
                <label for="class_name">Driver Name</label>
                <input type="text" class="form-control" id="driver_name" name="driver_name" required>
            </div>
            <div class="form-group">
                <label for="class_name">Driver Mobile Number</label>
                <input type="text" class="form-control" id="driver_mobile" name="driver_mobile" required>
            </div>
            <div class="form-group">
                <label for="class_name">Licence Number</label>
                <input type="text" class="form-control" id="licence_no" name="licence_no" required>
            </div>
            <div class="form-group">
                <label for="class_name">Licence Renew Date</label>
                <input type="date" class="form-control" id="licence_renew_date" name="licence_renew_date" required>
            </div>
               <div class="form-group">
                <label for="class_name">Conductor Name</label>
                <input type="text" class="form-control" id="conductor_name" name="conductor_name" required>
            </div>
            <div class="form-group">
                <label for="class_name">Conductor Mobile Number</label>
                <input type="text" class="form-control" id="conductor_mobile" name="conductor_mobile" required>
            </div>
            <div class="form-group">
                <label for="class_name">Vehicle Type</label>
                <select class="form-control" id="vehicle_type" name="vehicle_type">
                    <option value="Car">Car</option>
                    <option value="Bike">Bike</option>
                    <option value="Bus">Bus</option>
                    <option value="Van">Van</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Vehicle</button>
        </div>
      </div>
    </form>
  </div>
</div>
                <!-- View Modal -->
<div class="modal fade" id="viewClassModal" tabindex="-1" role="dialog" aria-labelledby="viewClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">View Caste</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Vehicle Number</label>
                <input type="text" class="form-control" id="view_vehicle_no" name="view_vehicle_no" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Registration Number</label>
                <input type="text" class="form-control" id="view_reg_no" name="view_reg_no" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Insurance Date</label>
                <input type="date" class="form-control" id="view_insurance_date" name="view_insurance_date" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Driver Name</label>
                <input type="text" class="form-control" id="view_driver_name" name="view_driver_name" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Driver Mobile Number</label>
                <input type="text" class="form-control" id="view_driver_mobile" name="view_driver_mobile" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Licence Number</label>
                <input type="text" class="form-control" id="view_licence_no" name="view_licence_no" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Licence Renew Date</label>
                <input type="date" class="form-control" id="view_licence_renew_date" name="view_licence_renew_date" readonly>
            </div>
               <div class="form-group">
                <label for="class_name">Conductor Name</label>
                <input type="text" class="form-control" id="view_conductor_name" name="view_conductor_name" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Conductor Mobile Number</label>
                <input type="text" class="form-control" id="view_conductor_mobile" name="view_conductor_mobile" readonly>
            </div>
            <div class="form-group">
                <label for="class_name">Vehicle Type</label>
                <input type="text" class="form-control" id="view_vehicle_type" name="view_vehicle_type" readonly>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!--Update-->
<div class="modal fade" id="updateClassModal" tabindex="-1" role="dialog" aria-labelledby="viewClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="updateClassModal" method="post">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Caste</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Vehicle id</label>
                <input type="text" class="form-control" id="update_vehicle_id" name="update_vehicle_id">
            </div>
            <div class="form-group">
                <label for="class_name">Vehicle Number</label>
                <input type="text" class="form-control" id="update_vehicle_no" name="update_vehicle_no">
            </div>
            <div class="form-group">
                <label for="class_name">Registration Number</label>
                <input type="text" class="form-control" id="update_reg_no" name="update_reg_no">
            </div>
            <div class="form-group">
                <label for="class_name">Insurance Date</label>
                <input type="date" class="form-control" id="update_insurance_date" name="update_insurance_date">
            </div>
            <div class="form-group">
                <label for="class_name">Driver Name</label>
                <input type="text" class="form-control" id="update_driver_name" name="update_driver_name">
            </div>
            <div class="form-group">
                <label for="class_name">Driver Mobile Number</label>
                <input type="text" class="form-control" id="update_driver_mobile" name="update_driver_mobile">
            </div>
            <div class="form-group">
                <label for="class_name">Licence Number</label>
                <input type="text" class="form-control" id="update_licence_no" name="update_licence_no">
            </div>
            <div class="form-group">
                <label for="class_name">Licence Renew Date</label>
                <input type="date" class="form-control" id="update_licence_renew_date" name="update_licence_renew_date">
            </div>
               <div class="form-group">
                <label for="class_name">Conductor Name</label>
                <input type="text" class="form-control" id="update_conductor_name" name="update_conductor_name">
            </div>
            <div class="form-group">
                <label for="class_name">Conductor Mobile Number</label>
                <input type="text" class="form-control" id="update_conductor_mobile" name="update_conductor_mobile">
            </div>
            <div class="form-group">
                <label for="class_name">Vehicle Type</label>
                <input type="text" class="form-control" id="update_vehicle_type" name="update_vehicle_type">
            </div>
    </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Vehicle</button>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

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
    <script>
    $(document).ready(function() {
               function datatable(){
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/vehicle.php",
                    type: "POST",
                },
                "order": [[ 0, "asc" ]], //or asc 
                // "scrollY": "400px", // scroll height for tbody
                "scrollCollapse": true,
                "paging": true,
                "columnDefs":[
                    {
                        "targets":[0,1,2],
                        "orderable":false, //true sorting enable
                    },
                ],
               
                "pageLength": 20000,
                "lengthMenu": [ [10, 25, 50,100, 20000], [10, 25, 50,100, "All"] ],
                "oLanguage": {
                    "sSearch": "Search By Vehicle Reg No",
                },
                "searchPanes": {
                    "viewTotal": true, // Optional: adds total count of records
                }
                });

            }
            datatable();
$(document).on('click', '.view-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_vehicle.php', { action: 'view', id: id }, function(data) {
            $('#view_vehicle_no').val(data.vehicle_no);
        $('#view_reg_no').val(data.registration_no);
        $('#view_insurance_date').val(data.insurance_due_date);
        $('#view_driver_name').val(data.driver_name);
        $('#view_driver_mobile').val(data.driver_mobile);
        $('#view_licence_no').val(data.licence_no);
        $('#view_licence_renew_date').val(data.licence_renew_date);
        $('#view_conductor_name').val(data.conductor_name);
        $('#view_conductor_mobile').val(data.conductor_mobile);
        $('#view_vehicle_type').val(data.type);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_vehicle.php', { action: 'view', id: id }, function(data) {
        $('#update_vehicle_id').val(data.vehicle_id);
        $('#update_vehicle_no').val(data.vehicle_no);
        $('#update_reg_no').val(data.registration_no);
        $('#update_insurance_date').val(data.insurance_due_date);
        $('#update_driver_name').val(data.driver_name);
        $('#update_driver_mobile').val(data.driver_mobile);
        $('#update_licence_no').val(data.licence_no);
        $('#update_licence_renew_date').val(data.licence_renew_date);
        $('#update_conductor_name').val(data.conductor_name);
        $('#update_conductor_mobile').val(data.conductor_mobile);
        $('#update_vehicle_type').val(data.type);
        $('#updateClassModal').modal('show');
    }, 'json');
});


// $(document).on('click', '.edit-btn', function(e) {     
//     var id = $(this).data('id');
//     $.post('ajax/class.php', { action: 'view', id: id }, function(data) {
//         $('#edit_id').val(data.id);
//         $('#edit_class').val(data.class);
//         $('#edit_incharge').val(data.incharge);
//         $('#edit_seats').val(data.seats);
//         $('#editClassModal').modal('show');
//     }, 'json');
// });

// $('#editClassForm').on('submit', function(e) {
//     e.preventDefault();
//     var formData = $(this).serialize() + '&action=edit';
//     $.post('ajax/class_actions.php', formData, function(response) {
//         if (response.status === 'success') {
//             $('#editClassModal').modal('hide');
//             $('#salaryTable').DataTable().ajax.reload(null, false);
//             alert("Class updated successfully!");
//         } else {
//             alert(response.message || 'Update failed.');
//         }
//     }, 'json');
// });

            $(document).on('click','#delete', function(){
                var vehicle_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Vehicle ?"))
                {
                    $.ajax({
                        url:"ajax/delete_vehicle.php",
                        method:"POST",
                        data:{vehicle_id:vehicle_id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            //alert(data);
                            alert(data.status);
                            dataTable.ajax.reload(null, true);
                        }
                    });
                }
                else{
                    return false;
                }
            });

    });
</script>
</body>
</html>
