<?php
session_start();
include("dbconnection.php");

$error = "";

// Handle login form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $email = strtolower(trim($_POST["email"]));
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["username"] = $row["username"];
            $_SESSION["user_id"] = $row["user_id"];
            header("Location: Home.php");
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
  <title>Culinary Resources | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800 font-sans">

  <!-- Header -->
  <header class="bg-red-500 text-white p-6 shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
      <h1 class="text-3xl font-bold">FoodFusion</h1>
      <nav class="space-x-4 flex items-center">
        <a href="Home.php" class="hover:underline">Home</a>
        <a href="recipes.php" class="hover:underline">Recipes</a>
        <a href="aboutus.php" class="hover:underline">About Us</a>
        <a href="contactus.php" class="hover:underline">Contact</a>
        <a href="community_cookbook.php" class="hover:underline">Community Cookbook</a>
        <a href="culinary_resource.php" class="font-semibold">Culinary Resources</a>
        <a href="educational_resource.php" class="hover:underline">Educational Resources</a>

        <?php if (isset($_SESSION['username'])): ?>
        <div class="flex items-center space-x-4 ml-6">
          <span class="font-semibold text-white bg-green-600 px-5 py-2 rounded-lg shadow-md">
            <?= htmlspecialchars($_SESSION['username']) ?>
          </span>
          <form action="logout.php" method="POST">
            <button type="submit" name="logout" class="bg-white text-red-600 px-5 py-2 rounded-lg shadow-md hover:text-black hover:bg-gray-100">
              Logout
            </button>
          </form>
        </div>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Login Modal -->
  <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-extrabold text-red-600">Welcome Back</h2>
        <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Close login modal">&times;</button>
      </div>
      <p class="text-sm text-gray-600 mb-6">Please log in to continue to FoodFusion.</p>
      <form method="POST" action="" class="space-y-5">
        <input type="hidden" name="login" value="1" />
        <div>
          <label for="email" class="block text-sm font-semibold mb-1">Email</label>
          <input type="email" id="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
        </div>
        <div>
          <label for="password" class="block text-sm font-semibold mb-1">Password</label>
          <input type="password" id="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500" />
        </div>
        <?php if (!empty($error)): ?>
          <p class="text-red-600 text-sm font-medium"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <div class="flex justify-between items-center mt-4">
          <button type="submit" class="bg-red-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-red-600">Login</button>
          <button type="button" onclick="document.getElementById('loginModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-800 text-sm">Cancel</button>
        </div>
      </form>
      <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">Don't have an account? <a href="Register.php" class="text-red-500 font-semibold hover:underline">Join FoodFusion</a></p>
      </div>
    </div>
  </div>

  <script>
    <?php if (!empty($error)): ?>
      document.getElementById('loginModal').classList.remove('hidden');
    <?php endif; ?>
  </script>

  <!-- Resources Header -->
  <section class="text-center py-16 px-6">
    <h2 class="text-4xl font-bold text-red-600 mb-4">Culinary Resources</h2>
    <p class="text-lg text-gray-600">Explore our collection of recipe cards, cooking tutorials, and kitchen hacks to level up your skills.</p>
  </section>

  <!-- Recipe Cards with Images -->
  <section class="max-w-6xl mx-auto px-6 py-10">
    <h3 class="text-2xl font-semibold mb-6 text-gray-700">📸 Downloadable Recipe Cards (Images)</h3>
    <div class="grid md:grid-cols-3 gap-6">
      <?php
      $recipes = [
        ["r1.jpg", "Classic Chicken Curry", "Traditional chicken curry with aromatic spices."],
        ["veg-biryani.jpg", "Vegetarian Biryani", "Fragrant rice with spiced vegetables, layered to perfection."],
        ["mug-cake.jpg", "Chocolate Mug Cake", "Quick 2-minute mug cake made in a microwave."],
        ["pasta.jpg", "Creamy Garlic Pasta", "Delicious creamy pasta loaded with garlic and herbs."],
        ["pancakes.jpg", "Fluffy Pancakes", "Stack of soft pancakes with syrup and fruit toppings."],
        ["salad.jpg", "Fresh Garden Salad", "Crunchy greens with a zesty lemon dressing."]
      ];
      foreach ($recipes as $recipe): ?>
        <div class="border p-4 rounded-xl shadow hover:shadow-lg transition bg-white">
          <img src="images/<?= $recipe[0] ?>" alt="<?= $recipe[1] ?>" class="w-full h-48 object-cover rounded-lg mb-4">
          <h4 class="font-bold text-lg mb-2"><?= $recipe[1] ?></h4>
          <p class="text-sm text-gray-600 mb-3"><?= $recipe[2] ?></p>
          <a href="images/<?= $recipe[0] ?>" download class="inline-block text-red-500 font-semibold hover:underline">Download Image</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Cooking Tutorials -->
  <section class="bg-gray-50 py-12 px-6">
    <div class="max-w-6xl mx-auto">
      <h3 class="text-2xl font-semibold mb-6 text-gray-700">🎥 Cooking Tutorials</h3>
      <div class="grid md:grid-cols-2 gap-8">
        <div class="aspect-w-16 aspect-h-9">
         <iframe width="560" height="315" src="https://www.youtube.com/embed/q8oy0pz5YKA?si=AF25ECQ6lCrbWsyP" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <div class="aspect-w-16 aspect-h-9">
         <iframe width="560" height="315" src="https://www.youtube.com/embed/6lEg0DvURk4?si=v3RsIFVsawjz1EfU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-100 mt-16 py-6 text-center text-sm text-gray-600">
    &copy; 2025 FoodFusion. All rights reserved.
  </footer>

</body>
</html>
