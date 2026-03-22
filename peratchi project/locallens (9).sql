-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 25, 2025 at 06:57 AM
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
(18, 'MUTHURAJ', 'muthuraj007@gmail.com', '9876543210', 'MALE', 0, 'TIRUNELVELI', 'movefaild', 'ok', '12345678'),
(19, 'GNANASAMBANTHAN', 'sambanthan007@gmail.com', '9876543210', 'MALE', 0, 'TIRUNELVELI', 'profileimages/67e243487fd39_vivo.jpg', 'ok', '12345678');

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
(1, 18, 9, 'GENERAL AC SERVICE ', '2025-03-25 05:48:36', 'PENDING', 0),
(2, 19, 9, 'General AC service', '2025-03-25 05:50:08', 'ACCEPTED', 0);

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
(1, 'MOHANDAS', 'mohandas007@gmail.com', '9876543210', 'MALE', 'DRIVER', 9, 'CHENNAI', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(2, 'MANIKANDAN', 'manikandan007@gmail.com', '8976543210', 'MALE', 'DRIVER', 8, 'MADURAI', '3/43 East street, Manur.', 627008, '12345678'),
(3, 'ANIES MARIO SALVIOUS', 'anies007@gmail.com', '7865432190', 'MALE', 'DRIVER', 7, 'TIRUNELVELI', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(4, 'AMARARAJA', 'amara007@gmail.com', '6789054321', 'MALE', 'DRIVER', 8, 'TIRUNELVELI', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(5, 'BALAJI', 'balaji007@gmail.com', '9876543210', 'MALE', 'DRIVER', 9, 'TIRUNELVELI', '3/43 East street, Manur.', 627008, '12345678'),
(6, 'REXCLEMENT', 'rex007@gmail.com', '8976543210', 'MALE', 'DRIVER', 6, 'TIRUNELVELI', '3/43 East street, Manur.', 627008, '12345678'),
(7, 'BRIGHTWIN', 'brightwin007@gmail.com', '6789054321', 'MALE', 'DRIVER', 8, 'TIRUNELVELI', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(8, 'SEELAN', 'seelan007@gmail.com', '9876543210', 'MALE', 'DRIVER', 9, 'TIRUNELVELI', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(9, 'VENUGOPAL', 'venu007@gmail.com', '7865432190', 'MALE', 'AC MECHANIC', 2, 'COIMBATORE', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(10, 'ABU', 'abu007@gmail.com', '6789054321', 'MALE', 'AC MECHANIC', 4, 'COIMBATORE', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(11, 'SAKTHIVEL', 'sakthi007@gmail.com', '6789054321', 'MALE', 'AC MECHANIC', 4, 'COIMBATORE', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(12, 'RAHUL', 'Rahul007@gmail.com', '8976543210', 'MALE', 'MECHANIC', 6, 'COIMBATORE', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678'),
(13, 'SARAVANAVELU', 'saravana007@gmail.com', '8976543210', 'MALE', 'MECHANIC', 6, 'COIMBATORE', '3/43 East street, Manur.', 627008, '12345678'),
(14, 'VISHAL ', 'vishal007@gmail.com', '6789054321', 'MALE', 'MECHANIC', 6, 'COIMBATORE', '10/263 A Gandhinagar, Tirunelveli.', 627008, '12345678');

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
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `serprofeedback`
--
ALTER TABLE `serprofeedback`
  MODIFY `feed_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ser_pro`
--
ALTER TABLE `ser_pro`
  MODIFY `ser_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
