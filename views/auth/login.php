<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CampusConnect</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/style.css">
</head>

<body class="login-page">
    <?php include __DIR__ . "/../../includes/navbar.php"; ?>

    <h2>Log in</h2>

    <form action="login.php" method="post" onsubmit="return validateLogin()">
        <p id="error"><?php echo htmlspecialchars($error); ?></p>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>

        <label for="username">Username or Email:</label><br>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($identifier); ?>" required><br><br>

        <label for="password">Password:</label><br>
        <div class="password-wrap">
            <input type="password" id="password" name="password" required>
            <button type="button" class="toggle-pw" onclick="togglePassword('password', this)" aria-label="Show password" title="Show/Hide Password">
                <svg class="eye-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div><br><br>

        <input type="submit" value="Log in">

        <p>New user? <a href="register.php">Create new account</a></p>
    </form>

    <?php include __DIR__ . "/../../includes/footer.php"; ?>
</body>

</html>
