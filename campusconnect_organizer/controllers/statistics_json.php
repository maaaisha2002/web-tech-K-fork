<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
require_once "../models/statisticsModel.php";
checkRoleJson("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);
$event = findEvent((int) ($_GET["eventId"] ?? 0));

if ($club == null || $event == null || $event["club_id"] != $club["club_id"]) {
    sendJson(array("error" => "You can only see your own events."));
}

sendJson(getEventStatistics($event["event_id"]));
?>
