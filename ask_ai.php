<?php
header("Content-Type: application/json");

// 🔐 PUT YOUR *NEW* OPENAI API KEY HERE
$OPENAI_KEY = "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";

// Read input
$input = json_decode(file_get_contents("php://input"), true);
$message = trim($input["message"] ?? "");

if ($message === "") {
  echo json_encode(["reply" => "Message is empty"]);
  exit;
}

// OpenAI request payload
$data = [
  "model" => "gpt-4o-mini",
  "messages" => [
    [
      "role" => "system",
      "content" => "You are Glow Byte's AI assistant. Help users with skincare, beauty services, booking, and Glow Byte info."
    ],
    [
      "role" => "user",
      "content" => $message
    ]
  ],
  "temperature" => 0.7,
  "max_tokens" => 500
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");

curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => [
    "Content-Type: application/json",
    "Authorization: Bearer " . $OPENAI_KEY
  ],
  CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);

if ($response === false) {
  echo json_encode([
    "reply" => "cURL Error: " . curl_error($ch)
  ]);
  curl_close($ch);
  exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

// DEBUG: show OpenAI error clearly
if ($httpCode !== 200) {
  echo json_encode([
    "reply" => "OpenAI Error ($httpCode): " . ($result["error"]["message"] ?? "Unknown error")
  ]);
  exit;
}

// Success
echo json_encode([
  "reply" => trim($result["choices"][0]["message"]["content"])
]);
