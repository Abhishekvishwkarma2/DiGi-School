<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $route = mysqli_real_escape_string($conn, $_POST['route']);
    $start_point = mysqli_real_escape_string($conn, $_POST['start_point']);
    $end_point = mysqli_real_escape_string($conn, $_POST['end_point']);
    $sql = "INSERT INTO `routes`(`route_name`, `start_point`, `end_point`) VALUES ('$route','$start_point','$end_point')";
    $query=mysqli_query($conn,$sql);
     if ($query) {
        $msg='<div class="alert alert-success">Route Added Successfully! </div>';
    } else {
        $msg='<div class="alert alert-success">Route Not Added </div>';
    }
}
if (isset($_POST['update'])) {
    $route_id = mysqli_real_escape_string($conn, $_POST['update_route_id']);
    $route = mysqli_real_escape_string($conn, $_POST['update_route']);
    $start_point = mysqli_real_escape_string($conn, $_POST['update_start_point']);
    $end_point = mysqli_real_escape_string($conn, $_POST['update_end_point']);
    $updated_at = date('Y-m-d h:i:s');

    $sql = "UPDATE `routes` SET `route_name`='$route',`start_point`='$start_point',`end_point`='$end_point' WHERE `route_id`='$route_id'";
    $query=mysqli_query($conn,$sql);

    if ($query) {
        $msg='<div class="alert alert-success">Route Updated Successfully! </div>';
    } else {
        $msg='<div class="alert alert-success">Route Not updated </div>';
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
                            <h4 class="mt-2 text-center">Manage Route</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12"><!-- Add Class Button -->
<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add Route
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
                                            <th>Route Name</th>
                                            <th>Starting Point</th>
                                            <th>End Point</th>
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
          <h5 class="modal-title">Add Route</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 close button -->
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Route Name</label>
                <input type="text" class="form-control" id="route" name="route" required>
            </div>
             <div class="form-group">
                <label for="class_name">Start Point</label>
                <input type="text" class="form-control" id="start_point" name="start_point" required>
            </div>
             <div class="form-group">
                <label for="class_name">End Point</label>
                <input type="text" class="form-control" id="end_point" name="end_point" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Route</button>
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
        <h5 class="modal-title">View Route</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
          <div class="form-group">
                <label for="class_name">Route Name</label>
                <input type="text" class="form-control" id="view_route" name="view_route" readonly>
            </div>
             <div class="form-group">
                <label for="class_name">Start Point</label>
                <input type="text" class="form-control" id="view_start_point" name="view_start_point" readonly>
            </div>
             <div class="form-group">
                <label for="class_name">End Point</label>
                <input type="text" class="form-control" id="view_end_point" name="view_end_point" readonly>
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
        <h5 class="modal-title">Update Route</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
      <div class="form-group">
                <label for="class_name">Route ID</label>
                <input type="text" class="form-control" id="update_route_id" name="update_route_id" readonly>
            </div>    
      <div class="form-group">
                <label for="class_name">Route Name</label>
                <input type="text" class="form-control" id="update_route" name="update_route" required>
            </div>
             <div class="form-group">
                <label for="class_name">Start Point</label>
                <input type="text" class="form-control" id="update_start_point" name="update_start_point" required>
            </div>
             <div class="form-group">
                <label for="class_name">End Point</label>
                <input type="text" class="form-control" id="update_end_point" name="update_end_point" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Route</button>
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
                    url :"ajax/route.php",
                    type: "POST",
                },
                "order": [[ 0, "asc" ]], //or asc 
                // "scrollY": "400px", // scroll height for tbody
                "scrollCollapse": true,
                "paging": true,
                "columnDefs":[
                    {
                        "targets":[0,1,2,3,4],
                        "orderable":false, //true sorting enable
                    },
                ],
               
                "pageLength": 20000,
                "lengthMenu": [ [10, 25, 50,100, 20000], [10, 25, 50,100, "All"] ],
                "oLanguage": {
                    "sSearch": "Search By Route",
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
    $.post('ajax/fetch_route.php', { action: 'view', id: id }, function(data) {
        console.log(data);
        $('#view_route').val(data.route_name);
        $('#view_start_point').val(data.start_point);
        $('#view_end_point').val(data.end_point);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_route.php', { action: 'view', id: id }, function(data) {
        $('#update_route_id').val(data.route_id);
        $('#update_route').val(data.route_name);
        $('#update_start_point').val(data.start_point);
        $('#update_end_point').val(data.end_point);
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
                var route_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Route ?"))
                {
                    $.ajax({
                        url:"ajax/delete_route.php",
                        method:"POST",
                        data:{route_id:route_id},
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
