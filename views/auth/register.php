<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body>
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Create Account</h2>

    <form action="register.php" method="post" onsubmit="return validateRegister()">
        <p id="error"><?php echo htmlspecialchars($error); ?></p>

        <label for="role">Select Role:</label><br>
        <select id="role" name="role" onchange="toggleRoleFields()" required>
            <option value="student" <?php if ($role === "student") echo "selected"; ?>>Student</option>
            <option value="club_member" <?php if ($role === "club_member") echo "selected"; ?>>Member (Club Member)</option>
            <option value="organizer" <?php if ($role === "organizer") echo "selected"; ?>>Organizer (Club Lead)</option>
            <option value="admin" <?php if ($role === "admin") echo "selected"; ?>>Admin</option>
        </select><br><br>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>" required><br><br>

        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" maxlength="50" value="<?php echo htmlspecialchars($username); ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" maxlength="120" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        <!-- Student Fields -->
        <div id="studentFields">
            <label for="studentId">Student ID:</label><br>
            <input type="text" id="studentId" name="studentId" maxlength="40" value="<?php echo htmlspecialchars($studentId); ?>"><br><br>

            <label for="department">Department:</label><br>
            <select id="department" name="department">
                <option value="">Select department</option>
                <?php foreach ($departments as $d) { ?>
                    <option value="<?php echo htmlspecialchars($d); ?>" <?php if ($d === $department) echo "selected"; ?>><?php echo htmlspecialchars($d); ?></option>
                <?php } ?>
            </select><br><br>
        </div>

        <!-- Club Member Fields -->
        <div id="memberFields" style="display:none;">
            <label for="memberStudentId">Student ID:</label><br>
            <input type="text" id="memberStudentId" name="memberStudentId" maxlength="40" value="<?php echo htmlspecialchars($memberStudentId); ?>"><br><br>

            <label for="clubId">Club:</label><br>
            <select id="clubId" name="clubId">
                <option value="">Select club</option>
                <?php while ($row = $clubs->fetch_assoc()) { ?>
                    <option value="<?php echo $row["club_id"]; ?>" <?php if ((int)$row["club_id"] === $clubId) echo "selected"; ?>><?php echo htmlspecialchars($row["club_name"]); ?></option>
                <?php } ?>
            </select><br><br>

            <label for="wing">Wing:</label><br>
            <select id="wing" name="wing">
                <option value="">Select wing</option>
                <?php foreach ($wings as $w) { ?>
                    <option value="<?php echo htmlspecialchars($w); ?>" <?php if ($w === $wing) echo "selected"; ?>><?php echo htmlspecialchars($w); ?></option>
                <?php } ?>
            </select><br><br>
        </div>

        <!-- Organizer Fields -->
        <div id="organizerFields" style="display:none;">
            <label for="clubName">Club Name:</label><br>
            <input type="text" id="clubName" name="clubName" maxlength="120" value="<?php echo htmlspecialchars($clubName); ?>"><br><br>

            <label for="clubDesc">Club Description (optional):</label><br>
            <textarea id="clubDesc" name="clubDesc" rows="3"><?php echo htmlspecialchars($clubDesc); ?></textarea><br><br>
        </div>

        <label for="password">Password:</label><br>
        <div class="password-wrap">
            <input type="password" id="password" name="password" oninput="this.setCustomValidity('')" required>
            <button type="button" class="toggle-pw" onclick="togglePassword('password', this)" aria-label="Show password" title="Show/Hide Password">
                <svg class="eye-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div><br><br>

        <label for="confirmPassword">Confirm Password:</label><br>
        <div class="password-wrap">
            <input type="password" id="confirmPassword" name="confirmPassword" oninput="this.setCustomValidity('')" required>
            <button type="button" class="toggle-pw" onclick="togglePassword('confirmPassword', this)" aria-label="Show confirm password" title="Show/Hide Password">
                <svg class="eye-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div><br><br>

        <input type="submit" value="Register">
        <input type="reset" value="Reset" onclick="setTimeout(toggleRoleFields, 10);">

        <p>Already have an account? <a href="login.php">Log in</a></p>
    </form>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
    <script>
        toggleRoleFields();
    </script>
</body>

</html>
