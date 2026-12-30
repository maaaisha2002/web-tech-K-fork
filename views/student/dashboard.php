<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Welcome, <?php echo htmlspecialchars($currentUser["name"]); ?></h2>

    <?php if (isset($_GET["denied"])) { ?>
        <p class="denied">Access denied: You do not have permission to open that page.</p>
    <?php } ?>

    <p class="center">
        Student ID: <b><?php echo htmlspecialchars($currentUser["student_id"] ?? "Not set"); ?></b> |
        Department: <b><?php echo htmlspecialchars($currentUser["department"] ?? "Not set"); ?></b>
    </p>

    <div class="boxes">
        <div><b><?php echo $upcomingCount; ?></b> Upcoming Events</div>
        <div><b><?php echo $attended; ?></b> Events Attended</div>
    </div>

    <h3>Upcoming Event Pass</h3>

    <?php if ($next) { ?>
        <div class="card">
            <p class="APPROVED">CONFIRMED PASS</p>
            <h3><?php echo htmlspecialchars($next["title"]); ?></h3>
            <p><b>Club:</b> <?php echo htmlspecialchars($next["club_name"] ?? "Unknown Club"); ?></p>
            <p><b>Category:</b> <?php echo htmlspecialchars($next["category_name"] ?? "General"); ?></p>
            <p><b>Date:</b> <?php echo htmlspecialchars($next["event_date"]); ?></p>
            <p><b>Time:</b> <?php echo htmlspecialchars($next["start_time"] . " - " . $next["end_time"]); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($next["venue"]); ?></p>
            <p><b>Student:</b> <?php echo htmlspecialchars($currentUser["name"]); ?></p>
        </div>
    <?php } else { ?>
        <div class="card">
            <p>You have no upcoming events.</p>
            <p><a href="events.php">Browse events</a></p>
        </div>
    <?php } ?>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
