<?php
require_once __DIR__ . "/db.php";

function findUserById($userId) {
    return getRow("SELECT * FROM users WHERE user_id = ?", "i", array($userId));
}

function findUserByEmail($email) {
    return getRow("SELECT * FROM users WHERE email = ?", "s", array($email));
}

function findUserByPhone($phone) {
    return getRow("SELECT * FROM users WHERE phone = ?", "s", array($phone));
}

// The password must already be hashed. Returns the new id, or 0.
function createUser($name, $email, $phone, $passwordHash, $role) {
    $sql = "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = runQuery($sql, "sssss", array($name, $email, $phone, $passwordHash, $role));

    if ($stmt == false) {
        return 0;
    }

    return $stmt->insert_id;
}

function updateUser($userId, $name, $email, $phone) {
    $sql = "UPDATE users SET name = ?, email = ?, phone = ? WHERE user_id = ?";
    return runQuery($sql, "sssi", array($name, $email, $phone, $userId));
}

// A new password also removes the login lock
function updatePassword($userId, $passwordHash) {
    $sql = "UPDATE users SET password = ?, login_attempts = 0, locked_until = NULL WHERE user_id = ?";
    return runQuery($sql, "si", array($passwordHash, $userId));
}

function updateUserStatus($userId, $status) {
    return runQuery("UPDATE users SET status = ? WHERE user_id = ?", "si", array($status, $userId));
}

function saveLoginAttempts($userId, $attempts, $lockedUntil) {
    $sql = "UPDATE users SET login_attempts = ?, locked_until = ? WHERE user_id = ?";
    return runQuery($sql, "isi", array($attempts, $lockedUntil, $userId));
}

function searchUsers($search, $role) {
    $like = "%" . $search . "%";

    if ($role == "") {
        $sql = "SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY user_id DESC";
        return getRows($sql, "ss", array($like, $like));
    }

    $sql = "SELECT * FROM users WHERE (name LIKE ? OR email LIKE ?) AND role = ? ORDER BY user_id DESC";
    return getRows($sql, "sss", array($like, $like, $role));
}
?>
