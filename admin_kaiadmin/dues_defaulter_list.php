<?php
    $msg="";
    include_once("include/config.php");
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
						<h3 class="fw-bold mb-3">Dues Defaulter list</h3>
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
								<a href="#">Dues Defaulter list</a>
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
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                     <select class="form-control" name="months" id="month_filter">
                <option label="Choose Month"></option>
                <option value="Apr">Apr</option>
                <option value="May">May</option>
                <option value="Jun">Jun</option>
                <option value="Jul">Jul</option>
                <option value="Aug">Aug</option>
                <option value="Sep">Sep</option>
                <option value="Oct">Oct</option>
                <option value="Nov">Nov</option>
                <option value="Dec">Dec</option>
                <option value="Jan">Jan</option>
                <option value="Feb">Feb</option>
                <option value="Mar">Mar</option>
            </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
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
                                            <th>Admission No</th>
                                            <th>Student Name</th>
                                            <th>Class</th>
                                            <th>Contact No</th>
                                            <th>Fee Head-wise Dues</th>
                                            <th>Dues</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                       <tfoot>
        <tr>
            <th colspan="4" style="text-align:right">Total Dues:</th>
            <th id="total_dues"></th>
        </tr>
    </tfoot>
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
        var class_id = $('#class_id').val();
        var month = $('#month_filter').val();
        $('#basic-datatables').DataTable({
            "processing": true,
            "language": {
                "processing": '<span style="color:red; font-size:16px;"><i class="fa fa-spinner fa-spin"></i> Loading data, please wait...</span>'
            },
            "serverSide": true,
            "ajax": {
                url :"ajax/dues_defaulter_list.php",
                type: "POST",
                "data": {
                    selected_month: month,
                    class_id:class_id
                }
            },
            "order": [[ 0, "asc" ]],
            "pageLength": 100,
            "lengthMenu": [ [10, 25, 50, 100], [10, 25, 50, "All"] ],
            "columnDefs":[
                { "targets":[0,1,2,3,4], "orderable":false }
            ],
            dom: 'Bfrtip',
          buttons: [
    {
        extend: 'excel',
        exportOptions: {
            columns: ':visible',
            format: {
                body: function ( data, row, column, node ) {
                    return $('<div>').html(data).text().trim();
                }
            }
        }
    },
    {
        extend: 'pdf',
        exportOptions: {
            columns: ':visible',
            format: {
                body: function ( data, row, column, node ) {
                    return $('<div>').html(data).text().trim();
                }
            }
        }
    },
    {
        extend: 'print',
        exportOptions: {
            columns: ':visible',
            stripHtml: false
        }
    }
],
    "footerCallback": function ( row, data, start, end, display ) {
        var api = this.api();
        var intVal = function ( i ) {
            return typeof i === 'string' ?
                i.replace(/[\₹,]/g, '')*1 :
                typeof i === 'number' ? i : 0;
        };
        var total = api.column(5).data().reduce( function (a, b) {
            return intVal(a) + intVal(b);
        }, 0 );
        var pageTotal = api.column(5, { page: 'current'} ).data().reduce( function (a, b) {
            return intVal(a) + intVal(b);
        }, 0 );
        $( api.column(5).footer() ).html('₹' + pageTotal);
    }
        });
    }

    $('#filter').click(function(e){
        e.preventDefault();
        // ✅ Corrected destroy line
        $('#basic-datatables').DataTable().destroy();
        datatable();
    });
});

    </script>
</body>
</html>