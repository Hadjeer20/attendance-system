<?php

// 1. Receive the email sent by the AJAX request
$email = $_POST['email'];

// 2. Connect to MySQL
$conn = new mysqli("localhost", "root", "");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Connect to the attendance database
$conn->select_db("attendance");

// 4. Check whether the email already exists
$sql = "SELECT user_id FROM user_account WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

// 5. Return the appropriate response
if ($result->num_rows > 0) {
    echo "Email already used";
} else {
    echo "Email available";
}

// Close
$stmt->close();
$conn->close();

?>