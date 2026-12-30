// Toggle password visibility (show/hide eye icon)
function togglePassword(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;

    if (input.type === "password") {
        input.type = "text";
        btn.innerHTML = '<svg class="eye-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';
        btn.setAttribute("aria-label", "Hide password");
    } else {
        input.type = "password";
        btn.innerHTML = '<svg class="eye-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        btn.setAttribute("aria-label", "Show password");
    }
}

// Login form validation
function validateLogin() {
    var username = document.getElementById("username").value.trim();
    var password = document.getElementById("password").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (username === "") {
        errorBox.innerHTML = "Please enter your username or email.";
        return false;
    }

    if (password === "") {
        errorBox.innerHTML = "Please enter your password.";
        return false;
    }

    return true;
}

// Toggle role-specific fields on unified registration page
function toggleRoleFields() {
    var roleSelect = document.getElementById("role");
    if (!roleSelect) return;

    var role = roleSelect.value;
    var studentBox = document.getElementById("studentFields");
    var memberBox = document.getElementById("memberFields");
    var organizerBox = document.getElementById("organizerFields");

    if (studentBox) studentBox.style.display = (role === "student") ? "block" : "none";
    if (memberBox) memberBox.style.display = (role === "club_member") ? "block" : "none";
    if (organizerBox) organizerBox.style.display = (role === "organizer") ? "block" : "none";

    // Toggle required attributes so hidden fields do not block form submission
    var dept = document.getElementById("department");
    var stuId = document.getElementById("studentId");
    var memStuId = document.getElementById("memberStudentId");
    var clubId = document.getElementById("clubId");
    var wing = document.getElementById("wing");
    var clubName = document.getElementById("clubName");

    if (stuId) stuId.required = (role === "student");
    if (dept) dept.required = (role === "student");
    if (memStuId) memStuId.required = (role === "club_member");
    if (clubId) clubId.required = (role === "club_member");
    if (wing) wing.required = (role === "club_member");
    if (clubName) clubName.required = (role === "organizer");
}

// Unified registration form validation
function validateRegister() {
    var name = document.getElementById("name").value.trim();
    var username = document.getElementById("username").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var role = document.getElementById("role").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (name === "") {
        errorBox.innerHTML = "Please enter your full name.";
        return false;
    }

    if (username.length < 2) {
        errorBox.innerHTML = "Username must be at least 2 characters.";
        return false;
    }

    if (/[^A-Za-z0-9._@-]/.test(username)) {
        errorBox.innerHTML = "Username can have only letters, numbers and . _ - @";
        return false;
    }

    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
        errorBox.innerHTML = "Please enter a valid email address.";
        return false;
    }

    var passwordEl = document.getElementById("password");
    var confirmEl = document.getElementById("confirmPassword");
    passwordEl.setCustomValidity("");
    confirmEl.setCustomValidity("");

    var pwMissing = [];
    if (password.length < 6) pwMissing.push("at least 6 characters");
    if (!/[a-z]/.test(password)) pwMissing.push("a lowercase letter (a-z)");
    if (!/[A-Z]/.test(password)) pwMissing.push("an uppercase letter (A-Z)");
    if (!/[^a-zA-Z0-9]/.test(password)) pwMissing.push("a special character (@#$!)");

    if (pwMissing.length > 0) {
        passwordEl.setCustomValidity("Password is missing: " + pwMissing.join(", ") + ".");
        passwordEl.reportValidity();
        passwordEl.focus();
        return false;
    }

    if (password !== confirmPassword) {
        confirmEl.setCustomValidity("Password and Confirm Password do not match.");
        confirmEl.reportValidity();
        confirmEl.focus();
        return false;
    }

    if (role === "student") {
        var studentId = document.getElementById("studentId").value.trim();
        var department = document.getElementById("department").value;
        if (studentId === "") {
            errorBox.innerHTML = "Please enter your Student ID.";
            return false;
        }
        if (department === "") {
            errorBox.innerHTML = "Please select your department.";
            return false;
        }
    } else if (role === "club_member") {
        var memStuId = document.getElementById("memberStudentId").value.trim();
        var clubId = document.getElementById("clubId").value;
        var wing = document.getElementById("wing").value;
        if (memStuId === "") {
            errorBox.innerHTML = "Please enter your Student ID.";
            return false;
        }
        if (clubId === "") {
            errorBox.innerHTML = "Please select a club.";
            return false;
        }
        if (wing === "") {
            errorBox.innerHTML = "Please select a wing.";
            return false;
        }
    } else if (role === "organizer") {
        var clubName = document.getElementById("clubName").value.trim();
        if (clubName === "") {
            errorBox.innerHTML = "Please enter your club name.";
            return false;
        }
    }

    return true;
}

// Admin: Add user form
function validateUser() {
    var username = document.getElementById("username").value.trim();
    var password = document.getElementById("password").value;
    var email = document.getElementById("email").value.trim();

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (username.length < 2) {
        errorBox.innerHTML = "Username must be at least 2 characters.";
        return false;
    }

    if (/[^A-Za-z0-9._@-]/.test(username)) {
        errorBox.innerHTML = "Username can have only letters, numbers and . _ - @";
        return false;
    }

    if (password.length < 4) {
        errorBox.innerHTML = "Password must be at least 4 characters.";
        return false;
    }

    if (email !== "" && (email.indexOf("@") === -1 || email.indexOf(".") === -1)) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    return true;
}

// Admin: Add organizer form
function validateOrganizer() {
    var name = document.getElementById("orgName").value.trim();
    var email = document.getElementById("orgEmail").value.trim();
    var password = document.getElementById("orgPassword").value;
    var clubName = document.getElementById("clubName").value.trim();

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (name === "") {
        errorBox.innerHTML = "Please enter the organizer name.";
        return false;
    }

    if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
        errorBox.innerHTML = "Email is not valid (it needs @ and .).";
        return false;
    }

    if (password.length < 6 || !/[a-z]/.test(password) || !/[A-Z]/.test(password) || !/[^a-zA-Z0-9]/.test(password)) {
        errorBox.innerHTML = "Password must be at least 6 characters and include uppercase, lowercase, and a special character (e.g. @#$).";
        return false;
    }

    if (clubName === "") {
        errorBox.innerHTML = "Please enter the club name.";
        return false;
    }

    return true;
}

// Organizer: Create event form
function validateEvent() {
    var title = document.getElementById("title").value.trim();
    var category = document.getElementById("categoryId").value;
    var capacity = document.getElementById("capacity").value;
    var startTime = document.getElementById("startTime").value;
    var endTime = document.getElementById("endTime").value;
    var venue = document.getElementById("venue").value.trim();
    var description = document.getElementById("description").value.trim();

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (title === "") {
        errorBox.innerHTML = "Please enter the event title.";
        return showTop();
    }
    if (category === "") {
        errorBox.innerHTML = "Please select a category.";
        return showTop();
    }
    if (capacity < 1 || capacity > 1000) {
        errorBox.innerHTML = "Seat capacity must be between 1 and 1000.";
        return showTop();
    }
    if (endTime <= startTime) {
        errorBox.innerHTML = "End time must be later than start time.";
        return showTop();
    }
    if (venue === "") {
        errorBox.innerHTML = "Please enter the venue.";
        return showTop();
    }
    if (description === "") {
        errorBox.innerHTML = "Please enter the description.";
        return showTop();
    }

    return true;
}

function showTop() {
    window.scrollTo(0, 0);
    return false;
}

// Organizer: Notice form
function validateNotice() {
    var title = document.getElementById("title").value.trim();
    var content = document.getElementById("content").value.trim();

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (title === "") {
        errorBox.innerHTML = "Please enter the notice title.";
        return false;
    }
    if (content === "") {
        errorBox.innerHTML = "Please enter the notice content.";
        return false;
    }
    return true;
}

// Organizer: Present / Absent button (AJAX)
function markAttendance(id, status) {
    var errorBox = document.getElementById("error");
    var successBox = document.getElementById("success");
    errorBox.innerHTML = "";
    successBox.innerHTML = "";

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            if (this.responseText.charAt(0) !== "{") {
                window.location.href = "../login.php";
                return;
            }
            var data = JSON.parse(this.responseText);
            if (data.error) {
                errorBox.innerHTML = data.error;
            } else {
                var statusBox = document.getElementById("status" + data.id);
                statusBox.innerHTML = data.status;
                statusBox.className = data.status;
                successBox.innerHTML = "Attendance marked as " + data.status + ".";
            }
        }
    };
    xhttp.open("POST", "attendance.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("id=" + encodeURIComponent(id) + "&status=" + encodeURIComponent(status));
}

// Member: Pass popup
function showPass() {
    var name = document.getElementById("memberName").textContent;
    var club = document.getElementById("memberClub").textContent;
    var id = document.getElementById("memberId").textContent;
    var wing = document.getElementById("memberWing").textContent;

    alert("Member Pass\n\nName: " + name + "\nClub: " + club + "\nMember ID: " + id + "\nWing: " + wing + "\nStatus: Active Club Member");
}

// Member & Student: Filter event cards
function filterEvents() {
    var searchEl = document.getElementById("search");
    if (!searchEl) return;

    var search = searchEl.value.toLowerCase();
    var audienceEl = document.getElementById("audience");
    var categoryEl = document.getElementById("category");
    var cards = document.querySelectorAll(".events .card");
    var count = 0;

    for (var i = 0; i < cards.length; i++) {
        var title = cards[i].querySelector("h3").textContent.toLowerCase();
        var venueEl = cards[i].querySelector(".venue");
        var venue = venueEl ? venueEl.textContent.toLowerCase() : "";
        var clubEl = cards[i].querySelector(".club");
        var club = clubEl ? clubEl.textContent.toLowerCase() : "";

        var searchOk = title.indexOf(search) !== -1 || venue.indexOf(search) !== -1 || club.indexOf(search) !== -1;

        var filterOk = true;
        if (audienceEl) {
            var audience = audienceEl.value;
            filterOk = (audience === "ALL") || cards[i].classList.contains(audience);
        } else if (categoryEl) {
            var category = categoryEl.value;
            var cardCatEl = cards[i].querySelector(".category");
            var cardCategory = cardCatEl ? cardCatEl.textContent : "";
            filterOk = (category === "") || (cardCategory === category);
        }

        if (searchOk && filterOk) {
            cards[i].style.display = "block";
            count++;
        } else {
            cards[i].style.display = "none";
        }
    }

    var countEl = document.getElementById("count");
    if (countEl) countEl.innerHTML = count;
}

// Member & Student: Book / Claim Pass (AJAX)
function bookEvent(id) {
    var errorBox = document.getElementById("error");
    var successBox = document.getElementById("success");
    errorBox.innerHTML = "";
    successBox.innerHTML = "";

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            if (this.responseText.charAt(0) !== "{") {
                window.location.href = "../login.php";
                return;
            }
            var data = JSON.parse(this.responseText);
            if (data.error) {
                errorBox.innerHTML = data.error;
            } else {
                var btn = document.getElementById("button" + data.id) || document.getElementById("button");
                if (btn) {
                    btn.innerHTML = document.getElementById("button" + data.id) ? "Pass Confirmed" : "Registered";
                    btn.disabled = true;
                }
                var leftEl = document.getElementById("left" + data.id) || document.getElementById("left");
                if (leftEl) {
                    leftEl.innerHTML = data.left;
                }
                successBox.innerHTML = "Registration successful! Your seat is confirmed.";
            }
        }
    };
    xhttp.open("POST", "book.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("id=" + encodeURIComponent(id));
}

// Session countdown (called from footer.php)
function startTimer(seconds) {
    var secEl = document.getElementById("sec");
    if (!secEl) return;

    var timer = setInterval(function () {
        seconds = seconds - 1;
        if (seconds <= 0) {
            seconds = 0;
            clearInterval(timer);
            var msgEl = document.getElementById("msg");
            if (msgEl) {
                msgEl.innerHTML = "Session expired due to inactivity. Please log in again.";
            }
        }
        secEl.innerHTML = seconds;
    }, 1000);
}
