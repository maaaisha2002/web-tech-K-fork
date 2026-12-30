<?php
require_once "auth.php";

$_SESSION = array();
session_regenerate_id(true);
goWithSuccess("login.php", "You are logged out.");
?>
