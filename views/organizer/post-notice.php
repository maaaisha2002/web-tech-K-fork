<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Club Notices</h2>

    <form action="post-notice.php" method="post" onsubmit="return validateNotice()">
        <h3>Post New Notice</h3>

        <p id="error"><?php echo htmlspecialchars($error); ?></p>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" maxlength="200" value="<?php echo htmlspecialchars($title); ?>" required><br><br>

        <label for="priority">Priority:</label><br>
        <select id="priority" name="priority">
            <option value="General" <?php if ($priority === "General") echo "selected"; ?>>General</option>
            <option value="Important" <?php if ($priority === "Important") echo "selected"; ?>>Important</option>
            <option value="Urgent" <?php if ($priority === "Urgent") echo "selected"; ?>>Urgent</option>
        </select><br><br>

        <label for="content">Content:</label><br>
        <textarea id="content" name="content" rows="5" required><?php echo htmlspecialchars($content); ?></textarea><br><br>

        <input type="submit" value="Post Notice">
        <input type="reset" value="Reset">
    </form>

    <h3>Posted Notices (<?php echo $notices->num_rows; ?>)</h3>

    <?php if ($notices->num_rows === 0) { ?>
        <div class="card">No notices posted yet.</div>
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
