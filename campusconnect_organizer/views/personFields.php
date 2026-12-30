        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo old("fullname", $person["name"] ?? ""); ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email", $person["email"] ?? ""); ?>" required><br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" value="<?php echo old("phone", $person["phone"] ?? ""); ?>" required><br><br>
