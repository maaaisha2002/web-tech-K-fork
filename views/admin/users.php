<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Users</h2>

    <form action="users.php" method="post" onsubmit="return validateUser()">
        <h3>Add New User</h3>

        <p id="error"><?php echo htmlspecialchars($error); ?></p>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>

        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <label for="name">Full Name (optional):</label><br>
        <input type="text" id="name" name="name"><br><br>

        <label for="email">Email (optional):</label><br>
        <input type="email" id="email" name="email"><br><br>

        <label for="role">Role:</label><br>
        <select id="role" name="role">
            <option value="admin">Administrator</option>
            <option value="student">Student</option>
            <option value="club_member">Club Member</option>
            <option value="organizer">Club Organizer</option>
        </select><br><br>

        <input type="submit" name="add_user" value="Save User">
        <input type="reset" value="Reset">
    </form>

    <h3>User List</h3>

    <form class="search" action="users.php" method="get">
        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search name, username or email">

        <select name="role" onchange="this.form.submit()">
            <option value="">All Roles</option>
            <option value="admin" <?php if ($roleFilter === "admin") echo "selected"; ?>>Administrator</option>
            <option value="student" <?php if ($roleFilter === "student") echo "selected"; ?>>Student</option>
            <option value="club_member" <?php if ($roleFilter === "club_member") echo "selected"; ?>>Club Member</option>
            <option value="organizer" <?php if ($roleFilter === "organizer") echo "selected"; ?>>Club Organizer</option>
        </select>

        <input type="submit" value="Search">
        <a href="users.php">Show all</a>
    </form>

    <div class="table">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($users->num_rows === 0) { ?>
                <tr><td colspan="8">No users found.</td></tr>
            <?php } ?>

            <?php while ($row = $users->fetch_assoc()) {
                $button = $row["status"] === "active" ? "Deactivate" : "Activate";
            ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["username"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo str_replace("_", " ", $row["role"]); ?></td>
                    <td><?php echo substr($row["created_at"], 0, 10); ?></td>
                    <td><span class="<?php echo $row["status"]; ?>"><?php echo $row["status"]; ?></span></td>
                    <td>
                        <form class="small" action="users.php?q=<?php echo urlencode($search); ?>&role=<?php echo urlencode($roleFilter); ?>" method="post">
                            <input type="hidden" name="toggle_id" value="<?php echo $row["id"]; ?>">
                            <input type="submit" value="<?php echo $button; ?>">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
