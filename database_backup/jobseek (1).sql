-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 04:17 PM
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
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'krish virani', 'krish@admin.com', '1');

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
(19, 81, 'krish virani', 'male', 'krish@test.com', '9999999999', 'Surat', '0000-00-00', 22, 'Talent Acquisition Specialist / Recruiter', 'Tata Consultancy Services', '2025-07-28', 'reject'),
(20, 81, 'krish virani', 'male', 'krish@test.com', '9999999999', 'Surat', '0000-00-00', 40, 'Fleet Excellence Manager', 'Swiggy', '2025-07-28', 'pending');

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
(1, 'IT Services & Consulting'),
(7, 'MNC'),
(8, 'Fintech'),
(9, 'FMCG & Retail'),
(10, 'Startups'),
(11, 'Edtech'),
(12, 'B2C'),
(15, 'Healthcare'),
(16, 'Unicorn'),
(17, 'Manufacturing'),
(19, 'Banking & Finance');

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
  `date` date DEFAULT current_timestamp(),
  `company_logo` text NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hiring`
--

INSERT INTO `hiring` (`hiring_id`, `user_id`, `email`, `company_name`, `job_category`, `job_title`, `job_role`, `salary`, `experience`, `job_type`, `city`, `description`, `skill1`, `skill2`, `skill3`, `skill4`, `skill5`, `date`, `company_logo`) VALUES
(22, 82, 'tcs@test.com', 'Tata Consultancy Services', 'IT Services & Consulting', 'Talent Acquisition Specialist / Recruiter', 'IT Recruiter', '30000-40000', '1Yrs', 'Full-Time', 'Bengaluru', 'Seeking a Talent Acquisition Specialist to manage full-cycle hiring sourcing, screening, interviewing, and onboarding. Ensure great candidate experience, track metrics, maintain ATS, support branding, and ensure compliance in hiring.', 'Recruitment Management', 'Mass Hiring', 'Mass Recruitment', 'Recruitment', 'Job Posting', '2025-07-26', '0'),
(23, 82, 'tcs@test.com', 'Tata Consultancy Services', 'IT Services & Consulting', 'Laravel Developer', 'Front End Developer', 'Below 1000', 'fresher', 'Internship', 'Ahmedabad', 'Our organisation is looking for a Laravel Developer who has the specialised capacity to execute server side code written in the Laravel structure. Your principal obligation will be planning and carrying out applications that are written in PHP. This implies you will work intimately with front end engineers to incorporate backend parts with the parts theyre making for clients to interface with\r\nJob responsibilities', 'SIDE', 'Web technologies', 'Front end', 'Interpersonal skills', 'Backend', '2025-07-26', '0'),
(24, 82, 'tcs@test.com', 'Tata Consultancy Services', 'IT Services & Consulting', 'Angular Developer', 'Front End Developer', '20000-30000', '2Yrs', 'Full-Time', 'Surat', 'Our organisation is looking for an Angular Developer who has the specialised capacity to carry out UIs utilising JavaScript and the Angular structure. You should know the prescribed procedures and present day approaches to making connection points and guarantee the point of interaction can cooperate with backend APIs. You will likewise have to have extraordinary correspondence and coordinated effort abilities as you should cooperate with individual frontend and backend engineers routinely to guarantee parts can be incorporated together.\r\nJob responsibilities', 'Backend', 'Javascript', 'query', 'Front end', '', '2025-07-26', '0'),
(25, 83, 'reliance@test.com', 'Reliance Industries (RIL)', 'MNC', 'Training Executive', 'Human Resources - Other', 'Not Disclosed', '4Yrs', 'Part-Time', 'Mumbai', 'Collaborate cross functionally to assess and identify learning needs for internal employees and external channel partners. Support the development of career progression frameworks, leadership development programs, and technical certification pathways for employees. Organize engaging learning experiences using a mix of in-person workshops, e-learning modules, webinars, and on-the-job training. Coordinate with external training partners, industry experts, and certification bodies.', 'E-learning', 'Articulate', 'Project Management', 'LMS', '', '2025-07-26', '0'),
(26, 83, 'reliance@test.com', 'Reliance Industries (RIL)', 'MNC', 'HR Training & Development Trainee', 'Human Resources - Other', '50000+', '5Yrs', 'Full-Time', 'Chennai', 'The candidate should have a basic understanding of the training lifecycle, including needs analysis, design, delivery and evaluation\r\nMust be able to create engaging training presentation using Microsoft PowerPoints\r\nShould have basic knowledge of Excel for managing training calendars, attendance sheets and feedback data\r\nFamiliarity with Learning Management Systems (LMS) and the ability to upload courses or track learner progress is preferred\r\nExposure to tools like Canvas for designing posters, banners\r\nThe candidate should be comfortable using virtual platforms such as Zoom, Microsoft Teams, Google Meet to support online training sessions\r\nAbility to prepare training documentation, reports and maintain proper records for audit purposes is essential.', 'Training & Development', 'Technical Training', 'Training Programs', 'Training Coordination ', 'Learning & Development', '2025-07-26', '0'),
(27, 84, 'velocity@test.com', 'Velocity', 'Fintech', 'CET Executive', 'MIS Executive', 'Not Disclosed', '2Yrs', 'Full-Time', 'Bengaluru', 'Appropriate experience level.\r\nVital skills for the job.\r\nCan communicate and get along with the team.\r\nAble to work independently and effortlessly manage tasks.\r\nLanguages Known Hindi, English, Tamil, Telugu', 'Bpo', 'Mathematics', 'Sap', 'Computer Operating', 'Non Voice Process', '2025-07-26', '0'),
(28, 84, 'velocity@test.com', 'Velocity', 'Fintech', 'Product Marketing Intern', 'Product Marketing', 'Not Disclosed', 'fresher', 'Internship', 'Kolkata', 'Assist in the creation and execution of marketing campaigns.\r\nSupport market research and surveys.\r\nCollaborate with team members on various marketing projects.\r\nPerform data reporting for all CRM campaigns.', 'digital', 'social media', 'product marketing', 'marketing campaigns', 'CRM campaigns', '2025-07-26', '0'),
(29, 85, 'titan@test.com', 'Titan Company', 'FMCG & Retail', 'Treasury Manager CA 1st,2nd & 3rd Only', 'Treasury Manager', 'Not Disclosed', '1Yrs', 'Full-Time', 'Indore', 'CA with 2 - 4 years of working experience in Treasury Good Communication & Interpersonal Skills Energetic, proactive, high degree of ownership.\r\nPerseverance, Quick Learner\r\nTeam player, Ability to work with multiple stakeholders\r\nTreasury Experience\r\nMarket IJpdates — Global / Local\r\nGood excel knowledge\r\nWorking knowledge of SAP / Oracle will be good', 'Cash Management', 'Investment Management', 'Borrowing', 'Forex Management', 'Treasury ', '2025-07-26', '0'),
(30, 85, 'titan@test.com', 'Titan Company', 'FMCG & Retail', 'Field Optometrist | Titan Eye+', 'Retail Sales', '20000-30000', '2Yrs', 'Part-Time', 'Hyderabad', 'The Field Optometrist will be responsible for driving outreach and awareness by conducting Eye Screening Camps across various institutions and organizations in Goa. The role requires strong community engagement, initiative, and coordination with store teams to generate leads and conversions.', 'Eyeoptometrist', 'Refraction', 'Eye Camp', 'Eye Screening', '', '2025-07-26', '0'),
(31, 85, 'titan@test.com', 'Titan Company', 'FMCG & Retail', 'Hr Executive (off-role)', 'HR Analyst', 'Not Disclosed', '4Yrs', 'Full-Time', 'Ahmedabad', 'Monitor and follow-up with key stakeholders (Associates, HRBPs, Vendor SPOC, RM/SM) on any activities on the platform. Data Management of PAN India contract associates. Ensure accurate mapping of employees to respective stores, cost centres, HRBPs and RM/SMs. Monitor attendance and ensure regularizations and leaves are approved within 3 days. Generate vendor wise, region wise paysheets and validate payments of Vendor Invoices. Ensure all corporate biometric registrations are completed on Day 1 of associate joining. Ensure timely exit of associate is marked on the platform. Coordinate with Vendor SPOCs to upload the compliance documents on the system. Ensure updating (additions/deletions) & accuracy of all data Masters in the system - Employee Master, ore Master, Holiday Master, Role Master etc. Generate Monthly reports and download Monthly dashboards. Address off-roll associates gradiences at Corporate Office.', 'HRMS', 'Attendance Management', 'Payroll', '', '', '2025-07-26', '0'),
(32, 86, 'yes@test.com', 'Yes Bank', 'Banking & Finance', 'Processor- Fund Accounting (CA Fresher)', 'Finance - Other', '10000-20000', 'fresher', 'Part-Time', 'Vadodara', 'Participation and execution of client onboarding activities right from detailed analysis of client structure to setting up of masters in fund accounting system. • Understanding of NAV calculation cycle on an end to end basis. • Knowledge of financial reporting for AIFs/PMS/Mutual funds • Monitoring Corporate Actions • Monitoring productivity of the team. • Meets timelines & SLAs. • Process strengthening • Conducts team huddles / briefings on regular updates, case studies and feedback • Reviews processes for gaps and improvements. • Verifies & publishes various MIS, business newsletters, management reports, presentations as per business requirements; • Ensures effective customer service; • Escalates any issues/complaints to the business head in a timely manner; • Ensures comprehensive compliance with all regulatory and statutory requirements / guidelines / circulars as relevant for various product and services; • Participates in launch/implementations of any new Products and Processes; • Formulates process improvement ideas/projects in the unit resulting in cost saves or productivity improvements. • Ensures that processes laid down are followed in case of contingency. • Supports the unit managers in preparation of any audit related deliverables i.e. internal / external, ISO, Regulatory, Statutory, etc. Attend to any audit findings and resolve them immediately.', 'NISM', 'Operations', 'Fund Accounting', '', '', '2025-07-26', '0'),
(33, 86, 'yes@test.com', 'Yes Bank', 'Banking & Finance', 'Industrial Trainee / Internal Audit', 'Internal Auditor', 'Below 1000', 'fresher', 'Part-Time', 'Pune', 'YES Bank is one of Indias leading private sector banks, known for its strong commitment to governance, innovation, and customer-centric services. The Internal Audit team plays a critical role in ensuring operational excellence, risk management, and regulatory compliance across the banks functions.', 'Communication Skills', 'Auditing', '', '', '', '2025-07-26', '0'),
(34, 86, 'yes@test.com', 'Yes Bank', 'Banking & Finance', 'Data Scientist', 'Data Science & Analytics - Other', '30000-40000', '2Yrs', 'Full-Time', 'Rajkot', 'The role holder is responsible for delivering advanced analytics projects, statistical modelling, scorecard development and data process automations for value delivery across different product and business lines of the Bank. Identify opportunities for leveraging AI ML enabled solutions for process enhancements and drive strategies across acquisition, pricing, cross-sell, portfolio management, marketing, digitization, and collections verticals, with a strong business impact orientation.', 'Data Science', 'Statistical Modeling', 'Data Analysis', 'Model Development ', 'Python', '2025-07-26', '0'),
(35, 87, 'adonmo@test.com', 'Adonmo', 'Startups', 'Sales Officer', 'Advertising Sales', 'Not Disclosed', '1Yrs', 'Full-Time', 'Patna', 'Role We are looking for a dynamic and enthusiastic Sales Consultant (Entry-Level) to join our team and play a key role in onboarding new brands, maintaining strong client relationships, and supporting the end-to-end sales process. This is a great opportunity for someone looking to start their career in sales with exposure to brand partnerships and customer engagement. & responsibilities', 'Field Sales', 'B2B Sales', 'Branch Sales', '', '', '2025-07-26', '0'),
(36, 87, 'adonmo@test.com', 'Adonmo', 'Startups', 'Field Sales Executive', 'Advertising Sales', 'Not Disclosed', '2Yrs', 'Full-Time', 'Nashik', 'We are seeking dynamic and result-oriented professionals with experience in media sales to join our growing team.\r\nThe role focuses on driving advertising sales for our out-of-home (OOH) advertising platform.\r\nThis is a client-facing, revenue-focused position ideal for candidates passionate about brand partnerships and outdoor media.', 'Negotiation', 'Concept Selling', 'Media Sales', 'Communication Skills', '', '2025-07-26', '0'),
(37, 88, 'powerschool@test.com', 'PowerSchool India', 'Edtech', ' Associate Renewals Manager', 'Customer Success Manager', '20000-30000', 'fresher', 'Full-Time', 'Surat', 'The Senior Associate Renewals Manager role is responsible for overseeing, forecasting, and closing subscription renewals in their assigned book of business.\r\nYou will have direct engagement with customers, work collaboratively with the overall account team consisting of Sales, Customer Success, Services and Support. Your primary goals will be to maximize retention, minimize churn, and uncover upsell/cross-sell opportunities for new products and services.\r\n', 'Interpersonal skills', 'Customer service', 'Customer retention', 'Conflict resolution', '', '2025-07-26', '0'),
(38, 89, 'mahindra@test.com', 'Mahindra', 'B2C', 'GAT Professional', 'Cashier', 'Below 1000', 'Fresher', 'Part-Time', 'Delhi', 'Lorem ipsum dolor sit amet consectetur adipisicing elit.', 'Mechanical', 'Electricals', 'Electronics', 'Manager Technology', 'Industrial Engineering', '2025-07-26', '0'),
(39, 90, 'vijaya@test.com', 'Vijaya Diagnostic Centre', 'Healthcare', 'Talent Acquisition Executive', 'Non IT Recruiter', '50000+', '5Yrs', 'Full-Time', 'Mumbai', 'Assist in sourcing candidates through job boards, social media, and networking events. Screen resumes and applications to identify qualified candidates. Coordinate interviews and communicate with candidates throughout the hiring process. Maintain a strong top-of-the-funnel to ensure a steady pipeline of quality candidates and maximize offer conversions.', 'Non IT Recruitment', 'Mass Recruitment', 'Mass Hiring', 'Bulk Hiring', 'Talent Sourcing', '2025-07-26', '0'),
(40, 91, 'swiggy@test.com', 'Swiggy', 'Unicorn', 'Fleet excellence manager', 'Fleet / Transport Manager', 'Not Disclosed', '2Yrs', 'Full-Time', 'Delhi', 'Swiggy is India s leading on-demand delivery platform with a tech-first approach to logistics and a solution-first approach to consumer demands. With a presence in 600+ cities across India, partnerships with hundreds of thousands of restaurants, an employee base of over 5000, a 3 lakh+ strong independent fleet of Delivery Executives, we deliver unparalleled convenience driven by continuous innovation. Built on the back of robust ML technology and fuelled by terabytes of data processed everyday, Swiggy offers a fast, seamless and reliable delivery experience for millions of customers across India. From starting out as a hyperlocal food delivery service in 2014, to becoming India s leading on-demand convenience platform today, our capabilities result not only in lightning-fast delivery for customers, but also in a productive and fulfilling experience for our employees.', 'Training', 'Fleet management', 'Compliance', 'ROC', 'UPS', '2025-07-26', '0'),
(41, 92, 'ashu@test.com', 'Ashu Organics', 'Manufacturing', 'Plant Operator Technician', 'Production & Manufacturing - Other', '30000-40000', '4Yrs', 'Full-Time', 'Chennai', 'Operating Equipments in Chemical Plant- Like Reactors, Centrifuge, ANFD etc.', 'Centrifuge', 'Distillation', 'Filtration', 'Reactors', 'Dryer', '2025-07-26', '0'),
(42, 92, 'ashu@test.com', 'Ashu Organics', 'Manufacturing', 'Purchase Officer, Purchase Executive', 'Purchase Executive / Officer', 'Below 1000', 'fresher', 'Internship', 'Kolkata', 'Procurement of Raw materials- Solevnts, Acids etc in Bulk form for production purpose. Identify reliable suppliers and negotiate favorable terms and agreements. Create and maintain accurate records of purchases, pricing, and supplier information.', 'Procurement', 'Vendor Development', 'Buying', 'Raw Material', 'Negotiation', '2025-07-26', '0'),
(43, 82, 'tcs@test.com', 'Tata Consultancy Services', 'IT Services & Consulting', 'new job logo', 'check', 'Not Disclosed', 'fresher', 'Internship', 'Agra', 'hhhhhhhhhhhhhh', '', '', '', '', '', '2025-07-30', 'http://localhost/jobseekcopy/server/../upload/tcs.png');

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
(81, 'krish virani', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(94, 'abc', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(95, 'krish', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(96, 'krish', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(97, 'krish', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(98, 'demo', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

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
  `date` date NOT NULL DEFAULT current_timestamp(),
  `profile_img` text NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `role`, `company_category`, `gender`, `email`, `mobile`, `city`, `birth_date`, `password`, `date`, `profile_img`) VALUES
(81, 'krish Virani', 'job_seeker', '-', 'male', 'krish@test.com', '9999999999', 'Surat', '0000-00-00', 'krish', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/image.png'),
(82, 'Tata Consultancy Services', 'company_recruiter', 'IT Services & Consulting', '-', 'tcs@test.com', '9999999999', '-', NULL, 'tcs', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/tcs.png'),
(83, 'Reliance Industries (RIL)', 'company_recruiter', 'MNC', '-', 'reliance@test.com', '9999999999', '-', NULL, 'reliance', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/reliance.jpg'),
(84, 'Velocity', 'company_recruiter', 'Fintech', '-', 'velocity@test.com', '9999999999', '-', NULL, 'velocity', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/velocity.png'),
(85, 'Titan Company', 'company_recruiter', 'FMCG & Retail', '-', 'titan@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(86, 'Yes Bank', 'company_recruiter', 'Banking & Finance', '-', 'yes@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/yes.png'),
(87, 'Adonmo', 'company_recruiter', 'Startups', '-', 'adonmo@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(88, 'PowerSchool India', 'company_recruiter', 'Edtech', '-', 'powerschool@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(89, 'Mahindra', 'company_recruiter', 'B2C', '-', 'mahindra@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(90, 'Vijaya Diagnostic Centre', 'company_recruiter', 'Healthcare', '-', 'vijaya@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(91, 'Swiggy', 'company_recruiter', 'Unicorn', '-', 'swiggy@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', 'http://localhost/jobseekcopy/server/../upload/swiggy.png'),
(92, 'Ashu Organics', 'company_recruiter', 'Manufacturing', '-', 'ashu@test.com', '9999999999', '-', NULL, 'password', '2025-07-26', '0'),
(98, 'demo', 'job_seeker', '-', 'male', 'demo@test.com', '9999999999', 'Agra', NULL, '1', '2025-07-30', 'http://localhost/jobseekcopy/server/../upload/download.jpg');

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
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `apply`
--
ALTER TABLE `apply`
  MODIFY `apply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `bachelor_degree`
--
ALTER TABLE `bachelor_degree`
  MODIFY `degree_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hiring`
--
ALTER TABLE `hiring`
  MODIFY `hiring_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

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
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `year`
--
ALTER TABLE `year`
  MODIFY `year_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
