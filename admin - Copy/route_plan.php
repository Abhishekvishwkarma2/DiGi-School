<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $route_id = mysqli_real_escape_string($conn, $_POST['route_name']);

    $fee_value = mysqli_real_escape_string($conn, $_POST['fee_value']);
    $months = isset($_POST['months']) ? implode(",", $_POST['months']) : "";
    $sql = "INSERT INTO `route_fee_plan`(`route_id`, `fee_value`, `months`) VALUES ('$route_id','$fee_value','$months')";
    $query=mysqli_query($conn,$sql);
     if ($query) {
        $msg='<div class="alert alert-success">Route Plan Added Successfully! </div>';
    } else {
        $msg='<div class="alert alert-success">Route Plan Not Added </div>';
    }
}
if (isset($_POST['update'])) {
    $plan_id= mysqli_real_escape_string($conn, $_POST['update_plan_id']);
        $route_id = mysqli_real_escape_string($conn, $_POST['update_route_name']);

    $fee_value = mysqli_real_escape_string($conn, $_POST['update_fee_value']);
    $months = isset($_POST['update_months']) ? implode(",", $_POST['update_months']) : "";
    $updated_at = date('Y-m-d h:i:s');

    $sql = "UPDATE `route_fee_plan` SET `route_id`='$route_id',`fee_value`='$fee_value',`months`='$months' WHERE `plan_id`='$plan_id'";

    $query=mysqli_query($conn,$sql);

    if ($query) {
                     echo "<script>
        alert('Update successful!');
        window.location.href = 'route_plan.php'; // or any other page
    </script>";
    } else {
        $msg='<div class="alert alert-success">Caste Not updated </div>';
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
                            <h4 class="mt-2 text-center">Manage Route Plan</h4>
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
                                            <th>Months</th>
                                            <th>Fee</th>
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
                <select class="form-control" id="route_name" name="route_name">
                    <?php
                        $query_route=mysqli_query($conn,"SELECT * FROM `routes` WHERE 1");
                        while($row_route=mysqli_fetch_assoc($query_route)){
                    ?>
                    <option value="<?php echo $row_route['route_id'];?>"><?php echo $row_route['route_name'];?></option>
                    <?php
                        }
                    ?>
                </select>
            </div>
             <!-- <div class="form-group">
                <label for="class_name">Frequency</label>
                <select name="frequency" required class="form-control mb-2">
                    <option value="Annual">Annual</option>
                    <option value="Monthly">Monthly</option>
                    <option value="Quarterly">Quarterly</option>
                </select>
            </div> -->
             <div class="form-group">
                <label for="class_name">Amount</label>
                <input type="text" class="form-control" id="fee_value" name="fee_value" required>
            </div>
            <label><strong>Select Months</strong></label>
                                <div class="dropdown mb-3">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                        Choose Months
                                    </button>
                                    <ul class="dropdown-menu p-3" style="max-height:300px; overflow-y:auto; width:250px;">
                                        <?php
                                        $months = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                                                   "Nov", "Dec", "Jan", "Feb", "Mar"];
                                        foreach ($months as $i => $month) {
                                            echo "<li><div class='form-check'>
                                                    <input class='form-check-input month-checkbox' type='checkbox' name='months[]' value='$month' id='month_$i'>
                                                    <label class='form-check-label' for='month_$i'>$month</label>
                                                </div></li>";
                                        }
                                        ?>
                                    </ul>
                                </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Route Plan</button>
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
                 <input type="text" class="form-control" id="view_route_name" name="view_route_name" readonly>
            </div>
             <!-- <div class="form-group">
                <label for="class_name">Frequency</label>
                <select name="frequency" required class="form-control mb-2">
                    <option value="Annual">Annual</option>
                    <option value="Monthly">Monthly</option>
                    <option value="Quarterly">Quarterly</option>
                </select>
            </div> -->
             <div class="form-group">
                <label for="class_name">Amount</label>
                <input type="text" class="form-control" id="view_fee_value" name="view_fee_value"  readonly>
            </div>
            <label><strong>Select Months</strong></label>
             <input type="text" class="form-control" id="view_months" name="view_months" readonly>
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
                <label>Route ID</label>
                <input type="text" class="form-control" id="update_plan_id" name="update_plan_id" required readonly>
            </div>
       <div class="form-group">
                <label for="class_name">Route Name</label>
                <select class="form-control" id="update_route_name" name="update_route_name">
                    <?php
                        $query_route=mysqli_query($conn,"SELECT * FROM `routes` WHERE 1");
                        while($row_route=mysqli_fetch_assoc($query_route)){
                    ?>
                    <option value="<?php echo $row_route['route_id'];?>"><?php echo $row_route['route_name'];?></option>
                    <?php
                        }
                    ?>
                </select>
            </div>
             <!-- <div class="form-group">
                <label for="class_name">Frequency</label>
                <select name="frequency" required class="form-control mb-2">
                    <option value="Annual">Annual</option>
                    <option value="Monthly">Monthly</option>
                    <option value="Quarterly">Quarterly</option>
                </select>
            </div> -->
             <div class="form-group">
                <label for="class_name">Amount</label>
                <input type="text" class="form-control" id="update_fee_value" name="update_fee_value" required>
            </div>
            <label><strong>Select Months</strong></label>
                                <div class="dropdown mb-3">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                        Choose Months
                                    </button>
                                    <ul class="dropdown-menu p-3" style="max-height:300px; overflow-y:auto; width:250px;">
                                        <?php
                                        $months = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                                                   "Nov", "Dec", "Jan", "Feb", "Mar"];
                                        foreach ($months as $i => $month) {
                                            echo "<li><div class='form-check'>
                                                    <input class='form-check-input update-month-checkbox' type='checkbox' name='update_months[]' value='$month' id='month_$i'>
                                                    <label class='form-check-label' for='month_$i'>$month</label>
                                                </div></li>";
                                        }
                                        ?>
                                    </ul>
                                </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Route Plan</button>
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
                    url :"ajax/route_plan.php",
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
    $.post('ajax/fetch_route_plan.php', { action: 'view', id: id }, function(data) {
        console.log(data);
        $('#view_route_name').val(data.route_name);
         $('#view_fee_value').val(data.fee_value);
          $('#view_months').val(data.months);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_route_plan.php', { action: 'view', id: id }, function(data) {
          $('#update_plan_id').val(data.plan_id);
        $('#update_fee_value').val(data.fee_value);

        // Set selected route
        
        $('#update_route_name').val(data.route_id);

        // Uncheck all months first
        $('.update-month-checkbox').prop('checked', false);

        if (data.months) {
            let monthsArr = data.months.split(',');
            monthsArr.forEach(function(month) {
                $('.update-month-checkbox[value="' + month.trim() + '"]').prop('checked', true);
            });
        }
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
                var route_plan_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Route ?"))
                {
                    $.ajax({
                        url:"ajax/delete_route_plan.php",
                        method:"POST",
                        data:{route_plan_id:route_plan_id},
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
