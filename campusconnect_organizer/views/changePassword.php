<?php
require_once "../controllers/auth.php";
checkLogin();
require_once "messages.php";
$pageTitle = "Change Password";
require_once "header.php";
?>

    <form action="../controllers/passwordControl.php" method="post" onsubmit="return validatePasswordForm()">

        <label for="currentPassword">Current Password:</label><br>
        <input type="password" id="currentPassword" name="currentPassword" required><br><br>

<?php require "passwordFields.php"; ?>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Change Password">

        <p class="links"><a href="profile.php">Back to profile</a></p>
    </form>

    <script src="js/regi.js"></script>

<?php require_once "footer.php"; ?>
