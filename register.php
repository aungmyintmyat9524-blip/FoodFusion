<?php session_start(); ?><?php
include("dbconnection.php");

$error = "";

// Handle login form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["username"] = $row["username"];
            header("Location: Home.php"); // or refresh same page
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800 font-sans leading-relaxed min-h-screen flex flex-col">

  <!-- Header / Navigation -->
  <header class="bg-red-500 text-white p-6 shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <h1 class="text-3xl font-bold">FoodFusion</h1>
      <nav class="space-x-4 flex items-center">
        <a href="Home.php" class="hover:underline">Home</a>
        <a href="recipes.php" class="hover:underline">Recipes</a>
        <a href="aboutus.php" class="font-semibold">About Us</a>
        <a href="contactus.php" class="hover:underline">Contact</a
        <a href="community_cookbook.php" class="hover:underline">Community Cookbook</a>
<a href="Culinary_Resources.php" class="hover:underline">Culinary Resources</a>
<a href="Educational_Resources.php" class="hover:underline">Educational Resources</a> 
        <?php if (isset($_SESSION['username'])): ?>
  <div class="flex items-center space-x-4 ml-6">
    <span
      class="font-semibold text-white bg-green-600
             px-5 py-2 rounded-lg tracking-wide select-none cursor-default
             shadow-md
             hover:bg-green-700 transition-colors duration-300"
      title="Logged in as <?= htmlspecialchars($_SESSION['username']) ?>"
    >
      <?= htmlspecialchars($_SESSION['username']) ?>
    </span>
    <form action="logout.php" method="POST" class="inline">
      <button
        type="submit"
        name="logout"
        class="bg-white text-red-600 px-5 py-2 rounded-lg shadow-md
               hover:text-black hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-colors duration-300"
        aria-label="Logout"
      >
        Logout
      </button>
    </form>
  </div>
<?php else: ?>
  <button
    onclick="document.getElementById('loginModal').classList.remove('hidden')"
    class="ml-6 transition-colors duration-300 bg-white border-2 border-red-600 text-red-600 font-semibold px-5 py-2 rounded-lg shadow-sm hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50"
    aria-label="Login"
  >
    Login
  </button>
<?php endif; ?>

    </div>
  </header>


 <!-- Login Modal -->
<div
  id="loginModal"
  class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden"
>
  <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md transform transition-all duration-300 scale-95 hover:scale-100">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-extrabold text-red-600">Welcome Back</h2>
      <button
        type="button"
        onclick="document.getElementById('loginModal').classList.add('hidden')"
        class="text-gray-400 hover:text-red-500 text-xl font-bold"
      >
        &times;
      </button>
    </div>

    <p class="text-sm text-gray-600 mb-6">Please log in to continue to FoodFusion.</p>

    <form method="POST" action="" class="space-y-5">
      <input type="hidden" name="login" value="1" />

      <div>
        <label for="email" class="block text-sm font-semibold mb-1">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          required
          placeholder="you@example.com"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
        />
      </div>

      <div>
        <label for="password" class="block text-sm font-semibold mb-1">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          required
          placeholder="••••••••"
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
        />
      </div>

      <div class="flex justify-between items-center mt-4">
        <button
          type="submit"
          class="bg-red-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-red-600 transition"
        >
          Login
        </button>

        <button
          type="button"
          onclick="document.getElementById('loginModal').classList.add('hidden')"
          class="text-gray-500 hover:text-gray-800 text-sm"
        >
          Cancel
        </button>
      </div>
    </form>

    <div class="mt-6 text-center">
      <p class="text-sm text-gray-600">
        Don't have an account?
        <a href="Register.php" class="text-red-500 font-semibold hover:underline">Join FoodFusion</a>
      </p>
    </div>
  </div>
</div>

<script>
  <?php if (!empty($error)): ?>
    document.getElementById('loginModal').classList.remove('hidden');
  <?php endif; ?>
</script>

  <!-- Main Content -->
  <main class="flex-grow">
    <div class="max-w-xl mx-auto mt-12 p-6 bg-gray-100 rounded shadow-md">
      <h2 class="text-2xl font-bold mb-6 text-center text-red-500">Create Your Account</h2>

      <!-- Register Form -->
      <form method="POST" action="register_handler.php" class="space-y-4">
        <div>
          <label class="block mb-1 font-semibold">Full Name</label>
          <input type="text" name="full_name" required class="w-full border px-3 py-2 rounded" />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Username</label>
          <input type="text" name="username" required class="w-full border px-3 py-2 rounded" />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Email</label>
          <input type="email" name="email" required class="w-full border px-3 py-2 rounded" />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Phone Number</label>
          <input type="text" name="phone_number" required class="w-full border px-3 py-2 rounded" />
        </div>

        <div>
          <label class="block mb-1 font-semibold">Password</label>
          <input type="password" name="password" required class="w-full border px-3 py-2 rounded" />
        </div>

        <button type="submit" class="w-full bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
          Register
        </button>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-100 mt-12 py-6 text-center text-sm text-gray-600">
    &copy; 2025 FoodFusion. All rights reserved.
  </footer>

</body>
</html>
