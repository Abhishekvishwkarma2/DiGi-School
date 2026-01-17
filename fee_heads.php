<?php
include_once('config.php');
    ?>
    <h2>Create Fee Heading</h2>
<form method="POST" action="save_fee_head.php">
    <label>Fees Heading</label>
    <input type="text" name="fee_heading" required>

    <label>Group Name</label>
    <select name="group_name" required>
        <option value="General">General</option>
        <!-- Add more groups here -->
    </select>

    <label>Frequency</label>
    <select name="frequency" required>
        <option value="Annual">Annual</option>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <!-- More if needed -->
    </select>

    <label>Account Name</label>
    <select name="account_name" required>
        <option value="Admission Fees">Admission Fees</option>
        <option value="Tuition Fees">Tuition Fees</option>
        <!-- Add more -->
    </select>

    <label>Select Months:</label><br>
    <?php
    $months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    foreach ($months as $month) {
        echo "<label><input type='checkbox' name='months[]' value='$month'> $month </label> ";
    }
    ?>
    
    <br><br>
    <input type="submit" name="save_fee_head" value="Save">
</form>
<table border='1'>
<tr><th>Fees Heading</th><th>Group</th><th>Frequency</th><th>Account</th><th>Months</th></tr>
<?php
$result = $conn->query("SELECT * FROM fee_heads");
    while ($row = $result->fetch_assoc()) {
?>
    <tr>
        <td><?php echo $row['fee_heading'] ?></td>
        <td><?php echo $row['group_name'] ?></td>
        <td><?php echo $row['frequency'] ?></td>
        <td><?php echo $row['account_name'] ?></td>
        <td><?php echo $row['months'] ?></td>
    </tr>
    <?php
}
?>
</table>
