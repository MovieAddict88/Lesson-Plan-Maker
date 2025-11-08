<?php
// Database connection
try {
    // Use __DIR__ to ensure the path is always relative to this file
    $pdo = new PDO('sqlite:' . __DIR__ . '/lesson_planner.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}
?>