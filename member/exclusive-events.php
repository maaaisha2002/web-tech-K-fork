<?php
require_once __DIR__ . "/../controllers/MemberController.php";
$controller = new MemberController($conn, "../");
$controller->exclusiveEvents();
?>
