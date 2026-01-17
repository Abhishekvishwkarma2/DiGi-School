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
						<h3 class="fw-bold mb-3">Create Session</h3>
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
								<a href="#">Create Session</a>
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
</body>
</html>