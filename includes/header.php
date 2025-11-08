<?php
// includes/header.php
session_start();

// --- Authentication Check ---
// If the user is not logged in, redirect them to the login page
// (unless they are already on the login or register page)
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id']) && $current_page !== 'login.php' && $current_page !== 'register.php') {
    header("Location: /auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Lesson Plan Maker</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f8f9fa; color: #333; }
        .navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .navbar .logo { font-size: 1.5rem; font-weight: bold; color: #007bff; text-decoration: none; }
        .navbar .nav-links a { color: #333; text-decoration: none; margin-left: 1.5rem; }
        .navbar .nav-links a:hover { color: #007bff; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 2rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="logo">AI Lesson Planner</a>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="/auth/login.php">Login</a>
                <a href="/auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">
