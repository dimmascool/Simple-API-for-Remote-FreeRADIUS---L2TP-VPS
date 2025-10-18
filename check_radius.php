<?php
header('Content-Type: application/json');

// 🔐 Simple API key auth
$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 🔎 Check status FreeRADIUS
exec("systemctl is-active freeradius 2>&1", $output, $retval);

if (trim($output[0]) === "active") {
    echo json_encode([
        "status" => "running",
        "message" => "FreeRADIUS is active"
    ]);
} else {
    echo json_encode([
        "status" => "stopped",
        "message" => "FreeRADIUS is not running",
        "output" => $output
    ]);
}
