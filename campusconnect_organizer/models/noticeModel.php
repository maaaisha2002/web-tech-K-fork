<?php
require_once __DIR__ . "/db.php";

// Newest notice first
function getNotices($clubId) {
    return getRows("SELECT * FROM notices WHERE club_id = ? ORDER BY notice_id DESC", "i", array($clubId));
}

function createNotice($clubId, $title, $content, $priority) {
    $sql = "INSERT INTO notices (club_id, title, content, priority) VALUES (?, ?, ?, ?)";
    return runQuery($sql, "isss", array($clubId, $title, $content, $priority));
}

// The club id is checked too, so nobody can delete a notice of another club
function deleteNotice($noticeId, $clubId) {
    return runQuery("DELETE FROM notices WHERE notice_id = ? AND club_id = ?", "ii", array($noticeId, $clubId));
}
?>
