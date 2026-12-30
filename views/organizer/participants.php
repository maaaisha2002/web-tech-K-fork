<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Event Attendance</h2>

    <form class="search" action="participants.php" method="get">
        <select name="event_id" onchange="this.form.submit()">
            <?php while ($row = $events->fetch_assoc()) { ?>
                <option value="<?php echo $row["event_id"]; ?>" <?php if ((int)$row["event_id"] === $eventId) echo "selected"; ?>>
                    <?php echo htmlspecialchars($row["title"] . " (" . $row["event_date"] . ") - " . $row["status"]); ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" value="Show">
    </form>

    <p id="error"></p>
    <p id="success" class="success"></p>

    <h3>Registered Students (<?php echo $students->num_rows; ?>)</h3>

    <div class="table">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Student ID</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Attendance</th>
                <th>Action</th>
            </tr>

            <?php if ($students->num_rows === 0) { ?>
                <tr><td colspan="7">No students registered for this event yet.</td></tr>
            <?php } ?>

            <?php while ($row = $students->fetch_assoc()) {
                $id = $row["registration_id"];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["name"] ?? "Unknown"); ?></td>
                    <td><?php echo htmlspecialchars($row["email"] ?? "Unknown"); ?></td>
                    <td><?php echo htmlspecialchars($row["id_card"] ?? "N/A"); ?></td>
                    <td><?php echo str_replace("_", " ", $row["role"] ?? "student"); ?></td>
                    <td><?php echo substr($row["registered_at"], 0, 16); ?></td>
                    <td><span id="status<?php echo $id; ?>" class="<?php echo $row["attendance_status"]; ?>"><?php echo $row["attendance_status"]; ?></span></td>
                    <td>
                        <button onclick="markAttendance(<?php echo $id; ?>, 'PRESENT')">Present</button>
                        <button class="red" onclick="markAttendance(<?php echo $id; ?>, 'ABSENT')">Absent</button>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
