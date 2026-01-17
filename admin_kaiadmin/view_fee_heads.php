<?php
include_once('include/config.php');

$msg = "";


if (isset($_POST['save_fee_head'])) {
    $fee_heading = $_POST['fee_heading'];
    $group_name = $_POST['group_name'];
    // $frequency = $_POST['frequency'];
    // $account_name = $_POST['account_name'];
    $months = isset($_POST['months']) ? implode(",", $_POST['months']) : "";

    $sql = "INSERT INTO master_fee_head_group (fee_head, group_name, month)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $fee_heading, $group_name, $months);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Fee head saved successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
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
						<h3 class="fw-bold mb-3">View Fee Heads</h3>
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
								<a href="#">Configuration Master</a>
							</li>
							<li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">Fee Head</a>
							</li>
                            <li class="separator">
								<i class="icon-arrow-right"></i>
							</li>
							<li class="nav-item">
								<a href="#">View Fee Heads</a>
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
                                 <?php echo $msg; ?>
                            <?php
                            $id = $_REQUEST['id'];
$sql="SELECT * FROM `master_fee_head_group` WHERE `fee_head_group_id`='$id'";
$query = mysqli_query($conn,$sql); 
$row = mysqli_fetch_assoc($query);

?>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                                <label>Fees Heading</label>
                                <input type="text" name="fee_heading" class="form-control mb-2" value="<?php echo $row['fee_head']?>" readonly>

                                <label>Group Name</label>
                                <input type="text" name="group_name" class="form-control mb-2" value="<?php echo $row['group_name']?>" readonly>

                              

                                <label><strong>Select Months</strong></label>
<div class="mb-3">
    <?php
    $allMonths = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                  "Nov", "Dec", "Jan", "Feb", "Mar"];

    // Explode saved months into array
    $savedMonths = !empty($row['month']) ? explode(",", $row['month']) : [];

    foreach ($allMonths as $month) {
        $checked = in_array($month, $savedMonths) ? "checked" : "";
        $disabled = in_array($month, $savedMonths) ? "disabled" : "";
        echo "<div class='form-check form-check-inline'>
                <input class='form-check-input' type='checkbox' name='months[]' value='$month' id='month_$month' $checked $disabled>
                <label class='form-check-label' for='month_$month'>$month</label>
              </div>";
    }
    ?>
</div>
                            

                              
                            </form>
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
    // Select all months functionality
    $('#selectAllMonths').on('change', function () {
        $('.month-checkbox').prop('checked', this.checked);
    });
    $('.month-checkbox').on('change', function () {
        if (!this.checked) {
            $('#selectAllMonths').prop('checked', false);
        } else if ($('.month-checkbox:checked').length === $('.month-checkbox').length) {
            $('#selectAllMonths').prop('checked', true);
        }
    });
});
</script>
</body>
</html>