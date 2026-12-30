<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Welcome, <?php echo htmlspecialchars($currentUser["name"]); ?></h2>

    <?php if (isset($_GET["denied"])) { ?>
        <p class="denied">Access denied: You do not have permission to open that page.</p>
    <?php } ?>

    <div class="card">
        <h3>Membership Card</h3>
        <p><b>Name:</b> <span id="memberName"><?php echo htmlspecialchars($currentUser["name"]); ?></span></p>
        <p><b>Club:</b> <span id="memberClub"><?php echo htmlspecialchars($currentUser["club_name"] ?? "Not assigned"); ?></span></p>
        <p><b>Member ID:</b> <span id="memberId"><?php echo htmlspecialchars($currentUser["member_id"] ?? "Pending"); ?></span></p>
        <p><b>Wing:</b> <span id="memberWing"><?php echo htmlspecialchars($currentUser["wing"] ?? "Not set"); ?></span></p>
        <p><b>Student ID:</b> <?php echo htmlspecialchars($currentUser["student_id"] ?? "Not set"); ?></p>
        <p><b>Member Since:</b> <?php echo htmlspecialchars($currentUser["join_date"] ?? substr($currentUser["created_at"], 0, 10)); ?></p>
        <button onclick="showPass()">Member Pass</button>
    </div>

    <div class="boxes">
        <div><b><?php echo $booked; ?></b> Events Booked</div>
        <div><b><?php echo $attended; ?></b> Events Attended</div>
        <div><b><?php echo $duties; ?></b> Volunteer Duties</div>
    </div>

    <h3>Latest Notices</h3>

    <?php if ($notices->num_rows === 0) { ?>
        <div class="card">No notices yet.</div>
    <?php } ?>

    <?php while ($row = $notices->fetch_assoc()) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
            <p><span class="<?php echo $row["priority"]; ?>"><?php echo $row["priority"]; ?></span></p>
            <p><?php echo nl2br(htmlspecialchars($row["content"])); ?></p>
            <p>Posted on <?php echo htmlspecialchars($row["notice_date"]); ?> by <?php echo htmlspecialchars($row["author"]); ?></p>
        </div>
    <?php } ?>

    <p class="center"><a href="noticeboard.php">See all notices</a></p>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
