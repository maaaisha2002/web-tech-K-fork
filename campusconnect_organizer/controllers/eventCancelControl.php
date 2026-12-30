<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
checkPost();
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);
$event = findEvent((int) post("eventId"));

if ($club == null || $event == null || $event["club_id"] != $club["club_id"]) {
    goBackWithError("myEvents.php", "You can only cancel your own events.");
}

if ($event["status"] != "PENDING" && $event["status"] != "APPROVED") {
    goBackWithError("myEvents.php", "This event cannot be cancelled.");
}

updateEventStatus($event["event_id"], "CANCELLED");
goWithSuccess("myEvents.php", "The event is cancelled.");
?>
