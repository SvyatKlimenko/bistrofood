-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation time: 2023-03-07 00:44
-- Server version: 8.0.30
-- PHP version: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bistro_food`
--

-- --------------------------------------------------------

--
-- Table structure for `content`
--

CREATE TABLE `content` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `content` json NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Data for table `content`
--

INSERT INTO `content` (`id`, `name`, `content`) VALUES
(1, 'navigation', '{\"logo\": \"1677944803_logo.png\", \"links\": [{\"hash\": \"#about-us\", \"title\": \"Our story\"}, {\"hash\": \"#catalog\", \"title\": \"Menu\"}, {\"hash\": \"#team\", \"title\": \"Chef\"}, {\"hash\": \"#reviews\", \"title\": \"Reviews\"}, {\"hash\": \"#gallery\", \"title\": \"Gallery\"}, {\"hash\": \"#contact-us\", \"title\": \"Book a table\"}]}'),
(2, 'social', '{\"title\": \"About this demo\", \"links\": [{\"label\": \"Source code on GitHub\", \"url\": \"https://github.com/SvyatKlimenko/bistrofood-php\"}, {\"label\": \"More projects\", \"url\": \"https://sviatdev.com/projects/\"}]}'),
(3, 'banner', '{\"banner_slider\": {\"slide_0\": {\"image\": {\"alt\": \"A bistro table with avocado toast, steak, burgers and salad\", \"source\": {\"laptop\": \"hero-table.jpg\", \"mobile\": \"hero-table-mobile.jpg\"}, \"image_type\": \"image/jpeg\"}, \"title\": \"Good food, slow evenings\", \"subtitle\": \"Neighbourhood bistro\", \"button\": {\"url\": \"#catalog\", \"name\": \"Order online\"}, \"description\": \"Seasonal plates, grilled meats and simple desserts, cooked to order and best shared with friends.\"}, \"slide_1\": {\"image\": {\"alt\": \"Cheeseburger with cheddar, tomato and pickles on a brioche bun\", \"source\": {\"laptop\": \"hero-burger.jpg\", \"mobile\": \"hero-burger-mobile.jpg\"}, \"image_type\": \"image/jpeg\"}, \"title\": \"Burgers worth the wait\", \"subtitle\": \"From the grill\", \"button\": {\"url\": \"#catalog\", \"name\": \"Order online\"}, \"description\": \"Ground in-house every morning and served on toasted brioche with our own pickles.\"}, \"slide_2\": {\"image\": {\"alt\": \"Sliced ribeye steak with rosemary and roasted garlic\", \"source\": {\"laptop\": \"hero-steak.jpg\", \"mobile\": \"hero-steak-mobile.jpg\"}, \"image_type\": \"image/jpeg\"}, \"title\": \"Fire, salt and time\", \"subtitle\": \"Steak night\", \"button\": {\"url\": \"#catalog\", \"name\": \"Order online\"}, \"description\": \"Dry-aged ribeye and sirloin, grilled over charcoal and rested before it reaches your table.\"}}}'),
(4, 'about', '{\"image\": {\"alt\": \"The dining room of Bistro Food in the evening, with the open kitchen at the back\", \"url\": \"about-bistro.jpg\", \"image_type\": \"image/jpeg\"}, \"title\": \"Who we are\", \"button\": {\"url\": \"#catalog\", \"text\": \"See the menu\"}, \"subtitle\": \"Our story\", \"description\": \"Bistro Food started as a twelve-seat counter run by two friends who wanted a place that cooks honest food without hurry. We still buy from local farms, bake our own bread and change part of the menu every season. This is a demo restaurant: the dishes are real recipes, the business is not.\"}'),
(5, 'products', '{\"title\": \"Explore our menu\", \"description\": \"Order a dish, add a sauce and pick it up at the counter. Prices are in demo dollars.\"}'),
(6, 'team', '{\"title\": \"Meet our chef\", \"position\": \"Executive chef\", \"subtitle\": \"Our team\", \"signature\": {\"alt\": \"Chef signature\", \"url\": \"signature.png\", \"image_type\": \"image/png\"}, \"chef_image\": {\"alt\": \"Portrait of the chef\", \"url\": \"Chef.png\", \"image_type\": \"image/png\"}, \"chief_name\": \"Luca Moretti\", \"description\": \"Luca learned to cook in a family trattoria and later at small bistros across Europe. On weekends Luca runs the grill and writes the seasonal menu with the farmers we buy from.\\r\\nThe rule is simple: fewer ingredients, better ingredients, and nothing on the plate that does not earn its place.\"}'),
(7, 'reviews', '{\"slider\": {\"person_0\": {\"name\": \"Rick Thompson\", \"text\": \"“The ribeye was cooked exactly as asked and the staff remembered us from our last visit. Our new Friday place.”\", \"position\": \"Regular guest\", \"thumbnails_url\": \"testimonial-1.png\"}, \"person_1\": {\"name\": \"Mark Simpson\", \"text\": \"“Great burgers, honest prices and the panna cotta is the best I have had outside Italy.”\", \"position\": \"Food blogger\", \"thumbnails_url\": \"testimonial-2.png\"}, \"person_2\": {\"name\": \"Charles Nickelson\", \"text\": \"“We booked the long table for a birthday. Everything came out hot and on time for twelve people.”\", \"position\": \"Birthday dinner, party of 12\", \"thumbnails_url\": \"testimonial-1.png\"}}, \"subtitle\": \"What guests say\", \"description\": \"Kind words from our regulars\"}'),
(8, 'booking', '{\"title\": \"Book a table\", \"button\": \"Request a reservation\", \"fields\": {\"date\": \"Date\", \"time\": \"Time\", \"people\": \"Guests\"}, \"description\": \"Call (555) 014-2290 between 10 AM and 10 PM, or send the form below. Parties of six or more need a reservation. We confirm every request by phone within the hour.\"}'),
(9, 'footer', '{\"info\": {\"contacts\": {\"phone\": \"(555) 014-2290\", \"title\": \"Find us\", \"address\": \"12 Olive Street, Springfield (fictional address)\"}, \"copyright\": \"© Bistro Food. A portfolio demo by Sviatoslav Klymenko.\", \"working_hours\": {\"title\": \"Opening hours\", \"hours_0\": {\"name\": \"Monday to Friday\", \"hours\": \"11:00 to 22:00\"}, \"hours_1\": {\"name\": \"Saturday and Sunday\", \"hours\": \"10:00 to 23:00\"}}}, \"newsletter\": {\"title\": \"Join our newsletter\", \"subtitle\": \"Seasonal menus and events, once a month.\", \"button_text\": \"Subscribe\", \"field_placeholder\": \"Your email\"}}'),
(10, 'gallery', '{\"image_1\": {\"alt\": \"Our dining room in the afternoon\", \"source\": {\"laptop\": \"gallery-1-660.jpg\", \"mobile\": \"gallery-1-430.jpg\"}, \"image_type\": \"image/jpeg\"}, \"image_2\": {\"alt\": \"Chef plating a fish dish\", \"source\": {\"laptop\": \"gallery-2-660.jpg\", \"mobile\": \"gallery-2-430.jpg\"}, \"image_type\": \"image/jpeg\"}, \"image_3\": {\"alt\": \"Sourdough bread with olive oil\", \"source\": {\"laptop\": \"gallery-3-660.jpg\", \"mobile\": \"gallery-3-430.jpg\"}, \"image_type\": \"image/jpeg\"}, \"image_4\": {\"alt\": \"Fresh vegetables and herbs from the market\", \"source\": {\"laptop\": \"gallery-4-660.jpg\", \"mobile\": \"gallery-4-430.jpg\"}, \"image_type\": \"image/jpeg\"}, \"image_5\": {\"alt\": \"Red wine and a charcuterie board by candlelight\", \"source\": {\"laptop\": \"gallery-5-660.jpg\", \"mobile\": \"gallery-5-430.jpg\"}, \"image_type\": \"image/jpeg\"}, \"image_6\": {\"alt\": \"Cappuccino and lemon tart by the window\", \"source\": {\"laptop\": \"gallery-6-660.jpg\", \"mobile\": \"gallery-6-430.jpg\"}, \"image_type\": \"image/jpeg\"}}');

-- --------------------------------------------------------

--
-- Table structure for `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `total` float UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`) VALUES
(8, 9, 65.7, '2023-02-20 00:22:38'),
(9, 9, 81, '2023-03-05 22:17:05'),
(10, 11, 351.2, '2023-03-05 23:58:05'),
(11, 11, 64.9, '2023-03-05 23:58:41'),
(12, 11, 105.1, '2023-03-06 00:46:05'),
(16, 11, 422, '2023-03-06 21:06:00');

-- --------------------------------------------------------

--
-- Table structure for `order_products`
--

CREATE TABLE `order_products` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` smallint UNSIGNED DEFAULT NULL,
  `single_price` float UNSIGNED DEFAULT NULL,
  `additions` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Data for table `order_products`
--

INSERT INTO `order_products` (`id`, `order_id`, `product_id`, `quantity`, `single_price`, `additions`) VALUES
(5, 9, 22, 1, 81, '[]'),
(6, 10, 22, 4, 81, '[{\"name\": \"Soy Sauce Kikkoman\", \"price\": 0.2, \"total\": 0.2, \"quantity\": 1, \"parent_id\": 22, \"product_id\": 25}, {\"name\": \"The Hot Sauce BBQ\", \"price\": 1.5, \"total\": 1.5, \"quantity\": 1, \"parent_id\": 22, \"product_id\": 26}]'),
(7, 10, 28, 3, 8.5, '[]'),
(8, 11, 27, 5, 9.4, '[]'),
(9, 11, 31, 2, 5, '[]'),
(10, 11, 30, 1, 7.9, '[]'),
(11, 12, 27, 4, 9.4, '[{\"name\": \"Soy Sauce Kikkoman\", \"price\": 0.2, \"total\": 0.6000000000000001, \"quantity\": 3, \"parent_id\": 27, \"product_id\": 25}, {\"name\": \"The Hot Sauce BBQ\", \"price\": 1.5, \"total\": 3, \"quantity\": 2, \"parent_id\": 27, \"product_id\": 26}]'),
(12, 12, 29, 6, 9.9, '[{\"name\": \"The Hot Sauce BBQ\", \"price\": 1.5, \"total\": 4.5, \"quantity\": 3, \"parent_id\": 29, \"product_id\": 26}]'),
(19, 16, 28, 2, 8.5, '[]'),
(20, 16, 22, 5, 81, '[]');

-- --------------------------------------------------------

--
-- Table structure for `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(75) NOT NULL,
  `description` text,
  `quantity` int UNSIGNED DEFAULT '0',
  `price` float UNSIGNED DEFAULT '0',
  `is_main` tinyint(1) DEFAULT '1',
  `image_url` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `quantity`, `price`, `is_main`, `image_url`) VALUES
(22, 'Ribeye Steak', 'Dry-aged ribeye grilled over charcoal, with roasted garlic, rosemary and herb butter.', 40, 28, 1, 'ribeye-steak.jpg'),
(25, 'Soy Sauce', 'Naturally brewed soy sauce with toasted sesame.', 200, 1.5, 0, 'soy-sauce.jpg'),
(26, 'Smoky BBQ Sauce', 'House barbecue sauce with chipotle, molasses and a little heat.', 200, 2, 0, 'bbq-sauce.jpg'),
(27, 'Steak Frites', 'Grilled sirloin with hand-cut fries and green herb butter.', 30, 24, 1, 'steak-frites.jpg'),
(28, 'Classic Burger', 'Beef patty, aged cheddar, tomato, lettuce and house pickles on toasted brioche.', 50, 14, 1, 'classic-burger.jpg'),
(29, 'Chipotle Burger', 'Beef patty, pepper jack, avocado, jalapeños, red onion and chipotle mayo.', 50, 15, 1, 'chipotle-burger.jpg'),
(30, 'Chocolate Cake', 'Three layers of dark chocolate sponge with ganache and fresh raspberries.', 25, 8, 1, 'chocolate-cake.jpg'),
(31, 'Vanilla Panna Cotta', 'Vanilla bean panna cotta with mixed berry coulis and mint.', 25, 7, 1, 'panna-cotta.jpg');

-- --------------------------------------------------------

--
-- Table structure for `Users`
--

CREATE TABLE `Users` (
  `id` int NOT NULL,
  `token` text,
  `name` varchar(50) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `balance` float UNSIGNED NOT NULL DEFAULT '0',
  `email` varchar(150) NOT NULL,
  `password` text NOT NULL,
  `is_admin` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Data for table `Users`
--

INSERT INTO `Users` (`id`, `token`, `name`, `surname`, `balance`, `email`, `password`, `is_admin`) VALUES
(9, NULL, 'Admin', 'Demo', 1000, 'admin@example.com', '!set-by-setup', 1),
(11, NULL, 'Test', 'User', 578, 'user1@example.com', '!disabled', 0),
(12, NULL, 'Second', 'User', 0, 'user2@example.com', '!disabled', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `Users`
--
ALTER TABLE `Users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_products`
--
ALTER TABLE `order_products`
  ADD CONSTRAINT `order_products_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_products_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
