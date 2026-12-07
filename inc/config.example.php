<?php
/**
 * Configuration.
 *
 * Every value can be set with an environment variable (used by Docker, see .env.example).
 * For a local XAMPP/MAMP install you can instead copy this file to inc/config.php and edit
 * the defaults; inc/config.php is ignored by git so credentials never end up in the repository.
 */
$env = static function (string $name, $default) {
    $value = getenv($name);
    return $value === false || $value === '' ? $default : $value;
};

return [
    'db' => [
        'host'     => $env('DB_HOST', 'localhost'),
        'port'     => (int) $env('DB_PORT', 3306),
        'name'     => $env('DB_NAME', 'onruntime'),
        'user'     => $env('DB_USER', 'root'),
        'password' => $env('DB_PASSWORD', ''),
    ],

    // Demo mode: no e-mail is sent (the "forgot password" form says so).
    'demo' => (bool) (int) $env('APP_DEMO', 0),

    // Optional remote source for the captured frames (same JSON format as the original course API),
    // downloaded by the server in ajax/frames.php. Must be an absolute http(s) URL.
    // Empty (default): the bundled sample capture data/frames.json.
    'frames_source_url' => $env('FRAMES_SOURCE_URL', ''),

    // Password-reset links expire after this many minutes.
    'reset_token_ttl' => (int) $env('RESET_TOKEN_TTL', 60),

    // SMTP account used by ajax/forgot_password.php (ignored in demo mode).
    'smtp' => [
        'host'      => $env('SMTP_HOST', ''),
        'port'      => (int) $env('SMTP_PORT', 465),
        'secure'    => $env('SMTP_SECURE', 'ssl'), // ssl, tls or none
        'username'  => $env('SMTP_USERNAME', ''),
        'password'  => $env('SMTP_PASSWORD', ''),
        'from'      => $env('SMTP_FROM', 'no-reply@example.com'),
        'from_name' => $env('SMTP_FROM_NAME', 'OnRunTime'),
    ],
];
