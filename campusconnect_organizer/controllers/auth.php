<?php
// This file starts the session and checks who is logged in.
// Every page and every controller uses it.
require_once __DIR__ . "/../models/userModel.php";
require_once __DIR__ . "/../models/memberModel.php";

$loginTime = 24 * 60 * 60; // login stays for 24 hours

ini_set("session.gc_maxlifetime", $loginTime);
session_name("campusconnect_organizer");
session_set_cookie_params(array(
    "lifetime" => $loginTime,
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
));
session_start();

// Find the logged in user
$currentUser = null;

if (isset($_SESSION["userId"])) {
    $currentUser = findUserById($_SESSION["userId"]);

    // Log out if 24 hours are over or the account is inactive
    if ($currentUser == null || $currentUser["role"] != $siteRole || $currentUser["status"] != "active" || time() - $_SESSION["loginTime"] > $loginTime) {
        $currentUser = null;
        $_SESSION = array();
        $_SESSION["error"] = "Please log in again.";
    }
}

// Club information of a logged in club member (null for other users)
$member = null;

if ($currentUser != null && $currentUser["role"] == "member") {
    $member = findMember($currentUser["user_id"]);
}

function isApprovedMember() {
    global $member;
    return $member != null && $member["status"] == "APPROVED";
}

// Can this user see and join the event?
function canSeeEvent($event) {
    global $currentUser, $member;

    if ($event == null || $event["status"] != "APPROVED") {
        return false;
    }

    if ($event["audience"] == "PUBLIC") {
        return $currentUser["role"] == "student" || isApprovedMember();
    }

    return isApprovedMember() && $member["club_id"] == $event["club_id"];
}

function getDashboard($role) {
    if ($role == "admin") {
        return "adminDashboard.php";
    }

    if ($role == "member") {
        return "memberDashboard.php";
    }

    if ($role == "organizer") {
        return "organizerDashboard.php";
    }

    return "studentDashboard.php";
}

// Show text safely on the page, so nobody can add their own HTML or JavaScript
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// Go to a page of the views folder
function goToPage($page) {
    header("Location: ../views/" . $page);
    exit();
}

// Go back with an error. The typed values are kept, but never the passwords.
function goBackWithError($page, $error) {
    $old = $_POST;
    unset($old["password"], $old["confirmPassword"], $old["currentPassword"]);

    $_SESSION["error"] = $error;
    $_SESSION["old"] = $old;
    goToPage($page);
}

function goWithSuccess($page, $message) {
    $_SESSION["success"] = $message;
    goToPage($page);
}

// Read a value from the form without a warning when it is missing
function post($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return trim($_POST[$name]);
    }

    return "";
}

// Passwords are not trimmed
function postPassword($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return $_POST[$name];
    }

    return "";
}

// Controllers only accept a submitted form
function checkPost() {
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: ../index.php");
        exit();
    }
}

// Pages for logged in users
function checkLogin() {
    global $currentUser;

    if ($currentUser == null) {
        $_SESSION["error"] = "Please log in to continue.";
        goToPage("login.php");
    }
}

// Pages for one role only
function checkRole($role) {
    global $currentUser;

    checkLogin();

    if ($currentUser["role"] != $role) {
        goToPage(getDashboard($currentUser["role"]));
    }
}

// Pages for club members only. The organizer must approve the member first.
function checkMember() {
    checkRole("member");

    if (!isApprovedMember()) {
        goToPage("memberDashboard.php");
    }
}

// Pages for students and club members (events, registrations, feedback)
function checkParticipant() {
    global $currentUser;

    checkLogin();

    if ($currentUser["role"] == "member") {
        checkMember();
    } else {
        checkRole("student");
    }
}

// Pages for visitors only (login, register)
function checkGuest() {
    global $currentUser;

    if ($currentUser != null) {
        goToPage(getDashboard($currentUser["role"]));
    }
}

// Send JSON to JavaScript
function sendJson($data) {
    header("Content-Type: application/json"); // tell the browser: this is JSON
    echo json_encode($data);
    exit();
}

function checkRoleJson($role) {
    global $currentUser;

    if ($currentUser == null || $currentUser["role"] != $role) {
        sendJson(array("error" => "Please log in again."));
    }
}

function checkParticipantJson() {
    global $currentUser;

    if ($currentUser == null || ($currentUser["role"] != "student" && !isApprovedMember())) {
        sendJson(array("error" => "Please log in again."));
    }
}
?>
