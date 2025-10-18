<?php
header('Content-Type: application/json');

// 🔐 API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 📥 Ambil username
$username = $_GET['username'] ?? null;

if (!$username) {
    http_response_code(400);
    echo json_encode(["error" => "Username required"]);
    exit;
}

$chap_secrets = "/etc/ppp/chap-secrets";

// 🔎 Baca file chap-secrets
$contents = file($chap_secrets, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$found = false;
$user_ip = null;

foreach ($contents as $line) {
    $parts = preg_split('/\s+/', trim($line));
    if (isset($parts[0]) && $parts[0] === $username) {
        $found = true;
        $user_ip = isset($parts[3]) ? $parts[3] : null;
        break;
    }
}

if ($found) {
    echo json_encode([
        "success" => true,
        "username" => $username,
        "ip" => $user_ip
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "User $username not found"
    ]);
}
