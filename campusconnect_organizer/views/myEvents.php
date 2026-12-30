<?php
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);
$events = array();

if ($club != null) {
    $events = getEventsByClub($club["club_id"]);
}

require_once "messages.php";
$pageTitle = "My Events";
require_once "header.php";
?>

    <div class="box">
        <a class="button" href="eventForm.php">Create Event</a>

        <?php require "showMessages.php"; ?>

        <?php if (count($events) == 0) { ?>
            <p>You have no event yet.</p>
        <?php } else { ?>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Registered</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($events as $event) { ?>
                    <tr>
                        <td><?php echo e($event["title"]); ?></td>
                        <td><?php echo e($event["category_name"]); ?></td>
                        <td><?php echo date("d M Y", strtotime($event["event_date"])) . ", " . substr($event["start_time"], 0, 5); ?></td>
                        <td><?php echo e($event["venue"]); ?></td>
                        <td><?php echo $event["registered_count"] . " / " . $event["capacity"]; ?></td>
                        <td><?php echo $event["status"]; ?></td>
                        <td>
                            <?php if ($event["status"] == "PENDING" || $event["status"] == "REJECTED") { ?>
                                <a class="button" href="eventForm.php?eventId=<?php echo $event["event_id"]; ?>">Edit</a>
                            <?php } ?>

                            <?php if ($event["status"] == "APPROVED") { ?>
                                <a class="button" href="participants.php?eventId=<?php echo $event["event_id"]; ?>">Participants</a>
                            <?php } ?>

                            <?php if ($event["status"] == "PENDING" || $event["status"] == "APPROVED") { ?>
                                <form class="small-form" action="../controllers/eventCancelControl.php" method="post" onsubmit="return confirm('Cancel this event?')">
                                    <input type="hidden" name="eventId" value="<?php echo $event["event_id"]; ?>">
                                    <input type="submit" class="danger" value="Cancel">
                                </form>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </div>

<?php require_once "footer.php"; ?>
