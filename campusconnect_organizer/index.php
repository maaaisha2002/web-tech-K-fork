<?php
require_once __DIR__ . "/controllers/auth.php";

if ($currentUser != null) {
    header("Location: views/" . getDashboard($currentUser["role"]));
} else {
    header("Location: views/login.php");
}
exit();
?>
