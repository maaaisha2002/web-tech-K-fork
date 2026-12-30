<?php
require_once __DIR__ . "/../config.php";

// Connect to MySQL
$conn = @mysqli_connect($host, $user, $password);
$errors = "localhost: " . mysqli_connect_error();

// Did not work? Try the other places where XAMPP MySQL can be.
// Each place is: host, port, socket file
if (!$conn) {
    $places = array(
        array("localhost", 0, "/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock"), // XAMPP on Mac
        array("127.0.0.1", 3306, ""), // the normal MySQL port
        array("127.0.0.1", 3307, "")  // the database started by run.sh
    );

    foreach ($places as $place) {
        $conn = @mysqli_connect($place[0], $user, $password, "", $place[1], $place[2]);

        if ($conn) {
            break;
        }

        $errors = $errors . "<br>" . $place[0] . " " . $place[1] . $place[2] . ": " . mysqli_connect_error();
    }
}

// Check connection
if (!$conn) {
    die("Connection failed. Please start MySQL in XAMPP first.<br><br>" . $errors);
}

mysqli_set_charset($conn, "utf8mb4");
$conn->query("SET time_zone = '+06:00'");

// First time? Create the database, tables and sample data
if (!mysqli_select_db($conn, $dbName) || !$conn->query("SELECT user_id FROM users LIMIT 1")) {
    require __DIR__ . "/schema.php";
}

// Run any query safely. $types and $values are for bind_param.
function runQuery($sql, $types = "", $values = array()) {
    global $conn;

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Query error: " . $conn->error);
    }

    if ($types != "") {
        $stmt->bind_param($types, ...$values);
    }

    // false means the query did not work (example: duplicate email)
    if (!$stmt->execute()) {
        return false;
    }

    return $stmt;
}

// Get one row
function getRow($sql, $types = "", $values = array()) {
    $stmt = runQuery($sql, $types, $values);

    if ($stmt == false) {
        return null;
    }

    return $stmt->get_result()->fetch_assoc();
}

// Get all rows
function getRows($sql, $types = "", $values = array()) {
    $rows = array();
    $stmt = runQuery($sql, $types, $values);

    if ($stmt == false) {
        return $rows;
    }

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}
?>
