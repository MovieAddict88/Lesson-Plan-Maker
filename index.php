<?php
require_once 'includes/db.php';

// Function to simulate AI lesson plan generation
function generate_lesson_plan($api_key, $topic, $grade_level) {
    // In a real application, you would make an API call to your AI service here
    // For now, we'll just return a placeholder response
    return "
        <h3>Lesson Plan: " . htmlspecialchars($topic) . "</h3>
        <p><strong>Grade Level:</strong> " . htmlspecialchars($grade_level) . "</p>
        <p><strong>Objectives:</strong></p>
        <ul>
            <li>Students will be able to define " . htmlspecialchars($topic) . ".</li>
            <li>Students will be able to identify key concepts related to " . htmlspecialchars($topic) . ".</li>
        </ul>
        <p><strong>Activities:</strong></p>
        <ol>
            <li>Introduction to " . htmlspecialchars($topic) . " (10 minutes)</li>
            <li>Group discussion (15 minutes)</li>
            <li>Hands-on activity (20 minutes)</li>
        </ol>
        <p><em>Generated using AI Model with key: " . htmlspecialchars(substr($api_key, 0, 8)) . "...</em></p>
    ";
}

$lesson_plan_html = "<p>Your lesson plan will appear here.</p>";

// Handle form submission for generating a lesson plan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    $topic = $_POST['topic'];
    $grade_level = $_POST['grade_level'];
    $api_key_id = $_POST['api_key_id'];

    try {
        // Fetch the selected API key from the database
        $stmt = $pdo->prepare("SELECT api_key FROM api_keys WHERE id = ?");
        $stmt->execute([$api_key_id]);
        $key_data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($key_data) {
            $api_key = $key_data['api_key'];
            $lesson_plan_html = generate_lesson_plan($api_key, $topic, $grade_level);
        } else {
            $lesson_plan_html = "<p style='color: red;'>Error: Invalid API key selected.</p>";
        }
    } catch (PDOException $e) {
        $lesson_plan_html = "<p style='color: red;'>Database Error: " . $e->getMessage() . "</p>";
    }
}

// Fetch all API keys for the dropdown
$stmt = $pdo->query("SELECT * FROM api_keys");
$api_keys = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Lesson Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>AI Lesson Planner</h1>
    </header>
    <main>
        <section>
            <h2>Generate a Lesson Plan</h2>
            <form action="index.php" method="post">
                <label for="topic">Topic:</label>
                <input type="text" id="topic" name="topic" required>

                <label for="grade_level">Grade Level:</label>
                <input type="text" id="grade_level" name="grade_level" required>

                <label for="api_key">Select AI Model:</label>
                <select id="api_key" name="api_key_id" required>
                    <?php if (empty($api_keys)): ?>
                        <option value="">No API Keys Available. Please add one in the admin panel.</option>
                    <?php else: ?>
                        <?php foreach ($api_keys as $key): ?>
                            <option value="<?php echo $key['id']; ?>">
                                <?php echo htmlspecialchars($key['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <button type="submit" name="generate">Generate Lesson Plan</button>
            </form>
        </section>
        <section id="lesson_plan_output">
            <h2>Generated Lesson Plan</h2>
            <?php echo $lesson_plan_html; ?>
        </section>
    </main>
</body>
</html>