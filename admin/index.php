<?php
// admin/index.php
session_start();
require_once '../includes/db.php';

// --- Authentication Check ---
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$feedback_message = '';
$feedback_type = '';

// --- Handle Add API Key ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_key'])) {
    $name = trim($_POST['name']);
    $api_key = trim($_POST['api_key']);
    $api_url = trim($_POST['api_url']);

    if (!empty($name) && !empty($api_key)) {
        // If URL is empty, use the default OpenAI URL
        if (empty($api_url)) {
            $api_url = 'https://api.openai.com/v1/chat/completions';
        }

        $stmt = $conn->prepare("INSERT INTO api_keys (name, api_key, api_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $api_key, $api_url);
        if ($stmt->execute()) {
            $feedback_message = 'API key added successfully!';
            $feedback_type = 'success';
        } else {
            $feedback_message = 'Error adding key.';
            $feedback_type = 'error';
        }
        $stmt->close();
    } else {
        $feedback_message = 'Please provide both a name and a key.';
        $feedback_type = 'error';
    }
}

// --- Handle Delete API Key ---
if (isset($_GET['delete'])) {
    $id_to_delete = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM api_keys WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) {
        $feedback_message = 'API key deleted.';
        $feedback_type = 'success';
    } else {
        $feedback_message = 'Error deleting key.';
        $feedback_type = 'error';
    }
    $stmt->close();
}


// --- Fetch all API keys ---
$api_keys = [];
$result = $conn->query("SELECT id, name, api_key, api_url, created_at FROM api_keys ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $api_keys[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; background-color: #f8f9fa; color: #333; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100%; width: 250px; background-color: #343a40; color: #fff; padding: 1rem; }
        .sidebar h2 { text-align: center; }
        .sidebar a { display: block; color: #adb5bd; padding: 0.5rem 0; text-decoration: none; }
        .sidebar a:hover { color: #fff; }
        .content { margin-left: 270px; padding: 2rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        h1, h2 { margin-top: 0; }
        form { display: flex; gap: 1rem; margin-bottom: 2rem; }
        input[type="text"] { flex-grow: 1; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.5rem 1rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #dee2e6; }
        .delete-btn { color: #dc3545; text-decoration: none; }
        .feedback { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
        .feedback.success { background-color: #d4edda; color: #155724; }
        .feedback.error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="../index.php">Public Page</a>
        <a href="prompts.php">Prompt Management</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
        <h1>Dashboard</h1>

        <!-- API Key Management -->
        <div class="card">
            <h2>Manage API Keys</h2>

            <?php if ($feedback_message): ?>
                <div class="feedback <?php echo $feedback_type; ?>">
                    <?php echo $feedback_message; ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST">
                <input type="text" name="name" placeholder="API Key Name (e.g., 'Primary AI')" required>
                <input type="text" name="api_key" placeholder="Enter API Key" required>
                <input type="text" name="api_url" placeholder="API URL (optional, defaults to OpenAI)">
                <button type="submit" name="add_key">Add Key</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>API Key (Partial)</th>
                        <th>API URL</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($api_keys)): ?>
                        <tr>
                            <td colspan="5">No API keys found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($api_keys as $key): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($key['name']); ?></td>
                                <td><?php echo "..." . substr(htmlspecialchars($key['api_key']), -8); ?></td>
                                <td><?php echo htmlspecialchars($key['api_url']); ?></td>
                                <td><?php echo $key['created_at']; ?></td>
                                <td>
                                    <a href="index.php?delete=<?php echo $key['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
