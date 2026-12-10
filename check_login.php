
<?php
//student:Menzer Hafidha G4

// Connect to the attendance database
$conn = new mysqli("localhost", "root", "", "attendance");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Extract username and password
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Search for the user
$sql = "SELECT * FROM user_account WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

// Check if the user exists
if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    // Verify the password
    if (password_verify($password, $user['password'])) {

        // Start session and regenerate session ID
        session_start();
        session_regenerate_id(true);

        // Store user information in session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect according to user role
        if ($user['role'] == 'student') {
            header("Location: student.php");

        } elseif ($user['role'] == 'prof') {
            header("Location: professor.php");

        } elseif ($user['role'] == 'admin') {
            header("Location: admin.php");
        }

        exit();

    } else {
        echo "Incorrect password!";
    }

} else {
    echo "User not found!";
}

// Close connection
$stmt->close();
$conn->close();

?>
