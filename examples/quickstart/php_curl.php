<?php
/**
 * OmniRoute Quickstart — PHP (cURL)
 * ===================================
 * Run:  php php_curl.php
 * Requires: PHP 7.4+ with cURL extension enabled
 *
 * Point it at another OpenAI-compatible server with:
 *   OMNIROUTE_BASE_URL  (default: http://localhost:20128)
 *   OMNIROUTE_API_KEY   (default: dummy-key)
 *   OMNIROUTE_MODEL     (default: auto)
 */

// Your local OmniRoute server — started with: npx omniroute
$base_url = rtrim(getenv("OMNIROUTE_BASE_URL") ?: "http://localhost:20128", "/");
$api_root = substr($base_url, -3) === "/v1" ? $base_url : $base_url . "/v1";
$api_url = $api_root . "/chat/completions";
$api_key = getenv("OMNIROUTE_API_KEY") ?: "dummy-key";
$model = getenv("OMNIROUTE_MODEL") ?: "auto";

$headers = [
    "Content-Type: application/json",
    "Authorization: Bearer " . $api_key,
];

$data = [
    "model"    => $model,
    "stream"   => false,
    "messages" => [
        ["role" => "user", "content" => "Hello! What can you do?"],
    ],
];

$ch = curl_init($api_url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_HTTPHEADER     => $headers,
]);

$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200) {
    $result = json_decode($response, true);
    echo $result['choices'][0]['message']['content'] . PHP_EOL;
} else {
    echo "Error HTTP $http_code: $response" . PHP_EOL;
}
