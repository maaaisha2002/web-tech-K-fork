<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>My Registrations</h2>

    <p class="success"><?php echo htmlspecialchars($success); ?></p>

    <div class="table">
        <table>
            <tr>
                <th>Event</th>
                <th>Club</th>
                <th>Date</th>
                <th>Time</th>
                <th>Venue</th>
                <th>Registration</th>
                <th>Attendance</th>
                <th>Action</th>
            </tr>

            <?php if ($registrations->num_rows === 0) { ?>
                <tr><td colspan="8">You have not registered for any events yet.</td></tr>
            <?php } ?>

            <?php while ($row = $registrations->fetch_assoc()) { ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($row["title"]); ?>
                        <?php if ($row["event_status"] !== "APPROVED") echo "<span class='CANCELLED'>(Event cancelled)</span>"; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td><?php echo htmlspecialchars($row["start_time"] . " - " . $row["end_time"]); ?></td>
                    <td><?php echo htmlspecialchars($row["venue"]); ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                    <td><span class="<?php echo $row["attendance_status"]; ?>"><?php echo $row["attendance_status"]; ?></span></td>
                    <td>
                        <?php if ($row["status"] === "REGISTERED" && $row["attendance_status"] === "PENDING") { ?>
                            <form class="small" action="my-registrations.php" method="post" onsubmit="return confirm('Cancel this registration?')">
                                <input type="hidden" name="registration_id" value="<?php echo $row["registration_id"]; ?>">
                                <input type="submit" class="red" value="Cancel">
                            </form>
                        <?php } ?>

                        <?php if ($row["status"] === "REGISTERED" && $row["attendance_status"] === "PRESENT") { ?>
                            <a href="feedback.php?id=<?php echo $row["registration_id"]; ?>">
                                <?php echo $row["rating"] !== null ? "Reviewed (" . $row["rating"] . "/5)" : "Give Feedback"; ?>
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
