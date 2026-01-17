

DROP TABLE IF EXISTS `city`;


CREATE TABLE `city` (
  `city_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  PRIMARY KEY (`city_id`),
  KEY `country_id` (`country_id`),
  KEY `state_id` (`state_id`),
  CONSTRAINT `city_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country` (`country_id`) ON DELETE CASCADE,
  CONSTRAINT `city_ibfk_2` FOREIGN KEY (`state_id`) REFERENCES `state` (`state_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO city VALUES('1','1','1','Dhanbad');



DROP TABLE IF EXISTS `country`;


CREATE TABLE `country` (
  `country_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(100) NOT NULL,
  `isd_code` varchar(10) NOT NULL,
  PRIMARY KEY (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO country VALUES('1','India','91');



DROP TABLE IF EXISTS `fee_dues`;


CREATE TABLE `fee_dues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admission_number` varchar(50) DEFAULT NULL,
  `fee_head_id` int(11) DEFAULT NULL,
  `amount_to_be_paid` varchar(200) DEFAULT NULL,
  `amount_paid` varchar(200) DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT NULL,
  `months` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_dues VALUES('3','1091','','2500.00','2400','100.00','Jul','','25-09-01 12:1646:');
INSERT INTO fee_dues VALUES('4','1091','','2500.00','2400','100.00','Jul','','25-09-01 12:1646:');
INSERT INTO fee_dues VALUES('5','1091','','2500.00','2400','100.00','Jul','','25-09-01 12:1646:');
INSERT INTO fee_dues VALUES('6','2733','','1400.00','1400','0.00','Oct','','25-09-03 03:2738:');
INSERT INTO fee_dues VALUES('7','2744','','1700.00','1700','0.00','May','','25-09-02 03:3939:');
INSERT INTO fee_dues VALUES('8','2738','','2620.00','2620','0.00','Jun','','25-09-02 03:4109:');



DROP TABLE IF EXISTS `fee_heads`;


CREATE TABLE `fee_heads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_heading` varchar(255) DEFAULT NULL,
  `group_name` varchar(100) DEFAULT NULL,
  `frequency` varchar(50) DEFAULT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `months` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_heads VALUES('1','Annual Fee','General','Annual','Admission Fees','Apr','2025-08-05 12:32:15');
INSERT INTO fee_heads VALUES('2','T Fees','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-05 12:33:34');
INSERT INTO fee_heads VALUES('3','Tuition Fee','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-05 15:51:42');
INSERT INTO fee_heads VALUES('4','Science Fee','General','Half Yearly','Admission Fees','Apr,Oct','2025-08-14 15:09:38');
INSERT INTO fee_heads VALUES('5','Exam Fee','General','Quarterly','Admission Fees','Apr,Aug,Dec','2025-08-14 15:09:38');
INSERT INTO fee_heads VALUES('6','Admission Fees','General','Annual','Admission Fees','Apr','2025-08-16 12:26:51');



DROP TABLE IF EXISTS `fee_payment_details`;


CREATE TABLE `fee_payment_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(200) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `fee_head` varchar(255) NOT NULL,
  `months_applied` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_payment_details VALUES('1','TXN20250829125613','1091','Tuition Fee                                                                            (Apr)','Apr','800.00','2025-08-29 16:26:13');
INSERT INTO fee_payment_details VALUES('2','TXN20250829125613','1091','Admission Fee                                                                            (Apr)','Apr','15000.00','2025-08-29 16:26:13');
INSERT INTO fee_payment_details VALUES('3','TXN20250829125613','1091','Transport Fee (Route 2)                                                                            (Apr)','Apr','1000.00','2025-08-29 16:26:13');
INSERT INTO fee_payment_details VALUES('4','TXN20250830083547','1091','Tuition Fee                                                                            (May)','May','800.00','2025-08-30 12:05:47');
INSERT INTO fee_payment_details VALUES('5','TXN20250830083547','1091','Transport Fee (Route 2)                                                                            (May)','May','1000.00','2025-08-30 12:05:47');
INSERT INTO fee_payment_details VALUES('6','TXN20250830104541','1091','Tuition Fee                                                                            (Jun)','Jun','800.00','2025-08-30 14:15:41');
INSERT INTO fee_payment_details VALUES('7','TXN20250830104541','1091','Transport Fee (Route 2)                                                                            (Jun)','Jun','1000.00','2025-08-30 14:15:41');
INSERT INTO fee_payment_details VALUES('8','TXN20250901121646','1091','Tuition Fee                                                                            (Jul)','Jul','800.00','2025-09-01 15:46:46');
INSERT INTO fee_payment_details VALUES('9','TXN20250901121646','1091','Transport Fee (Route 2)                                                                            (Jul)','Jul','1000.00','2025-09-01 15:46:46');
INSERT INTO fee_payment_details VALUES('10','TXN20250901164316','2733','Annual Fee                                                                            (Apr)','Apr','1000.00','2025-09-01 20:13:16');
INSERT INTO fee_payment_details VALUES('11','TXN20250901164316','2733','Tuition Fee                                                                            (Apr)','Apr','800.00','2025-09-01 20:13:16');
INSERT INTO fee_payment_details VALUES('12','TXN20250901164316','2733','Science Fee                                                                            (Apr)','Apr','600.00','2025-09-01 20:13:16');
INSERT INTO fee_payment_details VALUES('13','TXN20250901165011','2733','Tuition Fee                                                                            (May, Jun, Jul, Aug, Sep, Oct, Nov)','May, Jun, Jul, Aug, Sep, Oct, Nov','5600.00','2025-09-01 20:20:11');
INSERT INTO fee_payment_details VALUES('14','TXN20250901165011','2733','Science Fee                                                                            (Oct)','Oct','600.00','2025-09-01 20:20:11');
INSERT INTO fee_payment_details VALUES('15','TXN20250901170619','2733','Tuition Fee                                                                            (Dec)','Dec','800.00','2025-09-01 20:36:19');
INSERT INTO fee_payment_details VALUES('16','TXN20250902084340','2733','Tuition Fee                                                                            (Jan)','Jan','800.00','2025-09-02 12:13:40');
INSERT INTO fee_payment_details VALUES('17','TXN20250902092340','2733','Tuition Fee                                                                            (Feb)','Feb','800.00','2025-09-02 12:53:40');
INSERT INTO fee_payment_details VALUES('18','TXN20250902092450','2733','Tuition Fee                                                                            (Mar)','Mar','800.00','2025-09-02 12:54:50');
INSERT INTO fee_payment_details VALUES('19','TXN20250902092543','2733','Annual Fee                                                                            (Apr)','Apr','1000.00','2025-09-02 12:55:43');
INSERT INTO fee_payment_details VALUES('20','TXN20250902092543','2733','Tuition Fee                                                                            (Apr)','Apr','800.00','2025-09-02 12:55:43');
INSERT INTO fee_payment_details VALUES('21','TXN20250902092543','2733','Science Fee                                                                            (Apr)','Apr','600.00','2025-09-02 12:55:43');
INSERT INTO fee_payment_details VALUES('22','TXN20250902092831','2733','Tuition Fee                                                                            (May)','May','800.00','2025-09-02 12:58:31');
INSERT INTO fee_payment_details VALUES('23','TXN20250902093034','2733','Tuition Fee                                                                            (Jun)','Jun','800.00','2025-09-02 13:00:34');
INSERT INTO fee_payment_details VALUES('24','TXN20250902093641','2733','Tuition Fee                                                                            (Jul)','Jul','800.00','2025-09-02 13:06:41');
INSERT INTO fee_payment_details VALUES('25','TXN20250902122023','2733','Tuition Fee                                                                            (Aug)','Aug','800.00','2025-09-02 15:50:23');
INSERT INTO fee_payment_details VALUES('26','TXN20250902122552','2733','Tuition Fee                                                                            (Sep)','Sep','800.00','2025-09-02 15:55:52');
INSERT INTO fee_payment_details VALUES('27','TXN20250902122615','2733','Tuition Fee                                                                            (Oct)','Oct','800.00','2025-09-02 15:56:15');
INSERT INTO fee_payment_details VALUES('28','TXN20250902122615','2733','Science Fee                                                                            (Oct)','Oct','600.00','2025-09-02 15:56:15');
INSERT INTO fee_payment_details VALUES('29','TXN20250902142524','2733','Tuition Fee                                                                            (Nov)','Nov','800.00','2025-09-02 17:55:24');
INSERT INTO fee_payment_details VALUES('30','TXN20250902142720','2733','Tuition Fee                                                                            (Dec)','Dec','800.00','2025-09-02 17:57:20');
INSERT INTO fee_payment_details VALUES('31','TXN20250902150609','2733','Tuition Fee                                                                            (Jan)','Jan','800.00','2025-09-02 18:36:09');
INSERT INTO fee_payment_details VALUES('32','TXN20250902153229','2744','Tuition Fee                                                                            (Apr)','Apr','1500.00','2025-09-02 19:02:29');
INSERT INTO fee_payment_details VALUES('33','TXN20250902153229','2744','Exam Fee                                                                            (Apr)','Apr','800.00','2025-09-02 19:02:29');
INSERT INTO fee_payment_details VALUES('34','TXN20250902153229','2744','Science Fee                                                                            (Apr)','Apr','600.00','2025-09-02 19:02:29');
INSERT INTO fee_payment_details VALUES('35','TXN20250902153440','2738','Tuition Fee                                                                            (Apr, May)','Apr, May','3000.00','2025-09-02 19:04:40');
INSERT INTO fee_payment_details VALUES('36','TXN20250902153440','2738','Admission Fee                                                                            (Apr)','Apr','15000.00','2025-09-02 19:04:40');
INSERT INTO fee_payment_details VALUES('37','TXN20250902153440','2738','Exam Fee                                                                            (Apr)','Apr','800.00','2025-09-02 19:04:40');
INSERT INTO fee_payment_details VALUES('38','TXN20250902153440','2738','Science Fee                                                                            (Apr)','Apr','600.00','2025-09-02 19:04:40');
INSERT INTO fee_payment_details VALUES('39','TXN20250902153440','2738','Transport Fee (Route 3)                                                                            (Apr)','Apr','700.00','2025-09-02 19:04:40');
INSERT INTO fee_payment_details VALUES('40','TXN20250902153939','2744','Tuition Fee                                                                            (May)','May','1500.00','2025-09-02 19:09:39');
INSERT INTO fee_payment_details VALUES('41','TXN20250902154109','2738','Tuition Fee                                                                            (Jun)','Jun','1500.00','2025-09-02 19:11:09');
INSERT INTO fee_payment_details VALUES('42','TXN20250903140136','2733','Annual Fee                                                                            (Apr)','Apr','1000.00','2025-09-03 17:31:36');
INSERT INTO fee_payment_details VALUES('43','TXN20250903140136','2733','Tuition Fee                                                                            (Apr, May, Jun, Jul, Aug, Sep)','Apr, May, Jun, Jul, Aug, Sep','4800.00','2025-09-03 17:31:36');
INSERT INTO fee_payment_details VALUES('44','TXN20250903140136','2733','Science Fee                                                                            (Apr)','Apr','600.00','2025-09-03 17:31:36');
INSERT INTO fee_payment_details VALUES('45','TXN20250903152738','2733','Tuition Fee                                                                            (Oct)','Oct','800.00','2025-09-03 18:57:38');
INSERT INTO fee_payment_details VALUES('46','TXN20250903152738','2733','Science Fee                                                                            (Oct)','Oct','600.00','2025-09-03 18:57:38');



DROP TABLE IF EXISTS `fee_plan_config`;


CREATE TABLE `fee_plan_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_head_id` int(11) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL,
  `category_id` varchar(50) DEFAULT NULL,
  `fee_value` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_plan_config VALUES('9','8','I','new','15000.00','2025-08-29 14:02:19');
INSERT INTO fee_plan_config VALUES('10','2','I','old','1000.00','2025-08-29 14:02:27');
INSERT INTO fee_plan_config VALUES('14','1','I','Old','800.00','2025-08-29 18:36:26');
INSERT INTO fee_plan_config VALUES('15','1','I','New','800.00','2025-08-29 18:36:26');
INSERT INTO fee_plan_config VALUES('16','6','I','old','600.00','2025-08-30 11:58:48');
INSERT INTO fee_plan_config VALUES('17','6','I','new','600.00','2025-08-30 11:58:48');
INSERT INTO fee_plan_config VALUES('18','1','NURSERY','Old','1500.00','2025-09-02 18:50:37');
INSERT INTO fee_plan_config VALUES('19','1','NURSERY','New','1500.00','2025-09-02 18:50:37');
INSERT INTO fee_plan_config VALUES('20','1','NURSERY','SC','1500.00','2025-09-02 18:50:37');
INSERT INTO fee_plan_config VALUES('21','8','NURSERY','New','15000.00','2025-09-02 18:51:49');
INSERT INTO fee_plan_config VALUES('22','7','NURSERY','Old','800.00','2025-09-02 18:57:08');
INSERT INTO fee_plan_config VALUES('23','7','NURSERY','New','800.00','2025-09-02 18:57:08');
INSERT INTO fee_plan_config VALUES('24','6','NURSERY','Old','600.00','2025-09-02 18:57:25');
INSERT INTO fee_plan_config VALUES('25','6','NURSERY','New','600.00','2025-09-02 18:57:25');



DROP TABLE IF EXISTS `fee_transactions`;


CREATE TABLE `fee_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `transaction_date` date NOT NULL,
  `transaction_id` varchar(200) NOT NULL,
  `mode` varchar(200) NOT NULL,
  `cash` varchar(200) NOT NULL,
  `online` varchar(200) NOT NULL,
  `online_txn_no` varchar(200) NOT NULL,
  `late_fine` varchar(200) NOT NULL,
  `dues` varchar(200) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_transactions VALUES('1','1','2733','I','','500.00','500.00','6000.00','','','Apr,May,Jun,Jul,Aug,Sep','2025-09-03','TXN20250903140136','Cash','500','0','','','0.00','2025-09-03 17:31:36');
INSERT INTO fee_transactions VALUES('2','1','2733','I','','1400.00','1400.00','0.00','','','Oct','2025-09-03','TXN20250903152738','Online','700','700','','','0.00','2025-09-03 18:57:38');



DROP TABLE IF EXISTS `master_admin`;


CREATE TABLE `master_admin` (
  `admin_id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` text DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_admin VALUES('1','admin','admin','admin','admin','2025-08-02 15:36:16','');



DROP TABLE IF EXISTS `master_caste`;


CREATE TABLE `master_caste` (
  `caste_id` int(5) NOT NULL AUTO_INCREMENT,
  `caste` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`caste_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_caste VALUES('1','Lohara','2025-08-05 16:38:44','');
INSERT INTO master_caste VALUES('2','','2025-08-16 15:55:49','');



DROP TABLE IF EXISTS `master_category`;


CREATE TABLE `master_category` (
  `category_id` int(5) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_category VALUES('8','Old','2025-08-16 17:46:15','');
INSERT INTO master_category VALUES('9','New','2025-08-16 17:46:19','');
INSERT INTO master_category VALUES('10','SC','2025-08-16 18:09:19','');



DROP TABLE IF EXISTS `master_class`;


CREATE TABLE `master_class` (
  `class_id` int(5) NOT NULL AUTO_INCREMENT,
  `class` varchar(100) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `incharge` varchar(50) DEFAULT NULL,
  `no_of_seats` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`class_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_class VALUES('7','I','Std.','S Mitra','60','2025-08-16 17:47:12','');
INSERT INTO master_class VALUES('8','II','Std.','NA','60','2025-08-16 17:47:32','');
INSERT INTO master_class VALUES('9','VI','std','NA','60','2025-08-19 16:54:19','');
INSERT INTO master_class VALUES('10','NURSERY','std','NA','60','2025-09-02 18:49:58','');



DROP TABLE IF EXISTS `master_company_info`;


CREATE TABLE `master_company_info` (
  `company_id` int(5) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`company_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_company_info VALUES('3','Guru Nanak Public School Gomoh','Gomoh','India','Jharkhand','Dhanbad','828401','','','','','','website','2025-26','0000-00-00','0000-00-00','Guru Nanak Public School.png','2025-08-30 14:36:59','');



DROP TABLE IF EXISTS `master_enquiry_details`;


CREATE TABLE `master_enquiry_details` (
  `enquiry_id` int(5) NOT NULL AUTO_INCREMENT,
  `enquiry_date` date NOT NULL,
  `enquiry_mode` varchar(200) NOT NULL,
  `reference_name` varchar(200) NOT NULL,
  `student_name` varchar(200) NOT NULL,
  `gender` varchar(200) NOT NULL,
  `dob` date NOT NULL,
  `class_seeking_to_admission` varchar(200) NOT NULL,
  `previous_school` varchar(200) NOT NULL,
  `father_name` varchar(200) NOT NULL,
  `f_occupation` varchar(200) NOT NULL,
  `f_contact_no` varchar(200) NOT NULL,
  `f_email` varchar(200) NOT NULL,
  `mother_name` varchar(200) NOT NULL,
  `m_occupation` varchar(200) NOT NULL,
  `m_contact_no` varchar(200) NOT NULL,
  `m_email` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `state` varchar(200) NOT NULL,
  `city` varchar(200) NOT NULL,
  `pincode` varchar(200) NOT NULL,
  `category` varchar(200) NOT NULL,
  `sibling_in_school` varchar(200) NOT NULL,
  `sibling_name` varchar(200) NOT NULL,
  `sibling_admission_no` varchar(200) NOT NULL,
  `sibling_class` varchar(200) NOT NULL,
  `transport_requirement` varchar(200) NOT NULL,
  `pickup_location` varchar(200) NOT NULL,
  `hostel_requirement` varchar(200) NOT NULL,
  `followup_status` varchar(200) NOT NULL,
  `counsellor_name` varchar(200) NOT NULL,
  `remarks` text NOT NULL,
  `next_followup_date` date NOT NULL,
  `enquiry_status` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`enquiry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_enquiry_details VALUES('1','2025-09-02','Website','https://sanskargyanpeeth.in/','Avyukt Vishwkarma','Male','2025-08-07','10','NA','Abhishek VishwkarMA','Private Job','9708266110','abhishekvishwkarma28@gmail.com','Priti Kumari','Housewife','7903465113','pritikumari@gmail.com','Koyla Nagar','Jharkhand','Dhanbad','826005','General','Yes','Anika Vishwkarma','1091','7','No','NA','No','','Mr Santosh Mahato','Enquiry for new admission in Nursery Class','2025-09-08','New','2025-09-03 13:19:13','');
INSERT INTO master_enquiry_details VALUES('2','2025-09-02','Website','https://sanskargyanpeeth.in/','Avyukt Vishwkarma','Male','2025-08-07','10','NA','Abhishek VishwkarMA','Private Job','9708266110','abhishekvishwkarma28@gmail.com','Priti Kumari','Housewife','7903465113','pritikumari@gmail.com','Koyla Nagar','Jharkhand','Dhanbad','826005','General','Yes','Anika Vishwkarma','1091','7','No','NA','No','','Mr Santosh Mahato','Enquiry for new admission in Nursery Class','2025-09-08','New','2025-09-03 14:20:36','');
INSERT INTO master_enquiry_details VALUES('3','2025-09-02','Website','https://sanskargyanpeeth.in/','Avyukt Vishwkarma','Male','2025-08-07','10','NA','Abhishek VishwkarMA','Private Job','9708266110','abhishekvishwkarma28@gmail.com','Priti Kumari','Housewife','7903465113','pritikumari@gmail.com','Koyla Nagar','Jharkhand','Dhanbad','826005','General','Yes','Anika Vishwkarma','1091','7','No','NA','No','','Mr Santosh Mahato','Enquiry for new admission in Nursery Class','2025-09-08','New','2025-09-03 14:21:02','');



DROP TABLE IF EXISTS `master_family`;


CREATE TABLE `master_family` (
  `family_id` int(5) NOT NULL AUTO_INCREMENT,
  `family_name` varchar(100) NOT NULL,
  `remarks` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`family_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `master_fee_head_group`;


CREATE TABLE `master_fee_head_group` (
  `fee_head_group_id` int(5) NOT NULL AUTO_INCREMENT,
  `fee_head` varchar(100) NOT NULL,
  `group_name` varchar(200) NOT NULL,
  `frequency` varchar(200) NOT NULL,
  `account_name` varchar(200) NOT NULL,
  `month` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`fee_head_group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_fee_head_group VALUES('1','Tuition Fee','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-05 15:53:21','');
INSERT INTO master_fee_head_group VALUES('2','Annual Fee','General','Annual','Admission Fees','Apr','2025-08-05 15:53:43','');
INSERT INTO master_fee_head_group VALUES('4','Transport Fee','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-14 14:33:51','');
INSERT INTO master_fee_head_group VALUES('5','Late Fine','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-14 14:33:51','');
INSERT INTO master_fee_head_group VALUES('6','Science Fee','General','Half Yearly','Admission Fees','Apr,Oct','2025-08-14 09:39:38','');
INSERT INTO master_fee_head_group VALUES('7','Exam Fee','General','Quarterly','Admission Fees','Apr,Aug,Dec','2025-08-14 09:39:38','');
INSERT INTO master_fee_head_group VALUES('8','Admission Fee','General','Annual','Admission Fees','Apr','2025-08-16 12:29:32','');
INSERT INTO master_fee_head_group VALUES('9','Improvement Fees','General','Annual','Admission Fees','April,May,June,July,August,September,October,November,December,January,February,March','2025-08-16 14:57:44','');



DROP TABLE IF EXISTS `master_house`;


CREATE TABLE `master_house` (
  `house_id` int(5) NOT NULL AUTO_INCREMENT,
  `house` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`house_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `master_section`;


CREATE TABLE `master_section` (
  `section_id` int(5) NOT NULL AUTO_INCREMENT,
  `section` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`section_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_section VALUES('1','A','2025-08-05 16:54:51','');
INSERT INTO master_section VALUES('2','B','2025-08-05 16:54:51','');



DROP TABLE IF EXISTS `master_student_details`;


CREATE TABLE `master_student_details` (
  `student_id` int(5) NOT NULL AUTO_INCREMENT,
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
  `password` varchar(200) NOT NULL,
  `session` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=568 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_student_details VALUES('1','2733','KIYARA AGARWAL','I','A','1','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','support@i-next.net.in','','Female','SUMIT AGARWAL','8789861893','','BUSINNES ','','EKTA AGARWAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','','Active','','','1','123456','2026-27','2025-09-01 19:41:47','');
INSERT INTO master_student_details VALUES('2','2738','ANJALI KUMARI','NURSERY','A','2','3','','','New','','DURGA PARA , 169/EF , GOMOH , ','Jharkhand','Dhanbad','','','','','Female','KRISHNA GOPE','9661170109','','SERVICE','','RINKI KUMARI','6204696198','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','','Active','','','3','123456','2025-26','2025-09-01 19:41:47','');
INSERT INTO master_student_details VALUES('3','2824','MD ADIL REJA','L.K.G','A','','1','','OBC','New','N.A.','Q.NO- 569 A, TRS COLONY, GOMOH , DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2018-08-03','Male','MD MUSTAKIM','8409309977','','RLY SERVICE','','FATMA KHATOON','7209242899','','HOUSE WIFE','','','','','','','0','0','0','1','','','','','','','','','Pass','','','','','','','','','','','','','','','','','Active','','','1','123456','2025-26','2025-09-01 19:41:47','');
INSERT INTO master_student_details VALUES('4','2825','ARYAN KUMAR','II','A','','1','','OBC','New','N.A.','Q.NO- 142/IJ, DURGA PARA, GOMOH , DHANBAD','','GOMOH','','','','2019-04-11','Male','MADHAV KUMAR','6206851286','','RLY SERVICE','','ARTI KUMARI','7992311717','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','Pass','','','','','','','','','','','','','','','','','Active','','','1','123456','2026-27','2025-09-01 19:41:47','');



DROP TABLE IF EXISTS `master_vehicle`;


CREATE TABLE `master_vehicle` (
  `vehicle_id` int(5) NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`vehicle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_vehicle VALUES('1','1','JH10W6758','2025-08-03','Abhishek Vishwkarma','970826110','JH1020250816','2031-08-16','Santosh Mahato','9876543210','Bike','2025-08-16 14:38:46','');



DROP TABLE IF EXISTS `payment_voucher`;


CREATE TABLE `payment_voucher` (
  `voucher_id` int(11) NOT NULL AUTO_INCREMENT,
  `voucher_no` varchar(50) NOT NULL,
  `voucher_date` date NOT NULL,
  `session_year` varchar(20) NOT NULL,
  `payment_mode` varchar(50) NOT NULL,
  `payee_name` varchar(150) NOT NULL,
  `payee_contact` varchar(255) DEFAULT NULL,
  `payment_reason` text DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `account_ifsc` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `particulars` text DEFAULT NULL,
  `amounts` decimal(12,2) DEFAULT NULL,
  `total_amount` decimal(12,2) DEFAULT NULL,
  `advance_adjustment` decimal(12,2) DEFAULT 0.00,
  `net_amount` decimal(12,2) DEFAULT NULL,
  `prepared_by` varchar(100) DEFAULT NULL,
  `approved_by` varchar(100) DEFAULT NULL,
  `received_by` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `gst_details` varchar(100) DEFAULT NULL,
  `supporting_doc` varchar(100) DEFAULT NULL,
  `narration` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`voucher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO payment_voucher VALUES('1','PV/2025-2026/0001','2025-09-02','2025_26','Cash','S K Enterprises','Govindpur','Stationary','State Bank of India ','Govindpur','20380757807','TXN20250904113100','2025-09-04','Stationary','5000.00','3000.00','500.00','3500.00','Abhishek','','','','','','','2025-09-04 11:32:25','');
INSERT INTO payment_voucher VALUES('2','PV/2025-2026/0001','2025-09-03','2025-26','Cash','S K Enterprises','Govindpur','sTATIPONAR','SBI','Govindpur','','','0000-00-00','sTATIONARY','15000.00','13000.00','1000.00','15000.00','','','','','','','','2025-09-04 12:37:40','');



DROP TABLE IF EXISTS `receipt_voucher`;


CREATE TABLE `receipt_voucher` (
  `receipt_voucher_id` int(11) NOT NULL AUTO_INCREMENT,
  `voucher_no` varchar(50) NOT NULL,
  `voucher_date` date NOT NULL,
  `session_year` varchar(15) NOT NULL,
  `receipt_mode` enum('Cash','Cheque','Bank Transfer','UPI','Other') NOT NULL,
  `payer_name` varchar(150) NOT NULL,
  `payer_contact` varchar(200) DEFAULT NULL,
  `payment_reason` text DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `account_ifsc` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `particulars` varchar(255) DEFAULT NULL,
  `amounts` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `advance_adjustment` decimal(10,2) DEFAULT 0.00,
  `net_amount` decimal(10,2) DEFAULT 0.00,
  `prepared_by` varchar(100) DEFAULT NULL,
  `verified_by` varchar(100) DEFAULT NULL,
  `received_from` varchar(150) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `gst_details` varchar(150) DEFAULT NULL,
  `reference_doc` varchar(150) DEFAULT NULL,
  `narration` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`receipt_voucher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO receipt_voucher VALUES('1','RV/2025-2026/0001','2025-09-03','2025-26','Cash','Abhishek Vishwkarma','Koyla Nagar','Tuition Fee','State Bank of India','BCCL Township','20380757807','TXN320250904115100','2025-09-03','Tuition Fee','15000.00','13000.00','1000.00','14000.00','Abhihek','','','','','','','2025-09-04 11:52:15','');
INSERT INTO receipt_voucher VALUES('2','RV/2025-2026/0001','2025-09-03','2024-25','Cash','Abhishek Vishwkarma','Koyla Nagr','','SBI','BCCL Township','20380757807','','2025-09-04','Tuitin Fees','15000.00','13000.00','500.00','13500.00','','','','','','','','2025-09-04 11:55:28','');



DROP TABLE IF EXISTS `route_fee_plan`;


CREATE TABLE `route_fee_plan` (
  `plan_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_id` int(11) NOT NULL,
  `frequency` enum('Monthly','Quarterly','Half-Yearly','Annually') DEFAULT 'Monthly',
  `fee_value` decimal(10,2) NOT NULL,
  `months` varchar(50) DEFAULT 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar',
  PRIMARY KEY (`plan_id`),
  KEY `route_id` (`route_id`),
  CONSTRAINT `route_fee_plan_ibfk_1` FOREIGN KEY (`route_id`) REFERENCES `routes` (`route_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO route_fee_plan VALUES('2','2','Monthly','1000.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');
INSERT INTO route_fee_plan VALUES('3','3','Monthly','700.00','Apr');



DROP TABLE IF EXISTS `routes`;


CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  PRIMARY KEY (`route_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO routes VALUES('1','Route 1','NA','School','');
INSERT INTO routes VALUES('2','Route 2','Koyla Nagar','School','');
INSERT INTO routes VALUES('3','Route 3','Bhuli','School','');
INSERT INTO routes VALUES('4','','','','');



DROP TABLE IF EXISTS `state`;


CREATE TABLE `state` (
  `state_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  PRIMARY KEY (`state_id`),
  KEY `country_id` (`country_id`),
  CONSTRAINT `state_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country` (`country_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO state VALUES('1','1','Jharkhand');



DROP TABLE IF EXISTS `tc_requests`;


CREATE TABLE `tc_requests` (
  `tc_request_id` int(11) NOT NULL AUTO_INCREMENT,
  `admission_no` varchar(200) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_on` timestamp NULL DEFAULT NULL,
  `approved_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`tc_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tc_requests VALUES('2',' 2733','for school change','approved','2025-09-02 14:46:44','2025-09-02 14:50:39','');

