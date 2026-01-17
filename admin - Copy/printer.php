<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $paper_size = mysqli_real_escape_string($conn, $_POST['paper_size']);
    $page = mysqli_real_escape_string($conn, $_POST['page']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO `master_printer`(`paper_size`, `page`, `status`) VALUES ('$paper_size','$page','$status')";
    $query=mysqli_query($conn,$sql);
    if ($query) {
        $response = ['status' => 'success', 'message' => 'Paper Size added successfully'];
    } else {
        $response['message'] = "Insert failed: " . $stmt->error;
    }
}
if (isset($_POST['update'])) {
    $class_id= mysqli_real_escape_string($conn, $_POST['update_class_id']);
    $class_name = mysqli_real_escape_string($conn, $_POST['update_class_name']);
    $prefix = mysqli_real_escape_string($conn, $_POST['update_prefix']);
    $incharge = mysqli_real_escape_string($conn, $_POST['update_incharge']);
    $seats = mysqli_real_escape_string($conn, $_POST['update_seats']);
    $updated_at = date('Y-m-d h:i:s');

    $sql = "UPDATE `master_class` SET `class`='$class_name',`prefix`='$prefix',`incharge`='$incharge',`no_of_seats`='$seats',`updated_at`='[value-7]' WHERE `class_id`='$class_id'";
    $query=mysqli_query($conn,$sql);

    if ($query) {
        $response = ['status' => 'success', 'message' => 'Class added successfully'];
    } else {
        $response['message'] = "Insert failed: " . $stmt->error;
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
                            <h4 class="mt-2 text-center">Manage Printer</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12"><!-- Add Class Button -->
<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add paper Size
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
                                            <th>Paper Size</th>
                                            <th>Page</th>
                                            <th>Status</th>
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
          <h5 class="modal-title">Add Ppaer Size</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 close button -->
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Paper Size</label>
                <select class="form-control" id="paper_size" name="paper_size">
                    <option value="A4">A4</option>
                    <option value="A5">A5</option>
                    <option value="A6">A6</option>
                </select>
            </div>
            <div class="form-group">
                <label for="class_name">Page URL</label>
                <input type="text" class="form-control" id="page" name="page">
            </div>
            <div class="form-group">
                <label for="incharge">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Printer</button>
        </div>
      </div>
    </form>
  </div>
</div>
                <!-- View Modal -->
<!-- <div class="modal fade" id="viewClassModal" tabindex="-1" role="dialog" aria-labelledby="viewClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">View Class</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
         <div class="form-group">
                <label for="class_name">Class Name</label>
                <input type="text" class="form-control" id="view_class_name" name="class_name" id="view_class_name" readonly>
            </div>
            <div class="form-group">
                <label for="incharge">Incharge</label>
                <input type="text" class="form-control" id="view_incharge" name="view_incharge" readonly>
            </div>
            <div class="form-group">
                <label for="seats">Seats</label>
                <input type="number" class="form-control" id="view_seats" name="view_seats" readonly>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>-->


<!--Update-->
<!-- <div class="modal fade" id="updateClassModal" tabindex="-1" role="dialog" aria-labelledby="viewClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="updateClassModal" method="post">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Class</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
                <label for="class_name">Class ID</label>
                <input type="text" class="form-control" id="update_class_id" name="update_class_id">
            </div> 
        <div class="form-group">
                <label for="class_name">Class Name</label>
                <input type="text" class="form-control" id="update_class_name" name="update_class_name">
            </div>
            <div class="form-group">
                <label for="incharge">Incharge</label>
                <input type="text" class="form-control" id="update_incharge" name="update_incharge">
            </div>
            <div class="form-group">
                <label for="incharge">Prefix</label>
                <input type="text" class="form-control" id="update_prefix" name="update_prefix">
            </div>
            <div class="form-group">
                <label for="seats">Seats</label>
                <input type="number" class="form-control" id="update_seats" name="update_seats">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Class</button>
        </div>
      </div>
    </div>
    </form>
  </div>
</div> --> -->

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
                    url :"ajax/printer.php",
                    type: "POST",
                },
                "order": [[ 0, "asc" ]], //or asc 
                // "scrollY": "400px", // scroll height for tbody
                "scrollCollapse": true,
                "paging": true,
                "columnDefs":[
                    {
                        "targets":[0,1,2,3],
                        "orderable":false, //true sorting enable
                    },
                ],
               
                "pageLength": 20000,
                "lengthMenu": [ [10, 25, 50,100, 20000], [10, 25, 50,100, "All"] ],
                "oLanguage": {
                    "sSearch": "Search",
                },
                "searchPanes": {
                    "viewTotal": true, // Optional: adds total count of records
                }
                });

            }
            datatable();
// $(document).on('click', '.view-btn', function(e) {
//     e.preventDefault();    
//     var id = $(this).data('id');
//     $.post('ajax/fetch_class.php', { action: 'view', id: id }, function(data) {
//         console.log(data);
//         $('#view_class_name').val(data.class);
//         $('#view_incharge').val(data.incharge);
//         $('#view_seats').val(data.no_of_seats);
//         $('#viewClassModal').modal('show');
//     }, 'json');
// });
// $(document).on('click', '.update-btn', function(e) {
//     e.preventDefault();    
//     var id = $(this).data('id');
//     $.post('ajax/fetch_class.php', { action: 'view', id: id }, function(data) {
//         $('#update_class_id').val(data.class_id);
//         $('#update_class_name').val(data.class);
//         $('#update_incharge').val(data.incharge);
//         $('#update_seats').val(data.no_of_seats);
//         $('#updateClassModal').modal('show');
//     }, 'json');
// });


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

            $(document).on('click','#delete', function(e){
                e.preventDefault();
                var class_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Class ?"))
                {
                    $.ajax({
                        url:"ajax/delete_class.php",
                        method:"POST",
                        data:{class_id:class_id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            alert(data);
                            alert(data.status);
                            dataTable.ajax.reload(null, true);
                        }
                    });
                }
                else{
                    return false;
                }
            });
$(document).on('click', '.changeStatus', function () {
    let id = $(this).data('id');
    let status = $(this).data('status');
    let newStatus = (status === 'Active') ? 'Inactive' : 'Active';

    if (confirm("Are you sure you want to change status to " + newStatus + "?")) {
        $.ajax({
            url: "ajax/change_status.php",
            type: "POST",
            data: { id: id, status: newStatus },
            success: function (response) {
                alert("Status updated successfully!");
                $('#yourDataTableId').DataTable().ajax.reload(null, false); // reload table
            },
            error: function () {
                alert("Error while updating status");
            }
        });
    }
});


    });
</script>
</body>
</html>
