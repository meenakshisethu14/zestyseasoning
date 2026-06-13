-- phpMyAdmin SQL Dump
-- version 4.6.6
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 25, 2024 at 09:20 PM
-- Server version: 5.7.17-log
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `seasoning`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cid` int(11) NOT NULL,
  `cname` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cid`, `cname`) VALUES
(2, 'seeds'),
(3, 'crops');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_categorys`
--

CREATE TABLE `tbl_categorys` (
  `cat_id` int(11) NOT NULL,
  `cat_name` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_categorys`
--

INSERT INTO `tbl_categorys` (`cat_id`, `cat_name`) VALUES
(1, 'gardening tool'),
(2, 'sickle');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_crop`
--

CREATE TABLE `tbl_crop` (
  `crop_id` int(11) NOT NULL,
  `fid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` longtext NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_crop`
--

INSERT INTO `tbl_crop` (`crop_id`, `fid`, `name`, `category`, `description`, `price`, `stock`, `image`) VALUES
(2, 7, 'Brinjal', 'seeds', 'seeds of Brinjal', 400, 5, '../uploads/aa.jpg'),
(3, 6, 'Farm produxce sarbati wheat', 'crops', 'High in Protein, No Artificial Flavour, No Genetic Engineering, No Preservative', 6520, 22, '../uploads/wheat-grain-agriculture-seed-54084.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_crop_order`
--

CREATE TABLE `tbl_crop_order` (
  `order_id` int(87) NOT NULL,
  `crop_id` int(55) NOT NULL,
  `cid` int(59) NOT NULL,
  `num` int(59) NOT NULL,
  `amount` int(11) NOT NULL,
  `img` longtext NOT NULL,
  `pay_status` varchar(50) NOT NULL,
  `order_date` varchar(60) NOT NULL,
  `del_status` varchar(100) NOT NULL,
  `del_address` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_crop_order`
--

INSERT INTO `tbl_crop_order` (`order_id`, `crop_id`, `cid`, `num`, `amount`, `img`, `pay_status`, `order_date`, `del_status`, `del_address`) VALUES
(6, 2, 5, 1, 400, '../uploads/aa.jpg', 'paid', 'Oct-26-24', 'Shipped', 'sdd'),
(8, 3, 5, 1, 6520, '../uploads/wheat-grain-agriculture-seed-54084.jpeg', 'paid', 'Oct-26-24', 'processing', 'sdd');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cust`
--

CREATE TABLE `tbl_cust` (
  `cid` int(11) NOT NULL,
  `name` varchar(25) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `address` varchar(250) NOT NULL,
  `city` varchar(25) NOT NULL,
  `district` varchar(25) NOT NULL,
  `pincode` varchar(25) NOT NULL,
  `phnno` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_cust`
--

INSERT INTO `tbl_cust` (`cid`, `name`, `gender`, `address`, `city`, `district`, `pincode`, `phnno`, `email`) VALUES
(1, 'abc', 'male', 'gguguhkl', 'shsJKchd', 'Kasargod', 'fdfg', '1323677989', 'vsabhiith40@gmail.com'),
(2, 'abcd', 'male', 'gftyfuyghljkmi', 'tgit6hki9', 'Kasargod', 'e537t7y', '1133709974', 'vsabhi@gmail.com'),
(3, 'etsyfh', 'male', 'turyliihknfk;j', 'jhuoh', 'Kasargod', 'eaff', 'edwdwd', 'abhi@gmail.com'),
(4, 'meenakshi', 'female', 'frdtfyh', 'tfyg', 'Kasargod', '680664', '2135467889', 'meenakshi@gmail.com'),
(5, 'ganga', 'female', 'Ganga house', 'kochi', 'Ernakulam', '678909', '79077998645', 'ganga@gmail.com'),
(6, 'manila', 'female', 'abc', 'panampilly', 'Ernakulam', '678904', '7907766547', 'amrutha@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_farmer`
--

CREATE TABLE `tbl_farmer` (
  `fid` int(11) NOT NULL,
  `name` varchar(25) NOT NULL,
  `address` varchar(250) NOT NULL,
  `city` varchar(25) NOT NULL,
  `district` varchar(25) NOT NULL,
  `image` varchar(250) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `age` int(25) NOT NULL,
  `email` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_farmer`
--

INSERT INTO `tbl_farmer` (`fid`, `name`, `address`, `city`, `district`, `image`, `phone`, `gender`, `age`, `email`) VALUES
(1, 'adff', 'gyghjh', 'gggg', 'Wayanad', '', '234567', '', 34, 'abc@gmail.com'),
(2, 'ravi', 'kundoor', 'kodungalloor', 'Thrissur', '', '99999989', '', 56, 'ravi@gmail.com'),
(3, 'anna', 'valiyaveed', 'ernakulam', 'Ernakulam', '', '12345678', '', 20, 'anna@gmail.com'),
(4, 'anu', 'anunteveed', 'manakkakadav', 'Ernakulam', 'download (1).jpeg', '1234567890', '', 34, 'anu@gmail.com'),
(5, 'ammu', 'ammunte veed', 'kadavanthra', 'Ernakulam', '', '098765432', 'female', 25, 'ammukutty@gmail.com'),
(6, 'anitha', 'anitha house', 'kochi', 'Thrissur', '', '9987654332', 'female', 12, 'anitha@gmail.com'),
(7, 'riyan', 'riyan villa', 'kollam', 'Kollam', '../uploads/user2.jpg', '9946421998', 'male', 28, 'riyan@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(22) NOT NULL,
  `email` varchar(44) NOT NULL,
  `feedback` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `name`, `email`, `feedback`) VALUES
(1, 'manila', 'amrutha@gmail.com', 'better'),
(3, 'manila', 'manilamaniyan97@gmail.com', 'better');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `username` varchar(25) NOT NULL,
  `password` varchar(25) NOT NULL,
  `type` varchar(25) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`username`, `password`, `type`, `status`) VALUES
('1234567', '1234567', 'tbl_cust', '1'),
('', '098765', 'customer', '1'),
('abhi@gmail.com', '1234567890', 'customer', '1'),
('meenakshi@gmail.com', '12345', 'customer', '1'),
('ccc@gmail.com', '12345', 'seller', '1'),
('anna@gmail.com', '12345', 'farmer', '1'),
('anu@gmail.com', '12345', 'farmer', '1'),
('ammukutty@gmail.com', '123456', 'farmer', '1'),
('admin', 'admin', 'admin', ''),
('123@gmail.com', '12345', 'seller', '1'),
('anitha@gmail.com', '1234', 'farmer', '1'),
('riyan@gmail.com', '1234', 'farmer', '1'),
('ganga@gmail.com', '123', 'customer', '1'),
('liza@gmail.com', '1234', 'seller', '1'),
('amrutha@gmail.com', '123', 'customer', '1');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_news`
--

CREATE TABLE `tbl_news` (
  `news_id` int(11) NOT NULL,
  `topic` longtext NOT NULL,
  `description` longtext NOT NULL,
  `date` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_news`
--

INSERT INTO `tbl_news` (`news_id`, `topic`, `description`, `date`, `type`) VALUES
(1, 'Agri Buisness', 'AgroStar partners Spanish firm Biorizon Biotech to offer advanced biologicals to Indian farmers', '2024-10-25', 'farmer'),
(2, 'Fertilizer subsidy', 'The government has decided to provide a subsidy of Rs 24,475 crore on phosphatic and potassic (P&K) fertilizers for the rabi season. ', '2024-10-26', 'farmer'),
(3, 'Agricultural Equipment', 'Big agricultural and construction equipment manufacturers in the American Midwest are on a mission to lure Silicon Valley tech workers who have been caught up in a wave of hiring freezes and layoffs, executives told Reuters.', '2024-10-26', 'seller');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seller`
--

CREATE TABLE `tbl_seller` (
  `sid` int(11) NOT NULL,
  `name` varchar(25) NOT NULL,
  `address` varchar(250) NOT NULL,
  `city` varchar(25) NOT NULL,
  `district` varchar(25) NOT NULL,
  `image` varchar(25) NOT NULL,
  `licence` varchar(25) NOT NULL,
  `phone` varchar(25) NOT NULL,
  `gender` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_seller`
--

INSERT INTO `tbl_seller` (`sid`, `name`, `address`, `city`, `district`, `image`, `licence`, `phone`, `gender`, `email`) VALUES
(1, 'raju', 'drsrfvgvhbn', 'grfg', 'Kasargod', '', '12345', '9967431008', 'male', '123@gmail.com'),
(2, 'liza', 'liza house', 'kottayam', 'Kottayam', '../uploads/pf2.jpg', 'fxpm123', '9946421007', 'female', 'liza@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tools`
--

CREATE TABLE `tbl_tools` (
  `tool_id` int(11) NOT NULL,
  `sid` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` longtext NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_tools`
--

INSERT INTO `tbl_tools` (`tool_id`, `sid`, `name`, `category`, `description`, `price`, `stock`, `image`) VALUES
(1, 1, 'oblivion', 'gardening tool', 'Oblivion gardening tools', 1276, 2, '../uploads/garden.jpg'),
(2, 2, 'SICKLE', 'sickle', 'A sickle, bagging hook, reaping-hook or grasshook is a single-handed agricultural tool', 470, 19, '../uploads/images.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tools_order`
--

CREATE TABLE `tbl_tools_order` (
  `order_id` int(11) NOT NULL,
  `tool_id` int(50) NOT NULL,
  `fid` int(50) NOT NULL,
  `num` int(50) NOT NULL,
  `amount` int(50) NOT NULL,
  `img` longtext NOT NULL,
  `pay_status` varchar(40) NOT NULL,
  `order_date` varchar(40) NOT NULL,
  `del_status` varchar(15) NOT NULL,
  `del_address` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_tools_order`
--

INSERT INTO `tbl_tools_order` (`order_id`, `tool_id`, `fid`, `num`, `amount`, `img`, `pay_status`, `order_date`, `del_status`, `del_address`) VALUES
(3, 1, 7, 1, 1276, '../uploads/garden.jpg', 'paid', 'Oct-26-24', 'processing', 'bcde'),
(4, 2, 6, 1, 470, '../uploads/images.jpg', 'paid', 'Oct-26-24', 'processing', 'abc');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `tbl_categorys`
--
ALTER TABLE `tbl_categorys`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `tbl_crop`
--
ALTER TABLE `tbl_crop`
  ADD PRIMARY KEY (`crop_id`);

--
-- Indexes for table `tbl_crop_order`
--
ALTER TABLE `tbl_crop_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `tbl_cust`
--
ALTER TABLE `tbl_cust`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `tbl_farmer`
--
ALTER TABLE `tbl_farmer`
  ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_news`
--
ALTER TABLE `tbl_news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `tbl_tools`
--
ALTER TABLE `tbl_tools`
  ADD PRIMARY KEY (`tool_id`);

--
-- Indexes for table `tbl_tools_order`
--
ALTER TABLE `tbl_tools_order`
  ADD PRIMARY KEY (`order_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_categorys`
--
ALTER TABLE `tbl_categorys`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tbl_crop`
--
ALTER TABLE `tbl_crop`
  MODIFY `crop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_crop_order`
--
ALTER TABLE `tbl_crop_order`
  MODIFY `order_id` int(87) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `tbl_cust`
--
ALTER TABLE `tbl_cust`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tbl_farmer`
--
ALTER TABLE `tbl_farmer`
  MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_news`
--
ALTER TABLE `tbl_news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_seller`
--
ALTER TABLE `tbl_seller`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tbl_tools`
--
ALTER TABLE `tbl_tools`
  MODIFY `tool_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tbl_tools_order`
--
ALTER TABLE `tbl_tools_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
