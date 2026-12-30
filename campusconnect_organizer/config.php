<?php
// Database settings (XAMPP default)
$host = "localhost";
$user = "root";
$password = "";
$dbName = "campusconnect_new";

// This folder is only for this role. All four folders use the same database.
$siteRole = "organizer";

// Email settings for sending OTP.
// Write your own Gmail address and Gmail "App password" here.
// If these are empty, the OTP is shown on the page (only on localhost, for demo).
$mailUser = "";
$mailPassword = "";

// Wings of a club. A member chooses one of them.
$wings = array(
    "Technical & Software Development",
    "Event Operations & Logistics",
    "Creative Media & Design",
    "Public Relations & Outreach"
);

date_default_timezone_set("Asia/Dhaka");
mysqli_report(MYSQLI_REPORT_OFF);
?>
