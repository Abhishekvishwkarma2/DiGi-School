<?php
include_once('include/config.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete record
    $sql = "DELETE FROM master_fee_head_group WHERE fee_head_group_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        // Redirect back to the page that lists the fee heads
        header("Location: fee_heads.php"); 
        exit;
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
}
?>
