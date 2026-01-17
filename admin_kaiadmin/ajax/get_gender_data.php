<?php
include("../include/config.php"); // your database connection

$sql = "SELECT gender, COUNT(*) AS count FROM master_student_details GROUP BY gender";
$result = mysqli_query($conn, $sql);

$data = [
    'labels' => [],
    'counts' => []
];

while($row = mysqli_fetch_assoc($result)) {
    $data['labels'][] = $row['gender'];
    $data['counts'][] = (int)$row['count'];
}

echo json_encode($data);
?>
