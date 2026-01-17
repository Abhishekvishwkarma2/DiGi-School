

DROP TABLE IF EXISTS `attendance`;


CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(50) NOT NULL,
  `roll_no` varchar(150) NOT NULL,
  `attendance` varchar(255) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`attendance_id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO attendance VALUES('1','ARYAN KUMAR','I','A','','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('2','RANI KUMARI','I','A','0','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('3','UTTAM KUMAR GOPE','I','A','2','A','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('4','AARADHYA SINGH','I','A','3','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('5','VISHNU KUMAR','I','A','4','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('6','RAJNANDANI','I','A','5','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('7','WANSH BASFOR','I','A','6','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('8','MD. HAMMAD','I','A','8','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('9','KUMARI RIDDHIMA','I','A','9','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('10','VINAYAK RAJ','I','A','10','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('11','ABU HAMZA','I','A','13','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('12','SANVI KUMARI','I','A','14','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('13','EKANSH SHARMA','I','A','18','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('14','MD. ARHAM RAZA','I','A','15','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('15','AKSHITA KUMARI','I','A','30','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('16','AKARSH KUMAR','I','A','29','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('17','SHRUTI MANDAL','I','A','19','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('18','PRIYANSHI KUMARI','I','A','21','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('19','VANYA BARNWAL','I','A','23','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('20','SHRISTI RANI','I','A','24','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('21','ARYAN MANDAL','I','A','26','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('22','YUVRAJ KUMAR','I','A','31','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('23','AVNI P LAXMI','I','A','33','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('24','PARIVESH RAJ','I','A','34','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('25','AMAYRA','I','A','74','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('26','ALOK KUMAR','I','A','39','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('27','MISA BHARTI','I','A','40','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('28','SUKHDEV MANDAL','I','A','44','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('29','AAYAN RAJ','I','A','47','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('30','ANUJ KUMAR','I','A','48','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('31','AYUSH MANDAL','I','A','49','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('32','JANNVI','I','A','50','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('33','MD. FAIZAL','I','A','52','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('34','SAANVI KUMARI','I','A','55','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('35','SUFI PARWEEN','I','A','59','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('36','RADESH KUMAR','I','A','60','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('37','RUDRA ABHISHEK SHARMA','I','A','61','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('38','AYUSH KUMAR','I','A','63','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('39','RUDRA KUMAR','I','A','64','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('40','AAYANSH AKSHAT','I','A','70','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('41','DIPIKA MANDAL','I','A','1','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('42','SIDRA PRAWEEN','I','A','72','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('43','TRISHA RAJ','I','A','73','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('44','SHASHI KUMAR','I','A','75','P','2025-12-10','2025-12-10 16:31:14','admin');
INSERT INTO attendance VALUES('45','NOUMAN ZEYA','I','A','76','P','2025-12-10','2025-12-10 16:31:14','admin');



DROP TABLE IF EXISTS `cc`;


CREATE TABLE `cc` (
  `cc_request_id` int(11) NOT NULL AUTO_INCREMENT,
  `cc_no` varchar(200) NOT NULL,
  `admission_no` varchar(200) NOT NULL,
  `student_name` varchar(200) DEFAULT NULL,
  `father_name` varchar(200) DEFAULT NULL,
  `studying_from` date DEFAULT NULL,
  `studying_to` date DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `examination` varchar(100) DEFAULT NULL,
  `division` varchar(100) DEFAULT NULL,
  `character` text DEFAULT NULL,
  `issue_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` varchar(100) NOT NULL,
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_on` timestamp NULL DEFAULT NULL,
  `approved_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`cc_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO cc VALUES('1','CC/2025/0001','2920','AYUSHI PRIYA','HARENDRA KUMAR','0000-00-00','0000-00-00','V','FINAL','A','Good','0000-00-00','','approved','2025-10-17 12:57:22','2025-10-17 07:27:22','admin');
INSERT INTO cc VALUES('2','CC/2025/0002','2926','HARI GOSWAMI','SANTOSH KUMAR','2024-04-01','2025-03-31','PRE - NURSERY ','','I','Good','2025-10-17','Good BEhaviour','approved','2025-10-17 15:01:01','2025-10-17 09:31:01','admin');
INSERT INTO cc VALUES('3','CC/2025/0003','2920','AYUSHI PRIYA','HARENDRA KUMAR','0000-00-00','0000-00-00','V','final','A','Good','0000-00-00','','approved','2025-10-17 15:11:07','2025-10-17 09:41:07','admin');



DROP TABLE IF EXISTS `country`;


CREATE TABLE `country` (
  `country_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(100) NOT NULL,
  `isd_code` varchar(10) NOT NULL,
  PRIMARY KEY (`country_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_dues VALUES('1','1091','','8640.00','8640','0.00','Apr','','2025-09-13 14:17:56');
INSERT INTO fee_dues VALUES('2','1092','','1520.00','1520','0.00','May','','2025-09-13 11:25:21');
INSERT INTO fee_dues VALUES('3','1138','','2490.00','2490','0.00','May','','2025-10-06 09:20:14');
INSERT INTO fee_dues VALUES('4','902','','1520.00','360','1160.00','Jun','','2025-09-15 15:02:29');
INSERT INTO fee_dues VALUES('5','685','','6580.00','6580','0.00','Jul,Aug','','2025-09-16 09:49:11');
INSERT INTO fee_dues VALUES('6','666','','9120.00','9120','0.00','Jul,Aug,Sep','','2025-09-18 14:13:31');
INSERT INTO fee_dues VALUES('7','2580','','11000.00','12000','0.00','Apr','','2025-09-27 09:42:34');
INSERT INTO fee_dues VALUES('8','2490','','10470.00','10470','0.00','Apr','','');
INSERT INTO fee_dues VALUES('9','2549','','9570.00','9570','0.00','Apr','','');
INSERT INTO fee_dues VALUES('10','2253','','','0','0.00','Apr,May,Jun','','');
INSERT INTO fee_dues VALUES('11','2923','','1570.00','1570','0.00','Jun','','2025-09-29 08:28:52');
INSERT INTO fee_dues VALUES('12','2913','','1780.00','1700','80.00','Oct','','2025-09-29 11:13:17');
INSERT INTO fee_dues VALUES('13','1481','','9290.00','9290','0.00','Apr','','');
INSERT INTO fee_dues VALUES('14','1141','','9570.00','9570','0.00','Apr','','');
INSERT INTO fee_dues VALUES('15','910','','1770.00','1770','0.00','Jul','','2025-10-09 12:43:14');
INSERT INTO fee_dues VALUES('16','1737','','10780.00','10780','0.00','Apr,May','','');
INSERT INTO fee_dues VALUES('17','907','','1870.00','1870','0.00','Jul','','2025-10-10 08:43:51');
INSERT INTO fee_dues VALUES('18','906','','1670.00','1600','70.00','Jul','','');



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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_payment_details VALUES('1','TXN20251010084322','907','Admission Fee                                                                            (Apr)','Apr','4100.00','2025-10-10 12:13:22');
INSERT INTO fee_payment_details VALUES('2','TXN20251010084322','907','Annual Fee                                                                            (Apr)','Apr','3000.00','2025-10-10 12:13:22');
INSERT INTO fee_payment_details VALUES('3','TXN20251010084322','907','Exam Fee                                                                            (Apr)','Apr','1500.00','2025-10-10 12:13:22');
INSERT INTO fee_payment_details VALUES('4','TXN20251010084322','907','Tuition Fee                                                                            (Apr, May)','Apr, May','3380.00','2025-10-10 12:13:22');
INSERT INTO fee_payment_details VALUES('5','TXN20251010084322','907','Practical Charge                                                                            (Apr, May)','Apr, May','160.00','2025-10-10 12:13:22');
INSERT INTO fee_payment_details VALUES('6','TXN20251010084336','907','Tuition Fee                                                                            (Jun)','Jun','1690.00','2025-10-10 12:13:36');
INSERT INTO fee_payment_details VALUES('7','TXN20251010084336','907','Practical Charge                                                                            (Jun)','Jun','80.00','2025-10-10 12:13:36');
INSERT INTO fee_payment_details VALUES('8','TXN20251010084351','907','Tuition Fee                                                                            (Jul)','Jul','1690.00','2025-10-10 12:13:51');
INSERT INTO fee_payment_details VALUES('9','TXN20251010084351','907','Practical Charge                                                                            (Jul)','Jul','80.00','2025-10-10 12:13:51');
INSERT INTO fee_payment_details VALUES('10','6b618859cff482472bb1','906','Tuition Fee                                                                            (Jun)','Jun','1570.00','2025-10-11 11:31:42');
INSERT INTO fee_payment_details VALUES('11','6b618859cff482472bb1','906','Payment Gateway Charge                                                                            (Jun)','Jun','80.00','2025-10-11 11:31:42');
INSERT INTO fee_payment_details VALUES('12','TXN20251011080222','906','Tuition Fee                                                                            (Jul)','Jul','1570.00','2025-10-11 11:32:22');
INSERT INTO fee_payment_details VALUES('13','092ad05bedebbab7dfb6','2825','Admission Fee                                                                            (Apr)','Apr','4100.00','2025-10-31 14:23:16');
INSERT INTO fee_payment_details VALUES('14','092ad05bedebbab7dfb6','2825','Exam Fee                                                                            (Apr)','Apr','1500.00','2025-10-31 14:23:16');
INSERT INTO fee_payment_details VALUES('15','092ad05bedebbab7dfb6','2825','Tuition Fee                                                                            (Apr)','Apr','1470.00','2025-10-31 14:23:16');
INSERT INTO fee_payment_details VALUES('16','092ad05bedebbab7dfb6','2825','Payment Gateway Charge                                                                            (Apr)','Apr','80.00','2025-10-31 14:23:16');
INSERT INTO fee_payment_details VALUES('17','1e29b7065ef4fb7361ed','2825','Tuition Fee                                                                            (May)','May','1470.00','2025-10-31 14:25:06');
INSERT INTO fee_payment_details VALUES('18','1e29b7065ef4fb7361ed','2825','Payment Gateway Charge                                                                            (May)','May','80.00','2025-10-31 14:25:06');
INSERT INTO fee_payment_details VALUES('19','f8caf38bfca9c931acad','2825','Tuition Fee                                                                            (Jun)','Jun','1470.00','2025-10-31 14:26:27');
INSERT INTO fee_payment_details VALUES('20','f8caf38bfca9c931acad','2825','Payment Gateway Charge                                                                            (Jun)','Jun','80.00','2025-10-31 14:26:27');
INSERT INTO fee_payment_details VALUES('21','d24a399c5fdfd1b71111','2825','Tuition Fee                                                                            (Jul)','Jul','1470.00','2025-10-31 14:33:43');
INSERT INTO fee_payment_details VALUES('22','d24a399c5fdfd1b71111','2825','Payment Gateway Charge                                                                            (Jul)','Jul','80.00','2025-10-31 14:33:43');
INSERT INTO fee_payment_details VALUES('23','f8896bd814516796d2a3','2825','Exam Fee                                                                            (Aug)','Aug','1500.00','2025-11-05 11:56:12');
INSERT INTO fee_payment_details VALUES('24','f8896bd814516796d2a3','2825','Tuition Fee                                                                            (Aug)','Aug','1470.00','2025-11-05 11:56:12');
INSERT INTO fee_payment_details VALUES('25','f8896bd814516796d2a3','2825','Payment Gateway Charge                                                                            (Aug)','Aug','80.00','2025-11-05 11:56:12');
INSERT INTO fee_payment_details VALUES('26','70dc4287e57c7541a0b5','2825','Tuition Fee                                                                            (Sep)','Sep','1470.00','2025-11-05 12:02:15');
INSERT INTO fee_payment_details VALUES('27','70dc4287e57c7541a0b5','2825','Payment Gateway Charge                                                                            (Sep)','Sep','80.00','2025-11-05 12:02:15');
INSERT INTO fee_payment_details VALUES('28','62f23ad96b73446f8a96','2825','Tuition Fee                                                                            (Oct)','Oct','1470.00','2025-11-05 12:03:50');
INSERT INTO fee_payment_details VALUES('29','62f23ad96b73446f8a96','2825','Payment Gateway Charge                                                                            (Oct)','Oct','80.00','2025-11-05 12:03:50');
INSERT INTO fee_payment_details VALUES('30','79ad02f36df3fc281979','2825','Tuition Fee                                                                            (Nov)','Nov','1470.00','2025-11-05 12:05:43');
INSERT INTO fee_payment_details VALUES('31','79ad02f36df3fc281979','2825','Payment Gateway Charge                                                                            (Nov)','Nov','80.00','2025-11-05 12:05:43');
INSERT INTO fee_payment_details VALUES('32','d006a41e3fb66c9d8082','2825','Exam Fee                                                                            (Dec)','Dec','1500.00','2025-11-05 13:39:39');
INSERT INTO fee_payment_details VALUES('33','d006a41e3fb66c9d8082','2825','Tuition Fee                                                                            (Dec)','Dec','1470.00','2025-11-05 13:39:39');
INSERT INTO fee_payment_details VALUES('34','d006a41e3fb66c9d8082','2825','Payment Gateway Charge                                                                            (Dec)','Dec','80.00','2025-11-05 13:39:39');
INSERT INTO fee_payment_details VALUES('35','2bab8d234d6272158125','2825','Tuition Fee                                                                            (Jan)','Jan','1470.00','2025-11-05 14:42:34');
INSERT INTO fee_payment_details VALUES('36','2bab8d234d6272158125','2825','Payment Gateway Charge                                                                            (Jan)','Jan','80.00','2025-11-05 14:42:34');
INSERT INTO fee_payment_details VALUES('37','534d07381a04c0cb9628','2825','Tuition Fee                                                                            (Feb)','Feb','1470.00','2025-11-05 16:11:52');
INSERT INTO fee_payment_details VALUES('38','534d07381a04c0cb9628','2825','Payment Gateway Charge                                                                            (Feb)','Feb','80.00','2025-11-05 16:11:52');
INSERT INTO fee_payment_details VALUES('39','c072b17bae4d4c11d0f1','2825','Tuition Fee                                                                            (Mar)','Mar','1470.00','2025-11-05 16:16:18');
INSERT INTO fee_payment_details VALUES('40','c072b17bae4d4c11d0f1','2825','Payment Gateway Charge                                                                            (Mar)','Mar','80.00','2025-11-05 16:16:18');



DROP TABLE IF EXISTS `fee_plan_config`;


CREATE TABLE `fee_plan_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_head_id` int(11) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL,
  `category_id` varchar(50) DEFAULT NULL,
  `fee_value` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_plan_config VALUES('1','8','LKG','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('2','8','LKG','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('3','8','UKG','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('4','8','UKG','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('5','8','I','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('6','8','I','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('7','8','II','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('8','8','II','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('9','8','III','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('10','8','III','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('11','8','IV','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('12','8','IV','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('13','8','V','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('14','8','V','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('15','8','VI','Old','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('16','8','VI','New','4100.00','2025-09-09 18:33:08');
INSERT INTO fee_plan_config VALUES('17','8','VII','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('18','8','VII','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('19','8','VIII','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('20','8','VIII','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('21','8','IX','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('22','8','IX','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('23','8','X','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('24','8','X','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('25','8','XI (Science)','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('26','8','XI (Science)','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('27','8','XII (Science)','Old','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('28','8','XII (Science)','New','4100.00','2025-09-09 18:33:09');
INSERT INTO fee_plan_config VALUES('29','2','LKG','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('30','2','LKG','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('31','2','UKG','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('32','2','UKG','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('33','2','I','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('34','2','I','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('35','2','II','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('36','2','II','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('37','2','III','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('38','2','III','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('39','2','IV','Old','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('40','2','IV','New','2400.00','2025-09-09 18:33:48');
INSERT INTO fee_plan_config VALUES('41','2','V','Old','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('42','2','V','New','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('43','2','VI','Old','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('44','2','VI','New','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('45','2','VII','Old','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('46','2','VII','New','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('47','2','VIII','Old','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('48','2','VIII','New','3000.00','2025-09-09 18:35:08');
INSERT INTO fee_plan_config VALUES('49','2','IX','Old','5000.00','2025-09-09 18:35:21');
INSERT INTO fee_plan_config VALUES('50','2','IX','New','5000.00','2025-09-09 18:35:21');
INSERT INTO fee_plan_config VALUES('51','2','X','Old','5000.00','2025-09-09 18:35:21');
INSERT INTO fee_plan_config VALUES('52','2','X','New','5000.00','2025-09-09 18:35:21');
INSERT INTO fee_plan_config VALUES('53','2','XI (Science)','Old','7000.00','2025-09-09 18:35:36');
INSERT INTO fee_plan_config VALUES('54','2','XI (Science)','New','7000.00','2025-09-09 18:35:36');
INSERT INTO fee_plan_config VALUES('55','2','XII (Science)','Old','7000.00','2025-09-09 18:35:36');
INSERT INTO fee_plan_config VALUES('56','2','XII (Science)','New','7000.00','2025-09-09 18:35:36');
INSERT INTO fee_plan_config VALUES('57','7','LKG','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('58','7','LKG','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('59','7','UKG','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('60','7','UKG','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('61','7','I','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('62','7','I','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('63','7','II','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('64','7','II','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('65','7','III','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('66','7','III','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('67','7','IV','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('68','7','IV','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('69','7','V','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('70','7','V','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('71','7','VI','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('72','7','VI','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('73','7','VII','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('74','7','VII','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('75','7','VIII','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('76','7','VIII','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('77','7','IX','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('78','7','IX','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('79','7','X','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('80','7','X','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('81','7','XI (Science)','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('82','7','XI (Science)','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('83','7','XII (Science)','Old','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('84','7','XII (Science)','New','1500.00','2025-09-09 18:36:07');
INSERT INTO fee_plan_config VALUES('85','1','LKG','Old','1290.00','2025-09-09 18:36:42');
INSERT INTO fee_plan_config VALUES('86','1','LKG','New','1290.00','2025-09-09 18:36:42');
INSERT INTO fee_plan_config VALUES('87','1','UKG','Old','1290.00','2025-09-09 18:36:42');
INSERT INTO fee_plan_config VALUES('88','1','UKG','New','1290.00','2025-09-09 18:36:42');
INSERT INTO fee_plan_config VALUES('89','1','I','Old','1470.00','2025-09-09 18:37:04');
INSERT INTO fee_plan_config VALUES('90','1','I','New','1470.00','2025-09-09 18:37:04');
INSERT INTO fee_plan_config VALUES('91','1','II','Old','1470.00','2025-09-09 18:37:04');
INSERT INTO fee_plan_config VALUES('92','1','II','New','1470.00','2025-09-09 18:37:04');
INSERT INTO fee_plan_config VALUES('93','1','III','Old','1570.00','2025-09-09 18:37:23');
INSERT INTO fee_plan_config VALUES('94','1','III','New','1570.00','2025-09-09 18:37:23');
INSERT INTO fee_plan_config VALUES('95','1','IV','Old','1570.00','2025-09-09 18:37:23');
INSERT INTO fee_plan_config VALUES('96','1','IV','New','1570.00','2025-09-09 18:37:23');
INSERT INTO fee_plan_config VALUES('97','1','V','Old','1690.00','2025-09-09 18:37:38');
INSERT INTO fee_plan_config VALUES('98','1','V','New','1690.00','2025-09-09 18:37:38');
INSERT INTO fee_plan_config VALUES('99','1','VI','Old','1690.00','2025-09-09 18:37:38');
INSERT INTO fee_plan_config VALUES('100','1','VI','New','1690.00','2025-09-09 18:37:38');
INSERT INTO fee_plan_config VALUES('101','1','VII','Old','1790.00','2025-09-09 18:37:53');
INSERT INTO fee_plan_config VALUES('102','1','VII','New','1790.00','2025-09-09 18:37:53');
INSERT INTO fee_plan_config VALUES('103','1','VIII','Old','1790.00','2025-09-09 18:37:53');
INSERT INTO fee_plan_config VALUES('104','1','VIII','New','1790.00','2025-09-09 18:37:53');
INSERT INTO fee_plan_config VALUES('105','1','IX','Old','1990.00','2025-09-09 18:38:06');
INSERT INTO fee_plan_config VALUES('106','1','IX','New','1990.00','2025-09-09 18:38:06');
INSERT INTO fee_plan_config VALUES('107','1','X','Old','1990.00','2025-09-09 18:38:06');
INSERT INTO fee_plan_config VALUES('108','1','X','New','1990.00','2025-09-09 18:38:06');
INSERT INTO fee_plan_config VALUES('109','1','XI (Science)','Old','2290.00','2025-09-09 18:38:25');
INSERT INTO fee_plan_config VALUES('110','1','XI (Science)','New','2290.00','2025-09-09 18:38:25');
INSERT INTO fee_plan_config VALUES('111','1','XII (Science)','Old','2290.00','2025-09-09 18:38:25');
INSERT INTO fee_plan_config VALUES('112','1','XII (Science)','New','2290.00','2025-09-09 18:38:25');
INSERT INTO fee_plan_config VALUES('113','11','LKG','Old','50.00','2025-09-09 18:38:56');
INSERT INTO fee_plan_config VALUES('114','11','LKG','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('115','11','UKG','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('116','11','UKG','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('117','11','I','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('118','11','I','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('119','11','II','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('120','11','II','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('121','11','III','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('122','11','III','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('123','11','IV','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('124','11','IV','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('125','11','V','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('126','11','V','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('127','11','VI','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('128','11','VI','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('129','11','VII','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('130','11','VII','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('131','11','VIII','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('132','11','VIII','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('133','11','IX','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('134','11','IX','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('135','11','X','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('136','11','X','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('137','11','XI (Science)','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('138','11','XI (Science)','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('139','11','XII (Science)','Old','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('140','11','XII (Science)','New','50.00','2025-09-09 18:38:57');
INSERT INTO fee_plan_config VALUES('141','12','VI','Old','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('142','12','VI','New','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('143','12','VII','Old','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('144','12','VII','New','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('145','12','VIII','Old','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('146','12','VIII','New','80.00','2025-09-09 18:39:15');
INSERT INTO fee_plan_config VALUES('147','12','IX','Old','100.00','2025-09-09 18:39:49');
INSERT INTO fee_plan_config VALUES('148','12','IX','New','100.00','2025-09-09 18:39:49');
INSERT INTO fee_plan_config VALUES('149','12','X','Old','100.00','2025-09-09 18:39:49');
INSERT INTO fee_plan_config VALUES('150','12','X','New','100.00','2025-09-09 18:39:49');
INSERT INTO fee_plan_config VALUES('151','12','XI (Science)','Old','200.00','2025-09-09 18:40:03');
INSERT INTO fee_plan_config VALUES('152','12','XI (Science)','New','200.00','2025-09-09 18:40:03');
INSERT INTO fee_plan_config VALUES('153','12','XII (Science)','Old','200.00','2025-09-09 18:40:03');
INSERT INTO fee_plan_config VALUES('154','12','XII (Science)','New','200.00','2025-09-09 18:40:03');
INSERT INTO fee_plan_config VALUES('155','15','LKG','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('156','15','LKG','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('157','15','UKG','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('158','15','UKG','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('159','15','I','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('160','15','I','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('161','15','II','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('162','15','II','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('163','15','III','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('164','15','III','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('165','15','IV','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('166','15','IV','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('167','15','V','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('168','15','V','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('169','15','VI','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('170','15','VI','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('171','15','VII','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('172','15','VII','New','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('173','15','VIII','Old','0.00','2025-09-27 11:39:25');
INSERT INTO fee_plan_config VALUES('174','15','VIII','New','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('175','15','IX','Old','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('176','15','IX','New','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('177','15','X','Old','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('178','15','X','New','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('179','15','XI (Science)','Old','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('180','15','XI (Science)','New','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('181','15','XII (Science)','Old','0.00','2025-09-27 11:39:26');
INSERT INTO fee_plan_config VALUES('182','15','XII (Science)','New','0.00','2025-09-27 11:39:26');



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
  `status` varchar(200) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `fee_details` text NOT NULL,
  `collected_by` varchar(200) NOT NULL,
  `other_charges1` varchar(200) NOT NULL,
  `other_charges` varchar(200) NOT NULL,
  `previous_dues` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO fee_transactions VALUES('1','410','907','VI','','12340.00','12340.00','0.00','','','Apr,May','2025-10-10','TXN20251010084322','Cash','12340','0','','200.00','0.00','','2025-10-10 12:13:22','','admin','','0','0.00');
INSERT INTO fee_transactions VALUES('2','410','907','VI','','1870.00','1870.00','0.00','','','Jun','2025-10-10','TXN20251010084336','Cash','1870','0','','100.00','0.00','','2025-10-10 12:13:36','','admin','','0','0.00');
INSERT INTO fee_transactions VALUES('3','410','907','VI','','1870.00','1870.00','0.00','','','Jul','2025-10-10','TXN20251010084351','Cash','1870','0','','100.00','0.00','','2025-10-10 12:13:51','','admin','','0','0.00');
INSERT INTO fee_transactions VALUES('4','138','906','III','','','','0.00','','','Apr,May','2025-10-11','','','','','','','1000','','2025-10-11 11:23:52','','','','','');
INSERT INTO fee_transactions VALUES('5','138','906','III','0','2750.00','2750.00','0.00','2025-10-11','Amount Paid by Student (Online)','Jun','2025-10-11','6b618859cff482472bb1','Online','0','2750.00','6b618859cff482472bb1','100.00','0','Paid','2025-10-11 08:01:42','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Jun)\\\",\\\"months_applied\\\":\\\"Jun\\\",\\\"amount\\\":1570},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Jun)\\\",\\\"months_applied\\\":\\\"Jun\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('6','138','906','III','','1600.00','1670.00','0.00','','','Jul','2025-10-11','TXN20251011080222','Cash','1600','0','','100.00','70.00','','2025-10-11 11:32:22','','admin','','0','0.00');
INSERT INTO fee_transactions VALUES('7','4','2825','I','0','7250.00','7250.00','0.00','2025-10-31','Amount Paid by Student (Online)','Apr','2025-10-31','092ad05bedebbab7dfb6','Online','0','7250.00','092ad05bedebbab7dfb6','100.00','0','Paid','2025-10-31 09:53:16','\"[{\\\"fee_head\\\":\\\"Admission Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":4100},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('8','4','2825','I','0','1650.00','1650.00','0.00','2025-10-31','Amount Paid by Student (Online)','May','2025-10-31','1e29b7065ef4fb7361ed','Online','0','1650.00','1e29b7065ef4fb7361ed','100.00','0','Paid','2025-10-31 09:55:06','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (May)\\\",\\\"months_applied\\\":\\\"May\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (May)\\\",\\\"months_applied\\\":\\\"May\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('9','4','2825','I','0','1650.00','1650.00','0.00','2025-10-31','Amount Paid by Student (Online)','Jun','2025-10-31','f8caf38bfca9c931acad','Online','0','1650.00','f8caf38bfca9c931acad','100.00','0','Paid','2025-10-31 09:56:27','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Jun)\\\",\\\"months_applied\\\":\\\"Jun\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Jun)\\\",\\\"months_applied\\\":\\\"Jun\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('10','4','2825','I','0','1650.00','1650.00','0.00','2025-10-31','Amount Paid by Student (Online)','Jul','2025-10-31','d24a399c5fdfd1b71111','Online','0','1650.00','d24a399c5fdfd1b71111','100.00','0','Paid','2025-10-31 10:03:43','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Jul)\\\",\\\"months_applied\\\":\\\"Jul\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Jul)\\\",\\\"months_applied\\\":\\\"Jul\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('11','4','2825','I','0','3150.00','3150.00','0.00','2025-11-05','Amount Paid by Student (Online)','Aug','2025-11-05','f8896bd814516796d2a3','Online','0','3150.00','f8896bd814516796d2a3','100.00','0','Paid','2025-11-05 07:26:12','\"[{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('12','4','2825','I','0','1650.00','1650.00','0.00','2025-11-05','Amount Paid by Student (Online)','Sep','2025-11-05','70dc4287e57c7541a0b5','Online','0','1650.00','70dc4287e57c7541a0b5','100.00','0','Paid','2025-11-05 07:32:15','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Sep)\\\",\\\"months_applied\\\":\\\"Sep\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Sep)\\\",\\\"months_applied\\\":\\\"Sep\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('13','4','2825','I','0','1650.00','1650.00','0.00','2025-11-05','Amount Paid by Student (Online)','Oct','2025-11-05','62f23ad96b73446f8a96','Online','0','1650.00','62f23ad96b73446f8a96','100.00','0','Paid','2025-11-05 07:33:50','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Oct)\\\",\\\"months_applied\\\":\\\"Oct\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Oct)\\\",\\\"months_applied\\\":\\\"Oct\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('14','4','2825','I','0','1550.00','1550.00','0.00','2025-11-05','Amount Paid by Student (Online)','Nov','2025-11-05','79ad02f36df3fc281979','Online','0','1550.00','79ad02f36df3fc281979','0.00','0','Paid','2025-11-05 07:35:43','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Nov)\\\",\\\"months_applied\\\":\\\"Nov\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Nov)\\\",\\\"months_applied\\\":\\\"Nov\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('15','4','2825','I','0','3050.00','3050.00','0.00','2025-11-05','Amount Paid by Student (Online)','Dec','2025-11-05','d006a41e3fb66c9d8082','Online','0','3050.00','d006a41e3fb66c9d8082','0.00','0','Paid','2025-11-05 09:09:39','\"[{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Dec)\\\",\\\"months_applied\\\":\\\"Dec\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Dec)\\\",\\\"months_applied\\\":\\\"Dec\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Dec)\\\",\\\"months_applied\\\":\\\"Dec\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('16','4','2825','I','0','1550.00','1550.00','0.00','2025-11-05','Amount Paid by Student (Online)','Jan','2025-11-05','2bab8d234d6272158125','Online','0','1550.00','2bab8d234d6272158125','0.00','0','Paid','2025-11-05 10:12:34','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Jan)\\\",\\\"months_applied\\\":\\\"Jan\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Jan)\\\",\\\"months_applied\\\":\\\"Jan\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('17','4','2825','I','0','1550.00','1550.00','0.00','2025-11-05','Amount Paid by Student (Online)','Feb','2025-11-05','534d07381a04c0cb9628','Online','0','1550.00','534d07381a04c0cb9628','0.00','0','Paid','2025-11-05 11:41:52','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Feb)\\\",\\\"months_applied\\\":\\\"Feb\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Feb)\\\",\\\"months_applied\\\":\\\"Feb\\\",\\\"amount\\\":80}]\"','student','','','');
INSERT INTO fee_transactions VALUES('18','4','2825','I','0','1550.00','1550.00','0.00','2025-11-05','Amount Paid by Student (Online)','Mar','2025-11-05','c072b17bae4d4c11d0f1','Online','0','1550.00','c072b17bae4d4c11d0f1','0.00','0','Paid','2025-11-05 11:46:18','\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Mar)\\\",\\\"months_applied\\\":\\\"Mar\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Mar)\\\",\\\"months_applied\\\":\\\"Mar\\\",\\\"amount\\\":80}]\"','student','','','');



DROP TABLE IF EXISTS `late_fine`;


CREATE TABLE `late_fine` (
  `late_fine_id` int(11) NOT NULL AUTO_INCREMENT,
  `head_name` varchar(200) NOT NULL,
  `fee_value` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`late_fine_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO late_fine VALUES('1','Late Fine','100','2025-10-06 15:37:19');



DROP TABLE IF EXISTS `log_deleted_fee_transactions`;


CREATE TABLE `log_deleted_fee_transactions` (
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO log_deleted_fee_transactions VALUES('1','5','1141','I','0','3220.00','3220.00','0.00','2025-10-06','Amount Paid by Student (Online)','May,Jun','2025-10-06','1314584545fc98a571e6','Online','0','3220.00','1314584545fc98a571e6','0','0','2025-10-09 13:14:55');



DROP TABLE IF EXISTS `master_account_head`;


CREATE TABLE `master_account_head` (
  `account_head_id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(200) NOT NULL,
  `account_head` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`account_head_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_account_head VALUES('1','Payment','Fuels','2025-09-26 18:29:59');
INSERT INTO master_account_head VALUES('4','Receipt','Old Books','2025-09-26 18:56:28');
INSERT INTO master_account_head VALUES('5','Payment','Fuel','2025-10-06 15:48:26');
INSERT INTO master_account_head VALUES('6','Payment','fuel','2025-10-06 15:56:53');



DROP TABLE IF EXISTS `master_admin`;


CREATE TABLE `master_admin` (
  `admin_id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` text DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `ip_address` varchar(200) NOT NULL,
  `mac_address` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_admin VALUES('1','admin','admin','admin','admin','support@i-next.net.in','::1','60-F6-77-E2-5C-51','2025-09-11 16:30:59','2025-12-10 16:30:42');
INSERT INTO master_admin VALUES('2','Subadmin','subadmin','1234','subadmin','support@i-next.net.in','','','2025-09-15 14:25:36','');
INSERT INTO master_admin VALUES('3','user3','user3','123','subadmin','user@gmail.com','::1','3C-33-32-4D-04-00','2025-09-15 14:27:28','');
INSERT INTO master_admin VALUES('6','admin','admin','admin','admin','support@i-next.net.in','','','2025-09-23 15:30:13','');
INSERT INTO master_admin VALUES('9','Urvashi','urvashi','123456','subadmin','urvashi@ids.com','::1','60-F6-77-E2-5C-4D   DeviceTcpip_{48AEA56E-8DF9-4837-8DF3-68E2688992FD}','2025-12-10 12:51:19','');
INSERT INTO master_admin VALUES('10','urvashi','urvashi','123456','subadmin','urvashi@ids.com','223.185.61.86','52:54:00:73:15:e6','2025-12-10 14:22:08','');



DROP TABLE IF EXISTS `master_assignment`;


CREATE TABLE `master_assignment` (
  `assignment_id` int(5) NOT NULL AUTO_INCREMENT,
  `class` varchar(200) NOT NULL,
  `section` varchar(200) NOT NULL,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL,
  `attachement` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` varchar(200) NOT NULL,
  PRIMARY KEY (`assignment_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_assignment VALUES('1','I','','Maths','2025-09-23','MAths Assignment','250923032318_Maths.pdf','2025-09-23 18:53:18','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('2','IV','A','Science','2025-09-24','Science Holiday Homework','250924114649_Science.pdf','2025-09-24 15:16:49','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('3','III','','Social Science','2025-09-24','sOCIAL SCIENCE HOMEWORK','250924120810_Social Science.','2025-09-24 15:38:10','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('5','I','A','Maths','2025-09-24','Maths Assignment','250924030205_Maths.pdf','2025-09-24 18:32:05','sanu','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('6','I','A','Hindi','2025-09-25','Hindi Holiday Homework','250925085409_Hindi.pdf','2025-09-25 12:24:09','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('7','I','A','Hindi','2025-09-25','Hindi Holiday Homework','250925085523_Hindi.pdf','2025-09-25 12:25:23','admin','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('8','I','A','Hindi','2025-09-25','Hindi Holiday Homework','250925085532_Hindi.pdf','2025-09-25 12:25:32','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('9','I','A','Hindi','2025-09-25','Hindi Holiday Homework','250925085638_Hindi.pdf','2025-09-25 12:26:38','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('10','I','A','Hindi','2025-09-25','Hindi Holiday Homework','250925085933_Hindi.pdf','2025-09-25 12:29:33','','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('11','II','A','Science','2025-09-25','Science Homework','250925091041_Science.pdf','2025-09-25 12:40:41','admin','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('12','I','A','maths','2025-09-26','maths ','250926083950_maths.pdf','2025-09-26 12:09:50','admin','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('13','I','A','demo title','2025-10-08','demo description','251008112850_demo title.pdf','2025-10-08 14:58:50','admin','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('15','','','asa','2025-10-08','asa','251008125246_asa.pdf','2025-10-08 16:22:46','sanu','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('16','','','as','2025-10-08','as','251008125602_as.pdf','2025-10-08 16:26:02','sanu','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('17','I','A','awaw','2025-10-08','awaw','251008125751_awaw.pdf','2025-10-08 16:27:51','sanu','0000-00-00 00:00:00','');
INSERT INTO master_assignment VALUES('18','III','A','Demo Title','2025-12-09','Demo Description','251209104149_Demo Title.pdf','2025-12-09 15:11:49','sanu','0000-00-00 00:00:00','');



DROP TABLE IF EXISTS `master_caste`;


CREATE TABLE `master_caste` (
  `caste_id` int(5) NOT NULL AUTO_INCREMENT,
  `caste` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`caste_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_caste VALUES('1','Lohara','2025-08-05 16:38:44','0000-00-00 00:00:00');



DROP TABLE IF EXISTS `master_category`;


CREATE TABLE `master_category` (
  `category_id` int(5) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_category VALUES('8','Old','2025-08-16 17:46:15','0000-00-00 00:00:00');
INSERT INTO master_category VALUES('9','New','2025-08-16 17:46:19','0000-00-00 00:00:00');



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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_class VALUES('1','LKG','','','','2025-09-09 18:28:55','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('2','UKG','','','','2025-09-09 18:29:01','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('3','I','','','','2025-09-09 18:29:07','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('4','II','','','','2025-09-09 18:29:11','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('5','III','','','','2025-09-09 18:29:17','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('6','IV','','','','2025-09-09 18:29:22','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('7','V','','','','2025-09-09 18:29:28','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('8','VI','','','','2025-09-09 18:29:31','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('9','VII','','','','2025-09-09 18:29:36','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('10','VIII','','','','2025-09-09 18:29:45','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('11','IX','','','','2025-09-09 18:29:50','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('12','X','','','','2025-09-09 18:29:54','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('13','XI (Science)','','','','2025-09-09 18:29:58','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('14','XII (Science)','','','','2025-09-09 18:30:14','0000-00-00 00:00:00');
INSERT INTO master_class VALUES('15','','','','','2025-09-12 15:41:08','');
INSERT INTO master_class VALUES('16','','','','','2025-09-12 15:41:58','');
INSERT INTO master_class VALUES('17','','','','','2025-09-24 13:39:49','');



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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_company_info VALUES('1','Sanskar Gyanpeeth','Peeyush Vihar , Harina , Nawadih , PO - Nawagarh','India','Jharkhand','Dhanbad','828306','','','08434767788','','sgpmukesh@gmail.com','https://sanskargyanpeeth.in/','2025-26','2025-04-01','2026-03-31','Sanskar Gyanpeethssz.png','2025-08-30 14:36:59','2025-09-24 01:27:05');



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

INSERT INTO master_enquiry_details VALUES('3','2025-10-18','Social Media','S','FASSDF','','0000-00-00','','','','','','','','','','','','','','','','','','','','','','','','','','0000-00-00','','2025-10-09 11:56:30','');



DROP TABLE IF EXISTS `master_family`;


CREATE TABLE `master_family` (
  `family_id` int(5) NOT NULL AUTO_INCREMENT,
  `family_name` varchar(100) NOT NULL,
  `remarks` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`family_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_fee_head_group VALUES('1','Tuition Fee','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-05 15:53:21','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('2','Annual Fee','General','Annual','Admission Fees','Apr','2025-08-05 15:53:43','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('4','Transport Fee','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-14 14:33:51','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('5','Late Fine','General','Monthly','Admission Fees','Jan,Feb,Mar,Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec','2025-08-14 14:33:51','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('7','Exam Fee','General','Quarterly','Admission Fees','Apr,Aug,Dec','2025-08-14 09:39:38','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('8','Admission Fee','General','Annual','Admission Fees','Apr','2025-08-16 12:29:32','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('12','Practical Charge','General','Monthly','Admission Fees','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar','2025-09-09 18:32:12','0000-00-00 00:00:00');
INSERT INTO master_fee_head_group VALUES('13','Sports Fee','General','','','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar','2025-09-11 17:23:28','');
INSERT INTO master_fee_head_group VALUES('14','Sc Fee','General','','','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar','2025-09-24 10:50:08','');



DROP TABLE IF EXISTS `master_house`;


CREATE TABLE `master_house` (
  `house_id` int(5) NOT NULL AUTO_INCREMENT,
  `house` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`house_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_house VALUES('1','Shivaji','2025-09-24 13:41:04','');
INSERT INTO master_house VALUES('3','Tilak','2025-10-06 18:18:24','');
INSERT INTO master_house VALUES('4','Maharana Pratap','2025-10-06 18:19:05','2025-10-06 02:52:37');



DROP TABLE IF EXISTS `master_notice`;


CREATE TABLE `master_notice` (
  `notice_id` int(5) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL,
  `attachement` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`notice_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_notice VALUES('1','I Love My India','2025-09-11','I Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My IndiaI Love My India','250911031956_I Love My India.','2025-09-11 18:49:56','0000-00-00 00:00:00');
INSERT INTO master_notice VALUES('3','Hello world','2025-09-15','description','250915090959_Hello world.pdf','2025-09-15 12:39:59','2025-09-15 02:22:31');
INSERT INTO master_notice VALUES('4','Hello World2','2025-09-15','Description','250915091105_Hello World.pdf','2025-09-15 12:41:05','0000-00-00 00:00:00');



DROP TABLE IF EXISTS `master_payee_payment`;


CREATE TABLE `master_payee_payment` (
  `payee_id` int(11) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `master_payee_voucher`;


CREATE TABLE `master_payee_voucher` (
  `payee_id` int(11) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `master_payu_details`;


CREATE TABLE `master_payu_details` (
  `payu_id` int(5) NOT NULL AUTO_INCREMENT,
  `merchant_key` varchar(255) NOT NULL,
  `salt` varchar(255) NOT NULL,
  `payu_base_url` varchar(255) NOT NULL,
  `payu_success_url` varchar(255) NOT NULL,
  `payu_failure_url` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payu_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_payu_details VALUES('1','4QjzhU','zsoj0ekOOvO1FBlak1jlRRKj7EY2A5Wx','https://test.payu.in','http://localhost/digi_school/student/payu_success.php','http://localhost/digi_school/student/payu_failure.php','2025-09-19 12:02:09');



DROP TABLE IF EXISTS `master_printer`;


CREATE TABLE `master_printer` (
  `printer_id` int(5) NOT NULL AUTO_INCREMENT,
  `paper_size` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `reason` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`printer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_printer VALUES('1','A4','receipt_A4.php','Inactive','fee receipt','2025-09-13 14:28:46');
INSERT INTO master_printer VALUES('3','A5','receipt_A5.php','Inactive','','2025-09-13 14:54:55');
INSERT INTO master_printer VALUES('4','A4','receipt.php','Active','','2025-09-15 17:59:04');



DROP TABLE IF EXISTS `master_section`;


CREATE TABLE `master_section` (
  `section_id` int(5) NOT NULL AUTO_INCREMENT,
  `section` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`section_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_section VALUES('1','A','2025-09-24 16:39:57','');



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
  `dob_words` varchar(200) NOT NULL,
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
  `route_id` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `session` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=571 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_student_details VALUES('1','2733','KIYARA AGARWAL','NURSERY','A','1','1','','','','','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','support@i-next.net.in','','','Female','SUMIT AGARWAL','8789861893','','BUSINNES ','','EKTA AGARWAL','','','','','','251209015304_KIYARA AGARWAL.jpg','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','12345678','2025-26','2025-10-16 15:55:50','2025-12-09 04:33:29');
INSERT INTO master_student_details VALUES('2','2738','ANJALI KUMARI','NURSERY','A','2','1','','N.A.','Old','N.A.','DURGA PARA , 169/EF , GOMOH , ','Jharkhand','Dhanbad','','','','','','Female','KRISHNA GOPE','9661170109','','SERVICE','','RINKI KUMARI','6204696198','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('3','2824','MD ADIL REJA','L.K.G','A','','1','','OBC','New','N.A.','Q.NO- 569 A, TRS COLONY, GOMOH , DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2018-08-03','','Male','MD MUSTAKIM','8409309977','','RLY SERVICE','','FATMA KHATOON','7209242899','','HOUSE WIFE','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('4','2825','ARYAN KUMAR','I','A','','1','','OBC','New','N.A.','Q.NO- 142/IJ, DURGA PARA, GOMOH , DHANBAD','','GOMOH','','7491890559','','2019-04-11','','Male','MADHAV KUMAR','7491890559','','RLY SERVICE','','ARTI KUMARI','7992311717','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('5','2744','MANVEER SINGH CHAWLA','NURSERY','A','3','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','GURPREET SINGH','9546916547','','BUSINNES ','','MANPREET KAUR','7903257194','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('6','2752','SHIVANSH KUMAR','NURSERY','A','4','1','','N.A.','Old','N.A.','Q.NO- 429/DEF , SAHEB COLONY , GOMOH ','Jharkhand','Dhanbad','','','','1970-01-01','','Male','RAJEEV KUMAR','8757656998','','SERVICE','','SONY KUMARI','8709345972','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('7','2759','REHAN MARDI','NURSERY','A','5','1','','N.A.','Old','N.A.',' Q.NO- 568/B ,NEW TRS COLONY , NEAR GAYTRI MANDIR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','SHANKAR MARDI','8789666900','','SERVICE','','SAVITRI MARDI','7367888144','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('8','2766','HARSHIT KR. BARANWAL','NURSERY','A','6','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH ','Jharkhand','Dhanbad','','','','','','Male','MOHIT KUMAR BARANWAL','7667024249','','BUSINNES ','','PRIYANKA BHARTI','8709126042','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('9','2785','AANSHIKA KUMARI','NURSERY','A','7','1','','N.A.','Old','N.A.','LALUDIH, GOMOH , HARIHARPUR','Jharkhand','Dhanbad','','','','','','Female','BABLU GIRI','8235319856','','','','SEEMA KUMARI','9334931694','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('10','2786','AYAANSH KUMAR','NURSERY','A','8','1','','N.A.','Old','N.A.','LALUDIH , GOMOH, HARIHARPUR','Jharkhand','Dhanbad','','','','','','Female','BABLU GIRI','8235319856','','','','SEEMA KUMARI','9334931694','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('11','2792','DIVYANSH RAJ','NURSERY','A','9','1','','N.A.','Old','N.A.','SUBHASH NAGAR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJPAL KUMAR','7250501851','','SERVICE','','RAJLAKSHMI','8709559633','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('12','2805','YUVRAJ MANDAL','NURSERY','A','10','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','YOGESHWAR KUMAR MANDAL','8340285001','','SERVICE','','RESHMA KUMARI','7549002406','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('13','2806','ARTI KUMARI','NURSERY','A','11','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PINTU SAW','7061240133','','SERVICE','','VANDANA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('14','2807','AYANSH KUMAR','NURSERY','A','12','1','','N.A.','Old','N.A.','LOCO BAZAR KHESMI, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MUKESH KUMAR','7004163186','','SERVICE','','SUMAN KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('15','2808','VEDICK YADAV','NURSERY','A','13','1','','N.A.','Old','N.A.','Q.NO- 112/A , LOCO COLONY, GOMOH ','Jharkhand','Dhanbad','','','','','','Male','VIJAY KUMAR YADAV','8709163973','','SERVICE','','MAMATA YADAV','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('16','2812','MD. EZAAN QURESHI','NURSERY','A','92','1','','N.A.','Old','N.A.','RAJA BAGAN , LALUDIH , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. SHAHID QURESHI','8271437875','','BUSINNES ','','SHABNAM KHATOON','8298030511','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('17','2815','MD. JAYAN QAMER','NURSERY','A','14','1','','N.A.','Old','N.A.','ABDULLAH COLONY, LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','LATE - MD JAWED QAMER','','','','','NASREEN PARWEEN','7903438130','','SERVICE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('18','2817','REYANSH DAKSH PRASAD','NURSERY','A','15','1','','N.A.','Old','N.A.','PURANA BAZAR, HAZI MOHALLA, GOMOH','Jharkhand','Dhanbad','','','','','','Male','ARUN PRASAD','8797930313','','','','SUNITA MAHATO','7061151145','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('19','2818','AVIRAJ YADAV','NURSERY','A','88','1','','N.A.','Old','N.A.','Q.NO- 581/EF, FILTER HOUSE , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MAHENDRA KUMAR YADAV','7780277812','','SERVICE','','PRIYANKA KUMARI','6302548146','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('20','2820','SNAYA SHREE','NURSERY','A','89','1','','N.A.','Old','N.A.','Q.NO- 579/CD, SOUTH COLONY , ST.NO- 05, GOMOH','Jharkhand','Dhanbad','','','','','','Female','SUMIT KUMAR SUMAN','7631833528','','SERVICE','','KOMAL KUMARI','8539060448','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('21','2821','ANIK NAYAK','NURSERY','A','90','1','','N.A.','Old','N.A.','PURANA BAZAR, SAHU MUHALLA , GOMOH ','Jharkhand','Dhanbad','','','','','','Male','DALCHAND NAYAK','7004424665','','','','DIPTY SAHU','6205121722','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('22','2822','SANEESH SION KUMAR','NURSERY','A','91','1','','N.A.','Old','N.A.','Q.NO-86/EF , SAHEB COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SANDIP KUMAR','7004723630','','','','KATSIYA NAYAK','6200910331','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('23','2564','ZAIN AKHTAR','L.K.G','A','25','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. UMAR','9334260090','','BUSINNES ','','SHANAZ BANO','7004223410','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('24','2612','ABHIJEET SINGH','L.K.G','A','70','1','','N.A.','Old','N.A.','Q.NO - 50/ H , SICKLINE,  gomoh dhanbad  jharkhand','Jharkhand','Dhanbad','','','','','','Male','DIWAKAR KUMAR','9473985116','','SERVICE','','NITU KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('25','2722','AARVI  ARYA','L.K.G','A','69','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH, HARIHARPUR','Jharkhand','Dhanbad','','','','','','Female','JITENDRA PRASAD MODI','7903310512','','','','NILAM DEVI','6200203337','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('26','2725','ADITYA KUMAR SAW','L.K.G','A','1','1','','N.A.','Old','N.A.','RAJA BAGAN, LALUDIH , NEAR KALI MANDIR , GOMOH , ','Jharkhand','Dhanbad','','','','','','Male','JIWAN KUMAR SAW','8709466419','','SERVICE','','JYOTI DEVI','6202454330','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('27','2726','AAHIL RAZA','L.K.G','A','2','1','','N.A.','Old','N.A.','MOHANPUR, TANTRI , TOPCHANCHI , TANTRI','Jharkhand','Dhanbad','','','','','','Male','MD. SHAMIM ANSARI','8210007859','','SERVICE','','SHAHNAZ KHATOON','9234270084','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('28','2728','NIRAJ MAHTO','L.K.G','A','3','1','','N.A.','Old','N.A.','HAZI MOHALLA , PURANA BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','DINESH MAHTO','8294709342','','BUSINNES ','','PUJA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('29','2731','REYANSH RANJAN','L.K.G','A','4','1','','N.A.','Old','N.A.','Q.NO - 63/BC , LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAHUL RANJAN','8788069755','','SERVICE','','REENA KUMARI','9835260307','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('30','2735','SARFARAZ AHMAD','L.K.G','A','1','1','','N.A.','Old','N.A.','Q.NO - 176/EF , LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','APHAJ AHAMAD','7781014799','','SERVICE','','RAQUIBA KHATOON','9006256025','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('31','2737','AYUSHI KUMARI','L.K.G','A','5','1','','N.A.','Old','N.A.','HATIYA TAND MORE, LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','CHANDAN PANDIT','9934138838','','','','MONIKA KUMARI','8252084803','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('32','2740','RITIKA KUMARI','L.K.G','A','6','1','','N.A.','Old','N.A.','SICKLINE, BISHUNPUR , Q.NO- 441/D , NEAR HANUMAN MANDIR','Jharkhand','Dhanbad','','','','','','Female','ANIL KUMAR SHARMA','7779979306','','SERVICE','','SHWETA KUMARI','8102929632','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('33','2743','ARPAN MANDAL','L.K.G','A','7','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','NAUTAM MANDAL','7352301033','','','','SUNITA DEVI','9304469973','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('34','2751','AAROHI KUSHWAHA','L.K.G','A','8','1','','N.A.','Old','N.A.','BISHUNPUR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','RAMESH KR. PRASAD','7992236427','','BUSINNES ','','KAVITA DEVI','7992477830','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('35','2754','ANAYA GUPTA','NURSERY','A','71','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Female','MANOJ KUMAR GUPTA','6205525984','','BUSINNES ','','NUTAN GUPTA','9304889023','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('36','2755','VAISHNAVI','L.K.G','A','72','1','','N.A.','Old','N.A.','AT - HATIA TAND , GOMOH','Jharkhand','Dhanbad','','','','','','Female','BINOD KUMAR','8210140472','','','','KUSUM KUMARI','6209906472','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('37','2756','YASH KUMAR','L.K.G','A','73','1','','N.A.','Old','N.A.','Q.NO- 45 AB , KALI PADA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SURESH KUMAR','6203949773','','SERVICE','','DOLI DEVI','6203949773','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('38','2758','ARYA RAJ ','U.K.G','A','74','1','','N.A.','Old','N.A.','KHARIYO , GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Female','JAY PRAKASH','9570187231','','','','DOLLY KUMARI','6202416140','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('39','2760','SHAHID KHAN','U.K.G','A','75','1','','N.A.','Old','N.A.','MANSURI MOHALLA , GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Male','SAMIM KHAN','9931139755','','','','HAZARA KHATUN','9693079926','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('40','2763','ABHINANDAN KR. RAI','L.K.G','A','76','1','','N.A.','Old','N.A.','BLOCK - C , Q.NO- C/4 , NEW STATION COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAJENDRA KR. RAI','7371907789','','SERVICE','','REKHA KUMARI','7542035549','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('41','2765','NITYA KUMARI','L.K.G','A','77','1','','N.A.','Old','N.A.','Q.NO- 176 /CD , LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Female','AMIT KUMAR','6205301762','','SERVICE','','SUNITA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('42','2769','UTKARSH ANAND','L.K.G','A','78','1','','N.A.','Old','N.A.','Q.NO- 39/AB , KALIPADA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','ABDHESH KUMAR','9199036734','','SERVICE','','AYUSHI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('43','2777','SHRUTI KUMARI','L.K.G','A','80','1','','N.A.','Old','N.A.','ELECTRIC LOCO SHED, GOMOH','Jharkhand','Dhanbad','','','','','','Female','LATE- MUKESH RAJHANS','7903192136','','','','NEHA KUMARI','7857971235','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('44','2781','SMRITI GOSWAMI','L.K.G','A','79','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','SHANKAR GOSWAMI','9693309993','','','','ANJALI GOSWAMI','8709388984','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('45','2793','ANURAG MAHTO','L.K.G','A','81','1','','N.A.','Old','N.A.','MATHADIH , P.O - RAMAKUNDA , P.S - TOPCHACHI','Jharkhand','Dhanbad','','','','','','Male','RAJU KUMAR MAHTO','7654383950','','SERVICE','','BABITA DEVI','6207711337','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('46','2794','SHIVANI KUMARI','U.K.G','A','82','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR GURUDWARA , GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Female','SANJEEV THAKUR','9931188369','','BUSINNES ','','ASHA DEVI','6206805406','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('47','2796','KUMAR SAMARTH','L.K.G','A','83','1','','N.A.','Old','N.A.','LOCO COLONY GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','2018-05-20','','Male','ATIT KUMAR','7739340033','','','','ANURADHA KUMARI','9709913183','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('48','2801','KARAN KUMAR PRASAD','L.K.G','A','84','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH , HARIHARPUR GOMOH','Jharkhand','Dhanbad','','','','','','Male','SANDEEP KUMAR PRASAD','9060832660','','','','MAMTA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('49','2802','ABHAY JAKHAR','L.K.G','A','85','1','','N.A.','Old','N.A.','NEAR SHIV MANDIR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SURESH','6202916647','','','','RAMITA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('50','2810','ARPITA KUMARI','L.K.G','A','86','1','','N.A.','Old','N.A.','Q.NO- 100/K , LOCO COLONY , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','CHANDAN KUMAR','9122101528','','SERVICE','','RESHMI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('51','2816','VAIBHAV SINGH','L.K.G','A','88','1','','N.A.','Old','N.A.','LOCO BAZAR, NEAR ELECTRIC OFFICE, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MUKESH KR. SINGH','6204188847','','BUSINNES ','','PRIYANKA SINGH','','','HOUSEWIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('52','2819','DIVYA KUMARI','L.K.G','A','89','1','','N.A.','Old','N.A.','Q.NO- 64/EF, LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Female','ABHAY KUMAR','9934115884','','BUSINNES ','','PUJA KUMARI','7644894900','','BUSINNES ','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('53','2465','GANGA KUMARI ','U.K.G','A','71','1','','N.A.','Old','N.A.','Q.NO. 190/CD DURGAAPADA, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','GANDHI MURMU','6304886405','','SERVICE','','SUMAN KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('54','2482','HARSARAN KOUR','U.K.G','A','0','1','','N.A.','Old','N.A.','RELINCE TOWER ROAD,PURANA BAZAR, NEAR HANUMAN MANDIR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PRITAM SINGH','9386322220','','BUSINNES ','','JYOTI KAUR','9608554060','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('55','2511','RISHAV RAJ','U.K.G','A','12','1','','N.A.','Old','N.A.','DURGA PARA , Q.NO - 115/CD , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AWENDRA KUMAR','8709702386','','SERVICE','','PUNAM KUMARI','8434772824','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('56','2519','AYAIN RAI','U.K.G','A','16','1','','N.A.','Old','N.A.','HATIYA TAND , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','NAND LAL','9724064433','','BUSINNES ','','PUTUL RAI','8002303117','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('57','2523','NITYA KUMARI','U.K.G','A','17','1','','N.A.','Old','N.A.','LALUDIH , RAJABAGAN , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PURUSHOTTOM KUMAR','9934112055','','SERVICE','','SONI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('58','2569','SHREYA TUDU','U.K.G','A','27','1','','N.A.','Old','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','JITENDAR TUDU','8409142691','','SERVICE','','SANJU DEVI','7903003320','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('59','2585','KARTIK GAUTAM','U.K.G','A','32','1','','N.A.','Old','N.A.','Q.NO - 142 CD DURGA PADA , NEAR DURGA MANDAP, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MRITUNJAY KUMAR','9006492013','','SERVICE','','NITA KUMARI','9693363775','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('60','2593','SRISHTI KUMARI','U.K.G','N.A.','0','1','','N.A.','Old','N.A.','Q,NO - 390/GH , STREET NO - 4 , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AMIT KUMAR','6202392324','','SERVICE','','SARITA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('61','2596','PRITHAVI RAJ KUMAR','U.K.G','A','38','1','','N.A.','Old','N.A.','Q.NO- 533/B, RMS COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','GAUTAM KR. YADAV','7739456513','','','','KAVITA KUMARI','9142012623','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('62','2610','RUHI MANDAL','U.K.G','A','43','1','','N.A.','Old','N.A.','Q,NO- B21/CD , B.TYPE GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','GATISH MANDAL','9572376966','','','','RUMA KUMARI','6204548549','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('63','2682','VAIBHAV SINGH','U.K.G','A','53','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DR. RAJEEV KR. RANJAN','9835632783','','','','SARITA SINGH','8210062226','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('64','2684','HARSHVARDHAN','U.K.G','A','54','1','','N.A.','Old','N.A.','HATIYA TAND, LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAMASHISH RAM','8102928771','','SERVICE','','TRIPTY KUMARI','9102484563','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('65','2691','DISHA KUMARI','U.K.G','A','56','1','','N.A.','Old','N.A.','Q.NO - 142/GH , DURGA PADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SUDARSHAN PRASAD','7979857044','','SERVICE','','PRITI KUMARI','7781014993','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('66','2709','SHREYA KUMARI','U.K.G','A','62','1','','N.A.','Old','N.A.','KHESHMI , NEAR VIVEK GROCERY SOAP , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAVINDRA KR. MANDAL','6203488817','','SERVICE','','JABA MANDAL','8051168624','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('67','2715','DEEPIKA','U.K.G','A','66','1','','N.A.','Old','N.A.','Q.NO - 61/T , RLY LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Female','RAMESH KUMAR','6201149460','','','','RUBY KUMARI','9508884542','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('68','2717','AARADHYA MANDAL','U.K.G','A','67','1','','N.A.','Old','N.A.','KHESMI , BEHIND PNM INTER COLLEGE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MUKESH KR. MANDAL','8434869002','','','','BUBUL KUMARI','9142966009','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('69','2721','AMAAN KHAN','U.K.G','A','68','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','IMRAN KHAN','9832587329','','','','AFSHANA KHATUN','8434986500','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('70','2764','ISHAN SINHA','U.K.G','A','69','1','','N.A.','Old','N.A.','PURANA BAZAR , STREET - 2 , HAZI MOHALLA , NEAR TRANSFORMER , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAKESH KUMAR','9533731433','','SERVICE','','POONAM KUMARI','7903451352','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('71','2782','MANSHA GOPE','U.K.G','A','72','1','','N.A.','Old','N.A.','RAJA BAGAN, NEAR RAINBOW, ICE FACTORY, GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANJEET KUMAR','8873929058','','SERVICE','','SHARDA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('72','2783','SAKSHI KUMARI','U.K.G','A','73','1','','N.A.','Old','N.A.','AADARSH NAGAR , I.T.I COLLAGE, GUNGHASA , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SHAILESH KUMAR','8102928519','','SERVICE','','KAJAL KUMARI','9852606080','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('73','2784','SRISHTI KUMARI','U.K.G','A','74','1','','N.A.','Old','N.A.','JUGLE KOTHI , BISHUPUR , NEAR VETENERY HOSPITAL , GOMOH','Jharkhand','Dhanbad','','','','','','Female','NARESH KR. RAJAK','8340273679','','SERVICE','','PEERA KUMARI','9234444459','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('74','2797','SHANVI KUMARI','U.K.G','A','76','1','','N.A.','Old','N.A.','RAJA BAGAN , NEAR AZAD HIGH SCHOOL , GOMOH','Jharkhand','Dhanbad','','','','','','Female','DEEPAK KUMAR','7903892612','','','','RINKU DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('75','2809','TRISHA SHREE','L.K.G','A','77','1','','N.A.','Old','N.A.','185- AB , DURGAPARA, GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Female','GOPAL KUMAR','7488528073','','SERVICE','','NEHA KUMARI','8419006296','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('76','2811',' VEDANT RAJ','U.K.G','A','78','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , JHARKHAND','Jharkhand','Dhanbad','','','','','','Male','DILIP KUMAR','9113787078','','SERVICE','','NIRALA KUMARI','8102929184','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('77','2813','DIYA KUMARI','U.K.G','A','79','1','','N.A.','Old','N.A.','VILL+P.O - GUNGHASHA , P.S - HARIHARPUR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KUMAR MANDAL','8862969074','','','','LATE- PUTUL DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('78','2466','RANI KUMARI','I','A','0','1','','N.A.','Old','N.A.','Q.NO. 45/C, KALIPARA, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAJENDRA PRASAD','9110984956','','','','ASHA KUMARI','7858993143','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('79','2467','UTTAM KUMAR GOPE','I','A','2','1','','N.A.','Old','N.A.','Q.NO. 169/EF, DURGAPARA, GOMOH, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','KRISHNA GOPE','9661170109','','SERVICE','','RINKI KUMARI','6204696198','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('80','2475','AARADHYA SINGH','I','A','3','1','','N.A.','Old','N.A.','SAI ITI COLLEGE, AZAD NAGAR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DILEEP KUMAR','8539988764','','BUSINNES ','','ANNU KUMARI','9334340864','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('81','2486','VISHNU KUMAR','I','A','4','1','','N.A.','Old','N.A.','HARIZON MOHALLA , NEAR RELIENCE TOWER, PURANA BAZAR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MUKESH SHARMA','8210419060','','BUSINNES ','','LAXMI DEVI','8709691383','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('82','2496','RAJNANDANI','I','A','5','1','','N.A.','Old','N.A.','SUBHASH NAGAR, GOMOH, NEAR- JAGDHATRI MANDIR, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAJPAL KUMAR','7250501851','','SERVICE','','RAJLAKSHMI','8709559633','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('83','2499','WANSH BASFOR','I','A','6','1','','N.A.','Old','N.A.','HATIA TAND, NEAR HILL VIEW SCHOOL, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SURAJ KUMAR','8102348017','','BUSINNES ','','NEHA BASFOR ','7004225583','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('84','2502','RUDRA PRATAP','I','A','0','1','','N.A.','Old','N.A.','KHESHMI , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','NAWAL KISHORE PASWAN ','7019545038','','SERVICE','','ASHA KUMARI','9113404470','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('85','2503','KUMARI NANDINI','I','A','0','1','','N.A.','Old','N.A.','KHESHMI , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','KAMLESH PASWAN','8420372510','','SERVICE','','KUMARI MADHUMITA','7019545038','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('86','2504','SHALVI KUMARI','I','A','0','1','','N.A.','Old','N.A.','Q.NO- 116/I DURGA PARA , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANJAY KR. BHARTI','8102975509','','SERVICE','','RANJU KUMARI','9771015446','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('87','2505','MD. HAMMAD','I','A','8','1','','N.A.','Old','N.A.','DR. ABDULLAH COLONY HATA , LOCO BAZAR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. RIZWAN ALAM','7979913532','','SERVICE','','NOORIN NAZIA','8825113001','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('88','2506','KUMARI RIDDHIMA','I','A','9','1','','N.A.','Old','N.A.','KALI PARA Q.NO. - 54/C , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PRAFUL KUMAR','7903088287','','','','RUPA KUMARI','8292009410','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('89','2507','VINAYAK RAJ','I','A','10','1','','N.A.','Old','N.A.','AADARSH COLONY , NEAR SAI - TEC ITI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','CHANDAN KUMAR','9905577354','','','','MINI KUMARI SINGH','9113755968','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('90','2512','ABU HAMZA','I','A','13','1','','N.A.','Old','N.A.','LALUDIH , NEW COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SARWAR ALAM','7667978203','','','','GAJALA KHATUN','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('91','2513','SANVI KUMARI','I','A','14','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ARVIND KUMAR MANDAL','9798231194','','BUSINNES ','','RINKU KUMARI MANDAL','9798231195','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('92','2526','EKANSH SHARMA','I','A','18','1','','N.A.','Old','N.A.','NAYA BAZAR, NEAR KALI MANDIR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','CHANDAN SHARMA','9804067371','','SERVICE','','ANURADHA SHARMA','8240279387','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('93','2529','MD. ARHAM RAZA','I','A','15','1','','N.A.','Old','N.A.','QURASHI MOHLLAH , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. WASIM QURAISHI','8539986853','','BUSINNES ','','SANOBAR NASRIN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('94','2531','AKSHITA KUMARI','I','A','30','1','','N.A.','Old','N.A.','BISHUNPUR, SICKLINE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAKESH PRASAD SHARMA','6204320188','','BUSINNES ','','RANU DEVI','8709071868','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('95','2532','AKARSH KUMAR','I','A','29','1','','N.A.','Old','N.A.','BISHUNPUR , SICKLINE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAKESH PRASAD SHARMA','6204320188','','BUSINNES ','','RANU DEVI','8709071868','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('96','2535','SHRUTI MANDAL','I','A','19','1','','N.A.','Old','N.A.','VILL - GUNGHASA , P.S - HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ANAND MANDAL','9334853237','','','','RITA DEVI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('97','2537','SUFIYAN ANSARI','I','A','18','1','','N.A.','Old','N.A.','LOCO BAZAR, MASJID GALI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SADDAM ANSARI','8210410130','','','','SABNAM NISHA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('98','2544','PRIYANSHI KUMARI','I','A','21','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANDEEP PRASAD','6201756282','','','','MAMTA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('99','2553','VANYA BARNWAL','I','A','23','1','','N.A.','Old','N.A.','AZAD NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SANDEEP KUMAR','9031405580','','BUSINNES ','','PAMMI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('100','2560','AYANSH VERMA','I','A','23','1','','N.A.','Old','N.A.','CHIRUTAND , BISHUNPUR ,HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MANOJ VERMA','9934135103','','','','SONI VERMA','6207783791','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('101','2561','SHRISTI RANI','I','A','24','1','','N.A.','Old','N.A.','AZAD NAGAR GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PANKAJ KR. BARNWAL','9572659791','','','','SONY BBARNWAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('102','2565','ARYAN MANDAL','I','A','26','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','NAUTAM MANDAL','9304469973','','','','SUNITA KUMARI','7352301033','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:50','');
INSERT INTO master_student_details VALUES('103','2583','YUVRAJ KUMAR','I','A','31','1','','N.A.','Old','N.A.','Q.NO - 48/B , SICKLINE COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MADAN KUMAR ','8677916815','','SERVICE','','PRITI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('104','2587','AVNI P LAXMI','I','A','33','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR GURUDWARA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PRAVEEN KUMAR','7209741233','','SERVICE','','KUMARI KIRAN YADAV','9661739041','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('105','2589','PARIVESH RAJ','I','A','34','1','','N.A.','Old','N.A.','LOCO BAZAR KHESMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJESH KUMAR GUPTA','9430730600','','BUSINNES ','','PRITI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('106','2590','SHRISTI RANI','U.K.G','A','35','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Female','RAJESH KUMAR GUPTA','9430730600','','','','PRITI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('107','2594','AMAYRA','I','A','74','1','','N.A.','Old','N.A.','PURANA BAZAR , HAJI MOHALLA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAKESH KUMAR','9771445291','','SERVICE','','PURNIMA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('108','2597','ALOK KUMAR','I','A','39','1','','N.A.','Old','N.A.','Q.NO - 100/0 , LOCO COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','NANDELAL KUMAR','9934808795','','SERVICE','','RUBI DEVI','8102233773','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('109','2598','MISA BHARTI','I','A','40','1','','N.A.','Old','N.A.','Q.NO - 100 / O , LOCO COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MANOJ KUMAR','9934808795','','','','MUNNI DEVI','8102233773','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('110','2611','SUKHDEV MANDAL','I','A','44','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','CHANDI KR. MANDAL','9939320361','','','','LAXMI DEVI','9771194408','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('111','2620','AAYAN RAJ','I','A','47','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SANDIP KUMAR','8789778114','','','','BABY KUMARI','6202951507','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('112','2623','ANUJ KUMAR','I','A','48','1','','N.A.','Old','N.A.','AZAD NAGAR , GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PARMOD KR. BARNWAL','9931543501','','BUSINNES ','','RUPA DEVI','6203458540','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('113','2636','AYUSH MANDAL','I','A','49','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','THAKUR MANDAL','9334229102','','','','KAVITA DEVI','9304721519','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('114','2648','JANNVI','I','A','50','1','','N.A.','Old','N.A.','Q.NO - A/13 CD , SICKLINE COLONY , BISHUNPUR GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ROHIT KUMAR','8271581833','','BUSINNES ','','CHANDA KUMARI','7004246993','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('115','2675','MD. FAIZAL','I','A','52','1','','N.A.','Old','N.A.','HATIA TAND , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHIEKH SABRAY ALAM','8005639289','','','','ZEENAT PARWEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('116','2690','SAANVI KUMARI','I','A','55','1','','N.A.','Old','N.A.','RAJA BAGAN , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SATYENDRA KUMAR','6299248383','','','','HEMLATA KUMARI','7903767753','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('117','2703','SUFI PARWEEN','I','A','59','1','','N.A.','Old','N.A.','MOHANPUR , TANTRI , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MD. ATTABUDDIN ANSARI','6200347269','','SERVICE','','MAJIDA KHATOON','9931670782','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('118','2704','RADESH KUMAR','I','A','60','1','','N.A.','Old','N.A.','Q.NO- 17/B/GH , B.TYPE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AJAY KR. YADAV','9470575240','','SERVICE','','AMRITA DEVI','8252307607','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('119','2708','RUDRA ABHISHEK SHARMA','I','A','61','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KR. NIRALA','7209375671','','','','AMRITA RANJAN','6364879148','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('120','2711','AYUSH KUMAR','I','A','63','1','','N.A.','Old','N.A.','Q.NO- 112/H , M.TYPE ,  LOCO COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MUKESH KUMAR','9060832540','','SERVICE','','DHARMASHILA KUMARI','7667867142','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('121','2712','RUDRA KUMAR','I','A','64','1','','N.A.','Old','N.A.','HATIA TAND , NEAR HANUMAN MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ROHIT KUMAR','7667460969','','SERVICE','','JULLY DEVI','9303063379','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('122','2723','AAYANSH AKSHAT','I','A','70','1','','N.A.','Old','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DR. RAJENDRA PRASAD MODI','9934806157','','SERVICE','','PUSPA KUMARI','7070043207','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('123','2724','AKRITI MANDAL','II','A','71','1','','N.A.','New','N.A.','VILL+P.O - GUNGHASA , P.S - HARIHARPUR , DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Female','SANTOSH KUMAR MANDAL','6204524872','','SERVICE','','UMA KUMARI','9708343163','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('124','2727','DIPIKA MANDAL','I','A','1','1','','N.A.','Old','N.A.','KHARIO, POST - KHARIO , HARIHARPUR','Jharkhand','Dhanbad','','','','','','Female','BEERBAL MANDAL','8210299304','','SERVICE','','CHANDANA KUMARI MANDAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('125','2745','SIDRA PRAWEEN','I','A','72','1','','N.A.','Old','N.A.','HAZI MOHALLAH , IMAMBARA ROAD, GOMOH','Jharkhand','Dhanbad','','','','','','Female','SHAHJAD AKHTAR','7903546235','','BUSINNES ','','ALINA PARVEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('126','2750','TRISHA RAJ','I','A','73','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','KRISHNA KR. MANDAL','6202272753','','','','KUMARI UJALA','9631536660','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('127','2773','SHASHI KUMAR','I','A','75','1','','N.A.','Old','N.A.','Q.NO- 147/ IJ , MAHILA SAMITI , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SATISH YADAV','9771453787','','SERVICE','','GUDDI DEVI','6299738588','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('128','2795','NOUMAN ZEYA','I','A','76','1','','N.A.','Old','N.A.','Q.NO- 433/CD , STREET - 05, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. ZEYAUL HAQUE','9771453802','','SERVICE','','RUKHSHANA PRAVEEN','6202639397','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('129','2210','SAARA','II','A','3','1','','N.A.','Old','N.A.','Sharma colony Sickline gomoh ','Jharkhand','Dhanbad','','','','','','Female','Rajesh kaumar','8709846381','','','','Arti devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('130','2212','SUBHOJIT KUMAR MANDAL','II','A','6','1','','N.A.','Old','N.A.','AT+PO= GUNGHASSA DIST DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ARVIND KUMAR MANDAL','9798231194','','','','RINKU KUMARI MANDAL','9798231195','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('131','2233','Rayma Parween','II','A','9','1','','N.A.','Old','N.A.','loco bazar gomoh ','Jharkhand','Dhanbad','','','','','','Female','Md Sajid Ansari','8757399051','','','','yasmin parween','7543009944','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('132','2271','ARADHYA KISKU','II','A','14','1','','N.A.','Old','N.A.','QT-NO T/23C K TYPE GOMOH','Jharkhand','Dhanbad','','','','','','Male','yogender Kisku','9771445320','','','','Pushpa Devi','7667061624','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('133','2300','KHUSHBU KUMARI PRASAD','II','A','21','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANDEEP PRASAD','9162407321','','','','MAMTA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('134','2358','Ridhim Raj','II','A','0','1','','N.A.','Old','N.A.','Qt-NO-429/DEF SAHAB COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','Rajeev Kumar','8757656998','','','','Sony Kumari','8709345972','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('135','2388','Minal Rai','II','A','43','1','','N.A.','Old','N.A.','QT-NO-C/4 BLOCK -C Near station gomoh','Jharkhand','Dhanbad','','','','1970-01-01','','Female','Rajendra Kumar Rai','7371907789','','','','Rekha Kumari','9113799926','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('136','2408','HANSIKA KUMARI','II','A','7','1','','N.A.','Old','N.A.','QR NO. 22B B TYPE PO GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KUMAR YADAV','8797021772','','SERVICE','','AARTI KUMARI','9608170109','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('137','2432','KSHITIJ KUMAR','II','A','8','1','','N.A.','Old','N.A.','571/JKL NEW TRS COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','KUMAR BINOD RANJAN','7488158814','','SERVICE','','SANJU KUMARI','7858044018','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('138','2462','AROHI YADAV','II','A','1','1','','N.A.','Old','N.A.','Q.NO. 567/B, NEW TRS COLONY, GOMOH,DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Female','RANVIJAY YADAV','8521744752','','SERVICE','','ANJALA YADAV','9555054873','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('139','2468','SAMARTH KR. TIWARY','II','A','3','1','','N.A.','Old','N.A.','GUNGHASA, NEAR ITI COLLEGE, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJESH KR. TIWARY','8678011702','','BUSINNES ','','RUPA KUMARI','7004225889','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('140','2469','AHAN CHOUDHARY','II','A','4','1','','N.A.','Old','N.A.','Q.NO. 90ABC, SAHEB COLONY, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ARBIND KR. CHOUDHARY','7488644998','','BUSINNES ','','DOLLY DEVI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('141','2470','ROSHNI KUMARI','II','A','5','1','','N.A.','Old','N.A.','GUNGHASA, HARIHARPUR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','BIRBAL KR. MANDAL','9507805755','','BUSINNES ','','BANDANA KUMARI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('142','2480','DIVYANSHU RAJ','II','A','7','1','','N.A.','Old','N.A.','HAZI MAHALLA , NEAR KALI MANDIR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SANTEJ KUMAR','9835591269','','BUSINNES ','','MAMTA KUMARI','7667195400','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('143','2483','SHAAN GOSWAMI','II','A','8','1','','N.A.','Old','N.A.','ADARSH NAGAR, AZAD NAGAR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SANTOSH KUMAR','7209402806','','SERVICE','','RENUKA GOSWAMI','8210360551','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('144','2494','MAHEK KUMARI','II','A','9','1','','N.A.','Old','N.A.','Q.NO- 112/N/O, LOCO COLONY, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MANOJ KUMAR','7541813261','','SERVICE','','RASHMI SAURABH','7979936007','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('145','2272','Gourav Kumar Mishra','III','A','15','1','','N.A.','Old','N.A.','T/18/EF Loco colony','Jharkhand','Dhanbad','','','','','','Male','Gopi Kumar','8051203311','','','','Elisha Mishra','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('146','2287','Bhavika Anand','III','A','18','1','','N.A.','Old','N.A.','QT-NO 530/A rms colony','Jharkhand','Dhanbad','','','','','','Male','Vikash Kumar Gupta','8235176636','','','','Dipika Gupta','8409058966','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('147','2290','SOHAIL KHAN','III','A','19','1','','N.A.','Old','N.A.','Mansuri Mohalla gomoh','Jharkhand','Dhanbad','','','','','','Male','SAMIM KHAN','9931139755','','','','Late Saleha praveen','7870768975','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('148','2330','GAURAV KUMAR','III','A','40','1','','N.A.','Old','N.A.','QT/N/55KALIPARA GOMOH','Jharkhand','Dhanbad','','','','','','Male','HARJEET KUMAR','7352530614','','','','PUNAM DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('149','2356','Sakshi Mandal','III','A','37','1','','N.A.','Old','N.A.','vill-gunghassa ','Jharkhand','Dhanbad','','','','','','Female','Uday Kumar Mandal','9661805763','','','','Lakhi kumari','7782080092','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('150','2359','Md Anas Rashid','III','A','39','1','','N.A.','Old','N.A.','Loco Bazar Gomoh ( Abdulla Hata)','Jharkhand','Dhanbad','','','','','','Male','Md Sajid Hussain','9934215763','','','','Sufiya Bano','7979967419','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('151','2390','Prince Kumar Mandal','III','A','47','1','','N.A.','Old','N.A.','Vill+Post - Gunghasa , P.S - Hariharpur , Gomoh','Jharkhand','Dhanbad','','','','','','Male','Pramod Mandal','9709003765','','BUSINNES ','','Pushpa Devi','9905031071','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('152','2395','Riya Kumari','III','A','48','1','','N.A.','Old','N.A.','Hatiya Tand gomoh','Jharkhand','Dhanbad','','','','','','Female','Umesh Kumar','9835719137','','','','Pinki Devi','9304999734','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('153','2411','ANNUPRIYA KUMARI','III','A','31','1','','N.A.','Old','N.A.','STREET NO. 04, QR NO. 390/GH, GOMOH','Jharkhand','Dhanbad','','','','','','Female','AMIT KUMAR','6202392324','','SERVICE','','SARITA KUMARI','6203264576','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('154','2416','AROHI KUMARI','III','A','46','1','','N.A.','Old','N.A.','LOCO COLONY QTR NO. 100K','Jharkhand','Dhanbad','','','','','','Female','CHANDAN KUMAR','','','SERVICE','','RESHMI DEVI','9122101528','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('155','2427','ANIKET MURMU','III','A','49','1','','N.A.','Old','N.A.','QR NO. 190/CD DURGAPADA','Jharkhand','Dhanbad','','','','','','Male','GANDHI MURMU','6304886405','','','','SUMAN KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('156','2455','ARADHYA KUMARI SWAMI','III','A','45','1','','N.A.','Old','N.A.','RAJA BAGAAN  LALUDIH, GOMOH','Jharkhand','Dhanbad','','','','','','Female','NAVIN KUMAR SWAMI','9199491509','','','','SHOVANA SWAMI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('157','2463','SANSKAR KUMAR GOND','III','A','1','1','','N.A.','Old','N.A.','Q.NO. T/8/E DURGA PARA,GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','BRIJESH KUMAR','7209423954','','BUSINNES ','','CHANDA DEVI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('158','2476','PIYUSH SINGH','III','A','3','1','','N.A.','Old','N.A.','SAI ITI COLLEGE, AZAD NAGAR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DILEEP KUMAR','8539988764','','BUSINNES ','','ANNU KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('159','2498','ANSHIKA KUMARI','II','A','10','1','','N.A.','Old','N.A.','HATIA TAND, LALUDIH, NEAR IDEAL SCHOOL, GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SHIV KUMAR','6203528180','','SERVICE','','BHAWNA DEVI','9905298002','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('160','2500','SAKSHI KUMARI','II','A','11','1','','N.A.','Old','N.A.','KALIPARA , Q.NO- 45/AB, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SURESH KUMAR','6203949773','','SERVICE','','DOLI DEVI','7479899457','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('161','2518','RANSH RAJ','II','A','12','1','','N.A.','Old','N.A.','BISHNPUR , SICKLINE ,  NEAR KALIMANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJESH KR. BARNWAL','9334854277','','BUSINNES ','','KUMARI SNEHA','8271163812','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('162','2522','ABHIRAJ KUMAR','II','A','13','1','','N.A.','Old','N.A.','LALUDIH, TOLA - RAJABAGAN , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PURUSHOTTOM KUMAR','9934112055','','SERVICE','','SONI KUMAI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('163','2524','ADITYA SEN','II','A','14','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH, DHANBAD ','Jharkhand','Dhanbad','','','','','','Male','DEB KUMAR SEN','7667195693','','SERVICE','','SUSMITA SEN','7667195693','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('164','2530','AADHYA DUTTA','II','A','16','1','','N.A.','Old','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','TANMAY DUTTA','7004524948','','','','BARNALI DUTTA','9304892522','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('165','2539','CHIRAG KUMAR MAHTO','II','A','40','1','','N.A.','Old','N.A.','HATIYA TANDA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJ KUMAR MAHTO','8340273012','','SERVICE','','LAXMI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('166','2540','RISHA RAJ','II','A','19','1','','N.A.','Old','N.A.','R.E. COLONY , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANTU KUMAR','8210695959','','SERVICE','','RAKHI KUMARI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('167','2545','AWAISH RAZA','II','A','22','1','','N.A.','Old','N.A.','SUKUDIH , GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AKHTAR ANSARI','7033088994','','','','AZMERI KHATOON','8340332795','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('168','2556','AADISH KR. PASWAN','II','A','22','1','','N.A.','Old','N.A.','PURANA BAZAR GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','CHHOTE PASWAN','8709220583','','','','ANJANI KUMARI','9508752442','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('169','2558','URVI BHATTACHARJEE','II','A','41','1','','N.A.','Old','N.A.','BISHUNPUR , SANTI KUTHIR , HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AVINASH BHATTACHARJEE','6204667768','','','','JUHI BHATTACHARJEE','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('170','2566','MD. ARSLAN','II','A','45','1','','N.A.','Old','N.A.','VILL- SUKUDIH , P.O - GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. IMRAN ANSARI','7209307118','','','','SHABAN PARWEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('171','2573','SRISHTI KAUR','II','A','46','1','','N.A.','Old','N.A.','PURANA BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RANJEET SINGH','8210847380','','BUSINNES ','','JASVINDAR KAUR','6204931180','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('172','2576','SIDDHANT SATVIK','II','A','47','1','','N.A.','Old','N.A.','Q.NO - 333 CD , R.E COLONY GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AJAY KUMAR','7488967159','','SERVICE','','SUSHMA KUMARI','6205963291','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('173','2577','MANYA SHREE','II','A','48','1','','N.A.','Old','N.A.','Q.NO - 144/ IJ , KALIPARA , HARIHARPUR , GOMOH ','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KUMAR','7762081450','','SERVICE','','MOUSAMI KUMARI','7004863002','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('174','2582','PRISHA SINGH','II','A','49','1','','N.A.','Old','N.A.','LOCO BAZAR , HATIYATAND , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANJAY KUMAR SINGH','9576671117','','BUSINNES ','','PUJA KUMARI','9576671117','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('175','2586','MISTY KUMARI','II','A','50','1','','N.A.','Old','N.A.','DURGA PADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PRADEEP KUMAR MAHATO ','7992302471','','SERVICE','','CHINTA DEVI','8271958022','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('176','2599','ARADHYA KUMARI','II','A','53','1','','N.A.','Old','N.A.','Q.NO - 583/D , FILTER HOUSE , PAHARTALLI , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','KAMESHWAR YADAV','7004163213','','','','PRATIMA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('177','2609','AMAN KUMAR','II','A','55','1','','GENERAL','Old','N.A.','LOCO BAZAR , NEAR SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','2017-04-14','','Male','AMIT KUMAR','7004425668','','','','POOJA SINGH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('178','2619','KHYATI ANAND','II','A','56','1','','N.A.','Old','N.A.','Q.NO - 582/A , NORTH FILTER HOUSE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ADITYA KR. SAURABH','6205811363','','SERVICE','','ARTI KUMARI','9504146518','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('179','2622','SIRIJA MANDAL','II','A','57','1','','N.A.','Old','N.A.','Q.NO - 212/AB , K.TYPE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PRIYANSHU KR. MANDAL','8709693475','','SERVICE','','SARITA DEVI','7909076601','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('180','2628','PARI KUMARI','II','A','60','1','','N.A.','Old','N.A.','SICKLINE , BISHUNPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAJENDRA KUMAR','9934190748','','SERVICE','','SANGEETA KUMARI','9661999658','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('181','2651','ANANYA SINGH','II','A','61','1','','N.A.','Old','N.A.','SUBHAS NAGAR , NALA PAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SARVJEET SINGH','7632881968','','BUSINNES ','','CHANDA SINGH','6393149500','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('182','2653','PRAJAL CHOUBEY','II','A','62','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AMARJIT CHOUBEY','7004185083','','','','KUMKUM CHOUBEY','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('183','2661','HARSHIT PATHAK','II','A','63','1','','N.A.','Old','N.A.','AZAD NAGAR , GUNGHASA , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','VED PRAKASH PATHAK','','','','','JYOTI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('184','2668','HIMANSHU RANJAN','II','A','64','1','','N.A.','Old','N.A.','Q.NO - 129/AB , DURGAPADA , NEAR RLY HOSPITAL , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SATYENDRA KR. ROY','8340314311','','SERVICE','','KAVITA KUMARI','9337972056','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('185','2673','BHAWIK KIRAN KUNJ','II','A','65','1','','N.A.','Old','N.A.','Q.NO - 78/H , LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','BIBEK KUMAR','7004382217','','SERVICE','','KIRAN KUMARI','8210231617','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('186','2680','KRITIKA RAY','II','A','66','1','','N.A.','Old','N.A.','Q,.NO- 556 , NEW TRS COLONY , NEAR GAYTRI MANDIR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','PAWAN KUMAR','8102928767','','SERVICE','','RINKI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('187','2687','ARFA TABASSUM','II','A','67','1','','N.A.','Old','N.A.','LOCO BAZAR, MASJID GALI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MD. MAZIBUDDIN','9798023170','','','','NOORI TABASSUM','8454011532','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('188','2688','KUMARI AAROHI','II','A','68','1','','N.A.','Old','N.A.','AADARSH NAGAR , NEAR I.T.I COLLEGE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SUDAMA PRASAD BARNWAL','7052467227','','SERVICE','','NENCY KUMARI','8299877767','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('189','2689','ARUHI KUMARI','II','A','69','1','','N.A.','Old','N.A.','Q.NO - 55 /GH , KALI PADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAJU MAHTO','8210188939','','SERVICE','','MALTI DEVI','9798875672','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('190','2692','MINOO KUMARI','II','A','70','1','','N.A.','Old','N.A.','AZAD NAGAR , NEAR ITI COLLAGE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DEEPAK KUMAR','8789523855','','SERVICE','','SONIYA DEVI','6202682491','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('191','2706','ARADHYA KUMARI','II','A','71','1','','N.A.','Old','N.A.','Q.NO - 39/A , KALIPADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ABDHESH KUMAR','6201823556','','SERVICE','','AYUSHI KUMARI','9199036734','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('192','2710','SAMBHAV KUMAR MANDAL','II','A','72','1','','N.A.','Old','N.A.','KHESHMI , NEAR VIVEK GROCERY SHOP , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAVINDRA KR. MANDAL','6203488817','','SERVICE','','JABA MANDAL','8051168624','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('193','2714','ROMIT KUMAR','II','A','73','1','','N.A.','Old','N.A.','Q.NO - 61/T , RLY  LOCO COLONY , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAMESH KUMAR','6201149460','','','','RUBY KUMARI','9508884542','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('194','2718','YUVRAJ KUMAR MAHTO','II','A','74','1','','N.A.','Old','N.A.',' Q.NO- A8/AB , SICKLINE , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MANOJ MAHTO','9771445665','','BUSINNES ','','SUMITRA DEVI','7004749643','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('195','2741','NIDHI KUMARI TANYA','II','A','73','1','','N.A.','Old','N.A.','Q.NO - 40/KL, KALIPARA , NEAR CINEMA HALL , GOMOH','Jharkhand','Dhanbad','','','','','','Female','DHARMENDRA PASWAN','8210310716','','SERVICE','','RUBI KUMARI','6202288472','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('196','2747','YASH KUMAR','II','A','74','1','','N.A.','Old','N.A.','KHESMI , NEAR - P.N.M COLLEGE , GOMOH','Jharkhand','Dhanbad','','','','','','Male','BINOD DOME','7004162910','','','','PUJA DEVI','7250086384','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('197','2780','AFTAAB MANSURI','II','A','75','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. KALAMUDDIN MANSURI','9931522101','','BUSINNES ','','ARSI BEGUM','7857815050','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('198','2787','RONIT SUMAN','II','A','76','1','','N.A.','Old','N.A.','Q.NO- 222/CD , K-TYPE GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAMJEE PASWAN','7979774120','','SERVICE','','LILWATI DEVI','8102003419','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('199','2804','ARPIT DAS','II','A','77','1','','N.A.','Old','N.A.','JUNGAL KOTHI, NEAR PAWCHYAT BHAVAN , GOMOH','Jharkhand','Dhanbad','','','','','','Male','ASHUTOSH DAS','8709006360','','SERVICE','','RUMPA DAS','8521151296','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('200','2031','SAIF KHAN','III','A','19','1','','N.A.','Old','N.A.','QT/NO-98/Q LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','PAPPU KHAN','8051058543','','','','NASIMA PARWEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('201','2215','ANSHIKA KUMARI','III','A','7','1','','N.A.','Old','N.A.','QT-NO 74/L LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','DHANANJAY HARI','8340765305','','','','SANDHYA DEVI','7033133289','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('202','2262','Shivam Yadav','III','A','2','1','','N.A.','Old','N.A.','loco bazar gomoh','Jharkhand','Dhanbad','','','','','','Male','Dinanath Yadav','7209353228','','','','Pushpa Devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('203','2481','MD. FAIZ ANSARI','III','A','12','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. SERAJ ANSARI','8877745188','','BUSINNES ','','NAHID SANA','6203811983','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('204','2491','ANUBHAV CHOUDHARY','III','A','13','1','','N.A.','Old','N.A.','P.N.M, COLLEGE ROAD KHESHMI, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAMJEE CHOUDHARY','7870629203','','BUSINNES ','','JYOTI CHOUDHARY','7273843729','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('205','2495','MAHI KUMARI','III','A','40','1','','N.A.','Old','N.A.','Q.NO- 112/ N/O, LOCO COLONY, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MANOJ KUMAR','7541813261','','SERVICE','','RASHMI SAURABH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('206','2501','SONAM KUMARI','III','A','1','1','','N.A.','Old','N.A.','MATHADIH, RAMAKUNDA, TOPCHANCHI, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAJU KUMAR MAHTO','7654383950','','SERVICE','','BABITA DEVI','7004042552','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('207','2508','RAKHI KUMARI','III','A','20','1','','N.A.','Old','N.A.','Q.NO - 142/QR , DURGA PARA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SUNIL SAW','8002131952','','','','KAJAL DEVI','8210169443','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('208','2520','TANVI','III','A','21','1','','N.A.','Old','N.A.','SUBASH NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','BINOD KUMAR GOPE','8340177188','','','','PUNAM KUMARI','8651359355','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('209','2549','SUMIT KR. MANDAL','III','A','41','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ALOK KUMAR MANDAL','7870181163','','','','MAMTA DEVI','9006168724','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('210','2584','AAYUSH KR. GOSWAMI','III','A','54','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , TOPCHANCHI , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AMIT KR. GOSWAMI','7033088998','','BUSINNES ','','ASHA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('211','2588','SHIVAM KUMAR','III','A','55','1','','N.A.','Old','N.A.','PAHADTALLI , NEAR FILTER HOUSE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','AJAY KUMAR SINGH','9931795392','','BUSINNES ','','GEETA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('212','2592','RANU BHARTI','III','A','56','1','','N.A.','Old','N.A.','BISHUNPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','KRISHNA KUMAR BARNWAL','9334875322','','BUSINNES ','','JYOTI DEVI','6205525082','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('213','2606','AARIFA MAHZABI','III','A','57','1','','N.A.','Old','N.A.','VILL- LALUDIH , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SAHID RAZA HUSSAIN','9031998589','','SERVICE','','ISHRAT JAHAN PRAVEEN','7991183232','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('214','2608','ALINA MANTASHA','III','A','58','1','','N.A.','Old','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Female','MD. JALALUDDIN ANSARI','9241902017','','BUSINNES ','','SABEENA KHATOON','7858068291','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('215','2527','SIDDHARTH KUMAR','IV','A','39','1','','N.A.','Old','N.A.','P.N.M. COLLEGE ROAD , KHESMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','GOVINDA KR. VISHWAKARMA','8409735333','','','','JYOTI DEVI','9835997666','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('216','2538','SANA NAAZ','IV','A','46','1','','N.A.','Old','N.A.','LOCO BAZAR, MASJID GALI, GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SADDAM ANSARI','8210410130','','','','SABNAM NISHA','9507567270','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('217','2542','DEV KUMAR MANDAL','IV','A','47','1','','N.A.','Old','N.A.','GRAM - GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHYAMAL MANDAL','9939316726','','','','BABITA MANDAL','7857052245','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('218','2546','AFRIN PARWEEN','IV','A','48','1','','N.A.','Old','N.A.','SUKUDIH , GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AKHTAR ANSARI','7033088994','','','','AZMERI KHATOON','8340332795','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('219','2614','ALINA KASHYAP','III','A','60','1','','N.A.','Old','N.A.','Q.NO - 112/I , LOCO COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','XYZ','','','','','SUJITA DEVI','7488343350','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('220','2621','SAKSHAM MANDAL','III','A','61','1','','N.A.','Old','N.A.','Q.NO.- 212/AB , K.TYPE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PRIYANSHU KR. MANDAL','7909076601','','SERVICE','','SARITA DEVI','9304247215','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('221','2626','SONU SINGH','III','A','62','1','','N.A.','Old','N.A.','LOCO BAZAR , GURUDWARA BUILDING GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DAYAL SINGH','9135743867','','','','AARTI KOUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('222','2672','SUHANI KUMARI','III','A','68','1','','N.A.','Old','N.A.','HATIA TAND , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SURESH  MODI','9661170218','','BUSINNES ','','PINKI DEVI','6299331779','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('223','2699','AARADHYA RAJ','III','A','70','1','','N.A.','Old','N.A.','LOCO BAZAR , SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','CHANCHAL KUMAR','8789778114','','SERVICE','','PRITY KUMARI','6202951507','','SERVICE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('224','2705','AMY AJAY','III','A','71','1','','N.A.','Old','N.A.','Q.NO. - 17/B/GH , B. TYPE . GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AJAY KR. YADAV','9470575240','','SERVICE','','AMRITA DEVI','8252307607','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('225','2736','ABHISHEK CHOWDHURY','III','A','62','1','','N.A.','Old','N.A.','NAYA BAZAR , KHESHMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','GOURANGO CHOWDHURY','8102099937','','','','SHILPI CHOWDHURY','7979721050','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('226','2746','ISHIKA MANDAL','III','A','63','1','','N.A.','Old','N.A.','POST- GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SATISH MANDAL','9693852118','','','','SHWETA DEVI','9525979282','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('227','2753','MUJAHID RAJA','III','A','71','1','','N.A.','Old','N.A.','Q.NO- 40 CD , KALI PADA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MUBARAK ANSARI','7004928455','','SERVICE','','SABILA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('228','2772','SHREYANSH KUMAR','III','A','72','1','','N.A.','Old','N.A.','Q.NO- 147/ IJ , MAHILA SAMITI , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SATISH YADAV','9771453787','','SERVICE','','GUDDI DEVI','6299738588','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('229','2775','RISHAV KUMAR','III','A','73','1','','N.A.','Old','N.A.','Q.NO - 144/KL , KALI PADA , GOMOH ','Jharkhand','Dhanbad','','','','','','Male','AKHILESH KUMAR','9771453769','','SERVICE','','RESHMI KUMARI','8005722553','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('230','2779','ALIYA NAAZMEEN','III','A','74','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','MD. KALAMUDDIN MANSURI','9931522101','','BUSINNES ','','ARSI BEGUM','7857815050','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('231','2798','ALOK MAHTO','III','A','75','1','','N.A.','Old','N.A.','MATHADIH , RAMAKUNDA ','Jharkhand','Dhanbad','','','','','','Male','KUNAL MAHTO','7061005353','','','','SANTOSHI  DEVI ','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('232','2799','ANANYA KUMARI','III','A','76','1','','N.A.','Old','N.A.','SICKLINE, SHARMA COLONY, NEAR HANUMAN MANDIR, GOMOH','Jharkhand','Dhanbad','','','','','','Female','AMAR KUMAR GUPTA','8298983162','','SERVICE','','JULI KUMARI','8102929798','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('233','2814','NAYEEM AKHTAR','III','A','77','1','','N.A.','Old','N.A.','PURANA BAZAR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. REYAJUDDIN QURAISHI','9973370102','','BUSINNES ','','NASREEN PERVEEN','8792162766','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('234','1853','MD FAIZAL QURESHI','IV','A','9','1','','N.A.','Old','N.A.','AT-LOCO BAZAT CIC GATE','Jharkhand','Dhanbad','','','','','','Male','MD TOFFIAK QURESHI','9386150044','','','','RESHMA PARVEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('235','1867','MD SHAYAN ANSARI','IV','A','12','1','','N.A.','Old','N.A.','HOUSE NO -34 MASJID GALI  LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD MUJAMMIL ANSARI','8969024430','','','','ASFA PARWEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('236','1891','ASHAD ALAM','IV','A','29','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD MODASSAR','7282889066','','','','RAJIA SULTANA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('237','1911','ANSHU KUMAR SAW','IV','A','13','1','','N.A.','Old','N.A.','SAHU MOHALLA','Jharkhand','Dhanbad','','','','','','Male','RAJU SAW','6206888931','','','','SUMAN DEVI','9279244366','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('238','2061','SHAURYA KUMAR','IV','A','19','1','','N.A.','Old','N.A.','QT-NO 63/D LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','SANJAY KUMAR PASWAN','7903450693','','','','SUNITA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('239','2062','SHANVI KUMARI','IV','A','20','1','','N.A.','Old','N.A.','QT-63/D LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANJAY KUMAR PASWAN','7903450693','','','','SUNITA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('240','2081','Keshav Raj','IV','A','22','1','','N.A.','Old','N.A.','206/a/b k type gomoh','Jharkhand','Dhanbad','','','','','','Male','sanjay kumar','9934615513','','','','VIDYUBALA SINHA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('241','2121','ASHINA FATMA ','IV','A','13','1','','N.A.','Old','N.A.','LOCO BAZAR ','Jharkhand','Dhanbad','','','','','','Female','MD SHAHABUDDIN MUNSARI','9608910170','','','','SABIHA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('242','2127','TANMEET KAUR','IV','A','2','1','','N.A.','Old','N.A.','PURANI BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','MANINDRA SINGH','8969820555','','','','NAVKIRAN KAUR','8210829494','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('243','2193','DIPTY PRIYA ','IV','A','6','1','','N.A.','Old','N.A.','QTR 48/B SICKLINE COLONY GOMOH ','Jharkhand','Dhanbad','','','','','','Female','MADAN KUMAR','8677916815','','','','PRITY KUMARI','8863804528','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('244','2213','NEELAM SURYAVANSHI','IV','A','25','1','','N.A.','Old','N.A.','QT NO-590/CD KALI PARA GOMOH','Jharkhand','Dhanbad','','','','','','Female','LALIT KUMAR DAS ','9507580061','','','','KHUSHBU KUMARI','7372083828','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('245','2217','MD ASAD KHAN','IV','A','27','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD SAMIULLAH','7209147826','','BUSINNES ','','REHANA PARWEEN','9123483391','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('246','2223','ALIYA FATIMA','IV','A','36','1','','N.A.','Old','N.A.','RAJA BAGAN LALUDIH GOMOH','Jharkhand','Dhanbad','','','','','','Female','MD TASLIM','9123248569','','','','UME KULSUM','8298030968','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('247','2238','Abu Kalbi','IV','A','7','1','','N.A.','Old','N.A.','vill-sukudih po-gunghassa','Jharkhand','Dhanbad','','','','','','Male','Md Imran Ansari','7209307118','','SERVICE','','Shabana Parween','9608810140','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('248','2256','Anushree Banerjee','IV','A','11','1','','N.A.','Old','N.A.','Puran Bazar gomoh','Jharkhand','Dhanbad','','','','','','Female','Ashok Banerjee','7903705996','','','','Munmun roy','7488911875','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('249','2294','Kritika Kumari','IV','A','35','1','','N.A.','Old','N.A.','qt-no 441 /D SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Male','Anil Kumar Sharma','9934668172','','','','shweta devi','7779979306','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('250','2310','Avinash Kumar','IV','A','39','1','','N.A.','Old','N.A.','qt-no 506/cd loco colony gomoh','Jharkhand','Dhanbad','','','','','','Male','Arvind Kumar','8863880613','','','','Naina Devi','8678007655','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('251','2313','Raj Veer Kumar','IV','A','37','1','','N.A.','Old','N.A.','Loco Bazar gomoh','Jharkhand','Dhanbad','','','','','','Male','Shashi Bhushan Singh','9431512063','','','','Priyanka Singh','8757109243','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('252','2314','Shabib Hussain','IV','A','38','1','','N.A.','Old','N.A.','Imambada road hazi mohalla purani bazar gomoh','Jharkhand','Dhanbad','','','','','','Male','Sahjad Akhtar','7903546235','','','','Aleena Parveen','8521177075','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('253','2319','Md Asif ','IV','A','38','1','','N.A.','Old','N.A.','QT-NO D/4 NEAR RAILWAY  MARKET GOMOH','Jharkhand','Dhanbad','','','','','','Male','Md Umar','9304351733','','','','Subuhi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('254','2349','Sidesh Kumar','IV','A','42','1','','N.A.','Old','N.A.','NEAR HILL VIEW HATIYA TAND GOMOH','Jharkhand','Dhanbad','','','','','','Male','Sudhir Kumar','8210751673','','','','ANJU DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('255','2381','Rupan Adhikari','IV','A','42','1','','N.A.','Old','N.A.','Bishun pur Hariharpur gomoh','Jharkhand','Dhanbad','','','','','','Male','Raja Adhikari','9142133508','','','','Sangeeta Adhikari','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('256','2407','SANDHYA KUMARI','IV','A','34','1','','N.A.','Old','N.A.','QR NO. 22B B\' TYPE PO GOMOH PIN 828401','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KUMAR YADAV','8797021772','','SERVICE','','AARTI KUMARI','9608170109','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('257','2440','MD. HAMZA','IV','A','44','1','','N.A.','Old','N.A.','SHUBHASH NAGAR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. SHAHJAHAN','6202644524','','BUSINNES ','','ANJUM AARA','6205475158','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('258','2461','SHLOK KUMAR','IV','A','1','1','','N.A.','Old','N.A.','AZAD NAGAR, GUNGHASA,GOMOH, BEHIND ITI COLLEGE','Jharkhand','Dhanbad','','','','','','Male','SANTOSH KUMAR','8709328518','','BUSINNES ','','RAKHI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('259','2479','PREM KR. BARNWAL','IV','A','11','1','','N.A.','Old','N.A.','KHHESMI, NEAR P.N.M COLLEGE, GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RANJIT KR. BARNWAL','8789515678','','BUSINNES ','','POONAM KUMARI','9693439896','','HOUSE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('260','2485','SIDRA HASAN','IV','A','37','1','','N.A.','Old','N.A.','Q.NO. SICKLINE , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Female','MODASSIR HASSAN','9934553203','','BUSINNES ','','HAZRA KHATOON','6202324522','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('261','2488','ARSH GULAB','V','A','38','1','','N.A.','Old','N.A.','RAJA BAGAN, LALUDIH, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','1970-01-01','','Male','MD. MIRAJUDDIN ANSARI','8709521771','','BUSINNES ','','RIZWANA MOSHAHID','8210958193','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('262','2492','ANKESH KUSHWAHA','IV','A','39','1','','N.A.','Old','N.A.','CHIRUTAND ( SICKLINE) JITPUR GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAMESH KUMAR PRASAD','7992477830','','BUSINNES ','','KAVITA KUMARI','7992236427','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('263','2567','ANURAG KASHYAP','IV','A','49','1','','N.A.','Old','N.A.','DURGA PARA , Q.NO - 124/CD , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHARAWAN KUMAR','9801168081','','SERVICE','','KANCHAN KUMARI','8102929256','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('264','2568','ANANYA KUMARI','IV','A','50','1','','N.A.','Old','N.A.','DURGA PARA . Q.NO - 124/CD , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHARAWAN KUMAR','9801168081','','','','KANCHAN KUMARI','8102929256','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('265','2578','PAWAN KUMAR','IV','A','51','1','','N.A.','Old','N.A.','DURGA PADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','CHANDAN KR. HARI','','','SERVICE','','SUNITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('266','2580','ANKIT KUMAR','IV','A','52','1','','N.A.','Old','N.A.','SICKLINE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ARJUN KR. MAHTO','7061207044','','','','SITA DEVI','9006479318','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('267','2600','ARYAN RAJ YADAV','IV','A','53','1','','N.A.','Old','N.A.','Q.NO - 583/D , FILTER HOUSE , PAHARTALLI , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','KAMESHWAR YADAV','7004163213','','','','PRATIMA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('268','2633','MANAS DWIVEDI','IV','A','55','1','','N.A.','Old','N.A.','NALA PAR SUBHASH NAGAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHAILENDRA DWIVEDI','8409405352','','','','JULEE DWIVEDI','7909070470','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('269','2635','RUHI KUMARI','IV','A','56','1','','N.A.','Old','N.A.','BISHUNPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','VIKASH KR. RAM','9142290744','','','','RINKI KUMARI','8340635859','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('270','2644','PRINCE RAJ','IV','A','0','1','','N.A.','Old','N.A.','Q.NO - 170/CD , B.TYPE MAHILA SAMITI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ROHIT YADAV','9708256272','','SERVICE','','RENU DEVI','9693744836','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('271','2649','TRISHA','IV','A','57','1','','N.A.','Old','N.A.','Q.NO- A/13 CD , SICKLINE COLONY , BISHUNPUR GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ROHIT KUMAR','8271581833','','BUSINNES ','','CHANDA KUMARI','7004246993','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('272','2657','KAVYA CHOUDHARY','IV','A','58','1','','N.A.','Old','N.A.','Q.NO - 576 / CD , TRS COLONY GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DINESH KUMAR','6204404266','','SERVICE','','NEHA CHOUDHARY','6207333933','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:51','');
INSERT INTO master_student_details VALUES('273','2662','JINEFAR FIRDOS','IV','A','59','1','','N.A.','Old','N.A.','MOHANPUR , TANTRI , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','HAROON RASHID','7781894327','','BUSINNES ','','TARANNUM KHATOON','9525232248','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('274','2669','SOMEYA KARN','IV','A','60','1','','N.A.','Old','N.A.','KHESHMI , RATANPUR , NEAR GAS GOODAM , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','TRIPURARI KARN','9304462846','','','','BANADNA KARN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('275','2671','AADIT ALFRED DAS','IV','A','61','1','','N.A.','Old','N.A.','TELI MOHALLA , NALAPAR , LALUDIH , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SHIV PUJAN DAS','9334555477','','BUSINNES ','','PRITI LATA KISPOTTA','9693714873','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('276','2681','RAYANSH GAVASKAR','IV','A','64','1','','N.A.','Old','N.A.','Q.NO - 129/EF, NEAR GIRLS HIGH SCHOOL , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SUNIL GAVASKAR','9257361316','','','','MANDASHA ARYA','9709828317','','SERVICE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('277','2693','CHITRARTH RAJ','IV','A','65','1','','N.A.','Old','N.A.','AZAD NAGAR , NEAR ITI COLLAGE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DEEPAK KUMAR','8789523855','','SERVICE','','SONIYA DEVI','6202682491','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('278','2707','ANAND RAJ','IV','A','68','1','','N.A.','Old','N.A.','Q.NO - 39/A , KALIPADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ABDHESH KUMAR','6201823556','','SERVICE','','AYUSHI KUMAR','9199036734','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('279','2732','HERO PRIYANSHU','IV','A','57','1','','N.A.','Old','N.A.','GUNGHASA , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PRABHU MAHTO','7481039630','','','','POONAM KUMARI','7634911985','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('280','2767','HUMAIRA NIGAR','IV','A','69','1','','N.A.','Old','N.A.','SUKUDIH , GUNGHASA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. REHAN ANSARI','8521176695','','','','KANIZ FATMA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('281','2800','ANURAG KUMAR','IV','A','70','1','','N.A.','Old','N.A.','SICKLINE SHARMA COLONY , NEAR HANUMAN MANDIR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','AMAR KUMAR GUPTA ','8102929798','','SERVICE','','JULI KUMARI','8298983162','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('282','2803','MD. TANZEEL ZILANI','IV','A','71','1','','N.A.','Old','N.A.','SICKLINE , Q.NO- 256/B , GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD. NASIM','8709388195','','SERVICE','','SHABNAM PARWEEN','8969767796','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('283','1706','SANJANA  KUMARI','V','A','30','1','','N.A.','Old','N.A.','AT-BISHUNPUR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','ANIL KUMAR MAHTO','8603967795','','','','GANGA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('284','1821','ARNAV  KUMAR','V','A','33','1','','N.A.','Old','N.A.','QT-NO-78/EF LOCO COLONY GOMOH ,DIST-DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','ALOK KUMAR','8857874508','','','','KALYANI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('285','1845','SRISTY KUMARI','V','A','2','1','','N.A.','Old','N.A.','PURANA BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','DEVENDRA KUMAR SINGH','8953451743','','','','GITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('286','1846','PRATYUSA SAMAL','V','A','28','1','','N.A.','Old','N.A.','RLY QT-NO 574/JKL NEW TRS COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Female','MALAYA KUMAR SAMAL','9771426051','','SERVICE','','RUPALI GARANAYAK','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('287','1875','kaushal kumar','V','A','26','1','','N.A.','Old','N.A.','VILL-LALUDIH PO-GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAJU RAM','8271665157','','','','ANITA RAM','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('288','1890','EKNOOR SINGH SALUJA','V','A','30','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','AJIT SINGH SALUJA','9546481468','','','','MANJIT KAUR SALUJA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('289','1898','KAHKASHA','V','A','16','1','','N.A.','Old','N.A.','','Jharkhand','Dhanbad','','','','','','Female','MOHAMMAD AKBAR','8873083324','','','','MUNNI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('290','1940','ABHAY KUMAR YADAV','V','A','24','1','','N.A.','Old','N.A.','QT-NO 584/A NORTH FILTER HOUSE','Jharkhand','Dhanbad','','','','','','Male','SURENDRA YADAV','9006270046','','','','ANITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('291','1941','AMAN KUMAR YADAV','V','A','23','1','','N.A.','Old','N.A.','QT-NO 584/A FILTER HOUSE GOMOH','Jharkhand','Dhanbad','','','','','','Male','SURENDRA YADAV','9006270046','','','','ANITA YADAV','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('292','1948','SHERESTI KUMARI','V','A','4','1','','N.A.','Old','N.A.','SHARMA COLONY SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Female','RAJESH KUMAR','8709846381','','','','ARTI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('293','1957','KRISHNA SAW','V','A','20','1','','N.A.','Old','N.A.','NAYA BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Male','JAGAN SAW','9097735021','','','','BABY DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('294','1964','GULSHAN KUMAR','V','A','28','1','','N.A.','Old','N.A.','QT-NO 77 LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','INDRADEO KUMAR','9931794967','','','','SABO DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('295','1965','RANI KUMARI','V','A','27','1','','N.A.','Old','N.A.','QT-NO-77 LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','INDRADEO KUMAR','9931794967','','','','SABO DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('296','1969','NITISH KUMAR MAHTO','V','A','8','1','','N.A.','Old','N.A.','QT- NO T  9 C DURGA PARA GOMOH','Jharkhand','Dhanbad','','','','','','Male','INDRADEO PRASAD MAHTO','9631981966','','','','SHANTI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('297','1976','ROUNAK KUMAR MAHTO','V','A','9','1','','N.A.','Old','N.A.','AT-PO- MADAIDIH TOPCHANCHI','Jharkhand','Dhanbad','','','','','','Male','RAJ KUMAR MAHTO','8340273012','','','','LAXMI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('298','1984','MOHAMMAD RIYAN RAZA','V','A','39','1','','N.A.','Old','N.A.','VILL LALUDIH PO-GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD SHAMSHER ANSARI','8877575031','','','','RUKHSANA KHATOON','9386622135','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('299','1985','RAHUL KUMAR','V','A','1','1','','N.A.','Old','N.A.','NAYA BAZAR KHESHMI','Jharkhand','Dhanbad','','','','','','Male','GANGA RAM','8969199438','','','','VIDYA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('300','1992','VEERAT  KUMAR RAJ','V','A','31','1','','N.A.','Old','N.A.','QT-NO74/A LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','KALI CHARAN','9835529120','','','','CHANDA RANI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('301','2071','Abhinay akshat','V','A','32','1','','N.A.','Old','N.A.','Rly qtr no b/26/ab type','Jharkhand','Dhanbad','','','','','','Male','manoj kr mahto','9661476195','','','','baby kumari','7992395095','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('302','2112','AYUSH KUMAR ','V','A','5','1','','N.A.','Old','N.A.','Q.NO-T-6/G DURGAPARA ','Jharkhand','Dhanbad','','','','','','Male','RAJKUMAR YADAV ','8521498183','','','','SUMITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('303','2145','sneha  gupta ','V','A','24','1','','N.A.','Old','N.A.','ratanpur gomoh','Jharkhand','Dhanbad','','','','','','Female','sunil kumar gupta ','9149620223','','','','manju devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('304','2186','Ritika kumari','V','A','4','1','','N.A.','Old','N.A.','bishunpur gomoh ','Jharkhand','Dhanbad','','','','','','Female','Ramu mahto','9631544527','','','','kabita devi','7870622962','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('305','2188','Md atif','V','A','37','1','','N.A.','Old','N.A.','railway qtr no d/4 new station colony gomoh','Jharkhand','Dhanbad','','','','','','Male','Md umar','8863985288','','','','subuhi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('306','2216','SNEHA RAJ','V','A','0','1','','N.A.','Old','N.A.','QT- NO. T/15/T NEAR LOCO SHED LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Female','RAJ KUMAR GUPTA','9852751961','','SERVICE','','NILAM KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('307','2237','Tausheen Naaz','V','A','7','1','','N.A.','Old','N.A.','Loco bazar MASJID GALI','Jharkhand','Dhanbad','','','','','','Female','Shakir Hussain','9155950819','','','','Late Shaista Anjum','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('308','2392','Ayush Mahto','V','A','37','1','','N.A.','Old','N.A.','at- jungle kothi gomoh','Jharkhand','Dhanbad','','','','','','Male','Rajendra Pd Mahto','8789908766','','','','Meena Mahto','9955349513','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('309','2431','PIHU KUMARI RAO','V','A','39','1','','N.A.','Old','N.A.','RLY Q.NO.- T/9G, DURGA PARA HARIHARPUR,GOMOH','Jharkhand','Dhanbad','','','','','','Female','JITENDRA ROW','7858943154','','BUSINNES ','','CHANDA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('310','2445','HARLEEN KAUR','V','A','40','1','','N.A.','Old','N.A.','PURAZA BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','HARPREET SINGH','6283472930','','BUSINNES ','','JACKLIN KAUR','9334004918','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('311','2453','VISHNU KUMAR','V','A','41','1','','N.A.','Old','N.A.','DURGA PARA, GOMOH','Jharkhand','Dhanbad','','','','','','Male','CHANDAN KR. HARI','7091943327','','SERVICE','','SUNITA DEVI','9608431998','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('312','2484','AYAN KUMAR','V','A','1','1','','N.A.','Old','N.A.','Q.NO. 182/H , DURGA PARA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ANAND KUMAR','7050405345','','BUSINNES ','','VARSHA DEVI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('313','2748','VIVEK MAHTO','VI','A','52','1','','N.A.','Old','N.A.','VILL- GUNGHASA , PO- GOMOH , PS - HARIHARPUR','Jharkhand','Dhanbad','','','','','','Male','SHANKAR MAHTO','9905725791','','','','LAXMI KUMARI','9304589258','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('314','2771','SANDHYA KUMARI','VI','A','53','1','','N.A.','Old','N.A.','Q.NO - 147/IJ, MAHILA SAMTI , GOMOH','Jharkhand','Dhanbad','','','','','','Female','SATISH YADAV','9771453787','','SERVICE','','GUDDI DEVI','6299738588','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('315','2778','AAYUSH KUMAR','VI','A','54','1','','N.A.','Old','N.A.','Q.NO- T6/C , DURGA PADA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','DILIP KUMAR RAM','9771271034','','BUSINNES ','','BABITA DEVI','8789479741','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('316','1415','KRISHTI KUMARI','VII','A','17','1','','N.A.','Old','N.A.','LOCO COLONY Q NO 78/EF GOMOH ,DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','ALOK KUMAR','8857874508','','','','KALYANI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('317','1475','ANAND  KUMAR','VII','A','27','1','','N.A.','Old','N.A.','AT-LOCO BAZAR KHESHMI PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','SUJEET KUMAR','6205711819','','','','KANCHAN DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('318','1477','AMBAR KUMAR GUPTA','VII','A','24','1','','N.A.','Old','N.A.','AT-LOCO COLONY QT-NO T/15/M PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','ARUN KUMAR GUPTA','9386847711','','','','MAMTA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('319','1485','SAGAR  KUMAR BARNWAL','VII','A','8','1','','N.A.','Old','N.A.','AT-PO- GUNGHASSA GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','PRAMOD KUMAR BARNWAL','6203458540','','','','RUPA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('320','1500','GAURAV  KUMAR','VII','A','32','1','','N.A.','Old','N.A.','AT-RAJA BAGAN GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','LT - DWESH KR SAW ','7209214201','','','','BASHANTI DEVI ','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('321','1543','ARSH SINGH RATHOUR','VII','A','18','1','','N.A.','Old','N.A.','QT-NO-96/K LOCO BAZAR PO-GOMOH- ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','PANDAW SINGH RATHOUR','9931589143','','','','SARASWATI SINGH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('322','1565','MD AAYAN RAZA','VII','A','36','1','','N.A.','Old','N.A.','LALUDIH  ,GOMOH ,DHANBAD, 828401','Jharkhand','Dhanbad','','','','','','Male','SHAMSHER ANSARI','7209732885','','','','RUKSHANA KHATOON','8877575031','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('323','1913','PRINCEKUMAR CHOUDHARY','VIII','A','1','1','','N.A.','Old','N.A.','SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Male','VIMAL KUMAR CHOUDHARY','8271669133','','','','SAVITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('324','1930','SHRISTI KUMARI RIDHI','VIII','A','15','1','','N.A.','Old','N.A.','BISHUNPUR SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Female','KRISHNA BARNWAL KUMAR ','9334875322','','','','JYOTI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('325','1958','KHUSHI SAW','VIII','A','16','1','','N.A.','Old','N.A.','NAYA BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','JAGAN SAW','9097735021','','','','BABY DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('326','1970','ADIT RAJ','VIII','A','21','1','','N.A.','Old','N.A.','SHARMA COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAVI RAJ','6200585476','','','','PUTUL DEVI','7667021667','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('327','2533','AISHA ','V','A','0','1','','N.A.','Old','N.A.','KALIPARA , Q.NO - T/12/B , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','VIVEK KUMAR','8340163458','','','','SANGITA DEVI','7488657759','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('328','2536','ARYAN MANDAL','V','A','0','1','','N.A.','Old','N.A.','VILL+PO - GUNGHASA , P.S - HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ANAND MANDAL','9334853237','','','','RITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('329','2541','ARYAN KUMAR','V','A','2','1','','N.A.','Old','N.A.','GUNGHASA , AZAD NAGAR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','KUNWAR KUMAR','8709568865','','BUSINNES ','','RINKI BARNWAL','6202256729','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('330','2550','YASH MANDAL','V','A','29','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DABLU KUMAR MANDAL','7699932430','','','','KHOMA DEVI','9006861724','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('331','2571','GOURAV YADAV','V','A','42','1','','N.A.','Old','N.A.','Q.NO - 204/G , B.TYPE , NEAR MAHILA SAMITI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','LAXMAN YADAV','7870715104','','BUSINNES ','','GAYATRI DEVI','6202418720','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('332','2641','JEENAT PARWEEN','V','A','44','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MD. EBRAR KHAN','7061665904','','','','GULSANA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('333','2655','MANYA SINGH','V','A','46','1','','N.A.','Old','N.A.','KHESHMI , NEAR HANUMAN MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','RAMESH SINGH','8210400391','','','','SHOBHA DEVI','7256899298','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('334','2656','VIRAT CHOUDHARY','V','A','47','1','','N.A.','Old','N.A.','Q.NO - 576 /CD , TRS COLONY GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DINESH KUMAR','6204404266','','SERVICE','','NEHA CHOUDHARY','6207333933','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('335','2664','MD. DILSHAN RAZA','V','A','48','1','','N.A.','Old','N.A.','MOHANPUR , TANTRI , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. AFTAB HUSSAIN','7903467545','','BUSINNES ','','SHAHAR BANU','6201417125','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('336','2677','PIHOO KUMARI','V','A','49','1','','N.A.','Old','N.A.','Q. NO - 15/CD , B.TYPE GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANDEEP THAKUR','8271145634','','','','MAMTA THAKUR','7979092399','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('337','2719','BINOD KUMAR MAHTO','V','A','53','1','','N.A.','Old','N.A.','Q.NO - A8/AB , SICKLINE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MANOJ MAHTO','9771445665','','BUSINNES ','','SUMITRA DEVI','7004749643','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('338','2734','ROUNAK KR. GOSWAMI','V','A','1','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','KALESHWAR GOSWAMI','7870492150','','','','LAKSHMI DEVI','9570139143','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('339','2742','YASIN PARWEEN','V','A','40','1','','N.A.','Old','N.A.','LOCO BAZAR , MASJID GALI, GOMOH','Jharkhand','Dhanbad','','','','1970-01-01','','Female','MD. JALALUDDIN ANSARI','9241902017','','BUSINNES ','','SABINA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('340','2757','ADITYA KUMAR MOURYA','V','A','54','1','','N.A.','Old','N.A.','SUBASH NAGAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAKESH KR. MOURYA','7830023219','','SERVICE','','REKHA KUMARI','7983339108','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('341','2768','PRAMJEET SINGH','V','A','55','1','','N.A.','Old','N.A.','LOCO BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','KULBIR SINGH','6200494395','','','','GURPREET KAUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('342','2770','RIYA KUMARI','V','A','56','1','','N.A.','Old','N.A.','Q.NO- T6/C , DURGAPARA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','DILIP KUMAR RAM','9771271034','','BUSINNES ','','BABITA DEVI','8789479741','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('343','2774','RITIKA KUMARI','V','A','57','1','','N.A.','Old','N.A.','Q.NO- 144/KL , KALI PADA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','AKHILESH KUMAR','9771453769','','SERVICE','','RESHMI KUMARI','8005722553','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('344','2776','SHAAN KARMAKAR','V','A','58','1','','N.A.','Old','N.A.','SUBHASH NAGAR, NEAR JAGDHATRI MANDIR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','RATHINDRA KARMAKAR','9334134188','','','','MEELI KARMAKAR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('345','2791','KANIZ FATIMA','V','A','59','1','','N.A.','Old','N.A.','MOHANPUR, TANTRI, TOPCHANCHI, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','MD. ATTABUDDIN ANSARI','9931670782','','SERVICE','','MAJIDA KHATOON','6200347269','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('346','1700','SMRITI  RANI','VI','A','3','1','','N.A.','Old','N.A.','AZAD NAGAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','PANKAJ KUMAR BARNWAL ','9572659791','','','','SONY BARNWAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('347','1506','MANMEET  SINGH','VI','A','25','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','JASPAL SINGH','9931672458','','','','JASPREET KAUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('348','1526','SUBHAM  YADAV','VI','A','25','1','','N.A.','Old','N.A.','AT-LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','DINA NATH YADAV','7209353228','','','','PUSHPA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('349','1634','ARYAN  VISHWAKARMA','VI','A','13','1','','N.A.','Old','N.A.','VILL-HATIYATAND PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','RAJESH VISHWAKARMA','9525118482','','','','RITU DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('350','1742','ABHILASHA KUMARI','VI','A','35','1','','N.A.','Old','N.A.','PURANA BAZAR  ,GOMOH DHANBAD ,JHRAKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','ashish yadav','8709758425','','','','PRIYA YADAV','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('351','1778','HARSH  KUMAR','VI','A','6','1','','N.A.','Old','N.A.','VILL-GUNGHASSA PO-GUNGHASSA ,DIST-DHANBADS ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','parween kumar','7903201050','','','','SUDHA KUMARI BARNWAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('352','1795','ANKUSH  KACHHAP','VI','A','33','1','','N.A.','Old','N.A.','QT-NO   78/A LOCO COLONY PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','LATE BINOD KACHHAP','7549157776','','','','SUNITA KACHHAP','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('353','1850','AALIYA ZAFAR KHAN','VI','A','9','1','','N.A.','Old','N.A.','RAJA BAGAN LALUDIH GOMOH','Jharkhand','Dhanbad','','','','','','Male','TASNEEM ZAFAR KHAN','9471758871','','BUSINNES ','','SABIYA KHATUN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('354','1897','MANTASHA','VI','A','18','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','MOHAMMAD AKBAR','8873083324','','','','MUNNI TARA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('355','1932','ABHAY MANDAL','VI','A','34','1','','N.A.','Old','N.A.','GUNGHASA GOMOH','Jharkhand','Dhanbad','','','','','','Male','MANOJ KUMAR MANDAL','8434020070','','','','LAXMI MANDAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('356','1944','simarjeet singh','VI','A','21','1','','N.A.','Old','N.A.','purana bazar gomoh','Jharkhand','Dhanbad','','','','','','Male','ranjeet singh bagga','6204931180','','','','jashwinder kaur','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('357','1981','SRISHTI SINGH','VI','A','31','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','MUKESH KUMAR SINGH','8651871411','','','','PRIYANKA SINGH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('358','2028','RISHI PRASAD','VI','A','8','1','','N.A.','Old','N.A.','SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Male','RAKESH PRASAD','7632881974','','','','SUNITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('359','2034','RITIKA KUMARI','VI','A','23','1','','N.A.','Old','N.A.','K -TYPE 206/AB GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANJAY KUMAR','9934615513','','','','VIDYUBALA SINHA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('360','2101','NANDINI KUSHWAHA','VI','A','22','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','LALJEE PRASAD ','9386138835','','','','NIRMA KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('361','2136','HARSHIKA KUMARI','VI','A','20','1','','N.A.','Old','N.A.','HATIYA TAND NEAR HANUMAN MANDIR','Jharkhand','Dhanbad','','','','','','Female','ROHIT PRASAD ','9303063379','','','','JULI DEVI','7667460969','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('362','2167','YUVRAJ KUMAR','VI','A','34','1','','N.A.','Old','N.A.','RAJA BAGAN GOMOH','Jharkhand','Dhanbad','','','','','','Male','NAVIN KUMAR SWAMI','9199491509','','','','SHOVANA SWAMI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('363','2198','MUSKAN PARWEEN ','VI','A','6','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','MD ABDUL GONI','','','','','HUMERA KHATOON','7631899405','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('364','2253','Ankit kumar Mandal','VI','A','16','1','','N.A.','Old','N.A.','gunghassa ','Jharkhand','Dhanbad','','','','','','Male','Yudhisthir Mandal','7370094548','','','','Sumitra Devi','6203289409','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('365','2259','Sujal Kumar Mandal','VI','A','24','1','','N.A.','Old','N.A.','GUNGHASSA','Jharkhand','Dhanbad','','','','','','Male','Goutam Mandal','7654536549','','','','Anita Devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('366','2296','MD UMAR ABDULLAH AYAN QURESHI','VI','A','30','1','','N.A.','Old','N.A.','RAZA BAGAN LALUDIH GOMOH','Jharkhand','Dhanbad','','','','','','Male','MD ASHRAF QURESHI','8809310585','','','','SHAHNAZ KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('367','2398','AISHA KUMARI','VI','A','37','1','','N.A.','Old','N.A.','CHIRUTAND , JITPUR','Jharkhand','Dhanbad','','','','','','Female','ESHWAR LAL SAW','9572702123','','BUSINNES ','','KAVITA DEVI','9110165972','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('368','2417','RASHI MANDAL','VI','A','19','1','','N.A.','Old','N.A.','KHESMI SHIV MANDIR GOMOH','Jharkhand','Dhanbad','','','','','','Female','SIMANT KUMAR MANDAL','9608332132','','','','LATE PUNAM MANDAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('369','2435','SOUMYA SINGH','VI','A','23','1','','N.A.','Old','N.A.','Q.NO-144/IJ, KALIPARA, GOMOH','Jharkhand','Dhanbad','','','','','','Female','SANTOSH KUMAR','7762081450','','SERVICE','','MOUSAMI KUMARI','7004863002','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('370','2460','ARPITA KUMARI','VI','A','1','1','','N.A.','Old','N.A.','AZAD NAGAR,GUNGHASA,GOMOH, BEHIND ITI COLLEGE','Jharkhand','Dhanbad','','','','','','Female','SANTOSH PRASAD','8709328518','','BUSINNES ','','RAKHI DEVI','9304401476','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('371','2477','AMIT SINGH GANDHI','VI','A','2','1','','N.A.','Old','N.A.','NAYA BAZAR, KHESMI, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','JAS VIR SINGH GANDHI','7061098850','','','','MAMTA KOUR GANDHI','7061098850','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('372','2487','AMAN KUMAR SHRMA','VI','A','3','1','','N.A.','Old','N.A.','HORIZON MOHALLA, NEAR RELIANCE TOWER, PURANA BAZAR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','MUKESH SHARMA','8210419060','','BUSINNES ','','LAXMI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('373','2497','SANDHYA KUMARI','VI','A','4','1','','N.A.','Old','N.A.','Q.NO- 201/G , DURGA PARA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SURENDRA CHAUDHARY','9799883549','','BUSINNES ','','LALITA DEVI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('374','2521','ALI HASSAN','VI','A','5','1','','N.A.','Old','N.A.','MOHANPUR , PO - TANTRI , PS - TOPCHANCHI , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. IMTIYAJ ANSARI','8789975001','','','','JABIDA KHATOON','6206255288','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('375','2548','REHAN ANSARI ','VI','A','20','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','IMTIYAZ ANSARI','7250237335','','BUSINNES ','','MUNEJA BIBI','6299461848','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('376','2559','SHARTHAK MANOJ VERMA','VI','A','26','1','','N.A.','Old','N.A.','CHIRUTAND , BISHUNPUR , HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MANOJ VERMA','9934135103','','','','SONI VERMA','6207783791','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('377','2570','AKANCHA KUMARI','VI','A','28','1','','N.A.','Old','N.A.','Q.NO - 204/G , B. TYPE, NEAR MAHILA SAMITI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','LAXMAN YADAV','7870715104','','BUSINNES ','','GAYATRI DEVI','6202418720','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('378','2574','PIYUSH KR. MANDAL','VI','A','29','1','','N.A.','Old','N.A.','KHESMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SANTOSH KR. MANDAL','8102929249','','SERVICE','','JOSNA DEVI','7004602618','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('379','2575','ANANYA KUMARI','VI','A','30','1','','N.A.','Old','N.A.','Q.NO - 333 CD , R.E COLONY GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AJAY KUMAR','7488967159','','SERVICE','','SUSHMA KUMARI','6205963291','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('380','2581','PRINCE KUMAR','VI','A','32','1','','N.A.','Old','N.A.','Q.NO - 201/D , DURGA PADA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','NILESH KUMAR','6203124962','','SERVICE','','DIMPAL DEVI','8235358452','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('381','2632','DIVYANSHU CHOUDHARY','VI','A','38','1','','N.A.','Old','N.A.','DURGA PARA , Q,NO - T/25 CD , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MANTU CHOUDHARY','8757757762','','','','ANJANA CHOUDHARY','6202665165','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('382','2637','ANSHUMAN KUMAR','VI','A','39','1','','N.A.','Old','N.A.','KHESMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','UPENDRA  KUMAR','9123205727','','BUSINNES ','','RAKHI RANI','7319887145','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('383','2647','SAMANTHA RAJ','VI','A','40','1','','N.A.','Old','N.A.','PURANA BAZAR , HAJI MOHALLA , NEAR PHONE TOWER , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANTEJ KUMAR','9835591269','','BUSINNES ','','MAMTA KUMARI','7667195400','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('384','2667','ASHISH RANJAN','VI','A','41','1','','N.A.','Old','N.A.','Q.NO - 129/AB , DURGAPADA , NEAR RLY HOSPITAL , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','SATYENDRA KR. ROY','8340314311','','SERVICE','','KAVITA KUMARI','9337972056','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('385','2729','SANRAJ KUMAR','VI','A','50','1','','N.A.','Old','N.A.','Q.NO - 182/J , DURGA PARA , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SANTOSH RAM','9939316166','','','','RAJNI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('386','2730','TUKTUK KUMARI','VI','A','51','1','','N.A.','Old','N.A.','NAYA BAZAR , GOMOH','Jharkhand','Dhanbad','','','','','','Female','MAHESH RAM','8210446509','','','','RINA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('387','1593','ABHIYANSHU  SHARMA','VII','A','23','1','','N.A.','Old','N.A.','AT-BHUYAN CHITRO PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','mohan kumar sharma','7543827727','','','','SANGEETA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('388','1606','SWASTISUNDAR  MANDAL','VII','A','1','1','','N.A.','Old','N.A.','QT-NO-65/J TYPE-1 LOCO COLONY PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','SATYA BRATA MANDAL','8757330124','','','','ANUPAMA MANDAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('389','1645','SAKCHI  KUMARI','VII','A','9','1','','N.A.','Old','N.A.','QT-NO-169/OP-DURGA PARA PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','DABLU KUMAR','9835387407','','','','bindu kumari','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('390','1672','UTTAM  MAHTO','VII','A','25','1','','N.A.','Old','N.A.','VILL-AAMTAND PO-RAMAKUNDA ,DIST-DHANBAD ,JHARKHAND, 828306','Jharkhand','Dhanbad','','','','','','Male','BHUNESHWAR MAHTO','9973833828','','','','USHA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('391','1691','GOLDEN  KUMAR','VII','A','27','1','','N.A.','Old','N.A.','QT-NO-77/N LOCO COLONY PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','INDRADEO KUMAR','9931794967','','','','SABO DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('392','1693','GUNJESH KUMAR MISHRA','VII','A','2','1','','N.A.','Old','N.A.','QTNO-T18/EF LOCO COLONY PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','GOPI KUMAR','8252281496','','','','ELISHA MISHRA','8051203311','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('393','1722','SAKSHI  KUMARI','VII','A','2','1','','N.A.','Old','N.A.','KALIPARA GOMOH  ,DHNABAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','KARAN DEV','9263777923','','','','KUMARI  MAMTA ','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('394','1725','ANGLE  KISKU','VII','A','18','1','','N.A.','Old','N.A.','T/20 K TYPE GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','YOGENDRA KISKU','8294845906','','','','PUSHPA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('395','1771','ANSHU  MANDAL','VII','A','11','1','','N.A.','Old','N.A.','VILL GUNGHASA PO GUNGHASA ,GOMOH DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','AJAY KUMAR MANDAL','8709606977','','','','KONIKA MANDAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('396','1772','YASH  KUMAR','VII','A','2','1','','N.A.','Old','N.A.','VILL-PO-GUNGHASSA GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','SRIKANT MANDAL','9525159677','','','','REENA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('397','1796','PRIYANKA  KUMARI','VII','A','7','1','','N.A.','Old','N.A.','QT-NO-T/9/C DURGA PARA PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','INDRADEO PRASAD MAHTO','9631981966','','','','SHANTI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('398','1830','SNEHA  SINGH','VII','A','28','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','SHASHI BHUSHAN SINGH','9431512063','','','','PRIYANKA SINGH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('399','1832','MD FAIZAN ANSARI','VII','A','23','1','','N.A.','Old','N.A.','AZAD NAGAR ANSARI PO-GUNGHASSA ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','MD MIRAZ ANSARI','9835597690','','','','ISHRAT JAHAN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('400','1902','OWAISH RAZA HUSSAIN','VII','A','20','1','','N.A.','Old','N.A.','LALUDIH GOMOH','Jharkhand','Dhanbad','','','','','','Male','SAHID RAZA HUSSAIN','9031998589','','','','ISHRAT JAHAN PRAVEEN','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('401','1945','EHSAAN KHAN','VII','A','10','1','','N.A.','Old','N.A.','SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Male','AKHTAR KHAN','9199432369','','','','SABANA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('402','1955','MANPREET KAUR','VII','A','7','1','','N.A.','Old','N.A.','PURANA BAZAR GOMOH','Jharkhand','Dhanbad','','','','','','Female','BALBIR SINGH','9304472134','','','','MANJEET KAUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('403','2080','Tejas raj','VII','A','5','1','','N.A.','Old','N.A.','BISHUNPUR SICKLINE GOMOH','Jharkhand','Dhanbad','','','','','','Male','Rajesh kr barnwal','9334854277','','','','kumari sneha','8271163812','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('404','2155','riya kumari','VII','A','29','1','','N.A.','Old','N.A.','amtand ramakunda ','Jharkhand','Dhanbad','','','','','','Female','suresh prasad mahto','8969597809','','','','punam kumari','6200839101','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('405','2180','HARDIK HARSH','VII','A','16','1','','N.A.','Old','N.A.','QT NO 167 /E DURGA PARA GOMOH','Jharkhand','Dhanbad','','','','','','Male','VIKASH KUMAR GUPTA','8235176636','','','','DIPIKA GUPTA','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('406','2281','Sheetal Jha','VII','A','15','1','','N.A.','Old','N.A.','qt-no 22/ef kali para gomoh','Jharkhand','Dhanbad','','','','','','Female','Sushil kumar Jha','9771445580','','','','Nilu Rani','9955306165','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('407','2288','NAPHIJ ALAM','VII','A','13','1','','N.A.','Old','N.A.','vill-Laludih po-gomoh','Jharkhand','Dhanbad','','','','','','Male','Maksud Ansari','9905706247','','','','Anisha Khatoon','7870190323','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('408','2341','Avinav Jha ','VII','A','38','1','','N.A.','Old','N.A.','Bishunpur Sickline gomoh','Jharkhand','Dhanbad','','','','','','Male','Deepak Jha','7488466534','','','','Pritee Jha','8969116664','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('409','2448','keshar kumari','VII','A','41','1','','N.A.','Old','N.A.','Khesmi,Gomoh ','Jharkhand','Dhanbad','','','','','','Female','Lalit kumar mahto','7979083273','','','','Mala Kumari','9060434332','','House Wife','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('410','2449','Ayush Kumar Mahto','VII','A','42','1','','N.A.','Old','N.A.','Khesmi, Gomoh','Jharkhand','Dhanbad','','','','','','Male','Kameshwar Mahto','','','BUSINNES ','','Usha Devi','8709686121','','House Wife','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('411','2510','SAURYA SANTOSH','VII','A','2','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','PRABHU MAHTO','7634911985','','','','POONAM KUMARI','7481039630','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('412','2534','SHOMYA KUMARI','VII','A','5','1','','N.A.','Old','N.A.','Q.NO - T/12/B , KALIPARA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','VIVEK KUMAR','8340163458','','','','SANGITA DEVI','7488657759','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('413','2547','YASMIN PARWEEN','VII','A','6','1','','N.A.','Old','N.A.','SUKUDIH, GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','AKHTAR ANSARI','7033088994','','','','AZMERI KHATOON','8340332795','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('414','2554','TANU SHREE','VII','A','28','1','','N.A.','Old','N.A.','VILL - TELKHARI , P.O - RATABAHIYAR , GIRIDIH','Jharkhand','Dhanbad','','','','','','Female','DR. BINAY KR. VAIDYA','9472721392','','','','SMT. TAPTI KUMARI','9471580194','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('415','2618','REHAN AKHTAR','VII','A','46','1','','N.A.','Old','N.A.','Q,NO - 49/AB , B.TYPE, GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. RAHBAR HAWARI','9006050937','','BUSINNES ','','SAJIDA KHATOON','6206943766','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('416','2643','MILI KUMARI','VII','A','47','1','','N.A.','Old','N.A.','Q.NO - 46/F , SICKLINE COLONY , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','PRAKASH SINGH','8709134571','','BUSINNES ','','PUNIYA KUMARI','620361139','','SERVICE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('417','2650','ADITYA RAJ','VII','A','48','1','','N.A.','Old','N.A.','AMTAND , RAMAKUNDA , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAJ KUMAR MAHTO','9608538284','','','','PUNAM KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('418','2694','ANANYA KUMARI','VII','A','49','1','','N.A.','Old','N.A.','AZAD NAGAR , NEAR NEAR ITI COLLAGE , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DEEPAK KUMAR','8789523855','','SERVICE','','SONIYA DEVI','6202682491','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('419','2739','PRIYA KUMARI','VII','A','47','1','','N.A.','Old','N.A.','LOCO BAZAR , NEAR GURUDWARA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','AJAY KUMAR','7004185083','','','','AARTI DEVI','6204949926','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('420','2749','KESHAV MAHTO','VII','A','48','1','','N.A.','Old','N.A.','VILL+POST - GUNGHASA , P.S - HARIHARPUR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SHANKAR MAHTO','9304589258','','','','LAXMI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('421','2761','SAGAR KUMAR YADAV','VII','A','50','1','','N.A.','Old','N.A.','Q.NO - A2/AB , SICKLINE , DURGA MANDAP , GOMOH','Jharkhand','Dhanbad','','','','','','Male','SHIV NANDAN YADAV','8252130266','','','','KIRAN DEVI','9771265399','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('422','2762','KARAN KUMAR','VII','A','51','1','','N.A.','Old','N.A.','Q.NO- AB/A2 , SICKLINE , DURGA MANDAP , GOMOH','Jharkhand','Dhanbad','','','','','','Male','PRAKASH YADAV','9771265399','','','','GENDIYA DEVI','8252130266','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('423','2788','SONAKSHI DAS','VII','A','52','1','','N.A.','Old','N.A.','NAYA BAZAR, KHESMI , GOMOH','Jharkhand','Dhanbad','','','','','','Female','MADHUSUDAN DAS','9939314955','','','','GUDIA RANI DAS','6200217046','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('424','2789','AYUSH VERMA','VII','A','53','1','','N.A.','Old','N.A.','RATANPUR, NEAR HANUMAN MANDIR, GOMOH','Jharkhand','Dhanbad','','','','','','Male','ARVIND KR. VERMA','7979868542','','SERVICE','','ANKITA VERMA','8235324959','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('425','2790','AKTA SHARMA','VII','A','54','1','','N.A.','Old','N.A.','ITI COLLAGE , GUNGHASA , GOMOH','Jharkhand','Dhanbad','','','','','','Female','RAMNATH SHARMA','6205127390','','','','ROSHANI SHARMA','9631341587','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('426','1100','KHUSHI  KUMARI','VIII','A','3','1','','N.A.','Old','N.A.','QT-NO-584 PAHAR TALI PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','surendra yadav','9006270046','','','','anita devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('427','1273','HARJEET  SINGH','VIII','A','12','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH NEAR GURUDWARA ,GOMOH DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','JASPAL SINGH','8579838755','','','','JASPREET KAUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('428','1280','VEER','VIII','A','2','1','','N.A.','Old','N.A.','RLY QT NO 115 KL DURGA PARA ,GOMOH DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','VIJAY KUMAR','6204255515','','','','BINDU DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('429','1301','SAMEER KUMAR MANDAL','VIII','A','12','1','','N.A.','Old','N.A.','AZAD NAGAR GUNGHASA ,GOMOH DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','  LT - RAVINDRA MANDAL','9955501877','','','','BEENA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:52','');
INSERT INTO master_student_details VALUES('430','1308','PRIYA  KUMARI','VIII','A','31','1','','N.A.','Old','N.A.','TRS  COLONY GOMOH QT-NO-569/C PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','SUDARSHAN MAHTO','9931188374','','','','PRATIMA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('431','1322','NIKHITA  CHOWDHARY','VIII','A','38','1','','N.A.','Old','N.A.','NAYA BAZAR GOMOH  ,DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','PARITOSH CHOWDHARY','9708166311','','','','SEEMA CHOWDHARY','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('432','1323','SUHANA KUMARI','VIII','A','25','1','','N.A.','Old','N.A.','HATIYA TAND LALUDIH ,GOMOH ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','NARESH PRASAD','9939316793','','','','GEETA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('433','1394','DASHAM PREET SINGH','VIII','A','6','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH ,DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','AJIT  SINGH','9546481468','','','','MANJET KOUR ','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('434','1398','RADHIKA  KUMARI','VIII','A','3','1','','N.A.','Old','N.A.','SICK LINE GOMOH Q NO A/51/C ,GOMOH DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','rajeev kumar ram','9341056425','','','','moni devi','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('435','1473','ADITYA KUMAR JHA','VIII','A','11','1','','N.A.','Old','N.A.','VILL-BISHUNPUR SICKLINE PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','TEJ NARAYAN JHA','9934393992','','','','RITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('436','1482','TOUFIQUE  AZZAKI','VIII','A','37','1','','N.A.','Old','N.A.','LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','SAHABUDDIN MANSURI','9608910170','','','','SABIHA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('437','1491','SAMIR  PRASAD','VIII','A','10','1','','N.A.','Old','N.A.','SHARMA COLONY SICKLINE GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','RAKESH PRASAD','8294092872','','','','SUNITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('438','1497','NAVYA  BHARTI','VIII','A','28','1','','N.A.','Old','N.A.','AT-PO-GUNGHASSA DIST-DHANBAD ,DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','1970-01-01','','Male','NABIN KUMAR','9155512384','','','','NITU RANI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('439','1601','LAXMAN  KUMAR','VIII','A','19','1','','N.A.','Old','N.A.','AT-BHUYAN CHITRO PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','KISHOR BARAHAI','8809736732','','','','SARITA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('440','1605','KHUSBU  MANDAL','VIII','A','30','1','','N.A.','Old','N.A.','AT-KHESHMI PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','PAWAN MANDAL','9334399183','','','','JOSHNA DEVI','8434531921','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('441','1613','ROHIT  KUMAR','VIII','A','27','1','','N.A.','Old','N.A.','QT-NO-21/CD KALI PARA PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 0828401','Jharkhand','Dhanbad','','','','','','Male','RAM CHANDRA GOPE','7250275830','','','','LAXMI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('442','1622','SHWETA  SINGH','VIII','A','20','1','','N.A.','Old','N.A.','AT-LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Female','ARUN KUMAR SINGH','9430706176','','','','CHITRA REKHA SINGH','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('443','1682','MD FARHAN QURESHI','VIII','A','37','1','','N.A.','Old','N.A.','AT-LOCO BAZAR GOMOH PO-GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','MD FIROZ','8271334965','','','','SALMA KHATOON','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('444','1799','ADITYA  RAJ','VIII','A','40','1','','N.A.','Old','N.A.','QT-NO B/9/EF   MAHILA SMITI B-TYPE GOMOH ,DIST-DHANBAD ,JHARKHAND, 828401','Jharkhand','Dhanbad','','','','','','Male','AJAY KUMAR RAJAK','9470379310','','','','PUNAM KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('445','1972','VEER KUMAR RAJ','VIII','A','17','1','','N.A.','Old','N.A.','LOCO COLONY GOMOH','Jharkhand','Dhanbad','','','','','','Male','KALI CHARAN','9835529120','','','','CHANDA RANI DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('446','2013','SANJEEV KUMAR','VIII','A','38','1','','N.A.','Old','N.A.','QT-NO 435/AB STREET-NO-02','Jharkhand','Dhanbad','','','','','','Male','ARVIND KUMAR','8863880613','','','','NAINA DEVI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('447','2245','Prachi','VIII','A','20','1','','N.A.','Old','N.A.','vill+po=gunghassa ','Jharkhand','Dhanbad','','','','','','Male','Jangbahadur Mandal','6203289409','','AGRICULTURE','','Pavitra Devi','9931143519','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('448','2362','Arnav Umang','VIII','A','43','1','','N.A.','Old','N.A.','Subhash Nagar gomoh','Jharkhand','Dhanbad','','','','','','Male','Awadhesh Kumar Mishra','7847807609','','','','Abhilasha kumari','9430036812','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('449','2441','ADITYA RAJ','VIII','A','45','1','','N.A.','Old','N.A.','SICKLINE, BISHANPUR , GOMOH','Jharkhand','Dhanbad','','','','','','Male','PRASHANT KR. BARNWAL','9386345921','','BUSINNES ','','MADHU DEVI','7480022322','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('450','2450','PRASHANT KUMAR','VIII','A','32','1','','N.A.','Old','N.A.','B.N.R. COLONY Q.NO. CW/61A','Jharkhand','Dhanbad','','','','','','Male','SUCHIT KUMAR','7870042393','','','','SUNITA DEVI','8789934586','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('451','2472','PAWAN KUMAR','VIII','A','1','1','','N.A.','Old','N.A.','Q.NO 47/C, SICKLINE, NEAR4 KALI MANDIR, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','ASHIM GHOSH','6201005146','','SERVICE','','LAXMI DEVI','8863042917','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('452','2478','GURMEET SINGH GANDHI','VIII','A','2','1','','N.A.','Old','N.A.','NAYA BAZAR, KHESMI, GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','JAS VIR SINGH GANDHI','7061098850','','','','MAMTA KOUR GANDHI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('453','2489','REHAN HASSAN','VIII','A','3','1','','N.A.','Old','N.A.','Q.NO. 42/C , SICKLINE , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MODASSIR HASSAN','9113434711','','BUSINNES ','','HAZRA KHATOON','6202324522','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('454','2490','AMIT KUMAR KUSHWAHA','VIII','A','4','1','','N.A.','Old','N.A.','KHARIO , MAHUL TAND, KHARIO , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','RAMESH KR. KUSHWAHA','6299141593','','','','SHILA DEVI','7543827502','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('455','2528','ANANYA VISHWAKARMA','VIII','A','5','1','','N.A.','Old','N.A.','P.N.M. COLLEGE ROAD , KHESMI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','GOVINDA KR. VISHWAKARMA','8409735333','','','','JYOTI DEVI','9835997666','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('456','2551','SONI KUMARI','VIII','A','26','1','','N.A.','Old','N.A.','GUNGHASA , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DABLU KR. MANDAL','7699932430','','','','KHOMA DEVI','9006861724','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('457','2607','ADANAN HUSSAIN','VIII','A','46','1','','N.A.','Old','N.A.','SICKLINE , BISHUNPUR , GOMOH, DHANBAD','Jharkhand','Dhanbad','','','','','','Male','MD. FAZAL HUSSAIN','9386221020','','','','SHABANAM','8409384521','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('458','2624','SOHANI KOUR','VIII','A','48','1','','N.A.','Old','N.A.','LOCO BAZAR , GURUDWARA BUILDING GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','DAYAL SINGH','9135743867','','','','AARTI KOUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('459','2625','SHYAM SINGH','VIII','A','49','1','','N.A.','Old','N.A.','LOCO BAZAR , GURUDWARA BUILDING GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','DAYAL SINGH','9135743867','','','','AARTI KOUR','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('460','2660','VEDANSH PATHAK','VIII','A','54','1','','N.A.','Old','N.A.','AZAD NAGAR , GUNGHASA , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','VED PRAKASH PATHAK','','','','','JYOTI KUMARI','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('461','2670','KANCHAN KUMARI','VIII','A','55','1','','N.A.','Old','N.A.','Q.NO - 170 / CD , B- TYPE  , MAHILA SAMITI , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','ROHIT YADAV','9708256272','','SERVICE','','RENU DEVI','9693744836','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('462','2685','ANANYA SANDIP SHARMA','VIII','A','56','1','','N.A.','Old','N.A.','BISHUNPUR , P.S - HARIHARPUR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Female','SANDIP SHARMA','7488380220','','SERVICE','','PRIYA SHARMA','8261960321','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('463','2700','YASH RAJ','VIII','A','58','1','','N.A.','Old','N.A.','LOCO BAZAR , SHIV MANDIR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','','','','Male','CHANCHAL KUMAR','8789778114','','SERVICE','','PRITY KUMARI','6202951507','','SERVICE','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('464','2823','MD ASIF','II','A','','1','','N.A.','New','N.A.','Q.NO- 569 A, TRS COLONY, GOMOH , DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2015-12-03','','Male','MD MUSTAKIM','8409309977','','RLY SERVICE','','FATMA KHATOON','72092428899','','HOUSE WIFE','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('465','2826','ADHVIK GUPTA','NURSERY','A','','1','','OBC','New','N.A.','Q.NO- 113/M , LOCO COLONY , GOMOH , DHANBAD','','GOMOH','','','','2019-10-20','','Male','ANAND GUPTA','6200796915','','PVT SERVICE','','KHUSHBOO GUPTA','9572671846','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('466','2827','SHIVE MURAT SINGH','L.K.G','A','','1','','GENERAL','New','N.A.','HATIA TAND, LOCO BAZAR, GOMOH , DHANBAD , JHARKHAND','','GOMOH','','','','2019-11-02','','Male','RAJAN SINGH','7903036349','','GOVT. SERVICE','','HEMA DEVI','','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('467','2830','ARISH ALAM','NURSERY','A','','1','','GENERAL','New','N.A.','LOCO BAZAR, MASJID GALI , GOMOH , DHANBAD , JHARKHAND, PIN CODE - 828401','','GOMOH','','','','2019-12-21','','Male','MD. MUDASSAR','8252938963','','PVT. JOB','','RAJIA SULTANA','7903681230','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('468','2831','SYED ABDUL AHAD','NURSERY','A','','1','','GENERAL','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2020-01-08','','Male','SYED WAQUARE ALAM','7004160378','','PVT JOB','','NEHA SIDDIQUI','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('469','2832','MOHAMMD UZAIR ANSARI','NURSERY','A','','1','','OBC','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2020-08-10','','Male','MOHAMMAD SAMIR ANSARI','6206653873','','BUSINESS','','SHAHEEN PARWEEN','','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('470','2833','SYED SHADAN ALAM','NURSERY','A','','1','','GENERAL','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2020-08-27','','Male','SYED SARWAR ALAM','7543930825','','PVT JOB','','NAZIYA PERWEEN','6299740428','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('471','2834','TANU KUMARI','III','A','','1','','OBC','New','N.A.','AZAD NAGAR , GUNGHASA ,GOMOH, DHANBAD, JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2015-06-10','','Male','VARUN KANT KUMAR','7759050311','','','','SONI KUMARI','7462003219','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('472','2835','MD ATIF KHAN','NURSERY','A','','1','','GENERAL','New','N.A.','LOCO BAZAR , NEAR MASJID GALI, GOMOH, DHANBAD , JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2020-01-01','','Male','MD ASHIF KHAN','6204171547','','','','NAZISH KHANAM','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('473','2840','AARADHYA MEHTA','NURSERY','A','','1','','OBC','New','N.A.','Q.NO- 49 C/D, B.TYPE RAILWAY COLONY GOMOH, DHANBAD, JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2021-04-06','','Male','YOGENDRA KUMAR','797272882','','RLY SERVICE','','POOJA KUMARI','7765939739','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('474','2841','ALEENA ROSE','L.K.G','A','','1','','MUSLIM','New','N.A.','RAJA BAGAN LALUDIH, GOMOH, JHARKHAND','','GOMOH','','','','2019-04-20','','Male','MD. MIRAJUDDIN ANSARI','9835582402','','','','RIZWANA MOSHAHID','8210958193','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('475','2848','UMA SHANKAR SINGH','III','A','','1','','GENERAL','New','N.A.','GUNGHASA, HARIHARPUR, GOMOH, DHANBAD, PIN CODE - 828401','','GOMOH','','','','2016-06-02','','Male','PARAS SINGH','9931124821','','CCL','','RENU DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('476','2842','JAGRIT SHARMA','NURSERY','A','','1','','OBC','New','N.A.','Q.NO- 209/EF , LOCO COLONY , GOMOH , DHANBAD , JHARKHAND, PIN CODE - 828401','','GOMOH','','','','2020-08-30','','Male','GANESH SHARMA','9199178065','','','','AARTI DEVI','8210668464','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('477','2843','SHRISHTI PATEL','PRE - NURSERY ','A','','1','','OBC','New','N.A.','Q.NO- 558/A , SHAHEED GADDA , SOUTH COLONY , GOMOH, JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2020-12-15','','Female','SANDIP PATEL','9135680225','','RLY SERVICE','','BEAUTI PATEL','9631257488','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('478','2828','SHIVANK GUPTA','L.K.G','A','','1','','GENERAL','New','N.A.','LOCO BAZAR, NEAR GURUDWARA , GOMOH , DHANBAD , JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2020-05-02','','Male','MANHAR KUMAR GUPTA','8235326931','','BUSINESS','','SHIVANI GUPTA','6206958161','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('479','2829','RIYANSHU MANDAL','NURSERY','A','','1','','OBC','New','N.A.','GUNGHASA , GOMOH , DHANBAD , JHARKHAND , PIN - CODE- 828401','','GOMOH','','','','2020-09-02','','Male','CHANDI KUMAR MANDAL','6200494659','','PVT. SERVICE','','LAXMI MANDAL','9771194408','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('480','2836','OM KUMAR','NURSERY','A','','1','','OBC','New','N.A.','KHESHMI, GOMOH, TOPCHANCHI, DHANBAD , JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2019-12-10','','Male','MAHESHWAR PRASAD MAHATO','7004125366','','PVT SERVICE','','SANJU KUMARI','7050929613','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('481','2837','ROSHAN MANDAL','III','A','','1','','OBC','New','N.A.','GUNGHASA, P.S- GOMOH, DHANBAD, JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2014-09-02','','Male','DHANANJAY MANDAL','8826735330','','PVT WORKER','','SUNITA DEVI','8851212027','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('482','2838','ADARSH KUMAR','VII','A','','1','','OBC','New','N.A.','TEHARATAND , LALIDIH , GOMOH , JHARKHAND , PIN CODE - 828401','','GOMOH','','','','1970-01-01','','Male','DHANESHWAR HAZAM','9608354050','','','','REENA DEVI','6206598963','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('483','2839','VAISHNAVI ARYA','NURSERY','A','','1','','OBC','New','N.A.','NAYA TOLA KHARIO, JAGGUMORE , JHARKHAND , PIN CODE- 828306','','KHARIO','','','','1970-01-01','','Male','SITARAM PRASAD','7004224434','','BUSINESS','','PUJA KUMARI','7004171734','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('484','2844','AMYRA QURESHI','PRE - NURSERY ','A','','1','','OBC','New','N.A.','LOCO BAZAR, NEAR BIJLI OFFICE , GOMOH, DHANBAD, PIN CODE - 828401','','GOMOH','','','','2020-08-11','','Female','MD TOFFIQUE QURESHI','8825302778','','BUSINESS','','RESHMA PARWEEN','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('485','2845','DEVANK SINHA','III','A','','1','','GENERAL','New','N.A.','NEAR KALI MANDIR , NAYA BAZAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2016-09-30','','Male','DEENBANDHU NATH SINHA','8252889968','','','','RANJANA KUMARI','6201682459','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('486','2846','RYAN KUMAR','PRE - NURSERY ','A','','1','','OBC','New','N.A.','Q.NO- 54/G , KALI PARA GOMOH DHANBAD , PIN CODE - 828401','','GOMOH','','','','2021-03-08','','Male','PRAFUL KUMAR','8292009410','','','','RUPA KUMARI','7903088287','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('487','2847','ARYAN KUMAR','II','A','','1','','SC','New','N.A.','Q.NO - 115/MN , DURGA PARA , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2016-11-07','','Male','SANJAY KUMAR','8789890978','','','','SARITA DEVI','7050821017','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('488','2849','HARSHIKA KUMARI','U.K.G','A','','1','','SC','New','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2019-07-22','','Male','LATE VIKASH KUMAR','8804093565','','','','RINA KUMAR','7979919119','','RLY SERVICE','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('489','2850','HARSHIT KUMAR','III','A','','1','','SC','New','N.A.','SUBASH NAGAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2016-08-23','','Male','LATE - VIKASH KUMAR','','','','','RINA KUMARI','7979919119','','RLY SERVICE','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('490','2851','AYUSHI MAHTO','L.K.G','A','','1','','OBC','New','N.A.','JUNGLE KOTHI, GOMOH , DHANBAD, PIN CODE- 828401','','GOMOH','','','','2019-11-16','','Male','RAJENDRA PRASAD MAHTO','8789029530','','GOVT. TEACHER','','MEENA MAHTO','8789908766','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('491','2852','SATYAM KUMAR','L.K.G','A','','1','','OBC','New','N.A.','LOCO BAZAR, SHIV MANDIR GALI , GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2019-05-22','','Male','RAMANAND SAW','6205508513','','PVT JOB','','MEENA KUMARI','8294253526','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('492','2853','ANSH KUMAR','PRE - NURSERY ','A','','1','','OBC','New','N.A.',' Q.NO- 45/AB, KALI PARA, GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2021-06-07','','Male','SURESH KUMAR','6203949773','','RLY SERVICE','','DOLI DEVI','7479899457','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('493','2854','ADITYA KUMAR','III','A','','1','','GENERAL','New','N.A.','Q.NO- 20/B , B.TYPE RLY COLONY, GOMOH, DHANBAD , PIN CODE- 828401','','GOMOH','','','','2017-01-13','','Male','ARVIND SINGH','9504656797','','','','INDU DEVI','7004726366','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('494','2855','NIRAV KUMAR SAW','L.K.G','A','','1','','OBC','New','N.A.','HAZI MOHALLA , PURANA BAZAR , GOMOH, DHANBAD , PIN CODE- 828401','','GOMOH','','','','1970-01-01','','Male','GANESH KUMAR','8789742690','','','','KAJAL KUMARI','8809011266','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('495','2856','NAINA KUMARI','I','A','','1','','OBC','New','N.A.','HAZI MOHALLA , PURANA BAZAR , GOMOH, DHANBAD , PIN CODE- 828401','','GOMOH','','','','2018-09-15','','Male','GANESH KUMAR','8789742690','','','','KAJAL KUMARI','8809011266','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('496','2857','ANUSHKA DAS','VIII','A','','1','','SC','New','N.A.','RETAIRED COLONY , JITPUR, GOMOH, DHANBAD , PIN CODE - 828401','','GOMOH','','','','2012-06-17','','Male','KUNAL DAS','7717773821','','','','SHARDA DAS','9386899917','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('497','2858','NAMAN GUPTA','VIII','A','','1','','OBC','New','N.A.','LAXMIPUR , SICKLINE, GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2010-09-18','','Male','RANJIT KUMAR GUPTA','7368005565','','BUSINESS','','RINA GUPTA','7061072705','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('498','2870','RAUNAK RAJ','U.K.G','A','','1','','GENERAL','New','N.A.','NAYA TOLA KHARIO, JAGGUMORE , JHARKHAND , PIN CODE- 828306','','GOMOH','','','','2019-04-09','','Male','SUDESH KUMAR VARNWAL','8651855185','','BUSINESS','','RINA DEVI','6206867476','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('499','2871','ARPITA KUMARI','IV','A','','1','','GENERAL','New','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2014-12-06','','Male','AJIT KUMAR','7004339971','','BUSINESS','','SANDHYA KUMARI','7004062849','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('500','2872','ABIJEET KUMAR','VI','A','','1','','GENERAL','New','N.A.','SUBHASH NAGAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2013-02-02','','Male','AJIT KUMAR','7004339971','','BUSINESS','','SANDHYA KUMARI','7004062849','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('501','2859','MD FAIZAN QURAISHI','III','A','','1','','OBC','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2016-05-05','','Male','MD FIROZ','9798020301','','BUSINESS','','SALMA KHATOON','7070185415','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('502','2860','AYESHA','I','A','','1','','OBC','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2018-06-10','','Male','MD FIROZ','9798020301','','BUSINESS','','SALMA KHATOON','7070185415','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('503','2861','ANSH MANDAL','U.K.G','A','','1','','OBC','New','N.A.','SUKUDIH , GOMOH, GUNGHASA, TOPCHANCHI, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2019-05-19','','Male','SAMIR KUMAR MANDAL','9798717398','','FARMER','','YASHODA KUMARI','7808809086','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('504','2866','RUDRA KUMAR','NURSERY','A','','1','','SC','New','N.A.','LOCO COLONY , GOMOH, DHANBAD,PIN CODE- 828401','','GOMOH','','','','2020-03-13','','Male','KARAN KUMAR HARI','9155175819','','PVT JOB','','NANDINI DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('505','2867','RUHI KUMARI','III','A','','1','','OBC','New','N.A.','HAZI MOHALLA , PURANA BAZAR , GOMOH, DHANBAD , PIN CODE- 828401','','GOMOH','','','','2016-08-28','','Male','MAHESH SAW','7004658776','','BUSINESS','','PRIYA DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('506','2869','AVIRAJ BANERJEE','NURSERY','A','','1','','GENERAL','New','N.A.','R.E.COLONY, JITPUR, PURANA BAZAR, GOMOH, JHARKHAND','','GOMOH','','','','2020-09-09','','Male','ASHOK BANERJEE','7903705996','','','','MUNMUN ROY','7903705996','','RLY SERVICE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('507','2862','RIDDHI KUMARI','NURSERY','A','','1','','OBC','New','N.A.','RAJABAGAN LALUDIH, GOMOH , JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2020-11-13','','Male','BHOLA KR. SHARMA','7004171688','','BUSINESS','','MANISHA KUMARI','9693082024','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('508','2863','SUNAINA KUMARI','V','A','','1','','OBC','New','N.A.','GUNGHASA, NEAR HARI MANDIR, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2014-01-14','','Male','MANTOSH MANDAL','8210144661','','BUSINESS','','MINA DEVI','9525754468','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('509','2868','SHEZAN KHAN','PRE - NURSERY ','A','','1','','MUSLIM','New','N.A.','LOCO BAZAR , MASJID GALI , GOMOH , DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','1970-01-01','','Male','SHAHNAWAZ KHAN','8789137291','','BUSINESS','','AFREEN PARWEEN','8409120916','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('510','2864','YAKSHIT SINGH','II','A','','1','','GENERAL','New','N.A.','KHESMI , NEAR GAS GO DOWN, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2017-03-13','','Male','JITENDRA KUMAR','9523674700','','PVT JOB','','MANJUSHA SINGH','7061388876','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('511','2865','TRISHA PARJAPATI','I','A','','1','','OBC','New','N.A.','Q.NO-172/AB, SAHEB COLONY, GOMOH, DHANBAD , PIN CODE- 828401','','GOMOH','','','','2017-12-14','','Male','MANTU KUMAR','','','','','SAVITA KUMARI','8340344505','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('512','2882','SONU MANDAL','III','A','','1','','HINDU','New','N.A.','GUNGHASA, GOMOH, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2014-11-30','','Male','DINESH MANDAL','7047559444','','','','ANJU DEVI','9341907607','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('513','2883','MAYANK MANDAL','NURSERY','A','','1','','HINDU','New','N.A.','GUNGHASA, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2018-02-13','','Male','SURESH MANDAL','8431383258','','LABOUR','','TARA DEVI','7909061561','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('514','2873','VISHNU DUTTA','I','A','','1','','OBC','New','N.A.','NAYA BAZAR, GOMOH, DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2017-10-07','','Male','UTTAM DUTTA','7209396953','','','','LAKHI DATTA','8167532828','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('515','2887','JANMIT KAUR GANDHI','NURSERY','A','','1','','SIKH','New','N.A.','NAYA BAZAR, GOMOH, DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2019-12-26','','Male','JASVIR SINGH','7061098850','','PVT JOB','','MAMTA KOUR','6207590907','','HOUSE WIFE','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('516','2874','INAYAT FATIMA','I','A','','1','','GENERAL','New','N.A.','RAGA BAGAN, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2017-06-25','','Male','SAJJAD ALAM','7488754136','','PVT SERVICE','','KAYNAT','6299937272','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('517','2875','ROSHANI','I','A','','1','','SC','New','N.A.','Q.NO- 115/MN, DURGA PARA, GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2017-10-12','','Male','SANJAY KUMAR','7654610686','','PVT JOB','','SARITA DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('518','2876','SURAJ MANDAL','V','A','','1','','OBC','New','N.A.','AZAD NAGAR, GUNGHASA, GOMOH, JHARKHAD, PIN CODE- 828401','','GOMOH','','','','2013-07-08','','Male','KALOCHAND MANDAL','7870560455','','PVT WORKER','','GUDIA DEVI','6205530949','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('519','2877','PHATMA KHATOON','I','A','','1','','OBC','New','N.A.','QR.NO- T19/B , DURGA PARA, GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2017-06-14','','Male','MD. GULAM SARWAR','9636945588','','RLY SERVICE','','KHUSHBOO','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('520','2878','MD. FAIZAN KAUSAR','VIII','A','','1','','OBC','New','N.A.','AZAD NAGAR , GUNGHASA ,GOMOH, DHANBAD, JHARKHAND , PIN CODE - 828401','','GOMOH','','','','2011-05-11','','Male','DANISH KAUSER','7488145600','','PVT TEACHER','','NAJRA BEGUM','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('521','2879','TEJAS KUMAR','NURSERY','A','','1','','HINDU','New','N.A.','Q.NO- 40/KL , KALI PARA, GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2019-10-16','','Male','DHARMENDRA PASWAN','8210310716','','RLY SERVICE','','RUBI KUMARI','6202288472','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('522','2880','RISHANK RAJ','NURSERY','A','','1','','HINDU','New','N.A.','Q.NO-115/CD , DURGA PARA, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2019-10-30','','Male','AWENDRA KUMAR','8709702386','','','','PUNAM KUMARI','8434772824','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('523','2881','SHOURYA VARDHAN','L.K.G','A','','1','','HINDU','New','N.A.','SICKLINE , GOMOH, DHANBAD, PIN CODE-828401','','GOMOH','','','','2019-02-21','','Male','RAMASHISH','8102928771','','','','TRIPTY KUMARI','6201991144','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('524','2884','ABHAY KUMAR','NURSERY','A','','1','','HINDU','New','N.A.','Q.NO- 263/A , R.E.COLONY, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2020-08-10','','Male','PRADEEP KUMAR MAHATO','7992302471','','RLY SERVICE','','CHINTA KUMARI','8271958022','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('525','2901','MD FAKHRUDDIN','VIII','A','','1','','HINDU','New','N.A.','PURANA BAZAR, CHAMRA GODDAM, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2011-12-15','','Male','MD SAMSUL ANSARI','7004708978','','','','SAFURAN KHATOON','9264295882','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('526','2902','MUSKAN KUMARI','I','A','','1','','HINDU','New','N.A.','NAYA BAZAR, KHESMI , GOMOH, DHANBAD, PIN CODE- 828401','','GOMOH','','','','2018-02-03','','Male','KAPIL MUNI','8340695853','','','','PUSHPA KUMARI','8210732322','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('527','2885','VARUN KUMAR MANDAL','NURSERY','A','','1','','HINDU','New','N.A.','KHESMI , GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2019-10-18','','Male','SUMAN KUMAR MANDAL','7870256984','','','','RUMA KUMARI','8252735964','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('528','2886','VIVAAN MANDAL','NURSERY','A','','1','','HINDU','New','N.A.','KHESMI , GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2019-09-01','','Male','LAKSHMI KANT MANDAL','7050149140','','PVT JOB','','LAXMI KUMARI','7488248972','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('529','2888','SAMUEL ZAHAN','PRE - NURSERY ','A','','1','','MUSLIM','New','N.A.','LOCO COLONY, GOMOH, P.S- HARIHARPUR, DIST- DHANBAD','','GOMOH','','','','2020-08-20','','Male','MD. SAMIM ALAM','8092501086','','','','JUHI KHATOON','9608859841','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('530','2889','NANDAN KUMAR','II','A','','1','','N.A.','New','N.A.','LOCO BAZAR, NEAR SHIV MANDIR, GOMOH , DHANBAD , PIN CODE- 828401','','GOMOH','','','','2014-03-21','','Male','PRADIP PRASAD','9162407321','','','','KANCHAN DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('531','2890','RAJ KUMAR','I','A','','1','','HINDU','New','N.A.','LOCO BAZAR, NEAR SHIV MANDIR, GOMOH , DHANBAD , PIN CODE- 828401','','GOMOH','','','','2016-05-27','','Male','PRADIP PRASAD','9162407321','','','','KANCHAN DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('532','2905','KITTU KUMARI','L.K.G','A','','1','','HINDU','New','N.A.','Q.NO- 331/AB, R.E. COLONY, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2018-04-06','','Female','CHITRANJAN KUMAR','8789934586','','FARMER','','RIMA KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('533','2891','AAYAT KHAN','II','A','','1','','MUSLIM','New','N.A.','MANSURI MOHALLAH, LALUDIH, GOMOH','','GOMOH','','','','2016-08-02','','Male','SHAMSHER KHAN','9693508610','','BUSINESS','','SULTANA PRAVEEN','6205454638','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('534','2892','RANVEER LUGUN','V','A','','1','','Christian','New','N.A.','SUBASH NAGAR , GOMOH , DHANBAD , PIN CODE - 828401','','GOMOH','','','','2014-10-11','','Male','SHASHI KANT LUGUN','8340320734','','PVT JOB','','ANNU KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('535','2893','FAIZ RZA','NURSERY','A','','1','','MUSLIM','New','N.A.','HATA , GOMOH, ABDULLA COLONY, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','1970-01-01','','Male','MANSUR ANSARI','9031797955','','SBI GUARD','','RUMANA PARVEEN','7011161528','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('536','2894','VAISHNAVI','NURSERY','A','','1','','HINDU','New','N.A.','Q.NO- 78/H, LOCO COLONY , GOMOH, DHANBAD , JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2021-05-31','','Male','BIBEK KUMAR','7004382217','','RLY SERVICE','','KIRAN KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('537','2895','VISHAL KUMAR','PRE - NURSERY ','A','','1','','HINDU','New','N.A.','KHESMI, NEAR LIC OFFICE, GOMOH, DHANBAD , JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2020-02-04','','Male','AJAY KUMAR MAHATO','6204417920','','','','NITU KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('538','2896','ANISH FATMA HASAN','PRE - NURSERY ','A','','1','','MUSLIM','New','N.A.','Q.NO- A/41, SICKLINE, NEAR KALI MANDIR, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2022-05-05','','Male','MODASSIR HASAN','9431339032','','PVT. SERVICE','','HAJARA KHATOON','9113434711','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('539','2897','ABHIYANS KUMAR SINHA','NURSERY','A','','1','','GENERAL','New','N.A.','Q.NO- 61/J, LOCO COLONY , GOMOH, DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2021-01-25','','Male','ROHIT KUMAR SINHA','9631310269','','RLY SERVICE','','NEHA SINHA','6203669947','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('540','2898','RAJNI KUMARI','VI','A','','1','','HINDU','New','N.A.','Q.NO- 51/C, SICKLINE COLONY, BISHUNPUR, GOMOH, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2011-05-19','','Male','RAJIV KUMAR RAM','9341056425','','RLY SERVICE','','MONI DEVI','9771288112','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('541','2899','SNEHA KUMARI','IV','A','','1','','HINDU','New','N.A.','Q-NO- 51/C , SICKLINE COLONY, BISHUNPUR, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2013-08-22','','Male','RAJIV KUMAR RAM','9341056425','','RLY SERVICE','','MONI DEVI','9771288112','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('542','2900','ABHINAV KUMAR SINGH','U.K.G','A','','1','','HINDU','New','N.A.','Q.NO- 203/D, SHUKLA MORE GOMOH, DHANBAD, JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2018-03-24','','Male','PACHCHU SINGH','9102238987','','','','DURGAWATI KUMARI','9334108290','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('543','2903','SYED KAMRAN ANWAR','II','A','','1','','MUSLIM','New','N.A.','LOCO BAZAR, MASJID GALI , GOMOH , DHANBAD , JHARKHAND, PIN CODE - 828401','','GOMOH','','','','2016-06-22','','Male','SYED ANWAR ALAM','9934135890','','BUSINESS','','RAHAT SABA','7543930825','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('544','2904','SAMARTH KUMAR','L.K.G','A','','1','','HINDU','New','N.A.','SHIV MANDIR GALI, PURANA BAZAR, GOMOH, DHANBAD, JHARKHAND, PIN CODE - 828401','','GOMOH','','','','2020-10-01','','Male','MANISH KUMAR','9341919437','','BUSINESS','','SARITA KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('545','2906','ANUKA BHARTI','NURSERY','A','','1','','HINDU','New','N.A.','LOCO COLONY, Q.NO- T/16/AB, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2020-05-05','','Female','RAJU PRASAD','7004671554','','PVT JOB','','SUMITRA KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('546','2909','AAVYA GUPTA','NURSERY','A','','1','','OBC','New','N.A.','LOCO BAZAR, NEAR GURUDWARA, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2021-01-23','','Female','AMIT KUMAR','7257054850','','','','RINKI KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('547','2910','SHIVAY THAKUR ','PRE - NURSERY ','A','','1','','OBC','New','N.A.','LOCO BAZAR, NEAR GURUDWARA , GOMOH , DHANBAD , JHARKHAND , PIN CODE- 828401','','GOMOH','','','','2020-05-19','','Male','DHANANJAY THAKUR','6201260824','','','','ANITA KUMARI','9931719165','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('548','2911','MANAS KUMAR JHA','I','A','','1','','GENERAL','New','N.A.','B.TYPE COLONY, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2017-06-26','','Male','RABINDRA KUMAR JHA','6202127171','','','','MAMTA JHA','7091317558','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('549','2907','SURVANDITA SINGH','NURSERY','A','','1','','GENERAL','New','N.A.','Q.NO- 433/GH, STREET -05, SOUTH COLONY, GOMOH, DHANBAD, JHARKHAND, PINCODE- 828401','','GOMOH','','','','2020-08-10','','Male','DURGESH KUMAR. SINGH','9771445594','','','','NIDHI SINGH','8090680688','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('550','2908','AKRITI MAHTO','II','A','','1','','OBC','New','N.A.','SICKLINE, BISHNPUR, GOMOH, DHANBAD, JHARKHAND, PIN CODE- 828401','','GOMOH','','','','2016-10-10','','Male','BINOD PRASAD MAHTO','6200189881','','','','NANKI DEVI','9973850232','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('551','2912','ARAV KUMAR','L.K.G','A','','1','','OBC','New','N.A.','Q.NO- 366/AB, NORTH FILTER HOUSE, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','1970-01-01','','Male','MANOJ KUMAR','7091576058','','','','SUMAN DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('552','2913','NIKHIL','V','A','','1','','OBC','New','N.A.','Q.NO- 366/AB, NORTH FILTER HOUSE, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2013-09-14','','Male','MANOJ KUMAR','7091576058','','RLY SERVICE','','SUMAN DEVI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('553','2914','SANDEEP MANDAL','II','A','','1','','OBC','New','N.A.','Q.NO- 147/CD, KALI PARA GOMOH, DHANBAD, JHARKHAND, 828401','','GOMOH','','','','2016-06-22','','Male','MANOJ MANDAL','9113353361','','','','MAYANA KUMARI','8521463928','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('554','2915','SALEHA NAZMI','VI','A','','1','','N.A.','New','N.A.','LALUDIH, HARIHAPUR, GOMOH, DHANBAD, 828401','','GOMOH','','','','2012-11-02','','Male','MD AFZAL HUSSAIN','6299251244','','IMAMAT','','KOUSAR JAHAN','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('555','2916','KUNAL KUMAR','PRE - NURSERY ','A','','1','','OBC','New','N.A.','SICKLINE, BISHNPUR, HARIHARPUR, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2022-02-21','','Male','RAJENDRA KUMAR RAM','9234854094','','','','SANGITA KUMARI','8789227969','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('556','2917','EKANSH SRIVASTAVA','U.K.G','A','','1','','GENERAL','New','N.A.','LOCO BAZAR, NEAR SHIV MANDIR, GOMOH , DHANBAD , PIN CODE- 828401','','GOMOH','','','','2019-03-27','','Male','GAUTAM KUMAR','6203692109','','GOVT. SERVICE','','VISHAKHA SRIVASTAVA','','','HOUSE WIFE','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('557','2918','AAFIYA NAAZ ','L.K.G','A','','1','','OBC','New','N.A.','VILL- LALUDIH , GOMOH , DHANBAD , JHARKHAND- 828401','','GOMOH','','','','2019-08-06','','Female','MOJAHID RAZA HUSSAIN','7004723501','','','','SHABANA PARVEEN','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('558','2919','HARSH RAJ','U.K.G','A','','1','','OBC','New','N.A.','HAITA TAND, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2019-02-08','','Male','HARENDRA KUMAR','9508923315','','','','ANJU KUMARI','8210950580','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('559','2920','AYUSHI PRIYA','V','A','','1','','OBC','New','N.A.','HAITA TAND, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2014-08-23','','Male','HARENDRA KUMAR','9508923315','','','','ANJU KUMARI','8210550580','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('560','2921','SWARIT KUMAR','VI','A','','1','','GENERAL','New','N.A.','ADARSH NAGAR, BEHIND I.T.I COLLEGE, GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2013-11-14','','Male','DR. SUPRATIM CHOUDHURY','8102833286','','PRINCIPAL','','DIPA KUMARI','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('561','2922','DIVYANSHU MARANDI','PRE - NURSERY ','A','','1','','ST','New','N.A.','SUBHASH NAGAR, GOMOH, DHANBAD, JHARKHAND-828401','','GOMOH','','','','2020-05-23','','Male','BINOD KUMAR MARANDI','9113401162','','','','SONI KUMARI TUDU','','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('562','2923','AYUSH SAW','III','A','','1','','OBC','New','N.A.','GUNGHASA, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2016-07-12','','Male','SANJAY SAW','9204529260','','','','KUMARI MADHU PRIYA','6299835273','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('563','2924','KUMAR SURYANSH','II','A','','1','','GENERAL','New','N.A.','PURANA BAZAR, HAZI MOHALLA, STREET NO. 2 , GOMOH, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','1970-01-01','','Male','BHANU PRAKASH SINHA','9905190073','','','','SHVETA KUMARI','8210946731','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('564','2925','TANUSHREE MANDAL','NURSERY','A','','1','','N.A.','New','N.A.','AT- KHESMI, PO- GOMOH, PS- TOPCHANCHI, DHANBAD, JHARKHAND- 828401','','GOMOH','','','','2020-09-19','','Male','JEETENDRA PRASAD MANDAL','9308479751','','','','DAYAMAYEE MANDAL','6201910852','','','','','','','','','0','0','0','1','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('565','2927','KAIRAV KUMAR YADAV','PRE - NURSERY ','A','','1','','HINDU','New','N.A.','Q.NO.:- B,22/AB, B.TYPE GOMOH, DHANBAD, JHARKHAND - 828401','','GOMOH','','','','2021-09-27','','Male','SANTOSH KUMAR YADAV','8797021772','','','','ARTI KUMARI','9608170109','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('566','2928','UMAIMA RIZWAN','PRE - NURSERY ','A','','1','','MUSLIM','New','N.A.','ABDULLAH COLONY, LOCO BAZAR GOMOH, DHANBAD, JHARKHAND - 828401','','GOMOH','','','','2021-10-10','','Female','MD RIZWAN ALAM','8825113001','','','','NOORIN NAZIA','7979913532','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('567','2926','HARI GOSWAMI','PRE - NURSERY ','A','','1','','HINDU','New','N.A.','ADARSH COLONY, AZAD NAGAR, GUNGHASA, JHARKHAND- 828401','','GOMOH','','','','2021-10-08','','Male','SANTOSH KUMAR','7209402806','','','','RENUKA GOSWAMI','8210360551','','','','','','','','','0','0','0','0','','','','','Pass','','','','','','','','','','','','','','','','','','','','NA','Active','','New','1','123456','2025-26','2025-10-16 15:55:53','');
INSERT INTO master_student_details VALUES('568','2733','KIYARA AGARWAL','NURSERY','A','1','1','','','','','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','support@i-next.net.in','','','Female','SUMIT AGARWAL','8789861893','','BUSINNES ','','EKTA AGARWAL','','','','','','','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','','','2025-12-09 18:08:41','');
INSERT INTO master_student_details VALUES('569','2733','KIYARA AGARWAL','NURSERY','A','1','1','','','','','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','support@i-next.net.in','','','Female','SUMIT AGARWAL','8789861893','','BUSINNES ','','EKTA AGARWAL','','','','','','251209014436_KIYARA AGARWAL.jpg','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','','','2025-12-09 18:14:36','');
INSERT INTO master_student_details VALUES('570','2733','KIYARA AGARWAL','NURSERY','A','1','1','','','','','LOCO BAZAR , GOMOH , DHANBAD','Jharkhand','Dhanbad','','','support@i-next.net.in','','','Female','SUMIT AGARWAL','8789861893','','BUSINNES ','','EKTA AGARWAL','','','','','','251209014742_KIYARA AGARWAL.jpg','','','','0','0','0','0','','','','','','','','','','','','','','','','','','','','','','','','','NA','Active','','Old','1','','','2025-12-09 18:17:51','');



DROP TABLE IF EXISTS `master_teacher`;


CREATE TABLE `master_teacher` (
  `teacher_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(200) NOT NULL,
  `address_present` text NOT NULL,
  `address_permanent` text DEFAULT NULL,
  `emergency_contact` varchar(15) DEFAULT NULL,
  `employee_code` varchar(50) NOT NULL,
  `date_of_joining` date NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `subject_specialization` varchar(150) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `experience_years` int(11) DEFAULT 0,
  `previous_school` varchar(150) DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `account_number` varchar(30) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `aadhaar_number` varchar(20) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Teacher','HOD','Admin') DEFAULT 'Teacher',
  `class` varchar(200) NOT NULL,
  `section` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`teacher_id`),
  UNIQUE KEY `employee_code` (`employee_code`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_teacher VALUES('1','Sanu Pramanik','Male','1995-08-19','B+','teacher_1758632700.jpg','9708266110','','','Koyla Nagar Dhanbad','9876543210','TCH250923030500','2022-02-03','Maths','Teacher','Mathematics','M.sc ','5','SVM BHULI','resume_1758632700.jpeg','State Bank of India','20380757807','SBIN0006204','AYKPV6644D','866236114402','sanu','1234','Teacher','I','A','2025-09-23 18:35:00','2025-09-24 15:11:41');
INSERT INTO master_teacher VALUES('9','rajesh','Male','0000-00-00','','250929113018_rajesh.jpeg','','support@i-next.net.in','','','','TCH250929113100','0000-00-00','','','','','0','','','','','','','','rajesh1','123456','Teacher','IV','A','2025-09-26 14:28:29','2025-12-09 04:23:56');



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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO master_vehicle VALUES('2','1','JH10W6758','2025-10-01','Abhishek Vishwkarm','9999999999','132458p','2025-10-09','asdf','123456','Car','2025-10-06 18:27:50','');
INSERT INTO master_vehicle VALUES('3','2','JH10AE2931','2025-10-03','asd','3456789','123456','2025-10-10','sdfg','1234','Car','2025-10-06 18:28:15','');



DROP TABLE IF EXISTS `payment_gateway_charge`;


CREATE TABLE `payment_gateway_charge` (
  `paytm_gateway_charge_id` int(11) NOT NULL AUTO_INCREMENT,
  `head_name` varchar(200) NOT NULL,
  `fee_value` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`paytm_gateway_charge_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO payment_gateway_charge VALUES('1','Payment Gateway Charge','80','2025-10-06 14:42:37');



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
  `account_head` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`voucher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO payment_voucher VALUES('1','2025-2026/0001','2025-09-29','2025-26','Cash','S K Enterprises','Govindpur','Stationary','HDFC Bank','Govindpur','12345678901','','2025-09-24','Stationary','15000.00','','0.00','','admin','','','','','','','','2025-09-24 18:21:01','');
INSERT INTO payment_voucher VALUES('2','2025-26/0002','2025-09-29','2025-26','Cash','asss','asss','assss','','','','','0000-00-00','','0.00','','0.00','','admin','','','','','','','','2025-09-26 12:58:15','');
INSERT INTO payment_voucher VALUES('3','2025-26/0003','2025-09-29','2025-26','Online','A','','','','','','','0000-00-00','','0.00','','0.00','','admin','','','','','','','Fuels','2025-09-26 18:52:57','');
INSERT INTO payment_voucher VALUES('4','2025-26/0004','2025-10-10','2025-26','Cash','asas','','','','','','','0000-00-00','','0.00','','0.00','','admin','','','','','','','Fuels','2025-10-09 13:55:07','');
INSERT INTO payment_voucher VALUES('5','2025-26/0005','2025-12-08','2025-26','Cash','S K Enterprises','Dhanbad','','State Bank of India','Main Branch','20380757807','','0000-00-00','Fuels','15000.00','','0.00','','admin','','','','','','','Fuels','2025-12-09 14:52:46','');
INSERT INTO payment_voucher VALUES('6','2025-26/0006','2025-12-09','2025-26','Bank','Mishra Fuels','Babudih','','State Bank of India','BCCL Township','20380757807','','0000-00-00','Fuels','25000.00','25000.00','0.00','25000.00','admin','','','','','','','Fuels','2025-12-09 14:57:10','');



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
  `account_head` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`receipt_voucher_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO receipt_voucher VALUES('1','2025-26/0001','2025-09-29','2025-26','Cash','as','as','as','','','','','0000-00-00','','10000.00','0.00','0.00','0.00','admin','','','','','','','','2025-09-26 13:03:31','');
INSERT INTO receipt_voucher VALUES('2','2025-26/0002','2025-09-29','2025-26','Bank Transfer','A','','','','','','','0000-00-00','','0.00','0.00','0.00','0.00','admin','','','','','','','Old Books','2025-09-26 18:58:59','');
INSERT INTO receipt_voucher VALUES('3','2025-26/0003','2025-12-09','2025-26','Cash','Dilip Books','Hirapur','Sell Old Books','State Bank of India','Hirapur','20380757807','','0000-00-00','Old Books','5000.00','5000.00','0.00','5000.00','admin','','','','','','','Old Books','2025-12-09 14:59:38','');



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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO route_fee_plan VALUES('6','3','Monthly','100.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');
INSERT INTO route_fee_plan VALUES('7','3','Monthly','100.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');
INSERT INTO route_fee_plan VALUES('8','3','Monthly','100.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');
INSERT INTO route_fee_plan VALUES('9','3','Monthly','100.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');
INSERT INTO route_fee_plan VALUES('10','3','Monthly','100.00','Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar');



DROP TABLE IF EXISTS `routes`;


CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  PRIMARY KEY (`route_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO routes VALUES('3','Route 10','R1','School','');
INSERT INTO routes VALUES('5','Route 5 ','R4','School','');
INSERT INTO routes VALUES('6','Route 6','R5','School','');
INSERT INTO routes VALUES('7','Route 7','R6','School','');
INSERT INTO routes VALUES('8','Route 8','R7','School','');
INSERT INTO routes VALUES('9','Route 9 ','R8','School','');



DROP TABLE IF EXISTS `sms_logs`;


CREATE TABLE `sms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txnid` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('SENT','FAILED') DEFAULT 'FAILED',
  `response` text DEFAULT NULL,
  `retry_count` int(2) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO sms_logs VALUES('1','79ad02f36df3fc281979','9708266110','Fast2SMS Template: 1207176223233435177','SENT','','0','2025-11-05 12:05:43');
INSERT INTO sms_logs VALUES('2','d006a41e3fb66c9d8082','9708266110','Fast2SMS Template: 1207176223233435177','SENT','','0','2025-11-05 13:39:40');
INSERT INTO sms_logs VALUES('3','2bab8d234d6272158125','9708266110','Fast2SMS Template: 1207176223233435177','SENT','{\"return\":false,\"status_code\":424,\"message\":\"Invalid Message ID (or Template, Entity ID)\"}','0','2025-11-05 14:42:34');
INSERT INTO sms_logs VALUES('4','534d07381a04c0cb9628','7491890559','Fast2SMS Template: 201918','SENT','{\"return\":true,\"request_id\":\"QnmxlAPK4pi98X2\",\"message\":[\"SMS sent successfully.\"]}','0','2025-11-05 16:11:52');
INSERT INTO sms_logs VALUES('5','c072b17bae4d4c11d0f1','7491890559','Fast2SMS Template: 201918','SENT','{\"return\":true,\"request_id\":\"k6pDaI7YGsbU2hA\",\"message\":[\"SMS sent successfully.\"]}','0','2025-11-05 16:16:19');



DROP TABLE IF EXISTS `state`;


CREATE TABLE `state` (
  `state_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  PRIMARY KEY (`state_id`),
  KEY `country_id` (`country_id`),
  CONSTRAINT `state_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `country` (`country_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




DROP TABLE IF EXISTS `tc_request`;


CREATE TABLE `tc_request` (
  `tc_request_id` int(11) NOT NULL AUTO_INCREMENT,
  `tc_no` varchar(200) NOT NULL,
  `book_no` varchar(200) NOT NULL,
  `admission_no` varchar(200) NOT NULL,
  `student_name` varchar(200) DEFAULT NULL,
  `father_name` varchar(200) DEFAULT NULL,
  `mother_name` varchar(200) NOT NULL,
  `nationality` varchar(100) DEFAULT 'Indian',
  `caste` varchar(100) DEFAULT NULL,
  `date_of_admission` date DEFAULT NULL,
  `admission_class` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `last_class` varchar(50) DEFAULT NULL,
  `annual_exam_result` varchar(50) DEFAULT 'Pass',
  `whether_failed` varchar(10) DEFAULT NULL,
  `subjects_studied` text DEFAULT NULL,
  `qualified_for_promotion` varchar(10) DEFAULT NULL,
  `dues_paid_upto` varchar(50) DEFAULT NULL,
  `fee_concession` varchar(50) DEFAULT 'NA',
  `total_working_days` int(11) DEFAULT NULL,
  `days_present` int(11) DEFAULT NULL,
  `ncc_scout_guide` varchar(10) DEFAULT 'No',
  `extra_curricular` varchar(100) DEFAULT 'No',
  `general_conduct` varchar(100) DEFAULT 'Good',
  `reason` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_on` timestamp NULL DEFAULT NULL,
  `approved_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`tc_request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO tc_request VALUES('1','','','1138','JATIN KUMAR MAHTO','MANOJ KUMAR MAHTO','','Indian','','2010-04-01','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','19-09-2025','NA','approved','2025-09-18 13:40:35','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('2','','','2927','KAIRAV KUMAR YADAV','SANTOSH KUMAR YADAV','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','pending','2025-09-25 11:03:54','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('3','','','2927','KAIRAV KUMAR YADAV','SANTOSH KUMAR YADAV','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','approved','2025-09-25 11:05:46','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('4','','','2927','KAIRAV KUMAR YADAV','SANTOSH KUMAR YADAV','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','approved','2025-09-25 13:38:49','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('5','','','2927','KAIRAV KUMAR YADAV','SANTOSH KUMAR YADAV','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','approved','2025-09-25 13:38:59','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('6','','','2927','KAIRAV KUMAR YADAV','SANTOSH KUMAR YADAV','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','approved','2025-09-25 13:41:06','0000-00-00 00:00:00','');
INSERT INTO tc_request VALUES('8','CC/2025-26/0001','','2928','UMAIMA RIZWAN','MD RIZWAN ALAM','','Indian','','0000-00-00','','0000-00-00','','Pass','','','','','NA','','','No','No','Good','','','approved','2025-09-25 14:17:40','0000-00-00 00:00:00','');



DROP TABLE IF EXISTS `temp_payments`;


CREATE TABLE `temp_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txnid` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `data_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `txnid` (`txnid`),
  KEY `txnid_2` (`txnid`),
  KEY `student_id` (`student_id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO temp_payments VALUES('2','106cfe06e4536faa15c9','1','902','{\"student_id\":\"1\",\"admission_no\":\"902\",\"student_name\":\"ARYA KUMARI\",\"email\":\"support@i-next.net.in\",\"class\":\"I\",\"months_paid\":\"Jul\",\"amount_paid\":\"2680.00\",\"online\":\"2680.00\",\"grandTotal\":\"2680.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Jul)\\\",\\\"months_applied\\\":\\\"Jul\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Generator Charge                                                                            (Jul)\\\",\\\"months_applied\\\":\\\"Jul\\\",\\\"amount\\\":50}]\"}','2025-09-15 18:41:19');
INSERT INTO temp_payments VALUES('3','25f38f154dc6f64f87e2','1','902','{\"student_id\":\"1\",\"admission_no\":\"902\",\"student_name\":\"ARYA KUMARI\",\"email\":\"support@i-next.net.in\",\"class\":\"I\",\"months_paid\":\"Aug\",\"amount_paid\":\"4180.00\",\"online\":\"4180.00\",\"grandTotal\":\"4180.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Generator Charge                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":50}]\"}','2025-09-15 18:42:35');
INSERT INTO temp_payments VALUES('4','a7741a3f96083a9044f9','1','902','{\"student_id\":\"1\",\"admission_no\":\"902\",\"student_name\":\"ARYA KUMARI\",\"email\":\"support@i-next.net.in\",\"class\":\"I\",\"months_paid\":\"Aug\",\"amount_paid\":\"4180.00\",\"online\":\"4180.00\",\"grandTotal\":\"4180.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":1470},{\\\"fee_head\\\":\\\"Generator Charge                                                                            (Aug)\\\",\\\"months_applied\\\":\\\"Aug\\\",\\\"amount\\\":50}]\"}','2025-09-15 19:27:09');
INSERT INTO temp_payments VALUES('6','31c200ea8eafcc92a64c','631','1138','{\"student_id\":\"631\",\"admission_no\":\"1138\",\"student_name\":\"JATIN KUMAR MAHTO\",\"email\":\"support@i-next.net.in\",\"class\":\"XII (Science)\",\"months_paid\":\"Apr\",\"amount_paid\":\"11040.00\",\"online\":\"11040.00\",\"grandTotal\":\"11040.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Annual Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":7000},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":2290},{\\\"fee_head\\\":\\\"Generator Charge                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":50},{\\\"fee_head\\\":\\\"Practical Charge                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":200}]\"}','2025-09-19 16:14:12');
INSERT INTO temp_payments VALUES('7','8079a0e5ee73f6c0b190','631','1138','{\"student_id\":\"631\",\"admission_no\":\"1138\",\"student_name\":\"JATIN KUMAR MAHTO\",\"email\":\"support@i-next.net.in\",\"class\":\"XII (Science)\",\"months_paid\":\"Apr\",\"amount_paid\":\"11040.00\",\"online\":\"11040.00\",\"grandTotal\":\"11040.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Annual Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":7000},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":2290},{\\\"fee_head\\\":\\\"Generator Charge                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":50},{\\\"fee_head\\\":\\\"Practical Charge                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":200}]\"}','2025-09-19 16:16:07');
INSERT INTO temp_payments VALUES('14','b9ce1c3aeeb8b19fc549','2','910','{\"student_id\":\"2\",\"admission_no\":\"910\",\"student_name\":\"RISHAV KUMAR RAJAK\",\"email\":\"\",\"class\":\"I\",\"months_paid\":\"Apr,May,Jun,Jul,Aug,Sep,Oct\",\"amount_paid\":\"16370.00\",\"online\":\"16370.00\",\"grandTotal\":\"16370.00\",\"late_fine\":\"600.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Annual Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":2400},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr, Aug)\\\",\\\"months_applied\\\":\\\"Apr, Aug\\\",\\\"amount\\\":3000},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr, May, Jun, Jul, Aug, Sep, Oct)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun, Jul, Aug, Sep, Oct\\\",\\\"amount\\\":10290},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Apr, May, Jun, Jul, Aug, Sep, Oct)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun, Jul, Aug, Sep, Oct\\\",\\\"amount\\\":80}]\"}','2025-10-08 12:20:35');
INSERT INTO temp_payments VALUES('15','597b20a32a7ea2404485','2','910','{\"student_id\":\"2\",\"admission_no\":\"910\",\"student_name\":\"RISHAV KUMAR RAJAK\",\"email\":\"\",\"class\":\"I\",\"months_paid\":\"Apr,May,Jun,Jul,Aug,Sep,Oct\",\"amount_paid\":\"16370.00\",\"online\":\"16370.00\",\"grandTotal\":\"16370.00\",\"late_fine\":\"600.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Annual Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":2400},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr, Aug)\\\",\\\"months_applied\\\":\\\"Apr, Aug\\\",\\\"amount\\\":3000},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr, May, Jun, Jul, Aug, Sep, Oct)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun, Jul, Aug, Sep, Oct\\\",\\\"amount\\\":10290},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Apr, May, Jun, Jul, Aug, Sep, Oct)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun, Jul, Aug, Sep, Oct\\\",\\\"amount\\\":80}]\"}','2025-10-08 12:20:57');
INSERT INTO temp_payments VALUES('19','94477476c0a48dd5f6af','12','1251','{\"student_id\":\"12\",\"admission_no\":\"1251\",\"student_name\":\"TANMAY RANJAN\",\"email\":\"\",\"class\":\"I\",\"months_paid\":\"Apr,May,Jun\",\"amount_paid\":\"8690.00\",\"online\":\"8690.00\",\"grandTotal\":\"8690.00\",\"late_fine\":\"300.00\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Annual Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":2400},{\\\"fee_head\\\":\\\"Exam Fee                                                                            (Apr)\\\",\\\"months_applied\\\":\\\"Apr\\\",\\\"amount\\\":1500},{\\\"fee_head\\\":\\\"Tuition Fee                                                                            (Apr, May, Jun)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun\\\",\\\"amount\\\":4410},{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (Apr, May, Jun)\\\",\\\"months_applied\\\":\\\"Apr, May, Jun\\\",\\\"amount\\\":80}]\"}','2025-10-08 17:28:01');
INSERT INTO temp_payments VALUES('21','d227a448665d3fd6cc00','1','2733','{\"student_id\":\"1\",\"admission_no\":\"2733\",\"student_name\":\"KIYARA AGARWAL\",\"email\":\"\",\"class\":\"NURSERY\",\"months_paid\":\"Apr\",\"grandTotal\":\"\",\"late_fine\":\"\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (\\\\nWarning:  Undefined variable $fee in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n\\\\nWarning:  Trying to access array offset on value of type null in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n)\\\",\\\"months_applied\\\":\\\"Warning:  Undefined variable $fee in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n\\\\nWarning:  Trying to access array offset on value of type null in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\",\\\"amount\\\":80}]\"}','2025-10-30 12:43:13');
INSERT INTO temp_payments VALUES('22','adb48efca985395a7a47','1','2733','{\"student_id\":\"1\",\"admission_no\":\"2733\",\"student_name\":\"KIYARA AGARWAL\",\"email\":\"\",\"class\":\"NURSERY\",\"months_paid\":\"Apr\",\"grandTotal\":\"\",\"late_fine\":\"\",\"fee_details\":\"[{\\\"fee_head\\\":\\\"Payment Gateway Charge                                                                            (\\\\nWarning:  Undefined variable $fee in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n\\\\nWarning:  Trying to access array offset on value of type null in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n)\\\",\\\"months_applied\\\":\\\"Warning:  Undefined variable $fee in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\\n\\\\nWarning:  Trying to access array offset on value of type null in C:\\\\\\\\xampp\\\\\\\\htdocs\\\\\\\\digi_school\\\\\\\\student\\\\\\\\student_fee.php on line 224\\\",\\\"amount\\\":80}]\"}','2025-10-31 13:13:44');

