<?php
    include_once('include/config.php');

    $msg="";
    if(isset($_POST['register'])){
      $title = mysqli_real_escape_string($conn,$_POST['title']);
      $posted_date = mysqli_real_escape_string($conn,$_POST['posted_date']);
      $remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
    
      $attachement = $_FILES['attachement']['name'];
      $attachement_tmp = $_FILES['attachement']['tmp_name'];
      $attachement_size = $_FILES['attachement']['size'];
      $ext_attachement =pathinfo($attachement,PATHINFO_EXTENSION);
      $attachement_allowed_types = ['jpg', 'jpeg', 'png'];
      $rename_attachement=date("ymdhis").'_'.$title.'.'.$ext_attachement;
      $folder_attachement="resources/".$rename_attachement;
      $move_attachement=move_uploaded_file($attachement_tmp,$folder_attachement);
        $sql = "INSERT INTO `master_notice`(`title`, `date`, `description`, `attachement`) VALUES ('$title','$posted_date','$remarks','$rename_attachement')";

    // ✅ 3. Execute query and check result
    if (mysqli_query($conn, $sql)) {
      //echo "saved";
      $msg = "<div class='alert alert-success'>Notice inserted successfully!</div>";
    } else {
      //echo "not saved";
      $msg = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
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
						<h3 class="fw-bold mb-3">Notice</h3>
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
								<a href="#">Notice</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Notice</a>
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
                                    <div class="row">
                      					<div class="col-md-4 col-lg-4">
                        					<div class="form-group">
												<input
													type="date"
													class="form-control"
													name="attendance_from_date"
													id="attendance_from_date"
												/>
                        					</div>
										</div>
                                        <div class="col-md-4 col-lg-4">
                        					<div class="form-group">
												<input
													type="date"
													class="form-control"
													name="attendance_to_date"
													id="attendance_to_date"
												/>
                        					</div>
										</div>
                                        <div class="col-md-4 col-lg-4">
                        					<div class="form-group">
                          						<button name="filter" class="btn btn-info btn-user" id="filter">Get Data</button>
                        					</div>
										</div>
									</div>
                                <div class="table-responsive">
                                  <table class="table table-bordered display nowrap" id="salaryTable">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Date</th>
                                            <th>Title</th>
                                            <th>Action</th>
                                            <!-- <th>Action</th> -->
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

	<!--   Core JS Files   -->
	<?php include_once('include/script.php'); ?>
        <script>
    $(document).ready(function() {
               function datatable(){
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/notice.php",
                    data: {
                        start_date: start_date,
                        end_date: end_date,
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
                    "sSearch": "Search By Notice Title",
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
                $('#salaryTable').DataTable().destroy();
                datatable();
            });
                $(document).on('click','#delete', function(){

                var notice_id = $(this).data('id');
                var dataTable =  $('#dataTable').DataTable();
                if(confirm("Are you sure want to delete this Notice ?"))
                {
                    $.ajax({
                        url:"ajax/delete_notice.php",
                        method:"POST",
                        data:{notice_id:notice_id},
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