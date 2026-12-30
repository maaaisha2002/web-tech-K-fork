<?php
class EventModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function countAll() {
        return (int)$this->conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()["total"];
    }

    public function countByStatus($status) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM events WHERE status = ?");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function getRecent($limit = 5) {
        $limit = (int)$limit;
        $sql = "SELECT events.*, clubs.club_name
                FROM events
                LEFT JOIN clubs ON events.club_id = clubs.club_id
                ORDER BY events.event_id DESC
                LIMIT $limit";
        return $this->conn->query($sql);
    }

    public function getByApprovalState($isPending = true) {
        $op = $isPending ? "=" : "!=";
        $sql = "SELECT events.*, clubs.club_name, categories.category_name
                FROM events
                LEFT JOIN clubs ON events.club_id = clubs.club_id
                LEFT JOIN categories ON events.category_id = categories.category_id
                WHERE events.status $op 'PENDING'
                ORDER BY events.event_id DESC";
        return $this->conn->query($sql);
    }

    public function updateStatus($eventId, $status) {
        $stmt = $this->conn->prepare("UPDATE events SET status = ? WHERE event_id = ?");
        $stmt->bind_param("si", $status, $eventId);
        return $stmt->execute();
    }

    public function countByClub($clubId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM events WHERE club_id = ?");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function countApprovedByClub($clubId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM events WHERE club_id = ? AND status = 'APPROVED'");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function getClubEvents($clubId, $limit = null) {
        $limitSql = $limit !== null ? " LIMIT " . (int)$limit : "";
        $stmt = $this->conn->prepare("SELECT events.*, categories.category_name,
            (SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.event_id AND registrations.status = 'REGISTERED') AS booked
            FROM events
            LEFT JOIN categories ON events.category_id = categories.category_id
            WHERE events.club_id = ?
            ORDER BY events.event_id DESC" . $limitSql);
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getClubEventsSimple($clubId) {
        $stmt = $this->conn->prepare("SELECT event_id, title, event_date, status FROM events WHERE club_id = ? ORDER BY event_id DESC");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getNewestClubEventId($clubId) {
        $stmt = $this->conn->prepare("SELECT MAX(event_id) AS id FROM events WHERE club_id = ?");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row["id"] ?? 0);
    }

    public function createEvent($clubId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience) {
        $stmt = $this->conn->prepare("INSERT INTO events
            (club_id, category_id, title, description, event_date, start_time, end_time, venue, capacity, audience, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING')");
        $stmt->bind_param("iissssssis", $clubId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience);
        return $stmt->execute();
    }

    public function cancelApprovedClubEvent($eventId, $clubId) {
        $stmt = $this->conn->prepare("UPDATE events SET status = 'CANCELLED' WHERE event_id = ? AND club_id = ? AND status = 'APPROVED'");
        $stmt->bind_param("ii", $eventId, $clubId);
        return $stmt->execute();
    }

    public function getCategories() {
        return $this->conn->query("SELECT * FROM categories ORDER BY category_id");
    }

    public function getMemberEvents($clubId, $userId) {
        $stmt = $this->conn->prepare("SELECT events.*, clubs.club_name, categories.category_name,
            (SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.event_id AND registrations.status = 'REGISTERED') AS booked,
            (SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.event_id AND registrations.status = 'REGISTERED' AND registrations.student_id = ?) AS mine
            FROM events
            LEFT JOIN clubs ON events.club_id = clubs.club_id
            LEFT JOIN categories ON events.category_id = categories.category_id
            WHERE events.status = 'APPROVED' AND (events.audience = 'PUBLIC' OR events.club_id = ?)
            ORDER BY events.event_date DESC");
        $stmt->bind_param("ii", $userId, $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getPublicApprovedEvents() {
        return $this->conn->query("SELECT events.*, clubs.club_name, categories.category_name,
            (SELECT COUNT(*) FROM registrations WHERE registrations.event_id = events.event_id AND registrations.status = 'REGISTERED') AS booked
            FROM events
            LEFT JOIN clubs ON events.club_id = clubs.club_id
            LEFT JOIN categories ON events.category_id = categories.category_id
            WHERE events.status = 'APPROVED' AND events.audience = 'PUBLIC'
            ORDER BY events.event_date DESC");
    }

    public function getPublicEventById($eventId) {
        $stmt = $this->conn->prepare("SELECT events.*, clubs.club_name, categories.category_name
            FROM events
            LEFT JOIN clubs ON events.club_id = clubs.club_id
            LEFT JOIN categories ON events.category_id = categories.category_id
            WHERE events.event_id = ? AND events.status = 'APPROVED' AND events.audience = 'PUBLIC'");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
