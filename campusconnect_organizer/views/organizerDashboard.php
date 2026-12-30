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
$pageTitle = "Organizer Dashboard";
require_once "header.php";
?>

    <div class="box">
        <?php if ($club == null) { ?>
            <p>You do not have a club yet. Please contact the administrator.</p>
        <?php } else { ?>
            <h3><?php echo e($club["club_name"]); ?></h3>
            <p><?php echo e($club["description"]); ?></p>
            <a class="button" href="eventForm.php">Create Event</a>
            <a class="button" href="myEvents.php">My Events</a>
        <?php } ?>
    </div>

    <div class="box">
        <h3>Event Statistics</h3>

        <label for="eventId">Choose an event:</label><br>
        <select id="eventId" onchange="getStatistics()">
            <option value="0">-- choose --</option>
            <?php foreach ($events as $event) { ?>
                <option value="<?php echo $event["event_id"]; ?>"><?php echo e($event["title"] . " (" . $event["event_date"] . ")"); ?></option>
            <?php } ?>
        </select>

        <?php require "showMessages.php"; ?>

        <div id="statistics" style="display: none; margin-top: 20px;">
            <div class="cards">
                <div class="card"><b id="registered"></b>Registered</div>
                <div class="card"><b id="present"></b>Present</div>
                <div class="card"><b id="percentage"></b>Attendance</div>
                <div class="card"><b id="feedbackCount"></b>Feedback</div>
                <div class="card"><b id="averageRating"></b>Average rating</div>
            </div>
        </div>
    </div>

    <script src="js/organizer.js"></script>

<?php require_once "footer.php"; ?>
