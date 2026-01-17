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

                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <table class="table table-bordered" id="salaryTable">
                                            <thead>
                                                <tr>
                                                    <th>Files</th>
                                                    <th>Date</th>
                                               </tr>
                                            </thead>
   <tbody>
<?php
$folder = "resources/";  // folder where .sql files are stored

if (is_dir($folder)) {

    $files = glob($folder . "*.sql"); // fetch only SQL files

    if (!empty($files)) {

        foreach ($files as $file) {
            $filename = basename($file);
            $date = date("d-M-Y h:i A", filemtime($file)); // modified/downloaded date

            echo "
                <tr>
                    <td>
                        <a href='$file' download class='btn btn-sm btn-primary'>
                            Download
                        </a> 
                        &nbsp; $filename
                    </td>
                    <td>$date</td>
                </tr>
            ";
        }

    } else {
        echo "<tr><td colspan='2' class='text-center text-danger'>No SQL files found</td></tr>";
    }

} else {
    echo "<tr><td colspan='2' class='text-center text-danger'>Resources folder not found</td></tr>";
}
?>
</tbody>

                                        </table>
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
        $('#salaryTable').DataTable();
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
