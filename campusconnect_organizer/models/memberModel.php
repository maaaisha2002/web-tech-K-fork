<?php
require_once __DIR__ . "/db.php";

function findMember($userId) {
    $sql = "SELECT m.*, u.name, c.club_name FROM club_members m
        JOIN users u ON u.user_id = m.user_id
        JOIN clubs c ON c.club_id = m.club_id
        WHERE m.user_id = ?";
    return getRow($sql, "i", array($userId));
}

function findMemberByStudentId($studentId) {
    return getRow("SELECT * FROM club_members WHERE student_id = ?", "s", array($studentId));
}

// A new member is PENDING. The organizer approves the member.
function createMember($userId, $clubId, $studentId, $wing) {
    $sql = "INSERT INTO club_members (user_id, club_id, student_id, wing) VALUES (?, ?, ?, ?)";
    return runQuery($sql, "iiss", array($userId, $clubId, $studentId, $wing));
}

function getMembersByClub($clubId) {
    $sql = "SELECT m.*, u.name, u.email, u.phone FROM club_members m
        JOIN users u ON u.user_id = m.user_id
        WHERE m.club_id = ? AND u.status = 'active'
        ORDER BY m.status = 'PENDING' DESC, u.name";
    return getRows($sql, "i", array($clubId));
}

function updateMemberStatus($userId, $status, $memberCode) {
    $sql = "UPDATE club_members SET status = ?, member_code = ? WHERE user_id = ?";
    return runQuery($sql, "ssi", array($status, $memberCode, $userId));
}

// Make a member id from the club name, year and user id
// Example: AIUB Computer Club, 2026, user 7 -> ACC-2026-007
function makeMemberCode($clubName, $userId) {
    $code = "";

    foreach (explode(" ", $clubName) as $word) {
        $code = $code . strtoupper(substr($word, 0, 1));
    }

    return $code . "-" . date("Y") . "-" . sprintf("%03d", $userId);
}
?>
