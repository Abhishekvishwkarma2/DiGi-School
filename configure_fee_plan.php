<?php
include_once('config.php');

// Fetch fee heads, classes, categories
$fee_heads = $conn->query("SELECT * FROM fee_heads");
$classes = $conn->query("SELECT * FROM classes");
$categories = $conn->query("SELECT * FROM categories");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fee_head_id = $_POST['fee_head_id'];
    $fee_value = $_POST['fee_value'];
    $class_ids = $_POST['class_ids'] ?? [];
    $category_ids = $_POST['category_ids'] ?? [];

    foreach ($class_ids as $class_id) {
        foreach ($category_ids as $category_id) {
            // Check duplicate
            $check = $conn->prepare("SELECT id FROM fee_plan_config WHERE fee_head_id=? AND class_id=? AND category_id=?");
            $check->bind_param("iii", $fee_head_id, $class_id, $category_id);
            $check->execute();
            $check->store_result();

            if ($check->num_rows == 0) {
                $stmt = $conn->prepare("INSERT INTO fee_plan_config (fee_head_id, class_id, category_id, fee_value) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $fee_head_id, $class_id, $category_id, $fee_value);
                $stmt->execute();
            }
        }
    }

    echo "<script>alert('Fee plan saved successfully!'); window.location='configure_fees_plan.php';</script>";
} else {
    echo "Invalid access!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Configure Fees Plan</title>
    <style>
        label { font-weight: bold; display: block; margin-top: 10px; }
        .box { border: 1px solid #ccc; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Configure Fees Plan</h2>

    <form method="post" action="configure_fee_plan.php">
        <label>Select Fees Heading</label>
        <select name="fee_head_id" required>
            <option value="">-- Select --</option>
            <?php while($row = $fee_heads->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>"><?= $row['fee_heading'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Fees Value</label>
        <input type="number" name="fee_value" step="0.01" required>

        <div class="box">
            <label>Choose Classes</label>
            <?php while($row = $classes->fetch_assoc()): ?>
                <input type="checkbox" name="class_ids[]" value="<?= $row['id'] ?>"> <?= $row['class_name'] ?><br>
            <?php endwhile; ?>
        </div>

        <div class="box">
            <label>Choose Categories</label>
            <?php while($row = $categories->fetch_assoc()): ?>
                <input type="checkbox" name="category_ids[]" value="<?= $row['id'] ?>"> <?= $row['category_name'] ?><br>
            <?php endwhile; ?>
        </div>

        <button type="submit">Save Plan</button>
    </form>
</body>
</html>
