<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_company_info WHERE 1";
    $query=mysqli_query($conn,$sql);
    if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    mysqli_query($conn, "UPDATE tc_requests SET status='approved', approved_on=NOW() WHERE tc_request_id='$id'");
}
if(isset($_GET['reject'])){
    $id = intval($_GET['reject']);
    mysqli_query($conn, "UPDATE tc_requests SET status='rejected' WHERE tc_request_id='$id'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include_once('include/header.php'); ?>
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
						<h3 class="fw-bold mb-3">CC Registrer</h3>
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
								<a href="#">Character Certificate</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">CC Registrer</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<div class="card-title">Form Elements</div>
								</div> -->
                  				<div class="card-body">
						 			<div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table id="basic-datatables" class="display table table-striped table-hover" >
												 <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Admission No</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            <th>Roll No</th>
                                            <th>Reason</th>
                                            <th>Applied On</th>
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
					</div>
				</div>
			</div>
			
			<?php include_once('include/footer.php'); ?>
		</div>
		
		<!-- Custom template | don't include it in your project! -->
		<?php include_once('include/custom_template.php'); ?>
		<!-- End Custom template -->

	</div>
	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
	      <script>
    $(document).ready(function() {
               function datatable(){
                var table = $('#basic-datatables').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/cc_request.php",
                    type: "POST",
                },
                "order": [[ 0, "desc" ]], //or asc 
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
                    "sSearch": "Search By Student Name",
                },
                "searchPanes": {
                    "viewTotal": true, // Optional: adds total count of records
                }
                });

            }
            datatable();

            $(document).on('click','#delete', function(){
                var company_id = $(this).data('company_id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Company / Firm / Organisation ?"))
                {
                    $.ajax({
                        url:"ajax/delete_company.php",
                        method:"POST",
                        data:{company_id:company_id},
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

    });
</script>
</body>
</html>