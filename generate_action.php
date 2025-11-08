<?php
require_once 'includes/header.php';
require_once 'includes/db.php';
require_once 'includes/prompts.php';

// --- Input Validation ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$api_id = isset($_POST['api_id']) ? intval($_POST['api_id']) : 0;
$template = $_POST['template'] ?? 'dlp';
$user_data = $_POST;

// --- Fetch the API Key ---
if ($api_id === 0) {
    die("Error: No API provider selected.");
}

$stmt = $conn->prepare("SELECT api_key FROM api_keys WHERE id = ?");
$stmt->bind_param("i", $api_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Error: Invalid API provider.");
}
$api_key_row = $result->fetch_assoc();
$api_key = $api_key_row['api_key'];
$stmt->close();
$conn->close();

// --- Get the Prompt ---
$prompt_data = get_prompt($template, $user_data);
if ($prompt_data === null) {
    die("Error: Invalid template specified.");
}

// --- Prepare Data for AI API ---
$api_url = 'https://api.openai.com/v1/chat/completions'; // Example for OpenAI
$post_fields = json_encode([
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => $prompt_data['system']],
        ['role' => 'user', 'content' => $prompt_data['user']]
    ],
    'temperature' => 0.7,
    'max_tokens' => 3000,
    'stream' => false,
]);

// --- Make the API Call (cURL) ---
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $api_key
]);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);
    die("cURL Error: " . $error_msg);
}
curl_close($ch);

// --- Process the Response ---
$response_data = json_decode($response, true);
$generated_content = '';

if (isset($response_data['choices'][0]['message']['content'])) {
    $generated_content = $response_data['choices'][0]['message']['content'];
} elseif (isset($response_data['error'])) {
    $generated_content = "API Error: " . htmlspecialchars($response_data['error']['message']);
} else {
    $generated_content = "An unknown error occurred. Response: <pre>" . htmlspecialchars($response) . "</pre>";
}

?>

<style>
    .generated-content-container {
        background-color: #fff;
        border-radius: 8px;
        padding: 2rem;
        margin-top: 2rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        white-space: pre-wrap; /* Allows text to wrap */
        line-height: 1.6;
    }
    .generated-content-container h2 {
        margin-top: 0;
        border-bottom: 2px solid #eee;
        padding-bottom: 0.5rem;
    }
</style>

<div class="container">
    <div class="generated-content-container">
        <h2>Generated Lesson Plan</h2>
        <div><?php echo nl2br(htmlspecialchars($generated_content)); ?></div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
