<?php
// 1. Connect to MySQL server
$conn = new mysqli("localhost", "root", "");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Select the attendance database
$conn->select_db("attendance");

// 3. Extract form data
$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$role = $_POST['role'];
$email = $_POST['email'];

// 4. Validate submitted data

// Check that all fields are filled
if (empty($username) || empty($password) || empty($confirm_password) || empty($role) || empty($email)) {
    die("Error: All fields are required.");
}

// Check that passwords match
if ($password !== $confirm_password) {
    die("Error: Passwords do not match.");
}

// 5. Check username availability

$sql = "SELECT user_id FROM user_account WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    die("Error: Username already exists.");
}

$stmt->close();

// 6. Insert the new user

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO user_account (username, password, email, role)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $hashed_password, $email, $role);

if ($stmt->execute()) {
    echo "Account created successfully!";
} else {
    echo "Error creating account: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();

?>