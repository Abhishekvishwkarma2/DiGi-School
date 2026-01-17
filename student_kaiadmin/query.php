<?php
$host = "localhost"; 
$username = "digischo_db_user25"; 
$password = "e}_bLq5TzoQO"; 
$db = "digischo_school_db"; 

$conn = mysqli_connect($host, $username, $password, $db);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT head_name, fee_value FROM payment_gateway_charge WHERE `payment_gateway_charge_id`=1";
    $query=mysqli_query($conn,$sql);
    // Execute query
    // if ($query) {
    //     echo "Master House created successfully";
    // } else {
    //     echo "Error creating database: " . $conn->error;
    // }
while($row=mysqli_fetch_assoc($query)){
    print_r($row);
}
// Close connection
// $conn->close();
?>
