<?php
// Unified database schema and initial sample data for Campus Connect.
// Included automatically from config/db.php if database/tables are missing.

if (!isset($conn)) {
    header("Location: ../login.php");
    exit;
}

// 1. Create database
$sql = "CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) !== TRUE) {
    die("Error creating database: " . $conn->error);
}

mysqli_select_db($conn, $dbName);

// 2. clubs table
$clubTable = "CREATE TABLE IF NOT EXISTS clubs (
    club_id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    organizer_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($clubTable) !== TRUE) {
    die("Error creating clubs table: " . $conn->error);
}

// 3. users table (supports Admin, Organizer, Club Member, and Student)
$userTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL DEFAULT '',
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'organizer', 'club_member', 'student') NOT NULL DEFAULT 'student',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    student_id VARCHAR(40) NULL,
    department VARCHAR(120) NULL,
    club_id INT NULL,
    member_id VARCHAR(40) NULL,
    wing VARCHAR(120) NULL,
    join_date VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($userTable) !== TRUE) {
    die("Error creating users table: " . $conn->error);
}

// 4. categories table
$categoryTable = "CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($categoryTable) !== TRUE) {
    die("Error creating categories table: " . $conn->error);
}

// 5. events table
$eventTable = "CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date VARCHAR(20) NOT NULL,
    start_time VARCHAR(20) NOT NULL,
    end_time VARCHAR(20) NOT NULL,
    venue VARCHAR(150) NOT NULL,
    capacity INT NOT NULL DEFAULT 50,
    status ENUM('PENDING', 'APPROVED', 'REJECTED', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
    audience ENUM('PUBLIC', 'CLUB_MEMBER') NOT NULL DEFAULT 'PUBLIC',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($eventTable) !== TRUE) {
    die("Error creating events table: " . $conn->error);
}

// 6. registrations table (with attendance and feedback columns)
$registrationTable = "CREATE TABLE IF NOT EXISTS registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('REGISTERED', 'CANCELLED') NOT NULL DEFAULT 'REGISTERED',
    attendance_status ENUM('PENDING', 'PRESENT', 'ABSENT') NOT NULL DEFAULT 'PENDING',
    marked_at VARCHAR(30) NULL,
    rating INT NULL,
    feedback_comment TEXT NULL,
    feedback_at VARCHAR(30) NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_event_student (event_id, student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($registrationTable) !== TRUE) {
    die("Error creating registrations table: " . $conn->error);
}

// 7. notices table
$noticeTable = "CREATE TABLE IF NOT EXISTS notices (
    notice_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('General', 'Important', 'Urgent') NOT NULL DEFAULT 'General',
    author VARCHAR(120) NOT NULL,
    notice_date VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($noticeTable) !== TRUE) {
    die("Error creating notices table: " . $conn->error);
}

// 8. volunteer_tasks table
$taskTable = "CREATE TABLE IF NOT EXISTS volunteer_tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    club_id INT NOT NULL,
    event_title VARCHAR(200) NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    slots INT NOT NULL DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($taskTable) !== TRUE) {
    die("Error creating volunteer_tasks table: " . $conn->error);
}

// 9. volunteer_signups table
$signupTable = "CREATE TABLE IF NOT EXISTS volunteer_signups (
    signup_id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_task_user (task_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if ($conn->query($signupTable) !== TRUE) {
    die("Error creating volunteer_signups table: " . $conn->error);
}

// Seed categories
$conn->query("INSERT IGNORE INTO categories (category_name) VALUES
    ('Workshop'), ('Seminar'), ('Competition'), ('Cultural'), ('Sports')");

// Seed clubs
$conn->query("INSERT IGNORE INTO clubs (club_name, description) VALUES
    ('AIUB Computer Club', 'Premier university technology, programming, and software club.'),
    ('AIUB Robotics Club', 'Hardware, IoT, microcontroller, and autonomous robotics community.'),
    ('AIUB Photography Club', 'Visual arts, photojournalism, and campus creative media.'),
    ('AIUB Sports Club', 'Campus athletics, cricket, football, and esports tournaments.')");

$computerClubRow = $conn->query("SELECT club_id FROM clubs WHERE club_name = 'AIUB Computer Club'")->fetch_assoc();
$roboticsClubRow = $conn->query("SELECT club_id FROM clubs WHERE club_name = 'AIUB Robotics Club'")->fetch_assoc();
$computerClub = $computerClubRow ? (int)$computerClubRow["club_id"] : 1;
$roboticsClub = $roboticsClubRow ? (int)$roboticsClubRow["club_id"] : 2;

// Seed sample users across all 4 roles
$adminPass = password_hash("Admin@123", PASSWORD_DEFAULT);
$organizerPass = password_hash("Org@123", PASSWORD_DEFAULT);
$memberPass = password_hash("Member@123", PASSWORD_DEFAULT);
$studentPass = password_hash("Student@123", PASSWORD_DEFAULT);

$conn->query("INSERT IGNORE INTO users
    (username, name, email, password_hash, role, student_id, department, club_id, member_id, wing, join_date)
    VALUES
    ('admin', 'System Administrator', 'admin@campusconnect.edu', '$adminPass', 'admin', NULL, NULL, NULL, NULL, NULL, NULL),
    ('maisha', 'Maisha Farshi', 'organizer@computerclub.edu', '$organizerPass', 'organizer', NULL, NULL, $computerClub, NULL, NULL, NULL),
    ('nusrat', 'Nusrat Jahan', 'organizer@robotics.edu', '$organizerPass', 'organizer', NULL, NULL, $roboticsClub, NULL, NULL, NULL),
    ('tahmid', 'Avisekh Das', 'member@computerclub.edu', '$memberPass', 'club_member', '24-56834-1', 'Computer Science & Engineering', $computerClub, 'ACC-2024-042', 'Technical & Software Development', '2024-01-15'),
    ('farhan', 'Farhan Labib', 'member@robotics.edu', '$memberPass', 'club_member', '21-45120-2', 'Electrical & Electronic Engineering', $roboticsClub, 'ARC-2024-018', 'Event Operations & Logistics', '2024-02-10'),
    ('dristi', 'Dristi Saha', 'dristi.saha@student.edu', '$studentPass', 'student', '24-55996-1', 'Computer Science & Engineering', NULL, NULL, NULL, NULL),
    ('rubait', 'Rubait Hassan Noyon', 'rubait.noyon@campusconnect.edu', '$studentPass', 'student', '22-48190-2', 'Computer Science & Engineering', NULL, NULL, NULL, NULL)");

// Link organizers to their clubs
$conn->query("UPDATE clubs SET organizer_id = (SELECT id FROM users WHERE username = 'maisha') WHERE club_id = $computerClub AND organizer_id IS NULL");
$conn->query("UPDATE clubs SET organizer_id = (SELECT id FROM users WHERE username = 'nusrat') WHERE club_id = $roboticsClub AND organizer_id IS NULL");

// Seed sample events (only if empty)
$eventCount = (int)$conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()["total"];
if ($eventCount === 0) {
    $workshop = (int)$conn->query("SELECT category_id FROM categories WHERE category_name = 'Workshop'")->fetch_assoc()["category_id"];
    $seminar = (int)$conn->query("SELECT category_id FROM categories WHERE category_name = 'Seminar'")->fetch_assoc()["category_id"];
    $competition = (int)$conn->query("SELECT category_id FROM categories WHERE category_name = 'Competition'")->fetch_assoc()["category_id"];

    $conn->query("INSERT INTO events
        (club_id, category_id, title, description, event_date, start_time, end_time, venue, capacity, status, audience)
        VALUES
        ($computerClub, $workshop, 'AI & Machine Learning Bootcamp 2026', 'Hands-on deep learning workshop using Python and PyTorch. Covers neural network fundamentals and computer vision.', '2026-12-31', '10:00', '14:00', 'Lab 4, Building D', 60, 'APPROVED', 'PUBLIC'),
        ($computerClub, $competition, 'National Hackathon 2026', '36-hour continuous software engineering marathon tackling real-world smart campus challenges.', '2027-01-15', '09:00', '21:00', 'Auditorium Annex', 120, 'APPROVED', 'PUBLIC'),
        ($computerClub, $workshop, 'Advanced Algorithm & CP Masterclass', 'Exclusive masterclass strictly for club members preparing for National Collegiate Programming Contests.', '2027-01-10', '15:00', '18:00', 'Club Innovation Lab Room 302', 35, 'APPROVED', 'CLUB_MEMBER'),
        ($roboticsClub, $workshop, 'Autonomous Line Follower Robotics Workshop', 'Microcontroller circuit assembly, PID algorithm tuning, and sensor calibration.', '2027-01-20', '11:00', '15:00', 'Robotics Arena Lab', 40, 'PENDING', 'PUBLIC'),
        ($computerClub, $seminar, 'Club Executive Annual General Meeting (AGM)', 'Annual general meeting for club committee review, roadmap planning, and milestone recognition.', '2027-01-25', '16:00', '19:00', 'Conference Room B', 50, 'APPROVED', 'CLUB_MEMBER')");
}

// Seed sample registrations (only if empty)
$regCount = (int)$conn->query("SELECT COUNT(*) AS total FROM registrations")->fetch_assoc()["total"];
if ($regCount === 0) {
    $conn->query("INSERT INTO registrations (event_id, student_id, attendance_status, marked_at, rating, feedback_comment, feedback_at)
        SELECT event_id, (SELECT id FROM users WHERE username = 'dristi'), 'PRESENT', '2026-11-15 10:15', 5, 'Excellent practical hands-on session! Clear instructions from the mentors.', '2026-11-15 15:30'
        FROM events WHERE title = 'AI & Machine Learning Bootcamp 2026'");

    $conn->query("INSERT INTO registrations (event_id, student_id)
        SELECT event_id, (SELECT id FROM users WHERE username = 'dristi')
        FROM events WHERE title = 'National Hackathon 2026'");

    $conn->query("INSERT INTO registrations (event_id, student_id, attendance_status, marked_at)
        SELECT event_id, (SELECT id FROM users WHERE username = 'tahmid'), 'PRESENT', '2026-11-12 15:10'
        FROM events WHERE title = 'Advanced Algorithm & CP Masterclass'");
}

// Seed sample notices (only if empty)
$noticeCount = (int)$conn->query("SELECT COUNT(*) AS total FROM notices")->fetch_assoc()["total"];
if ($noticeCount === 0) {
    $conn->query("INSERT INTO notices (club_id, title, content, priority, author, notice_date) VALUES
        ($roboticsClub, 'RoboCup Arena Maintenance & Component Inventory', 'Members interested in PCB soldering and inventory check report to Room 104 this Saturday.', 'General', 'Nusrat Jahan', '2026-12-20'),
        ($computerClub, 'Call for Volunteers: National Hackathon 2026', 'Volunteers needed for registration desk, stage management, and technical lab assistance.', 'Important', 'Maisha Farshi', '2026-12-25'),
        ($computerClub, 'Urgent: AGM Agenda & Voting Guidelines Published', 'All active club members are requested to review the draft constitution and executive nominees before the AGM.', 'Urgent', 'Executive Committee', '2026-12-28')");
}

// Seed sample volunteer tasks (only if empty)
$taskCount = (int)$conn->query("SELECT COUNT(*) AS total FROM volunteer_tasks")->fetch_assoc()["total"];
if ($taskCount === 0) {
    $conn->query("INSERT INTO volunteer_tasks (club_id, event_title, title, description, slots) VALUES
        ($computerClub, 'National Hackathon 2026', 'Registration Desk Coordinator', 'Help verify participant IDs and distribute welcome kits.', 4),
        ($computerClub, 'National Hackathon 2026', 'Stage & Sound Assistant', 'Help manage stage scheduling and microphone handover.', 2)");

    $conn->query("INSERT INTO volunteer_signups (task_id, user_id)
        SELECT task_id, (SELECT id FROM users WHERE username = 'tahmid')
        FROM volunteer_tasks WHERE title = 'Registration Desk Coordinator'");
}
?>
