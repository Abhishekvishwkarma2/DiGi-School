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
                            <h4 class="text-center mt-3">Fee Heads</h4>
                        </div>
                        <div class="card-body">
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
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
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
