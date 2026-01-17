<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM fee_transactions WHERE DATE(`transaction_date`) = CURDATE();";
    $query=mysqli_query($conn,$sql);
    if (isset($_POST['update'])) {
        $fee_plan_id= mysqli_real_escape_string($conn, $_POST['update_fee_plan_id']);
        $fee_head = mysqli_real_escape_string($conn, $_POST['update_fee_head']);
        $fee_value = mysqli_real_escape_string($conn, $_POST['update_fee_value']);
        $fee_category = mysqli_real_escape_string($conn, $_POST['update_fee_category']);
        $updated_at = date('Y-m-d h:i:s');
        $sql = "UPDATE `fee_plan_config` SET `fee_value`='$fee_value' WHERE `id`='$fee_plan_id'";
        $query=mysqli_query($conn,$sql);

        if ($query) {
            $msg = '<div class="alert alert-success">Updated Successfully ! </div>';
        } else {
            $msg = '<div class="alert alert-success">Not Updated ! </div>';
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
						<h3 class="fw-bold mb-3">Fee Details</h3>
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
								<a href="#">Fee Configuration Master</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Details</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
                  				<div class="card-body">
                                    <div id="msg"><?php echo $msg; ?></div>
                                        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                            <div class="form-group form-inline row ml-2">
                                                <select class="col-md-3 form-control" id="class_id" name="class_id">
                                                    <option label="Choose Class"></option>
                                                    <?php
                                                        $query_class=mysqli_query($conn,"SELECT * FROM `master_class` WHERE 1");
                                                        while($row_class=mysqli_fetch_assoc($query_class)){
                                                    ?>
                                                    <option value="<?php echo $row_class['class']?>"><?php echo $row_class['class']?></option>
                                                    <?php } ?>
                                                </select>
                                                <select class="col-md-3 form-control" id="fee_category" name="fee_category">
                                                    <option label="Choose Fee Category"></option>
                                                    <?php
                                                        $query_class=mysqli_query($conn,"SELECT * FROM `master_category` WHERE 1");
                                                        while($row_class=mysqli_fetch_assoc($query_class)){
                                                    ?>
                                                    <option value="<?php echo $row_class['category']?>"><?php echo $row_class['category']?></option>
                                                    <?php } ?>
                                                </select>
                                                <button name="filter" class="col-md-3 btn btn-info btn-user" id="filter">Get Data</button>   
                                            </div>
                                        </form>
                                        <div class="table-responsive">
                                            <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                                <thead>
                                                    <tr>
                                                        <!-- <th><input type="checkbox" class="selectall"></th> -->
                                                        <th>SL No</th>
                                                        <th>Class</th>
                                                        <th>Fee Head</th>
                                                        <th>Fee value</th>
                                                        <th>Category</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                
                                                </tbody>
                                            </table>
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
                <input type="text" class="form-control" id="view_fee_plan_id" name="update_fee_plan_id" readonly>
            </div> 
        <div class="form-group">
                <label>Fee Heads</label>
                <input type="text" class="form-control" id="view_fee_head" name="update_fee_head" readonly>
            </div>
             <div class="form-group">
                <label>Fee Value</label>
                <input type="text" class="form-control" id="view_fee_value" name="update_fee_value" readonly>
            </div> 
        <div class="form-group">
                <label>Fee Category</label>
                <input type="text" class="form-control" id="view_fee_category" name="update_fee_category" readonly>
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
                <input type="text" class="form-control" id="update_fee_value" name="update_fee_value">
            </div> 
        <div class="form-group">
                <label>Fee Category</label>
                <input type="text" class="form-control" id="update_fee_category" name="update_fee_category" readonly>
            </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Update</button>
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
                    var class_id = $('#class_id').val();
                     var fee_category = $('#fee_category').val();
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/fee_details.php",
                    data: {
                        class_id: class_id,
                        fee_category: fee_category
                    }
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
                    "sSearch": "Search By Fee Head",
                },
                "dom": '<"row mb-2"<"col-sm-4"l><"col-sm-4 text-center"B><"col-sm-4 text-end"f>>rtip',

            "buttons": [
                {
                    "extend":'excelHtml5',
                    "text": '<i class="fas fa-file-excel"></i>Export to Excel',
                    "className": 'btn btn-success mt-2',
                    "titleAttr": 'Excel',
                }
            ],
                "searchPanes": {
                    "viewTotal": true, // Optional: adds total count of records
                }
                });

            }
            //datatable();
            $(document).on('click', '.view-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
   $.post('ajax/fetch_fee_plan.php', { action: 'view', id: id }, function(data) {
        $('#view_fee_plan_id').val(data.id);
        $('#view_fee_head').val(data.fee_head);
         $('#view_fee_value').val(data.fee_value);
        $('#view_fee_category').val(data.category_id);
        $('#viewClassModal').modal('show');
    }, 'json');
});
$(document).on('click', '.update-btn', function(e) {
    e.preventDefault();    
    var id = $(this).data('id');
    $.post('ajax/fetch_fee_plan.php', { action: 'view', id: id }, function(data) {
        $('#update_fee_plan_id').val(data.id);
        $('#update_fee_head').val(data.fee_head);
         $('#update_fee_value').val(data.fee_value);
        $('#update_fee_category').val(data.category_id);
        $('#updateClassModal').modal('show');
    }, 'json');
});
            $('#filter').click(function(e){
                e.preventDefault();
                $('#salaryTable').DataTable().destroy();
                datatable();
            });
            $(document).on('click','#delete', function(){
                var fee_plan_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Fee Details ?"))
                {
                    $.ajax({
                        url:"ajax/delete_fee_details.php",
                        method:"POST",
                        data:{fee_plan_id:fee_plan_id},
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