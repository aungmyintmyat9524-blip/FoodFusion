<?php
session_start();
include("dbconnection.php"); // DB connection file

$error = "";

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Check if user exists by email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Compare hashed password
        if (password_verify($password, $row["password"])) {
            // Success! Set session and redirect
            $_SESSION["username"] = $row["username"];
            header("Location: Home.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found with this email.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-red-600 mb-4">Login to FoodFusion</h2>

    <?php if ($error): ?>
      <p class="text-red-500 text-sm mb-4"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="hidden" name="login" value="1" />

      <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" required class="w-full border px-3 py-2 rounded" />
      </div>

      <div>
        <label class="block font-semibold mb-1">Password</label>
        <input type="password" name="password" required class="w-full border px-3 py-2 rounded" />
      </div>

      <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600">Login</button>
    </form>

    <p class="text-center mt-4 text-sm text-gray-600">
      Don't have an account?
      <a href="register.php" class="text-red-500 hover:underline">Register</a>
    </p>
  </div>

</body>
</html>
