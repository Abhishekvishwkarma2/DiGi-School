<?php
include_once('include/config.php');

$msg = "";
    $sql="SELECT * FROM master_company_info WHERE 1";
    $query=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        .table-responsive {
            max-height: 500px; /* Set height as per your requirement */
            overflow-y: auto;
            overflow-x: auto;
        }

    #salaryTable thead th {
        position: sticky;
        top: 0;
        background-color: #fff; /* or use #f8f9fc for SB Admin style */
        z-index: 10;
        border-bottom: 1px solid #ddd;
    }
    .school_logo{
        width:50px;
    }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Manage Company / Firm / Organisation</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <a href="add_company.php" class="btn btn-success float-right mt-1" name="add">Add Company / Firm / Organsiation</a>&nbsp;&nbsp;
                                        <!-- <a href="import.php" name="imaport" class="btn btn-primary mt-1 float-right"><i class="fas fa-file-import"></i> Import as Excel </a> -->
                                        <!-- <a href="resources/export.xlsx" name="imaport" class="btn btn-primary mt-1 float-right" download><i class="fas fa-file-import"></i> Export as Excel </a> -->
                                    </div>
                                </div>
        
                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>School logo</th>
                                            <th>Company Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                     
                                    </tbody>
                                </table>
                            </form>
                            </div>
                        </div>
                    </div>
                    <!-- Blank Page -->
                                </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- For Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script>
    $(document).ready(function() {
               function datatable(){
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/company.php",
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
                    "sSearch": "Search By Company Name",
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
