<?php
$basePath = $basePath ?? "";
?>
<nav>
    <div class="nav-inner">
        <div class="nav-left">
            <b class="nav-brand">CampusConnect</b>
            <div class="nav-links">
                <?php if (isset($currentUser)) { ?>
                    <?php if ($currentUser["role"] === "admin") { ?>
                        <a href="<?php echo $basePath; ?>admin/dashboard.php">Dashboard</a>
                        <a href="<?php echo $basePath; ?>admin/event-approvals.php">Event Approvals</a>
                        <a href="<?php echo $basePath; ?>admin/users.php">Users</a>
                    <?php } elseif ($currentUser["role"] === "organizer") { ?>
                        <a href="<?php echo $basePath; ?>organizer/dashboard.php">Dashboard</a>
                        <a href="<?php echo $basePath; ?>organizer/my-events.php">My Events</a>
                        <a href="<?php echo $basePath; ?>organizer/create-event.php">Create Event</a>
                        <a href="<?php echo $basePath; ?>organizer/participants.php">Attendance</a>
                        <a href="<?php echo $basePath; ?>organizer/statistics.php">Statistics</a>
                        <a href="<?php echo $basePath; ?>organizer/post-notice.php">Notices</a>
                    <?php } elseif ($currentUser["role"] === "club_member") { ?>
                        <a href="<?php echo $basePath; ?>member/dashboard.php">Dashboard</a>
                        <a href="<?php echo $basePath; ?>member/exclusive-events.php">Exclusive Events</a>
                        <a href="<?php echo $basePath; ?>member/volunteer-tasks.php">Volunteer Tasks</a>
                        <a href="<?php echo $basePath; ?>member/noticeboard.php">Noticeboard</a>
                    <?php } elseif ($currentUser["role"] === "student") { ?>
                        <a href="<?php echo $basePath; ?>student/dashboard.php">Dashboard</a>
                        <a href="<?php echo $basePath; ?>student/events.php">Browse Events</a>
                        <a href="<?php echo $basePath; ?>student/my-registrations.php">My Registrations</a>
                    <?php } ?>
                <?php } else { ?>
                    <a href="<?php echo $basePath; ?>login.php">Login</a>
                    <a href="<?php echo $basePath; ?>register.php">Register</a>
                <?php } ?>
            </div>
        </div>

        <?php if (isset($currentUser)) { ?>
            <div class="nav-user">
                <?php if (isset($remaining)) { ?>
                    <span class="nav-timer" style="display:none;" aria-hidden="true">Session: <b id="sec"><?php echo (int)$remaining; ?></b>s</span>
                <?php } ?>
                <a class="nav-logout" href="<?php echo $basePath; ?>logout.php">Log out</a>
            </div>
        <?php } ?>
    </div>
</nav>

<p id="msg"></p>
