<?php
require_once __DIR__ . "/db.php";

function findClubByOrganizer($organizerId) {
    return getRow("SELECT * FROM clubs WHERE organizer_id = ?", "i", array($organizerId));
}

function findClubById($clubId) {
    return getRow("SELECT * FROM clubs WHERE club_id = ?", "i", array($clubId));
}

function getClubs() {
    return getRows("SELECT * FROM clubs ORDER BY club_name");
}

function findClubByName($clubName) {
    return getRow("SELECT * FROM clubs WHERE club_name = ?", "s", array($clubName));
}

function createClub($clubName, $description, $organizerId) {
    $sql = "INSERT INTO clubs (club_name, description, organizer_id) VALUES (?, ?, ?)";
    return runQuery($sql, "ssi", array($clubName, $description, $organizerId));
}
?>
