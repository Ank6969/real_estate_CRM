-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2024 at 07:31 AM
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
-- Database: `universal`
--

-- --------------------------------------------------------

--
-- Table structure for table `k_addressdetails`
--

CREATE TABLE `k_addressdetails` (
  `addressid` int(11) NOT NULL,
  `date` varchar(20) NOT NULL,
  `userid` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `k_cate`
--

CREATE TABLE `k_cate` (
  `cate_id` int(11) NOT NULL,
  `cate_name` varchar(100) NOT NULL,
  `cate_img` varchar(1000) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `k_cate`
--

INSERT INTO `k_cate` (`cate_id`, `cate_name`, `cate_img`, `status`) VALUES
(1, 'Industrial Gears', 'upload/product/q2.jpeg', 1),
(2, 'Metal Components', 'upload/product/q1.jpeg', 1),
(3, 'Copper Components', 'upload/product/q3.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_contact`
--

CREATE TABLE `k_contact` (
  `id` int(11) NOT NULL,
  `date` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` varchar(500) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `k_contact`
--

INSERT INTO `k_contact` (`id`, `date`, `name`, `mobile`, `email`, `message`, `status`) VALUES
(1, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'werwe\r\n', 1),
(2, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'werwe\r\n', 1),
(3, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'wer', 1),
(4, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'wqewe', 1),
(5, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'wqewe', 1),
(6, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'asasds', 1),
(7, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'asasds', 1),
(8, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'ewrwr', 1),
(9, '2024-05-22', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'ewrwr', 1),
(10, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'ftytfv', 1),
(11, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'ftytfv', 1),
(12, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'erwer', 1),
(13, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'erwer', 1),
(14, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'dasdsadsa', 1),
(15, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'dasdsadsa', 1),
(16, '2024-05-23', 'ankur', '08446525888', 'ankurcsismtechnologies@gmail.com', 'dfdf', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_enq`
--

CREATE TABLE `k_enq` (
  `id` int(11) NOT NULL,
  `date` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `pro_id` varchar(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `k_enq`
--

INSERT INTO `k_enq` (`id`, `date`, `name`, `email`, `phone`, `pro_id`, `status`) VALUES
(1, '2024-05-23', 'ankur', 'ankurcsismtechnologies@gmail.com', '08446525888', '', 1),
(2, '2024-05-23', 'ankur', 'ankurcsismtechnologies@gmail.com', '08446525888', '', 1),
(3, '2024-05-23', 'ankur', 'ankurcsismtechnologies@gmail.com', '08446525888', '', 1),
(4, '2024-05-23', 'ankur', 'ankurcsismtechnologies@gmail.com', '08446525888', '1', 1),
(5, '2024-05-23', 'ankur', 'ankurcsismtechnologies@gmail.com', '08446525888', '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_prod_image`
--

CREATE TABLE `k_prod_image` (
  `img_id` int(11) NOT NULL,
  `prod_id` varchar(11) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `k_prod_image`
--

INSERT INTO `k_prod_image` (`img_id`, `prod_id`, `image`, `status`) VALUES
(1, '1', 'upload/product/gear1.jpeg', 1),
(2, '1', 'upload/product/gear17.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_slider`
--

CREATE TABLE `k_slider` (
  `sid` int(11) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `k_slider`
--

INSERT INTO `k_slider` (`sid`, `image`, `status`) VALUES
(1, 'upload/slider/banner1.png', 1),
(2, 'upload/slider/banner2.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_staff`
--

CREATE TABLE `k_staff` (
  `staff_id` int(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `k_staff`
--

INSERT INTO `k_staff` (`staff_id`, `username`, `password`, `status`) VALUES
(1, 'ui@gmail.com', 'ui@123', 1);

-- --------------------------------------------------------

--
-- Table structure for table `k_users`
--

CREATE TABLE `k_users` (
  `userid` int(11) NOT NULL,
  `userfullname` varchar(120) NOT NULL,
  `useremailid` varchar(120) NOT NULL,
  `userpassword` varchar(120) NOT NULL,
  `usermobilenumber` varchar(20) NOT NULL,
  `registerdate` varchar(50) NOT NULL,
  `status` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `k_users`
--

INSERT INTO `k_users` (`userid`, `userfullname`, `useremailid`, `userpassword`, `usermobilenumber`, `registerdate`, `status`) VALUES
(1, 'ankur', 'u@gmail.com', '123123', '08446525888', '2024-03-26', '1');

-- --------------------------------------------------------

--
-- Table structure for table `u_product`
--

CREATE TABLE `u_product` (
  `pro_id` int(11) NOT NULL,
  `pro_cate` varchar(100) NOT NULL,
  `pro_name` varchar(100) NOT NULL,
  `pro_desc` varchar(1000) NOT NULL,
  `pro_price` varchar(100) NOT NULL,
  `pro_og_price` varchar(100) NOT NULL,
  `pro_details` varchar(1000) NOT NULL,
  `ser_img` varchar(1000) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `u_product`
--

INSERT INTO `u_product` (`pro_id`, `pro_cate`, `pro_name`, `pro_desc`, `pro_price`, `pro_og_price`, `pro_details`, `ser_img`, `status`) VALUES
(1, 'Industrial Gears', 'TEST', 'The industrial is usually a scaffold piercing that joins the helix and the anti-helix part of the ear', '800', '1000', 'The industrial is usually a scaffold piercing that joins the helix and the anti-helix part of the ear', '', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `k_addressdetails`
--
ALTER TABLE `k_addressdetails`
  ADD PRIMARY KEY (`addressid`);

--
-- Indexes for table `k_cate`
--
ALTER TABLE `k_cate`
  ADD PRIMARY KEY (`cate_id`);

--
-- Indexes for table `k_contact`
--
ALTER TABLE `k_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `k_enq`
--
ALTER TABLE `k_enq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `k_prod_image`
--
ALTER TABLE `k_prod_image`
  ADD PRIMARY KEY (`img_id`);

--
-- Indexes for table `k_slider`
--
ALTER TABLE `k_slider`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `k_staff`
--
ALTER TABLE `k_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `k_users`
--
ALTER TABLE `k_users`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `u_product`
--
ALTER TABLE `u_product`
  ADD PRIMARY KEY (`pro_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `k_addressdetails`
--
ALTER TABLE `k_addressdetails`
  MODIFY `addressid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `k_cate`
--
ALTER TABLE `k_cate`
  MODIFY `cate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `k_contact`
--
ALTER TABLE `k_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `k_enq`
--
ALTER TABLE `k_enq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `k_prod_image`
--
ALTER TABLE `k_prod_image`
  MODIFY `img_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `k_slider`
--
ALTER TABLE `k_slider`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `k_staff`
--
ALTER TABLE `k_staff`
  MODIFY `staff_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `k_users`
--
ALTER TABLE `k_users`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `u_product`
--
ALTER TABLE `u_product`
  MODIFY `pro_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
