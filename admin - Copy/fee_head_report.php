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
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <!-- Required for modal to work -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
                            <h4 class="mt-2 text-center">Fee Head Report</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                <div class="form-group form-inline row ml-2">
                                    <input class="col-md-3 form-control" type="date" id="start_date" name="start_date" value="<?= date('Y-m-d'); ?>">
                                    <input class="col-md-3 form-control"  type="date" id="end_date" name="end_date" value="<?= date('Y-m-d'); ?>">
                                    <button name="filter" class="col-md-3 btn btn-info btn-user" id="filter">Get Data</button>   
                                </div>
                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                    <thead>
                                        <tr>
                                            <!-- <th><input type="checkbox" class="selectall"></th> -->
                                            <th>SL No</th>
                                            <th>Transaction Number</th>
                                            <?php
                                                $query_heads=mysqli_query($conn,"SELECT DISTINCT TRIM(SUBSTRING_INDEX(fee_head, '(', 1)) AS fee_head
FROM fee_payment_details
ORDER BY fee_head
");
                                                while($row_heads=mysqli_fetch_assoc($query_heads)){
                                                    $clean_head = trim(preg_replace('/\(.*?\)/', '', $row_heads['fee_head']));
                                            ?>
                                            <th><?php echo $clean_head; ?></th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                     <tfoot>
        <tr>
            <th>Total</th>
            <th></th>
            <?php
                $query_heads=mysqli_query($conn,"SELECT DISTINCT TRIM(SUBSTRING_INDEX(fee_head, '(', 1)) AS fee_head
FROM fee_payment_details
ORDER BY fee_head;
");
                while($row_heads=mysqli_fetch_assoc($query_heads)){
            ?>
            <th></th>
            <?php } ?>
        </tr>
    </tfoot>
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
                    var start_date = $('#start_date').val();
                    var end_date = $('#end_date').val();
                var table = $('#salaryTable').DataTable({
                "processing": true,
                "serverSide":true,
                "ajax":{
                    url :"ajax/fee_head_report.php",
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
                    "sSearch": "Search",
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
                },
                  "footerCallback": function ( row, data, start, end, display ) {
        var api = this.api();

        // Loop over each column (skip SL No and Transaction Number)
        api.columns().every(function (colIdx) {
            if (colIdx > 1) {
                var total = this
                    .data()
                    .reduce(function (a, b) {
                        var x = parseFloat(a) || 0;
                        var y = parseFloat(b) || 0;
                        return x + y;
                    }, 0);

                // Update footer
                $(api.column(colIdx).footer()).html(total);
            }
        });
    },
      // ✅ Custom transaction number search
            "initComplete": function () {
                var api = this.api();

                // Replace default search box with custom Transaction Number search
                $('#salaryTable_filter').html(
                    '<label>Search Transaction No: <input type="search" id="txnSearch" class="form-control form-control-sm" placeholder="Enter Transaction Number"></label>'
                );

                // Search only in column 1 (Transaction Number)
                $('#txnSearch').on('keyup change', function () {
                    api.column(1).search(this.value).draw();
                });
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
