<?php

/**
 * Escapes a value for HTML output. Every dynamic value printed in a page goes through e().
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Trims a text field (inputs are stored as typed and escaped on output).
 */
function field(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/**
 * Checks the length of a required text field.
 *
 * @param array<string,string> $errors
 * @return array<string,string>
 */
function checkField(array $errors, string $data, string $key, int $min, int $max, string $emptyMessage = 'Veuillez renseigner ce champ'): array
{
    if ($data === '') {
        $errors[$key] = $emptyMessage;
    } elseif (mb_strlen($data) < $min) {
        $errors[$key] = 'Min ' . $min . ' caractères';
    } elseif (mb_strlen($data) > $max) {
        $errors[$key] = 'Max ' . $max . ' caractères';
    }
    return $errors;
}

/**
 * Checks that a string is a valid e-mail address.
 *
 * @param array<string,string> $errors
 * @return array<string,string>
 */
function checkEmail(array $errors, string $data, string $key): array
{
    if ($data === '') {
        $errors[$key] = 'Veuillez renseigner un email';
    } elseif (!filter_var($data, FILTER_VALIDATE_EMAIL) || mb_strlen($data) > 160) {
        $errors[$key] = 'Veuillez renseigner un email valide';
    }
    return $errors;
}

function isLogged(): bool
{
    return !empty($_SESSION['user']);
}

function isAdmin(): bool
{
    return isLogged() && $_SESSION['user']['role'] === 'admin';
}

/**
 * Stores the user in the session (new session id to prevent session fixation).
 */
function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'     => (int) $user['id'],
        'pseudo' => $user['pseudo'],
        'role'   => $user['role'],
    ];
}

/**
 * Sends a JSON response and stops the script.
 */
function showJson(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/* ---------- CSRF ---------- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

/**
 * True when the request carries the session's CSRF token (form field or X-CSRF-Token header).
 */
function csrfValid(): bool
{
    $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

/**
 * For JSON endpoints: only POST requests with a valid CSRF token go through.
 */
function requirePostWithCsrf(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        showJson(['success' => false, 'errors' => ['global' => 'Méthode non autorisée']], 405);
    }
    if (!csrfValid()) {
        showJson(['success' => false, 'errors' => ['global' => 'Session expirée, rechargez la page.']], 403);
    }
}

/* ---------- Rate limiting ---------- */

/**
 * Key used to count attempts: client IP (+ an optional extra value, e.g. the login).
 */
function rateKey(string $extra = ''): string
{
    return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? 'cli') . '|' . mb_strtolower($extra));
}

/**
 * True when the action was attempted $max times or more in the last $minutes minutes.
 */
function tooManyAttempts(PDO $pdo, string $action, string $key, int $max, int $minutes): bool
{
    $pdo->prepare('DELETE FROM ort_rate_limit WHERE created_at < NOW() - INTERVAL 1 DAY')->execute();
    $query = $pdo->prepare('SELECT COUNT(*) FROM ort_rate_limit WHERE action = :action AND key_hash = :key AND created_at > NOW() - INTERVAL :minutes MINUTE');
    $query->execute([':action' => $action, ':key' => $key, ':minutes' => $minutes]);
    return (int) $query->fetchColumn() >= $max;
}

function recordAttempt(PDO $pdo, string $action, string $key): void
{
    $pdo->prepare('INSERT INTO ort_rate_limit (action, key_hash, created_at) VALUES (:action, :key, NOW())')
        ->execute([':action' => $action, ':key' => $key]);
}

function clearAttempts(PDO $pdo, string $action, string $key): void
{
    $pdo->prepare('DELETE FROM ort_rate_limit WHERE action = :action AND key_hash = :key')
        ->execute([':action' => $action, ':key' => $key]);
}

/* ---------- Password reset ---------- */

/**
 * Creates a single-use reset token for a user: the random token goes into the e-mail,
 * only its SHA-256 hash and an expiry date are stored.
 */
function createResetToken(PDO $pdo, int $userId, int $ttlMinutes): string
{
    $token = bin2hex(random_bytes(32));
    $pdo->prepare('UPDATE ort_users SET reset_token_hash = :hash, reset_expires_at = NOW() + INTERVAL :ttl MINUTE WHERE id = :id')
        ->execute([':hash' => hash('sha256', $token), ':ttl' => $ttlMinutes, ':id' => $userId]);
    return $token;
}

/**
 * Returns the user owning a valid (known, unexpired) reset token, or null.
 */
function findUserByResetToken(PDO $pdo, string $email, string $token): ?array
{
    if ($email === '' || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return null;
    }
    $query = $pdo->prepare('SELECT * FROM ort_users WHERE email = :email AND reset_token_hash IS NOT NULL AND reset_expires_at > NOW()');
    $query->execute([':email' => $email]);
    $user = $query->fetch();
    if (!$user || !hash_equals($user['reset_token_hash'], hash('sha256', $token))) {
        return null;
    }
    return $user;
}
