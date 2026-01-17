<?php
include_once('../include/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($action === 'view' && $id > 0) {
        $sql = "SELECT * FROM `master_family` WHERE `family_id` = '$id'";
        $query=mysqli_query($conn,$sql);
        
        if ($row = mysqli_fetch_assoc($query)) {
            echo json_encode($row);
        } else {
            echo json_encode(['error' => 'Family not found']);
        }
        exit;
    }
}

echo json_encode(['error' => 'Invalid request']);
