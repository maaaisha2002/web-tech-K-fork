<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Tasks | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Volunteer Tasks</h2>

    <p id="error"><?php echo htmlspecialchars($error); ?></p>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>

    <?php if (count($tasks) === 0) { ?>
        <div class="card">No volunteer tasks for your club yet.</div>
    <?php } ?>

    <?php foreach ($tasks as $row) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row["title"]); ?></h3>
            <p><b>Event:</b> <?php echo htmlspecialchars($row["event_title"]); ?></p>
            <p><?php echo htmlspecialchars($row["description"]); ?></p>
            <p><b>Volunteers:</b> <?php echo $row["taken"]; ?> / <?php echo $row["slots"]; ?></p>
            <progress value="<?php echo $row["taken"]; ?>" max="<?php echo $row["slots"]; ?>"></progress>

            <?php foreach ($row["volunteers"] as $v) { ?>
                <p>- <?php echo htmlspecialchars($v["name"] . " (" . ($v["member_id"] ?? "no member id") . ")"); ?></p>
            <?php } ?>

            <?php if ($row["assigned"]) { ?>
                <button disabled>Duty Assigned</button>
            <?php } elseif ($row["taken"] >= (int)$row["slots"]) { ?>
                <p><b>All slots are full.</b></p>
            <?php } else { ?>
                <form class="small" action="volunteer-tasks.php" method="post">
                    <input type="hidden" name="task_id" value="<?php echo $row["task_id"]; ?>">
                    <input type="submit" value="Volunteer for this Role">
                </form>
            <?php } ?>
        </div>
    <?php } ?>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
