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
    <style>
        .school_logo{
        width:50px;
    }
    </style>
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
						<h3 class="fw-bold mb-3">Fee Heads</h3>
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
								<a href="#">Fee Heads</a>
							</li>
						</ul>
					</div>
					<div class="row">
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<!-- <div class="card-header">
									<button type="button" class="btn btn-primary float-right mt-1" data-toggle="modal" data-target="#addClassModal">
    + Add Class
</button>
								</div> -->
                  				<div class="card-body">
                                       <div id="msg"><?php echo $msg; ?></div>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                            
                                <div class="row mb-3">
                                    <div class="col-md-12 ms-md-auto py-2 py-md-0">
                                        <?php echo $msg; ?>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                                <label>Fees Heading</label>
                                <input type="text" name="fee_heading" required class="form-control mb-2">

                                <label>Group Name</label>
                                <select name="group_name" required class="form-control mb-2">
                                    <option value="General">General</option>
                                </select>

                              

                                <label><strong>Select Months</strong></label>
                                <div class="dropdown mb-3">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Choose Months
                                    </button>
                                    <ul class="dropdown-menu p-3" style="max-height:300px; overflow-y:auto; width:250px;">
                                        <?php
                                        $months = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                                                   "Nov", "Dec", "Jan", "Feb", "Mar"];
                                        foreach ($months as $i => $month) {
                                            echo "<li><div class='form-check'>
                                                    <input class='form-check-input month-checkbox' type='checkbox' name='months[]' value='$month' id='month_$i'>
                                                    <label class='form-check-label' for='month_$i'>$month</label>
                                                </div></li>";
                                        }
                                        ?>
                                    </ul>
                                </div>

                                <button name="save_fee_head" class="btn btn-info btn-user btn-block">Save Fee Head</button>
                            </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                 <table border='1' class="table table-bordered mt-3">
                                <tr>
                                    <th>Fees Heading</th><th>Group</th><th>Frequency</th><th>Account</th><th>Months</th><th>Actions</th>
                                </tr>
                                <?php
                                $result = $conn->query("SELECT * FROM master_fee_head_group");
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <td>{$row['fee_head']}</td>
                                            <td>{$row['group_name']}</td>
                                            <td>{$row['frequency']}</td>
                                            <td>{$row['account_name']}</td>
                                            <td>{$row['month']}</td>
                                            <td>
                                                <a href='view_fee_heads.php?id={$row['fee_head_group_id']}' class='btn btn-info btn-sm'><i class='fas fa-eye'></i></a>
                                               
                                                <a href='delete_fee_heads.php?id={$row['fee_head_group_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this fee head?\")'><i class='fas fa-trash'></i></a>
                                            </td>
                                          </tr>";
                                }
                                ?>
                            </table>
                                </div>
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
</script>
</body>
</html>