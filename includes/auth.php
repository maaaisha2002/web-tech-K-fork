<?php
// Unified authentication and role-based access control (RBAC)
if (session_status() === PHP_SESSION_NONE) {
    session_name("CAMPUS_CONNECT");
    session_start();
}

require_once __DIR__ . "/../config/db.php";

/**
 * Returns the dashboard path for a given role relative to the project root.
 */
function getRoleDashboardPath($role) {
    switch ($role) {
        case "admin":
            return "admin/dashboard.php";
        case "organizer":
            return "organizer/dashboard.php";
        case "club_member":
            return "member/dashboard.php";
        case "student":
        default:
            return "student/dashboard.php";
    }
}

/**
 * Ensures the user is authenticated and optionally matches a required role.
 * Usage inside role folders (e.g., admin/, organizer/, member/, student/):
 *   requireRole('admin', '../');
 */
function requireRole($requiredRole = null, $basePath = "../") {
    global $conn, $timeout, $currentUser, $remaining, $userId, $clubId;

    // Not logged in -> redirect to unified login page
    if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["login_time"])) {
        header("Location: " . $basePath . "login.php");
        exit;
    }

    // Check session expiration
    $age = time() - (int)$_SESSION["login_time"];
    if ($age > $timeout) {
        session_unset();
        session_destroy();
        header("Location: " . $basePath . "login.php?expired=1");
        exit;
    }

    // Refresh activity timestamp on active requests
    $_SESSION["login_time"] = time();
    $remaining = $timeout;

    // Load current user from database
    $stmt = $conn->prepare("SELECT users.*, clubs.club_name, clubs.description AS club_description
                            FROM users
                            LEFT JOIN clubs ON users.club_id = clubs.club_id
                            WHERE users.id = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $currentUser = $stmt->get_result()->fetch_assoc();

    // User deleted or deactivated -> force logout
    if (!$currentUser || $currentUser["status"] !== "active") {
        session_unset();
        session_destroy();
        header("Location: " . $basePath . "login.php?inactive=1");
        exit;
    }

    // Role-based access control: prevent cross-role access
    if ($requiredRole !== null && $currentUser["role"] !== $requiredRole) {
        $ownDashboard = $basePath . getRoleDashboardPath($currentUser["role"]);
        header("Location: " . $ownDashboard . "?denied=1");
        exit;
    }

    $userId = (int)$currentUser["id"];
    $clubId = $currentUser["club_id"] !== null ? (int)$currentUser["club_id"] : 0;

    // Auto-generate member_id for club members if not yet assigned
    if ($currentUser["role"] === "club_member" && empty($currentUser["member_id"]) && !empty($currentUser["club_name"])) {
        $currentUser["member_id"] = makeMemberId($currentUser["club_name"], $userId);
        $upd = $conn->prepare("UPDATE users SET member_id = ? WHERE id = ?");
        $upd->bind_param("si", $currentUser["member_id"], $userId);
        $upd->execute();
    }

    return $currentUser;
}
?>
