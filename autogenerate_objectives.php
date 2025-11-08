<?php
require_once 'includes/db.php';
require_once 'includes/prompts.php';

// --- Input Validation ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$topic = $input['topic'] ?? '';
$grade_level = $input['grade_level'] ?? '';
$subject = $input['subject'] ?? '';
$api_id = $input['api_id'] ?? 0;
$type = $input['type'] ?? 'objectives'; // 'objectives' or 'outcomes'


if (empty($topic) || $api_id === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Bad Request: Topic and API ID are required.']);
    exit();
}

// --- Fetch the API Key ---
$stmt = $conn->prepare("SELECT api_key FROM api_keys WHERE id = ?");
$stmt->bind_param("i", $api_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Invalid API provider.']);
    exit();
}
$api_key_row = $result->fetch_assoc();
$api_key = $api_key_row['api_key'];
$stmt->close();
$conn->close();

// --- Get the Prompt ---
$prompt_template = ($type === 'outcomes') ? 'generate_outcomes' : 'generate_objectives';
$prompt_data = get_prompt($prompt_template, [
    'topic' => $topic,
    'grade_level' => $grade_level,
    'subject' => $subject
]);

if ($prompt_data === null) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not retrieve the prompt template.']);
    exit();
}

// --- Prepare Data for AI API ---
$api_url = 'https://api.openai.com/v1/chat/completions';
$post_fields = json_encode([
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => $prompt_data['system']],
        ['role' => 'user', 'content' => $prompt_data['user']]
    ],
    'temperature' => 0.7,
    'max_tokens' => 1024,
    'stream' => false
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
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL Error: ' . curl_error($ch)]);
    curl_close($ch);
    exit();
}
curl_close($ch);

// --- Process the Response ---
$response_data = json_decode($response, true);

if ($http_code >= 400) {
    http_response_code($http_code);
    $error_message = $response_data['error']['message'] ?? 'An API error occurred.';
    echo json_encode(['error' => $error_message]);
    exit();
}

if (isset($response_data['choices'][0]['message']['content'])) {
    $generated_text = $response_data['choices'][0]['message']['content'];
    header('Content-Type: application/json');
    echo json_encode(['text' => $generated_text]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to generate content. Unexpected API response.']);
}
