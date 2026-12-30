<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Campus Events</h2>

    <form class="search" onsubmit="return false">
        <input type="text" id="search" placeholder="Search title, club or venue" onkeyup="filterEvents()">

        <select id="category" onchange="filterEvents()">
            <option value="">All Categories</option>
            <?php while ($row = $categories->fetch_assoc()) { ?>
                <option value="<?php echo htmlspecialchars($row["category_name"]); ?>"><?php echo htmlspecialchars($row["category_name"]); ?></option>
            <?php } ?>
        </select>
    </form>

    <p class="center"><b id="count">0</b> event(s) found</p>

    <div class="events">
        <?php
        while ($row = $events->fetch_assoc()) {
            $left = max(0, $row["capacity"] - $row["booked"]);
        ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
                <p><b>Category:</b> <span class="category"><?php echo htmlspecialchars($row["category_name"] ?? "General"); ?></span></p>
                <p><b>Club:</b> <span class="club"><?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></span></p>
                <p><b>Date:</b> <?php echo htmlspecialchars($row["event_date"]); ?></p>
                <p><b>Time:</b> <?php echo htmlspecialchars($row["start_time"] . " - " . $row["end_time"]); ?></p>
                <p><b>Venue:</b> <span class="venue"><?php echo htmlspecialchars($row["venue"]); ?></span></p>
                <p><b>Seats left:</b> <?php echo $left; ?> / <?php echo $row["capacity"]; ?></p>
                <p><a href="event-details.php?event_id=<?php echo $row["event_id"]; ?>">View Details</a></p>
            </div>
        <?php } ?>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>

    <script>
        filterEvents();
    </script>
</body>

</html>
