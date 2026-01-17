<?php
include_once("include/config.php"); // $conn = mysqli connection
include_once("payu_config.php");
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Success</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f9f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
    .success-card { max-width: 550px; padding: 30px; border-radius: 20px; text-align: center; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .success-icon { font-size: 60px; color: #28a745; margin-bottom: 15px; }
    .details { text-align: left; margin-top: 20px; }
    .details p { margin: 5px 0; font-size: 16px; }
  </style>
</head>
<body>
  <div class="success-card">
    <div class="success-icon">❌</div>
    <h2 class="text-danger">Payment Failed!</h2>
    <a href="student_fee.php?admission_no=<?php echo $_SESSION['admission_no'] ?>" class="btn btn-outline-primary mt-3">Back</a>
  </div>
</body>
</html>
