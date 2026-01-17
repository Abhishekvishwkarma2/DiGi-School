<?php
include("../include/config.php"); // your database connection

$sql = "SELECT class, COUNT(*) AS count FROM master_student_details GROUP BY class ORDER BY class ASC";
$result = mysqli_query($conn, $sql);

$data = [
    'labels' => [],
    'counts' => []
];

while($row = mysqli_fetch_assoc($result)) {
    $data['labels'][] = $row['class'];
    $data['counts'][] = (int)$row['count'];
}

echo json_encode($data);
?>
