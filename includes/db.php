<?php
// includes/db.php

$db_host = 'localhost';
$db_username = 'root';
$db_password = ''; // The default password for a new MySQL installation is empty.
$db_name = 'lesson_planner';

// Create a new MySQLi object
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the character set to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");
?>
