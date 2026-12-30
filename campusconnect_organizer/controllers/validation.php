<?php
// The same rules as the JavaScript files, checked again in PHP.
// Each function returns an error message, or "" if the value is correct.

function checkName($name) {
    if ($name == "") {
        return "Please enter the full name.";
    }

    if (strlen($name) > 100 || !preg_match("/^[A-Za-z .'-]+$/", $name)) {
        return "Name can only have letters (maximum 100).";
    }

    return "";
}

function checkEmail($email) {
    if ($email == "") {
        return "Please enter the email.";
    }

    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Email is not valid.";
    }

    return "";
}

// 11 digits, starts with 01, third digit 3 to 9
function checkPhone($phone) {
    if (!preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        return "Phone number must be 11 digits, like 01712345678.";
    }

    return "";
}

// AIUB student ID, like 22-12345-1
function checkStudentId($studentId) {
    if (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/D", $studentId)) {
        return "Student ID must be like 22-12345-1.";
    }

    if (findMemberByStudentId($studentId) != null) {
        return "This student ID is already registered.";
    }

    return "";
}

function checkPassword($password, $confirmPassword) {
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters.";
    }

    if (strlen($password) > 72) {
        return "Password cannot be longer than 72 characters.";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must have at least one capital letter (A-Z).";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "Password must have at least one small letter (a-z).";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must have at least one number (0-9).";
    }

    if (!preg_match("/[^A-Za-z0-9]/", $password)) {
        return "Password must have at least one special character (@, #, $, ! etc).";
    }

    if ($password !== $confirmPassword) {
        return "Password and Confirm Password do not match.";
    }

    return "";
}

// Check name, email and phone together.
// $userId is the user being edited (0 for a new user).
function checkPerson($name, $email, $phone, $userId) {
    $error = checkName($name);

    if ($error == "") {
        $error = checkEmail($email);
    }

    if ($error == "") {
        $error = checkPhone($phone);
    }

    if ($error != "") {
        return $error;
    }

    $other = findUserByEmail($email);

    if ($other != null && $other["user_id"] != $userId) {
        return "This email is already registered.";
    }

    $other = findUserByPhone($phone);

    if ($other != null && $other["user_id"] != $userId) {
        return "This phone number is already registered.";
    }

    return "";
}
?>
