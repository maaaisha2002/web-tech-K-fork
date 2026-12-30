<?php
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
require_once "../models/taskModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

$tasks = getTasks($club["club_id"]);
require_once "messages.php";
$pageTitle = "Volunteer Tasks";
require_once "header.php";
?>

    <form action="../controllers/taskControl.php" method="post">
        <label for="eventTitle">Event:</label><br>
        <select id="eventTitle" name="eventTitle" required>
            <option value="">-- choose --</option>
            <?php foreach (getEventsByClub($club["club_id"]) as $event) { ?>
                <?php if ($event["event_date"] >= date("Y-m-d") && ($event["status"] == "PENDING" || $event["status"] == "APPROVED")) { ?>
                    <option value="<?php echo e($event["title"]); ?>" <?php if (old("eventTitle") == e($event["title"])) { echo "selected"; } ?>><?php echo e($event["title"]); ?></option>
                <?php } ?>
            <?php } ?>
        </select><br><br>

        <label for="title">Task:</label><br>
        <input type="text" id="title" name="title" maxlength="200" value="<?php echo old("title"); ?>" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="3" maxlength="1000" required><?php echo old("description"); ?></textarea><br><br>

        <label for="slots">How many volunteers:</label><br>
        <input type="number" id="slots" name="slots" min="1" max="100" value="<?php echo old("slots"); ?>" required><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Add Task">
    </form>

    <div class="box" style="margin-top: 20px;">
        <table>
            <tr>
                <th>Task</th>
                <th>Event</th>
                <th>Taken</th>
                <th>Volunteers</th>
                <th>Action</th>
            </tr>
            <?php foreach ($tasks as $task) { ?>
                <tr>
                    <td><?php echo e($task["title"]); ?></td>
                    <td><?php echo e($task["event_title"]); ?></td>
                    <td><?php echo $task["taken"] . " / " . $task["slots"]; ?></td>
                    <td>
                        <?php foreach (getVolunteers($task["task_id"]) as $volunteer) { ?>
                            <div><?php echo e($volunteer["name"]); ?></div>
                        <?php } ?>
                    </td>
                    <td>
                        <form class="small-form" action="../controllers/taskControl.php" method="post" onsubmit="return confirm('Delete this task?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="taskId" value="<?php echo $task["task_id"]; ?>">
                            <input type="submit" class="danger" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php require_once "footer.php"; ?>
