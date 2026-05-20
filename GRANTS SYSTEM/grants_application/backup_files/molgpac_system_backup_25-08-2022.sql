

CREATE TABLE IF NOT EXISTS `Action_points` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `attachment` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meeting_id` int(11) NOT NULL,
  `status` int(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `Action_points` (`id`, `attachment`, `meeting_id`, `status`) VALUES
(1,'ACTION POINTS 2022APID-001.pdf',3,1),
(2,'ACTION POINTS 2022APID-002.pdf',3,1),
(3,'ACTION POINTS 2022APID-003.docx',3,1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `FName` varchar(45) NOT NULL,
  `LName` varchar(45) DEFAULT NULL,
  `Phone` varchar(45) DEFAULT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Organisation` varchar(45) DEFAULT NULL,
  `Meeting_id` int(11) DEFAULT NULL,
  `Status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`attendance_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

INSERT INTO `Attendance` (`attendance_id`, `FName`, `LName`, `Phone`, `Email`, `Organisation`, `Meeting_id`, `Status`) VALUES
(1,'MABIRIZI','VICENT','0759833943','mvicent@gmail.com','Host',3,0),
(2,'MUHUMUZA','ANDREW','0778943212','andrew@gmail.com','MoLG',3,0),
(3,'BYAMUKAMA','PARTRICK','0789323454','patrick@gmail.com','MoH',3,0),
(4,'MABIRIZI','VICENT','0759833943','mvicent@gmail.com','Host',3,0);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Meeting` (
  `meeting_id` int(11) NOT NULL AUTO_INCREMENT,
  `Description` varchar(200) DEFAULT NULL,
  `Meeting_date` varchar(45) DEFAULT NULL,
  `Meeting_time` varchar(45) DEFAULT NULL,
  `Venue` varchar(45) DEFAULT NULL,
  `Type` varchar(45) DEFAULT NULL,
  `Agenda` text DEFAULT NULL,
  `attachment` varchar(100) DEFAULT NULL,
  `meeting_code` varchar(45) NOT NULL,
  `quoter` int(11) DEFAULT NULL,
  `financial_year` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `frequency` varchar(45) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`meeting_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

INSERT INTO `Meeting` (`meeting_id`, `Description`, `Meeting_date`, `Meeting_time`, `Venue`, `Type`, `Agenda`, `attachment`, `meeting_code`, `quoter`, `financial_year`, `duration`, `frequency`, `user_id`, `district_id`, `status`) VALUES
(3,'Financial budget meeting','2022-08-31','14:00','District board meeting','Finance','Find the attachment','MEETING AGENDA 2022MID-003.pdf','2023',1,2,NULL,NULL,1,2,0),
(5,'Quality assurance','2022-08-31','09:40','Main hall','Accountability','','MEETING AGENDA 2022MID-004.docx','2022MID-004',1,2,3,'2',1,2,0);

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
  `quoter` varchar(45) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `Action_plan` varchar(1000) DEFAULT NULL,
  `financial_year` int(11) DEFAULT NULL,
  `Progress` varchar(45) DEFAULT NULL,
  `Deadline` varchar(45) DEFAULT NULL,
  `contact_person` varchar(45) NOT NULL,
  `phonenumber` varchar(45) DEFAULT NULL,
  `status` varchar(45) DEFAULT '0',
  `System_user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `Recommendation` (`id`, `Description`, `quoter`, `district_id`, `Action_plan`, `financial_year`, `Progress`, `Deadline`, `contact_person`, `phonenumber`, `status`, `System_user_id`) VALUES
(1,'Staff training on ICT skills','1',2,'Recruiting a trainer to train staff members',2,NULL,'2022-09-30','Muhumuza Andrew','0789843256','0',1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `ReportManagement` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Expected_Date` varchar(45) DEFAULT NULL,
  `Year` year(4) NOT NULL,
  `Expected_Time` varchar(45) DEFAULT NULL,
  `Type` varchar(100) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `quoter` int(11) DEFAULT NULL,
  `financial_year` int(11) DEFAULT NULL,
  `Source` varchar(100) DEFAULT NULL,
  `Status` int(11) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO `ReportManagement` (`id`, `Name`, `Expected_Date`, `Year`, `Expected_Time`, `Type`, `district_id`, `quoter`, `financial_year`, `Source`, `Status`, `user_id`) VALUES
(1,'Accountability report on previous meeting expenditure','2022-08-31','2022','17:00','Accontability',2,1,2,'2',0,1),
(2,'Action plan report','2022-08-31','2022','19:19','Action plan',2,1,2,'2',1,1),
(3,'For body fitting','2022-08-27','2022','16:27','Accontability',3,1,2,'2',1,1);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `Staff` (
  `System_user_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact` varchar(20) NOT NULL,
  `NIN` varchar(45) DEFAULT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `Email` varchar(45) DEFAULT NULL,
  `Gender` varchar(11) DEFAULT NULL,
  `dob` varchar(45) DEFAULT NULL,
  `worker_id` varchar(100) DEFAULT NULL,
  `district_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`System_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

INSERT INTO `Staff` (`System_user_id`, `contact`, `NIN`, `Fname`, `Lname`, `Email`, `Gender`, `dob`, `worker_id`, `district_id`, `status`) VALUES
(1,'0759833943','CM1020345678CD','MABIRIZI','VICENT','mvicent@gmail.com','Male','1994-07-17','1',2,1),
(2,'0785213456','CM1020345678XQ','ANDREW','MUHUMUZA','andrew@klg.co.ug','Male','1991-03-17','LGM0021',2,1),
(3,'0785342123','CM102034567837','JOHN','PATRICK','patrick@gmail.com','Female','2022-08-20','LG0021KEE',4,1);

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
(4,'Ministry of Local Government  PAC','For Accountability','WORKERS HOUSE','support@molg.go.ug','+256768943231/+256789321234','User_MANUAL_2022.pdf','2022','logo.png','logo.png',1);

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
  `district_id` int(11) DEFAULT NULL,
  `System_user_id` int(11) NOT NULL,
  PRIMARY KEY (`user_Id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

INSERT INTO `account` (`user_Id`, `user_role`, `Profile_Pic`, `username`, `password`, `status`, `district_id`, `System_user_id`) VALUES
(1,'District Admin','MABIRIZI_VICENT_2022SA001.jpg','Vicent','7c222fb2927d828af22f592134e8932480637c0d',1,2,1),
(2,'Secretary','ANDREW_MUHUMUZA_2022SA002.jpeg','Andrew','7c222fb2927d828af22f592134e8932480637c0d',1,2,2),
(3,'District Admin','JOHN_PATRICK_2022SA003.jpeg','Patrick','7c222fb2927d828af22f592134e8932480637c0d',1,4,3);

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `assigned_district` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `assigned_district` (`role_id`, `user_id`, `district_id`, `status`) VALUES
(3,1,4,1);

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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

INSERT INTO `district` (`district_id`, `name`, `time_created`, `Status`, `Region`) VALUES
(2,'KAMPALA','2022-08-17 12:28:18',1,'CENTRAL'),
(3,'WAKISO','2022-08-18 02:34:46',1,'CENTRAL'),
(4,'MASAKA','2022-08-20 09:16:01',1,'CENTRAL'),
(5,'MBARARA','2022-08-21 08:19:40',1,'WESTERN'),
(6,'LUWERO','2022-08-21 08:24:54',1,'CENTRAL'),
(7,'NAKASEKE','2022-08-21 08:25:37',1,'CENTRAL'),
(9,'KIBOGA','2022-08-21 08:26:12',1,'CENTRAL'),
(10,'KYANKWANZI','2022-08-21 08:26:41',1,'CENTRAL'),
(11,'MUBENDE','2022-08-21 08:26:54',1,'CENTRAL'),
(12,'ISINGIRO','2022-08-21 08:27:13',1,'WESTERN'),
(13,'KALUNGU','2022-08-21 08:27:51',1,'CENTRAL'),
(14,'IBANDA','2022-08-25 09:33:28',1,'CENTRAL');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `financial_year` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `financial_year` (`id`, `name`, `date`, `status`) VALUES
(1,'2021/2022','2022-08-21 07:11:59',1),
(2,'2022/2023','2022-08-21 07:13:06',1),
(3,'2020/2021','2022-08-25 09:35:22',1);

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
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4;

INSERT INTO `logs` (`id`, `log_action`, `log_time`, `status`) VALUES
(1,'Super Administrator edited details for MABIRIZI VICENT','2022-08-19 04:15:05','1'),
(13,'MABIRIZI  VICENT  logged in','2022-08-19 09:03:11','1'),
(14,'MABIRIZI  VICENT  logged in','2022-08-19 09:03:27','1'),
(15,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-19 14:40:19','1'),
(16,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-19 14:41:09','1'),
(17,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 06:24:48','1'),
(18,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 06:25:02','1'),
(19,'   logged in from ','2022-08-20 06:31:05','1'),
(20,'   logged in from ','2022-08-20 06:31:36','1'),
(21,'   logged in from ','2022-08-20 06:34:57','1'),
(22,'   logged in from ','2022-08-20 06:36:12','1'),
(23,'   logged in from ','2022-08-20 06:37:03','1'),
(24,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 06:37:45','1'),
(25,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 06:38:01','1'),
(26,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 09:11:47','1'),
(27,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 09:25:51','1'),
(28,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 12:38:43','1'),
(29,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 12:55:17','1'),
(30,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-20 13:09:13','1'),
(31,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-21 02:36:22','1'),
(32,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-21 14:00:40','1'),
(33,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-24 02:38:51','1'),
(34,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-24 04:30:43','1'),
(35,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-24 06:16:10','1'),
(36,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-24 06:29:04','1'),
(37,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-24 07:28:04','1'),
(38,'MABIRIZI  VICENT logged in from KAMPALA','2022-08-25 09:25:49','1');

-- ------------------------------------------------ 



CREATE TABLE IF NOT EXISTS `minutes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `minutes_text` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `minutes_attachment` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meeting_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `minutes` (`id`, `minutes_text`, `minutes_attachment`, `meeting_id`, `status`) VALUES
(1,NULL,'PREVIOUS MINUTES 2022 MID-001.pdf',3,1),
(2,NULL,'PREVIOUS MINUTES 2022MID-002.pdf',3,1),
(3,NULL,'PREVIOUS MINUTES 2022MID-003.docx',3,1);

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

