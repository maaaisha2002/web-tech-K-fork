<?php
require_once "auth.php";
checkPost();
checkGuest();

$email = post("email");
$password = postPassword("password");

if ($email == "" || $password == "") {
    goBackWithError("login.php", "Please enter your email and password.");
}

$person = findUserByEmail($email);

if ($person == null) {
    goBackWithError("login.php", "Email or password is not correct.");
}

// Too many wrong passwords
if ($person["locked_until"] != null && strtotime($person["locked_until"]) > time()) {
    goBackWithError("login.php", "Too many wrong passwords. Please try again after 5 minutes.");
}

if (!password_verify($password, $person["password"])) {
    $attempts = $person["login_attempts"] + 1;
    $lockedUntil = null;

    // After 5 wrong passwords, lock the account for 5 minutes
    if ($attempts >= 5) {
        $attempts = 0;
        $lockedUntil = date("Y-m-d H:i:s", time() + 5 * 60);
    }

    saveLoginAttempts($person["user_id"], $attempts, $lockedUntil);
    goBackWithError("login.php", "Email or password is not correct.");
}

if ($person["status"] != "active") {
    goBackWithError("login.php", "This account is inactive. Please contact the administrator.");
}

// Only this role can log in here
if ($person["role"] != $siteRole) {
    goBackWithError("login.php", "This page is only for " . $siteRole . " accounts.");
}

saveLoginAttempts($person["user_id"], 0, null);

// Remember the user in the session
session_regenerate_id(true);
$_SESSION = array();
$_SESSION["userId"] = $person["user_id"];
$_SESSION["loginTime"] = time();

goToPage(getDashboard($person["role"]));
?>
