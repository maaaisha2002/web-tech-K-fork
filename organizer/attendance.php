<?php
require_once __DIR__ . "/../controllers/OrganizerController.php";
$controller = new OrganizerController($conn, "../");
$controller->markAttendance();
?>
