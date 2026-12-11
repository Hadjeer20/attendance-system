
<?php
// Implemented by: Menzer Hafidha G4
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>User Login</h2>

    <?php if ($error): ?>
        <p style="color: red;">Invalid username or password.</p>
    <?php endif; ?>

    <form action="check_login.php" method="POST">

        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>

        <br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>