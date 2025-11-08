<?php
// Simple automated script installer for Ai Lesson Plan Maker
// by: gumawa.io

// --- Database Configuration ---
$db_host = 'localhost';      // Database host (usually 'localhost')
$db_username = 'root'; // Database username
$db_password = '';     // Database password
$db_name = 'lesson_planner'; // Database name

// --- Admin User Configuration ---
$admin_username = 'admin';
$admin_password = 'password'; // Change this after installation!

// --- Installation Process ---

// 1. Establish connection to MySQL
$conn = new mysqli($db_host, $db_username, $db_password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Create the database
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $db_name";
if ($conn->query($sql_create_db) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($db_name);

// 3. Create tables
$sql_users_table = "
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

$sql_lesson_plans_table = "
CREATE TABLE IF NOT EXISTS lesson_plans (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    grade_level VARCHAR(50),
    subject VARCHAR(100),
    topic VARCHAR(255),
    learning_competencies TEXT,
    objectives TEXT,
    content TEXT,
    file_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);";

$sql_api_keys_table = "
CREATE TABLE IF NOT EXISTS api_keys (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    api_key VARCHAR(255) NOT NULL,
    api_url VARCHAR(255) NOT NULL DEFAULT 'https://api.openai.com/v1/chat/completions',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

// Execute table creation queries
if ($conn->query($sql_users_table) === TRUE) {
    echo "Table 'users' created successfully.<br>";
} else {
    die("Error creating table 'users': " . $conn->error);
}

if ($conn->query($sql_lesson_plans_table) === TRUE) {
    echo "Table 'lesson_plans' created successfully.<br>";
} else {
    die("Error creating table 'lesson_plans': " . $conn->error);
}

if ($conn->query($sql_api_keys_table) === TRUE) {
    echo "Table 'api_keys' created successfully.<br>";
} else {
    die("Error creating table 'api_keys': " . $conn->error);
}

// 4. Create a default admin user
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
$sql_admin_user = "INSERT INTO users (username, password, email) VALUES ('$admin_username', '$hashed_password', 'admin@example.com')";

// Check if admin user already exists
$check_admin = "SELECT * FROM users WHERE username = '$admin_username'";
$result = $conn->query($check_admin);
if ($result->num_rows == 0) {
    if ($conn->query($sql_admin_user) === TRUE) {
        echo "Admin user created successfully.<br>";
    } else {
        echo "Error creating admin user: " . $conn->error . "<br>";
    }
} else {
    echo "Admin user already exists.<br>";
}


// 5. Create a .htacess to protect installer
$htaccess_content = "
# Block access to the installer after setup
<Files install.php>
    Order allow,deny
    Deny from all
</Files>
";

if (file_put_contents('.htaccess', $htaccess_content)) {
    echo ".htaccess file created to protect the installer.<br>";
} else {
    echo "Warning: Could not create .htaccess file. Please delete install.php manually after setup.<br>";
}


echo "<h2>Installation Complete!</h2>";
echo "<p>Please delete the <strong>install.php</strong> file for security reasons.</p>";

$conn->close();
?>
