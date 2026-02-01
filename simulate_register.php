<?php
// simulate_register.php
$url = 'http://localhost/sdms/backend/api/auth/register.php';
$data = [
    'fullName' => 'Test Retail User',
    'email' => 'test_retail_' . time() . '@example.com',
    'password' => 'password123',
    'role' => 'retail'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";
?>
