<?php
require_once "auth.php";
checkPost();
checkLogin();

if ($currentUser["role"] == "admin") {
    goBackWithError("profile.php", "Admin account cannot be deleted.");
}

if (!password_verify(postPassword("password"), $currentUser["password"])) {
    goBackWithError("profile.php", "Password is not correct. The account is not deleted.");
}

// The account becomes inactive, so old registrations are not lost
updateUserStatus($currentUser["user_id"], "inactive");
$_SESSION = array();
session_regenerate_id(true);
goWithSuccess("login.php", "Your account is deleted.");
?>
