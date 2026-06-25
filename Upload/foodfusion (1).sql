-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2025 at 10:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodfusion`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Aung Myint Myat', 'aung5155aakk@gmail.com', 'hi', '2025-07-12 07:12:22'),
(2, 'Echo Strike', 'aa11@gmail.com', 'hi', '2025-07-26 06:58:13'),
(3, 'Aung Myint Myat', 'aungmyintmyat4@gmail.com', 'hello', '2025-07-26 06:58:29');

-- --------------------------------------------------------

--
-- Table structure for table `recipe`
--

CREATE TABLE `recipe` (
  `recipe_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `difficulty` enum('Easy','Medium','Hard') DEFAULT 'Easy',
  `ingredients` text NOT NULL,
  `steps` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `submitted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipe`
--

INSERT INTO `recipe` (`recipe_id`, `title`, `description`, `difficulty`, `ingredients`, `steps`, `image_url`, `submitted_by`) VALUES
(1, 'Spaghetti Bolognese', 'A classic Italian pasta dish with meat sauce.', 'Medium', 'Spaghetti, minced beef, onion, garlic, tomato sauce, olive oil, salt, pepper', '1. Cook pasta. 2. Prepare sauce. 3. Mix and simmer. 4. Serve hot.', 'Images/Spaghetti.jpg', 1),
(2, 'Classic Pancakes', 'Fluffy homemade pancakes perfect for breakfast.', 'Easy', 'Flour, milk, eggs, sugar, baking powder, salt, butter', '1. Mix dry ingredients. 2. Add wet ingredients and whisk. 3. Cook on griddle until golden.', 'Images/recipe_687210b1c4f167.37016061.jpg', 0),
(3, 'Chicken Curry', 'A flavorful and spicy chicken curry with rich gravy.', 'Hard', 'Chicken, onions, garlic, ginger, tomatoes, spices, yogurt', '1. Marinate chicken. 2. Sauté onions and spices. 3. Add chicken and cook thoroughly. 4. Simmer with yogurt and tomatoes.', 'Images/ChickenCurry.jpg', 0),
(4, 'Vegetable Stir Fry', 'A quick and healthy stir fry with fresh vegetables.', 'Medium', 'Broccoli, bell peppers, carrots, soy sauce, garlic, sesame oil', '1. Chop vegetables. 2. Heat oil and sauté garlic. 3. Add vegetables and stir fry. 4. Add soy sauce and cook for 5 minutes.', 'Images/recipe_68733ddc7ac137.48982490.jpg', 0),
(5, 'Chocolate Chip Cookies', 'Delicious soft-baked cookies loaded with chocolate chips.', 'Easy', 'Flour, sugar, butter, eggs, vanilla extract, baking soda, chocolate chips', '1. Cream butter and sugar. 2. Add eggs and vanilla. 3. Mix in dry ingredients. 4. Fold in chocolate chips. 5. Bake at 180°C for 10-12 minutes.', 'Images/recipe_68733ed5e667b8.39873385.jpg', 0),
(6, 'Beef Tacos', 'Crispy tacos filled with seasoned beef and fresh toppings.', 'Medium', 'Ground beef, taco shells, lettuce, tomato, cheese, onion, taco seasoning', '1. Cook beef with taco seasoning. 2. Prepare toppings. 3. Fill taco shells with beef and toppings. 4. Serve immediately.', 'Images/recipe_68733fda7512e5.24847436.jpg', 0),
(7, 'Mango Smoothie', 'A refreshing tropical smoothie made with ripe mangoes.', 'Easy', 'Mangoes, yogurt, honey, ice cubes, milk', '1. Peel and chop mangoes. 2. Add mangoes, yogurt, honey, and milk to blender. 3. Blend until smooth. 4. Add ice and blend again. 5. Serve chilled.', 'Images/recipe_687340dbe5ea01.47972092.jpg', 0),
(8, 'Margherita Pizza', 'A simple and classic Italian pizza with fresh basil and mozzarella.', 'Medium', 'Pizza dough, tomato sauce, mozzarella cheese, fresh basil, olive oil, salt', '1. Preheat oven to 220°C. 2. Spread tomato sauce over dough. 3. Add mozzarella and basil. 4. Drizzle with olive oil. 5. Bake for 10-12 minutes until golden.', 'Images/recipe_687341b43bde57.23784379.jpg', 0),
(9, 'Egg Fried Rice', 'Quick and tasty fried rice with scrambled eggs and vegetables.', 'Easy', 'Cooked rice, eggs, carrots, peas, green onions, soy sauce, oil', '1. Scramble eggs and set aside. 2. Stir fry vegetables. 3. Add rice and mix well. 4. Add soy sauce and scrambled eggs. 5. Stir fry for 3–5 minutes and serve hot.', 'Images/recipe_687342e8daba89.88983967.jpg', 0),
(10, 'Tomato Soup', 'A warm and comforting homemade tomato soup.', 'Easy', 'Tomatoes, onion, garlic, vegetable broth, olive oil, salt, pepper, cream (optional)', '1. Sauté onion and garlic in olive oil. 2. Add chopped tomatoes and cook until soft. 3. Add broth and simmer. 4. Blend until smooth. 5. Add cream if desired and serve hot.', 'Images/recipe_687343f111e1d5.33308626.jpg', 0),
(11, 'Garlic Butter Shrimp', 'Succulent shrimp cooked in a rich garlic butter sauce.', 'Medium', 'Shrimp, garlic, butter, lemon juice, parsley, salt, pepper', '1. Melt butter in a pan. 2. Add garlic and sauté until fragrant. 3. Add shrimp and cook until pink. 4. Add lemon juice, season with salt and pepper. 5. Garnish with parsley and serve.', 'Images/recipe_687344923cf307.84630073.jpg', 0),
(12, 'Banana Bread', 'Moist and sweet banana bread, perfect with tea or coffee.', 'Easy', 'Ripe bananas, flour, sugar, eggs, butter, baking soda, vanilla extract, salt', '1. Mash bananas. 2. Mix with sugar, eggs, melted butter, and vanilla. 3. Add flour, baking soda, and salt. 4. Pour into a greased loaf pan. 5. Bake at 175°C for 50–60 minutes.', 'Images/recipe_6873456584b6f1.14372988.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `full_name`, `phone_number`, `created_at`, `updated_at`) VALUES
(1, 'aa', 'aa11@gmail.com', '$2y$10$jDogRM2.820YGJIgt0XjdOhy32g6x8ZfM5wc3DYGZH71D3KtQ0Hzq', 'aa', '098765498', '2025-07-12 03:39:20', '2025-07-12 03:39:20'),
(2, 'bbb', 'bbb1@gmail.com', '$2y$10$ueHE8rk3L7L8.NA7WmvSq.jx2BD.y.dyzAWRmEUt7KE3fBhiXnRj6', 'bbb', '0876543212', '2025-07-13 22:13:27', '2025-07-13 22:13:27'),
(3, 'Aung Aung', 'aung1@gmail.com', '$2y$10$xLY3r2ETzN3G2wA2WJp/eO8GdEpP1R5WV3qbYO1vXVhkRHxJEJ1dC', 'Aung Aung', '09873345678', '2025-07-26 01:57:57', '2025-07-26 01:57:57'),
(4, 'Kyaw Kyaw', 'kyaw1@gmail.com', '$2y$10$Ay4WMf0ecxkWjZwboD8MOubWdImY.JOUfG9HmIy7MuBaGsrUPp8Ky', 'Kyaw Kyaw', '09567893234', '2025-07-26 01:59:15', '2025-07-26 01:59:15'),
(5, 'Zaw Zaw', 'zaw1@gamil.com', '$2y$10$Jnn8WzdYU4Hznnv.sMMf.ezCr5OIbQB02p4xKqs63iaDs8nJ5oPua', 'Zaw Zaw', '0952437282', '2025-07-26 02:00:04', '2025-07-26 02:00:04'),
(6, 'Moe Moe', 'moe1@gmail.com', '$2y$10$weQXRonLRrbkK8CWX9d8vOva3xOny9EcLECnfMUWLe1plaCONT4/K', 'Moe Moe', '0983548233', '2025-07-26 02:01:02', '2025-07-26 02:01:02'),
(7, 'Hla Hla', 'hla1@gmail.com', '$2y$10$FtlfQ8kbTwtbN72429nlCetiL/nTSnVlHU921twttWM5ipb4Cf3f6', 'Hla Hla', '097263784', '2025-07-26 02:01:49', '2025-07-26 02:01:49'),
(8, 'Myint Myint', 'myint1@gmail.com', '$2y$10$483TGqp1PcAWmees4hWh4eUuXwOZ5unjWdfo7cvuUY4y8ee.oMbne', 'Myint Myint', '0925349494', '2025-07-26 02:02:48', '2025-07-26 02:02:48'),
(9, 'Mg Mg', 'mgmg1@gmail.com', '$2y$10$Bg8FV2N8m6s6LPQY1X/8ee9GVdblz9Q0tdfwzt7t9.I7k5ZySM1ty', 'Mg Mg', '0937364783', '2025-07-26 02:50:53', '2025-07-26 02:50:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`recipe_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `recipe`
--
ALTER TABLE `recipe`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
