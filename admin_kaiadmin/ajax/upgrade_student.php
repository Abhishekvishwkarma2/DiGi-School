<?php
include_once('../include/config.php');


if (!empty($_POST['admission_nos']) && !empty($_POST['new_class'])) {
    $admission_nos = $_POST['admission_nos'];
    $new_class = mysqli_real_escape_string($conn, $_POST['new_class']);

    // Sanitize admission numbers
    $admission_nos = array_map('intval', $admission_nos);
    $admission_list = implode(",", $admission_nos);

    $sql = "UPDATE `master_student_details` SET `class`='$new_class',`session`='2026-27'
            WHERE admission_no IN ($admission_list)";
    if (mysqli_query($conn, $sql)) {
        echo "Students upgraded successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
