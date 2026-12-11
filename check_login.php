
<?php
// Implemented by: Menzer Hafidha G4

// Only accept form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

// 1. Connect to the attendance database
$conn = new mysqli("localhost", "root", "", "attendance");
if ($conn->connect_error) {
    die("Connection failed.");
}

// 2. Extract username and password
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// 3. Search for the user
$stmt = $conn->prepare("SELECT user_id, username, password, role FROM user_account WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();   // null if no user found

// 4. Verify the password (only if the user exists)
if ($user && password_verify($password, $user['password'])) {

    // 5. Start session, regenerate ID, store session variables
    session_start();
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];

    $stmt->close();
    $conn->close();

    // Redirect according to role
    if ($user['role'] === 'student') {
        header("Location: student.php");
    } elseif ($user['role'] === 'prof') {
        header("Location: professor.php");
    } elseif ($user['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: login.php?error=1");
    }
    exit();
}

// 6. Same message for unknown user and wrong password
$stmt->close();
$conn->close();
header("Location: login.php?error=1");
exit();
