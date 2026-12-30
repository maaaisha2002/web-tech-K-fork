<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Dashboard | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2><?php echo htmlspecialchars($currentUser["club_name"] ?? "Organizer Dashboard"); ?></h2>

    <?php if (isset($_GET["denied"])) { ?>
        <p class="denied">Access denied: You do not have permission to open that page.</p>
    <?php } ?>

    <?php if ($clubId === 0) { ?>
        <p class="denied">Your organizer account is not linked to a club yet. Contact an administrator.</p>
    <?php } ?>

    <p class="center"><?php echo htmlspecialchars($currentUser["club_description"] ?? ""); ?></p>

    <div class="boxes">
        <div><b><?php echo $totalEvents; ?></b> Total Events</div>
        <div><b><?php echo $approvedEvents; ?></b> Approved Events</div>
        <div><b><?php echo $totalRegistrations; ?></b> Student Registrations</div>
    </div>

    <h3>My Recent Events</h3>

    <div class="table">
        <table>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Audience</th>
                <th>Booked / Seats</th>
                <th>Status</th>
            </tr>

            <?php if ($events->num_rows === 0) { ?>
                <tr><td colspan="6">You have not created any events yet.</td></tr>
            <?php } ?>

            <?php while ($row = $events->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td><?php echo htmlspecialchars($row["venue"]); ?></td>
                    <td><?php echo $row["audience"] === "CLUB_MEMBER" ? "Members Only" : "Public"; ?></td>
                    <td><?php echo $row["booked"] . " / " . $row["capacity"]; ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <p class="center"><a href="my-events.php">See all events</a></p>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
