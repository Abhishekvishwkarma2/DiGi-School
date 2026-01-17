<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_class WHERE 1";
    $query=mysqli_query($conn,$sql);

if (isset($_POST['save'])) {
    $section_name = mysqli_real_escape_string($conn, $_POST['section_name']);

    $sql = "INSERT INTO `master_section`(`section`) VALUES ('$section_name')";
    $query=mysqli_query($conn,$sql);
    if ($query) {
        $response = ['status' => 'success', 'message' => 'Section added successfully'];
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
        $response = ['status' => 'success', 'message' => 'Section added successfully'];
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
						<h3 class="fw-bold mb-3">Section</h3>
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
								<a href="#">Section</a>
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
                                      <button type="button" class="btn btn-success mt-1" style="float:right;" data-bs-toggle="modal" data-bs-target="#addClassModal">
    + Add Section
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
                                            <th>Section</th>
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
<div class="modal fade" id="addClassModal" tabindex="-1" role="dialog" aria-labelledby="addClassModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addClassForm" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Section</h5>
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"> <!-- Bootstrap 4 close button -->
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label for="class_name">Section Name</label>
                <input type="text" class="form-control" id="section_name" name="section_name" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save" class="btn btn-success">Save Section</button>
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
        <h5 class="modal-title">View Section</h5>
        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
         <div class="form-group">
                <label for="class_name">Section Name</label>
                <input type="text" class="form-control" id="view_section" name="class_name" readonly>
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
        <h5 class="modal-title">Update Section</h5>
        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
                <label for="class_name">Section ID</label>
                <input type="text" class="form-control" id="update_section_id" name="update_section_id">
            </div> 
        <div class="form-group">
                <label for="class_name">Section Name</label>
                <input type="text" class="form-control" id="update_section_name" name="update_section_name">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update Section</button>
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
                    url :"ajax/section.php",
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
                    "sSearch": "Search By Section Name",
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
    $.post('ajax/fetch_section.php', { action: 'view', id: id }, function(data) {
        console.log(data);
        $('#view_section').val(data.section);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_section.php', { action: 'view', id: id }, function(data) {
        $('#update_section_id').val(data.section_id);
        $('#update_section_name').val(data.section_name);
        $('#updateClassModal').modal('show');
    }, 'json');
});


            $(document).on('click','#delete', function(){
                var section_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Section ?"))
                {
                    $.ajax({
                        url:"ajax/delete_section.php",
                        method:"POST",
                        data:{section_id:section_id},
                        dataType: 'json', // ensures auto parsing
                        success:function(data)
                        {
                           // alert(data);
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