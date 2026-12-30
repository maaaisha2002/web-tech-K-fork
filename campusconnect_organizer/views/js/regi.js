// Check name, email and phone
function validatePersonForm() {
    // Get the values from the form
    var name = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();

    // Get the place where we show the error message
    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    // Check each field one by one
    if (name == "") {
        errorBox.innerHTML = "Please enter the full name.";
        return false;
    }

    if (/^[A-Za-z .'-]+$/.test(name) == false) {
        errorBox.innerHTML = "Name can only have letters.";
        return false;
    }

    if (email == "") {
        errorBox.innerHTML = "Please enter the email.";
        return false;
    }

    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    // 11 digits, starts with 01, third digit 3 to 9
    if (/^01[3-9][0-9]{8}$/.test(phone) == false) {
        errorBox.innerHTML = "Phone number must be 11 digits, like 01712345678.";
        return false;
    }

    return true;
}

// Check password and confirm password
function validatePasswordForm() {
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    // Password rules: length, capital, small, number, special character
    if (password.length < 8) {
        errorBox.innerHTML = "Password must be at least 8 characters.";
        return false;
    }

    if (/[A-Z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one capital letter (A-Z).";
        return false;
    }

    if (/[a-z]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one small letter (a-z).";
        return false;
    }

    if (/[0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one number (0-9).";
        return false;
    }

    if (/[^A-Za-z0-9]/.test(password) == false) {
        errorBox.innerHTML = "Password must have at least one special character (@, #, $, ! etc).";
        return false;
    }

    if (password != confirmPassword) {
        errorBox.innerHTML = "Password and Confirm Password do not match.";
        return false;
    }

    return true;
}

// Registration form
function validateForm() {
    if (validatePersonForm() == false) {
        return false;
    }

    if (validatePasswordForm() == false) {
        return false;
    }

    var terms = document.getElementById("terms").checked;

    if (terms == false) {
        document.getElementById("error").innerHTML = "You must agree to the Terms and Conditions.";
        return false;
    }

    return true;
}

// Create organizer form
function validateOrganizerForm() {
    if (validatePersonForm() == false) {
        return false;
    }

    if (validatePasswordForm() == false) {
        return false;
    }

    var clubName = document.getElementById("clubName").value.trim();

    if (clubName == "") {
        document.getElementById("error").innerHTML = "Please enter the club name.";
        return false;
    }

    return true;
}

// Club member registration form
function validateMemberForm() {
    if (validateForm() == false) {
        return false;
    }

    var studentId = document.getElementById("studentId").value.trim();

    // AIUB student ID: 2 digits, 5 digits, 1 digit
    if (/^[0-9]{2}-[0-9]{5}-[0-9]$/.test(studentId) == false) {
        document.getElementById("error").innerHTML = "Student ID must be like 22-12345-1.";
        return false;
    }

    return true;
}
