<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticeboard | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Club Noticeboard</h2>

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

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
