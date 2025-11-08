<?php
session_start();
require_once '../includes/db.php';

// --- Authentication Check ---
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$prompts_file_path = __DIR__ . '/../includes/prompts.php';
$feedback_message = '';
$feedback_type = '';

// --- Save prompts ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_prompts'])) {
    $new_dlp_system = $_POST['dlp_system_prompt'];
    $new_dlp_user = $_POST['dlp_user_prompt'];
    $new_matatag_system = $_POST['matatag_system_prompt'];
    $new_matatag_user = $_POST['matatag_user_prompt'];

    // This is a simplified way to update the file content.
    // For a real application, a more robust method (like using a template engine or AST parser) would be better.
    $new_content = '<?php
// includes/prompts.php

function get_prompt($template_name, $data) {
    $prompts = [
        \'dlp\' => [
            \'system\' => ' . var_export($new_dlp_system, true) . ',
            \'user\' => ' . var_export($new_dlp_user, true) . '
        ],
        \'matatag\' => [
            \'system\' => ' . var_export($new_matatag_system, true) . ',
            \'user\' => ' . var_export($new_matatag_user, true) . '
        ]
    ];

    if (!isset($prompts[$template_name])) {
        return null;
    }

    $prompt = $prompts[$template_name];

    foreach ($data as $key => $value) {
        $placeholder = \'{\' . $key . \'}\';
        $prompt[\'user\'] = str_replace($placeholder, htmlspecialchars($value), $prompt[\'user\']);
    }

    return $prompt;
}
';

    if (file_put_contents($prompts_file_path, $new_content)) {
        $feedback_message = 'Prompts updated successfully!';
        $feedback_type = 'success';
    } else {
        $feedback_message = 'Error saving prompts. Please check file permissions.';
        $feedback_type = 'error';
    }
}


// --- Load current prompts by parsing the file ---
// Note: This is fragile. A better solution would be to store prompts in a database or JSON file.
require_once $prompts_file_path;
$dlp_prompt = get_prompt('dlp', []);
$matatag_prompt = get_prompt('matatag', []);

$dlp_system_prompt = $dlp_prompt['system'] ?? '';
$dlp_user_prompt = $dlp_prompt['user'] ?? '';
$matatag_system_prompt = $matatag_prompt['system'] ?? '';
$matatag_user_prompt = $matatag_prompt['user'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Prompts</title>
    <style>
        body { font-family: sans-serif; background-color: #f8f9fa; color: #333; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100%; width: 250px; background-color: #343a40; color: #fff; padding: 1rem; }
        .sidebar h2 { text-align: center; }
        .sidebar a { display: block; color: #adb5bd; padding: 0.5rem 0; text-decoration: none; }
        .sidebar a:hover { color: #fff; }
        .content { margin-left: 270px; padding: 2rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        h1, h2 { margin-top: 0; }
        textarea { width: 100%; min-height: 200px; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; font-family: monospace; }
        button { padding: 0.8rem 1.5rem; background-color: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .feedback { padding: 1rem; margin-bottom: 1rem; border-radius: 4px; }
        .feedback.success { background-color: #d4edda; color: #155724; }
        .feedback.error { background-color: #f8d7da; color: #721c24; }
        .prompt-group { margin-bottom: 2rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="../index.php">Public Page</a>
        <a href="index.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="content">
        <h1>Manage AI Prompts</h1>

        <?php if ($feedback_message): ?>
            <div class="feedback <?php echo $feedback_type; ?>">
                <?php echo $feedback_message; ?>
            </div>
        <?php endif; ?>

        <form action="prompts.php" method="POST">
            <div class="card">
                <h2>Detailed Lesson Plan (DLP) Prompts</h2>
                <div class="prompt-group">
                    <label for="dlp_system_prompt"><strong>System Prompt</strong></label>
                    <textarea id="dlp_system_prompt" name="dlp_system_prompt"><?php echo htmlspecialchars($dlp_system_prompt); ?></textarea>
                </div>
                <div class="prompt-group">
                    <label for="dlp_user_prompt"><strong>User Prompt Template</strong> (use {placeholder} for variables)</label>
                    <textarea id="dlp_user_prompt" name="dlp_user_prompt"><?php echo htmlspecialchars($dlp_user_prompt); ?></textarea>
                </div>
            </div>

            <div class="card">
                <h2>DepEd MATATAG Prompts</h2>
                <div class="prompt-group">
                    <label for="matatag_system_prompt"><strong>System Prompt</strong></label>
                    <textarea id="matatag_system_prompt" name="matatag_system_prompt"><?php echo htmlspecialchars($matatag_system_prompt); ?></textarea>
                </div>
                 <div class="prompt-group">
                    <label for="matatag_user_prompt"><strong>User Prompt Template</strong> (use {placeholder} for variables)</label>
                    <textarea id="matatag_user_prompt" name="matatag_user_prompt"><?php echo htmlspecialchars($matatag_user_prompt); ?></textarea>
                </div>
            </div>

            <button type="submit" name="save_prompts">Save All Prompts</button>
        </form>

    </div>
</body>
</html>
