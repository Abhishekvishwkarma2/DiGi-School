<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "digi_school";

$conn = mysqli_connect($host, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";

// Define allowed tables for safety
$allowed_tables = [];
$result = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_array($result)) {
    $allowed_tables[] = $row[0];
}

// Handle truncate
if (isset($_POST['truncate_selected']) && !empty($_POST['selected_tables'])) {
    foreach ($_POST['selected_tables'] as $table) {
        if (in_array($table, $allowed_tables)) {
            mysqli_query($conn, "TRUNCATE TABLE `$table`");
        }
    }
    $msg = "Selected tables truncated successfully!";
}

// Handle drop
if (isset($_POST['drop_selected']) && !empty($_POST['selected_tables'])) {
    foreach ($_POST['selected_tables'] as $table) {
        if (in_array($table, $allowed_tables)) {
            mysqli_query($conn, "DROP TABLE `$table`");
            // Remove from allowed tables so it won't show again
            $key = array_search($table, $allowed_tables);
            if ($key !== false) unset($allowed_tables[$key]);
        }
    }
    $msg = "Selected tables dropped successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Database</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        .table-responsive { max-height: 500px; overflow-y: auto; overflow-x: auto; }
        #salaryTable thead th { position: sticky; top: 0; background-color: #fff; z-index: 10; }
    </style>
</head>
<body>
    <div class="table-responsive">
        <h2>Manage Database</h2>
        <div id="msg"><?php echo $msg; ?></div>
        <form method="post" action="">
            <button type="submit" name="truncate_selected" onclick="return confirm('Are you sure want to clear all data from selected tables?')">Clear Tables Data</button>
            <button type="submit" name="drop_selected" onclick="return confirm('Drop selected tables? This will delete structure & data!')">Delete Table</button>

            <table id="salaryTable" class="display">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Table Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allowed_tables as $table) { ?>
                        <tr>
                            <td><input type="checkbox" name="selected_tables[]" value="<?php echo $table; ?>"></td>
                            <td><?php echo $table; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // $('#salaryTable').DataTable({
            //     "scrollX": true
            // });
        });
    </script>
</body>
</html>
