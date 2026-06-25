<?php
include("dbconnection.php"); // connect to your DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize input
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);
    $full_name = trim($_POST["full_name"]);
    $phone_number = trim($_POST["phone_number"]);
    $created_at = date("Y-m-d H:i:s");
    $updated_at = date("Y-m-d H:i:s");

    // Insert into users table
    $sql = "INSERT INTO users (username, email, password, full_name, phone_number, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "sssssss", $username, $email, $password, $full_name, $phone_number, $created_at, $updated_at);

    if (mysqli_stmt_execute($stmt)) {
        // Success — redirect to login or home
        session_start();
        $_SESSION['username'] = $username;
        header("Location: Home.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($connection);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($connection);
}
?>
