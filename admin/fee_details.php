<?php
include_once('include/config.php');

$msg = "";
// You had a query but not used; keeping for reference
// $sql="SELECT * FROM fee_transactions WHERE DATE(`transaction_date`) = CURDATE();";
// $query=mysqli_query($conn,$sql);

if (isset($_POST['update'])) {
    // This block is no longer needed if using AJAX for update
    // You can remove it or keep for fallback
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- DataTables CSS -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Buttons CSS -->
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css" rel="stylesheet">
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
                            <h4 class="mt-2 text-center">Fee Details</h4>
                        </div>
                        <div class="card-body">
                            <div id="msg"><?php echo $msg; ?></div>
                            <form id="filterForm" autocomplete="off" class="form-inline mb-3">
                                <select class="form-control mr-2" id="class_id" name="class_id">
                                    <option value="">Choose Class</option>
                                    <?php
                                    $query_class = mysqli_query($conn, "SELECT * FROM `master_class`");
                                    while ($row_class = mysqli_fetch_assoc($query_class)) {
                                        echo '<option value="' . htmlspecialchars($row_class['class']) . '">' . htmlspecialchars($row_class['class']) . '</option>';
                                    }
                                    ?>
                                </select>
                                <select class="form-control mr-2" id="fee_category" name="fee_category">
                                    <option value="">Choose Fee Category</option>
                                    <?php
                                    $query_cat = mysqli_query($conn, "SELECT * FROM `master_category`");
                                    while ($row_cat = mysqli_fetch_assoc($query_cat)) {
                                        echo '<option value="' . htmlspecialchars($row_cat['category']) . '">' . htmlspecialchars($row_cat['category']) . '</option>';
                                    }
                                    ?>
                                </select>
                                <button id="filter" class="btn btn-info">Get Data</button>
                            </form>

                            <table class="table table-bordered nowrap" id="salaryTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>SL No</th>
                                        <th>Class</th>
                                        <th>Fee Head</th>
                                        <th>Fee Value</th>
                                        <th>Category</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include_once('include/footer.php'); ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- View Modal -->
    <div class="modal fade" id="viewClassModal" tabindex="-1" role="dialog" aria-labelledby="viewClassModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">View Fee Details</h5>
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
                <label>Fee Plan ID</label>
                <input type="text" class="form-control" id="view_fee_plan_id" readonly>
            </div> 
            <div class="form-group">
                <label>Fee Heads</label>
                <input type="text" class="form-control" id="view_fee_head" readonly>
            </div>
            <div class="form-group">
                <label>Fee Value</label>
                <input type="text" class="form-control" id="view_fee_value" readonly>
            </div> 
            <div class="form-group">
                <label>Fee Category</label>
                <input type="text" class="form-control" id="view_fee_category" readonly>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Update Modal -->
    <div class="modal fade" id="updateClassModal" tabindex="-1" role="dialog" aria-labelledby="updateClassModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <form id="updateFeeForm" method="post">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Update Fee Details</h5>
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                  <label>Fee Plan ID</label>
                  <input type="text" class="form-control" id="update_fee_plan_id" name="update_fee_plan_id" readonly>
              </div> 
              <div class="form-group">
                  <label>Fee Heads</label>
                  <input type="text" class="form-control" id="update_fee_head" name="update_fee_head" readonly>
              </div>
              <div class="form-group">
                  <label>Fee Value</label>
                  <input type="number" step="0.01" min="0" class="form-control" id="update_fee_value" name="update_fee_value" required>
              </div> 
              <div class="form-group">
                  <label>Fee Category</label>
                  <input type="text" class="form-control" id="update_fee_category" name="update_fee_category" readonly>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success">Update</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <?php include_once('include/scrolltotop.php'); ?>
    <?php include_once('include/script.php'); ?>

    <!-- jQuery, Bootstrap, DataTables JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

    <script>
    $(document).ready(function() {

        // Initialize DataTable
        function datatable() {
            $('#salaryTable').DataTable({
                "processing": true,
                "serverSide": true,
                "destroy": true, // destroy previous instances if any
                "ajax": {
                    url: "ajax/fee_details.php",
                    type: "POST",
                    data: function(d) {
                        d.class_id = $('#class_id').val();
                        d.fee_category = $('#fee_category').val();
                    }
                },
                "order": [[0, "asc"]],
                "scrollCollapse": true,
                "paging": true,
                "columnDefs": [{
                    "targets": [0,1,2,3],
                    "orderable": false,
                }],
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
                "oLanguage": {
                    "sSearch": "Search By Fee Head",
                },
                "dom": '<"row mb-2"<"col-sm-4"l><"col-sm-4 text-center"B><"col-sm-4 text-end"f>>rtip',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel"></i> Export to Excel',
                        className: 'btn btn-success mt-2',
                        titleAttr: 'Excel',
                    }
                ],
            });
        }

        // Initial table load
        datatable();

        // Filter button click reloads table
        $('#filter').click(function(e) {
            e.preventDefault();
            $('#salaryTable').DataTable().destroy();
            datatable();
        });

        // View button handler
        $(document).on('click', '.view-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.post('ajax/fetch_fee_plan.php', { action: 'view', id: id }, function(data) {
                if(data.success){
                    $('#view_fee_plan_id').val(data.data.id);
                    $('#view_fee_head').val(data.data.fee_head);
                    $('#view_fee_value').val(data.data.fee_value);
                    $('#view_fee_category').val(data.data.category_id);
                    $('#viewClassModal').modal('show');
                } else {
                    alert('Failed to fetch data: ' + data.message);
                }
            }, 'json');
        });

        // Update button handler (fill modal)
        $(document).on('click', '.update-btn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.post('ajax/fetch_fee_plan.php', { action: 'view', id: id }, function(data) {
                if(data.success){
                    $('#update_fee_plan_id').val(data.data.id);
                    $('#update_fee_head').val(data.data.fee_head);
                    $('#update_fee_value').val(data.data.fee_value);
                    $('#update_fee_category').val(data.data.category_id);
                    $('#updateClassModal').modal('show');
                } else {
                    alert('Failed to fetch data: ' + data.message);
                }
            }, 'json');
        });

        // Update form submission via AJAX
        $('#updateFeeForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: 'ajax/update_fee_plan.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if(response.success){
                        alert('Updated Successfully!');
                        $('#updateClassModal').modal('hide');
                        $('#salaryTable').DataTable().ajax.reload(null, false);
                    } else {
                        alert('Update failed: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('AJAX error: ' + error);
                }
            });
        });

        // Delete button handler (optional)
        $(document).on('click', '#delete', function() {
            var fee_plan_id = $(this).data('id');
            if(confirm("Are you sure want to delete this Fee Details?")) {
                $.ajax({
                    url: "ajax/delete_fee_details.php",
                    method: "POST",
                    data: { fee_plan_id: fee_plan_id },
                    dataType: 'json',
                    success: function(data) {
                        alert(data.status);
                        $('#salaryTable').DataTable().ajax.reload(null, false);
                    }
                });
            }
        });

    });
    </script>

</body>
</html>
