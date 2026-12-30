<?php
// Show the notices. $notices comes from the page.
if (count($notices) == 0) {
    echo "<p>No notice yet.</p>";
}

foreach ($notices as $notice) {
?>
    <div class="card notice">
        <h3><?php echo e($notice["title"]); ?></h3>
        <p><span class="<?php echo $notice["priority"]; ?>"><?php echo $notice["priority"]; ?></span> | <?php echo date("d M Y", strtotime($notice["created_at"])); ?></p>
        <p class="text"><?php echo e($notice["content"]); ?></p>

        <?php if ($currentUser["role"] == "organizer") { ?>
            <form class="small-form" action="../controllers/noticeControl.php" method="post" onsubmit="return confirm('Delete this notice?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="noticeId" value="<?php echo $notice["notice_id"]; ?>">
                <input type="submit" class="danger" value="Delete">
            </form>
        <?php } ?>
    </div>
<?php } ?>
