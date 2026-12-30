<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Feedback | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Event Feedback</h2>

    <form action="feedback.php?id=<?php echo $id; ?>" method="post">
        <h3><?php echo htmlspecialchars($row["title"]); ?></h3>

        <p id="error"><?php echo htmlspecialchars($error); ?></p>

        <label>Rating:</label><br>

        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php if ($i == $rating) echo "checked"; ?>>
            <label class="stars" for="star<?php echo $i; ?>"><?php echo $i; ?> ★</label>
        <?php } ?>
        <br><br>

        <label for="comment">Comment:</label><br>
        <textarea id="comment" name="comment" rows="4"><?php echo htmlspecialchars($comment); ?></textarea><br><br>

        <input type="submit" value="Submit Feedback">
        <input type="reset" value="Reset">

        <p><a href="my-registrations.php">Back to my registrations</a></p>
    </form>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
