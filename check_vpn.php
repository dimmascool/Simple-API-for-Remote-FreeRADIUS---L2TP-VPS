<?php
header('Content-Type: application/json');

// 🔐 Simple API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 🔎 Check status xl2tpd
exec("systemctl is-active xl2tpd 2>&1", $output, $retval);

if (trim($output[0]) === "active") {
    echo json_encode([
        "status" => "running",
        "message" => "xl2tpd service is active"
    ]);
} else {
    echo json_encode([
        "status" => "stopped",
        "message" => "xl2tpd service is not running",
        "output" => $output
    ]);
}
