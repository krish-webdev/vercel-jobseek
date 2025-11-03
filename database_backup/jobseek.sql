-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2025 at 06:52 PM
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
-- Database: `jobseek`
--

-- --------------------------------------------------------

--
-- Table structure for table `apply`
--

CREATE TABLE `apply` (
  `apply_id` int(11) NOT NULL,
  `user_id_apply` int(10) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `city` varchar(100) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `hiring_id` int(10) NOT NULL,
  `job_title` varchar(100) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `apply_date` date NOT NULL DEFAULT current_timestamp(),
  `apply_status` varchar(10) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `apply`
--

INSERT INTO `apply` (`apply_id`, `user_id_apply`, `user_name`, `gender`, `email`, `mobile`, `city`, `birth_date`, `hiring_id`, `job_title`, `company_name`, `apply_date`, `apply_status`) VALUES
(14, 73, 'Krish Virani', 'male', 'knvirani330@gmail.com', '9999999999', 'Surat', '0000-00-00', 12, 'Virtual Relationship Banking - Sales Officer', 'Housing Development Finance Corporation', '2025-07-24', 'pending'),
(15, 73, 'Krish Virani', 'male', 'knvirani330@gmail.com', '9999999999', 'Surat', '0000-00-00', 18, 'Frontend Developer', 'Tata Consultancy Services', '2025-07-24', 'approve'),
(16, 76, 'aman', 'male', 'aman@test.com', '8888888888', 'Kalyan-Dombivli', '0000-00-00', 18, 'Frontend Developer', 'Tata Consultancy Services', '2025-07-25', 'reject');

-- --------------------------------------------------------

--
-- Table structure for table `bachelor_degree`
--

CREATE TABLE `bachelor_degree` (
  `degree_id` int(11) NOT NULL,
  `degree` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bachelor_degree`
--

INSERT INTO `bachelor_degree` (`degree_id`, `degree`) VALUES
(1, 'Bachelor of Arts'),
(2, 'Bachelor of Science'),
(3, 'Bachelor of Engineering'),
(4, 'Bachelor of Technology'),
(5, 'Bachelor of Commerce'),
(6, 'Bachelor of Business Administration'),
(7, 'Bachelor of Computer Applications'),
(8, 'Bachelor of Education'),
(9, 'Bachelor of Fine Arts'),
(10, 'Bachelor of Laws'),
(11, 'Bachelor of Architecture'),
(12, 'Bachelor of Pharmacy'),
(13, 'Bachelor of Medicine, Bachelor of Surgery'),
(14, 'Bachelor of Dental Surgery'),
(15, 'Bachelor of Science in Nursing'),
(16, 'Bachelor of Hotel Management'),
(17, 'Bachelor of Social Work');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category`) VALUES
(1, 'IT'),
(2, 'Pharma'),
(3, 'Finance'),
(4, 'Education'),
(5, 'Retail'),
(6, 'Manufacturing');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `city_id` int(11) NOT NULL,
  `city` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `city`) VALUES
(1, 'Mumbai'),
(2, 'Delhi'),
(3, 'Bengaluru'),
(4, 'Hyderabad'),
(5, 'Ahmedabad'),
(6, 'Chennai'),
(7, 'Kolkata'),
(8, 'Surat'),
(9, 'Pune'),
(10, 'Jaipur'),
(11, 'Lucknow'),
(12, 'Kanpur'),
(13, 'Nagpur'),
(14, 'Indore'),
(15, 'Thane'),
(16, 'Bhopal'),
(17, 'Visakhapatnam'),
(18, 'Pimpri-Chinchwad'),
(19, 'Patna'),
(20, 'Vadodara'),
(21, 'Ghaziabad'),
(22, 'Ludhiana'),
(23, 'Agra'),
(24, 'Nashik'),
(25, 'Faridabad'),
(26, 'Meerut'),
(27, 'Rajkot'),
(28, 'Kalyan-Dombivli'),
(29, 'Vasai-Virar'),
(30, 'Varanasi');

-- --------------------------------------------------------

--
-- Table structure for table `hiring`
--

CREATE TABLE `hiring` (
  `hiring_id` int(11) NOT NULL,
  `user_id` int(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `job_category` varchar(100) DEFAULT NULL,
  `job_title` varchar(100) DEFAULT NULL,
  `job_role` varchar(100) DEFAULT NULL,
  `salary` varchar(50) DEFAULT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `job_type` varchar(50) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `skill1` varchar(100) DEFAULT NULL,
  `skill2` varchar(100) DEFAULT NULL,
  `skill3` varchar(100) DEFAULT NULL,
  `skill4` varchar(100) DEFAULT NULL,
  `skill5` varchar(100) DEFAULT NULL,
  `date` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hiring`
--

INSERT INTO `hiring` (`hiring_id`, `user_id`, `email`, `company_name`, `job_category`, `job_title`, `job_role`, `salary`, `experience`, `job_type`, `city`, `description`, `skill1`, `skill2`, `skill3`, `skill4`, `skill5`, `date`) VALUES
(1, 21, 'tcs@test.com', 'tcs', 'it', 'Frontend Developer', 'Junior React Developer', '30000-40000', '1 Yrs', 'Full-Time', 'Delhi', 'Vestibulum sed mauris malesuada, pharetra libero eget, varius turpis. Donec efficitur leo est. Nunc eu augue quis odio pulvinar sollicitudin eu sit amet massa. Donec dui nisi, gravida sed sapien in, tincidunt pharetra nisl. Aliquam feugiat vehicula urna ac scelerisque. Etiam tempus, turpis eget mattis pellentesque, dui eros ullamcorper lectus.', 'web development', '', '', '', 'MERN stack', '2025-03-12'),
(2, 21, 'tcs@test.com', 'tcs', 'it', 'Backend Developer', 'Junior Node.js Developer', 'Not Disclosed', '1 Yrs', 'Full-Time', 'Bengaluru', 'Quisque metus eros, eleifend tempus tincidunt nec, dictum quis orci. Phasellus sed aliquet arcu, ac porta sapien. Proin mattis turpis urna, eget pharetra dolor tempor ut. Nam quam nulla, fermentum eu efficitur eu, vehicula et quam. Sed felis purus, aliquet sed nisi ut, accumsan gravida purus. Aenean molestie neque eu dui varius, ut malesuada ligula bibendum. Etiam et scelerisque magna.', 'MERN Stack', 'Javascript', 'Deeployment', 'backend', 'database', '2025-07-16'),
(3, 21, 'tcs@test.com', 'tcs', 'it', 'Frontend Developer', 'Junior React Developer', '30000-40000', '1 Yrs', 'Full-Time', 'Surat', 'Vestibulum sed mauris malesuada, pharetra libero eget, varius turpis. Donec efficitur leo est. Nunc eu augue quis odio pulvinar sollicitudin eu sit amet massa. Donec dui nisi, gravida sed sapien in, tincidunt pharetra nisl. Aliquam feugiat vehicula urna ac scelerisque. Etiam tempus, turpis eget mattis pellentesque, dui eros ullamcorper lectus.', 'web development', '', '', '', 'MERN stack', '2025-03-12'),
(4, 21, 'tcs@test.com', 'tcs', 'it', 'Backend Developer', 'Junior Node.js Developer', 'Not Disclosed', 'fresher', 'Full-Time', 'Bengaluru', 'Quisque metus eros, eleifend tempus tincidunt nec, dictum quis orci. Phasellus sed aliquet arcu, ac porta sapien. Proin mattis turpis urna, eget pharetra dolor tempor ut. Nam quam nulla, fermentum eu efficitur eu, vehicula et quam. Sed felis purus, aliquet sed nisi ut, accumsan gravida purus. Aenean molestie neque eu dui varius, ut malesuada ligula bibendum. Etiam et scelerisque magna.', 'MERN Stack', 'Javascript', 'Deeployment', 'backend', 'database', '2025-07-16'),
(5, 21, 'tcs@test.com', 'tcs', 'it', 'Backend Developer', 'Junior Node.js Developer', 'Not Disclosed', 'fresher', 'Full-Time', 'Mumbai', 'Quisque metus eros, eleifend tempus tincidunt nec, dictum quis orci. Phasellus sed aliquet arcu, ac porta sapien. Proin mattis turpis urna, eget pharetra dolor tempor ut. Nam quam nulla, fermentum eu efficitur eu, vehicula et quam. Sed felis purus, aliquet sed nisi ut, accumsan gravida purus. Aenean molestie neque eu dui varius, ut malesuada ligula bibendum. Etiam et scelerisque magna.', 'MERN Stack', 'Javascript', 'Deeployment', 'backend', 'database', '2025-07-16'),
(6, 21, 'tcs@test.com', 'tcs', 'it', 'Backend Developer', 'Junior Node.js Developer', '30000-40000', 'fresher', 'Full-Time', 'Bengaluru', 'Quisque metus eros, eleifend tempus tincidunt nec, dictum quis orci. Phasellus sed aliquet arcu, ac porta sapien. Proin mattis turpis urna, eget pharetra dolor tempor ut. Nam quam nulla, fermentum eu efficitur eu, vehicula et quam. Sed felis purus, aliquet sed nisi ut, accumsan gravida purus. Aenean molestie neque eu dui varius, ut malesuada ligula bibendum. Etiam et scelerisque magna.', 'MERN Stack', 'Javascript', 'Deeployment', 'backend', 'database', '2025-07-16'),
(7, 26, 'ujjivan@test.com', 'Ujjivan Small Finance Bank', 'Finance', 'Financial Inclusion Officer', 'Personal Banker', '30000-40000', '2 Yrs', 'Full-Time', 'Delhi', 'This profile is directly responsible for business generation, customer acquisition and customer servicing for Deposit Products, Digital channels and Third Party Insurance products\r\nThe profile role includes cross-selling to existing customers as well as acquisition of new customers through referral and family banking\r\nOffer and onboard customers on CASA and Term deposit products to customer, their family members and their references.\r\nOffer and onboard customers on Digital platforms including Mobile banking, UPI, UPI QR and download of Hello Ujjivan.\r\nDeliver prompt customer services; be accessible to customers at all times for Digital Banking and Deposit Product queries.', 'financial inclusion', 'management reporting', 'cross selling', 'banking products', 'claim settlement', '2025-07-17'),
(8, 26, 'ujjivan@test.com', 'Ujjivan Small Finance Bank', 'Finance', 'Financial Inclusion Officer', 'Personal Banker', '50000+', '3 Yrs', 'Full-Time', 'Delhi', 'This profile is directly responsible for business generation, customer acquisition and customer servicing for Deposit Products, Digital channels and Third Party Insurance products\r\nThe profile role includes cross-selling to existing customers as well as acquisition of new customers through referral and family banking\r\nOffer and onboard customers on CASA and Term deposit products to customer, their family members and their references.\r\nOffer and onboard customers on Digital platforms including Mobile banking, UPI, UPI QR and download of Hello Ujjivan.\r\nDeliver prompt customer services; be accessible to customers at all times for Digital Banking and Deposit Product queries.', 'financial inclusion', 'management reporting', 'cross selling', 'banking products', 'claim settlement', '2025-07-17'),
(9, 26, 'ujjivan@test.com', 'Ujjivan Small Finance Bank', 'Finance', 'Financial Inclusion Officer', 'Personal Banker', '30000-40000', '4 Yrs', 'Full-Time', 'Delhi', 'This profile is directly responsible for business generation, customer acquisition and customer servicing for Deposit Products, Digital channels and Third Party Insurance products\r\nThe profile role includes cross-selling to existing customers as well as acquisition of new customers through referral and family banking\r\nOffer and onboard customers on CASA and Term deposit products to customer, their family members and their references.\r\nOffer and onboard customers on Digital platforms including Mobile banking, UPI, UPI QR and download of Hello Ujjivan.\r\nDeliver prompt customer services; be accessible to customers at all times for Digital Banking and Deposit Product queries.', 'financial inclusion', 'management reporting', 'cross selling', 'banking products', 'claim settlement', '2025-07-17'),
(10, 26, 'ujjivan@test.com', 'Ujjivan Small Finance Bank', 'Finance', 'Financial Inclusion Officer', 'Personal Banker', '30000-40000', '5 Yrs', 'Full-Time', 'Delhi', 'This profile is directly responsible for business generation, customer acquisition and customer servicing for Deposit Products, Digital channels and Third Party Insurance products\r\nThe profile role includes cross-selling to existing customers as well as acquisition of new customers through referral and family banking\r\nOffer and onboard customers on CASA and Term deposit products to customer, their family members and their references.\r\nOffer and onboard customers on Digital platforms including Mobile banking, UPI, UPI QR and download of Hello Ujjivan.\r\nDeliver prompt customer services; be accessible to customers at all times for Digital Banking and Deposit Product queries.', 'financial inclusion', 'management reporting', 'cross selling', 'banking products', 'claim settlement', '2025-07-17'),
(11, 21, 'tcs@test.com', 'tcs', 'it', 'Frontend Developer', 'Junior React Developer', '30000-40000', '1 Yrs', 'Full-Time', 'Delhi', 'Vestibulum sed mauris malesuada, pharetra libero eget, varius turpis. Donec efficitur leo est. Nunc eu augue quis odio pulvinar sollicitudin eu sit amet massa. Donec dui nisi, gravida sed sapien in, tincidunt pharetra nisl. Aliquam feugiat vehicula urna ac scelerisque. Etiam tempus, turpis eget mattis pellentesque, dui eros ullamcorper lectus.', 'web development', '', '', '', 'MERN stack', '2025-03-12'),
(12, 72, 'knvirani330@gmail.com', 'Housing Development Finance Corporation', 'IT', 'Virtual Relationship Banking - Sales Officer', 'BFSI, Investments & Trading - Other', 'Not Disclosed', 'fresher', 'Part-Time', 'Mumbai', '•Continuous engagement with the portfolio customers mapped as per the contact policy, with accurate & complete capture of interaction details.\r\n•Call handling as per defined standards.\r\n•Accurate resolution for customer queries.\r\n•Promoting Digital Banking services for a superior customer service experience.\r\n•Profiling of customers in order to aid right cross-servicing of Bank products\r\n•Accurate logging and resolution of complaints.\r\n•Attrition control of customers.\r\n•Regular interactions with the customers and pro-actively assessing customer needs.\r\n•Deepening relationship by cross selling \'sticky products\' like Demat, Bill Pay, Advisory etc.\r\n•Ensure portfolio quality of relationship while racing considering eligibility.\r\n•Monitor large amount movements and account closure from the deposit accounts.\r\n•Ensure retention of customers', 'Good English Communication', 'Basic Banking', 'Customer Service', 'Customer Handling', '', '2025-07-21'),
(18, 70, 'knvirani330@gmail.com', 'Tata Consultancy Services', 'IT', 'Frontend Developer', 'Junior React Developer', 'Not Disclosed', 'Fresher', 'Internship', 'Agra', 'hhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhh', 'Web Dev', '', '', '', '', '2025-07-24'),
(20, 70, 'knvirani330@gmail.com', 'Tata Consultancy Services', 'IT', 'Message Show', 'Messanger', 'Not Disclosed', 'Fresher', 'Internship', 'Agra', 'hhhhhhhhhhhhhhhhhhh', '', '', '', '', '', '2025-07-25');

-- --------------------------------------------------------

--
-- Table structure for table `job_seeker`
--

CREATE TABLE `job_seeker` (
  `user_id` int(10) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `bachelor_degree` varchar(100) DEFAULT NULL,
  `bachelor_degree_college` varchar(100) DEFAULT NULL,
  `bachelor_degree_percentage` varchar(100) DEFAULT NULL,
  `bachelor_degree_year` varchar(100) DEFAULT NULL,
  `master_degree` varchar(100) DEFAULT NULL,
  `master_degree_college` varchar(100) DEFAULT NULL,
  `master_degree_percentage` varchar(100) DEFAULT NULL,
  `master_degree_year` varchar(100) DEFAULT NULL,
  `skill1` varchar(100) DEFAULT NULL,
  `skill2` varchar(100) DEFAULT NULL,
  `skill3` varchar(100) DEFAULT NULL,
  `skill4` varchar(100) DEFAULT NULL,
  `skill5` varchar(100) DEFAULT NULL,
  `language1` varchar(100) DEFAULT NULL,
  `language1_know` varchar(100) DEFAULT NULL,
  `language2` varchar(100) DEFAULT NULL,
  `language2_know` varchar(100) DEFAULT NULL,
  `language3` varchar(100) DEFAULT NULL,
  `language3_know` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_seeker`
--

INSERT INTO `job_seeker` (`user_id`, `user_name`, `bachelor_degree`, `bachelor_degree_college`, `bachelor_degree_percentage`, `bachelor_degree_year`, `master_degree`, `master_degree_college`, `master_degree_percentage`, `master_degree_year`, `skill1`, `skill2`, `skill3`, `skill4`, `skill5`, `language1`, `language1_know`, `language2`, `language2_know`, `language3`, `language3_know`) VALUES
(73, 'Krish Virani', 'Bachelor of Computer Applications', 'S V Patel College', '91%', '2024', '', '', '', '', 'Web Dev', '', '', '', '', 'English', 'Can speak, read and write', '', 'Can read and write', '', 'Can read and write'),
(74, 'joker', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(75, 'jekky', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(76, 'aman', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(77, 'karan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(79, 'baman', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `language`
--

CREATE TABLE `language` (
  `language_id` int(10) NOT NULL,
  `language` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `language`
--

INSERT INTO `language` (`language_id`, `language`) VALUES
(1, 'English'),
(2, 'Hindi'),
(3, 'Gujarati'),
(4, 'Marathi'),
(5, 'Punjabi'),
(6, 'Tamil'),
(7, 'Telugu'),
(8, 'Kannada'),
(9, 'Malayalam'),
(10, 'Bengali'),
(11, 'Urdu'),
(12, 'Assamese'),
(13, 'Odia'),
(14, 'Konkani'),
(15, 'Manipuri'),
(16, 'Nepali'),
(17, 'Sanskrit'),
(18, 'Sindhi'),
(19, 'Bodo'),
(20, 'Dogri');

-- --------------------------------------------------------

--
-- Table structure for table `master_degree`
--

CREATE TABLE `master_degree` (
  `degree_id` int(11) NOT NULL,
  `degree` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_degree`
--

INSERT INTO `master_degree` (`degree_id`, `degree`) VALUES
(1, 'Master of Arts'),
(2, 'Master of Science'),
(3, 'Master of Business Administration'),
(4, 'Master of Technology'),
(5, 'Master of Engineering'),
(6, 'Master of Education'),
(7, 'Master of Philosophy'),
(8, 'Master of Research'),
(9, 'Master of Laws'),
(10, 'Master of Fine Arts'),
(11, 'Master of Public Health'),
(12, 'Master of Social Work'),
(13, 'Master of Computer Applications'),
(14, 'Master of Architecture'),
(15, 'Master of Pharmacy'),
(16, 'Master of Dental Surgery'),
(17, 'Master of Nursing'),
(18, 'Master of Hotel Management'),
(19, 'Master of Journalism'),
(20, 'Master of Mass Communication');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `role` varchar(30) NOT NULL,
  `company_category` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `password` varchar(16) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `role`, `company_category`, `gender`, `email`, `mobile`, `city`, `birth_date`, `password`, `date`) VALUES
(69, 'Western India Palm Refined Oils Limited', 'company_recruiter', 'IT', '-', 'knvirani330@gmail.com', '9999999999', '-', NULL, 'wipro', '2025-07-21'),
(70, 'Tata Consultancy Services', 'company_recruiter', 'IT', '-', 'knvirani330@gmail.com', '9999999999', '-', NULL, 'tcs', '2025-07-21'),
(71, 'Infosys Limited', 'company_recruiter', 'IT', '-', 'knvirani330@gmail.com', '9999999999', '-', NULL, 'infosys', '2025-07-21'),
(72, 'Housing Development Finance Corporation', 'company_recruiter', 'Finance', '-', 'knvirani330@gmail.com', '9999999999', '-', NULL, 'hdfc', '2025-07-21'),
(73, 'Krish Virani', 'job_seeker', '-', 'male', 'knvirani330@gmail.com', '9999999999', 'Surat', '2006-01-13', '', '2025-07-21'),
(76, 'aman', 'job_seeker', '-', 'male', 'aman@test.com', '8888888888', 'Kalyan-Dombivli', NULL, 'aman', '2025-07-22'),
(77, 'karan', 'job_seeker', '-', 'male', 'karan@test.com', '8888888888', 'Agra', NULL, 'karan', '2025-07-25'),
(78, 'meta', 'company_recruiter', 'IT', '-', 'meta@test.com', '999999', '-', NULL, 'meta', '2025-07-25'),
(79, 'baman', 'job_seeker', '-', 'male', 'baman@test.com', '8888888888', 'Agra', NULL, 'baman', '2025-07-25');

-- --------------------------------------------------------

--
-- Table structure for table `year`
--

CREATE TABLE `year` (
  `year_id` int(11) NOT NULL,
  `year` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `year`
--

INSERT INTO `year` (`year_id`, `year`) VALUES
(1, '2000'),
(2, '2001'),
(3, '2002'),
(4, '2003'),
(5, '2004'),
(6, '2005'),
(7, '2006'),
(8, '2007'),
(9, '2008'),
(10, '2009'),
(11, '2010'),
(12, '2011'),
(13, '2012'),
(14, '2013'),
(15, '2014'),
(16, '2015'),
(17, '2016'),
(18, '2017'),
(19, '2018'),
(20, '2019'),
(21, '2020'),
(22, '2021'),
(23, '2022'),
(24, '2023'),
(25, '2024'),
(26, '2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apply`
--
ALTER TABLE `apply`
  ADD PRIMARY KEY (`apply_id`);

--
-- Indexes for table `bachelor_degree`
--
ALTER TABLE `bachelor_degree`
  ADD PRIMARY KEY (`degree_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `hiring`
--
ALTER TABLE `hiring`
  ADD PRIMARY KEY (`hiring_id`);

--
-- Indexes for table `job_seeker`
--
ALTER TABLE `job_seeker`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`language_id`);

--
-- Indexes for table `master_degree`
--
ALTER TABLE `master_degree`
  ADD PRIMARY KEY (`degree_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `year`
--
ALTER TABLE `year`
  ADD PRIMARY KEY (`year_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apply`
--
ALTER TABLE `apply`
  MODIFY `apply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `bachelor_degree`
--
ALTER TABLE `bachelor_degree`
  MODIFY `degree_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hiring`
--
ALTER TABLE `hiring`
  MODIFY `hiring_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `language`
--
ALTER TABLE `language`
  MODIFY `language_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `master_degree`
--
ALTER TABLE `master_degree`
  MODIFY `degree_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `year`
--
ALTER TABLE `year`
  MODIFY `year_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
