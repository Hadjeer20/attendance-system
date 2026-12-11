<?php

 session_start();

 if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
 }

 if ($_SESSION['role'] !== 'prof') {
    if ($_SESSION['role'] === 'student') {
        header("Location: student.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: login.php");
    }
    exit();
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Management</title>
</head>
<body>
    <h2>Session Management</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>.</p>
    <p>Only professors can see this page.</p>
</body>
</html>