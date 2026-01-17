CREATE TABLE IF NOT EXISTS <?php
$conn = new mysqli("localhost", "root", "", "digi_school");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
CREATE TABLE IF NOT EXISTS  `city` (
            `city_id` int(11) NOT NULL AUTO_INCREMENT,
            `country_id` int(11) NOT NULL,
            `state_id` int(11) NOT NULL,
            `city_name` varchar(100) NOT NULL,
            PRIMARY KEY (`city_id`)
);
CREATE TABLE IF NOT EXISTS  `country` (
  `country_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(100) NOT NULL,
  `isd_code` varchar(10) NOT NULL,
  PRIMARY KEY (`country_id`)
);
CREATE TABLE IF NOT EXISTS  `fee_dues` (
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
);

CREATE TABLE IF NOT EXISTS  `fee_payment_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(200) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `fee_head` varchar(255) NOT NULL,
  `months_applied` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS  `fee_plan_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_head_id` int(11) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL,
  `category_id` varchar(50) DEFAULT NULL,
  `fee_value` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS  `fee_transactions` (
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
  PRIMARY KEY (`id`)
);

CREATE TABLE IF NOT EXISTS  `log_deleted_fee_transactions` (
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
);
CREATE TABLE IF NOT EXISTS  `master_admin` (
  `admin_id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` text DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
);
CREATE TABLE IF NOT EXISTS  `master_caste` (
  `caste_id` int(5) NOT NULL AUTO_INCREMENT,
  `caste` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`caste_id`)
);

CREATE TABLE IF NOT EXISTS  `master_category` (
  `category_id` int(5) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`category_id`)
);
CREATE TABLE IF NOT EXISTS  `master_class` (
  `class_id` int(5) NOT NULL AUTO_INCREMENT,
  `class` varchar(100) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `incharge` varchar(50) DEFAULT NULL,
  `no_of_seats` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`class_id`)
);

CREATE TABLE IF NOT EXISTS  `master_company_info` (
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
);
CREATE TABLE IF NOT EXISTS  `master_enquiry_details` (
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
);
CREATE TABLE IF NOT EXISTS  `master_family` (
  `family_id` int(5) NOT NULL AUTO_INCREMENT,
  `family_name` varchar(100) NOT NULL,
  `remarks` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`family_id`)
);
CREATE TABLE IF NOT EXISTS  `master_house` (
  `house_id` int(5) NOT NULL AUTO_INCREMENT,
  `house` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`house_id`)
);
CREATE TABLE IF NOT EXISTS  `master_section` (
  `section_id` int(5) NOT NULL AUTO_INCREMENT,
  `section` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`section_id`)
);
CREATE TABLE IF NOT EXISTS  `master_student_details` (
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
);
CREATE TABLE IF NOT EXISTS  `master_vehicle` (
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
);
CREATE TABLE IF NOT EXISTS  `route_fee_plan` (
  `plan_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_id` int(11) NOT NULL,
  `frequency` enum('Monthly','Quarterly','Half-Yearly','Annually') DEFAULT 'Monthly',
  `fee_value` decimal(10,2) NOT NULL,
  `months` varchar(50) DEFAULT 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar',
  PRIMARY KEY (`plan_id`)
);
CREATE TABLE IF NOT EXISTS  `routes` (
  `route_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  PRIMARY KEY (`route_id`)
);
CREATE TABLE IF NOT EXISTS  `state` (
  `state_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  PRIMARY KEY (`state_id`)
);
CREATE TABLE IF NOT EXISTS  `tc_request` (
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
);
CREATE TABLE IF NOT EXISTS  `temp_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txnid` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `data_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);
CREATE TABLE IF NOT EXISTS  `master_printer` (
  `printer_id` int(11) NOT NULL AUTO_INCREMENT,
  `paper_size` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `reason` varchar(200) NOT NULL,
  PRIMARY KEY (`printer_id`)
);
CREATE TABLE IF NOT EXISTS  `master_payu_details` (
  `payu_id` int(11) NOT NULL AUTO_INCREMENT,
  `merchant_key` varchar(255) NOT NULL,
  `salt` varchar(255) NOT NULL,
  `payu_base_url` varchar(255) NOT NULL,
  `payu_success_url` varchar(255) NOT NULL,
  `payu_failure_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payu_id`)
);
CREATE TABLE IF NOT EXISTS  `master_notice` (
  `notice_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL,
  `attachement` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL,
  PRIMARY KEY (`notice_id`)
);
CREATE TABLE IF NOT EXISTS  `master_payee_payment` (
  `payee_id` int(5) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
);
CREATE TABLE IF NOT EXISTS  `payment_voucher` (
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
  `account_head` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`voucher_id`)
);
CREATE TABLE IF NOT EXISTS  `master_payee_voucher` (
  `payee_id` int(5) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
);
CREATE TABLE IF NOT EXISTS  `receipt_voucher` (
  `receipt_voucher_id` int(11) NOT NULL AUTO_INCREMENT,
  `voucher_no` varchar(50) NOT NULL,
  `voucher_date` date NOT NULL,
  `session_year` varchar(20) NOT NULL,
  `receipt_mode` varchar(50) NOT NULL,
  `payer_name` varchar(150) NOT NULL,
  `payer_contact` varchar(255) DEFAULT NULL,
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
  `verified_by` varchar(100) DEFAULT NULL,
  `received_from` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `gst_details` varchar(100) DEFAULT NULL,
  `reference_doc` varchar(100) DEFAULT NULL,
  `narration` text DEFAULT NULL,
   `account_head` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`receipt_voucher_id`)
);
CREATE TABLE IF NOT EXISTS  `master_fee_head_group` (
  `fee_head_group_id` int(5) NOT NULL AUTO_INCREMENT,
  `fee_head` varchar(100) NOT NULL,
  `group_name` varchar(200) NOT NULL,
  `frequency` varchar(200) NOT NULL,
  `account_name` varchar(200) NOT NULL,
  `month` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`fee_head_group_id`)
);
CREATE TABLE IF NOT EXISTS  `master_teacher` (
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
  PRIMARY KEY (`teacher_id`)
);
CREATE TABLE IF NOT EXISTS  `attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `admission_no` varchar(50) NOT NULL,
  `name` date NOT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(50) NOT NULL,
  `roll_no` varchar(150) NOT NULL,
  `attendance` varchar(255) DEFAULT NULL,
  `attendance_date` DATE NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`attendance_id`)
);
  CREATE TABLE IF NOT EXISTS  `master_assignment` (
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
);
  CREATE TABLE IF NOT EXISTS  `master_account_head` (
  `account_head_id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(200) NOT NULL,
  `account_head` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`account_head_id`)
);
  CREATE TABLE IF NOT EXISTS  `cc` (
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
);
CREATE TABLE IF NOT EXISTS  `late_fine` (
  `late_fine_id` int(11) NOT NULL AUTO_INCREMENT,
  `head_name` varchar(200) NOT NULL,
  `fee_value` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`late_fine_id`)
);
CREATE TABLE IF NOT EXISTS  `payment_gateway_charge` (
  `payment_gateway_charge_id` int(11) NOT NULL AUTO_INCREMENT,
  `head_name` varchar(200) NOT NULL,
  `fee_value` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payment_gateway_charge_id`)
);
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
);
INSERT INTO `master_admin` (`name`, `username`, `password`, `role`, `email2`, `email`) VALUES
('admin', 'admin', '1234', 'admin', '', 'support@i-next.net.in');
INSERT INTO `master_printer` (``paper_size`, `page`, `status`, `reason`) VALUES
('A4', 'receipt.php', 'Active', 'fee receipt');
INSERT INTO `master_payu_details` ( `merchant_key`, `salt`, `payu_base_url`, `payu_success_url`, `payu_failure_url`) VALUES
('4QjzhU', 'zsoj0ekOOvO1FBlak1jlRRKj7EY2A5Wx', 'https://test.payu.in', 'http://localhost/digi_school/student/payu_success.php', 'http://localhost/digi_school/student/payu_failure.php');
";

if ($conn->multi_query($sql)) {
    do {
        // store first result set
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());

    echo "All tables created successfully.";
} else {
    echo "Error creating tables: " . $conn->error;
}

$conn->close();
?>
