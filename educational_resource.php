<?php
session_start();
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Educational Resources | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800 font-sans">

  <!-- Header -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800 font-sans leading-relaxed">

  <!-- Header -->
  <header class="bg-red-500 text-white p-6 shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <h1 class="text-3xl font-bold">FoodFusion</h1>
      <nav class="space-x-4 flex items-center">
        <a href="Home.php" class="hover:underline">Home</a>
        <a href="recipes.php" class="hover:underline">Recipes</a>
        <a href="aboutus.php" class="font-semibold">About Us</a>
        <a href="contactus.php" class="hover:underline">Contact</a>
<a href="community_cookbook.php" class="hover:underline">Community Cookbook</a>
<a href="culinary_resource.php" class="hover:underline">Culinary Resources</a>
<a href="educational_resource.php" class="hover:underline">Educational Resources</a> 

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




  <!-- Page Title -->
  <section class="text-center py-16 px-6">
    <h2 class="text-4xl font-bold text-red-600 mb-4">Educational Resources</h2>
    <p class="text-lg text-gray-600">
      Explore infographics, guides, and videos focused on renewable energy and sustainability.
    </p>
  </section>

  <!-- Downloadable Infographics / Guides -->
  <section class="max-w-6xl mx-auto px-6 py-10">
    <h3 class="text-2xl font-semibold mb-6 text-gray-700">📚 Downloadable Resources & Infographics</h3>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white border p-4 rounded-xl shadow hover:shadow-lg transition">
        <img src="infographics/solar-power.jpg" alt="Solar Power" class="w-full h-48 object-cover rounded-lg mb-4">
        <h4 class="font-bold text-lg mb-2">Understanding Solar Power</h4>
        <p class="text-sm text-gray-600 mb-3">A visual guide to how solar energy works.</p>
        <a href="download.php?file=solar-power.jpg" class="text-red-500 font-semibold hover:underline">Download Infographic</a>
      </div>
      <div class="bg-white border p-4 rounded-xl shadow hover:shadow-lg transition">
        <img src="infographics/wind-energy.jpg" alt="Wind Energy" class="w-full h-48 object-cover rounded-lg mb-4">
        <h4 class="font-bold text-lg mb-2">Wind Energy Basics</h4>
        <p class="text-sm text-gray-600 mb-3">Infographic on wind turbines and energy generation.</p>
        <a href="download.php?file=wind-energy.jpg" class="text-red-500 font-semibold hover:underline">Download Infographic</a>
      </div>
      <div class="bg-white border p-4 rounded-xl shadow hover:shadow-lg transition">
        <img src="infographics/renewables-vs-fossil.jpg" alt="Renewable vs Fossil" class="w-full h-48 object-cover rounded-lg mb-4">
        <h4 class="font-bold text-lg mb-2">Renewables vs Fossil Fuels</h4>
        <p class="text-sm text-gray-600 mb-3">Comparing the environmental impacts visually.</p>
        <a href="download.php?file=renewables-vs-fossil.jpg" class="text-red-500 font-semibold hover:underline">Download Infographic</a>
      </div>
    </div>
  </section>

  <!-- Video Tutorials on Renewable Energy -->
  <section class="bg-gray-50 py-12 px-6">
    <div class="max-w-6xl mx-auto">
      <h3 class="text-2xl font-semibold mb-6 text-gray-700">🎥 Educational Videos</h3>
      <div class="grid md:grid-cols-2 gap-8">
        <div class="aspect-w-16 aspect-h-9">
          <iframe class="w-full h-64 rounded-xl shadow-lg"
            src="https://www.youtube.com/embed/1kUE0BZtTRc"
            title="What is Renewable Energy?" frameborder="0" allowfullscreen></iframe>
        </div>
        <div class="aspect-w-16 aspect-h-9">
          <iframe class="w-full h-64 rounded-xl shadow-lg"
            src="https://www.youtube.com/embed/x2zjdtxrisc"
            title="Solar Energy Explained" frameborder="0" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-300 pt-10 pb-6 mt-10">
  <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
    
    <!-- Logo & About -->
    <div>
      <h2 class="text-2xl font-bold text-white mb-4">FoodFusion</h2>
      <p class="text-sm">Bringing flavors to life with easy-to-follow recipes and culinary inspiration from around the world.</p>
    </div>

    <!-- Quick Links -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
      <ul class="space-y-2">
        <li><a href="Home.php" class="hover:text-white">Home</a></li>
        <li><a href="recipes.php" class="hover:text-white">Recipes</a></li>
        <li><a href="aboutus.php" class="hover:text-white">About Us</a></li>
        <li><a href="contactus.php" class="hover:text-white">Contact</a></li>
      </ul>
    </div>

    <!-- Resources -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-4">Resources</h3>
      <ul class="space-y-2">
        <li><a href="culinary_resource.php" class="hover:text-white">Download Recipe Cards</a></li>
        <li><a href="educational_resource.php" class="hover:text-white">Educational Resource</a></li>
        <li><a href="faq.php" class="hover:text-white">FAQ</a></li>
        <li><a href="privacy.php" class="hover:text-white">Privacy Policy</a></li>
      </ul>
    </div>

    <!-- Newsletter / Social -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-4">Stay Connected</h3>
      <form class="flex flex-col space-y-3">
        <input type="email" placeholder="Your email" class="px-3 py-2 rounded bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-white">
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-2 rounded">Subscribe</button>
      </form>
      <div class="mt-4 space-y-2">
        <a href="https://facebook.com/YourPage" class="flex items-center space-x-2 hover:text-white" target="_blank">
          <i class="fab fa-facebook-f"></i><span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><!-- Icon from Google Material Icons by Material Design Authors - https://github.com/material-icons/material-icons/blob/master/LICENSE --><path fill="currentColor" d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95"/></svg></span>
        </a>
        <a href="https://instagram.com/YourProfile" class="flex items-center space-x-2 hover:text-white" target="_blank">
          <i class="fab fa-instagram"></i><span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><!-- Icon from Material Design Icons by Pictogrammers - https://github.com/Templarian/MaterialDesign/blob/master/LICENSE --><path fill="currentColor" d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3"/></svg></span>
        </a>
        <a href="https://tiktok.com/@YourHandle" class="flex items-center space-x-2 hover:text-white" target="_blank">
          <i class="fab fa-tiktok"></i><span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><!-- Icon from Google Material Icons by Material Design Authors - https://github.com/material-icons/material-icons/blob/master/LICENSE --><path fill="currentColor" d="M16.6 5.82s.51.5 0 0A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6c0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64c0 3.33 2.76 5.7 5.69 5.7c3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48"/></svg></span>
        </a>
        <a href="https://youtube.com/c/YourChannel" class="flex items-center space-x-2 hover:text-white" target="_blank">
          <i class="fab fa-youtube"></i><span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><!-- Icon from TDesign Icons by TDesign - https://github.com/Tencent/tdesign-icons/blob/main/LICENSE --><path fill="currentColor" d="M15.073 2.5c1.824 0 3.293 0 4.45.155c1.2.162 2.21.507 3.012 1.31c.803.802 1.148 1.813 1.31 3.013C24 8.134 24 9.603 24 11.427v1.146c0 1.824 0 3.293-.155 4.45c-.162 1.2-.507 2.21-1.31 3.012c-.802.803-1.812 1.148-3.013 1.31c-1.156.155-2.625.155-4.449.155H8.927c-1.824 0-3.293 0-4.45-.155c-1.2-.162-2.21-.507-3.013-1.31c-.802-.802-1.147-1.812-1.309-3.013C0 15.866 0 14.397 0 12.573v-1.146c0-1.824 0-3.293.155-4.45c.162-1.2.507-2.21 1.31-3.013c.802-.802 1.813-1.147 3.013-1.309C5.634 2.5 7.103 2.5 8.927 2.5zm1.426 9.501L9.3 7.832v8.338z"/></svg></span>
        </a>
      </div>
    </div>
  </div>

  <div class="text-center text-sm text-gray-500 mt-10 border-t border-gray-800 pt-4">
    &copy; 2025 FoodFusion. All rights reserved.
  </div>
</footer>

</body>
</html>
