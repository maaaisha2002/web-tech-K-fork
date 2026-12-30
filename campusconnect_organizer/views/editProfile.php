<?php
require_once "../controllers/auth.php";
checkLogin();
require_once "messages.php";
$person = $currentUser;
$pageTitle = "Edit Profile";
require_once "header.php";
?>

    <form action="../controllers/profileControl.php" method="post" onsubmit="return validatePersonForm()">

<?php require "personFields.php"; ?>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Save">

        <p class="links"><a href="profile.php">Back to profile</a></p>
    </form>

    <script src="js/regi.js"></script>

<?php require_once "footer.php"; ?>
