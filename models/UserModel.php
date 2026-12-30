<?php
class UserModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function findByUsernameOrEmail($identifier) {
        $stmt = $this->conn->prepare("SELECT id, username, name, email, password_hash, role, status FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function existsByUsernameOrEmail($username, $email) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function createUser($username, $name, $email, $passwordHash, $role, $studentId = null, $department = null, $clubId = null, $wing = null, $joinDate = null) {
        $stmt = $this->conn->prepare("INSERT INTO users (username, name, email, password_hash, role, student_id, department, club_id, wing, join_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssiss", $username, $name, $email, $passwordHash, $role, $studentId, $department, $clubId, $wing, $joinDate);
        if ($stmt->execute()) {
            return (int)$this->conn->insert_id;
        }
        return false;
    }

    public function updateMemberId($userId, $memberId) {
        $stmt = $this->conn->prepare("UPDATE users SET member_id = ? WHERE id = ?");
        $stmt->bind_param("si", $memberId, $userId);
        return $stmt->execute();
    }

    public function toggleStatus($userId) {
        $stmt = $this->conn->prepare("UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?");
        $stmt->bind_param("i", $userId);
        return $stmt->execute();
    }

    public function searchUsers($search = "", $roleFilter = "") {
        $like = "%" . $search . "%";
        $roleLike = $roleFilter === "" ? "%" : $roleFilter;
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE (name LIKE ? OR email LIKE ? OR username LIKE ?) AND role LIKE ? ORDER BY id");
        $stmt->bind_param("ssss", $like, $like, $like, $roleLike);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function countAll() {
        return (int)$this->conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()["total"];
    }

    public function countByRole($role) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = ?");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }
}
?>
