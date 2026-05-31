<?php
date_default_timezone_set("Asia/Kolkata");

$currentDate = date("Y-m-d");
$currentTime = date("H:i:s");

include "config.php";

// GET FORM DATA
$sn = mysqli_real_escape_string($conn, $_POST['student_name']);
$cs = mysqli_real_escape_string($conn, $_POST['class_section']);
$r  = $_POST['reason'];
$or = isset($_POST['other_reason']) ? trim($_POST['other_reason']) : '';
$w  = $_POST['with_whom'];
$van_number = mysqli_real_escape_string($conn, $_POST['van_number']);

// OTHER REASON
if($r == "Other" && !empty($or)){
    $r = mysqli_real_escape_string($conn, $or);
} else {
    $r = mysqli_real_escape_string($conn, $r);
}

// GUARDIAN
if($w == "Guardian"){
    $g = mysqli_real_escape_string($conn, $_POST['guardian_name']);
} else {
    $g = "";
}

// INSERT
$sql = "INSERT INTO outpass 
(student_name, class_section, date, time, reason, with_whom, guardian_name, van_number)
VALUES 
('$sn', '$cs', '$currentDate', '$currentTime', '$r', '$w', '$g', '$van_number')";


?>
