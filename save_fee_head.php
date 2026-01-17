
    <?php
include_once('config.php');

if (isset($_POST['save_fee_head'])) {
    $fee_heading = $_POST['fee_heading'];
    $group_name = $_POST['group_name'];
    $frequency = $_POST['frequency'];
    $account_name = $_POST['account_name'];
    $months = isset($_POST['months']) ? implode(",", $_POST['months']) : "";

    $sql = "INSERT INTO fee_heads (fee_heading, group_name, frequency, account_name, months)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $fee_heading, $group_name, $frequency, $account_name, $months);

    if ($stmt->execute()) {
        echo "Fee head saved successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
