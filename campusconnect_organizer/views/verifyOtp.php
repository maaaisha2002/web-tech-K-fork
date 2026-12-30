<?php
require_once "../controllers/auth.php";
checkGuest();

if (!isset($_SESSION["otp"])) {
    goToPage("login.php");
}

require_once "messages.php";
$pageTitle = "Verify OTP";
require_once "header.php";
?>

    <?php if (isset($_SESSION["demoOtp"])) { ?>
        <p class="note">Demo mode: email is not set up in config.php. Your OTP is <strong id="demoOtp"><?php echo e($_SESSION["demoOtp"]); ?></strong></p>
    <?php } ?>

    <form action="../controllers/otpControl.php" method="post">

        <p>If the email is correct, a 5 digit OTP is sent to <strong><?php echo e($_SESSION["otpEmail"]); ?></strong>. It works for 10 minutes.</p>

        <label for="otp">OTP:</label><br>
        <input type="text" id="otp" name="otp" maxlength="5" autocomplete="one-time-code" required><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Verify">
    </form>

    <form class="small-form" style="display: block; margin: 20px auto; text-align: center;" action="../controllers/otpControl.php" method="post">
        <input type="hidden" name="action" value="resend">
        <input type="submit" value="Send OTP again">
    </form>

<?php require_once "footer.php"; ?>
