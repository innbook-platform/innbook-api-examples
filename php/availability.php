<?php

/**
 * Inn-Book REST API
 * Example: Get room availability
 */

$apiKey = getenv('INNBOOK_API_KEY');
$hid = (int)getenv('INNBOOK_HOTEL_ID');

$roomtypes = array_map(
    'intval',
    explode(',', getenv('INNBOOK_ROOMTYPES') ?: '')
);

$roomtypes = array_values(array_filter($roomtypes, function ($id) {
    return $id > 0;
}));

$dateStart = getenv('INNBOOK_DATE_START');
$dateStop = getenv('INNBOOK_DATE_STOP');

if (!$apiKey || !$hid || !$roomtypes || !$dateStart || !$dateStop) {
    die("Missing required environment variables\n");
}

$url = 'https://restota.inn-book.com/v1/availability';

$data = [
    'hid' => $hid,
    'roomtypes' => $roomtypes,
    'date_start' => $dateStart,
    'date_stop' => $dateStop
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json',
        'Accept: application/json'
    ],
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    echo 'Connection error: ' . curl_error($ch) . PHP_EOL;
    curl_close($ch);
    exit(1);
}

curl_close($ch);

echo "HTTP Status: " . $httpCode . PHP_EOL;

$result = json_decode($response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo $response . PHP_EOL;
    exit(1);
}

echo json_encode(
    $result,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
) . PHP_EOL;
