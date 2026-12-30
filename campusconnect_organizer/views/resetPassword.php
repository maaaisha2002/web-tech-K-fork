<?php
require_once "../controllers/auth.php";
checkGuest();

if (!isset($_SESSION["resetUserId"])) {
    goToPage("forgotPassword.php");
}

require_once "messages.php";
$pageTitle = "New Password";
require_once "header.php";
?>

    <form action="../controllers/resetControl.php" method="post" onsubmit="return validatePasswordForm()">

<?php require "passwordFields.php"; ?>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Save Password">
    </form>

    <script src="js/regi.js"></script>

<?php require_once "footer.php"; ?>
