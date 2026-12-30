<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Create New Event</h2>

    <form action="create-event.php" method="post" onsubmit="return validateEvent()">
        <p id="error"><?php echo htmlspecialchars($error); ?></p>

        <label for="title">Event Title:</label><br>
        <input type="text" id="title" name="title" maxlength="200" value="<?php echo htmlspecialchars($title); ?>" required><br><br>

        <label for="categoryId">Category:</label><br>
        <select id="categoryId" name="categoryId" required>
            <option value="">Select category</option>
            <?php while ($row = $categories->fetch_assoc()) { ?>
                <option value="<?php echo $row["category_id"]; ?>" <?php if ((int)$row["category_id"] === $categoryId) echo "selected"; ?>><?php echo htmlspecialchars($row["category_name"]); ?></option>
            <?php } ?>
        </select><br><br>

        <label for="capacity">Seat Capacity:</label><br>
        <input type="number" id="capacity" name="capacity" min="1" max="1000" value="<?php echo $capacity; ?>" required><br><br>

        <label>Audience:</label><br>

        <input type="radio" id="public" name="audience" value="PUBLIC" <?php if ($audience !== "CLUB_MEMBER") echo "checked"; ?>>
        <label for="public">Public Event</label>

        <input type="radio" id="member" name="audience" value="CLUB_MEMBER" <?php if ($audience === "CLUB_MEMBER") echo "checked"; ?>>
        <label for="member">Club Members Only</label><br><br>

        <label for="eventDate">Event Date:</label><br>
        <input type="date" id="eventDate" name="eventDate" min="<?php echo date("Y-m-d"); ?>" value="<?php echo htmlspecialchars($eventDate); ?>" required><br><br>

        <label for="startTime">Start Time:</label><br>
        <input type="time" id="startTime" name="startTime" value="<?php echo htmlspecialchars($startTime); ?>" required><br><br>

        <label for="endTime">End Time:</label><br>
        <input type="time" id="endTime" name="endTime" value="<?php echo htmlspecialchars($endTime); ?>" required><br><br>

        <label for="venue">Venue:</label><br>
        <input type="text" id="venue" name="venue" maxlength="150" value="<?php echo htmlspecialchars($venue); ?>" required><br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($description); ?></textarea><br><br>

        <input type="submit" value="Submit for Approval">
        <input type="reset" value="Reset">
    </form>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
