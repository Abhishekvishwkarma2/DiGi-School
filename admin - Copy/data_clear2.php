<?php
include_once('include/config.php');

$msg = "";
// Fetch all tables in the database
// Define which tables you want to show
$allowed_tables = [
    "Student Table"   => "master_student",
    "Teacher Table"   => "master_teacher",
    "Attendance Table"=> "attendance"
];
// $tables = [];
// $result = mysqli_query($conn, "SHOW TABLES");
// while ($row = mysqli_fetch_array($result)) {
//     $tables[] = $row[0];
// }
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
                            <h4 class="mt-2 text-center">Manage Database</h4>
                        </div>
                        <div class="table-responsive">
                        <div class="card-body">
                            <div class="">
                                <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                             <button type="submit" class="btn btn-success" name="truncate_selected" onclick="return confirm('Are you sure want to clean all data from tables?')">Clear Tables Data</button>
        <button type="submit" name="drop_selected" class="btn btn-primary" onclick="return confirm('Drop selected tables? This will delete structure & data!')">Delete Table</button>
        
                                <table class="table table-bordered display nowrap" id="salaryTable" class="display">
                                    <tr>
                <th>Select</th>
                <th>Table Name</th>
            </tr>
            <?php foreach ($allowed_tables as $ui_name => $db_table) { ?>
            <tr>
                <td><input type="checkbox" name="selected_tables[]" value="<?php echo $db_table; ?>"></td>
                <td><?php echo $ui_name; ?></td>
            </tr>
            <?php } ?>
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
</body>
</html>
<?php
// ✅ Handle truncate
if (isset($_POST['truncate_selected']) && !empty($_POST['selected_tables'])) {
    foreach ($_POST['selected_tables'] as $table) {
        if (in_array($table, $allowed_tables)) { // extra safety
            $sql = "TRUNCATE TABLE `$table`";
            mysqli_query($conn, $sql);
        }
    }
    echo "<p>Selected tables truncated successfully!</p>";
}

// ✅ Handle drop
if (isset($_POST['drop_selected']) && !empty($_POST['selected_tables'])) {
    foreach ($_POST['selected_tables'] as $table) {
        if (in_array($table, $allowed_tables)) {
            $sql = "DROP TABLE `$table`";
            mysqli_query($conn, $sql);
        }
    }
    echo "<p>Selected tables dropped successfully!</p>";
}
?>