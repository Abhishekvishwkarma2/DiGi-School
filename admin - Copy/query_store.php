<?php
// Database server credentials
$servername = "localhost";
$username   = "root"; // Change if your MySQL username is different
$password   = "";     // Change if you have a MySQL password
//$db   = "digi_school";
// Create connection (no database selected yet)
$conn = new mysqli($servername, $username, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create database
    $dbname = "digi_school";
    $sql = "CREATE DATABASE $dbname";
    $query=mysqli_query($conn,$sql);
// create table country 
    $sql_country = "CREATE TABLE IF NOT EXISTS country (
        country_id INT AUTO_INCREMENT PRIMARY KEY,
        country_name VARCHAR(100) NOT NULL,
        isd_code VARCHAR(10) NOT NULL
    )";
    if ($conn->query($sql_country) === TRUE) {
        echo "Table 'country' created successfully<br>";
    } else {
        die("Error creating country table: " . $conn->error);
    }
    // 3. Create State Table (FK → country_id)
$sql_state = "CREATE TABLE IF NOT EXISTS state (
    state_id INT AUTO_INCREMENT PRIMARY KEY,
    country_id INT NOT NULL,
    state_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id) ON DELETE CASCADE
)";
if ($conn->query($sql_state) === TRUE) {
    echo "Table 'state' created successfully<br>";
} else {
    die("Error creating state table: " . $conn->error);
}
// 4. Create City Table (FK → state_id & country_id)
$sql_city = "CREATE TABLE IF NOT EXISTS city (
    city_id INT AUTO_INCREMENT PRIMARY KEY,
    country_id INT NOT NULL,
    state_id INT NOT NULL,
    city_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (country_id) REFERENCES country(country_id) ON DELETE CASCADE,
    FOREIGN KEY (state_id) REFERENCES state(state_id) ON DELETE CASCADE
)";
if ($conn->query($sql_city) === TRUE) {
    echo "Table 'city' created successfully<br>";
} else {
    die("Error creating city table: " . $conn->error);
}
//TAble Company MAster Info
$sql = "CREATE TABLE master_company_info (
            company_id int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            company_name varchar(100) NOT NULL ,
            address text DEFAULT NULL,
            country varchar(50) DEFAULT NULL,
            state varchar(50) DEFAULT NULL,
            city varchar(50) DEFAULT NULL,
            pincode varchar(6) DEFAULT NULL,
            tax_no CHAR(15) DEFAULT NULL,
            pan_no CHAR(10) DEFAULT NULL,
            mobile varchar(15) DEFAULT NULL,
            phone varchar(15) DEFAULT NULL,
            email varchar(200) DEFAULT NULL,
            session varchar(50) DEFAULT NULL,
            books_start_on varchar(50) DEFAULT NULL,
            year_closing_date varchar(50) DEFAULT NULL,
            school_logo varchar(200) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    $query=mysqli_query($conn,$sql);
    // Execute query
    if ($query) {
        echo "Master Company Info created successfully";
    } else {
        echo "Error creating database: " . $conn->error;
    }
//table master admin
$sql = "CREATE TABLE master_admin (
            admin_id int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name varchar(100) NOT NULL ,
            username text DEFAULT NULL,
            password varchar(50) DEFAULT NULL,
            role varchar(50) DEFAULT NULL,
            created_at datetime NOT NULL DEFAULT current_timestamp(),
            updated_at datetime DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    $query=mysqli_query($conn,$sql);
    // Execute query
    if ($query) {
        echo "Master Admin created successfully";
    } else {
        echo "Error creating database: " . $conn->error;
    }
// $sql = "CREATE TABLE master_company_info (
//             id int(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
//             company_name varchar(50) NOT NULL ,
//             address varchar(100) DEFAULT NULL,
//             country varchar(100) DEFAULT NULL,
//             state  varchar(100) DEFAULT NULL,
//             city text DEFAULT NULL,
//             pincode text DEFAULT NULL,
//             tax_no varchar(100) DEFAULT NULL,
//             pan_no varchar(50) DEFAULT NULL,
//             mobile varchar(50) DEFAULT NULL,
//             phone varchar(100) DEFAULT NULL,
//             email varchar(50) DEFAULT NULL,
//             session varchar(50) DEFAULT NULL,
//             books_start_on varchar(100) DEFAULT NULL,
//             year_closing_date varchar(50) DEFAULT NULL,
//             created_at datetime NOT NULL DEFAULT current_timestamp(),
//             updated_at datetime DEFAULT NULL,
//         ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
// 2. Create ISD Table (country codes)
// if ($conn->query($sql_isd) === TRUE) {
//     echo "Table 'isd_codes' created successfully<br>";
// } else {
//     die("Error creating isd_codes table: " . $conn->error);
// }
// $query=mysqli_query($conn,$sql);
// // Execute query
// if ($query) {
//     echo "Master Company Info created successfully";
// } else {
//     echo "Error creating database: " . $conn->error;
// }


$sql_country = "CREATE TABLE IF NOT EXISTS country (
    country_id INT AUTO_INCREMENT PRIMARY KEY,
    country_name VARCHAR(100) NOT NULL,
    isd_code VARCHAR(10) NOT NULL
)";
if ($conn->query($sql_country) === TRUE) {
    echo "Table 'country' created successfully<br>";
} else {
    die("Error creating country table: " . $conn->error);
}

// Close connection
$conn->close();
?>
