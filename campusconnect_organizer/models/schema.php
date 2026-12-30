<?php
// This file creates the database, tables and sample data.
// db.php includes it automatically the first time ($conn and $dbName come from db.php).

if (!isset($conn)) {
    die("Open index.php");
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4";
if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

// Select the database
mysqli_select_db($conn, $dbName);
mysqli_set_charset($conn, "utf8mb4");

//CREATE users TABLE

$usersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(11) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'member', 'organizer', 'admin') NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    login_attempts INT NOT NULL DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($usersTable) !== TRUE) {
    die("Error creating users table: " . $conn->error);
}

//CREATE clubs TABLE (one organizer has one club)

$clubsTable = "CREATE TABLE IF NOT EXISTS clubs (
    club_id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    organizer_id INT NOT NULL UNIQUE,
    FOREIGN KEY (organizer_id) REFERENCES users(user_id)
)";

if ($conn->query($clubsTable) !== TRUE) {
    die("Error creating clubs table: " . $conn->error);
}

//CREATE club_members TABLE (the club information of a member)

$membersTable = "CREATE TABLE IF NOT EXISTS club_members (
    user_id INT PRIMARY KEY,
    club_id INT NOT NULL,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    wing VARCHAR(120) NOT NULL,
    member_code VARCHAR(40) NULL,
    status ENUM('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (club_id) REFERENCES clubs(club_id)
)";

if ($conn->query($membersTable) !== TRUE) {
    die("Error creating club_members table: " . $conn->error);
}

//CREATE notices TABLE

$noticesTable = "CREATE TABLE IF NOT EXISTS notices (
    notice_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('General', 'Important', 'Urgent') NOT NULL DEFAULT 'General',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (club_id) REFERENCES clubs(club_id)
)";

if ($conn->query($noticesTable) !== TRUE) {
    die("Error creating notices table: " . $conn->error);
}

//CREATE volunteer_tasks TABLE

$tasksTable = "CREATE TABLE IF NOT EXISTS volunteer_tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    event_title VARCHAR(200) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    slots INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (club_id) REFERENCES clubs(club_id)
)";

if ($conn->query($tasksTable) !== TRUE) {
    die("Error creating volunteer_tasks table: " . $conn->error);
}

//CREATE volunteer_signups TABLE

$signupsTable = "CREATE TABLE IF NOT EXISTS volunteer_signups (
    signup_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES volunteer_tasks(task_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)";

if ($conn->query($signupsTable) !== TRUE) {
    die("Error creating volunteer_signups table: " . $conn->error);
}

//CREATE categories TABLE

$categoriesTable = "CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
)";

if ($conn->query($categoriesTable) !== TRUE) {
    die("Error creating categories table: " . $conn->error);
}

//CREATE venues TABLE (organizers choose the venue from this list)

$venuesTable = "CREATE TABLE IF NOT EXISTS venues (
    venue_id INT AUTO_INCREMENT PRIMARY KEY,
    venue_name VARCHAR(200) NOT NULL UNIQUE
)";

if ($conn->query($venuesTable) !== TRUE) {
    die("Error creating venues table: " . $conn->error);
}

//CREATE events TABLE

$eventsTable = "CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    capacity INT NOT NULL,
    audience ENUM('PUBLIC', 'MEMBER') NOT NULL DEFAULT 'PUBLIC',
    status ENUM('PENDING', 'APPROVED', 'REJECTED', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
)";

if ($conn->query($eventsTable) !== TRUE) {
    die("Error creating events table: " . $conn->error);
}

//CREATE event_registrations TABLE (student_id is the user id of a student or a member)

$registrationTable = "CREATE TABLE IF NOT EXISTS event_registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('REGISTERED', 'CANCELLED') NOT NULL DEFAULT 'REGISTERED',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (event_id, student_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id),
    FOREIGN KEY (student_id) REFERENCES users(user_id)
)";

if ($conn->query($registrationTable) !== TRUE) {
    die("Error creating event_registrations table: " . $conn->error);
}

//CREATE attendance TABLE

$attendanceTable = "CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL UNIQUE,
    attendance_status ENUM('PRESENT', 'ABSENT') NOT NULL,
    marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES event_registrations(registration_id)
)";

if ($conn->query($attendanceTable) !== TRUE) {
    die("Error creating attendance table: " . $conn->error);
}

//CREATE feedback TABLE

$feedbackTable = "CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL UNIQUE,
    rating INT NOT NULL,
    comment TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (registration_id) REFERENCES event_registrations(registration_id)
)";

if ($conn->query($feedbackTable) !== TRUE) {
    die("Error creating feedback table: " . $conn->error);
}

//INSERT SAMPLE DATA (only the first time, when there is no user)

$result = $conn->query("SELECT COUNT(*) AS total FROM users");
$row = $result->fetch_assoc();

if ($row["total"] == 0) {

    $insertCategories = "INSERT INTO categories (category_name) VALUES
    ('Workshop'), ('Seminar'), ('Competition'), ('Cultural'), ('Sports')";

    if ($conn->query($insertCategories) !== TRUE) {
        die("Error adding categories: " . $conn->error);
    }

    $insertVenues = "INSERT INTO venues (venue_name) VALUES
    ('Auditorium'), ('Lab 1'), ('Lab 2'), ('Seminar Room'), ('Playground')";

    if ($conn->query($insertVenues) !== TRUE) {
        die("Error adding venues: " . $conn->error);
    }

    $insertUsers = "INSERT INTO users (name, email, phone, password, role) VALUES
    ('System Admin', 'admin@campusconnect.edu', '01711111111', '" . password_hash("Admin@123", PASSWORD_DEFAULT) . "', 'admin'),
    ('Demo Organizer', 'organizer@campusconnect.edu', '01822222222', '" . password_hash("Organizer@123", PASSWORD_DEFAULT) . "', 'organizer'),
    ('Demo Student', 'student@campusconnect.edu', '01933333333', '" . password_hash("Student@123", PASSWORD_DEFAULT) . "', 'student'),
    ('Demo Member', 'member@campusconnect.edu', '01644444444', '" . password_hash("Member@123", PASSWORD_DEFAULT) . "', 'member')";

    if ($conn->query($insertUsers) !== TRUE) {
        die("Error adding users: " . $conn->error);
    }

    $insertClub = "INSERT INTO clubs (club_name, description, organizer_id) VALUES
    ('Computer Club', 'Programming and technology events', 2)";

    if ($conn->query($insertClub) !== TRUE) {
        die("Error adding club: " . $conn->error);
    }

    $insertMember = "INSERT INTO club_members (user_id, club_id, student_id, wing, member_code, status) VALUES
    (4, 1, '22-10001-1', 'Technical & Software Development', 'CC-" . date("Y") . "-004', 'APPROVED')";

    if ($conn->query($insertMember) !== TRUE) {
        die("Error adding member: " . $conn->error);
    }

    $date1 = date("Y-m-d", strtotime("+7 days"));
    $date2 = date("Y-m-d", strtotime("+14 days"));
    $date3 = date("Y-m-d", strtotime("-3 days"));

    $insertEvents = "INSERT INTO events (club_id, category_id, title, description, event_date, start_time, end_time, venue, capacity, audience, status) VALUES
    (1, 1, 'PHP Workshop', 'Learn PHP and MySQL from the beginning.', '$date1', '10:00', '12:00', 'Lab 1', 30, 'PUBLIC', 'APPROVED'),
    (1, 3, 'Coding Contest', 'Solve problems in three hours.', '$date2', '14:00', '17:00', 'Lab 2', 40, 'PUBLIC', 'PENDING'),
    (1, 2, 'Career Seminar', 'Talk about jobs in software.', '$date3', '11:00', '13:00', 'Auditorium', 100, 'PUBLIC', 'APPROVED'),
    (1, 1, 'Algorithm Practice', 'Practice session for club members.', '$date2', '09:00', '11:00', 'Seminar Room', 20, 'MEMBER', 'APPROVED')";

    if ($conn->query($insertEvents) !== TRUE) {
        die("Error adding events: " . $conn->error);
    }

    // The demo student attended the old event, so feedback can be tried
    $conn->query("INSERT INTO event_registrations (event_id, student_id) VALUES (3, 3)");
    $conn->query("INSERT INTO attendance (registration_id, attendance_status) VALUES (1, 'PRESENT')");

    // Notices and volunteer tasks for club members
    $insertNotices = "INSERT INTO notices (club_id, title, content, priority) VALUES
    (1, 'Volunteers needed', 'We need volunteers for the Coding Contest. Please open Volunteer Tasks.', 'Important'),
    (1, 'Welcome', 'Welcome to the club. New notices will be posted here.', 'General')";

    if ($conn->query($insertNotices) !== TRUE) {
        die("Error adding notices: " . $conn->error);
    }

    $insertTasks = "INSERT INTO volunteer_tasks (club_id, event_title, title, description, slots) VALUES
    (1, 'Coding Contest', 'Registration Desk', 'Check the participant list and give welcome kits.', 4),
    (1, 'Coding Contest', 'Stage and Sound', 'Help with the stage and the microphone.', 2)";

    if ($conn->query($insertTasks) !== TRUE) {
        die("Error adding volunteer tasks: " . $conn->error);
    }
}
?>
