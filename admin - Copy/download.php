<?php
$folder = "resources/";  // folder containing SQL files

if (!isset($_GET['file'])) {
    die("No file specified.");
}

$filename = basename($_GET['file']);  // secure filter
$filepath = $folder . $filename;

// Validate file
if (!file_exists($filepath)) {
    die("File not found on server.");
}

// Force download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

readfile($filepath);
exit;
?>
