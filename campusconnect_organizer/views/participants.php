<?php
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
require_once "../models/registrationModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);
$events = array();

if ($club != null) {
    $events = getEventsByClub($club["club_id"]);
}

$eventId = (int) ($_GET["eventId"] ?? 0);
$event = null;

if ($eventId > 0) {
    $event = findEvent($eventId);

    if ($club == null || $event == null || $event["club_id"] != $club["club_id"]) {
        goBackWithError("myEvents.php", "You can only see your own events.");
    }
}

$canMark = $event != null && $event["status"] == "APPROVED" && $event["event_date"] <= date("Y-m-d");

require_once "messages.php";
$pageTitle = "Participants";
require_once "header.php";
?>

    <form action="participants.php" method="get">
        <label for="eventId">Choose an event:</label><br>
        <select id="eventId" name="eventId" onchange="this.form.submit()">
            <option value="0">-- choose --</option>
            <?php foreach ($events as $row) { ?>
                <option value="<?php echo $row["event_id"]; ?>" <?php if ($row["event_id"] == $eventId) { echo "selected"; } ?>><?php echo e($row["title"] . " (" . $row["event_date"] . ")"); ?></option>
            <?php } ?>
        </select>

        <?php require "showMessages.php"; ?>
    </form><br>

    <?php if ($event != null) { ?>
        <?php $participants = getParticipants($eventId); ?>

        <div class="box" style="margin-top: 20px;">
            <h3><?php echo e($event["title"]) . " (" . count($participants) . ")"; ?></h3>

            <?php if (!$canMark) { ?>
                <p>Attendance can be marked from the event day, if the event is approved.</p>
            <?php } ?>

            <?php if (count($participants) == 0) { ?>
                <p>Nobody has registered yet.</p>
            <?php } else { ?>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Attendance</th>
                        <?php if ($canMark) { ?><th>Mark</th><?php } ?>
                    </tr>
                    <?php foreach ($participants as $person) { ?>
                        <tr>
                            <td><?php echo e($person["name"]); ?></td>
                            <td><?php echo e($person["email"]); ?></td>
                            <td><?php echo e($person["phone"]); ?></td>
                            <td><?php echo ucfirst($person["role"]); ?></td>
                            <td id="attendance<?php echo $person["registration_id"]; ?>"><?php echo $person["attendance_status"] ?? "Not marked"; ?></td>
                            <?php if ($canMark) { ?>
                                <td>
                                    <button class="button" onclick="markAttendance(<?php echo $person["registration_id"]; ?>, 'PRESENT')">Present</button>
                                    <button class="button danger" onclick="markAttendance(<?php echo $person["registration_id"]; ?>, 'ABSENT')">Absent</button>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        </div>
    <?php } ?>

    <script src="js/organizer.js"></script>

<?php require_once "footer.php"; ?>
