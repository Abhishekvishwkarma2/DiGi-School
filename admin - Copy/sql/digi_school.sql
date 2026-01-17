-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 18, 2025 at 02:43 PM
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
-- Database: `digi_school`
--

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `city_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `country_id`, `state_id`, `city_name`) VALUES
(1, 1, 1, 'Dhanbad');

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `isd_code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`country_id`, `country_name`, `isd_code`) VALUES
(1, 'India', '91');

-- --------------------------------------------------------

--
-- Table structure for table `fee_dues`
--

CREATE TABLE `fee_dues` (
  `id` int(11) NOT NULL,
  `admission_number` varchar(50) DEFAULT NULL,
  `fee_head_id` int(11) DEFAULT NULL,
  `amount_to_be_paid` varchar(200) DEFAULT NULL,
  `amount_paid` varchar(200) DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT NULL,
  `months` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_heads`
--

CREATE TABLE `fee_heads` (
  `id` int(11) NOT NULL,
  `fee_heading` varchar(255) DEFAULT NULL,
  `group_name` varchar(100) DEFAULT NULL,
  `frequency` varchar(50) DEFAULT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `months` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_heads`
--

INSERT INTO `fee_heads` (`id`, `fee_heading`, `group_name`, `frequency`, `account_name`, `months`, `created_at`) VALUES
(1, 'Annual Fee', 'General', 'Annual', 'Admission Fees', 'Apr', '2025-08-05 07:02:15'),
(2, 'T Fees', 'General', 'Monthly', 'Admission Fees', 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec', '2025-08-05 07:03:34'),
(3, 'Tuition Fee', 'General', 'Monthly', 'Admission Fees', 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec', '2025-08-05 10:21:42'),
(4, 'Science Fee', 'General', 'Half Yearly', 'Admission Fees', 'Apr,Oct', '2025-08-14 09:39:38'),
(5, 'Exam Fee', 'General', 'Quarterly', 'Admission Fees', 'Apr,Aug,Dec', '2025-08-14 09:39:38'),
(6, 'Admission Fees', 'General', 'Annual', 'Admission Fees', 'Apr', '2025-08-16 06:56:51');

-- --------------------------------------------------------

--
-- Table structure for table `fee_payment_details`
--

CREATE TABLE `fee_payment_details` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(200) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `fee_head` varchar(255) NOT NULL,
  `months_applied` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_payment_details`
--

INSERT INTO `fee_payment_details` (`id`, `transaction_id`, `admission_no`, `fee_head`, `months_applied`, `amount`, `created_at`) VALUES
(1, 'TXN20250818144116', '1056', 'Tuition Fee                                                                            (Apr)', 'Apr', 500.00, '2025-08-18 12:41:16'),
(2, 'TXN20250818144116', '1056', 'Admission Fee                                                                            (Apr)', 'Apr', 5000.00, '2025-08-18 12:41:16'),
(3, 'TXN20250818144116', '1056', 'Transport Fee (Route 3)                                                                            (Apr)', 'Apr', 700.00, '2025-08-18 12:41:16');

-- --------------------------------------------------------

--
-- Table structure for table `fee_plan_config`
--

CREATE TABLE `fee_plan_config` (
  `id` int(11) NOT NULL,
  `fee_head_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `fee_value` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_plan_config`
--

INSERT INTO `fee_plan_config` (`id`, `fee_head_id`, `class_id`, `category_id`, `fee_value`, `created_at`) VALUES
(1, 1, 7, 8, 500.00, '2025-08-16 17:48:47'),
(2, 1, 7, 9, 500.00, '2025-08-16 17:48:47'),
(3, 8, 7, 9, 5000.00, '2025-08-16 17:49:41'),
(4, 1, 7, 10, 100.00, '2025-08-16 18:09:54');

-- --------------------------------------------------------

--
-- Table structure for table `fee_transactions`
--

CREATE TABLE `fee_transactions` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `admission_number` varchar(200) NOT NULL,
  `class` varchar(100) NOT NULL,
  `fee_head_id` int(11) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `total_amount` varchar(200) NOT NULL,
  `discount_applied` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_date` date DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `months_paid` varchar(255) NOT NULL,
  `transaction_date` datetime NOT NULL DEFAULT current_timestamp(),
  `transaction_id` varchar(200) NOT NULL,
  `mode` varchar(200) NOT NULL,
  `cash` varchar(200) NOT NULL,
  `online` varchar(200) NOT NULL,
  `online_txn_no` varchar(200) NOT NULL,
  `late_fine` varchar(200) NOT NULL,
  `dues` varchar(200) NOT NULL,
  `updated_at` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_transactions`
--

INSERT INTO `fee_transactions` (`id`, `student_id`, `admission_number`, `class`, `fee_head_id`, `amount_paid`, `total_amount`, `discount_applied`, `payment_date`, `remarks`, `months_paid`, `transaction_date`, `transaction_id`, `mode`, `cash`, `online`, `online_txn_no`, `late_fine`, `dues`, `updated_at`) VALUES
(1, 3, '1056', '7', NULL, 6000.00, '0', 0.00, NULL, 'Fee Payment', 'Apr', '2025-08-18 18:11:16', 'TXN20250818144116', 'Online', '3000', '3000', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `master_admin`
--

CREATE TABLE `master_admin` (
  `admin_id` int(5) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` text DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_admin`
--

INSERT INTO `master_admin` (`admin_id`, `name`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin', 'admin', 'admin', '2025-08-02 15:36:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_caste`
--

CREATE TABLE `master_caste` (
  `caste_id` int(5) NOT NULL,
  `caste` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_caste`
--

INSERT INTO `master_caste` (`caste_id`, `caste`, `created_at`, `updated_at`) VALUES
(1, 'Lohara', '2025-08-05 16:38:44', NULL),
(2, '', '2025-08-16 15:55:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_category`
--

CREATE TABLE `master_category` (
  `category_id` int(5) NOT NULL,
  `category` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_category`
--

INSERT INTO `master_category` (`category_id`, `category`, `created_at`, `updated_at`) VALUES
(8, 'Old', '2025-08-16 17:46:15', NULL),
(9, 'New', '2025-08-16 17:46:19', NULL),
(10, 'SC', '2025-08-16 18:09:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_class`
--

CREATE TABLE `master_class` (
  `class_id` int(5) NOT NULL,
  `class` varchar(100) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `incharge` varchar(50) DEFAULT NULL,
  `no_of_seats` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_class`
--

INSERT INTO `master_class` (`class_id`, `class`, `prefix`, `incharge`, `no_of_seats`, `created_at`, `updated_at`) VALUES
(7, 'I', 'Std.', 'S Mitra', '60', '2025-08-16 17:47:12', NULL),
(8, 'II', 'Std.', 'NA', '60', '2025-08-16 17:47:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_company_info`
--

CREATE TABLE `master_company_info` (
  `company_id` int(5) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `pincode` varchar(6) DEFAULT NULL,
  `tax_no` char(15) DEFAULT NULL,
  `pan_no` char(10) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `website` varchar(200) NOT NULL,
  `session` varchar(50) DEFAULT NULL,
  `books_start_on` date DEFAULT NULL,
  `year_closing_date` date DEFAULT NULL,
  `school_logo` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_company_info`
--

INSERT INTO `master_company_info` (`company_id`, `company_name`, `address`, `country`, `state`, `city`, `pincode`, `tax_no`, `pan_no`, `mobile`, `phone`, `email`, `website`, `session`, `books_start_on`, `year_closing_date`, `school_logo`, `created_at`, `updated_at`) VALUES
(1, 'GGCET ST XAVIER\'S INTERNATIONAL SCHOOL', 'Sri Ram Kunj,\r\n8-lane Hirak Road, Nawadih,', 'India', 'Jharkhand', 'Dhanbad', '828130', '20AAACH7409R1ZF', 'BAJPC4350M', '8092051349', '7070756888', 'ggcet@rediffmail.com', 'https://xis.net.in/', '2025-26', '2025-04-01', '2026-03-31', 'rename_school_logo', '2025-08-02 17:19:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_family`
--

CREATE TABLE `master_family` (
  `family_id` int(5) NOT NULL,
  `family_name` varchar(100) NOT NULL,
  `remarks` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master_fee_head_group`
--

CREATE TABLE `master_fee_head_group` (
  `fee_head_group_id` int(5) NOT NULL,
  `fee_head` varchar(100) NOT NULL,
  `group_name` varchar(200) NOT NULL,
  `frequency` varchar(200) NOT NULL,
  `account_name` varchar(200) NOT NULL,
  `month` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_fee_head_group`
--

INSERT INTO `master_fee_head_group` (`fee_head_group_id`, `fee_head`, `group_name`, `frequency`, `account_name`, `month`, `created_at`, `updated_at`) VALUES
(1, 'Tuition Fee', 'General', 'Monthly', 'Admission Fees', 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec', '2025-08-05 15:53:21', NULL),
(2, 'Annual Fee', 'General', 'Annual', 'Admission Fees', 'Apr', '2025-08-05 15:53:43', NULL),
(4, 'Transport Fee', 'General', 'Monthly', 'Admission Fees', 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec', '2025-08-14 14:33:51', NULL),
(5, 'Late Fine', 'General', 'Monthly', 'Admission Fees', 'Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec', '2025-08-14 14:33:51', NULL),
(6, 'Science Fee', 'General', 'Half Yearly', 'Admission Fees', 'Apr,Oct', '2025-08-14 09:39:38', NULL),
(7, 'Exam Fee', 'General', 'Quarterly', 'Admission Fees', 'Apr,Aug,Dec', '2025-08-14 09:39:38', NULL),
(8, 'Admission Fee', 'General', 'Annual', 'Admission Fees', 'Apr', '2025-08-16 12:29:32', NULL),
(9, 'Improvement Fees', 'General', 'Annual', 'Admission Fees', 'April,May,June,July,August,September,October,November,December,January,February,March', '2025-08-16 14:57:44', NULL),
(10, 'Improvement Charges', 'General', 'Annual', 'Admission Fees', 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar', '2025-08-16 14:59:25', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_house`
--

CREATE TABLE `master_house` (
  `house_id` int(5) NOT NULL,
  `house` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master_section`
--

CREATE TABLE `master_section` (
  `section_id` int(5) NOT NULL,
  `section` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_section`
--

INSERT INTO `master_section` (`section_id`, `section`, `created_at`, `updated_at`) VALUES
(1, 'A', '2025-08-05 16:54:51', NULL),
(2, 'B', '2025-08-05 16:54:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_student_details`
--

CREATE TABLE `master_student_details` (
  `student_id` int(5) NOT NULL,
  `admission_no` varchar(200) NOT NULL,
  `student_name` varchar(200) NOT NULL,
  `class` varchar(200) NOT NULL,
  `section` varchar(200) NOT NULL,
  `roll_no` varchar(200) NOT NULL,
  `route` varchar(200) NOT NULL,
  `bus_no` varchar(200) NOT NULL,
  `caste` varchar(200) NOT NULL,
  `category` varchar(200) NOT NULL,
  `house` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `state` varchar(200) NOT NULL,
  `city` varchar(200) NOT NULL,
  `pincode` varchar(200) NOT NULL,
  `contact_no` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `dob` varchar(200) NOT NULL,
  `gender` varchar(200) NOT NULL,
  `father_name` varchar(200) NOT NULL,
  `f_contact_no` varchar(200) NOT NULL,
  `f_qualification` varchar(200) NOT NULL,
  `f_occupation` varchar(200) NOT NULL,
  `f_dob` varchar(200) NOT NULL,
  `mother_name` varchar(200) NOT NULL,
  `m_contact_no` varchar(200) NOT NULL,
  `m_qualification` varchar(200) NOT NULL,
  `m_occupation` varchar(200) NOT NULL,
  `m_dob` varchar(200) NOT NULL,
  `parent_wedding_date` varchar(200) NOT NULL,
  `student_photo` varchar(200) NOT NULL,
  `father_photo` varchar(200) NOT NULL,
  `mother_photo` varchar(200) NOT NULL,
  `last_school_name` varchar(200) NOT NULL,
  `tc` varchar(200) NOT NULL,
  `cc` varchar(200) NOT NULL,
  `report` varchar(200) NOT NULL,
  `dob_certificate` varchar(200) NOT NULL,
  `affidevit` varchar(200) NOT NULL,
  `remarks` text NOT NULL,
  `last_exam_given` varchar(200) NOT NULL,
  `year` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL,
  `marks` varchar(200) NOT NULL,
  `board_university` varchar(200) NOT NULL,
  `blood_group` varchar(200) NOT NULL,
  `vision_left` varchar(200) NOT NULL,
  `vision_right` varchar(200) NOT NULL,
  `height` varchar(200) NOT NULL,
  `weight` varchar(200) NOT NULL,
  `dental_hygiene` varchar(200) NOT NULL,
  `hostel_room_no` varchar(200) NOT NULL,
  `bed_no` varchar(200) NOT NULL,
  `scholarship_no` varchar(200) NOT NULL,
  `admission_form_no` varchar(200) NOT NULL,
  `date_of_admission` varchar(200) NOT NULL,
  `ledger_balance` varchar(200) NOT NULL,
  `commnents` varchar(200) NOT NULL,
  `aadhar` varchar(200) NOT NULL,
  `biometric_rfid_no` varchar(200) NOT NULL,
  `child_unique_id` varchar(200) NOT NULL,
  `gr_no` varchar(200) NOT NULL,
  `family` varchar(200) NOT NULL,
  `status_in_school` varchar(200) NOT NULL,
  `discontinue_date` varchar(200) NOT NULL,
  `adm_cate` varchar(200) NOT NULL,
  `route_id` int(5) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_student_details`
--

INSERT INTO `master_student_details` (`student_id`, `admission_no`, `student_name`, `class`, `section`, `roll_no`, `route`, `bus_no`, `caste`, `category`, `house`, `address`, `state`, `city`, `pincode`, `contact_no`, `email`, `dob`, `gender`, `father_name`, `f_contact_no`, `f_qualification`, `f_occupation`, `f_dob`, `mother_name`, `m_contact_no`, `m_qualification`, `m_occupation`, `m_dob`, `parent_wedding_date`, `student_photo`, `father_photo`, `mother_photo`, `last_school_name`, `tc`, `cc`, `report`, `dob_certificate`, `affidevit`, `remarks`, `last_exam_given`, `year`, `status`, `marks`, `board_university`, `blood_group`, `vision_left`, `vision_right`, `height`, `weight`, `dental_hygiene`, `hostel_room_no`, `bed_no`, `scholarship_no`, `admission_form_no`, `date_of_admission`, `ledger_balance`, `commnents`, `aadhar`, `biometric_rfid_no`, `child_unique_id`, `gr_no`, `family`, `status_in_school`, `discontinue_date`, `adm_cate`, `route_id`, `created_at`, `updated_at`) VALUES
(2, '1055', 'Anika Vishwkarma', '7', 'A', '1', '', '', 'Lohar', '8', '', 'Koyla Nagar', 'Jharkhand', 'Dhanbad', '82005', '9708266110', 'anikavishwkarma28@gmail.com', '2024-05-04', 'Female', 'Abhishwek Vishwkarma', '9708266110', 'Diploma in CSE', 'Private Job', '1995-08-19', 'Priti Kumari', '9905054401', 'Graduation', 'Housewife', '2001-07-21', '2022-12-02', '', '', '', 'NA', '', '', '', '', '', '', '', '', '', '', '', 'B+', '', '', '', '', '', '', '', '', '1051', '', '', '', '86236114402', '', '', '', '', 'Active', '', 'old', 0, '2025-08-05 15:28:45', NULL),
(3, '1056', 'Sunil Kumar', '\n7', 'A', '2', '', '', 'Lohar', '9', '', 'Koyla Nagar', 'Jharkhand', 'Dhanbad', '82005', '987653210', 'anikavishwkarma28@gmail.com', '2024-05-04', 'Female', 'Abhishwek Vishwkarma', '9708266110', 'Diploma in CSE', 'Private Job', '1995-08-19', 'Priti Kumari', '9905054401', 'Graduation', 'Housewife', '2001-07-21', '2022-12-02', '', '', '', 'NA', '', '', '', '', '', '', '', '', '', '', '', 'B+', '', '', '', '', '', '', '', '', '1051', '', '', '', '86236114402', '', '', '', '', 'Active', '', 'new', 3, '2025-08-05 15:28:45', NULL),
(4, '1057', 'Mohit Kumar', '8', 'A', '2', '', '', 'Lohar', '10', '', 'Koyla Nagar', 'Jharkhand', 'Dhanbad', '82005', '987653210', 'anikavishwkarma28@gmail.com', '2024-05-04', 'Female', 'Abhishwek Vishwkarma', '9708266110', 'Diploma in CSE', 'Private Job', '1995-08-19', 'Priti Kumari', '9905054401', 'Graduation', 'Housewife', '2001-07-21', '2022-12-02', '', '', '', 'NA', '', '', '', '', '', '', '', '', '', '', '', 'B+', '', '', '', '', '', '', '', '', '1051', '', '', '', '86236114402', '', '', '', '', 'Active', '', 'new', 3, '2025-08-05 15:28:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `master_vehicle`
--

CREATE TABLE `master_vehicle` (
  `vehicle_id` int(5) NOT NULL,
  `vehicle_no` varchar(100) NOT NULL,
  `registration_no` varchar(100) NOT NULL,
  `insurance_due_date` date NOT NULL,
  `driver_name` varchar(100) NOT NULL,
  `driver_mobile` varchar(100) NOT NULL,
  `licence_no` varchar(100) NOT NULL,
  `licence_renew_date` date NOT NULL,
  `conductor_name` varchar(100) NOT NULL,
  `conductor_mobile` varchar(100) NOT NULL,
  `type` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_vehicle`
--

INSERT INTO `master_vehicle` (`vehicle_id`, `vehicle_no`, `registration_no`, `insurance_due_date`, `driver_name`, `driver_mobile`, `licence_no`, `licence_renew_date`, `conductor_name`, `conductor_mobile`, `type`, `created_at`, `updated_at`) VALUES
(1, '1', 'JH10W6758', '2025-08-03', 'Abhishek Vishwkarma', '970826110', 'JH1020250816', '2031-08-16', 'Santosh Mahato', '9876543210', 'Bike', '2025-08-16 14:38:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`route_id`, `route_name`, `start_point`, `end_point`, `remarks`) VALUES
(1, 'Route 1', 'NA', 'School', NULL),
(2, 'Route 2', 'Koyla Nagar', 'School', NULL),
(3, 'Route 3', 'Bhuli', 'School', NULL),
(4, '', '', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `route_fee_plan`
--

CREATE TABLE `route_fee_plan` (
  `plan_id` int(11) NOT NULL,
  `route_id` int(11) NOT NULL,
  `frequency` enum('Monthly','Quarterly','Half-Yearly','Annually') DEFAULT 'Monthly',
  `fee_value` decimal(10,2) NOT NULL,
  `months` varchar(50) DEFAULT 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `route_fee_plan`
--

INSERT INTO `route_fee_plan` (`plan_id`, `route_id`, `frequency`, `fee_value`, `months`) VALUES
(2, 2, 'Monthly', 1000.00, 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar'),
(3, 3, 'Monthly', 700.00, 'Apr');

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

CREATE TABLE `state` (
  `state_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`state_id`, `country_id`, `state_name`) VALUES
(1, 1, 'Jharkhand');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`city_id`),
  ADD KEY `country_id` (`country_id`),
  ADD KEY `state_id` (`state_id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `fee_dues`
--
ALTER TABLE `fee_dues`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_heads`
--
ALTER TABLE `fee_heads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_payment_details`
--
ALTER TABLE `fee_payment_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_plan_config`
--
ALTER TABLE `fee_plan_config`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_transactions`
--
ALTER TABLE `fee_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_admin`
--
ALTER TABLE `master_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `master_caste`
--
ALTER TABLE `master_caste`
  ADD PRIMARY KEY (`caste_id`);

--
-- Indexes for table `master_category`
--
ALTER TABLE `master_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `master_class`
--
ALTER TABLE `master_class`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `master_company_info`
--
ALTER TABLE `master_company_info`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `master_family`
--
ALTER TABLE `master_family`
  ADD PRIMARY KEY (`family_id`);

--
-- Indexes for table `master_fee_head_group`
--
ALTER TABLE `master_fee_head_group`
  ADD PRIMARY KEY (`fee_head_group_id`);

--
-- Indexes for table `master_house`
--
ALTER TABLE `master_house`
  ADD PRIMARY KEY (`house_id`);

--
-- Indexes for table `master_section`
--
ALTER TABLE `master_section`
  ADD PRIMARY KEY (`section_id`);

--
-- Indexes for table `master_student_details`
--
ALTER TABLE `master_student_details`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `master_vehicle`
--
ALTER TABLE `master_vehicle`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`route_id`);

--
-- Indexes for table `route_fee_plan`
--
ALTER TABLE `route_fee_plan`
  ADD PRIMARY KEY (`plan_id`),
  ADD KEY `route_id` (`route_id`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`state_id`),
  ADD KEY `country_id` (`country_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fee_dues`
--
ALTER TABLE `fee_dues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_heads`
--
ALTER TABLE `fee_heads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fee_payment_details`
--
ALTER TABLE `fee_payment_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fee_plan_config`
--
ALTER TABLE `fee_plan_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fee_transactions`
--
ALTER TABLE `fee_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `master_admin`
--
ALTER TABLE `master_admin`
  MODIFY `admin_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `master_caste`
--
ALTER TABLE `master_caste`
  MODIFY `caste_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `master_category`
--
ALTER TABLE `master_category`
  MODIFY `category_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `master_class`
--
ALTER TABLE `master_class`
  MODIFY `class_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `master_company_info`
--
ALTER TABLE `master_company_info`
  MODIFY `company_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `master_family`
--
ALTER TABLE `master_family`
  MODIFY `family_id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_fee_head_group`
--
ALTER TABLE `master_fee_head_group`
  MODIFY `fee_head_group_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `master_house`
--
ALTER TABLE `master_house`
  MODIFY `house_id` int(5) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_section`
--
ALTER TABLE `master_section`
  MODIFY `section_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `master_student_details`
--
ALTER TABLE `master_student_details`
  MODIFY `student_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `master_vehicle`
--
ALTER TABLE `master_vehicle`
  MODIFY `vehicle_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `route_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `route_fee_plan`
--
ALTER TABLE `route_fee_plan`
  MODIFY `plan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `state_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `city`
--
ALTER TABLE `city`
  ADD CONSTRAINT `city_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country` (`country_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `city_ibfk_2` FOREIGN KEY (`state_id`) REFERENCES `state` (`state_id`) ON DELETE CASCADE;

--
-- Constraints for table `route_fee_plan`
--
ALTER TABLE `route_fee_plan`
  ADD CONSTRAINT `route_fee_plan_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE;

--
-- Constraints for table `state`
--
ALTER TABLE `state`
  ADD CONSTRAINT `state_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country` (`country_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
