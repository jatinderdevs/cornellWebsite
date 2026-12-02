<?php
/**
 * fetch-reviews.php
 * Pulls Google reviews via the Places API (New) and saves them to a JSON cache.
 * Run by cron once a week:  php /path/to/fetch-reviews.php
 *
 * If anything goes wrong, the last good cache file is kept as-is,
 * so the site keeps showing reviews.
 */

// 1. Command line only — browsers get a 403 even if .htaccess is ever lost
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit;
}

// 2. Paths — all built from this file's folder so cron's working directory doesn't matter
$cacheFile = __DIR__ . '/reviews-cache.json';   // must match the 'json' path reviews.php reads
$logFile   = __DIR__ . '/reviews-fetch.log';
$lockFile  = sys_get_temp_dir() . '/cornell-fetch-reviews.lock';

function logMsg(string $msg, string $logFile): void
{
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL;
    echo $line;
    // Keep the log small: start fresh once it passes ~100 KB
    if (is_file($logFile) && filesize($logFile) > 100000) {
        @file_put_contents($logFile, '');
    }
    @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
}

function fail(string $msg, string $logFile): void
{
    logMsg('ERROR: ' . $msg . ' — existing cache left untouched.', $logFile);
    exit(1);
}

// 3. Stop two runs overlapping (e.g. a manual run while cron is running)
$lock = fopen($lockFile, 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    logMsg('Another run is already in progress. Skipping.', $logFile);
    exit(0);
}

// 4. Load credentials safely
$envPath = __DIR__ . '/../env.php';
if (!is_file($envPath)) {
    fail('env.php not found.', $logFile);
}
$config = include $envPath;
if (!is_array($config) || empty($config['PLACE_ID']) || empty($config['GOOGLE_API_KEY'])) {
    fail('PLACE_ID or GOOGLE_API_KEY missing from env.php.', $logFile);
}
$placeId = $config['PLACE_ID'];
$apiKey  = $config['GOOGLE_API_KEY'];

// 5. Call Google, retrying once on a network error or 5xx
$url = 'https://places.googleapis.com/v1/places/' . rawurlencode($placeId);
$response = false;
$httpCode = 0;
$curlErr  = '';

for ($attempt = 1; $attempt <= 2; $attempt++) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'X-Goog-Api-Key: ' . $apiKey,
            'X-Goog-FieldMask: id,displayName,rating,userRatingCount,reviews,googleMapsUri',
        ],
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);

    // Success, or a 4xx (bad key / bad place ID) that a retry won't fix
    if ($response !== false && $httpCode > 0 && $httpCode < 500) {
        break;
    }
    if ($attempt === 1) {
        sleep(30);
    }
}

if ($response === false || $httpCode === 0) {
    fail('Could not reach Google. cURL: ' . ($curlErr ?: 'unknown error'), $logFile);
}
if ($httpCode !== 200) {
    // Google puts the reason in error.message (e.g. key restricted, billing off)
    $err = json_decode($response, true);
    $reason = $err['error']['message'] ?? 'no details';
    fail("Google returned HTTP {$httpCode}: {$reason}", $logFile);
}

// 6. Validate before saving
$decoded = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    fail('Response was not valid JSON: ' . json_last_error_msg(), $logFile);
}
if (empty($decoded['reviews']) || !is_array($decoded['reviews'])) {
    logMsg('Notice: API responded but returned no reviews. Existing cache left untouched.', $logFile);
    exit(0);
}

// 7. Write atomically: temp file first, then swap it in.
//    Visitors never see a half-written file.
$tmpFile = $cacheFile . '.tmp';
if (file_put_contents($tmpFile, $response, LOCK_EX) === false) {
    fail('Could not write temp file. Check folder permissions for ' . __DIR__, $logFile);
}
if (!rename($tmpFile, $cacheFile)) {
    @unlink($tmpFile);
    fail('Could not replace the cache file. Check permissions on ' . $cacheFile, $logFile);
}

logMsg('Success: cache updated with ' . count($decoded['reviews']) . ' reviews.', $logFile);

flock($lock, LOCK_UN);
fclose($lock);
exit(0);