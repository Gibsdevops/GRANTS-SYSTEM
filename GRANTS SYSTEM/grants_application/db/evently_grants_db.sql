-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 07, 2025 at 05:14 AM
-- Server version: 8.0.39-cll-lve
-- PHP Version: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evently_grants_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `user_Id` int NOT NULL,
  `user_role` varchar(20) DEFAULT NULL,
  `Profile_Pic` varchar(100) DEFAULT NULL,
  `username` varchar(32) DEFAULT NULL,
  `password` varchar(500) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `status` int DEFAULT '1',
  `faculty_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `System_user_id` int DEFAULT NULL,
  `password_token` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`user_Id`, `user_role`, `Profile_Pic`, `username`, `password`, `email`, `status`, `faculty_id`, `department_id`, `System_user_id`, `password_token`) VALUES
(2, 'System Admin', NULL, 'vmabirizi@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'kato@gmail.com', 1, NULL, NULL, 1, NULL),
(3, 'Staff', 'admin_profiles/USER_20240822121434.png', 'asharon@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'asharon@kab.ac.ug', 1, 177, 1, 2, NULL),
(4, 'Reviewer', NULL, 'mtamale@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'mtamale@kab.ac.ug', 1, NULL, NULL, 3, NULL),
(5, 'Reviewer', NULL, 'wotebon@gmail.com', '7c222fb2927d828af22f592134e8932480637c0d', 'wotebon@gmail.com', 1, NULL, NULL, 4, NULL),
(6, 'Reviewer', NULL, 'webmaster@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'webmaster@kab.ac.ug', 1, NULL, NULL, 5, NULL),
(7, 'Staff', NULL, 'jaarinaitwe@kab.ac.ug', '5c3fb3072e9b9f7c78760684585a54473b7b10af', 'jaarinaitwe@kab.ac.ug', 1, 181, 0, 6, NULL),
(8, 'Staff', NULL, 'mabvicent94@gmail.com', '7c222fb2927d828af22f592134e8932480637c0d', 'mabvicent94@gmail.com', 1, 177, 1, 7, NULL),
(9, 'Staff', NULL, 'jtushemereirwe@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'jtushemereirwe@kab.ac.ug', 1, 177, 2, 8, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `department_id` int NOT NULL,
  `faculty_id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`department_id`, `faculty_id`, `name`, `status`) VALUES
(1, 177, 'Department of IT', 1),
(2, 177, 'Department of CS', 1),
(3, 178, 'Department of Biochemistry', 1),
(4, 178, 'Department of Community Health', 1),
(5, 178, 'Department of Dentistry', 1),
(6, 178, 'Department of Dermatology', 1),
(7, 178, 'Department of Ear, Nose and Throat (ENT)', 1),
(8, 178, 'Department of Imaging', 1),
(9, 178, 'Department of Internal Medicine', 1),
(10, 178, 'Department of Laboratory Medicine', 1),
(11, 178, 'Department of Microbiology', 1),
(12, 178, 'Department of Nursing Science', 1),
(13, 178, 'Department of Laboratory Medicine', 1),
(14, 178, 'Department of Nursing Science', 1),
(15, 178, 'Department of Obstetrics & Gynaecology', 1),
(16, 178, 'Department of Ophthalmology', 1),
(17, 178, 'Department of Orthopedic Surgery', 1),
(18, 178, 'Department of Paediatrics & Child Health', 1),
(19, 178, 'Department of Pathology', 1),
(20, 178, 'Department of Pharmacology and Therapeutics', 1),
(21, 178, 'Department of Physiology', 1),
(22, 178, 'Department of Surgery', 1),
(23, 179, 'Department of Business Studies', 1),
(24, 179, 'Department of Economics and Statistics', 1),
(25, 179, 'Department of Management Science', 1),
(26, 179, 'Department of Procurement and Logistics Management', 1);

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int NOT NULL,
  `name` varchar(45) NOT NULL,
  `time_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `name`, `time_created`, `status`) VALUES
(177, 'FoCLIS', '2024-04-30 17:42:38', 1),
(178, 'KABSOM', '2024-05-28 14:20:55', 1),
(179, 'FEMS', '2024-05-28 14:21:20', 1),
(180, 'FASS', '2024-05-28 14:21:37', 1),
(181, 'FoS', '2024-05-28 14:21:57', 1),
(182, 'FoE', '2024-05-28 14:22:06', 1),
(183, 'IoT', '2024-05-28 14:22:15', 1),
(184, 'FoL', '2024-05-28 14:22:38', 1),
(185, 'IoL', '2024-05-28 14:22:50', 1),
(186, 'FEAS', '2024-05-28 14:25:36', 1),
(187, 'FETADA', '2024-05-28 14:25:47', 1),
(188, 'ADMINISTRATIVE STAFF', '2024-07-25 08:43:56', 1);

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int NOT NULL,
  `log_action` varchar(200) DEFAULT NULL,
  `log_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(45) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_team`
--

CREATE TABLE `project_team` (
  `user_Id` int NOT NULL,
  `proposal_id` int DEFAULT NULL,
  `fname` varchar(45) DEFAULT NULL,
  `lname` varchar(45) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `designation` varchar(45) DEFAULT NULL,
  `faculty_id` varchar(11) DEFAULT NULL,
  `department` varchar(45) DEFAULT NULL,
  `research_spec` varchar(200) DEFAULT NULL,
  `gender` varchar(45) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `email_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `project_team`
--

INSERT INTO `project_team` (`user_Id`, `proposal_id`, `fname`, `lname`, `qualification`, `designation`, `faculty_id`, `department`, `research_spec`, `gender`, `phone_number`, `email_address`) VALUES
(1, 1, 'MUTEBI', 'MICHEAL', 'Bachelors Degree', 'Administrator', '177', '1', 'Software development', 'Male', '07831205', 'mmutebi@kab.ac.ug'),
(2, 1, 'AFUWA', 'KAGOYA', 'Masters Degree', 'Administrator', '177', '1', 'Chemistry', 'Female', '078221234', 'akagoya@kab.ac.ug'),
(3, 5, 'SAMUEL', 'EDDIE', 'Masters Degree', 'Snr. Lecturer', '184', '9', 'Chemistry', 'Male', '0759833943', 'vmabirizi@kab.ac.ug');

-- --------------------------------------------------------

--
-- Table structure for table `proposal`
--

CREATE TABLE `proposal` (
  `proposal_id` int NOT NULL,
  `System_user_id` int NOT NULL,
  `fname` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faculty_id` int DEFAULT NULL,
  `department` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `research_spec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email_address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_id` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposal_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposal_summary` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Type` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proposal_background` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `problem_statement` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `justification` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `research_objectives` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `specific_objectives` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `research_questions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `research_outputs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `research_outcomes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `methodology` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `proposal_attachment` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `budget_attachment` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_plan_attachment` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_submitted` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewer_id` int DEFAULT NULL,
  `Date_asigned` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `proposal_status` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `proposal`
--

INSERT INTO `proposal` (`proposal_id`, `System_user_id`, `fname`, `lname`, `qualification`, `designation`, `faculty_id`, `department`, `research_spec`, `email_address`, `gender`, `phone_number`, `serial_id`, `proposal_title`, `proposal_summary`, `Type`, `proposal_background`, `problem_statement`, `justification`, `research_objectives`, `specific_objectives`, `research_questions`, `research_outputs`, `research_outcomes`, `methodology`, `proposal_attachment`, `budget_attachment`, `work_plan_attachment`, `date_submitted`, `reviewer_id`, `Date_asigned`, `status`, `proposal_status`) VALUES
(1, 2, 'VICENT', 'MABIRIZI', 'PhD', 'Professor', 177, 'Department of Information Technology', NULL, 'mvicent151@gmail.com', 'Male', '0759833943', 'PR20241', 'Automated System of Evaluating Blended Teaching & Learning Process in Higher Education. Case of Kabale University.', 'Some content here for summary', 'Primarily Research-based', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'TITLE_2024PROPOSAL001.pdf', 'TITLE_2024BUDGET001.xlsx', '', '2024-05-28 19:22:59', 3, '10/07/2024', '1', 'Reviewed'),
(2, 2, 'JONES', 'MURANGIRA', 'Masters Degree', 'Snr. Administrator', 177, 'ICT Services', NULL, 'jmurangira@kab.ac.ug', 'Male', '07789321234', 'PR20242', 'A study to examine best practices and development of a staff recruitment and management information system (SRMIS) at Kabale University', 'Tuberculosis (TB) poses a significant global health challenge, particularly in children, with Uganda facing high prevalence rates. Early diagnosis is difficult, especially in resource-limited settings, as traditional diagnostic methods are often expensive and inaccessible. While Chest X-rays (CXR) are recommended for TB detection, their use is limited by a shortage of skilled radiologists and X-ray machines. Computer-Aided Detection (CAD) technology, utilizing deep learning algorithms, offers a promising solution to improve TB diagnosis. This research aims to develop and validate deep learning models using CXR images to enhance TB screening in children at Mbarara Regional Referral Hospital in Uganda, addressing diagnostic gaps and potentially reducing TB mortality in this vulnerable group.', 'Primarily Innovation-based', 'Tuberculosis (TB) poses a significant global health challenge, particularly in children, with Uganda facing high prevalence rates. Early diagnosis is difficult, especially in resource-limited settings, as traditional diagnostic methods are often expensive and inaccessible. While Chest X-rays (CXR) are recommended for TB detection, their use is limited by a shortage of skilled radiologists and X-ray machines. Computer-Aided Detection (CAD) technology, utilizing deep learning algorithms, offers a promising solution to improve TB diagnosis. This research aims to develop and validate deep learning models using CXR images to enhance TB screening in children at Mbarara Regional Referral Hospital in Uganda, addressing diagnostic gaps and potentially reducing TB mortality in this vulnerable group.', 'Tuberculosis (TB) poses a significant global health challenge, particularly in children, with Uganda facing high prevalence rates. Early diagnosis is difficult, especially in resource-limited settings, as traditional diagnostic methods are often expensive and inaccessible. While Chest X-rays (CXR) are recommended for TB detection, their use is limited by a shortage of skilled radiologists and X-ray machines. Computer-Aided Detection (CAD) technology, utilizing deep learning algorithms, offers a promising solution to improve TB diagnosis. This research aims to develop and validate deep learning models using CXR images to enhance TB screening in children at Mbarara Regional Referral Hospital in Uganda, addressing diagnostic gaps and potentially reducing TB mortality in this vulnerable group.', 'Tuberculosis (TB) poses a significant global health challenge, particularly in children, with Uganda facing high prevalence rates. Early diagnosis is difficult, especially in resource-limited settings, as traditional diagnostic methods are often expensive and inaccessible. While Chest X-rays (CXR) are recommended for TB detection, their use is limited by a shortage of skilled radiologists and X-ray machines. Computer-Aided Detection (CAD) technology, utilizing deep learning algorithms, offers a promising solution to improve TB diagnosis. This research aims to develop and validate deep learning models using CXR images to enhance TB screening in children at Mbarara Regional Referral Hospital in Uganda, addressing diagnostic gaps and potentially reducing TB mortality in this vulnerable group.', 'Tuberculosis (TB) poses a significant global health challenge, particularly in children, with Uganda facing high prevalence rates. Early diagnosis is difficult, especially in resource-limited settings, as traditional diagnostic methods are often expensive and inaccessible. While Chest X-rays (CXR) are recommended for TB detection, their use is limited by a shortage of skilled radiologists and X-ray machines. Computer-Aided Detection (CAD) technology, utilizing deep learning algorithms, offers a promising solution to improve TB diagnosis. This research aims to develop and validate deep learning models using CXR images to enhance TB screening in children at Mbarara Regional Referral Hospital in Uganda, addressing diagnostic gaps and potentially reducing TB mortality in this vulnerable group.', NULL, NULL, NULL, NULL, NULL, 'KAB E-RECRUITMENT_2024PROPOSAL002.pdf', 'KAB E-RECRUITMENT_2024BUDGET002.xlsx', '', '2024-07-01 13:15:11', 0, NULL, '0', 'Withdrawn'),
(3, 2, 'VICENT', 'MABIRIZI', 'PhD', 'Snr. Lecturer', 177, 'ICT Services', NULL, 'mvicent151@gmail.com', 'Male', '0759833943', 'PR20243', 'KAB E-Recruitment DDDD', 'Postnatal care (PNC) is a critical component of maternal and child healthcare, defined as the care given to the mother and her newborn immediately after birth and up to six weeks postpartum (Timilsina & Dhakal, 2015). This period is crucial for addressing and preventing complications that can arise during and after childbirth. Despite its importance, PNC utilization remains suboptimal globally, with significant disparities across regions.\nGlobally, the utilization of PNC services is relatively low. According to the World Health Organization (WHO), only about 65% of women receive postnatal care within the first two days after birth, leaving a significant proportion without essential care during this critical period (WHO, 2013). In sub-Saharan Africa, only approximately 42% of women, which translates to around 18.9 million mothers, access postnatal care (PNC) services within the first 48 hours postpartum (Demographic and Health Surveys, 2020).\n', 'Primarily Research-based', 'Postnatal care (PNC) is a critical component of maternal and child healthcare, defined as the care given to the mother and her newborn immediately after birth and up to six weeks postpartum (Timilsina & Dhakal, 2015). This period is crucial for addressing and preventing complications that can arise during and after childbirth. Despite its importance, PNC utilization remains suboptimal globally, with significant disparities across regions.\nGlobally, the utilization of PNC services is relatively low. According to the World Health Organization (WHO), only about 65% of women receive postnatal care within the first two days after birth, leaving a significant proportion without essential care during this critical period (WHO, 2013). In sub-Saharan Africa, only approximately 42% of women, which translates to around 18.9 million mothers, access postnatal care (PNC) services within the first 48 hours postpartum (Demographic and Health Surveys, 2020).\n', 'The current system used for lecturer and course evaluation at Kabale University has a number limitations such as lack privacy, inability to perform analytics in real time, recurrent costs for printing evaluation forms and it requires much staffing with expertise to handle data collection, analysis and interpretation hence leaving the analytics burden to the quality assurance team (Stowell et al., 2012) and (Goodman et al., 2015). Besides, the system receives few responses (less than 1% according to 2022 survey in medical students at Kabale University by quality assurance directorate) from students and does not provide lecturers with timely, complete and personalized feedback thereby affecting the decision-making process on improving service delivery especially on the academic content given to students thus, affecting the university standards', 'GFDSXZ', 'To develop a system for managing KAB internal grants', '1.	Verify System Functionality: Ensure that all system components function as intended, meeting the specified requirements and delivering the expected outputs for all input scenarios.\n2.	Assess System Performance: Evaluate the system\'s performance under varying conditions, including load, stress, and scalability, to confirm it meets performance benchmarks and can handle peak usage without degradation.\n3.	Validate Integration and Interoperability: Confirm that the system components integrate seamlessly with each other and with external systems, ensuring that data flows correctly and all interfaces work as required.\n', NULL, NULL, NULL, NULL, 'KAB E-RECRUITMENT DDDD_2024PROPOSAL003.pdf', 'KAB E-RECRUITMENT DDDD_2024BUDGET003.xlsx', '', '2024-08-19 15:55:06', 4, '22/08/2024', '1', 'Scheduled for review'),
(4, 2, 'VICENT', 'MABIRIZI', 'Masters Degree', 'Ass. Lecturer', 177, '1', 'TYREWQ', 'mvicent151@gmail.com', 'Male', '0759833943', 'PR20244', 'Assessment of staff redlines for time keeping 54676543', 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', 'Primarily Research-based', 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', 'To test this system', '1.	Verify System Functionality: Ensure that all system components function as intended, meeting the specified requirements and delivering the expected outputs for all input scenarios.\n2.	Assess System Performance: Evaluate the system\'s performance under varying conditions, including load, stress, and scalability, to confirm it meets performance benchmarks and can handle peak usage without degradation.\n3.	Validate Integration and Interoperability: Confirm that the system components integrate seamlessly with each other and with external systems, ensuring that data flows correctly and all interfaces work as required.\n', NULL, 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', 'Colspan is an HTML attribute that allows you to span a row or column across multiple cells. This means that instead of having multiple columns, the cells will merge and the content will span multiple columns.', NULL, 'ASSESSMENT OF STAFF REDLINES FOR TIME KEEPING 54676543_2024PROPOSAL004.pdf', 'ASSESSMENT OF STAFF REDLINES FOR TIME KEEPING 54676543_2024BUDGET004.xlsx', '', '2024-08-19 17:31:45', 4, '26/09/2024', '1', 'Scheduled for review'),
(5, 7, 'VICENT', 'MABIRIZI', 'Masters Degree', 'Snr. Lecturer', 177, '2', 'Software development', 'mvicent151@gmail.com', 'Male', '0759833943', 'PR20245', 'Assessment of staff redlines for time keeping ', 'The Kabale University (KAB) Institutional Digital Repository (IDR) serves as a vital platform for storing, preserving, and providing access to the research outputs produced by students, faculty, and the broader academic community. Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources.', 'Primarily Research-based', 'The Kabale University (KAB) Institutional Digital Repository (IDR) serves as a vital platform for storing, preserving, and providing access to the research outputs produced by students, faculty, and the broader academic community. Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources.', 'The Kabale University (KAB) Institutional Digital Repository (IDR) serves as a vital platform for storing, preserving, and providing access to the research outputs produced by students, faculty, and the broader academic community. Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources.', 'Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources', 'Main objective ', '1. To test the system\r\n2. To meet the needs ', 'The Kabale University (KAB) Institutional Digital Repository (IDR) serves as a vital platform for storing, preserving, and providing access to the research outputs produced by students, faculty, and the broader academic community..', 'Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources', 'Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources', 'Despite its potential to enhance research visibility, resource accessibility, and the university’s academic ranking, the current utilization of the IDR by students remains suboptimal, which affects the openness and excellence rank. Many students continue to rely on hard copies of dissertations, which are prone to wear and tear, posing a significant risk to the preservation of these important academic resources', 'ASSESSMENT OF STAFF REDLINES FOR TIME KEEPING _2024PROPOSAL005.docx', 'ASSESSMENT OF STAFF REDLINES FOR TIME KEEPING _2024BUDGET005.xlsx', '', '2024-09-26 06:18:09', 4, '26/09/2024', '1', 'Scheduled for review');

-- --------------------------------------------------------

--
-- Table structure for table `review_reports`
--

CREATE TABLE `review_reports` (
  `report_id` int NOT NULL,
  `proposal_id` int NOT NULL,
  `attachment` varchar(100) DEFAULT NULL,
  `response_report` varchar(100) DEFAULT NULL,
  `recommendation` varchar(100) DEFAULT NULL,
  `response_comment` varchar(200) DEFAULT NULL,
  `reviewed_on` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `review_reports`
--

INSERT INTO `review_reports` (`report_id`, `proposal_id`, `attachment`, `response_report`, `recommendation`, `response_comment`, `reviewed_on`) VALUES
(1, 1, '2024_PR20241.PDF', '2024_PR20241.pdf', 'Proposal should be revised and reassessed before funding', 'Proposal needs revision', '12/07/2024');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `System_user_id` int NOT NULL,
  `contact` varchar(20) NOT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `Oname` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Gender` varchar(11) DEFAULT NULL,
  `faculty_id` varchar(10) DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `research_discipline` varchar(200) DEFAULT NULL,
  `status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`System_user_id`, `contact`, `Fname`, `Lname`, `Oname`, `Email`, `Gender`, `faculty_id`, `department_id`, `research_discipline`, `status`) VALUES
(1, '0759833945', 'Vicent', 'Mabirizi', NULL, 'vmabirizi@kab.ac.ug', 'Male', NULL, NULL, NULL, 1),
(2, '0783628195', 'AJAA', 'SHARON', NULL, 'asharon@kab.ac.ug', 'Female', '177', 1, NULL, 1),
(3, '0753150289', 'Micheal', 'Tamale', NULL, 'mtamale@kab.ac.ug', 'Male', NULL, NULL, 'Information Technology', 1),
(4, '0748112311', 'Raybrooks', 'Ampaire', NULL, 'wotebon@gmail.com', 'Male', NULL, NULL, 'Law and Legal Studies', 1),
(5, '0783223344', 'Collins', 'Nowamani', NULL, 'webmaster@kab.ac.ug', 'Male', NULL, NULL, 'Mathematics and Statistics', 1),
(6, '0789582645', 'Julius', 'Arinaitwe', 'Alexander', 'jaarinaitwe@kab.ac.ug', 'Male', '181', 0, NULL, 1),
(7, '0789331234', 'SAM', 'KATO', '', 'mabvicent94@gmail.com', 'Male', '177', 1, NULL, 1),
(8, '0778749780', 'Ssemaluulu', 'Paul', 'Mukasa', 'jtushemereirwe@kab.ac.ug', 'Male', '177', 2, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `System_setting`
--

CREATE TABLE `System_setting` (
  `System_Setting_Id` int NOT NULL,
  `System_Name` varchar(200) DEFAULT NULL,
  `System_Motto` varchar(200) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(45) NOT NULL,
  `Manual` varchar(100) NOT NULL,
  `Year` year NOT NULL,
  `Logo` text NOT NULL,
  `Images` text,
  `status` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `System_setting`
--

INSERT INTO `System_setting` (`System_Setting_Id`, `System_Name`, `System_Motto`, `Address`, `Email`, `Phone`, `Manual`, `Year`, `Logo`, `Images`, `status`) VALUES
(1, 'KAB Fund for Innovation and Research (KAB-FIR)', 'Fostering the creation of impactful knowledge and innovation to drive socio-economic transformation', 'P.O BOX 317, KABALE', 'rgprepository@kab.ac.ug', '(+256) 782 860 259', '', '0000', 'log1.jpg', NULL, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`user_Id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`);

--
-- Indexes for table `project_team`
--
ALTER TABLE `project_team`
  ADD PRIMARY KEY (`user_Id`);

--
-- Indexes for table `proposal`
--
ALTER TABLE `proposal`
  ADD PRIMARY KEY (`proposal_id`);

--
-- Indexes for table `review_reports`
--
ALTER TABLE `review_reports`
  ADD PRIMARY KEY (`report_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`System_user_id`);

--
-- Indexes for table `System_setting`
--
ALTER TABLE `System_setting`
  ADD PRIMARY KEY (`System_Setting_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `user_Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `department_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `faculty_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT for table `project_team`
--
ALTER TABLE `project_team`
  MODIFY `user_Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `proposal`
--
ALTER TABLE `proposal`
  MODIFY `proposal_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `review_reports`
--
ALTER TABLE `review_reports`
  MODIFY `report_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `System_user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `System_setting`
--
ALTER TABLE `System_setting`
  MODIFY `System_Setting_Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
