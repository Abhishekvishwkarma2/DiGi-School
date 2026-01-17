<?php
include_once('config.php');

$result = $conn->query("SELECT * FROM fee_heads");

echo "<table border='1'>
<tr><th>Fees Heading</th><th>Group</th><th>Frequency</th><th>Account</th><th>Months</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['fee_heading']}</td>
        <td>{$row['group_name']}</td>
        <td>{$row['frequency']}</td>
        <td>{$row['account_name']}</td>
        <td>{$row['months']}</td>
    </tr>";
}
echo "</table>";
?>
