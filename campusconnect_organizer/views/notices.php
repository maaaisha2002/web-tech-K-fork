<?php
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
require_once "../models/noticeModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

$notices = getNotices($club["club_id"]);
require_once "messages.php";
$pageTitle = "Club Notices";
require_once "header.php";
?>

    <form action="../controllers/noticeControl.php" method="post">
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" maxlength="200" value="<?php echo old("title"); ?>" required><br><br>

        <label for="content">Notice:</label><br>
        <textarea id="content" name="content" rows="4" maxlength="2000" required><?php echo old("content"); ?></textarea><br><br>

        <label for="priority">Priority:</label><br>
        <select id="priority" name="priority">
            <option value="General">General</option>
            <option value="Important">Important</option>
            <option value="Urgent">Urgent</option>
        </select><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Post Notice">
    </form>

    <div class="box" style="margin-top: 20px;">
        <?php require "noticeList.php"; ?>
    </div>

<?php require_once "footer.php"; ?>
