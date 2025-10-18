<?php
header('Content-Type: application/json');

// 🔐 Simple API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// ▶️ Start xl2tpd
exec("sudo systemctl start xl2tpd 2>&1", $output, $retval);

if ($retval === 0) {
    echo json_encode([
        "success" => true,
        "message" => "xl2tpd service started successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to start xl2tpd",
        "output" => $output
    ]);
}

