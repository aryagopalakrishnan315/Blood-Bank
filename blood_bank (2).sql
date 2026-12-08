-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 05, 2025 at 01:44 PM
-- Server version: 5.7.42-0ubuntu0.18.04.1
-- PHP Version: 7.2.24-0ubuntu0.18.04.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood_bank`
--

-- --------------------------------------------------------

--
-- Table structure for table `blood_group`
--

CREATE TABLE `blood_group` (
  `group_id` int(11) NOT NULL,
  `group_name` enum('A+','B+','A-','B-','AB+','AB-','O+','O-') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_group`
--

INSERT INTO `blood_group` (`group_id`, `group_name`) VALUES
(1, 'B+'),
(2, 'A+'),
(3, 'A-'),
(4, 'B-'),
(5, 'AB+'),
(6, 'AB-'),
(7, 'O+'),
(8, 'O-');

-- --------------------------------------------------------

--
-- Table structure for table `blood_inventory`
--

CREATE TABLE `blood_inventory` (
  `blood_inventory_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `blood_type_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `recieved_date` date NOT NULL,
  `expiry_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_inventory`
--

INSERT INTO `blood_inventory` (`blood_inventory_id`, `group_id`, `blood_type_id`, `quantity`, `recieved_date`, `expiry_date`) VALUES
(24, 1, 1, 50, '2025-02-05', '2025-03-07'),
(25, 1, 2, 50, '2025-02-05', '2025-03-07'),
(26, 1, 4, 50, '2025-02-05', '2025-03-07'),
(27, 1, 3, 50, '2025-02-05', '2025-03-07');

-- --------------------------------------------------------

--
-- Table structure for table `blood_type_details`
--

CREATE TABLE `blood_type_details` (
  `blood_type_id` int(11) NOT NULL,
  `blood_component` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_type_details`
--

INSERT INTO `blood_type_details` (`blood_type_id`, `blood_component`) VALUES
(1, 'Plasma'),
(2, 'RBC'),
(3, 'WBC'),
(4, 'Platelets'),
(5, 'Wholeblood');

-- --------------------------------------------------------

--
-- Table structure for table `donation`
--

CREATE TABLE `donation` (
  `donation_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `group_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `test_result_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donation`
--

INSERT INTO `donation` (`donation_id`, `donor_id`, `date`, `group_id`, `quantity`, `test_result_id`, `request_id`) VALUES
(8, 13, '2025-02-05', 1, 200, 10, 13);

-- --------------------------------------------------------

--
-- Table structure for table `donation_request`
--

CREATE TABLE `donation_request` (
  `request_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `approved_yn` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donation_request`
--

INSERT INTO `donation_request` (`request_id`, `donor_id`, `date`, `approved_yn`) VALUES
(11, 13, '2025-02-05', 'y'),
(16, 14, '2025-02-23', 'y');

-- --------------------------------------------------------

--
-- Table structure for table `donor`
--

CREATE TABLE `donor` (
  `donor_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('male','female','others') NOT NULL,
  `group_id` int(11) NOT NULL,
  `contact` varchar(11) NOT NULL,
  `house_name` text NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `district` text NOT NULL,
  `password` varchar(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `location` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donor`
--

INSERT INTO `donor` (`donor_id`, `name`, `age`, `gender`, `group_id`, `contact`, `house_name`, `pincode`, `district`, `password`, `email`, `location`) VALUES
(13, 'ARYA', 21, 'female', 1, '8594051246', 'malayil', '682305', 'Ernakulam', '12345', 'arya@gmail.com', 'chottanikkara'),
(14, 'Anandhu', 28, 'male', 3, '9072968354', 'veed', '682305', 'Ernakulam', '1111', 'anandhu@gmail.com', 'perumbamb');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `login_id` int(11) NOT NULL,
  `password` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `password`) VALUES
(1234, 'blood');

-- --------------------------------------------------------

--
-- Table structure for table `recipient`
--

CREATE TABLE `recipient` (
  `recipient_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('male','female','others') NOT NULL,
  `group_id` int(11) NOT NULL,
  `contact` varchar(11) NOT NULL,
  `house_name` text NOT NULL,
  `pincode` varchar(6) NOT NULL,
  `district` text NOT NULL,
  `password` varchar(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `location` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recipient`
--

INSERT INTO `recipient` (`recipient_id`, `name`, `age`, `gender`, `group_id`, `contact`, `house_name`, `pincode`, `district`, `password`, `email`, `location`) VALUES
(13, 'Deepa', 50, 'female', 2, '9072968354', 'veed h', '682305', 'Ernakulam', '1122', 'deepa@gmail.com', 'kurrekad');

-- --------------------------------------------------------

--
-- Table structure for table `recipient_request`
--

CREATE TABLE `recipient_request` (
  `reci_request_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `blood_type_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `date_needed` date NOT NULL,
  `approved_yn` varchar(1) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recipient_request`
--

INSERT INTO `recipient_request` (`reci_request_id`, `recipient_id`, `group_id`, `blood_type_id`, `date`, `date_needed`, `approved_yn`, `quantity`) VALUES
(6, 13, 2, 1, '2025-01-05', '2025-02-09', 'y', 20);

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `test_id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `test_date` date NOT NULL,
  `test_result` enum('passed','failed') NOT NULL,
  `issue_found` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`test_id`, `donor_id`, `test_date`, `test_result`, `issue_found`) VALUES
(10, 13, '2025-01-06', 'passed', 'no'),
(11, 14, '2025-01-19', 'passed', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `trans_id` int(11) NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `reci_request_id` int(11) NOT NULL,
  `blood_type_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `quantity` int(11) NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`trans_id`, `recipient_id`, `reci_request_id`, `blood_type_id`, `date`, `quantity`, `group_id`) VALUES
(2, 13, 6, 1, '2025-02-09', 50, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blood_group`
--
ALTER TABLE `blood_group`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  ADD PRIMARY KEY (`blood_inventory_id`);

--
-- Indexes for table `blood_type_details`
--
ALTER TABLE `blood_type_details`
  ADD PRIMARY KEY (`blood_type_id`);

--
-- Indexes for table `donation`
--
ALTER TABLE `donation`
  ADD PRIMARY KEY (`donation_id`);

--
-- Indexes for table `donation_request`
--
ALTER TABLE `donation_request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `donor`
--
ALTER TABLE `donor`
  ADD PRIMARY KEY (`donor_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `recipient`
--
ALTER TABLE `recipient`
  ADD PRIMARY KEY (`recipient_id`);

--
-- Indexes for table `recipient_request`
--
ALTER TABLE `recipient_request`
  ADD PRIMARY KEY (`reci_request_id`);

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`test_id`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`trans_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blood_group`
--
ALTER TABLE `blood_group`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  MODIFY `blood_inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `blood_type_details`
--
ALTER TABLE `blood_type_details`
  MODIFY `blood_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `donation`
--
ALTER TABLE `donation`
  MODIFY `donation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `donation_request`
--
ALTER TABLE `donation_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `donor`
--
ALTER TABLE `donor`
  MODIFY `donor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `recipient`
--
ALTER TABLE `recipient`
  MODIFY `recipient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `recipient_request`
--
ALTER TABLE `recipient_request`
  MODIFY `reci_request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `test`
--
ALTER TABLE `test`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `trans_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
