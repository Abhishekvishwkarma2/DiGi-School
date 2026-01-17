<?php
include_once('include/config.php');
session_start();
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
						<h3 class="fw-bold mb-3">Attendance</h3>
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
								<a href="#">Attendance</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Attendance Entry</a>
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
                                                   <select class="form-control" name="class" id="class" required>
                                                    <option value="" disabled selected hidden>Choose Class</option>
                                                    <?php
                                                    $query_class = mysqli_query($conn,"SELECT * FROM `master_class`");
                                                    while($row_class = mysqli_fetch_assoc($query_class)){
                                                        echo "<option value='{$row_class['class']}'>{$row_class['class']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
                                                   <select class="form-control" name="section" id="section">
                                                    <option value="" disabled selected hidden>Choose Section</option>
                                                    <?php
                                                    $query_sec = mysqli_query($conn,"SELECT * FROM `master_section`");
                                                    while($row_sec = mysqli_fetch_assoc($query_sec)){
                                                        echo "<option value='{$row_sec['section']}'>{$row_sec['section']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-lg-3">
                        					    <div class="form-group">
												    <input type="date" class="form-control" name="attendance_date" id="attendance_date" value="<?php echo date('Y-m-d'); ?>">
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
															<th>SL No</th>
															<th>Roll No</th>
															<th>Name</th>
															<th>Attendance</th>
                                                		</tr>
													</thead>
													<tbody></tbody>
                        						</table>
											</div>
											<button type="button" id="saveAll" class="btn btn-success mt-3">Save All</button>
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
        var class_id = $('#class').val();
        var section = $('#section').val();
         var attendance_date = $('#attendance_date').val(); // ✅ use .val()
        $('#basic-datatables').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                url :"ajax/attendance.php",
                type: "POST",
                data: {
                    class_id: class_id,
                    section: section,
                    attendance_date: attendance_date
                }
            },
            "order": [[ 0, "asc" ]],
            "columnDefs":[
                {"targets":[0,1,2,3],"orderable":false},
            ],
            "pageLength": 20000,
            "destroy": true
        });
    }

    $('#filter').click(function(e){
                e.preventDefault();
                datatable();
            });
			// Save All Attendance
    $(document).on('click', '#saveAll', function () {
        var allData = [];

        $('#basic-datatables tbody tr').each(function(){
            var row = $(this);
            var roll_no = row.find('td:eq(1)').text().trim();
            var name = row.find('td:eq(2)').text().trim();
            var attendance = row.find('td:eq(3) input').val(); // dropdown value

            allData.push({
                roll_no: roll_no,
                name: name,
                attendance: attendance
            });
        });

        if(allData.length === 0){
            alert("No data to save!");
            return;
        }
        console.log(allData);
        $.ajax({
            url: "ajax/save_attendance.php",
            type: "POST",
            data: {
                attendanceData: allData,
                class_id: $('#class').val(),
                section: $('#section').val(),
                attendance_date: $('#attendance_date').val()
            },
            dataType: "json",
            success: function(response) {
                if(response.status === "success"){
                    alert("Attendance saved successfully!");
                     location.reload();    // reload full page
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(xhr, status, error){
                alert("AJAX Error: " + error);
            }
        });
    });
});
</script>


</body>
</html>