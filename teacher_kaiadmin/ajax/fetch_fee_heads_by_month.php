<?php
include "../include/config.php"; // DB connection $conn

header('Content-Type: application/json');

// Get data from POST
$admission_no = $_POST['admission_no'] ?? '';
$selectedMonths = $_POST['months'] ?? [];

// Response structure
$response = [
    "fees" => [],
    "error" => ""
];

// Basic validation
if (empty($admission_no) || empty($selectedMonths)) {
    $response['error'] = "Admission number or months not provided.";
    echo json_encode($response);
    exit;
}

// Month mapping for April–March academic year
$monthMap = [
    'April'     => '04',
    'May'       => '05',
    'June'      => '06',
    'July'      => '07',
    'August'    => '08',
    'September' => '09',
    'October'   => '10',
    'November'  => '11',
    'December'  => '12',
    'January'   => '01',
    'February'  => '02',
    'March'     => '03'
];

// Convert month names to month numbers
$monthNumbers = array_map(function($m) use ($monthMap) {
    return $monthMap[$m] ?? null;
}, $selectedMonths);

// Remove null values
$monthNumbers = array_filter($monthNumbers);

// Prepare SQL placeholders
$placeholders = implode(',', array_fill(0, count($monthNumbers), '?'));

// Build SQL — adjust table/column names as per your DB
$sql = "
    SELECT fh.id, fh.fee_head, fh.frequency, fh.amount
    FROM fee_heads fh
    INNER JOIN student_allocation sa ON sa.category_id = fh.category_id
    WHERE sa.admission_no = ?
    AND MONTH(fh.due_date) IN ($placeholders)
";

// Prepare & bind parameters
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $response['error'] = "Database error: " . $conn->error;
    echo json_encode($response);
    exit;
}

// Bind params dynamically
$types = "s" . str_repeat("i", count($monthNumbers));
$stmt->bind_param($types, $admission_no, ...$monthNumbers);

// Execute query
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $response['fees'][] = [
        "id"        => $row['id'],
        "fee_head"  => $row['fee_head'],
        "frequency" => $row['frequency'],
        "amount"    => (float) $row['amount']
    ];
}

// Output JSON
echo json_encode($response);
