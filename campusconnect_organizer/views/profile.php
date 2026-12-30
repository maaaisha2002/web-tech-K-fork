<?php
require_once "../controllers/auth.php";
require_once "../models/registrationModel.php";
checkLogin();
require_once "messages.php";
$pageTitle = "My Profile";
require_once "header.php";
?>

    <div class="box">
        <table>
            <tr><th>Name</th><td><?php echo e($currentUser["name"]); ?></td></tr>
            <tr><th>Email</th><td><?php echo e($currentUser["email"]); ?></td></tr>
            <tr><th>Phone</th><td><?php echo e($currentUser["phone"]); ?></td></tr>
            <tr><th>Role</th><td><?php echo e(ucfirst($currentUser["role"])); ?></td></tr>
            <?php if ($member != null) { ?>
                <tr><th>Club</th><td><?php echo e($member["club_name"]); ?></td></tr>
                <tr><th>Student ID</th><td><?php echo e($member["student_id"]); ?></td></tr>
                <tr><th>Wing</th><td><?php echo e($member["wing"]); ?></td></tr>
            <?php } ?>
            <?php if ($currentUser["role"] == "student" || $currentUser["role"] == "member") { ?>
                <tr><th>Points</th><td><?php echo getPoints($currentUser["user_id"]); ?></td></tr>
            <?php } ?>
            <tr><th>Member since</th><td><?php echo date("d M Y", strtotime($currentUser["created_at"])); ?></td></tr>
        </table>

        <?php require "showMessages.php"; ?>

        <p>
            <a class="button" href="editProfile.php">Edit Profile</a>
            <a class="button" href="changePassword.php">Change Password</a>
        </p>
    </div>

    <?php if ($currentUser["role"] != "admin") { ?>
        <form action="../controllers/deleteAccountControl.php" method="post" onsubmit="return confirm('Delete your account?')">
            <h3>Delete Account</h3>

            <label for="password">Write your password to delete the account:</label><br>
            <input type="password" id="password" name="password" required><br><br>

            <input type="submit" class="danger" value="Delete My Account">
        </form>
    <?php } ?>

<?php require_once "footer.php"; ?>
