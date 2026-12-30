<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
require_once "../models/registrationModel.php";
checkRoleJson("organizer");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    sendJson(array("error" => "Wrong request."));
}

$status = post("status");

if ($status != "PRESENT" && $status != "ABSENT") {
    sendJson(array("error" => "Attendance must be present or absent."));
}

$registration = findRegistrationById((int) post("registrationId"));

if ($registration == null || $registration["status"] != "REGISTERED") {
    sendJson(array("error" => "Registration not found."));
}

$club = findClubByOrganizer($currentUser["user_id"]);
$event = findEvent($registration["event_id"]);

if ($club == null || $event["club_id"] != $club["club_id"]) {
    sendJson(array("error" => "You can only mark your own events."));
}

if ($event["status"] != "APPROVED") {
    sendJson(array("error" => "This event is not approved."));
}

if ($event["event_date"] > date("Y-m-d")) {
    sendJson(array("error" => "Attendance can be marked from the event day."));
}

if (!saveAttendance($registration["registration_id"], $status)) {
    sendJson(array("error" => "Attendance could not be saved."));
}

sendJson(array("message" => "Attendance saved."));
?>
