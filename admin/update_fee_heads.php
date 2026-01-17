<?php
include_once('include/config.php');

$msg = "";

$id = $_REQUEST['id'];
if (isset($_POST['save_fee_head'])) {
     $fee_head_id = $_POST['fee_head_id'];
    $fee_heading = $_POST['fee_heading'];
    $group_name = $_POST['group_name'];
    // Uncomment if you have these fields
    // $frequency = $_POST['frequency'];
    // $account_name = $_POST['account_name'];
    
    // Combine selected months
    $months = isset($_POST['months']) ? implode(",", $_POST['months']) : "";

    // Update query
    $sql = "UPDATE master_fee_head_group 
            SET fee_head = ?, 
                group_name = ?, 
                month = ?, 
                updated_at = NOW() 
            WHERE fee_head_group_id = '$fee_head_id'";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $fee_heading, $group_name, $months, $id);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Fee head Update successfully.</div>";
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
    <!-- Bootstrap CSS (already comes with SB Admin 2, but ensure included) -->
</head>

<body id="page-top">

<div id="wrapper">
    <?php include_once('include/sidebar.php'); ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>

            <div class="container-fluid">
                <div class="row">
                    <div class="card shadow mb-4 mt-2" style="width:100%">
                        <div class="card-header py-3">
                            <h4 class="text-center mt-3">View Fee Heads</h4>
                        </div>
                        <div class="card-body">
                            <?php echo $msg; ?>
                            <?php
                            $id = $_REQUEST['id'];
$sql="SELECT * FROM `master_fee_head_group` WHERE `fee_head_group_id`='$id'";
$query = mysqli_query($conn,$sql); 
$row = mysqli_fetch_assoc($query);

?>
                            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" autocomplete="off">
                                <label>Fees Head ID</label>
                                <input type="text" name="fee_head_id" class="form-control mb-2" value="<?php echo $id; ?>" readonly>
                                <label>Fees Heading</label>
                                <input type="text" name="fee_heading" class="form-control mb-2" value="<?php echo $row['fee_head']; ?>">

                                <label>Group Name</label>
                                <input type="text" name="group_name" class="form-control mb-2" value="<?php echo $row['group_name']; ?>">

                              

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
                              <button name="save_fee_head" class="btn btn-info btn-user btn-block">Update Fee Head</button>

                              
                            </form>

                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once('include/footer.php'); ?>
    </div>
</div>

<?php include_once('include/scrolltotop.php'); ?>
<?php include_once('include/script.php'); ?>

<!-- jQuery + Popper + Bootstrap JS (required for dropdown) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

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
