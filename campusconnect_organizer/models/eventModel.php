<?php
require_once __DIR__ . "/db.php";

// Every event query starts with this part
$eventSelect = "SELECT e.*, c.club_name, cat.category_name, u.name AS organizer_name, u.email AS organizer_email,
    (SELECT COUNT(*) FROM event_registrations r WHERE r.event_id = e.event_id AND r.status = 'REGISTERED') AS registered_count
    FROM events e
    JOIN clubs c ON c.club_id = e.club_id
    JOIN categories cat ON cat.category_id = e.category_id
    JOIN users u ON u.user_id = c.organizer_id ";

function getCategories() {
    return getRows("SELECT * FROM categories ORDER BY category_name");
}

function findCategory($categoryId) {
    return getRow("SELECT * FROM categories WHERE category_id = ?", "i", array($categoryId));
}

function getVenues() {
    return getRows("SELECT * FROM venues ORDER BY venue_name");
}

function findVenue($venueName) {
    return getRow("SELECT * FROM venues WHERE venue_name = ?", "s", array($venueName));
}

function createVenue($venueName) {
    return runQuery("INSERT INTO venues (venue_name) VALUES (?)", "s", array($venueName));
}

function findEvent($eventId) {
    global $eventSelect;
    return getRow($eventSelect . "WHERE e.event_id = ?", "i", array($eventId));
}

function getEventsByClub($clubId) {
    global $eventSelect;
    return getRows($eventSelect . "WHERE e.club_id = ? ORDER BY e.event_date DESC", "i", array($clubId));
}

function getEventsByStatus($status) {
    global $eventSelect;
    return getRows($eventSelect . "WHERE e.status = ? ORDER BY e.event_date", "s", array($status));
}

// Approved events that are not over.
// Everyone sees public events. A member also sees the member events of his or her own club.
// $clubId is 0 for a student. $audience is "" (all) or "MEMBER".
function searchEvents($search, $categoryId, $clubId, $audience) {
    global $eventSelect;

    $like = "%" . $search . "%";
    $today = date("Y-m-d");

    $sql = $eventSelect . "WHERE e.status = 'APPROVED' AND e.event_date >= ?
        AND (e.title LIKE ? OR e.venue LIKE ? OR c.club_name LIKE ?)
        AND (e.audience = 'PUBLIC' OR e.club_id = ?)";

    if ($audience == "MEMBER") {
        $sql = $sql . " AND e.audience = 'MEMBER'";
    }

    if ($categoryId > 0) {
        $sql = $sql . " AND e.category_id = ? ORDER BY e.event_date, e.start_time";
        return getRows($sql, "ssssii", array($today, $like, $like, $like, $clubId, $categoryId));
    }

    $sql = $sql . " ORDER BY e.event_date, e.start_time";
    return getRows($sql, "ssssi", array($today, $like, $like, $like, $clubId));
}

function createEvent($clubId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience) {
    $sql = "INSERT INTO events (club_id, category_id, title, description, event_date, start_time, end_time, venue, capacity, audience)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    return runQuery($sql, "iissssssis", array($clubId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience));
}

// An edited event goes back to PENDING, so the admin checks it again
function updateEvent($eventId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience) {
    $sql = "UPDATE events SET category_id = ?, title = ?, description = ?, event_date = ?, start_time = ?, end_time = ?,
        venue = ?, capacity = ?, audience = ?, status = 'PENDING' WHERE event_id = ?";
    return runQuery($sql, "issssssisi", array($categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience, $eventId));
}

function updateEventStatus($eventId, $status) {
    return runQuery("UPDATE events SET status = ? WHERE event_id = ?", "si", array($status, $eventId));
}
?>
