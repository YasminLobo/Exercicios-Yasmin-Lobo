<?php
// Exercício local: a credencial fica apenas no processo PHP.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function failWeather($status) {
    http_response_code($status);
    exit('{}');
}
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    failWeather(403);
}
$city = $_GET['city'] ?? '';
if (!is_string($city) || trim($city) === '' || strlen($city) > 160) {
    failWeather(400);
}
$key = getenv('OPENWEATHER_API_KEY');
if (!$key || !function_exists('curl_init')) {
    failWeather(503);
}
$url = 'https://api.openweathermap.org/data/2.5/weather?' . http_build_query([
    'q' => trim($city), 'units' => 'metric', 'lang' => 'pt_br', 'appid' => $key
]);
$ch = curl_init($url);
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if ($status !== 200 || !is_string($body)) {
    failWeather($status === 404 ? 404 : 502);
}
$data = json_decode($body, true);
if (!isset($data['name'], $data['main']['temp'], $data['weather'][0]['description'])) {
    failWeather(502);
}
echo json_encode(['name' => $data['name'], 'temp' => $data['main']['temp'],
    'description' => $data['weather'][0]['description']]);
