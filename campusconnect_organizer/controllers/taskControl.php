<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/taskModel.php";
checkPost();
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

if (post("action") == "delete") {
    deleteTask((int) post("taskId"), $club["club_id"]);
    goWithSuccess("tasks.php", "The task is deleted.");
}

$eventTitle = post("eventTitle");
$title = post("title");
$description = post("description");
$slots = post("slots");

if ($eventTitle == "" || strlen($eventTitle) > 200) {
    goBackWithError("tasks.php", "Please choose an event.");
}

if ($title == "" || strlen($title) > 200) {
    goBackWithError("tasks.php", "Please enter a task title (maximum 200 letters).");
}

if ($description == "" || strlen($description) > 1000) {
    goBackWithError("tasks.php", "Please enter a description (maximum 1000 letters).");
}

if (!ctype_digit($slots) || $slots < 1 || $slots > 100) {
    goBackWithError("tasks.php", "Slots must be a number from 1 to 100.");
}

if (!createTask($club["club_id"], $eventTitle, $title, $description, (int) $slots)) {
    goBackWithError("tasks.php", "The task could not be saved.");
}

goWithSuccess("tasks.php", "The task is added.");
?>
