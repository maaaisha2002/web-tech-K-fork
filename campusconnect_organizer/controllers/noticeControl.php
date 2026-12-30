<?php
require_once "auth.php";
require_once "../models/clubModel.php";
require_once "../models/noticeModel.php";
checkPost();
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

if (post("action") == "delete") {
    deleteNotice((int) post("noticeId"), $club["club_id"]);
    goWithSuccess("notices.php", "The notice is deleted.");
}

$title = post("title");
$content = post("content");
$priority = post("priority");

if ($title == "" || strlen($title) > 200) {
    goBackWithError("notices.php", "Please enter a title (maximum 200 letters).");
}

if ($content == "" || strlen($content) > 2000) {
    goBackWithError("notices.php", "Please enter the notice (maximum 2000 letters).");
}

if (!in_array($priority, array("General", "Important", "Urgent"), true)) {
    goBackWithError("notices.php", "Please choose a priority.");
}

if (!createNotice($club["club_id"], $title, $content, $priority)) {
    goBackWithError("notices.php", "The notice could not be saved.");
}

goWithSuccess("notices.php", "The notice is posted.");
?>
