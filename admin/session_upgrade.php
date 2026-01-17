<?php
include_once('include/config.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
    <style>
        .table-responsive {
            max-height: 500px;
            overflow-y: auto;
        }
        #salaryTable thead th {
            position: sticky;
            top: 0;
            background-color: #fff;
            z-index: 10;
            border-bottom: 1px solid #ddd;
        }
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
                        <h4 class="mt-2 text-center">Session Upgrade</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                 <div class="d-flex justify-content-end mb-3">
        <a href="create_session.php" class="btn btn-success">Session Create</a>
    </div>
                                <div class="form-group form-inline row ml-2">
                                    <select class="col-md-3 form-control" name="class_id" id="class_id">
                                        <option value="">Choose Class</option>
                                        <?php
                                        $query_class=mysqli_query($conn,"SELECT * FROM `master_class`");
                                        while($row_class=mysqli_fetch_assoc($query_class)){
                                            echo "<option value='".$row_class['class']."'>".$row_class['class']."</option>";
                                        }
                                        ?>
                                    </select>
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
                                <button name="filter" class="btn btn-info btn-user btn-block" id="filter">Get Data</button>

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered" id="salaryTable">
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
                            </form>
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
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>

<script>
$(document).ready(function() {

    function datatable(){
        var class_id = $('#class_id').val();
        $('#salaryTable').DataTable({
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
        $('#salaryTable').DataTable().destroy();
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
