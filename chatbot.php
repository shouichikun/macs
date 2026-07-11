<?php
header('Content-Type: application/json');

// Get the incoming user message
$data = json_decode(file_get_contents("php://input"), true);
$userMessage = $data['message'] ?? '';

// 🔐 Replace this with your actual OpenAI API key
$apiKey = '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';

// Build the request payload
$payload = [
    "model" => "gpt-3.5-turbo",  // or use any other available model like "gpt-4"
    "messages" => [
        ["role" => "system", "content" => "You are a helpful assistant for a medical clinic."],
        ["role" => "user", "content" => $userMessage]
    ]
];

// Send the request to OpenAI
$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
curl_close($ch);

// Handle response and errors
$result = json_decode($response, true);
$reply = "Sorry, I couldn't generate a response.";

if (isset($result['choices'][0]['message']['content'])) {
    $reply = $result['choices'][0]['message']['content'];
} elseif (isset($result['error']['message'])) {
    $reply = "Error: " . $result['error']['message'];
}

// Send back JSON to the frontend
echo json_encode(["reply" => $reply]);
?>
