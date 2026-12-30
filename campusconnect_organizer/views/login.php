<?php
require_once "../controllers/auth.php";
checkGuest();
require_once "messages.php";
$pageTitle = "Login";
require_once "header.php";
?>

    <form action="../controllers/loginControl.php" method="post">

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Login">

        <p class="links"><a href="forgotPassword.php">Forgot password?</a></p>
    </form>

<?php require_once "footer.php"; ?>
