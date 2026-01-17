<?php
    //city
       CREATE TABLE `fee_heads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_heading` varchar(255) DEFAULT NULL,
  `group_name` varchar(100) DEFAULT NULL,
  `frequency` varchar(50) DEFAULT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `months` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
);

    $sql="CREATE TABLE `city` (
            `city_id` int(11) NOT NULL AUTO_INCREMENT,
            `country_id` int(11) NOT NULL,
            `state_id` int(11) NOT NULL,
            `city_name` varchar(100) NOT NULL,
            PRIMARY KEY (`city_id`)
    )";
    //country
        $sql="CREATE TABLE `country` (
  `country_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(100) NOT NULL,
  `isd_code` varchar(10) NOT NULL,
  PRIMARY KEY (`country_id`)
)";
//fees_dues
    $sql="CREATE TABLE `fee_dues` (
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
)";
//fee_heads
    $sql="CREATE TABLE `fee_heads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_heading` varchar(255) DEFAULT NULL,
  `group_name` varchar(100) DEFAULT NULL,
  `frequency` varchar(50) DEFAULT NULL,
  `account_name` varchar(100) DEFAULT NULL,
  `months` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
)";
//fee payment details
    $sql="CREATE TABLE `fee_payment_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(200) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `fee_head` varchar(255) NOT NULL,
  `months_applied` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
)";
//fee plan config
    $sql="CREATE TABLE `fee_plan_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fee_head_id` int(11) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL,
  `category_id` varchar(50) DEFAULT NULL,
  `fee_value` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Fee Plan onfig Created Successfully";
}else{
    echo "Fee Plan onfig Not Created";
}
//fee transaction
    $sql="CREATE TABLE `fee_transactions` (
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
  PRIMARY KEY (`id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Fee Transaction Created Successfully";
}else{
    echo "Fee Transaction Not Created";
}
//log deleted fee transaction
    $sql="CREATE TABLE `log_deleted_fee_transactions` (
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
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Log Deleted Fee Transaction Created Successfully";
}else{
    echo "Log Deleted Fee Transaction Not Created";
}
//master admin
    $sql="CREATE TABLE `master_admin` (
  `admin_id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` text DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `email` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Admin Created Successfully";
}else{
    echo "Master Admin Not Created";
}
//master caste 
 $sql="CREATE TABLE `master_caste` (
  `caste_id` int(5) NOT NULL AUTO_INCREMENT,
  `caste` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`caste_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Caster Created Successfully";
}else{
    echo "Master Caster Not Created";
}
//master category
    $sql="CREATE TABLE `master_category` (
  `category_id` int(5) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`category_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Category Created Successfully";
}else{
    echo "Master Category Not Created";
}
//master class
    $sql="CREATE TABLE `master_class` (
  `class_id` int(5) NOT NULL AUTO_INCREMENT,
  `class` varchar(100) NOT NULL,
  `prefix` varchar(50) DEFAULT NULL,
  `incharge` varchar(50) DEFAULT NULL,
  `no_of_seats` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`class_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Class Created Successfully";
}else{
    echo "Master Class Not Created";
}
//master company
    $sql="CREATE TABLE `master_company_info` (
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Company Created Successfully";
}else{
    echo "Master Company Not Created";
}
//master enquiry details
    $sql="CREATE TABLE `master_enquiry_details` (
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
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Enquiry Details Created Successfully";
}else{
    echo "Master Enquiry Details Not Created";
}
//master family
    $sql="CREATE TABLE `master_family` (
  `family_id` int(5) NOT NULL AUTO_INCREMENT,
  `family_name` varchar(100) NOT NULL,
  `remarks` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`family_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Family Created Successfully";
}else{
    echo "Master Family Not Created";
}
//master house
   $sql="CREATE TABLE `master_house` (
  `house_id` int(5) NOT NULL AUTO_INCREMENT,
  `house` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`house_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master House Created Successfully";
}else{
    echo "Master House Not Created";
}
//master section
    $sql="CREATE TABLE `master_section` (
  `section_id` int(5) NOT NULL AUTO_INCREMENT,
  `section` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`section_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Section Created Successfully";
}else{
    echo "Master Section Not Created";
}
// master student details
    $sql="CREATE TABLE `master_student_details` (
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

)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Student Details Created Successfully";
}else{
    echo "Master Student Details Not Created";
}
//master teacher
 $sql="CREATE TABLE `master_teacher` (
  `teacher_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address_present` text DEFAULT NULL,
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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`teacher_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `employee_code` (`employee_code`),
  UNIQUE KEY `username` (`username`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Teacher Created Successfully";
}else{
    echo "Master Teacher Not Created";
}
//master vehicle    
$sql="CREATE TABLE `master_vehicle` (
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
) ";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Master Vehicles Created Successfully";
}else{
    echo "Master Vehicles Not Created";
}
//receipt voucher
    $sql="CREATE TABLE `receipt_voucher` (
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
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Receipt voucher Created Successfully";
}else{
    echo "Receipt voucher Not Created";
}
//route fee plan
    $sql="CREATE TABLE `route_fee_plan` (
  `plan_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_id` int(11) NOT NULL,
  `frequency` enum('Monthly','Quarterly','Half-Yearly','Annually') DEFAULT 'Monthly',
  `fee_value` decimal(10,2) NOT NULL,
  `months` varchar(50) DEFAULT 'Apr,May,Jun,Jul,Aug,Sep,Oct,Nov,Dec,Jan,Feb,Mar',
  PRIMARY KEY (`plan_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Route Fee Plan Created Successfully";
}else{
    echo "Route Fee Plan Not Created";
}
//routes
  $sql="CREATE TABLE `routes` (
  `route_id` int(11) NOT NULL AUTO_INCREMENT,
  `route_name` varchar(100) NOT NULL,
  `start_point` varchar(100) NOT NULL,
  `end_point` varchar(100) NOT NULL,
  `remarks` text DEFAULT NULL,
  PRIMARY KEY (`route_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Routes Created Successfully";
}else{
    echo "Routes Not Created";
}
//state
    $sql="CREATE TABLE `state` (
  `state_id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  PRIMARY KEY (`state_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "State Created Successfully";
}else{
    echo "State Not Created";
}
//tc request
    $sql="CREATE TABLE `tc_request` (
  `tc_request_id` int(11) NOT NULL AUTO_INCREMENT,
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
  `approved_by` varchar(200) DEFAULT NULL
  PRIMARY KEY (`tc_request_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "TC Request Created Successfully";
}else{
    echo "TC Request Not Created";
}
//temp_payment
    $sql="CREATE TABLE `temp_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txnid` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `data_json` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Temp Payment Created Successfully";
}else{
    echo "Temp Payment Not Created";
}
//Payment Voucher
    $sql="CREATE TABLE `payment_voucher` (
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
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Payment Voucher Created Successfully";
}else{
    echo "Payment Voucher Not Created";
}
//Printer
    $sql="CREATE TABLE `master_printer` (
  `printer_id` int(11) NOT NULL AUTO_INCREMENT,
  `paper_size` varchar(100) NOT NULL,
  `page` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `reason` varchar(200) NOT NULL,
  PRIMARY KEY (`printer_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Printer Created Successfully";
}else{
    echo "Printer Not Created";
}
//Payu Details
    $sql="CREATE TABLE `master_payu_details` (
  `payu_id` int(11) NOT NULL AUTO_INCREMENT,
  `merchant_key` varchar(255) NOT NULL,
  `salt` varchar(255) NOT NULL,
  `payu_base_url` varchar(255) NOT NULL,
  `payu_success_url` varchar(255) NOT NULL,
  `payu_failure_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payu_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Payu Created Successfully";
}else{
    echo "Payu Not Created";
}
//notice
    $sql="CREATE TABLE `master_notice` (
  `notice_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL,
  `attachement` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`notice_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Notice Created Successfully";
}else{
    echo "Notice Not Created";
}
//payee_ Payment Voucher
    $sql="CREATE TABLE `master_payee_payment` (
  `payee_id` int(5) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Payment Voucher Created Successfully";
}else{
    echo "Payment Voucher Not Created";
}
//Payment_voucher
    $sql="CREATE TABLE `payment_voucher` (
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
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Payment Voucher Created Successfully";
}else{
    echo "Payment Voucher Not Created";
}
//payee_ Receipt Voucher
    $sql="CREATE TABLE `master_payee_voucher` (
  `payee_id` int(5) NOT NULL AUTO_INCREMENT,
  `payee_name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `contact` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payee_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Receipt Voucher Created Successfully";
}else{
    echo "Receipt Voucher Not Created";
}
//Receipt_voucher
    $sql="CREATE TABLE `receipt_voucher` (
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
  `approved_by` varchar(100) DEFAULT NULL,
  `received_by` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `gst_details` varchar(100) DEFAULT NULL,
  `supporting_doc` varchar(100) DEFAULT NULL,
  `narration` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`receipt_voucher_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Payment Voucher Created Successfully";
}else{
    echo "Payment Voucher Not Created";
}
//master fee head group
   $sql="CREATE TABLE `master_fee_head_group` (
  `fee_head_group_id` int(5) NOT NULL AUTO_INCREMENT,
  `fee_head` varchar(100) NOT NULL,
  `group_name` varchar(200) NOT NULL,
  `frequency` varchar(200) NOT NULL,
  `account_name` varchar(200) NOT NULL,
  `month` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`fee_head_group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
$query=mysqli_query($conn,$sql);
// while($row=mysqli_fetch_assoc($query)){
//     print_r($row);
// }
if($query){
    echo "Table added";
}else{
    echo "Not Inserted";
}
//teacher
//attendance
      $sql="CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL AUTO_INCREMENT,
  `admission_no` varchar(50) NOT NULL,
  `name` date NOT NULL,
  `class` varchar(20) NOT NULL,
  `section` varchar(50) NOT NULL,
  `roll_no` varchar(150) NOT NULL,
  `attendance` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`attendance_id`)
)";
$query=mysqli_query($conn,$sql);
if($query){
    echo "Attendance Table Created Successfully";
}else{
    echo "Payment Voucher Not Created";
}
?>