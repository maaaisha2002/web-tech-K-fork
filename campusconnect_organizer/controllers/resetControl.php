<?php
require_once "auth.php";
require_once "validation.php";
checkPost();
checkGuest();

if (!isset($_SESSION["resetUserId"]) || time() > $_SESSION["resetExpires"]) {
    goBackWithError("forgotPassword.php", "Please verify your email again.");
}

$password = postPassword("password");
$error = checkPassword($password, postPassword("confirmPassword"));

if ($error != "") {
    goBackWithError("resetPassword.php", $error);
}

updatePassword($_SESSION["resetUserId"], password_hash($password, PASSWORD_DEFAULT));
unset($_SESSION["resetUserId"], $_SESSION["resetExpires"]);

goWithSuccess("login.php", "Your password is changed. Please log in.");
?>
