<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>My Club Events</h2>

    <p class="success"><?php echo htmlspecialchars($success); ?></p>

    <div class="table">
        <table>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
                <th>Audience</th>
                <th>Booked / Seats</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($events->num_rows === 0) { ?>
                <tr><td colspan="9">No events found. Create your first event.</td></tr>
            <?php } ?>

            <?php while ($row = $events->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["category_name"] ?? "General"); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td><?php echo htmlspecialchars($row["start_time"] . " - " . $row["end_time"]); ?></td>
                    <td><?php echo htmlspecialchars($row["venue"]); ?></td>
                    <td><?php echo $row["audience"] === "CLUB_MEMBER" ? "Members Only" : "Public"; ?></td>
                    <td><?php echo $row["booked"]; ?> / <?php echo $row["capacity"]; ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                    <td>
                        <a href="participants.php?event_id=<?php echo $row["event_id"]; ?>">Attendees</a>

                        <?php if ($row["status"] === "APPROVED") { ?>
                            <form class="small" action="my-events.php" method="post" onsubmit="return confirm('Cancel this event?')">
                                <input type="hidden" name="event_id" value="<?php echo $row["event_id"]; ?>">
                                <input type="submit" class="red" value="Cancel">
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
