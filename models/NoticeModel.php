<?php
class NoticeModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getByClub($clubId, $limit = null) {
        $limitSql = $limit !== null ? " LIMIT " . (int)$limit : "";
        $stmt = $this->conn->prepare("SELECT * FROM notices WHERE club_id = ? ORDER BY notice_date DESC, notice_id DESC" . $limitSql);
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function create($clubId, $title, $content, $priority, $author, $noticeDate) {
        $stmt = $this->conn->prepare("INSERT INTO notices (club_id, title, content, priority, author, notice_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $clubId, $title, $content, $priority, $author, $noticeDate);
        return $stmt->execute();
    }
}
?>
