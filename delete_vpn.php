<?php
header('Content-Type: application/json');

// 🔐 Simple API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 📥 Input
$username = $_POST['username'] ?? null;

if (!$username) {
    http_response_code(400);
    echo json_encode(["error" => "Username required"]);
    exit;
}

$chap_secrets = "/etc/ppp/chap-secrets";

// ✅ Baca semua baris & filter
$contents = file($chap_secrets, FILE_IGNORE_NEW_LINES);
$new_contents = [];
$found = false;

foreach ($contents as $line) {
    if (preg_match("/^$username\s+/", $line)) {
        $found = true;
        continue; // skip baris user yang mau dihapus
    }
    $new_contents[] = $line;
}

// 🚫 Kalau tidak ditemukan
if (!$found) {
    echo json_encode([
        "success" => false,
        "message" => "User $username not found"
    ]);
    exit;
}

// ✍️ Tulis ulang file
if (file_put_contents($chap_secrets, implode("\n", $new_contents) . "\n") === false) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to update $chap_secrets"]);
    exit;
}

// 🔄 Restart xl2tpd
exec("sudo systemctl restart xl2tpd 2>&1", $output, $retval);

if ($retval === 0) {
    echo json_encode([
        "success" => true,
        "message" => "User $username deleted successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Failed to restart xl2tpd",
        "output" => $output
    ]);
}
