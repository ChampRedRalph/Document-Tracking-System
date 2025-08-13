
<?php
// db.php - database connection and session start
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dts_mock";

$conn = new mysqli($host, $user, $pass);

// Create DB if it doesn't exist (for convenience)
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$conn->select_db($dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
