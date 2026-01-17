<?php
$host = "localhost";
$username = "digischo_db_user25";
$password = "e}_bLq5TzoQO";

// Connect to MySQL
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Run SHOW GRANTS
$sql = "
GRANT ALL PRIVILEGES ON *.* 
TO 'digischo_db_user25'@'localhost' IDENTIFIED BY 'e}_bLq5TzoQO' 
WITH GRANT OPTION;
FLUSH PRIVILEGES;
";

if ($conn->multi_query($sql)) {
    echo "✔ Privileges granted successfully.";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>


