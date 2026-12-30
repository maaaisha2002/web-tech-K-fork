<?php
$host = "localhost";
$user = "root";
$password = "";
$dbName = "campus_connect";

date_default_timezone_set("Asia/Dhaka");

// Session timeout in seconds (10 seconds)
$timeout = 5;

// Show our own error message instead of a PHP exception
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to XAMPP MySQL (default port 3306)
$conn = @mysqli_connect($host, $user, $password);

// Fallback if MySQL is running on port 3307
if (!$conn) {
    $conn = @mysqli_connect("127.0.0.1", $user, $password, "", 3307);
}

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error() . ". Please start MySQL in XAMPP first.");
}

mysqli_set_charset($conn, "utf8mb4");

// Auto-create database and tables if they do not exist
$schemaReady = false;

if (@mysqli_select_db($conn, $dbName)) {
    $requiredTables = array("users", "clubs", "categories", "events", "registrations", "notices", "volunteer_tasks", "volunteer_signups");
    $schemaReady = true;
    foreach ($requiredTables as $tbl) {
        $chk = $conn->query("SHOW TABLES LIKE '$tbl'");
        if (!$chk || $chk->num_rows == 0) {
            $schemaReady = false;
            break;
        }
    }
}

if (!$schemaReady) {
    include_once __DIR__ . "/schema.php";
}

// Helper: Generate a member ID from club name, year, and user ID
// Example: AIUB Computer Club, 2026, user 7 -> ACC-2026-007
if (!function_exists("makeMemberId")) {
    function makeMemberId($clubName, $userId) {
        $code = "";
        foreach (explode(" ", trim($clubName)) as $word) {
            if ($word !== "") {
                $code .= strtoupper(substr($word, 0, 1));
            }
        }
        if ($code === "") {
            $code = "MEM";
        }
        return $code . "-" . date("Y") . "-" . sprintf("%03d", (int)$userId);
    }
}
?>
