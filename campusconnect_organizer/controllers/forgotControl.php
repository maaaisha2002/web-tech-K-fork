<?php
require_once "auth.php";
require_once "validation.php";
require_once "otp.php";
checkPost();
checkGuest();

$email = post("email");
$error = checkEmail($email);

if ($error != "") {
    goBackWithError("forgotPassword.php", $error);
}

unset($_SESSION["resetUserId"]);
$error = sendOtp($email, "forgot");

if ($error != "") {
    goBackWithError("forgotPassword.php", $error);
}

goToPage("verifyOtp.php");
?>
