-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2025 at 06:55 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `local`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`) VALUES
(1, 'balaji', '$2y$10$dGXNM0UrrbcSfKxx8zSRs.ieM4I7D0VGBLsz0h5AjGduCne8BAcEK'),
(2, 'manikandan', '$2y$10$4JXykC83FFbfkf94rd/d/.oSkDaE2sdbSmLkesHW8Ck6U93Y/dfMG');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cus_id` int(11) NOT NULL,
  `cus_name` varchar(20) DEFAULT NULL,
  `cus_email` varchar(25) DEFAULT NULL,
  `passwords` varchar(25) DEFAULT NULL,
  `phone` decimal(10,0) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `age` int(2) NOT NULL,
  `city` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cus_id`, `cus_name`, `cus_email`, `passwords`, `phone`, `gender`, `age`, `city`) VALUES
(27, 'thirumala', 'thiru@gmail.com', NULL, '8476930684', 'Male', 27, '                            murugan kovil street,tenkas\r\n                                '),
(29, 'ravi mohan', 'ravi08@gmail.com', NULL, '9898375648', 'Male', 35, 'east street,manali'),
(30, 'yamuna adiththi', 'yamuna@gmail.com', NULL, '8767853422', 'Female', 22, ' south bazaar,              '),
(31, 'thendral', 'thendral@gmail.com', NULL, '8786564357', 'Female', 20, 'vivekandhar street,murugan kuruchi'),
(32, 'miskin', 'miskin@gmail.com', NULL, '7856895692', 'Male', 24, 'east murugan street,vadapalani\r\n            '),
(33, 'anamika', 'ana@gmail.com', NULL, '7418360015', 'Female', 21, 'south car bazaar,tirunelveli'),
(34, 'Aadhithya mohan', 'aadhi@gmail.com', '$2y$10$QzN0M4SVkDxYoajGsQ', '7418360015', 'Male', 25, 'east street,gandhipuram-627206'),
(35, 'bharath', 'bharath03@gmail.com', 'abcd', '8375829504', 'Male', 23, 'madurai');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `resource_id` int(11) NOT NULL,
  `rating` int(5) NOT NULL DEFAULT '0',
  `quality_of_service` varchar(255) DEFAULT NULL,
  `comfort` varchar(255) DEFAULT NULL,
  `overall_satisfaction` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `resource_id`, `rating`, `quality_of_service`, `comfort`, `overall_satisfaction`, `created_at`) VALUES
(1, 27, 18, 4, 'poor', '3', 'not satisfied', '2025-02-17 03:23:08'),
(4, 32, 21, 4, 'need more servicing quality', '3', 'not bad', '2025-02-17 03:30:52'),
(5, 31, 18, 5, 'high', 'excellent', 'very satisfied', '2025-02-26 05:51:12');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderid` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `serpro_id` int(11) DEFAULT NULL,
  `workdesc` text,
  `orderdate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `orderstatus` enum('Pending','Completed','Cancelled','') DEFAULT 'Pending',
  `star_rating` int(11) NOT NULL,
  `total_amount` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderid`, `customer_id`, `serpro_id`, `workdesc`, `orderdate`, `orderstatus`, `star_rating`, `total_amount`) VALUES
(2, 27, 7, 'Engineer', '2025-02-13 04:29:53', 'Pending', 3, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `shopname` varchar(100) NOT NULL,
  `shopcategory` varchar(30) NOT NULL,
  `type` enum('shop','hotel','service') NOT NULL,
  `availability` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `shopname`, `shopcategory`, `type`, `availability`, `created_at`) VALUES
(13, 'kaasi vilas store', 'steel vessels', 'shop', 1, '2025-01-24 06:37:30'),
(16, 'mixer', 'electronics', 'shop', 1, '2025-01-31 04:36:17'),
(17, 'a2b veggies', 'food', 'hotel', 0, '2025-02-06 04:43:05'),
(18, 'Crocodiles', 'clothes,wearable', 'shop', 0, '2025-02-14 06:32:01'),
(19, 'janakiram', 'food', 'hotel', 1, '2025-02-14 06:32:18'),
(20, 'apollo', 'medicine', 'shop', 1, '2025-02-14 06:32:35'),
(21, 'indian stationary center', 'photocopy shop', 'shop', 0, '2025-02-14 06:33:13'),
(22, 'vasanth and co', 'kids wearable', 'shop', 0, '2025-02-14 06:33:50'),
(23, 'indian gas', 'LPG gas', 'service', 1, '2025-02-14 06:34:24'),
(24, 'nisha watch repair', 'watch sales and service', 'service', 0, '2025-02-14 06:35:24'),
(25, 'guuhu', 'huhuhuy', 'hotel', 0, '2025-02-25 04:12:01');

-- --------------------------------------------------------

--
-- Table structure for table `res_order`
--

CREATE TABLE `res_order` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `resource_id` int(11) NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `res_order`
--

INSERT INTO `res_order` (`order_id`, `user_id`, `resource_id`, `status`, `total_amount`, `created_at`) VALUES
(10, 27, 16, 'completed', '50000.00', '2025-02-14 06:45:55'),
(12, 27, 16, 'pending', '50000.00', '2025-02-14 06:46:08'),
(14, 27, 16, 'pending', '20000.00', '2025-02-14 06:47:00'),
(15, 27, 19, 'completed', '2000.00', '2025-02-14 06:47:00'),
(16, 29, 19, 'completed', '3500.00', '2025-02-14 06:47:00'),
(17, 30, 18, 'completed', '400.00', '2025-02-14 06:47:00'),
(18, 31, 19, 'pending', '20000.00', '2025-02-14 06:47:00'),
(19, 31, 24, 'completed', '15000.00', '2025-02-14 06:47:00');

-- --------------------------------------------------------

--
-- Table structure for table `serprofeedback`
--

CREATE TABLE `serprofeedback` (
  `feed_id` int(11) NOT NULL,
  `cust_id` int(11) NOT NULL,
  `ser_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `star_rating` int(11) NOT NULL,
  `review` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `ser_pro`
--

CREATE TABLE `ser_pro` (
  `ser_id` int(11) NOT NULL,
  `ser_name` varchar(20) DEFAULT NULL,
  `ser_email` varchar(25) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `gender` enum('Male','Female','','') DEFAULT NULL,
  `occupation` varchar(20) DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `city` varchar(30) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `pincode` int(11) DEFAULT NULL,
  `password` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ser_pro`
--

INSERT INTO `ser_pro` (`ser_id`, `ser_name`, `ser_email`, `phone`, `gender`, `occupation`, `experience`, `city`, `address`, `pincode`, `password`) VALUES
(7, 'AMAR RAJA', 'Amar08@gmail', '9876543210', 'Male', ' DRIVER', 10, 'Tirunelveli', 'east street,tenkasi', 627201, 'Amar'),
(8, 'VINJEEPAUL', 'vinjeepaul007@gmail', '9876543210', 'Male', 'FISHER', 10, 'Thoothukud', 'amali nagar,tiruchendur', 627201, 'Amar'),
(9, 'venkat', 'venki@gmail', '8757987686', 'Male', 'plumber', 2, 'tirchy', '2nd mosque street,gandhi nagar', 627452, '$2y$10$0IBRLuUbwg.e7hUK1S'),
(10, 'paari', 'paari@gmail.com', '6483719583', 'Male', 'Call Center', 4, 'erode', '3/65 south bazaar,keelapudi', 643267, '$2y$10$r45BgDyzK57jejkYoj'),
(11, 'raghuvaran', 'raghu@gmail.com', '8756455666', 'Male', 'Engineer', 6, 'chennai', 'south bazaar,venkalapottal', 625308, '$2y$10$qpzjSVFMLBPIX98tQx'),
(12, 'ashwin', 'ashwin007@gmail.com', '7418360015', 'Male', 'technicians', 6, 'vellore', 'south car bazaar,vellore', 627805, '$2y$10$jA2I6zKOuBAuJgl76T');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cus_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `resource_id` (`resource_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderid`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `serpro_id` (`serpro_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`);

--
-- Indexes for table `res_order`
--
ALTER TABLE `res_order`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `resource_id` (`resource_id`);

--
-- Indexes for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  ADD PRIMARY KEY (`feed_id`),
  ADD KEY `cust_id` (`cust_id`),
  ADD KEY `ser_id` (`ser_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `ser_pro`
--
ALTER TABLE `ser_pro`
  ADD PRIMARY KEY (`ser_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `res_order`
--
ALTER TABLE `res_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ser_pro`
--
ALTER TABLE `ser_pro`
  MODIFY `ser_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `customer` (`cus_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`) ON DELETE CASCADE;

--
-- Constraints for table `res_order`
--
ALTER TABLE `res_order`
  ADD CONSTRAINT `res_order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `customer` (`cus_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `res_order_ibfk_2` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`) ON DELETE CASCADE;

--
-- Constraints for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  ADD CONSTRAINT `serprofeedback_ibfk_1` FOREIGN KEY (`cust_id`) REFERENCES `customer` (`cus_id`),
  ADD CONSTRAINT `serprofeedback_ibfk_2` FOREIGN KEY (`ser_id`) REFERENCES `ser_pro` (`ser_id`),
  ADD CONSTRAINT `serprofeedback_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`orderid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
