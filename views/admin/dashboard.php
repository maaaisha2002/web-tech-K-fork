<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Welcome, <?php echo htmlspecialchars($currentUser["name"]); ?></h2>

    <?php if (isset($_GET["denied"])) { ?>
        <p class="denied">Access denied: You do not have permission to open that page.</p>
    <?php } ?>

    <div class="boxes">
        <div><b><?php echo $totalUsers; ?></b> Total Users</div>
        <div><b><?php echo $totalStudents; ?></b> Students</div>
        <div><b><?php echo $totalMembers; ?></b> Club Members</div>
        <div><b><?php echo $totalOrganizers; ?></b> Organizers</div>
        <div><b><?php echo $totalEvents; ?></b> Total Events</div>
        <div><b><?php echo $pendingEvents; ?></b> Pending Events</div>
        <div><b><?php echo $totalRegistrations; ?></b> Registrations</div>
        <div><b><?php echo $totalClubs; ?></b> Clubs</div>
    </div>

    <h3>Recent Events</h3>

    <div class="table">
        <table>
            <tr>
                <th>Title</th>
                <th>Club</th>
                <th>Date</th>
                <th>Audience</th>
                <th>Status</th>
            </tr>

            <?php if ($events->num_rows === 0) { ?>
                <tr><td colspan="5">No events created yet.</td></tr>
            <?php } ?>

            <?php while ($row = $events->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["club_name"] ?? "Unknown Club"); ?></td>
                    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
                    <td><?php echo $row["audience"] === "CLUB_MEMBER" ? "Club Members Only" : "Public Event"; ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
