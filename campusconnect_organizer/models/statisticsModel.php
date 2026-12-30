<?php
require_once __DIR__ . "/db.php";

function getSystemStatistics() {
    return getRow("SELECT
        (SELECT COUNT(*) FROM users) AS users,
        (SELECT COUNT(*) FROM users WHERE role = 'student') AS students,
        (SELECT COUNT(*) FROM users WHERE role = 'member') AS members,
        (SELECT COUNT(*) FROM users WHERE role = 'organizer') AS organizers,
        (SELECT COUNT(*) FROM events) AS events,
        (SELECT COUNT(*) FROM events WHERE status = 'PENDING') AS pending,
        (SELECT COUNT(*) FROM event_registrations WHERE status = 'REGISTERED') AS registrations");
}

function getEventStatistics($eventId) {
    $sql = "SELECT COUNT(r.registration_id) AS registered,
        COUNT(CASE WHEN a.attendance_status = 'PRESENT' THEN 1 END) AS present,
        COUNT(f.feedback_id) AS feedback_count,
        ROUND(AVG(f.rating), 1) AS average_rating
        FROM event_registrations r
        LEFT JOIN attendance a ON a.registration_id = r.registration_id
        LEFT JOIN feedback f ON f.registration_id = r.registration_id
        WHERE r.event_id = ? AND r.status = 'REGISTERED'";
    $stats = getRow($sql, "i", array($eventId));

    $stats["percentage"] = 0;

    if ($stats["registered"] > 0) {
        $stats["percentage"] = round($stats["present"] / $stats["registered"] * 100, 1);
    }

    if ($stats["average_rating"] == null) {
        $stats["average_rating"] = 0;
    }

    return $stats;
}
?>
