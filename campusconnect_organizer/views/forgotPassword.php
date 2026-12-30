<?php
require_once "../controllers/auth.php";
checkGuest();
require_once "messages.php";
$pageTitle = "Forgot Password";
require_once "header.php";
?>

    <form action="../controllers/forgotControl.php" method="post">

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>" required><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Send OTP">

        <p class="links"><a href="login.php">Back to login</a></p>
    </form>

<?php require_once "footer.php"; ?>
