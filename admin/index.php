<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../includes/db.php';

// Handle form submission for adding a new API key
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_key'])) {
    $name = $_POST['name'];
    $api_key = $_POST['api_key'];

    try {
        $stmt = $pdo->prepare("INSERT INTO api_keys (name, api_key) VALUES (?, ?)");
        $stmt->execute([$name, $api_key]);
        header("Location: index.php");
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Handle deletion of an API key
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM api_keys WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php");
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch all API keys
$stmt = $pdo->query("SELECT * FROM api_keys");
$api_keys = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage API Keys</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Admin Panel</h1>
        <a href="logout.php">Logout</a>
    </header>
    <main>
        <section>
            <h2>Add New API Key</h2>
            <?php if (isset($error)): ?>
                <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form action="index.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                <label for="api_key">API Key:</label>
                <input type="text" id="api_key" name="api_key" required>
                <button type="submit" name="add_key">Add Key</button>
            </form>
        </section>
        <section>
            <h2>Manage API Keys</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>API Key</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($api_keys as $key): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($key['name']); ?></td>
                            <td><?php echo htmlspecialchars($key['api_key']); ?></td>
                            <td>
                                <a href="index.php?delete=<?php echo $key['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>