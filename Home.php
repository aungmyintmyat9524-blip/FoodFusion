<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-800 font-sans leading-relaxed">

  <!-- Header -->
<header class="bg-red-500 text-white p-6 shadow-md">
  <div class="max-w-6xl mx-auto flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
    <!-- Logo -->
    <h1 class="text-3xl font-bold">FoodFusion</h1>

    <!-- Navigation -->
    <nav class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 space-y-2 sm:space-y-0 text-center">
      <a href="Home.php" class="font-semibold underline">Home</a>
      <a href="recipes.php" class="hover:underline">Recipes</a>
      <a href="aboutus.php" class="hover:underline">About Us</a>
      <a href="contactus.php" class="hover:underline">Contact</a>
      <a href="community_cookbook.php" class="hover:underline">Community Cookbook</a>
      <a href="culinary_resource.php" class="hover:underline">Culinary Resources</a>
      <a href="educational_resource.php" class="hover:underline">Educational Resources</a>

      <!-- User Auth Section -->
      <?php if (isset($_SESSION['username'])): ?>
        <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 space-y-2 sm:space-y-0 sm:ml-4">
          <span class="bg-green-600 text-white px-5 py-2 rounded-lg font-semibold shadow-md text-center">
            <?= htmlspecialchars($_SESSION['username']) ?>
          </span>
          <form action="logout.php" method="POST">
            <button type="submit" name="logout"
              class="bg-white text-red-600 px-4 py-2 rounded-lg shadow hover:bg-gray-100 transition w-full sm:w-auto">
              Logout
            </button>
          </form>
        </div>
      <?php else: ?>
        <div class="sm:ml-4">
          <a href="aboutus.php#loginModal"
            class="block sm:inline bg-white border-2 border-red-600 text-red-600 font-semibold px-5 py-2 rounded-lg shadow-sm hover:bg-red-600 hover:text-white transition w-full sm:w-auto">
            Login
          </a>
        </div>
      <?php endif; ?>
    </nav>
  </div>
</header>


  <!-- Hero Section -->
  <section class="bg-red-500 text-white py-20 text-center">
    <h2 class="text-4xl font-extrabold mb-4">Welcome to FoodFusion</h2>
    <p class="max-w-3xl mx-auto text-lg mb-8">
      Your ultimate hub for delicious recipes, community cooking, and culinary inspiration.
    </p>
    <a href="recipes.php" class="inline-block bg-white text-red-500 font-semibold px-8 py-3 rounded-lg hover:bg-gray-100 transition">
      Explore Recipes
    </a>
  </section>

  <!-- Featured Recipes -->
  <section class="max-w-6xl mx-auto px-6 py-12">
    <h3 class="text-2xl font-bold mb-6">Featured Recipes</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
      <div class="border rounded-lg shadow hover:shadow-lg transition p-4">
        <img src="Images/Spaghetti.jpg" alt="Spaghetti" class="rounded mb-4 w-full h-48 object-cover" />
        <h4 class="font-semibold text-lg mb-2">Classic Spaghetti Bolognese</h4>
        <p class="text-gray-600 text-sm">A timeless Italian favorite made with rich meat sauce and perfectly cooked pasta.</p>
      </div>
      <div class="border rounded-lg shadow hover:shadow-lg transition p-4">
        <img src="Images/GrilledChicken.jpg" alt="Grilled Chicken" class="rounded mb-4 w-full h-48 object-cover" />
        <h4 class="font-semibold text-lg mb-2">Grilled Lemon Herb Chicken</h4>
        <p class="text-gray-600 text-sm">Juicy grilled chicken marinated in zesty lemon and fresh herbs.</p>
      </div>
      <div class="border rounded-lg shadow hover:shadow-lg transition p-4">
        <img src="Images/ChocolateCake.jpg" alt="Chocolate Cake" class="rounded mb-4 w-full h-48 object-cover" />
        <h4 class="font-semibold text-lg mb-2">Decadent Chocolate Cake</h4>
        <p class="text-gray-600 text-sm">Rich and moist chocolate cake perfect for celebrations or any sweet craving.</p>
      </div>
    </div>
  </section>

  <!-- Community Highlights -->
  <section class="bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-6">
      <h3 class="text-2xl font-bold mb-6">Community Highlights</h3>
      <p class="text-gray-700 max-w-3xl mb-4">
        Join our community cookbook and share your culinary creations with fellow food lovers. Discover stories, tips, and inspiration from our vibrant FoodFusion community.
      </p>
      <a href="community_cookbook.php" class="text-red-600 font-semibold hover:underline">Explore Community Cookbook &rarr;</a>
    </div>
  </section>

  <!-- Culinary Resources -->
  <section class="max-w-6xl mx-auto px-6 py-12">
    <h3 class="text-2xl font-bold mb-6">Culinary Resources</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div>
        <h4 class="font-semibold text-lg mb-2">Downloadable Recipe Cards</h4>
        <p class="text-gray-600 mb-4">
          Access professionally designed recipe cards and printable cooking guides to elevate your kitchen experience.
        </p>
        <a href="culinary_resource.php" class="text-red-600 font-semibold hover:underline">Browse Resources &rarr;</a>
      </div>
      <div>
        <h4 class="font-semibold text-lg mb-2">Cooking Tutorials & Videos</h4>
        <p class="text-gray-600 mb-4">
          Learn new techniques and skills with our curated collection of video tutorials and step-by-step cooking lessons.
        </p>
        <a href="culinary_resource.php" class="text-red-600 font-semibold hover:underline">Watch Tutorials &rarr;</a>
      </div>
    </div>
  </section>

  <!-- Educational Spotlight -->
  <section class="bg-white py-12 border-t">
    <div class="max-w-6xl mx-auto px-6">
      <h3 class="text-2xl font-bold mb-6">Educational Spotlight</h3>
      <div class="grid md:grid-cols-2 gap-10 items-center">
        <div>
          <h4 class="text-lg font-semibold mb-2">Learn with FoodFusion</h4>
          <p class="text-gray-600 mb-4">
            Dive into educational content including infographics, science of food, and sustainable kitchen practices. Perfect for students, foodies, and eco-conscious cooks!
          </p>
          <a href="educational_resource.php" class="text-red-600 font-semibold hover:underline">
            Discover Educational Resources &rarr;
          </a>
        </div>
        <img src="Images/education.jpg" alt="Educational Resource" class="rounded-lg shadow-md w-full h-64 object-cover">
      </div>
    </div>
  </section>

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

<!-- Font Awesome (Replace with your real Kit ID) -->
<script src="https://kit.fontawesome.com/abcd1234ef.js" crossorigin="anonymous"></script>


<!-- Cookie Consent Banner -->
<div id="cookie-banner" class="fixed bottom-4 left-4 right-4 max-w-xl mx-auto bg-gray-900 text-white p-4 rounded-lg shadow-lg z-50">
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between space-y-2 sm:space-y-0">
    <p class="text-sm">
      🍪 We use cookies to improve your experience on FoodFusion. By continuing, you accept our use of cookies.
    </p>
    <button onclick="acceptCookies()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 text-sm rounded">
      Accept
    </button>
  </div>
</div>

<!-- JavaScript to handle cookie consent -->
<script>
  // Function to get cookie by name
  function getCookie(name) {
    let value = `; ${document.cookie}`;
    let parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
  }

  // Function to set cookie
  function setCookie(name, value, days) {
    let expires = "";
    if (days) {
      let date = new Date();
      date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
      expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + value + expires + "; path=/";
  }

  // Accept cookies and hide banner
  function acceptCookies() {
    setCookie("cookieConsent", "true", 365);
    document.getElementById("cookie-banner").style.display = "none";
  }

  // Show banner only if cookie not accepted
  window.onload = function () {
    if (getCookie("cookieConsent") !== "true") {
      document.getElementById("cookie-banner").style.display = "block";
    } else {
      document.getElementById("cookie-banner").style.display = "none";
    }
  };
</script>


</body>
</html>
