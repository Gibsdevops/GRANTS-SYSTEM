

CREATE TABLE IF NOT EXISTS `Attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `FName` varchar(45) NOT NULL,
  `LName` varchar(45) DEFAULT NULL,
  `Phone` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Organisation` varchar(45) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`attendance_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Meeting` (
  `Meeting_id` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(200) NOT NULL,
  `Meeting_date` varchar(45) NOT NULL,
  `Meeting_time` varchar(45) NOT NULL,
  `Venue` varchar(45) NOT NULL,
  `Type` varchar(45) DEFAULT NULL,
  `Previous_minutes` varchar(200) DEFAULT NULL,
  `Action_points` varchar(200) DEFAULT NULL,
  `Agenda` varchar(1000) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`Meeting_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Recomendation_report` (
  `id` int(11) NOT NULL,
  `Tittle` varchar(500) DEFAULT NULL,
  `Upload` varchar(100) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  `Recomendation_id` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Recommendation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(1000) DEFAULT NULL,
  `Action_plan` varchar(1000) DEFAULT NULL,
  `Progress` varchar(45) DEFAULT NULL,
  `Deadline` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  `System_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `ReportManagement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Expected_Date` varchar(45) DEFAULT NULL,
  `Year` year(4) NOT NULL,
  `Time` varchar(45) DEFAULT NULL,
  `Type` varchar(100) DEFAULT NULL,
  `Source` varchar(100) DEFAULT NULL,
  `Status` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Staff` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact` int(20) NOT NULL,
  `NIN` varchar(45) DEFAULT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`System_user_id`),
  KEY `fk_Staff_district1` (`district_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `System_setting` (
  `System_Setting_Id` int(11) NOT NULL AUTO_INCREMENT,
  `System_Name` varchar(200) DEFAULT NULL,
  `System_Motto` varchar(200) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(45) NOT NULL,
  `Manual` varchar(100) NOT NULL,
  `Year` year(4) NOT NULL,
  `Logo` text NOT NULL,
  `Images` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`System_Setting_Id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

INSERT INTO `System_setting` (`System_Setting_Id`, `System_Name`, `System_Motto`, `Address`, `Email`, `Phone`, `Manual`, `Year`, `Logo`, `Images`, `status`) VALUES
(4,'PACRMS','For Accountability','WORKERS HOUSE','support@molg.go.ug','+256768943231/+256789321234','User_MANUAL_2022.pdf','2022','sacco_logo.png','sacco_logo.png',1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `UserManual` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Manual` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `UserManual` (`id`, `Manual`, `Date`, `Status`) VALUES
(2,'USER_MANUAL_2022_1.pdf','2022-08-18 09:26:51',1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `absent` (
  `absent_id` int(11) NOT NULL AUTO_INCREMENT,
  `FName` varchar(45) DEFAULT NULL,
  `LName` varchar(45) DEFAULT NULL,
  `Phone` varchar(45) DEFAULT NULL,
  `Reason` varchar(45) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`absent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `account` (
  `user_Id` int(16) NOT NULL AUTO_INCREMENT,
  `user_role` varchar(20) DEFAULT NULL,
  `Profile_Pic` varchar(100) NOT NULL,
  `username` varchar(32) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `email` varchar(45) DEFAULT NULL,
  `System_user_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`user_Id`),
  KEY `System_user_id` (`System_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `chat` (
  `Chat_id` int(16) NOT NULL AUTO_INCREMENT,
  `Message` tinytext DEFAULT NULL,
  `Message_from` int(10) NOT NULL,
  `Message_to` int(10) DEFAULT NULL,
  `Is_seen` int(10) DEFAULT NULL,
  `Time_created` timestamp NULL DEFAULT current_timestamp(),
  `Status` int(1) NOT NULL DEFAULT 1,
  `user_Id` int(16) NOT NULL,
  PRIMARY KEY (`Chat_id`),
  KEY `user_Id` (`user_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `value` varchar(100) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `district` (
  `district_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `time_created` timestamp NULL DEFAULT current_timestamp(),
  `Status` int(11) DEFAULT 1,
  `Region` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

INSERT INTO `district` (`district_id`, `name`, `time_created`, `Status`, `Region`) VALUES
(2,'KAMPALA','2022-08-17 12:28:18',1,'CENTRAL'),
(3,'WAKISO','2022-08-18 02:34:46',1,'CENTRAL');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `groupchats` (
  `Group_chat_id` int(16) NOT NULL AUTO_INCREMENT,
  `Message` tinytext DEFAULT NULL,
  `from` int(10) NOT NULL,
  `Time_created` timestamp NULL DEFAULT current_timestamp(),
  `Id` int(16) NOT NULL,
  PRIMARY KEY (`Group_chat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `log_action` varchar(200) DEFAULT NULL,
  `log_time` timestamp NULL DEFAULT current_timestamp(),
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `sys_users` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `usercontact` varchar(45) DEFAULT NULL,
  `NIN` varchar(45) DEFAULT NULL,
  `Fname` varchar(45) DEFAULT NULL,
  `Lname` varchar(45) DEFAULT NULL,
  `useremail` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`System_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `sys_users` (`System_user_id`, `usercontact`, `NIN`, `Fname`, `Lname`, `useremail`) VALUES
(1,'0759833943','CRM7231403','Vicent','Mabirizi','vicent@gmail.com');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `template` (
  `id` int(11) NOT NULL,
  `code` varchar(45) NOT NULL,
  `name` varchar(45) DEFAULT NULL,
  `subject` varchar(45) DEFAULT NULL,
  `message` varchar(45) DEFAULT NULL,
  `time_created` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`,`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `FName` varchar(45) NOT NULL,
  `LName` varchar(45) DEFAULT NULL,
  `Phone` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Organisation` varchar(45) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`attendance_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Meeting` (
  `Meeting_id` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(200) NOT NULL,
  `Meeting_date` varchar(45) NOT NULL,
  `Meeting_time` varchar(45) NOT NULL,
  `Venue` varchar(45) NOT NULL,
  `Type` varchar(45) DEFAULT NULL,
  `Previous_minutes` varchar(200) DEFAULT NULL,
  `Action_points` varchar(200) DEFAULT NULL,
  `Agenda` varchar(1000) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`Meeting_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Recomendation_report` (
  `id` int(11) NOT NULL,
  `Tittle` varchar(500) DEFAULT NULL,
  `Upload` varchar(100) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  `Recomendation_id` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Recommendation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(1000) DEFAULT NULL,
  `Action_plan` varchar(1000) DEFAULT NULL,
  `Progress` varchar(45) DEFAULT NULL,
  `Deadline` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  `System_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `ReportManagement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Expected_Date` varchar(45) DEFAULT NULL,
  `Year` year(4) NOT NULL,
  `Time` varchar(45) DEFAULT NULL,
  `Type` varchar(100) DEFAULT NULL,
  `Source` varchar(100) DEFAULT NULL,
  `Status` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Staff` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact` int(20) NOT NULL,
  `NIN` varchar(45) DEFAULT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`System_user_id`),
  KEY `fk_Staff_district1` (`district_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `System_setting` (
  `System_Setting_Id` int(11) NOT NULL AUTO_INCREMENT,
  `System_Name` varchar(200) DEFAULT NULL,
  `System_Motto` varchar(200) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(45) NOT NULL,
  `Manual` varchar(100) NOT NULL,
  `Year` year(4) NOT NULL,
  `Logo` text NOT NULL,
  `Images` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`System_Setting_Id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

INSERT INTO `System_setting` (`System_Setting_Id`, `System_Name`, `System_Motto`, `Address`, `Email`, `Phone`, `Manual`, `Year`, `Logo`, `Images`, `status`) VALUES
(4,'PACRMS','For Accountability','WORKERS HOUSE','support@molg.go.ug','+256768943231/+256789321234','User_MANUAL_2022.pdf','2022','sacco_logo.png','sacco_logo.png',1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `UserManual` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Manual` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `UserManual` (`id`, `Manual`, `Date`, `Status`) VALUES
(2,'USER_MANUAL_2022_1.pdf','2022-08-18 09:26:51',1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `absent` (
  `absent_id` int(11) NOT NULL AUTO_INCREMENT,
  `FName` varchar(45) DEFAULT NULL,
  `LName` varchar(45) DEFAULT NULL,
  `Phone` varchar(45) DEFAULT NULL,
  `Reason` varchar(45) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`absent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `account` (
  `user_Id` int(16) NOT NULL AUTO_INCREMENT,
  `user_role` varchar(20) DEFAULT NULL,
  `Profile_Pic` varchar(100) NOT NULL,
  `username` varchar(32) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `email` varchar(45) DEFAULT NULL,
  `System_user_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  PRIMARY KEY (`user_Id`),
  KEY `System_user_id` (`System_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `chat` (
  `Chat_id` int(16) NOT NULL AUTO_INCREMENT,
  `Message` tinytext DEFAULT NULL,
  `Message_from` int(10) NOT NULL,
  `Message_to` int(10) DEFAULT NULL,
  `Is_seen` int(10) DEFAULT NULL,
  `Time_created` timestamp NULL DEFAULT current_timestamp(),
  `Status` int(1) NOT NULL DEFAULT 1,
  `user_Id` int(16) NOT NULL,
  PRIMARY KEY (`Chat_id`),
  KEY `user_Id` (`user_Id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `value` varchar(100) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `district` (
  `district_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `time_created` timestamp NULL DEFAULT current_timestamp(),
  `Status` int(11) DEFAULT 1,
  `Region` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

INSERT INTO `district` (`district_id`, `name`, `time_created`, `Status`, `Region`) VALUES
(2,'KAMPALA','2022-08-17 12:28:18',1,'CENTRAL'),
(3,'WAKISO','2022-08-18 02:34:46',1,'CENTRAL');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `groupchats` (
  `Group_chat_id` int(16) NOT NULL AUTO_INCREMENT,
  `Message` tinytext DEFAULT NULL,
  `from` int(10) NOT NULL,
  `Time_created` timestamp NULL DEFAULT current_timestamp(),
  `Id` int(16) NOT NULL,
  PRIMARY KEY (`Group_chat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `log_action` varchar(200) DEFAULT NULL,
  `log_time` timestamp NULL DEFAULT current_timestamp(),
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `sys_users` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `usercontact` varchar(45) DEFAULT NULL,
  `NIN` varchar(45) DEFAULT NULL,
  `Fname` varchar(45) DEFAULT NULL,
  `Lname` varchar(45) DEFAULT NULL,
  `useremail` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`System_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `sys_users` (`System_user_id`, `usercontact`, `NIN`, `Fname`, `Lname`, `useremail`) VALUES
(1,'0759833943','CRM7231403','Vicent','Mabirizi','vicent@gmail.com');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `template` (
  `id` int(11) NOT NULL,
  `code` varchar(45) NOT NULL,
  `name` varchar(45) DEFAULT NULL,
  `subject` varchar(45) DEFAULT NULL,
  `message` varchar(45) DEFAULT NULL,
  `time_created` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '1',
  PRIMARY KEY (`id`,`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- ------------------------------------------------ 

