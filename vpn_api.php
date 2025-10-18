<?php
header('Content-Type: application/json');

$headers = getallheaders();
if (!isset($headers['authorization-key']) || $headers['authorization-key'] !== 'yourapikey') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(["error" => "Username and password required"]);
    exit;
}

$chap_secrets = "/etc/ppp/chap-secrets";

// ✅ cek user sudah ada
$contents = file($chap_secrets, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($contents as $line) {
    if (preg_match("/^$username\s+/", $line)) {
        echo json_encode([
            "success" => false,
            "message" => "User $username already exists"
        ]);
        exit;
    }
}

// 🔎 cari IP yang sudah dipakai
$used_ips = [];
foreach ($contents as $line) {
    $parts = preg_split('/\s+/', trim($line));
    if (isset($parts[3]) && filter_var($parts[3], FILTER_VALIDATE_IP)) {
        $used_ips[] = $parts[3];
    }
}

// fungsi untuk generate ip dari range
function ip2long_custom($ip) { return sprintf("%u", ip2long($ip)); }
function long2ip_custom($long) { return long2ip((int)$long); }

// range pool
$start_ip = ip2long_custom("10.20.0.10");
$end_ip   = ip2long_custom("10.20.0.250");

// cari IP pertama yang free
$assigned_ip = null;
for ($ip = $start_ip; $ip <= $end_ip; $ip++) {
    $candidate = long2ip_custom($ip);
    if (!in_array($candidate, $used_ips)) {
        $assigned_ip = $candidate;
        break;
    }
}

if (!$assigned_ip) {
    http_response_code(500);
    echo json_encode(["error" => "No available IPs in the range"]);
    exit;
}

// ✍️ simpan user baru
$new_line = "$username    *    $password    $assigned_ip\n";
if (file_put_contents($chap_secrets, $new_line, FILE_APPEND | LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to write to $chap_secrets"]);
    exit;
}

// 🔄 restart xl2tpd
exec("sudo systemctl restart xl2tpd 2>&1", $output, $retval);

if ($retval === 0) {
    echo json_encode([
        "success" => true,
        "message" => "User $username added successfully",
        "username" => $username,
	"password" => $password,
        "ip" => $assigned_ip
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Failed to restart xl2tpd",
        "output" => $output
    ]);
}
