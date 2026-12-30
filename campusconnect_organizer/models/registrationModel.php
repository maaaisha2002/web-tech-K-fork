<?php
require_once __DIR__ . "/db.php";

function findRegistration($eventId, $studentId) {
    $sql = "SELECT * FROM event_registrations WHERE event_id = ? AND student_id = ?";
    return getRow($sql, "ii", array($eventId, $studentId));
}

function findRegistrationById($registrationId) {
    return getRow("SELECT * FROM event_registrations WHERE registration_id = ?", "i", array($registrationId));
}

// Find another registered event of this student at the same time
function findTimeClash($studentId, $event) {
    $sql = "SELECT e.title FROM event_registrations r
        JOIN events e ON e.event_id = r.event_id
        WHERE r.student_id = ? AND r.status = 'REGISTERED' AND e.status = 'APPROVED'
        AND e.event_id != ? AND e.event_date = ? AND e.start_time < ? AND e.end_time > ?
        LIMIT 1";
    return getRow($sql, "iisss", array($studentId, $event["event_id"], $event["event_date"], $event["end_time"], $event["start_time"]));
}

// If the student cancelled before, the old row becomes REGISTERED again
function saveRegistration($eventId, $studentId) {
    $sql = "INSERT INTO event_registrations (event_id, student_id) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE status = 'REGISTERED', registered_at = CURRENT_TIMESTAMP";
    return runQuery($sql, "ii", array($eventId, $studentId));
}

function cancelRegistration($registrationId) {
    $sql = "UPDATE event_registrations SET status = 'CANCELLED' WHERE registration_id = ?";
    return runQuery($sql, "i", array($registrationId));
}

function getRegistrationsByStudent($studentId) {
    $sql = "SELECT r.*, e.title, e.event_date, e.start_time, e.end_time, e.venue, e.status AS event_status,
        c.club_name, a.attendance_status, f.rating
        FROM event_registrations r
        JOIN events e ON e.event_id = r.event_id
        JOIN clubs c ON c.club_id = e.club_id
        LEFT JOIN attendance a ON a.registration_id = r.registration_id
        LEFT JOIN feedback f ON f.registration_id = r.registration_id
        WHERE r.student_id = ?
        ORDER BY e.event_date DESC";
    return getRows($sql, "i", array($studentId));
}

function getParticipants($eventId) {
    $sql = "SELECT r.registration_id, r.registered_at, u.name, u.email, u.phone, u.role, a.attendance_status
        FROM event_registrations r
        JOIN users u ON u.user_id = r.student_id
        LEFT JOIN attendance a ON a.registration_id = r.registration_id
        WHERE r.event_id = ? AND r.status = 'REGISTERED'
        ORDER BY u.name";
    return getRows($sql, "i", array($eventId));
}

function findAttendance($registrationId) {
    return getRow("SELECT * FROM attendance WHERE registration_id = ?", "i", array($registrationId));
}

function saveAttendance($registrationId, $status) {
    $sql = "INSERT INTO attendance (registration_id, attendance_status) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE attendance_status = ?, marked_at = CURRENT_TIMESTAMP";
    return runQuery($sql, "iss", array($registrationId, $status, $status));
}

// A student or a member starts with 1000 points and gets 100 for every event he or she attended.
// The points are counted here, so nobody can change them from the browser.
function getPoints($studentId) {
    $sql = "SELECT COUNT(*) AS total FROM event_registrations r
        JOIN attendance a ON a.registration_id = r.registration_id
        WHERE r.student_id = ? AND r.status = 'REGISTERED' AND a.attendance_status = 'PRESENT'";
    $row = getRow($sql, "i", array($studentId));
    return 1000 + $row["total"] * 100;
}

function findFeedback($registrationId) {
    return getRow("SELECT * FROM feedback WHERE registration_id = ?", "i", array($registrationId));
}

function saveFeedback($registrationId, $rating, $comment) {
    $sql = "INSERT INTO feedback (registration_id, rating, comment) VALUES (?, ?, ?)";
    return runQuery($sql, "iis", array($registrationId, $rating, $comment));
}
?>
