<?php
/**
 * Common bootstrap, included at the top of every page and endpoint:
 * error handling, secure session, configuration, database and helpers.
 */

require_once __DIR__ . '/function.php';

// Requests under /ajax/ get JSON errors, pages get a small HTML error page.
define('IS_AJAX', str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/ajax/'));

set_exception_handler(function (Throwable $e) {
    error_log('[OnRunTime] ' . $e::class . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code($e instanceof PDOException ? 503 : 500);
    }
    if (IS_AJAX) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['success' => false, 'errors' => ['global' => 'Erreur serveur, réessayez plus tard.']]);
    } else {
        $message = $e instanceof PDOException
            ? 'La base de données est indisponible pour le moment.'
            : 'Une erreur inattendue est survenue.';
        echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur - OnRunTime</title>'
            . '<link rel="stylesheet" href="assets/css/style.css"></head><body><main class="error-page">'
            . '<h1>Oups…</h1><p>' . e($message) . '</p><p><a class="login" href="index.php">Retour à l\'accueil</a></p>'
            . '</main></body></html>';
    }
    exit;
});

set_error_handler(function (int $severity, string $message, string $file, int $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => ($_SERVER['HTTPS'] ?? '') === 'on',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/pdo.php';
