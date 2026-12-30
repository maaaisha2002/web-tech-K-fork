<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
checkPost();
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("myEvents.php", "You do not have a club yet.");
}

$eventId = (int) post("eventId"); // 0 means a new event
$title = post("title");
$description = post("description");
$categoryId = (int) post("categoryId");
$eventDate = post("eventDate");
$startTime = post("startTime");
$endTime = post("endTime");
$venue = post("venue");
$capacity = post("capacity");
$audience = post("audience");

$page = "eventForm.php";

// Edit: the event must belong to this club
if ($eventId > 0) {
    $page = "eventForm.php?eventId=" . $eventId;
    $event = findEvent($eventId);

    if ($event == null || $event["club_id"] != $club["club_id"]) {
        goBackWithError("myEvents.php", "You can only edit your own events.");
    }

    if ($event["status"] != "PENDING" && $event["status"] != "REJECTED") {
        goBackWithError("myEvents.php", "Only pending or rejected events can be edited.");
    }
}

// Check each field one by one
if ($title == "" || strlen($title) > 200) {
    goBackWithError($page, "Please enter a title (maximum 200 letters).");
}

if ($description == "" || strlen($description) > 2000) {
    goBackWithError($page, "Please enter a description (maximum 2000 letters).");
}

if (findCategory($categoryId) == null) {
    goBackWithError($page, "Please choose a category.");
}

$date = DateTime::createFromFormat("Y-m-d", $eventDate);

if (!$date || $date->format("Y-m-d") != $eventDate) {
    goBackWithError($page, "Please choose a correct date.");
}

if ($eventDate < date("Y-m-d")) {
    goBackWithError($page, "The event date cannot be in the past.");
}

$timePattern = "/^([01][0-9]|2[0-3]):[0-5][0-9]$/D";

if (!preg_match($timePattern, $startTime) || !preg_match($timePattern, $endTime)) {
    goBackWithError($page, "Please choose the start time and the end time.");
}

if ($endTime <= $startTime) {
    goBackWithError($page, "The end time must be after the start time.");
}

if (findVenue($venue) == null) {
    goBackWithError($page, "Please choose a venue from the list.");
}

if (!ctype_digit($capacity) || $capacity < 1 || $capacity > 10000) {
    goBackWithError($page, "Capacity must be a number from 1 to 10000.");
}

if ($audience != "PUBLIC" && $audience != "MEMBER") {
    goBackWithError($page, "Please choose who can join.");
}

if ($eventId > 0) {
    $saved = updateEvent($eventId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, (int) $capacity, $audience);
} else {
    $saved = createEvent($club["club_id"], $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, (int) $capacity, $audience);
}

if (!$saved) {
    goBackWithError($page, "The event could not be saved.");
}

goWithSuccess("myEvents.php", "The event is saved. Students can see it after the admin approves it.");
?>
