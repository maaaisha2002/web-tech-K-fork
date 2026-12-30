// Check the event form
function validateEventForm() {
    var title = document.getElementById("title").value.trim();
    var description = document.getElementById("description").value.trim();
    var startTime = document.getElementById("startTime").value;
    var endTime = document.getElementById("endTime").value;
    var capacity = document.getElementById("capacity").value;

    var errorBox = document.getElementById("error");
    errorBox.innerHTML = "";

    if (title == "") {
        errorBox.innerHTML = "Please enter the title.";
        return false;
    }

    if (description == "") {
        errorBox.innerHTML = "Please enter the description.";
        return false;
    }

    if (endTime <= startTime) {
        errorBox.innerHTML = "The end time must be after the start time.";
        return false;
    }

    if (isNaN(capacity) || capacity < 1 || capacity > 10000) {
        errorBox.innerHTML = "Capacity must be a number from 1 to 10000.";
        return false;
    }

    return true;
}

// Mark a student present or absent
function markAttendance(registrationId, status) {
    var xhttp = new XMLHttpRequest();

    document.getElementById("error").textContent = "";
    document.getElementById("success").textContent = "";

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("error").textContent = data.error;
            } else {
                document.getElementById("success").textContent = data.message;
                document.getElementById("attendance" + registrationId).textContent = status;
            }
        }
    };

    xhttp.open("POST", "../controllers/attendance_json.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("registrationId=" + registrationId + "&status=" + status);
}

// Show the numbers of one event
function getStatistics() {
    var eventId = document.getElementById("eventId").value;

    document.getElementById("error").textContent = "";
    document.getElementById("statistics").style.display = "none";

    if (eventId == "0") {
        return;
    }

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("error").textContent = data.error;
            } else {
                document.getElementById("registered").textContent = data.registered;
                document.getElementById("present").textContent = data.present;
                document.getElementById("percentage").textContent = data.percentage + "%";
                document.getElementById("feedbackCount").textContent = data.feedback_count;
                document.getElementById("averageRating").textContent = data.average_rating + " / 5";
                document.getElementById("statistics").style.display = "block";
            }
        }
    };

    xhttp.open("GET", "../controllers/statistics_json.php?eventId=" + eventId, true);
    xhttp.send();
}
