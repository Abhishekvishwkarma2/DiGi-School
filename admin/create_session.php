<?php
include_once('include/config.php');
$msg = "";

if (isset($_POST['create'])) {
    $session = trim($_POST['session']);   // e.g. 2025_26
    $session = preg_replace("/[^0-9_]/", "", $session); // allow only digits & underscore

    if ($session != "") {
        $host = "localhost";
       $username="digischo_db_user25";
    $password="e}_bLq5TzoQO";
        // Connect to MySQL
        $conn = mysqli_connect($host, $username, $password);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Old master DB
        $oldDB = "digischo_school_db";

        // New DB name
        $newDB = $session;

        // Create new DB
        $sql = "CREATE DATABASE IF NOT EXISTS `$newDB`";
        if (mysqli_query($conn, $sql)) {
            
            // Connect both DBs
            $connOld = new mysqli($host, $username, $password, $oldDB);
            $connNew = new mysqli($host, $username, $password, $newDB);
            // Disable FK checks to avoid errors
            $connNew->query("SET FOREIGN_KEY_CHECKS=0");

            // Get tables from old DB
            $tables = $connOld->query("SHOW TABLES");
            while ($row = $tables->fetch_array()) {
                $table = $row[0];

                // Create table structure in new DB
                $create = $connOld->query("SHOW CREATE TABLE `$table`")->fetch_array()[1];
                $connNew->query("DROP TABLE IF EXISTS `$table`");
                $connNew->query($create);

                // Copy data into new DB
                $connNew->query("INSERT INTO `$table` SELECT * FROM `$oldDB`.`$table`");
            }

            echo "<script>
                alert('✅ Session Created & Data Copied Successfully! Please Login');
                window.location.href='index.php';
            </script>";
            exit;

        } else {
            $msg = '<div class="alert alert-danger">❌ Session Not Created</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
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
                        <h4 class="mt-2 text-center">Create Session</h4>
                    </div>
                    <div class="table-responsive">
                        <div class="card-body">
                            <div id="msg"><?php echo $msg; ?></div>

                            <form method="post" action="" autocomplete="off">
                                <label>Enter Session (e.g. 2025_26):</label>
                                <input type="text" name="session" required>
                                <button type="submit" name="create">Create</button>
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
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

</body>
</html>
