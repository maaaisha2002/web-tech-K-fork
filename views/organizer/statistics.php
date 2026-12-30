<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Event Statistics</h2>

    <form class="search" action="statistics.php" method="get">
        <select name="event_id" onchange="this.form.submit()">
            <?php while ($row = $events->fetch_assoc()) { ?>
                <option value="<?php echo $row["event_id"]; ?>" <?php if ((int)$row["event_id"] === $eventId) echo "selected"; ?>>
                    <?php echo htmlspecialchars($row["title"] . " (" . $row["event_date"] . ")"); ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" value="Show">
    </form>

    <div class="boxes">
        <div><b><?php echo $registered; ?></b> Registrations</div>
        <div><b><?php echo $present; ?></b> Present</div>
        <div><b><?php echo $turnout; ?>%</b> Attendance Rate</div>
        <div><b><?php echo $average; ?></b> Average Rating</div>
    </div>

    <h3>Student Reviews</h3>

    <?php if ($ratingCount === 0) { ?>
        <div class="card">No reviews for this event yet.</div>
    <?php } ?>

    <?php foreach ($reviews as $row) {
        $comment = $row["feedback_comment"] ?? "";
        if ($comment === "") $comment = "No text review.";
    ?>
        <div class="card">
            <p class="stars"><?php echo str_repeat("★", (int)$row["rating"]) . " (" . $row["rating"] . "/5)"; ?></p>
            <p><?php echo htmlspecialchars($comment); ?></p>
            <p><?php echo htmlspecialchars($row["feedback_at"] ?? ""); ?></p>
        </div>
    <?php } ?>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
