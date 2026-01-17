<?php
    $msg="";
    include_once("include/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>

        #defaulterTable thead th {
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 10;
            border-bottom: 1px solid #ddd;
        }
        .paid { color: green; font-weight: bold; }
        .unpaid { color: red; font-weight: bold; }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include_once('include/sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include_once('include/topbar.php'); ?>
                <div class="container-fluid">
                    <div class="card shadow mb-4 mt-2">
                        <div class="card-header py-3">
                            <h4 class="mt-2 text-center">Dues / Defaulter List</h4>
                        </div>
                        <div class="table-responsive">
                            <div class="card-body">
                                <div id="msg"><?php echo $msg; ?></div>
                                <div class="form-group form-inline row ml-2">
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
                                    <button name="filter" class="col-md-3 btn btn-info btn-user" id="filter">Get Data</button>   
                                </div>
                                <table id="defaulterTable" class="table table-bordered table-striped">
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
            <?php include_once('include/footer.php');?>
        </div>
    </div>
    <?php include_once('include/scrolltotop.php');?>
    <?php include_once('include/script.php');?>

    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

    <script>
    $(document).ready(function() {
   function datatable(){
        var class_id = $('#class_id').val();
        var month = $('#month_filter').val();
        $('#defaulterTable').DataTable({
            "processing": true,
            "language": {
                "processing": '<span style="color:red; font-size:16px;"><i class="fa fa-spinner fa-spin"></i> Loading data, please wait...</span>'
            },
            "serverSide": true,
            "ajax": {
                url :"ajax/dues_defaulter_list2.php",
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
        $('#defaulterTable').DataTable().destroy();
        datatable();
    });
});

    </script>
</body>
</html>
