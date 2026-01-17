<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $account_head = mysqli_real_escape_string($conn, $_POST['account_head']);

    $sql = "INSERT INTO `master_account_head`(`type`, `account_head`) VALUES ('$type','$account_head')";
    $query=mysqli_query($conn,$sql);
    if ($query) {
        $response = ['status' => 'success', 'message' => 'Account Head added successfully'];
    } else {
        $response['message'] = "Insert failed: " . $stmt->error;
    }
}
if (isset($_POST['update'])) {
    $account_head_id = mysqli_real_escape_string($conn, $_POST['update_account_head_id']);
    $type = mysqli_real_escape_string($conn, $_POST['update_type']);
    $account_head = mysqli_real_escape_string($conn, $_POST['update_account_head']);
    $updated_at = date('Y-m-d h:i:s');

    $sql = "UPDATE `master_account_head` SET `type`='$type',`account_head`='$account_head' WHERE `account_head_id`='$account_head_id'";
    $query=mysqli_query($conn,$sql);

    if ($query) {
        $response = ['status' => 'success', 'message' => 'Account Head Updated successfully'];
    } else {
        $response['message'] = "Insert failed: " . $stmt->error;
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
    <style>
        .school_logo{
        width:50px;
    }
    </style>
</head>
<body>
	<div class="wrapper">
		<!-- Sidebar -->
		<?php include_once('include/sidebar.php'); ?>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="main-header">
				<div class="main-header-logo">
					<!-- Logo Header -->
					<?php include_once('include/logo_header.php'); ?>
					<!-- End Logo Header -->
				</div>
				<!-- Navbar Header -->
				<?php include_once('include/topbar.php'); ?>
				<!-- End Navbar -->
			</div>
			
			<div class="container">
				<div class="page-inner">
					<div class="page-header">
						<h3 class="fw-bold mb-3">Account Head</h3>
						<ul class="breadcrumbs mb-3">
							<li class="nav-home">
								<a href="#">
									<i class="icon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Configuration Master</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Account Head</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add Class
</button>
								</div> -->
                  				<div class="card-body">
                                       <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12 ms-md-auto py-2 py-md-0">
<button type="button" class="btn btn-primary mt-1" style="float:right;" data-bs-toggle="modal" data-bs-target="#addClassModal">
    + Add Account Head
</button>
                                        <!-- <a href="import.php" name="imaport" class="btn btn-primary mt-1 float-right"><i class="fas fa-file-import"></i> Import as Excel </a> -->
                                        <!-- <a href="resources/export.xlsx" name="imaport" class="btn btn-primary mt-1 float-right" download><i class="fas fa-file-import"></i> Export as Excel </a> -->
                                    </div>
                                </div>
                                <div class="table-responsive">
                                   <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Type</th>
                                            <th>Account Head</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     
                                    </tbody>
                                </table>
                                </div>
                            </form>
                                </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>
    <!-- Add Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1" role="dialog" aria-labelledby="addClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addClassForm" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Account Head</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 close button -->
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Type</label>
                <select class="form-control" id="type" name="type" required>
                    <option label="Choose Type"></option>
                    <option value="Payment">Payment</option>
                    <option value="Receipt">Receipt</option>
                </select>
            </div>
            <div class="form-group">
                <label for="account_head">Account Head</label>
                <input type="text" class="form-control" id="account_head" name="account_head">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Account Head</button>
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
        <h5 class="modal-title">View Account Head</h5>
        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
         <div class="form-group">
                <label for="class_name">Type</label>
                <select class="form-control" id="view_type" name="view_type" readonly>
                    <option label="Choose Type"></option>
                    <option value="Payment">Payment</option>
                    <option value="Receipt">Receipt</option>
                </select>
            </div>
            <div class="form-group">
                <label for="account_head">Account Head</label>
                <input type="text" class="form-control" id="view_account_head" name="view_account_head" readonly>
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
        <h5 class="modal-title">Update Account Head</h5>
        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
                <label for="class_name">Account ID</label>
                <input type="text" class="form-control" id="update_account_head_id" name="update_account_head_id" readonly>
            </div> 
             <div class="form-group">
                <label for="class_name">Type</label>
                <select class="form-control" id="update_type" name="update_type" required>
                    <option label="Choose Type"></option>
                    <option value="Payment">Payment</option>
                    <option value="Receipt">Receipt</option>
                </select>
            </div>
            <div class="form-group">
                <label for="account_head">Account Head</label>
                <input type="text" class="form-control" id="update_account_head" name="update_account_head">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Account Head</button>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>
	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
    <script>
    $(document).ready(function() {
               function datatable(){
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/account_head.php",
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
                    "sSearch": "Search By Account Head",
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
    $.post('ajax/fetch_account_head.php', { action: 'view', id: id }, function(data) {
        console.log(data);
        $('#view_type').val(data.type);
        $('#view_account_head').val(data.account_head);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_account_head.php', { action: 'view', id: id }, function(data) {
        $('#update_account_head_id').val(data.account_head_id);
        $('#update_type').val(data.type);
        $('#update_account_head').val(data.account_head);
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
                var account_head_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Account Head ?"))
                {
                    $.ajax({
                        url:"ajax/delete_account_head.php",
                        method:"POST",
                        data:{account_head_id:account_head_id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                            console.log(data);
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