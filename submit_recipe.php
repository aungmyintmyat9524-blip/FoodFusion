<?php
include("dbconnection.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $difficulty = htmlspecialchars(trim($_POST['difficulty']));
    $ingredients = htmlspecialchars(trim($_POST['ingredients']));
    $steps = htmlspecialchars(trim($_POST['steps']));
    $submitted_by = htmlspecialchars(trim($_POST['submitted_by']));

    // Handle image upload
    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $upload_dir = "Images/";

        if (in_array($file_ext, $allowed_ext)) {
            // Create unique file name to avoid overwriting
            $new_file_name = uniqid('recipe_', true) . "." . $file_ext;
            $target_file = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $image_path = $target_file;
            } else {
                $message = "Failed to upload image.";
            }
        } else {
            $message = "Invalid image format. Allowed: jpg, jpeg, png, gif.";
        }
    }

    if (empty($message)) {
        // Insert into DB
        $stmt = $connection->prepare("INSERT INTO recipe (title, description, difficulty, ingredients, steps, image_url, submitted_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $title, $description, $difficulty, $ingredients, $steps, $image_path, $submitted_by);

        if ($stmt->execute()) {
            $message = "Recipe submitted successfully!";
        } else {
            $message = "Error: " . $connection->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Submit Recipe | FoodFusion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 p-8 max-w-3xl mx-auto">

  <h1 class="text-3xl font-bold mb-6 text-red-600">Submit a New Recipe</h1>

  <?php if ($message): ?>
    <p class="mb-6 text-center text-lg <?= strpos($message, 'successfully') !== false ? 'text-green-600' : 'text-red-600' ?>">
      <?= htmlspecialchars($message) ?>
    </p>
  <?php endif; ?>

 <header class="bg-red-500 text-white p-6 shadow-md">
  <div class="max-w-6xl mx-auto flex justify-between items-center">
    <h1 class="text-3xl font-bold">FoodFusion</h1>
    <nav class="space-x-4 flex items-center">
      <a href="Home.php" class="hover:underline">Home</a>
      <a href="recipes.php" class="hover:underline">Recipes</a>
      <a href="aboutus.php" class="font-semibold">About Us</a>
      <a href="contactus.php" class="hover:underline">Contact</a>
     <a href="login.php" class="ml-6 bg-white text-red-500 px-4 py-1 rounded hover:bg-red-100">Login</a>
      <?php
      session_start(); // make sure session is started

      if (isset($_SESSION['username'])) {
          // User logged in: show username and logout button
          echo '<span class="ml-6 mr-4 font-medium">Hello, ' . htmlspecialchars($_SESSION['username']) . '</span>';
          echo '<form method="POST" action="logout.php" class="inline">';
          echo '<button type="submit" class="bg-white text-red-500 px-4 py-1 rounded hover:bg-red-100">Logout</button>';
          echo '</form>';
      }
      ?>
    </nav>
  </div>
</header>


  <form action="" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
    <label class="block mb-2 font-semibold" for="title">Recipe Title</label>
    <input type="text" name="title" id="title" required class="w-full mb-4 px-3 py-2 border rounded" />

    <label class="block mb-2 font-semibold" for="description">Description</label>
    <textarea name="description" id="description" rows="3" required class="w-full mb-4 px-3 py-2 border rounded"></textarea>

    <label class="block mb-2 font-semibold" for="difficulty">Difficulty</label>
    <select name="difficulty" id="difficulty" required class="w-full mb-4 px-3 py-2 border rounded">
      <option value="" disabled selected>Select difficulty</option>
      <option value="Easy">Easy</option>
      <option value="Medium">Medium</option>
      <option value="Hard">Hard</option>
    </select>

    <label class="block mb-2 font-semibold" for="ingredients">Ingredients</label>
    <textarea name="ingredients" id="ingredients" rows="4" required class="w-full mb-4 px-3 py-2 border rounded" placeholder="List ingredients separated by commas or new lines"></textarea>

    <label class="block mb-2 font-semibold" for="steps">Steps</label>
    <textarea name="steps" id="steps" rows="5" required class="w-full mb-4 px-3 py-2 border rounded" placeholder="Step by step instructions"></textarea>

    <label class="block mb-2 font-semibold" for="image">Upload Image</label>
    <input type="file" name="image" id="image" accept="image/*" class="mb-6" />

    <label class="block mb-2 font-semibold" for="submitted_by">Submitted By</label>
    <input type="text" name="submitted_by" id="submitted_by" required class="w-full mb-6 px-3 py-2 border rounded" />

    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded">Submit Recipe</button>
  </form>

</body>
</html>
