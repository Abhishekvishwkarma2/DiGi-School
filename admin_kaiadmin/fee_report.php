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
						<h3 class="fw-bold mb-3">Fee Report</h3>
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
								<a href="#">Pay Fees & Report</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Report</a>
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
                            				<div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                    <input class="form-control" type="date" id="start_date" name="start_date" value="<?= date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                   <input class="form-control"  type="date" id="end_date" name="end_date" value="<?= date('Y-m-d'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-3">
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
                                            <th>Receipt No</th>
                                            <th>Date</th>
                                            <th>Total Amount</th>
                                            <th>Amount Paid</th>
                                            <th>Dues</th>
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
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                var table = $('#basic-datatables').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/fee_report.php",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
                    }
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
                    "sSearch": "Search By Admission Number",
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
            $('#filter').click(function(e){
                e.preventDefault();
                $('#basic-datatables').DataTable().destroy();
                datatable();
            });
            $(document).on('click','#delete', function(){
                var id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Fee Transaction?"))
                {
                    $.ajax({
                        url:"ajax/delete_fee_transaction.php",
                        method:"POST",
                        data:{id:id},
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