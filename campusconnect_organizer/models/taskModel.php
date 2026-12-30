<?php
require_once __DIR__ . "/db.php";

function getTasks($clubId) {
    $sql = "SELECT t.*, (SELECT COUNT(*) FROM volunteer_signups s WHERE s.task_id = t.task_id) AS taken
        FROM volunteer_tasks t WHERE t.club_id = ? ORDER BY t.task_id DESC";
    return getRows($sql, "i", array($clubId));
}

function findTask($taskId, $clubId) {
    $sql = "SELECT t.*, (SELECT COUNT(*) FROM volunteer_signups s WHERE s.task_id = t.task_id) AS taken
        FROM volunteer_tasks t WHERE t.task_id = ? AND t.club_id = ?";
    return getRow($sql, "ii", array($taskId, $clubId));
}

function getVolunteers($taskId) {
    $sql = "SELECT u.user_id, u.name, m.member_code FROM volunteer_signups s
        JOIN users u ON u.user_id = s.user_id
        JOIN club_members m ON m.user_id = u.user_id
        WHERE s.task_id = ? ORDER BY s.signup_id";
    return getRows($sql, "i", array($taskId));
}

function createTask($clubId, $eventTitle, $title, $description, $slots) {
    $sql = "INSERT INTO volunteer_tasks (club_id, event_title, title, description, slots) VALUES (?, ?, ?, ?, ?)";
    return runQuery($sql, "isssi", array($clubId, $eventTitle, $title, $description, $slots));
}

function deleteTask($taskId, $clubId) {
    return runQuery("DELETE FROM volunteer_tasks WHERE task_id = ? AND club_id = ?", "ii", array($taskId, $clubId));
}

// The table has a UNIQUE key, so one member cannot sign up twice
function saveVolunteer($taskId, $userId) {
    return runQuery("INSERT INTO volunteer_signups (task_id, user_id) VALUES (?, ?)", "ii", array($taskId, $userId));
}

function countDuties($userId) {
    $row = getRow("SELECT COUNT(*) AS total FROM volunteer_signups WHERE user_id = ?", "i", array($userId));
    return $row["total"];
}
?>
