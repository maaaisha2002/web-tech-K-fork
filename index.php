<?php
require_once __DIR__ . "/includes/auth.php";

// Optional Front Controller routing (?controller=...&action=...)
$controllerParam = $_GET["controller"] ?? "";
$actionParam = $_GET["action"] ?? "";

if ($controllerParam === "auth") {
    require_once __DIR__ . "/controllers/AuthController.php";
    $ctrl = new AuthController($conn, "");
    if ($actionParam === "register") {
        $ctrl->register();
    } elseif ($actionParam === "logout") {
        $ctrl->logout();
    } else {
        $ctrl->login();
    }
    exit;
}

if (isset($_SESSION["user_id"]) && isset($_SESSION["role"]) && isset($_SESSION["login_time"])) {
    if (time() - (int)$_SESSION["login_time"] <= $timeout) {
        header("Location: " . getRoleDashboardPath($_SESSION["role"]));
        exit;
    }
}

header("Location: login.php");
exit;
?>
