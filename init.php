<?php
// Implemented by:kadri hadjar g3

try {
    $conn = mysqli_connect("localhost", "root", "");
    echo "Connected to MySQL server.<br>";

    
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS attendance");
    echo "Database 'attendance' is ready.<br>";
    mysqli_select_db($conn, "attendance");

   
    $sql = "CREATE TABLE IF NOT EXISTS user_account (
                user_id  INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50)  NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                email    VARCHAR(255) NOT NULL UNIQUE,
                role     ENUM('student','prof','admin') NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $sql);
    echo "Table 'user_account' is ready.<br>";

    
    echo "<strong>Initialization completed successfully.</strong>";
} catch (mysqli_sql_exception $e) {
    echo "<strong>Error:</strong> " . $e->getMessage();
}
