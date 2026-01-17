<?php
include_once('../include/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'];

    if ($action === 'view' && $id > 0) {
        $sql = "SELECT *,fh.fee_head FROM fee_plan_config INNER JOIN master_fee_head_group fh ON fh.fee_head_group_id=fee_plan_config.fee_head_id WHERE id = '$id'";
        $query=mysqli_query($conn,$sql);
        
        if ($row = mysqli_fetch_assoc($query)) {
            echo json_encode($row);
        } else {
            echo json_encode(['error' => 'Class not found']);
        }
        exit;
    }
}

echo json_encode(['error' => 'Invalid request']);
