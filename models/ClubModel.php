<?php
class ClubModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        return $this->conn->query("SELECT club_id, club_name, description FROM clubs ORDER BY club_id");
    }

    public function findById($clubId) {
        $stmt = $this->conn->prepare("SELECT club_id, club_name, description FROM clubs WHERE club_id = ?");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function existsByName($clubName) {
        $stmt = $this->conn->prepare("SELECT club_id FROM clubs WHERE club_name = ? LIMIT 1");
        $stmt->bind_param("s", $clubName);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function createWithOrganizer($clubName, $clubDesc, $username, $name, $email, $passwordHash) {
        $this->conn->begin_transaction();

        $stmt1 = $this->conn->prepare("INSERT INTO clubs (club_name, description) VALUES (?, ?)");
        $stmt1->bind_param("ss", $clubName, $clubDesc);
        $clubSaved = $stmt1->execute();
        $newClubId = (int)$this->conn->insert_id;

        $stmt2 = $this->conn->prepare("INSERT INTO users (username, name, email, password_hash, role, club_id) VALUES (?, ?, ?, ?, 'organizer', ?)");
        $stmt2->bind_param("ssssi", $username, $name, $email, $passwordHash, $newClubId);
        $userSaved = $stmt2->execute();
        $organizerId = (int)$this->conn->insert_id;

        $stmt3 = $this->conn->prepare("UPDATE clubs SET organizer_id = ? WHERE club_id = ?");
        $stmt3->bind_param("ii", $organizerId, $newClubId);
        $linkSaved = $stmt3->execute();

        if ($clubSaved && $userSaved && $linkSaved) {
            $this->conn->commit();
            return true;
        }

        $this->conn->rollback();
        return false;
    }

    public function countAll() {
        return (int)$this->conn->query("SELECT COUNT(*) AS total FROM clubs")->fetch_assoc()["total"];
    }
}
?>
