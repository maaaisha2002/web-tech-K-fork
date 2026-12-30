<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusive Events | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Member Events</h2>

    <form class="search" onsubmit="return false">
        <input type="text" id="search" placeholder="Search title or venue" onkeyup="filterEvents()">

        <select id="audience" onchange="filterEvents()">
            <option value="CLUB_MEMBER">Members Only</option>
            <option value="ALL">All Events</option>
        </select>
    </form>

    <p id="error"></p>
    <p id="success" class="success"></p>
    <p class="center"><b id="count">0</b> event(s) found</p>

    <div class="events">
        <?php
        while ($row = $events->fetch_assoc()) {
            $id = $row["event_id"];
            $left = max(0, $row["capacity"] - $row["booked"]);
        ?>
            <div class="card <?php echo $row["audience"]; ?>">
                <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
                <p><?php echo htmlspecialchars($row["description"] ?? ""); ?></p>
                <p><b>Audience:</b> <?php echo $row["audience"] === "CLUB_MEMBER" ? "Members Only" : "Public"; ?></p>
                <p><b>Club:</b> <span class="club"><?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></span></p>
                <p><b>Category:</b> <?php echo htmlspecialchars($row["category_name"] ?? "General"); ?></p>
                <p><b>Date:</b> <?php echo htmlspecialchars($row["event_date"]); ?></p>
                <p><b>Time:</b> <?php echo htmlspecialchars($row["start_time"] . " - " . $row["end_time"]); ?></p>
                <p><b>Venue:</b> <span class="venue"><?php echo htmlspecialchars($row["venue"]); ?></span></p>
                <p><b>Seats left:</b> <span id="left<?php echo $id; ?>"><?php echo $left; ?></span> / <?php echo $row["capacity"]; ?></p>

                <?php if ($row["mine"] > 0) { ?>
                    <button disabled>Pass Confirmed</button>
                <?php } elseif ($row["event_date"] < date("Y-m-d")) { ?>
                    <p><b>This event is finished.</b></p>
                <?php } elseif ($left === 0) { ?>
                    <p><b>All seats are booked.</b></p>
                <?php } else { ?>
                    <button id="button<?php echo $id; ?>" onclick="bookEvent(<?php echo $id; ?>)">Claim Pass</button>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>

    <script>
        filterEvents();
    </script>
</body>

</html>
