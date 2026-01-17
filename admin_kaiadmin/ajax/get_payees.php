<?php
include_once('../include/config.php');

$term = isset($_GET['term']) ? mysqli_real_escape_string($conn, $_GET['term']) : '';

$data = [];
if ($term != "") {
    $sql = "SELECT payee_id, payee_name, address, contact 
            FROM master_payee 
            WHERE payee_name LIKE '%$term%' 
            ORDER BY payee_name LIMIT 10";
    $res = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = [
            'id' => $row['payee_id'],
            'label' => $row['Payee_name'],
            'value' => $row['Payee_name'],
            'address' => $row['address'],
            'contact' => $row['contact']
        ];
    }
}

echo json_encode($data);
?>
