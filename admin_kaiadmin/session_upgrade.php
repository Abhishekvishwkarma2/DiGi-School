<?php
include_once('include/config.php');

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
						<h3 class="fw-bold mb-3">Session Upgrade</h3>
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
								<a href="#">Tools</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Session Upgrade</a>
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
                                                    <select class="col-md-3 form-control" name="class_id" id="class_id">
                                        <option value="">Choose Class</option>
                                        <?php
                                        $query_class=mysqli_query($conn,"SELECT * FROM `master_class`");
                                        while($row_class=mysqli_fetch_assoc($query_class)){
                                            echo "<option value='".$row_class['class']."'>".$row_class['class']."</option>";
                                        }
                                        ?>
                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                       <select class="col-md-3 form-control" name="upgraded_class" id="upgraded_class">
                                        <option label="Promoted Class">s</option>
                                        <?php
                                        $query_class=mysqli_query($conn,"SELECT * FROM `master_class`");
                                        while($row_class=mysqli_fetch_assoc($query_class)){
                                            echo "<option value='".$row_class['class']."'>".$row_class['class']."</option>";
                                        }
                                        ?>
                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-lg-4">
                        					    <div class="form-group">
                                                       <button name="filter" class="btn btn-info btn-user btn-block" id="filter">Get Data</button>  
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
                                                    <th><input type="checkbox" id="select_all"></th>
                                                    <th>Admission No</th>
                                                    <th>Student Name</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                        						</table>
                                                <button type="button" id="upgrade" class="btn btn-primary mt-3">
                                            Upgrade Selected Students
                                        </button>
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
        $('#basic-datatables').DataTable({
            "processing": true,
            "serverSide":true,
            "ajax":{
                url :"ajax/session_upgrade.php",
                type: "POST",
                data: { class_id: class_id }
            },
            "order": [[ 1, "asc" ]],
            "columnDefs":[
                { "targets":[0], "orderable":false },
            ],
            "pageLength": 10,
            "lengthMenu": [ [10, 25, 50, 100], [10, 25, 50,100] ],
            "searching": false,
            "dom": '<"row mb-2"<"col-sm-2"l><"col-sm-6 mt-3 text-end"B>>rtip',
            "buttons": [
                {
                    "extend":'excelHtml5',
                    "text": '<i class="fas fa-file-excel"></i> Excel',
                    "className": 'btn btn-success mt-2',
                    "titleAttr": 'Excel',
                    "filename": 'Session_Upgrade'
                },
            ],
        });
    }

    datatable();

    $('#filter').click(function(e){
        e.preventDefault();
        $('#basic-datatables').DataTable().destroy();
        datatable();
    });

    // Select/Deselect all checkboxes
    $(document).on('change', '#select_all', function(){
        $(".student_checkbox").prop('checked', $(this).prop("checked"));
    });

    // If any checkbox unchecked -> uncheck header checkbox
    $(document).on('change', '.student_checkbox', function(){
        if(!$(this).prop("checked")){
            $("#select_all").prop("checked", false);
        }
    });

    // Upgrade button
    $(document).on("click", "#upgrade", function () {
        var selected = [];
        $(".student_checkbox:checked").each(function () {
            selected.push($(this).val());
        });

        if (selected.length === 0) {
            alert("Please select at least one student.");
            return;
        }

        var new_class_id = $("#upgraded_class").val();
        if (!new_class_id) {
            alert("Please select a class first.");
            return;
        }

        $.ajax({
            url: "ajax/upgrade_student.php",
            type: "POST",
            data: { admission_nos: selected, new_class: new_class_id },
            success: function (response) {
                alert(response);
                $("#salaryTable").DataTable().ajax.reload(null, false);
            }
        });
    });

});
</script>
</body>
</html>