<?php
// Frames JSON for the dashboard (same format as the original course API,
// https://floriandoyen.fr/resources/frames.php, now offline).
//
// The browser only ever calls this endpoint. By default it returns the bundled sample capture
// (data/frames.json, regenerate with `php bin/generate-frames.php`). If FRAMES_SOURCE_URL is set to
// an http(s) URL, the server downloads that source itself (so the source needs no CORS headers),
// validates it, and caches it for a few minutes. The URL comes only from the server configuration,
// never from the request, and redirects are not followed.
require __DIR__ . '/../inc/init.php';

if (!isLogged()) {
    showJson(['error' => 'Connexion requise.'], 401);
}

const FRAMES_MAX_BYTES = 10 * 1024 * 1024;
const FRAMES_CACHE_SECONDS = 300;
const FRAMES_TIMEOUT_SECONDS = 10;

function sendFrames(string $json): never
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: private, max-age=' . FRAMES_CACHE_SECONDS);
    header('X-Content-Type-Options: nosniff');
    echo $json;
    exit;
}

/** Returns the JSON if it is a list of frame objects, otherwise null. */
function validFrames(string $json): ?string
{
    try {
        $data = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return null;
    }
    if (!is_array($data) || !array_is_list($data)) {
        return null;
    }
    foreach ($data as $row) {
        if (!is_array($row) || !isset($row['ip']['from'], $row['ip']['dest'])) {
            return null;
        }
    }
    return $json;
}

function fetchRemote(string $url): ?string
{
    $context = stream_context_create([
        'http' => [
            'method'          => 'GET',
            'timeout'         => FRAMES_TIMEOUT_SECONDS,
            'follow_location' => 0,
            'ignore_errors'   => true,
            'header'          => "Accept: application/json\r\nUser-Agent: OnRunTime-frames\r\n",
        ],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $handle = @fopen($url, 'rb', false, $context);
    if ($handle === false) {
        return null;
    }
    $body = stream_get_contents($handle, FRAMES_MAX_BYTES + 1);
    $meta = stream_get_meta_data($handle);
    fclose($handle);

    $status = 0;
    foreach ($meta['wrapper_data'] ?? [] as $line) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $m)) {
            $status = (int) $m[1];
        }
    }
    if ($status !== 200 || $body === false || strlen($body) > FRAMES_MAX_BYTES) {
        return null;
    }
    return validFrames($body);
}

$source = trim((string) $config['frames_source_url']);

if ($source === '') {
    $file = __DIR__ . '/../data/frames.json';
    $json = is_readable($file) ? file_get_contents($file) : false;
    if ($json === false) {
        showJson(['error' => 'Capture d\'exemple introuvable (data/frames.json).'], 503);
    }
    sendFrames($json);
}

$scheme = strtolower((string) parse_url($source, PHP_URL_SCHEME));
if (!in_array($scheme, ['http', 'https'], true) || !parse_url($source, PHP_URL_HOST)) {
    error_log('[OnRunTime] FRAMES_SOURCE_URL must be an absolute http(s) URL.');
    showJson(['error' => 'Source des trames mal configurée.'], 500);
}

$cache = sys_get_temp_dir() . '/onruntime-frames-' . hash('sha256', $source) . '.json';
if (is_readable($cache) && time() - filemtime($cache) < FRAMES_CACHE_SECONDS) {
    sendFrames(file_get_contents($cache));
}

$json = fetchRemote($source);
if ($json !== null) {
    @file_put_contents($cache, $json, LOCK_EX);
    sendFrames($json);
}

// Source unreachable or invalid: serve the last good copy if there is one.
error_log('[OnRunTime] Could not fetch frames from ' . $source);
if (is_readable($cache)) {
    sendFrames(file_get_contents($cache));
}
showJson(['error' => 'La source des trames est injoignable, réessayez plus tard.'], 502);
