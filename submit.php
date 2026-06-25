<?php
// Database connection
include("dbconnection.php");

// Get and sanitize POST data
$name = htmlspecialchars(strip_tags(trim($_POST['name'])));
$email = htmlspecialchars(strip_tags(trim($_POST['email'])));
$message = htmlspecialchars(strip_tags(trim($_POST['message'])));

// Basic validation
if (empty($name) || empty($email) || empty($message)) {
    echo "<script>alert('All fields are required.'); window.history.back();</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format.'); window.history.back();</script>";
    exit();
}

// Prepare and execute insert statement
$query = "INSERT INTO contact (name, email, message) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Thank you! Your message has been sent.'); window.location.href='contactus.php';</script>";
} else {
    echo "<script>alert('Something went wrong. Please try again later.'); window.history.back();</script>";
}

// Close connections
mysqli_stmt_close($stmt);
mysqli_close($connection);
?>
