<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM fee_transactions WHERE DATE(`transaction_date`) = CURDATE();";
    $query=mysqli_query($conn,$sql);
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
						<h3 class="fw-bold mb-3">Class Collection Register</h3>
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
								<a href="#">Pay Fees & Reprort</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Class Collection Register</a>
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
                                    <form method="post" autocomplete="off">
                    				    <div class="row align-items-end">
                            				<div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
                                                     <input class="form-control" type="date" id="start_date" name="start_date" value="<?= date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
                                                   <input class="form-control"  type="date" id="end_date" name="end_date" value="<?= date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
                                                    <select class="form-control" name="class_id" id="class_id">
                                                        <option label="Choose Class"></option>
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
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
                                                    <button name="filter" class="btn btn-info btn-user" id="filter">Get Data</button>
                                                </div>
                                            </div>
									    </div>
                                    </form>
						 			<div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table id="basic-datatables" class="display table table-striped table-hover" >
													  <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Admission Number</th>
                                            <th>Total Amount</th>
                                            <th>Amount Paid</th>
                                            <th>Dues</th>
                                            <!-- <th>Action</th> -->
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
          function datatable(){
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                     var class_id = $('#class_id').val();
                var table = $('#basic-datatables').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/class_collection_register.php",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
                        class_id:class_id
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
                    "sSearch": "Search By Admission number",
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
    $(document).ready(function() {
             
            //datatable();
            $('#filter').click(function(e){
                e.preventDefault();
                $('#basic-datatables').DataTable().destroy();
                datatable();
            });

    });
</script>
</body>
</html>