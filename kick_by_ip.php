<?php
header('Content-Type: application/json; charset=utf-8');

// ---------- API key check ----------
$required_api_key = 'yourapikey';
$provided = $_SERVER['HTTP_BN_AUTH_KEY'] ?? null;
if ($provided === null || $provided !== $required_api_key) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// ---------- Ambil POST ----------
$nas_ip     = $_POST['nas_ip']     ?? '';
$nas_port   = $_POST['nas_port']   ?? '3799';
$nas_secret = $_POST['nas_secret'] ?? '';
$framed_ip  = $_POST['framed_ip']  ?? '';

if (empty($nas_ip) || empty($nas_secret) || empty($framed_ip)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'nas_ip, nas_secret, and framed_ip are required'
    ]);
    exit;
}

// ---------- Sanitasi ----------
$nas_ip_esc     = escapeshellarg($nas_ip);
$nas_port_int   = (int)$nas_port;
$nas_secret_esc = escapeshellarg($nas_secret);
$framed_ip_esc  = escapeshellarg($framed_ip);

// ---------- Jalankan radclient ----------
$radclient = '/usr/bin/radclient'; // pastikan path sesuai
$cmd = "echo \"Framed-IP-Address = $framed_ip_esc\" | $radclient -x {$nas_ip_esc}:{$nas_port_int} disconnect $nas_secret_esc 2>&1";

exec($cmd, $output, $retval);
$output_text = implode("\n", $output);

// ---------- Logika hasil ----------
if (stripos($output_text, 'Disconnect-NAK') !== false) {
    // kalau NAK -> gagal
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => "Disconnect-NAK: user not found or already disconnected",
        'output'  => $output
    ]);
} elseif (stripos($output_text, 'Disconnect-ACK') !== false) {
    // kalau ACK -> sukses
    echo json_encode([
        'success' => true,
        'message' => "Disconnect-ACK: user with IP {$framed_ip} disconnected successfully",
        'output'  => $output
    ]);
} else {
    // lain-lain -> error
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unexpected output from radclient',
        'exit_code' => $retval,
        'output' => $output
    ]);
}
