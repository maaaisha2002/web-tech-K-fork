<?php
// This page is used to create an event and to edit an event
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
require_once "../models/eventModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

$eventId = (int) ($_GET["eventId"] ?? 0);
$event = array("title" => "", "description" => "", "category_id" => "", "event_date" => "", "start_time" => "", "end_time" => "", "venue" => "", "capacity" => "", "audience" => "PUBLIC");
$pageTitle = "Create Event";

if ($eventId > 0) {
    $event = findEvent($eventId);
    $pageTitle = "Edit Event";

    if ($event == null || $event["club_id"] != $club["club_id"]) {
        goBackWithError("myEvents.php", "You can only edit your own events.");
    }
}

require_once "messages.php";
require_once "header.php";
?>

    <form action="../controllers/eventControl.php" method="post" onsubmit="return validateEventForm()">
        <input type="hidden" name="eventId" value="<?php echo $eventId; ?>">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" value="<?php echo old("title", $event["title"]); ?>" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="4" required><?php echo old("description", $event["description"]); ?></textarea><br><br>

        <label for="categoryId">Category:</label><br>
        <select id="categoryId" name="categoryId" required>
            <option value="">-- choose --</option>
            <?php foreach (getCategories() as $category) { ?>
                <option value="<?php echo $category["category_id"]; ?>" <?php if (old("categoryId", $event["category_id"]) == $category["category_id"]) { echo "selected"; } ?>><?php echo e($category["category_name"]); ?></option>
            <?php } ?>
        </select><br><br>

        <label for="eventDate">Date:</label><br>
        <input type="date" id="eventDate" name="eventDate" min="<?php echo date("Y-m-d"); ?>" value="<?php echo old("eventDate", $event["event_date"]); ?>" required><br><br>

        <label for="startTime">Start Time:</label><br>
        <input type="time" id="startTime" name="startTime" value="<?php echo old("startTime", substr($event["start_time"], 0, 5)); ?>" required><br><br>

        <label for="endTime">End Time:</label><br>
        <input type="time" id="endTime" name="endTime" value="<?php echo old("endTime", substr($event["end_time"], 0, 5)); ?>" required><br><br>

        <label for="venue">Venue:</label><br>
        <select id="venue" name="venue" required>
            <option value="">-- choose --</option>
            <?php foreach (getVenues() as $venue) { ?>
                <option value="<?php echo e($venue["venue_name"]); ?>" <?php if (old("venue", $event["venue"]) == e($venue["venue_name"])) { echo "selected"; } ?>><?php echo e($venue["venue_name"]); ?></option>
            <?php } ?>
        </select><br><br>

        <label for="audience">Who can join:</label><br>
        <select id="audience" name="audience">
            <option value="PUBLIC">Everyone</option>
            <option value="MEMBER" <?php if (old("audience", $event["audience"]) == "MEMBER") { echo "selected"; } ?>>Club members only</option>
        </select><br><br>

        <label for="capacity">Capacity:</label><br>
        <input type="number" id="capacity" name="capacity" min="1" max="10000" value="<?php echo old("capacity", $event["capacity"]); ?>" required><br><br>

        <?php require "showMessages.php"; ?>

        <input type="submit" value="Save Event">

        <p class="links"><a href="myEvents.php">Back to my events</a></p>
    </form>

    <script src="js/organizer.js"></script>

<?php require_once "footer.php"; ?>
