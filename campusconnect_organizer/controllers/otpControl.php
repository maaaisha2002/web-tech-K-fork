<?php
require_once "auth.php";
require_once "otp.php";
checkPost();
checkGuest();

if (!isset($_SESSION["otp"])) {
    goBackWithError("login.php", "Please start again.");
}

// Send a new OTP
if (post("action") == "resend") {
    if (time() - $_SESSION["otpSentAt"] < 60) {
        goBackWithError("verifyOtp.php", "Please wait one minute before asking for a new OTP.");
    }

    $error = sendOtp($_SESSION["otpEmail"], $_SESSION["otpPurpose"]);

    if ($error != "") {
        goBackWithError("verifyOtp.php", $error);
    }

    goWithSuccess("verifyOtp.php", "A new OTP is sent.");
}

// Check the OTP
if (time() > $_SESSION["otpExpires"]) {
    goBackWithError("verifyOtp.php", "The OTP is expired. Please ask for a new one.");
}

if ($_SESSION["otpTries"] >= 5) {
    goBackWithError("verifyOtp.php", "Too many wrong tries. Please ask for a new OTP.");
}

if (!password_verify(post("otp"), $_SESSION["otp"])) {
    $_SESSION["otpTries"] = $_SESSION["otpTries"] + 1;
    goBackWithError("verifyOtp.php", "The OTP is not correct.");
}

$email = $_SESSION["otpEmail"];
$purpose = $_SESSION["otpPurpose"];
clearOtp();

// Forgot password: now the user can write a new password
if ($purpose == "forgot") {
    $person = findUserByEmail($email);

    if ($person == null || $person["status"] != "active") {
        goBackWithError("login.php", "Please start again.");
    }

    $_SESSION["resetUserId"] = $person["user_id"];
    $_SESSION["resetExpires"] = time() + 10 * 60;
    goToPage("resetPassword.php");
}

goToPage("login.php");
?>
