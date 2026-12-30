<?php
// Read the messages from the session one time, then remove them
$error = $_SESSION["error"] ?? "";
$success = $_SESSION["success"] ?? "";
$old = $_SESSION["old"] ?? array();
unset($_SESSION["error"], $_SESSION["success"], $_SESSION["old"]);

// The value typed before the error, or the saved value
function old($name, $saved = "") {
    global $old;

    if (isset($old[$name]) && is_string($old[$name])) {
        return e($old[$name]);
    }

    return e($saved);
}
?>
