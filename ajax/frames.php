<?php
// Local replacement for the course frames API (https://floriandoyen.fr/resources/frames.php,
// now offline): returns the bundled sample capture data/frames.json in the same JSON format.
// Regenerate it with `php bin/generate-frames.php`. The dashboard reads FRAMES_SOURCE_URL,
// which points here by default.

$file = __DIR__ . '/../data/frames.json';
if (!is_readable($file)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Sample capture not found (data/frames.json)']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
readfile($file);
