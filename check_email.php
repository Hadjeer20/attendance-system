<?php
// Implemented by: kadri hadjer g3
$email = trim($_POST["email"] ?? "");

if ($email === "") {
    echo "invalid";
    exit;
}

try {
   
    $conn = mysqli_connect("localhost", "root", "", "attendance");

    $stmt = mysqli_prepare($conn, "SELECT user_id FROM user_account WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    echo (mysqli_stmt_num_rows($stmt) > 0) ? "taken" : "available";
} catch (mysqli_sql_exception $e) {
    echo "error";
}
