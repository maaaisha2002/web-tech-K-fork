<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Approvals | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Event Approvals</h2>

    <p class="success"><?php echo htmlspecialchars($success); ?></p>

    <h3>Pending Events (<?php echo $pending->num_rows; ?>)</h3>

    <?php if ($pending->num_rows === 0) { ?>
        <div class="card">No pending events.</div>
    <?php } ?>

    <?php while ($row = $pending->fetch_assoc()) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
            <p><?php echo htmlspecialchars($row["description"] ?? ""); ?></p>
            <p><b>Club:</b> <?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></p>
            <p><b>Category:</b> <?php echo htmlspecialchars($row["category_name"] ?? "General"); ?></p>
            <p><b>Audience:</b> <?php echo $row["audience"] === "CLUB_MEMBER" ? "Club Members Only" : "Public Event"; ?></p>
            <p><b>Date:</b> <?php echo htmlspecialchars($row["event_date"]); ?></p>
            <p><b>Time:</b> <?php echo htmlspecialchars($row["start_time"] . " - " . $row["end_time"]); ?></p>
            <p><b>Venue:</b> <?php echo htmlspecialchars($row["venue"]); ?></p>
            <p><b>Capacity:</b> <?php echo $row["capacity"]; ?> seats</p>

            <form class="small" action="event-approvals.php" method="post" onsubmit="return confirm('Approve this event?')">
                <input type="hidden" name="event_id" value="<?php echo $row["event_id"]; ?>">
                <input type="hidden" name="status" value="APPROVED">
                <input type="submit" value="Approve">
            </form>

            <form class="small" action="event-approvals.php" method="post" onsubmit="return confirm('Reject this event?')">
                <input type="hidden" name="event_id" value="<?php echo $row["event_id"]; ?>">
                <input type="hidden" name="status" value="REJECTED">
                <input type="submit" class="red" value="Reject">
            </form>
        </div>
    <?php } ?>

    <h3>Reviewed Events</h3>

    <div class="table">
        <table>
            <tr>
                <th>Title</th>
                <th>Club</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($reviewed->num_rows === 0) { ?>
                <tr><td colspan="6">No reviewed events.</td></tr>
            <?php } ?>

            <?php while ($row = $reviewed->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td><?php echo htmlspecialchars($row["venue"]); ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                    <td>
                        <form class="small" action="event-approvals.php" method="post" onsubmit="return confirm('Change the status of this event?')">
                            <input type="hidden" name="event_id" value="<?php echo $row["event_id"]; ?>">
                            <?php if ($row["status"] === "APPROVED") { ?>
                                <input type="hidden" name="status" value="CANCELLED">
                                <input type="submit" class="red" value="Cancel Event">
                            <?php } else { ?>
                                <input type="hidden" name="status" value="APPROVED">
                                <input type="submit" value="Approve Again">
                            <?php } ?>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
