<?php
require_once "auth.php";
require_once "validation.php";
checkPost();
checkLogin();

$currentPassword = postPassword("currentPassword");
$password = postPassword("password");

if (!password_verify($currentPassword, $currentUser["password"])) {
    goBackWithError("changePassword.php", "Your current password is not correct.");
}

$error = checkPassword($password, postPassword("confirmPassword"));

if ($error == "" && $password == $currentPassword) {
    $error = "The new password must be different from the old one.";
}

if ($error != "") {
    goBackWithError("changePassword.php", $error);
}

updatePassword($currentUser["user_id"], password_hash($password, PASSWORD_DEFAULT));
goWithSuccess("profile.php", "Your password is changed.");
?>
