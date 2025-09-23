-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 23, 2025 at 11:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `menu`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `full_name`, `username`, `password`) VALUES
(38, 'mustafe cabdillahi cabdirahman', 'mus', '698d51a19d8a121ce581499d7b701668'),
(39, 'Mubarak candirisaq Ahmed', 'mub', 'c20ad4d76fe97759aa27a0c99bff6710');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(30, 'pizza', 'Food_Category_772.jpg', 'Yes', 'Yes'),
(31, 'burger', 'Food_Category_714.jpg', 'Yes', 'Yes'),
(32, 'Bariis', 'Food_Category_944.jpg', 'YES', 'NO'),
(33, 'Sharaab', 'Food_Category_864.jpg', 'YES', 'YES'),
(34, 'Pasto', 'Food_Category_96.jpg', 'Yes', 'No'),
(35, 'Harakoo', 'Food_Category_743.Harakoo', 'Yes', 'No'),
(36, 'Wadne', 'Food_Category_454.jpg', 'Yes', 'No'),
(37, 'Makaroone', 'Food_Category_920.makaroone', 'Yes', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comment` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`id`, `name`, `email`, `comment`) VALUES
(2, 'mustafe', 'mostaphecapdillahi30@gmail.com', 'wow'),
(3, 'mustafe', 'mostaphecapdillahi30@gmail.com', 'wow'),
(4, 'mustafe', 'mostaphecapdillahi30@gmail.com', 'wow'),
(5, 'muuse', 'muse@gmail.com', 'yes wey i qancisay'),
(6, 'muuse', 'muse@gmail.com', 'yes wey i qancisay'),
(7, 'maxamed', 'maxamed@gmail.com', 'waad ku  mahadsantihiin sida ay nooso gaadhay');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_food`
--

CREATE TABLE `tbl_food` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_food`
--

INSERT INTO `tbl_food` (`id`, `title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) VALUES
(69, 'bariis Iyo Digaag', 'one leg iyo haf bariisa oo aad loo habeeyay. Dalbo oo hadda hel!', 1.00, 'Food-Name8037.jpg', 32, 'YES', 'NO'),
(70, 'Bariis iyo Kalluun', 'waa bariis iyo kallun aad loo shiilay oo macaan, Dalbo oo Hadda hel', 1.90, 'Food-Name1531.jpg', 32, 'Yes', 'Yes'),
(72, 'Baris Iyo Hilib', 'waa bariis iyo Hilib aad loo shiilay oo macaan, Dalbo oo Hadda hel', 2.30, 'Food-Name8604.jpg', 32, 'YES', 'YES'),
(73, 'Bariis', 'waa bariis aad u macaan, Dalbo oo Hadda hel', 1.00, 'Food-Name664.jpg', 32, 'YES', 'NO'),
(74, 'pizza large', 'pizza aad u mcaan oo waxkasta uu dhamystiran yihiin hadday thay yogorkii iyo cheese.  Dalbo oo hadda hel❕', 9.00, 'large pizza.jpg', 30, 'YES', 'NO'),
(75, 'medium Pizza ', 'pizza aad u mcaan oo waxkasta uu dhamystiran yihiin hadday thay yogorkii iyo cheese.  Dalbo oo hadda hel❕', 6.00, 'Food-Name1639.medium', 30, 'Yes', 'No'),
(76, 'Small Pizza', 'pizza aad u mcaan oo waxkasta uu dhamystiran yihiin hadday thay yogorkii iyo cheese.  Dalbo oo hadda hel❕', 4.00, 'Food-Name8108.jpg', 30, 'Yes', 'No'),
(77, 'Hemberger Iyo Hilib', 'Burger-kani waa hilib tayo sare leh oo si fiican loo kariyay  iyo rooti jilicsan, Dabo Oo Hadda Hel !. ', 5.00, 'Food-Name7736.jpg', 31, 'YES', 'YES'),
(78, 'Hemberger Iyo Hilib Digaag', 'Burger-kani waxa uu leyay hilib digag iyo khudaar  iyo rooti jilicsan. Dhadhankiisu waa mid macaan, Dabo Oo Hadda Hel !. ', 4.00, 'Food-Name3080.jpg', 31, 'Yes', 'No'),
(79, 'Hemberger  iyo laba Hilib', 'Burger-kani  uu leyhay laba Hilib , oo lagu daray khudaar  iyo rooti jilicsan. Dhadhankiisu waa mid macaan , Dabo Oo Hadda Hel !. ', 7.00, 'Food-Name5096.jpg', 31, 'Yes', 'No'),
(80, 'hemberger iyo khudrad ', 'Burger-kani Waxa uu Leyhay khudaar  iyo rooti jilicsan. Dhadhankiisu waa mid macaan ,Dabo Oo Hadda Hel !. Burger-kani Waxa uu Leyhay khudaar  iyo rooti jilicsan. Dhadhankiisu waa mid macaan ,Dabo Oo Hadda Hel !. ', 2.00, 'Food-Name5484.jpg', 31, 'Yes', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(10) UNSIGNED NOT NULL,
  `food` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_contact` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `customer_address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `food`, `price`, `qty`, `total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`) VALUES
(24, 'Bariis Iyo Digaag', 4.00, 2, 8.00, '2025-05-18 17:21:35', 'On Delivery', 'Gary Noel', '+1 (986) 933-7632', 'caqibyxu@mailinator.com', 'Et minus optio eu c'),
(25, 'Bariis iyo Digaag', 584.00, 4, 2336.00, '2025-05-18 17:22:04', 'Cancelled', 'Fay Gilliam', '+1 (422) 621-9335', 'govanywov@mailinator.com', 'Dolor amet eaque qu'),
(33, 'Bariis iyo Kalluun', 1.90, 4, 7.60, '2025-08-02 02:01:06', 'Ordered', 'Shoshana Merrill', '+1 (409) 779-3702', 'rijesyruw@mailinator.com', 'Dolor minim repudian'),
(34, 'Bariis iyo Kalluun', 1.90, 4, 7.60, '2025-08-02 02:06:46', 'Ordered', 'Shoshana Merrill', '+1 (409) 779-3702', 'rijesyruw@mailinator.com', 'Dolor minim repudian'),
(35, 'Bariis iyo Kalluun', 1.90, 1, 1.90, '2025-08-02 02:06:55', 'Ordered', 'Slade Mcgowan', '+1 (196) 587-9741', 'mutufib@mailinator.com', 'In a officia quam is'),
(36, 'Bariis iyo Kalluun', 1.90, 1, 1.90, '2025-08-02 02:07:05', 'Ordered', 'Slade Mcgowan', '+1 (196) 587-9741', 'mutufib@mailinator.com', 'In a officia quam is'),
(37, 'Bariis iyo Kalluun', 1.90, 6, 11.40, '2025-08-02 02:07:12', 'Ordered', 'Ima Houston', '+1 (551) 174-2457', 'mawopa@mailinator.com', 'Id dolor porro ut ve'),
(38, 'Bariis iyo Kalluun', 1.90, 6, 11.40, '2025-08-02 14:08:51', 'Ordered', 'Ima Houston', '+1 (551) 174-2457', 'mawopa@mailinator.com', 'Id dolor porro ut ve'),
(39, 'Bariis iyo Kalluun', 1.90, 3, 5.70, '2025-08-02 14:09:00', 'Ordered', 'Rhona Noble', '+1 (113) 236-4262', 'difepejumy@mailinator.com', 'Eligendi mollitia vo'),
(40, 'Bariis iyo Kalluun', 1.90, 3, 5.70, '2025-08-02 14:11:51', 'Ordered', 'Rhona Noble', '+1 (113) 236-4262', 'difepejumy@mailinator.com', 'Eligendi mollitia vo'),
(41, 'Bariis iyo Kalluun', 1.90, 7, 13.30, '2025-08-02 14:11:59', 'Ordered', 'Willow Mcdonald', '+1 (353) 739-3206', 'xeqoluv@mailinator.com', 'Ut corporis quis iru'),
(42, 'Bariis iyo Kalluun', 1.90, 7, 13.30, '2025-08-02 14:16:39', 'Delivered', 'Willow Mcdonald', '+1 (353) 739-3206', 'xeqoluv@mailinator.com', 'Ut corporis quis iru'),
(43, 'Bariis iyo Kalluun', 1.90, 8, 15.20, '2025-08-02 14:17:00', 'Delivered', 'Lois Gould', '+1 (709) 218-8076', 'wixowa@mailinator.com', 'Sit voluptatem et p'),
(44, 'Pizza', 5.00, 891, 4455.00, '2025-08-02 19:10:10', 'Ordered', 'Haley Ross', '+1 (506) 864-5994', 'noxeruruzy@mailinator.com', 'Perferendis unde exc'),
(45, 'Bariis iyo Kalluun', 1.90, 213, 404.70, '2025-08-02 19:18:24', 'Ordered', 'MubaariG', '+1 (955) 155-6754', 'vyxosigi@mailinator.com', 'Keen haddah');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_contact` bigint(25) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `customer_name`, `customer_email`, `customer_contact`, `customer_address`, `created_at`) VALUES
(6, 'jaison_e_mathew', '$2y$10$d//Ey6eukf3xhnFlHUhrwet/xaTQEmhmjyvEF.MTT1a5NgBbMbhke', 'Jaison E Mathew', 'jaisone.bca2023@saintgits.org', 9526519828, 'Enchakattil Chengannur', '2022-11-12 17:20:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_food`
--
ALTER TABLE `tbl_food`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
