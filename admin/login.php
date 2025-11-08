<?php
// admin/login.php
session_start();
require_once '../includes/db.php';

// If admin is already logged in, redirect to the dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // --- For simplicity, we'll check for a hardcoded 'admin' user ---
    if ($username === 'admin') {
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = 'admin'");
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                header("Location: index.php");
                exit();
            } else {
                $error_message = 'Invalid credentials for admin.';
            }
        } else {
            $error_message = 'Admin user not found. Please run the installer.';
        }
        $stmt->close();
    } else {
        $error_message = 'Only the admin can log in here.';
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #343a40; color: #fff; }
        .container { background: #495057; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.5); width: 300px; }
        h2 { text-align: center; margin-bottom: 1rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; }
        input { width: 100%; padding: 0.5rem; border: 1px solid #6c757d; border-radius: 4px; background: #343a40; color: #fff; }
        button { width: 100%; padding: 0.7rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #ffc107; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Panel</h2>
        <?php if ($error_message): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
