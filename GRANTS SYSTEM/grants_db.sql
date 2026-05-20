-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 20, 2026 at 08:24 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `grants_db`
--
CREATE DATABASE IF NOT EXISTS `grants_db` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `grants_db`;

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE IF NOT EXISTS `account` (
  `user_Id` int(16) NOT NULL AUTO_INCREMENT,
  `user_role` varchar(20) DEFAULT NULL,
  `Profile_Pic` varchar(100) DEFAULT NULL,
  `username` varchar(32) DEFAULT NULL,
  `password` varchar(500) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `status` int(11) DEFAULT '1',
  `faculty_id` int(11) DEFAULT NULL,
  `department` varchar(200) DEFAULT NULL,
  `System_user_id` int(11) DEFAULT NULL,
  `password_token` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`user_Id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`user_Id`, `user_role`, `Profile_Pic`, `username`, `password`, `email`, `status`, `faculty_id`, `department`, `System_user_id`, `password_token`) VALUES
(2, 'System Admin', NULL, 'vmabirizi@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'kato@gmail.com', 1, NULL, NULL, 1, NULL),
(8, 'Staff', NULL, 'testing@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'testing@kab.ac.ug', 1, 177, 'Computer Science ', 7, NULL),
(9, 'Reviewer', NULL, 'mmutebi@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'mmutebi@kab.ac.ug', 1, NULL, NULL, 8, NULL),
(10, 'Reviewer', NULL, 'asandrah@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'asandrah@kab.ac.ug', 1, NULL, NULL, 9, NULL),
(11, 'Staff', NULL, 'gariho@kab.ac.ug', '7c222fb2927d828af22f592134e8932480637c0d', 'gariho@kab.ac.ug', 1, 177, 'Computer Science ', 10, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE IF NOT EXISTS `department` (
  `department_id` int(11) NOT NULL AUTO_INCREMENT,
  `faculty_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE IF NOT EXISTS `faculty` (
  `faculty_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `time_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` int(11) DEFAULT '1',
  PRIMARY KEY (`faculty_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=189 ;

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

CREATE TABLE IF NOT EXISTS `logs` (
  `id` int(11) NOT NULL,
  `log_action` varchar(200) DEFAULT NULL,
  `log_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(45) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `project_team`
--

CREATE TABLE IF NOT EXISTS `project_team` (
  `user_Id` int(11) NOT NULL AUTO_INCREMENT,
  `proposal_id` int(45) DEFAULT NULL,
  `fname` varchar(45) DEFAULT NULL,
  `lname` varchar(45) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `designation` varchar(45) DEFAULT NULL,
  `faculty_id` varchar(11) DEFAULT NULL,
  `department` varchar(45) DEFAULT NULL,
  `research_spec` varchar(200) DEFAULT NULL,
  `gender` varchar(45) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `email_address` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`user_Id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `project_team`
--

INSERT INTO `project_team` (`user_Id`, `proposal_id`, `fname`, `lname`, `qualification`, `designation`, `faculty_id`, `department`, `research_spec`, `gender`, `phone_number`, `email_address`) VALUES
(3, 5, 'MABIRIZI', 'VICENT', 'Masters Degree', 'Ass. Lecturer', '177', 'Computer Science ', 'Computer vision', 'Male', '0778749781', 'mvicent151@gmail.com'),
(4, 7, 'MABIRIZI', 'VICENT', 'PhD', 'Lecturer', '177', 'Computer Science ', 'Computer vision', 'Male', '0778749780', 'vmabirizi@kab.ac.ug');

-- --------------------------------------------------------

--
-- Table structure for table `proposal`
--

CREATE TABLE IF NOT EXISTS `proposal` (
  `proposal_id` int(11) NOT NULL AUTO_INCREMENT,
  `System_user_id` int(11) NOT NULL,
  `fname` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `department` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `research_spec` text COLLATE utf8mb4_unicode_ci,
  `email_address` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_id` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposal_title` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposal_summary` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `Type` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proposed_solution` longtext COLLATE utf8mb4_unicode_ci,
  `problem_statement` longtext COLLATE utf8mb4_unicode_ci,
  `relevance` longtext COLLATE utf8mb4_unicode_ci,
  `research_objectives` longtext COLLATE utf8mb4_unicode_ci,
  `specific_objectives` longtext COLLATE utf8mb4_unicode_ci,
  `innovativeness` longtext COLLATE utf8mb4_unicode_ci,
  `dissemination_plan` longtext COLLATE utf8mb4_unicode_ci,
  `research_outcomes` longtext COLLATE utf8mb4_unicode_ci,
  `methodology` longtext COLLATE utf8mb4_unicode_ci,
  `policy_impact` text COLLATE utf8mb4_unicode_ci,
  `scalability` text COLLATE utf8mb4_unicode_ci,
  `sustainability` text COLLATE utf8mb4_unicode_ci,
  `gender_considerations` text COLLATE utf8mb4_unicode_ci,
  `ethical_issues` text COLLATE utf8mb4_unicode_ci,
  `capacity_building` text COLLATE utf8mb4_unicode_ci,
  `conflict_of_interest` text COLLATE utf8mb4_unicode_ci,
  `references_list` text COLLATE utf8mb4_unicode_ci,
  `budget_total` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proposal_attachment` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget_attachment` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_plan_attachment` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `NIN` text COLLATE utf8mb4_unicode_ci,
  `confirmation_letter_apload` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cvs_upload` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consent_upload` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instrument_upload` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faculty_upload` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_submitted` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewer_id` int(11) DEFAULT NULL,
  `Date_asigned` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `proposal_status` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`proposal_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=8 ;

--
-- Dumping data for table `proposal`
--

INSERT INTO `proposal` (`proposal_id`, `System_user_id`, `fname`, `lname`, `qualification`, `designation`, `faculty_id`, `department`, `research_spec`, `email_address`, `gender`, `phone_number`, `serial_id`, `proposal_title`, `proposal_summary`, `Type`, `proposed_solution`, `problem_statement`, `relevance`, `research_objectives`, `specific_objectives`, `innovativeness`, `dissemination_plan`, `research_outcomes`, `methodology`, `policy_impact`, `scalability`, `sustainability`, `gender_considerations`, `ethical_issues`, `capacity_building`, `conflict_of_interest`, `references_list`, `budget_total`, `proposal_attachment`, `budget_attachment`, `work_plan_attachment`, `NIN`, `confirmation_letter_apload`, `cvs_upload`, `consent_upload`, `instrument_upload`, `faculty_upload`, `date_submitted`, `reviewer_id`, `Date_asigned`, `status`, `proposal_status`) VALUES
(6, 7, 'MABIRIZI', 'VICENT', 'Masters Degree', 'Ass. Lecturer', 177, 'Computer Science ', 'Computer vision', 'vmabirizi@kab.ac.ug', 'Male', '0778749780', 'PR20251', 'Testing ', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'Primarily Research-based', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'As a division of Research Square Company, weâ€™re committed to making research communication faster, fairer, and more useful. We do this by developing innovative software and high quality services for the global research community. Our growing team is made up of researchers and industry professionals working together to solve the most critical problems facing scientific publishing.																																																																		', 'ewhureiureijnjinjvfnvfkjvfkjnfd																												', '9000000', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-16 14:24:21', NULL, '21/01/2026', '1', 'Scheduled for review'),
(7, 10, 'GILBERT', 'ARIHO', 'Bachelors Degree', 'Teaching Ass.', 177, 'Computer Science ', 'Computer vision', 'gariho@kab.ac.ug', 'Male', '0778749781', 'PR20267', 'Chemical Profiling of Mucuna pruriens for Antimicrobial Activity and Molecular Pharming of L-DOPA Using Cell Suspensions and Transgenic Bacterial Cultures as Biofactories', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'Primarily Research-based', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', 'What is the problem you are trying to address? Clearly articulate the problem, i.e., the knowledge gap (for research-based projects) or the stakeholder need (for innovation-based projects), or the ecosystem/capacity need (for ecosystem enhancement-based projects). (200 Words max)', '9999999', 'PROPOSAL_PR20267.pdf', 'BUDGET_PR20267.xlsx', 'GHANTT CHAT_PR20267.pdf', 'NIN_PR20267.pdf', 'CONFIRM LETTER_PR20267.pdf', 'CVS_PR20267.pdf', 'CONSENT FORMS_PR20267.pdf', 'RESEARCH INSTRUMENTS_PR20267.pdf', 'FACULTY LETTER_PR20267.pdf', '2026-05-19 13:01:21', NULL, '19/05/2026', '1', 'Reviewed');

-- --------------------------------------------------------

--
-- Table structure for table `review_assignment`
--

CREATE TABLE IF NOT EXISTS `review_assignment` (
  `assign_id` int(11) NOT NULL AUTO_INCREMENT,
  `proposal_id` int(11) NOT NULL,
  `reviewer_id` int(11) NOT NULL,
  `review_report` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  PRIMARY KEY (`assign_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=5 ;

--
-- Dumping data for table `review_assignment`
--

INSERT INTO `review_assignment` (`assign_id`, `proposal_id`, `reviewer_id`, `review_report`, `status`) VALUES
(1, 6, 8, NULL, 1),
(2, 6, 9, NULL, 0),
(3, 6, 9, NULL, 1),
(4, 7, 8, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `review_reports`
--

CREATE TABLE IF NOT EXISTS `review_reports` (
  `report_id` int(11) NOT NULL AUTO_INCREMENT,
  `proposal_id` int(45) NOT NULL,
  `attachment` varchar(100) DEFAULT NULL,
  `response_report` varchar(100) DEFAULT NULL,
  `recommendation` varchar(100) DEFAULT NULL,
  `response_comment` varchar(200) DEFAULT NULL,
  `reviewed_on` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`report_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `review_reports`
--

INSERT INTO `review_reports` (`report_id`, `proposal_id`, `attachment`, `response_report`, `recommendation`, `response_comment`, `reviewed_on`) VALUES
(1, 7, '2026_PR20267.pdf', NULL, 'Proposal be revised without need for reassessment', NULL, '19/05/2026');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE IF NOT EXISTS `staff` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact` varchar(20) NOT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `Oname` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Gender` varchar(11) DEFAULT NULL,
  `faculty_id` varchar(10) DEFAULT NULL,
  `department` varchar(200) DEFAULT NULL,
  `research_discipline` varchar(200) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`System_user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`System_user_id`, `contact`, `Fname`, `Lname`, `Oname`, `Email`, `Gender`, `faculty_id`, `department`, `research_discipline`, `status`) VALUES
(1, '0759833945', 'Vicent', 'Mabirizi', NULL, 'vmabirizi@kab.ac.ug', 'Male', NULL, NULL, NULL, 1),
(7, '0778749780', 'Testing ', 'Account', '', 'testing@kab.ac.ug', 'Male', '177', 'Computer Science ', NULL, 1),
(8, '0778749780', 'Mutebi', 'Micheal', NULL, 'mmutebi@kab.ac.ug', 'Male', NULL, NULL, 'Information Technology', 1),
(9, '0778749781', 'Sandra', 'Atukwase', NULL, 'asandrah@kab.ac.ug', 'Female', NULL, NULL, 'Arts and Design', 1),
(10, '0778749711', 'Gilbert ', 'Ariho', '', 'gariho@kab.ac.ug', 'Male', '177', 'Computer Science ', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `system_setting`
--

CREATE TABLE IF NOT EXISTS `system_setting` (
  `System_Setting_Id` int(11) NOT NULL AUTO_INCREMENT,
  `System_Name` varchar(200) DEFAULT NULL,
  `System_Motto` varchar(200) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(45) NOT NULL,
  `Manual` varchar(100) NOT NULL,
  `Year` year(4) NOT NULL,
  `Logo` text NOT NULL,
  `Images` text,
  `status` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`System_Setting_Id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `system_setting`
--

INSERT INTO `system_setting` (`System_Setting_Id`, `System_Name`, `System_Motto`, `Address`, `Email`, `Phone`, `Manual`, `Year`, `Logo`, `Images`, `status`) VALUES
(1, 'KAB Fund for Innovation and Research (KAB-FIR)', 'Fostering the creation of impactful knowledge and innovation to drive socio-economic transformation', 'P.O BOX 317, KABALE', 'rgprepository@kab.ac.ug', '(+256) 782 860 259', '', 0000, 'log1.jpg', NULL, 1);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
