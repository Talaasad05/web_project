-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2026 at 12:30 AM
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
-- Database: `glow_skin`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` enum('fixed','percent') DEFAULT 'fixed',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `min_order` decimal(10,2) DEFAULT 0.00,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(20) DEFAULT 'cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `discount` int(11) DEFAULT 0,
  `category` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `usage_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `discount`, `category`, `stock`, `created_at`, `description`, `benefits`, `ingredients`, `usage_text`) VALUES
(7, 'Vitamin C Glow Serum', 25.00, 'images/serum.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Brightens dull skin and helps reduce dark spots while giving a healthy glow.', 'Glow, anti-aging, brightening', 'Vitamin C, Hyaluronic Acid', 'Apply 2 drops every morning on clean skin.'),
(8, 'Hydrating Face Cream', 22.00, 'images/cream.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Deep hydration cream that keeps the skin soft and moisturized all day.', 'Hydration, softness, smooth texture', 'Shea Butter, Aloe Vera', 'Use morning and evening after cleansing.'),
(9, 'Gentle Face Cleanser', 18.00, 'images/cleaner.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Soft facial cleanser that removes dirt without drying the skin.', 'Deep cleansing, soft skin', 'Green Tea, Chamomile', 'Massage on wet skin then rinse well.'),
(10, 'Hair Oil', 20.00, 'images/hairoil.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Nourishing hair oil that strengthens hair and reduces dryness.', 'Hair growth, shine, repair', 'Argan Oil, Coconut Oil', 'Apply to hair ends before washing.'),
(11, 'Scrub', 17.00, 'images/scrub.jpg', 0, 'Face', 100, '2026-05-14 20:50:31', 'Body scrub that removes dead skin cells for smoother skin.', 'Soft skin, exfoliation', 'Coffee Extract, Sugar', 'Use twice weekly on wet skin.'),
(12, 'Sunscreen SPF 50', 24.00, 'images/sunscreen.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Lightweight sunscreen that protects against harmful UV rays.', 'Sun protection, anti-aging', 'SPF 50, Vitamin E', 'Apply before sun exposure.'),
(13, 'Rose Water Toner', 15.00, 'images/toner.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Refreshing toner that balances and soothes the skin.', 'Refreshment, balance, hydration', 'Rose Water, Aloe Vera', 'Apply with cotton pad after cleansing.'),
(14, 'Niacinamide Serum', 28.00, 'images/niacinamide.jpg', 0, 'Face', 100, '2026-05-14 20:50:31', 'Improves pores appearance and controls excess oil.', 'Pore care, oil control', 'Niacinamide, Zinc', 'Use daily before moisturizer.'),
(15, 'Aloe Vera Gel', 14.00, 'images/aloe.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Cooling gel that calms irritation and hydrates deeply.', 'Soothing, hydration', 'Aloe Vera', 'Apply thin layer when needed.'),
(16, 'Clay Face Mask', 19.00, 'images/mask.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Clay mask that deeply cleans pores and absorbs oil.', 'Detox, oil control', 'Clay, Charcoal', 'Use once or twice weekly.'),
(17, 'Lip Balm Strawberry', 8.00, 'images/lipbalm.jpg', 0, 'skin', 100, '2026-05-14 20:50:31', 'Moisturizing lip balm with soft strawberry scent.', 'Lips hydration, softness', 'Vitamin E, Strawberry Extract', 'Apply anytime during the day.'),
(18, 'Keratin Shampoo', 26.00, 'images/shampoo.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Keratin shampoo that repairs damaged hair strands.', 'Repair, shine, softness', 'Keratin, Biotin', 'Use on wet hair and rinse well.'),
(19, 'Hair Repair Mask', 30.00, 'images/hairmask.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Deep repair mask for dry and damaged hair.', 'Repair, nourishment', 'Argan Oil, Keratin', 'Leave for 10 minutes then rinse.'),
(20, 'Argan Hair Serum', 23.00, 'images/argan.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Lightweight serum for shiny and silky hair.', 'Anti-frizz, shine', 'Argan Oil', 'Apply small amount on damp hair.'),
(21, 'Curl Cream', 18.00, 'images/curlcream.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Defines curls and reduces frizz.', 'Curl definition, softness', 'Shea Butter', 'Apply on damp curly hair.'),
(22, 'Hair Mist', 16.00, 'images/hairmist.jpg', 0, 'hair', 100, '2026-05-14 20:50:31', 'Refreshing mist that leaves hair soft and scented.', 'Freshness, shine', 'Rose Extract', 'Spray lightly on hair.'),
(23, 'Body Butter Vanilla', 27.00, 'images/bodybutter.jpg', 0, 'body', 100, '2026-05-14 20:50:31', 'Rich body butter with warm vanilla scent.', 'Deep hydration', 'Vanilla, Shea Butter', 'Apply after shower.'),
(24, 'Coffee Body Scrub', 21.00, 'images/coffeescrub.jpg', 0, 'body', 100, '2026-05-14 20:50:31', 'Coffee scrub that smooths and refreshes skin.', 'Exfoliation, glow', 'Coffee, Brown Sugar', 'Massage gently then rinse.'),
(25, 'Body Lotion Coconut', 19.00, 'images/lotion.jpg', 0, 'body', 100, '2026-05-14 20:50:31', 'Daily coconut lotion for smooth glowing skin.', 'Hydration, glow', 'Coconut Oil', 'Apply daily after shower.'),
(26, 'Shea Butter Cream', 24.00, 'images/shea.jpg', 0, 'body', 100, '2026-05-14 20:50:31', 'Rich cream that repairs dry skin deeply.', 'Repair, softness', 'Shea Butter', 'Use on dry areas daily.'),
(27, 'Glow Body Oil', 29.00, 'images/bodyoil.jpg', 0, 'Body', 100, '2026-05-14 20:50:31', 'Shimmer body oil for radiant glowing skin.', 'Glow, nourishment', 'Natural Oils', 'Apply on clean dry skin.'),
(32, '4', 333.00, 'images/img_6a0a164e630424.88929062.jpg', 0, 'Body', 3, '2026-05-17 19:26:06', '0', '', '', ''),
(41, 'ص2', 2.00, 'images/1779049427_6a0a23d318cc8.jpg', 2, 'Hair', 2, '2026-05-17 20:22:55', '0', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `skin_type` enum('oily','dry','combo','normal') DEFAULT 'normal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `skin_type`, `created_at`, `phone`, `address`, `role`) VALUES
(21, 'TalaJaber', 'tala.asad05@gmail.com', '$2y$10$X8u6SF7cDGTjdFAsvOx7Te31OsLgDc6r2to7ESo6VziJBFqKqixW6', 'normal', '2026-05-17 20:53:32', NULL, NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fav` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
