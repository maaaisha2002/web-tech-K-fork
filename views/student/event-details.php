<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Event Details</h2>

    <p id="error"></p>
    <p id="success" class="success"></p>

    <?php if (!$event) { ?>
        <div class="card">This event is not available.</div>
    <?php } else {
        $left = max(0, (int)$event["capacity"] - $booked);
    ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($event["title"]); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($event["description"] ?? "")); ?></p>
            <p><b>Club:</b> <?php echo htmlspecialchars($event["club_name"] ?? "Unknown Club"); ?></p>
            <p><b>Category:</b> <?php echo htmlspecialchars($event["category_name"] ?? "General"); ?></p>
            <p><b>Date:</b> <?php echo htmlspecialchars($event["event_date"]); ?></p>
            <p><b>Time:</b> <?php echo htmlspecialchars($event["start_time"] . " - " . $event["end_time"]); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($event["venue"]); ?></p>
            <p><b>Seats left:</b> <span id="left"><?php echo $left; ?></span> / <?php echo $event["capacity"]; ?></p>

            <?php if ($mine) { ?>
                <button disabled>Registered</button>
            <?php } elseif ($event["event_date"] < date("Y-m-d")) { ?>
                <p><b>This event is finished.</b></p>
            <?php } elseif ($left === 0) { ?>
                <p><b>All seats are booked.</b></p>
            <?php } else { ?>
                <button id="button" onclick="bookEvent(<?php echo $eventId; ?>)">Confirm Registration</button>
            <?php } ?>
        </div>
    <?php } ?>

    <p class="center"><a href="events.php">Back to all events</a> | <a href="my-registrations.php">My registrations</a></p>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
