<?php
require_once "auth.php";
require_once "validation.php";
checkPost();
checkLogin();

$name = post("fullname");
$email = post("email");
$phone = post("phone");

$error = checkPerson($name, $email, $phone, $currentUser["user_id"]);

// A student or a member can only change the email to a Gmail address
if ($error == "" && in_array($currentUser["role"], array("student", "member")) && $email != $currentUser["email"]) {
    if (!preg_match("/^[a-z0-9.]+@gmail\.com$/D", $email)) {
        $error = "New email must be a Gmail address, like name@gmail.com.";
    }
}

if ($error != "") {
    goBackWithError("editProfile.php", $error);
}

if (!updateUser($currentUser["user_id"], $name, $email, $phone)) {
    goBackWithError("editProfile.php", "The profile could not be saved.");
}

goWithSuccess("profile.php", "Your profile is updated.");
?>
