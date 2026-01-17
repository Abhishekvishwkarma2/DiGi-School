<?php
include_once('../include/config.php');

if (!isset($_POST['keyword']) || trim($_POST['keyword']) == '') {
    echo "<p style='color:red;'>Please enter a name</p>";
    exit;
}

$keyword = mysqli_real_escape_string($conn, $_POST['keyword']);

$sql = "SELECT admission_no, student_name, class 
        FROM master_student_details 
        WHERE student_name LIKE '%$keyword%' 
        ORDER BY student_name ASC 
        LIMIT 20";

$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    echo "<table class='table table-bordered table-sm'>
            <thead>
                <tr>
                    <th>Admission No</th>
                    <th>Name</th>
                    <th>Class</th>
                </tr>
            </thead>
            <tbody>";
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>
                <td>
                  <a href='#' class='select-admission' data-adm='".htmlspecialchars($row['admission_no'])."'>
                    ".htmlspecialchars($row['admission_no'])."
                  </a>
                </td>
                <td>".htmlspecialchars($row['student_name'])."</td>
                <td>".htmlspecialchars($row['class'])."</td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p style='color:red;'>No students found.</p>";
}
