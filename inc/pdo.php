<?php
// PDO connection. Settings come from inc/config.php if it exists, otherwise from
// inc/config.example.php (environment variables with XAMPP-style defaults).

// Keys missing from an older inc/config.php fall back to the defaults.
$config = require __DIR__ . '/config.example.php';
if (file_exists(__DIR__ . '/config.php')) {
    $config = array_replace_recursive($config, require __DIR__ . '/config.php');
}

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['db']['host'], $config['db']['port'] ?? 3306, $config['db']['name']),
    $config['db']['user'],
    $config['db']['password'],
    [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
