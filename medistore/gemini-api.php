<?php
header('Content-Type: text/plain');

$apiKey = 'AIzaSyA93azAbJ9jWfTUEkwOUfW0RJbi_sEIIZY';

if (!isset($_POST['prompt']) || empty(trim($_POST['prompt']))) {
    echo 'No prompt received.';
    exit;
}

$prompt = trim($_POST['prompt']);

$payload = json_encode([
    'contents' => [[
        'parts' => [[ 'text' => $prompt ]]
    ]]
]);

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'Request error: ' . curl_error($ch);
    exit;
}
curl_close($ch);

$responseData = json_decode($response, true);

if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    echo $responseData['candidates'][0]['content']['parts'][0]['text'];
} else {
    echo 'Error: ' . ($responseData['error']['message'] ?? 'Unknown response from Gemini API');
}
