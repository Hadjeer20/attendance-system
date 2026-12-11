<?php

// a. Connect to MySQL server
$conn = new mysqli("localhost", "root", "");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully.<br>";

// b. Create the database
$sql = "CREATE DATABASE IF NOT EXISTS attendance";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the attendance database
$conn->select_db("attendance");

// c. Create USER_ACCOUNT table
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "USER_ACCOUNT table created successfully or already exists.<br>";
} else {
    die("Error creating table: " . $conn->error);
}

// d. Display result
if ($conn->query($sql) === TRUE){
    echo "Attendance database initialization completed successfully or alredy exists.";
}else{
    die("Error creating table: " . $conn->error);
}
echo "Attendance database initialization completed successfully.";
$conn->close();

?>