<?php
/**
 * Validation helpers for the frames endpoint (ajax/frames.php), kept apart so they can be tested.
 */

/**
 * True when $url can be used as FRAMES_SOURCE_URL: an absolute http(s) URL with a host.
 * Anything else (file://, ftp://, php://, relative paths...) is refused so the server never
 * reads local files or other stream wrappers.
 */
function framesSourceIsValid(string $url): bool
{
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) && (string) parse_url($url, PHP_URL_HOST) !== '';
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
