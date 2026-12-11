<?php


$message = "";
$success = false;
$username = $email = $role = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

   
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";
    $role     = $_POST["role"] ?? "";

   
    if ($username === "" || $email === "" || $password === "" || $confirm === "" || $role === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (!in_array($role, ["student", "prof", "admin"], true)) {
        $message = "Invalid role.";
    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";
    } else {
        try {
            
            $conn = mysqli_connect("localhost", "root", "", "attendance");

            
            $stmt = mysqli_prepare($conn,
                "SELECT user_id FROM user_account WHERE username = ? OR email = ?");
            mysqli_stmt_bind_param($stmt, "ss", $username, $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $message = "This username or email is already used.";
            } else {
               
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = mysqli_prepare($conn,
                    "INSERT INTO user_account (username, password, email, role) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($insert, "ssss", $username, $hash, $email, $role);
                mysqli_stmt_execute($insert);

                
                $success = true;
                $message = "Account created successfully. You can now log in.";
                $username = $email = $role = "";
            }
        } catch (mysqli_sql_exception $e) {
            $message = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign up</title>
</head>
<body>
    <h2>Create an account</h2>

    <?php if ($message !== ""): ?>
        <p style="color: <?php echo $success ? 'green' : 'red'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="signup.php">
        <p>
            <label for="username">Username:</label>
            <input type="text" name="username" id="username"
                   value="<?php echo htmlspecialchars($username); ?>">
        </p>
        <p>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email"
                   value="<?php echo htmlspecialchars($email); ?>">
            <span id="emailStatus"></span>
        </p>
        <p>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password">
        </p>
        <p>
            <label for="confirm_password">Confirm password:</label>
            <input type="password" name="confirm_password" id="confirm_password">
        </p>
        <p>
            <label for="role">Role:</label>
            <select name="role" id="role">
                <option value="">-- choose --</option>
                <option value="student" <?php if ($role === "student") echo "selected"; ?>>Student</option>
                <option value="prof"    <?php if ($role === "prof")    echo "selected"; ?>>Professor</option>
                <option value="admin"   <?php if ($role === "admin")   echo "selected"; ?>>Administrator</option>
            </select>
        </p>
        <p><input type="submit" value="Sign up"></p>
    </form>
</body>
</html>