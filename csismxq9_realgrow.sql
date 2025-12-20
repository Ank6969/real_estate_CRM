-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2025 at 11:16 AM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `csismxq9_2447BD99`
--

-- --------------------------------------------------------

--
-- Table structure for table `age`
--

CREATE TABLE `age` (
  `id` int(12) NOT NULL,
  `age_count` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `age`
--

INSERT INTO `age` (`id`, `age_count`) VALUES
(1, 'Under 25'),
(2, '25-50'),
(3, '50-70'),
(4, '70 and Over');

-- --------------------------------------------------------

--
-- Table structure for table `Amount_Pay`
--

CREATE TABLE `Amount_Pay` (
  `id` int(50) NOT NULL,
  `cust_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `book_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cash_500` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cash_200` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cash_100` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cash_50` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `neft_acc_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `neft_ifsc` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `neft_bank_name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `neft_cust_name` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `neft_amount` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cheque_no` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cheque_amount` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cheque_bank_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cheque_cust_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `upi_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `upi_mobile` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Assign_Project`
--

CREATE TABLE `Assign_Project` (
  `assign_project_id` int(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `project_id` varchar(10) NOT NULL,
  `SiteHead` varchar(100) NOT NULL,
  `SourceHead` varchar(50) NOT NULL,
  `Sourcing_Manager` varchar(100) NOT NULL,
  `Closing_Manager` varchar(100) NOT NULL,
  `Receptionist` varchar(100) NOT NULL,
  `Telecaller` varchar(100) NOT NULL,
  `Account` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `Booking`
--

CREATE TABLE `Booking` (
  `booking_id` int(10) NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `time` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `customer_id` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `cp_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `project_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `project_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `src_id` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `close_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tele_id` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `visit_by` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `flat_no` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `wing` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `flat_type` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `area_use` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `flat_cost` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `fname1` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `lname1` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mobile1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `mobile2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email1` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `aadhar1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `pan1` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `address1` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `fname2` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `lname2` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mobile3` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `mobile4` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `aadhar2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `pan2` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email2` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `unitcost` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `agreementvalue` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `stampduty` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `registration` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `gst` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `societydevlopment` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `legal` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `Parking` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `maintenance` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `amenitiescharges` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `othercharges` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `totalpack` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `pack2` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `loan` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `rec_amt` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `token_pay` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `close_mng` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `booked` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `downpay` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Callback_details`
--

CREATE TABLE `Callback_details` (
  `ID` int(12) NOT NULL,
  `Teledata_id` int(12) NOT NULL,
  `calling_date` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `calling_time` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `Call_duration` int(12) NOT NULL,
  `descrip` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `contacted` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `time` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `remark` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clos_visit`
--

CREATE TABLE `clos_visit` (
  `vid` int(11) NOT NULL,
  `proid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `closid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `visitdate` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `fname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `lname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `location` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `pincode` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `budget` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `config` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `purpose` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `construction` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `CP_Details`
--

CREATE TABLE `CP_Details` (
  `id` int(50) NOT NULL,
  `CP_uid` varchar(50) NOT NULL,
  `Sourcing_ID` varchar(20) NOT NULL,
  `date` varchar(50) NOT NULL,
  `image` varchar(500) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(12) NOT NULL,
  `company` varchar(50) NOT NULL,
  `rera` varchar(30) NOT NULL,
  `gst` varchar(30) NOT NULL,
  `aadhar_no` varchar(20) NOT NULL,
  `pan_no` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(30) NOT NULL,
  `status` varchar(50) NOT NULL,
  `rerapdf` varchar(200) NOT NULL,
  `gstpdf` varchar(200) NOT NULL,
  `aadharpdf` varchar(200) NOT NULL,
  `panpdf` varchar(200) NOT NULL,
  `backacc` varchar(50) NOT NULL,
  `chequepdf` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `CP_Meet`
--

CREATE TABLE `CP_Meet` (
  `id` int(11) NOT NULL,
  `Sourcing_ID` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mobile` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `company` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `rera` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `gst` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `aadhar_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `pan_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `shop_img` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(11) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Customer_Details`
--

CREATE TABLE `Customer_Details` (
  `id` int(10) NOT NULL,
  `Teledata_id` int(12) NOT NULL,
  `visit_date` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `visit_time` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `lead_status` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `CP_tagtime` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `update_date` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `customervisit` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `form` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `fname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `lname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `resaddress` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `age` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `respin` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `configur` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `budget` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `construct` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `buyingpurpose` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `visit` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `visitemail` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `visitname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `visitmobile` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `visitcompany` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `visitrera` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `src_manager` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `sales_manager` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `campain` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `projectid` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `cpid` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `sourceid` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `salesid` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `receptionid` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `closingid` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `teleid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `closing_date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `preference` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `interested` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `bookingstatus` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `followdate` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `followtake` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `src_status` varchar(11) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `did` int(11) NOT NULL,
  `bookid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `img` varchar(2000) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flat`
--

CREATE TABLE `flat` (
  `id` int(12) NOT NULL,
  `type` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `flat`
--

INSERT INTO `flat` (`id`, `type`) VALUES
(1, '1BHK'),
(2, '1.5BHK'),
(3, '2BHK'),
(4, '3BHK');

-- --------------------------------------------------------

--
-- Table structure for table `Followup_Details`
--

CREATE TABLE `Followup_Details` (
  `id` int(50) NOT NULL,
  `visitorid` varchar(50) NOT NULL,
  `projectid` varchar(11) NOT NULL,
  `closingid` varchar(11) NOT NULL,
  `todaydate` varchar(20) NOT NULL,
  `nextdate` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL,
  `followup_desc` varchar(200) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `f_lead`
--

CREATE TABLE `f_lead` (
  `id` int(11) NOT NULL,
  `create_time` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `ad_id` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `ad_name` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `city` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `campaign_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `formid` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `google_lead`
--

CREATE TABLE `google_lead` (
  `id` int(11) NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `number` varchar(15) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventery`
--

CREATE TABLE `inventery` (
  `id` int(11) NOT NULL,
  `building` varchar(11) NOT NULL,
  `wing` varchar(11) NOT NULL,
  `floor` varchar(11) NOT NULL,
  `flat` varchar(11) NOT NULL,
  `flat_type` varchar(20) NOT NULL,
  `flat_area` varchar(11) NOT NULL,
  `usable_area` varchar(11) NOT NULL,
  `flat_cost` varchar(11) NOT NULL,
  `availability` varchar(11) NOT NULL,
  `cust_id` varchar(11) NOT NULL,
  `book_id` varchar(11) NOT NULL,
  `status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `logo`
--

CREATE TABLE `logo` (
  `id` int(11) NOT NULL,
  `image` varchar(1000) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `logo`
--

INSERT INTO `logo` (`id`, `image`) VALUES
(1, 'https://crm.realgrow.in/app-assets/images/realgrow_logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `meta_info`
--

CREATE TABLE `meta_info` (
  `mid` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `formid` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `accesstoken` longtext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Notification`
--

CREATE TABLE `Notification` (
  `notify_id` int(10) NOT NULL,
  `project_id` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `notify_date` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `notify_time` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `notify_head` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `notify_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `notify_msg` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `cust_id` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `notify_to` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `notify_from` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `notify_to_role` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `notify_from_role` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `notify_status` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `cstatus` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `rnotify_status` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `rstatus` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `telesite` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `telesuper` varchar(11) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `paymentid` int(11) NOT NULL,
  `bookid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `proid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `tdate` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `pay` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `pack2` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `note` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `doc` varchar(2000) COLLATE utf8_unicode_ci NOT NULL,
  `thro` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Project`
--

CREATE TABLE `Project` (
  `project_id` int(10) NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `project_logo` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `project_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `phead` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `project_rera` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `paccholder` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `paddress` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `default_color` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `brochure` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `video` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `costsheet` varchar(1000) COLLATE utf8_unicode_ci NOT NULL,
  `paccno` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `pbank` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `pifsc` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `pbranch` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `pmicr` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Proof`
--

CREATE TABLE `Proof` (
  `proof_id` int(50) NOT NULL,
  `booking_id` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `aadhar1` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `pan1` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `aadhar2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `pan2` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `payment_proof` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Staff`
--

CREATE TABLE `Staff` (
  `staff_id` int(10) NOT NULL,
  `unique_id` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `staff_image` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `fullname` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `desg` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `role_id` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `date` varchar(20) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `Staff`
--

INSERT INTO `Staff` (`staff_id`, `unique_id`, `staff_image`, `fullname`, `mobile`, `email`, `desg`, `role_id`, `username`, `password`, `status`, `date`) VALUES
(1, '', '', 'Superadmin', '', '', '', '1', 'superadmin', 'superadmin', '1', '');

-- --------------------------------------------------------

--
-- Table structure for table `teledata`
--

CREATE TABLE `teledata` (
  `id` int(11) NOT NULL,
  `project` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cdate` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `calling_date` varchar(24) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `number` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tele_id` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `fromex` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `contacted` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `Callduration` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `descrip` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `remark` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `fdate` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ftime` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `sheet` int(11) NOT NULL,
  `lead` varchar(6) COLLATE utf8_unicode_ci NOT NULL,
  `cpid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `sourceid` varchar(11) COLLATE utf8_unicode_ci NOT NULL,
  `scall` varchar(11) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `User_Role`
--

CREATE TABLE `User_Role` (
  `user_role_id` int(10) NOT NULL,
  `user_type` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `User_Role`
--

INSERT INTO `User_Role` (`user_role_id`, `user_type`, `status`) VALUES
(1, 'Superadmin', '1'),
(2, 'Site Head', '1'),
(3, 'Sourcing Manager', '1'),
(4, 'Closing Manager', '1'),
(5, 'Receptionist', '1'),
(6, 'Channel Partner', '1'),
(7, 'Source Head', '1'),
(8, 'Telecaller', '1'),
(9, 'Account', '1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Amount_Pay`
--
ALTER TABLE `Amount_Pay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Assign_Project`
--
ALTER TABLE `Assign_Project`
  ADD PRIMARY KEY (`assign_project_id`);

--
-- Indexes for table `Booking`
--
ALTER TABLE `Booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `Callback_details`
--
ALTER TABLE `Callback_details`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `clos_visit`
--
ALTER TABLE `clos_visit`
  ADD PRIMARY KEY (`vid`);

--
-- Indexes for table `CP_Details`
--
ALTER TABLE `CP_Details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `CP_Meet`
--
ALTER TABLE `CP_Meet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Customer_Details`
--
ALTER TABLE `Customer_Details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `flat`
--
ALTER TABLE `flat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Followup_Details`
--
ALTER TABLE `Followup_Details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `f_lead`
--
ALTER TABLE `f_lead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `google_lead`
--
ALTER TABLE `google_lead`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventery`
--
ALTER TABLE `inventery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logo`
--
ALTER TABLE `logo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta_info`
--
ALTER TABLE `meta_info`
  ADD PRIMARY KEY (`mid`);

--
-- Indexes for table `Notification`
--
ALTER TABLE `Notification`
  ADD PRIMARY KEY (`notify_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`paymentid`);

--
-- Indexes for table `Project`
--
ALTER TABLE `Project`
  ADD PRIMARY KEY (`project_id`);

--
-- Indexes for table `Proof`
--
ALTER TABLE `Proof`
  ADD PRIMARY KEY (`proof_id`);

--
-- Indexes for table `Staff`
--
ALTER TABLE `Staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `teledata`
--
ALTER TABLE `teledata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `User_Role`
--
ALTER TABLE `User_Role`
  ADD PRIMARY KEY (`user_role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Amount_Pay`
--
ALTER TABLE `Amount_Pay`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Assign_Project`
--
ALTER TABLE `Assign_Project`
  MODIFY `assign_project_id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Booking`
--
ALTER TABLE `Booking`
  MODIFY `booking_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Callback_details`
--
ALTER TABLE `Callback_details`
  MODIFY `ID` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `clos_visit`
--
ALTER TABLE `clos_visit`
  MODIFY `vid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CP_Details`
--
ALTER TABLE `CP_Details`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `CP_Meet`
--
ALTER TABLE `CP_Meet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Customer_Details`
--
ALTER TABLE `Customer_Details`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `did` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flat`
--
ALTER TABLE `flat`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Followup_Details`
--
ALTER TABLE `Followup_Details`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `f_lead`
--
ALTER TABLE `f_lead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `google_lead`
--
ALTER TABLE `google_lead`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventery`
--
ALTER TABLE `inventery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logo`
--
ALTER TABLE `logo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meta_info`
--
ALTER TABLE `meta_info`
  MODIFY `mid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Notification`
--
ALTER TABLE `Notification`
  MODIFY `notify_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `paymentid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Project`
--
ALTER TABLE `Project`
  MODIFY `project_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Proof`
--
ALTER TABLE `Proof`
  MODIFY `proof_id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Staff`
--
ALTER TABLE `Staff`
  MODIFY `staff_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teledata`
--
ALTER TABLE `teledata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `User_Role`
--
ALTER TABLE `User_Role`
  MODIFY `user_role_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
