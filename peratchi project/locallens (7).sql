-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 21, 2025 at 08:49 AM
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
-- Database: `locallens`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cus_id` int(11) NOT NULL,
  `cus_name` varchar(20) DEFAULT NULL,
  `cus_email` varchar(25) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `gender` varchar(15) DEFAULT NULL,
  `age` int(20) DEFAULT NULL,
  `city` varchar(30) DEFAULT NULL,
  `filepath` varchar(100) NOT NULL,
  `subscription` varchar(10) NOT NULL,
  `passwords` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cus_id`, `cus_name`, `cus_email`, `phone`, `gender`, `age`, `city`, `filepath`, `subscription`, `passwords`) VALUES
(2, 'Victor S P', 'victor@gmail', '9876543210', 'MALE', 60, 'Tirunelveli', '', 'ok', 'balajimurugadass'),
(3, 'RAJAKUMAR', 'rajkumar007@gmail.com', '9087654321', 'MALE', 0, 'TIRUNELVELI', '', 'ok', 'raja007'),
(4, 'AJITH KUMAR', 'ajith007@gmail.com', '9087654341', 'MALE', 0, 'TIRUNELVELI', '', '0', 'Tahla@007'),
(5, 'VIJAY', 'vijay007@gmail.com', '8907684321', 'MALE', 0, 'TIRUNELVELI', '', '0', 'Thalapathy007'),
(6, 'A.VINCENT JEEGAN PAU', 'vinjeepaul@gmail.com', '8907684321', 'FEMALE', 0, 'TIRUNELVELI', '', '0', 'vinama'),
(7, 'SAHA', 'saha@gmail.com', '3464264264', 'MALE', 0, 'THOOTHUKUDI', '', '0', 'saha2211'),
(8, 'VISHAL', 'vizzz@gmail.com', '9677952424', 'MALE', 0, 'CHENNAI', '', '0', '2424'),
(9, 'SURESH', 'suresh007@gmail.com', '8610999999', 'MALE', 0, 'TIRUNELVELI', '', '0', 'Suresh007'),
(10, 'JERAMIA ELIOT', 'jeramia07@gmail.com', '9898989898', 'MALE', 0, 'COIMBATORE', '', '0', 'Jeramia@07'),
(11, 'GENERAL', 'general@gmail.com', '4444444444', 'MALE', 0, 'MADURAI', '', '0', 'genera'),
(12, 'GENERAL', 'genera@gmail.com', '3333333333', 'MALE', 0, 'CHENNAI', '', '0', 'genera'),
(13, 'GENERAL', 'gener@gmail.com', '4444444444', 'MALE', 0, 'MADURAI', 'hi', '0', 'gener'),
(14, 'MURUGADOSS', 'murugaa@gmail.com', '7364858395', 'MALE', 0, 'VELLORE', 'hi', '0', 'muru'),
(15, 'PHP', 'php@gmail.com', '4444444444', 'MALE', 0, 'THIRUCHI', 'movefaild', '0', 'php'),
(16, NULL, NULL, NULL, NULL, NULL, NULL, '', 'ok', NULL);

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
  `orderstatus` varchar(255) DEFAULT NULL,
  `star_rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderid`, `customer_id`, `serpro_id`, `workdesc`, `orderdate`, `orderstatus`, `star_rating`) VALUES
(4, 2, 13, 'Acting Driver', '2024-12-18 04:30:04', 'REJECTED', 0),
(5, 2, 13, 'CAB driver', '2024-12-18 04:33:09', 'COMPLETED', 0),
(6, 2, 12, 'Acting driver KERALA', '2024-12-18 04:59:24', 'REJECTED', 0),
(7, 2, 9, 'Acting Driver to chennai', '2025-01-03 04:42:03', 'COMPLETED', 0),
(8, 2, 13, 'Acting driver for MLA car', '2025-01-03 04:50:46', 'REJECTED', 0),
(9, 2, 10, 'to thirupathi', '2025-01-04 04:44:04', 'CANCEL', 0),
(10, 2, 12, 'driving to andra', '2025-01-10 05:51:31', 'CANCEL', 0),
(11, 3, 14, 'Acting driver to thirupathi', '2025-01-24 03:54:52', 'REJECTED', 0),
(12, 2, 8, 'asss', '2025-01-28 04:09:14', 'ACCEPTED', 0),
(13, 2, 8, '', '2025-01-31 07:03:54', 'CANCEL', 0),
(14, 2, 8, 'Acting to kuttralam', '2025-02-07 07:47:22', 'CANCEL', 0),
(15, 2, 8, 'Acting driver to kerala', '2025-02-07 07:48:39', 'CANCEL', 0),
(16, 2, 8, 'Acting driver to kerala', '2025-02-07 07:49:05', 'CANCEL', 0),
(17, 2, 8, 'Acting driver to kerala', '2025-02-07 07:49:16', 'CANCEL', 0),
(18, 2, 9, 'ASDFi', '2025-02-13 05:12:40', 'CANCEL', 0),
(19, 2, 13, 'acting to nagerkovil', '2025-03-01 05:14:37', 'ACCEPTED', 0),
(20, 2, 19, 'AC is not working ', '2025-03-05 07:56:38', 'CANCEL', 0),
(21, 2, 15, 'Chennai to Tiruchendur', '2025-03-10 05:42:02', 'CANCEL', 0),
(22, 2, 14, 'Minister Driver to Chennai Ministery of TamilNadu', '2025-03-10 05:46:32', 'CANCEL', 0),
(23, 2, 8, '', '2025-03-13 07:07:17', 'CANCEL', 0),
(24, 2, 14, 'Acting Driver to kerala', '2025-03-21 04:53:38', 'CANCEL', 0),
(25, 2, 15, 'Acting driver to karnataka', '2025-03-21 04:55:48', 'CANCEL', 0),
(26, 2, 11, '', '2025-03-21 05:02:06', 'CANCEL', 0),
(27, 2, 10, '', '2025-03-21 05:02:57', 'PENDING', 0),
(28, 2, 9, 'acting to kerala', '2025-03-21 06:37:00', 'PENDING', 0),
(29, 2, 10, 'Acting driver to Malasiya', '2025-03-21 06:55:16', 'CANCEL', 0);

-- --------------------------------------------------------

--
-- Table structure for table `resource`
--

CREATE TABLE `resource` (
  `resource_id` int(11) NOT NULL,
  `shopname` varchar(100) NOT NULL,
  `shopcategory` varchar(30) NOT NULL,
  `availability` int(11) NOT NULL,
  `shoplocation` varchar(20) NOT NULL,
  `shoppin` varchar(6) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `resource`
--

INSERT INTO `resource` (`resource_id`, `shopname`, `shopcategory`, `availability`, `shoplocation`, `shoppin`, `created_at`) VALUES
(1, 'selvarathanam', 'supermarket', 1, 'Tirunelveli', '627008', '2025-03-08 05:20:31'),
(2, 'selvarathanam', 'supermarket', 1, 'Madurai', '627008', '2025-03-08 05:20:41'),
(3, 'selvarathanam', 'supermarket', 1, 'tirunelveli', '627008', '2025-03-08 05:20:45'),
(4, 'selvarathanam', 'supermarket', 1, 'tirunelveli', '627008', '2025-03-08 05:20:48'),
(5, 'selvarathanam', 'supermarket', 1, 'tirunelveli', '627008', '2025-03-08 05:20:51'),
(6, 'selvarathanam', 'supermarket', 1, 'tirunelveli', '627008', '2025-03-08 05:20:54'),
(7, 'vasnath&co', 'electronics', 1, 'tirunelveli', '627009', '2025-03-08 05:32:03'),
(8, 'vasnath&co', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:32:05'),
(9, 'vasnath&co', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:32:09'),
(10, 'vasnath&co', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:32:11'),
(11, 'grias', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:32:53'),
(12, 'grias', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:36:42'),
(13, 'grias', 'electronics', 1, 'Madurai', '627008', '2025-03-08 05:36:44'),
(14, 'grias', 'electronics', 1, 'tirunelveli', '627008', '2025-03-08 05:36:47');

-- --------------------------------------------------------

--
-- Table structure for table `serprofeedback`
--

CREATE TABLE `serprofeedback` (
  `feed_id` int(11) NOT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `ser_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `star_rating` int(11) DEFAULT NULL,
  `review` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `serprofeedback`
--

INSERT INTO `serprofeedback` (`feed_id`, `cust_id`, `ser_id`, `order_id`, `star_rating`, `review`) VALUES
(41, 2, 13, 5, 3, 'ggoo'),
(42, 2, 9, 7, 5, 'GOOD');

-- --------------------------------------------------------

--
-- Table structure for table `ser_pro`
--

CREATE TABLE `ser_pro` (
  `ser_id` int(11) NOT NULL,
  `ser_name` varchar(20) DEFAULT NULL,
  `ser_email` varchar(25) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `gender` varchar(15) DEFAULT NULL,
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
(8, 'BALAJI', 'balaji007@gmail.com', '8765432121', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(9, 'MANIKANDAN', 'mani007@gmail.com', '9087654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(10, 'AMARARAJA', 'amara007@gmail.com', '9087654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(11, 'ANIES MARIO SALVIOUS', 'anies007@gmail.com', '9807654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(12, 'RAHUL', 'rahul007@gmail.com', '9807654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(13, 'ABU', 'abu007@gmail.com', '9807654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(14, 'KILI', 'kili007@gmail.com', '9807654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(15, 'BRIGHTWIN', 'brightwin007@gmail.com', '9807654321', 'MALE', 'DRIVER', 5, 'CHENNAI', 'dasfdaf', 627008, 'balaji007'),
(16, 'SUNDAR PICHCHAI', 'ceo01@gmail.com', '7687567829', 'MALE', 'Cheif', 4, 'THIRUCHI', '3/43 moolaikarapetti', 627008, 'google'),
(17, 'KANNAN', 'kanan07@gamil.com', '9999999999', 'MALE', 'AC MECHANIC', 8, 'SALEM', '10/234 abcd nagar,salem', 627009, 'Kannan@007'),
(18, 'VENKAT', 'venkat07@gamil.com', '9898989898', 'MALE', 'AC MECHANIC', 8, 'SALEM', '10/234 abcd nagar,salem', 627009, 'Venkat@007'),
(19, 'RAM', 'Ram07@gamil.com', '2222222222', 'MALE', 'AC MECHANIC', 20, 'Tiruchirappalli', '10/234 abcd nagar,trichy', 627000, 'Rams@007');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cus_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderid`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `serpro_id` (`serpro_id`);

--
-- Indexes for table `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`resource_id`);

--
-- Indexes for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  ADD PRIMARY KEY (`feed_id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `cust_id` (`cust_id`),
  ADD KEY `ser_id` (`ser_id`);

--
-- Indexes for table `ser_pro`
--
ALTER TABLE `ser_pro`
  ADD PRIMARY KEY (`ser_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `ser_pro`
--
ALTER TABLE `ser_pro`
  MODIFY `ser_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`cus_id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`serpro_id`) REFERENCES `ser_pro` (`ser_id`);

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
