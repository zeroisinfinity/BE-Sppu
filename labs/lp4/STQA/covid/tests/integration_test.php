<?php
declare(strict_types=1);

$baseUrl = 'http://127.0.0.1:8000';
$cookieFile = sys_get_temp_dir() . '/covidcare_test_cookie_' . uniqid() . '.txt';

function request(string $method, string $url, array $data = [], ?string $cookieJar = null): array {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($ch, CURLOPT_HEADER, true);
    if ($cookieJar) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    }
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    $raw = curl_exec($ch);
    $info = curl_getinfo($ch);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($raw, 0, $headerSize);
    $body = substr($raw, $headerSize);
    curl_close($ch);
    return ['status' => $info['http_code'], 'headers' => $headers, 'body' => $body];
}

function extractCsrf(string $html): ?string {
    if (preg_match('/name="csrf_token"\s+value="([^"]+)"/', $html, $m)) {
        return $m[1];
    }
    return null;
}

echo "=== STARTING COVIDCARE INTEGRATION SUITE ===\n";

// 1. Homepage
$res = request('GET', "$baseUrl/index.php");
echo "1. GET index.php: Status {$res['status']} " . ($res['status'] === 200 ? "OK" : "FAIL") . "\n";

// 2. About
$res = request('GET', "$baseUrl/about.php");
echo "2. GET about.php: Status {$res['status']} " . ($res['status'] === 200 ? "OK" : "FAIL") . "\n";

// 3. Prevention
$res = request('GET', "$baseUrl/prevention.php");
echo "3. GET prevention.php: Status {$res['status']} " . ($res['status'] === 200 ? "OK" : "FAIL") . "\n";

// 4. Access control: comments.php unauthenticated
$res = request('GET', "$baseUrl/comments.php");
echo "4. GET comments.php (unauth): Status {$res['status']} " . ($res['status'] === 302 ? "OK (Redirected)" : "FAIL") . "\n";

// 5. Register page & CSRF
$res = request('GET', "$baseUrl/register.php", [], $cookieFile);
$csrf = extractCsrf($res['body']);
echo "5. GET register.php: Status {$res['status']}, CSRF token: " . ($csrf ? "FOUND" : "MISSING") . "\n";

// 6. Register valid user
$testEmail = 'tester_' . time() . '@example.com';
$testPass = 'StrongPass@123';
$regData = [
    'csrf_token' => $csrf,
    'full_name' => 'Dr. Aditi Rao',
    'email' => $testEmail,
    'phone' => '9823456789',
    'password' => $testPass,
    'confirm_password' => $testPass
];
$res = request('POST', "$baseUrl/register.php", $regData, $cookieFile);
echo "6. POST register.php (valid): Status {$res['status']} " . ($res['status'] === 302 ? "OK (Redirect to login)" : "FAIL") . "\n";
if ($res['status'] !== 302) {
    echo "Register Body output: " . strip_tags($res['body']) . "\n";
}

// 7. Login with newly registered user
$loginPage = request('GET', "$baseUrl/login.php", [], $cookieFile);
$loginCsrf = extractCsrf($loginPage['body']);
$loginData = [
    'csrf_token' => $loginCsrf,
    'email' => $testEmail,
    'password' => $testPass
];
$res = request('POST', "$baseUrl/login.php", $loginData, $cookieFile);
echo "7. POST login.php (correct credentials): Status {$res['status']} " . ($res['status'] === 302 ? "OK (Redirect to comments)" : "FAIL") . "\n";

// 8. Access comments authenticated
$res = request('GET', "$baseUrl/comments.php", [], $cookieFile);
echo "8. GET comments.php (auth): Status {$res['status']} " . ($res['status'] === 200 ? "OK" : "FAIL") . "\n";
echo "   User displayed: " . (str_contains($res['body'], 'Dr. Aditi Rao') ? "YES" : "NO") . "\n";

// 9. Post comment
$commentsCsrf = extractCsrf($res['body']);
$commentData = [
    'csrf_token' => $commentsCsrf,
    'comment_text' => 'Keep windows open and maintain hygiene!'
];
$res = request('POST', "$baseUrl/comments.php", $commentData, $cookieFile);
echo "9. POST comments.php: Status {$res['status']} " . ($res['status'] === 200 && str_contains($res['body'], 'submitted') ? "OK" : "FAIL") . "\n";

// 10. Logout
$logoutPage = request('GET', "$baseUrl/comments.php", [], $cookieFile);
$logoutCsrf = extractCsrf($logoutPage['body']);
$res = request('POST', "$baseUrl/logout.php", ['csrf_token' => $logoutCsrf], $cookieFile);
echo "10. POST logout.php: Status {$res['status']} " . ($res['status'] === 302 ? "OK (Redirected)" : "FAIL") . "\n";

// 11. Comments after logout
$res = request('GET', "$baseUrl/comments.php", [], $cookieFile);
echo "11. GET comments.php after logout: Status {$res['status']} " . ($res['status'] === 302 ? "OK (Blocked)" : "FAIL") . "\n";

@unlink($cookieFile);
echo "=== INTEGRATION SUITE COMPLETE ===\n";
