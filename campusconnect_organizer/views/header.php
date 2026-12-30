<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="navbar">
        <a class="brand" href="../index.php">CampusConnect</a>

        <div>
            <?php if ($currentUser == null) { ?>
                <a href="login.php">Login</a>
            <?php } else { ?>
                <a href="<?php echo getDashboard($currentUser["role"]); ?>">Dashboard</a>

                <a href="myEvents.php">My Events</a>
                <a href="participants.php">Participants</a>
                <a href="members.php">Members</a>
                <a href="tasks.php">Tasks</a>
                <a href="notices.php">Notices</a>

                <a href="profile.php">Profile</a>
                <a href="../controllers/logoutControl.php">Logout</a>
            <?php } ?>
        </div>
    </div>

    <h2>
        <?php echo e($pageTitle); ?>
    </h2>
