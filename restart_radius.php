<?php
header('Content-Type: application/json');

// 🔐 Simple API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 🔄 Restart FreeRADIUS
exec("sudo systemctl restart freeradius 2>&1", $output, $retval);

if ($retval === 0) {
    echo json_encode([
        "success" => true,
        "message" => "FreeRADIUS service restarted successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => "Failed to restart FreeRADIUS",
        "output" => $output
    ]);
}
