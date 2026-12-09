<?php
/**
 * Dependency-free tests for the security-relevant parts of OnRunTime:
 * password hashing on sign-up/login, CSRF, login rate limiting, password-reset tokens
 * and the frames endpoint (login required, source URL validation, JSON shape check).
 *
 * They need an empty MariaDB/MySQL test database (the tables are dropped and recreated) and
 * PHP's built-in web server, which is started on a free local port for the HTTP tests.
 *
 *   DB_HOST=127.0.0.1 DB_USER=root DB_PASSWORD=root DB_NAME=onruntime_test php tests/run.php
 *
 * DB_NAME must end with "_test" so the demo/production database can never be wiped by mistake.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require $root . '/inc/function.php';
require $root . '/inc/frames.php';

$failures = 0;
function check(bool $condition, string $label): void
{
    global $failures;
    echo ($condition ? 'ok   ' : 'FAIL ') . $label . PHP_EOL;
    $failures += $condition ? 0 : 1;
}

function section(string $title): void
{
    echo PHP_EOL . '# ' . $title . PHP_EOL;
}

/* ---------- Test database ---------- */

$db = [
    'host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'port'     => (int) (getenv('DB_PORT') ?: 3306),
    'name'     => getenv('DB_NAME') ?: 'onruntime_test',
    'user'     => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
];
if (!str_ends_with($db['name'], '_test')) {
    fwrite(STDERR, "DB_NAME must end with _test (got {$db['name']}): the tests drop and recreate the tables.\n");
    exit(2);
}
if (file_exists($root . '/inc/config.php')) {
    fwrite(STDERR, "inc/config.php exists and would override the test database settings; move it away to run the tests.\n");
    exit(2);
}

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $db['name']),
    $db['user'],
    $db['password'],
    [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
foreach (['ort_rate_limit', 'ort_trams', 'ort_message', 'ort_users'] as $table) {
    $pdo->exec('DROP TABLE IF EXISTS `' . $table . '`');
}
$schema = preg_replace('/^\s*--.*$/m', '', file_get_contents($root . '/sql/schema.sql'));
foreach (preg_split('/;\s*(\r?\n|$)/', $schema) as $statement) {
    if (trim($statement) !== '') {
        $pdo->exec($statement);
    }
}

function createUser(PDO $pdo, string $pseudo, string $email, string $password): int
{
    $pdo->prepare("INSERT INTO ort_users (pseudo, email, password, created_at, role) VALUES (?, ?, ?, NOW(), 'abonne')")
        ->execute([$pseudo, $email, password_hash($password, PASSWORD_DEFAULT)]);
    return (int) $pdo->lastInsertId();
}

/* ---------- Built-in web server and a tiny HTTP client with a cookie jar ---------- */

/** @var list<resource> $servers */
$servers = [];

/**
 * Starts `php -S` on a free port with the test database (and extra environment) and returns its base URL.
 */
function startServer(string $root, array $db, array $extraEnv = []): string
{
    global $servers;
    $probe = stream_socket_server('tcp://127.0.0.1:0');
    $port = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
    fclose($probe);

    $env = array_merge(getenv(), [
        'DB_HOST'           => $db['host'],
        'DB_PORT'           => (string) $db['port'],
        'DB_NAME'           => $db['name'],
        'DB_USER'           => $db['user'],
        'DB_PASSWORD'       => $db['password'],
        'APP_DEMO'          => '1',
        'FRAMES_SOURCE_URL' => '',
    ], $extraEnv);
    $null = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
    $process = proc_open(
        [PHP_BINARY, '-S', '127.0.0.1:' . $port, '-t', $root],
        [0 => ['file', $null, 'r'], 1 => ['file', $null, 'w'], 2 => ['file', $null, 'w']],
        $pipes,
        $root,
        $env
    );
    if (!is_resource($process)) {
        throw new RuntimeException('Could not start the PHP built-in server');
    }
    $servers[] = $process;

    for ($i = 0; $i < 100; $i++) {
        $socket = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.1);
        if ($socket) {
            fclose($socket);
            return 'http://127.0.0.1:' . $port;
        }
        usleep(50000);
    }
    throw new RuntimeException('The PHP built-in server did not start on port ' . $port);
}

register_shutdown_function(function () {
    global $servers;
    foreach ($servers as $process) {
        proc_terminate($process);
        proc_close($process);
    }
});

final class Client
{
    private string $cookie = '';

    public function __construct(private string $base)
    {
    }

    /** @return array{0:int,1:string} status code and body */
    public function request(string $method, string $path, array $form = [], array $headers = []): array
    {
        if ($this->cookie !== '') {
            $headers[] = 'Cookie: ' . $this->cookie;
        }
        $options = ['method' => $method, 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 20];
        if ($method === 'POST') {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $options['content'] = http_build_query($form);
        }
        $options['header'] = implode("\r\n", $headers);
        $body = file_get_contents($this->base . $path, false, stream_context_create(['http' => $options]));
        $status = 0;
        foreach ($http_response_header as $line) {
            if (preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $m)) {
                $status = (int) $m[1];
            } elseif (preg_match('/^Set-Cookie:\s*(PHPSESSID=[^;]*)/i', $line, $m)) {
                $this->cookie = $m[1];
            }
        }
        return [$status, (string) $body];
    }

    /** Loads a page and returns the session's CSRF token (meta tag in the header). */
    public function csrf(string $path = '/index.php'): string
    {
        [, $html] = $this->request('GET', $path);
        return preg_match('/name="csrf(?:-token)?" (?:content|value)="([a-f0-9]{64})"/', $html, $m) ? $m[1] : '';
    }

    public function login(string $login, string $password, ?string $csrf = null): array
    {
        $csrf ??= $this->csrf();
        [$status, $body] = $this->request('POST', '/ajax/connexion.php', ['login' => $login, 'password' => $password, 'csrf' => $csrf]);
        return [$status, json_decode($body, true) ?? []];
    }
}

/* ======================================================================== */

section('CSRF helpers');

$_SESSION = [];
$_POST = [];
unset($_SERVER['HTTP_X_CSRF_TOKEN']);
check(!csrfValid(), 'no token in the session or the request -> rejected');
$token = csrfToken();
check((bool) preg_match('/^[a-f0-9]{64}$/', $token), 'csrfToken() is 32 random bytes in hex');
check(csrfToken() === $token, 'csrfToken() is stable for the session');
check(!csrfValid(), 'missing token in the request -> rejected');
$_POST['csrf'] = str_repeat('0', 64);
check(!csrfValid(), 'wrong token -> rejected');
$_POST['csrf'] = ['array'];
check(!csrfValid(), 'non-string token -> rejected');
$_POST['csrf'] = $token;
check(csrfValid(), 'session token in the form field -> accepted');
$_POST = [];
$_SERVER['HTTP_X_CSRF_TOKEN'] = $token;
check(csrfValid(), 'session token in the X-CSRF-Token header -> accepted');
$_SESSION = [];
check(!csrfValid(), 'token sent but none in the session -> rejected');
unset($_SERVER['HTTP_X_CSRF_TOKEN']);
check(str_contains(csrfField(), 'name="csrf"') && str_contains(csrfField(), csrfToken()), 'csrfField() renders the hidden field');

section('Frames source URL and JSON shape');

check(framesSourceIsValid('https://example.com/frames.php'), 'https URL accepted');
check(framesSourceIsValid('http://192.0.2.10:8080/frames.json'), 'http URL with port accepted');
check(framesSourceIsValid('HTTPS://EXAMPLE.COM/x'), 'scheme check is case-insensitive');
foreach ([
    'file:///etc/passwd',
    'php://filter/resource=/etc/passwd',
    'ftp://example.com/frames.json',
    'gopher://example.com/',
    'javascript:alert(1)',
    'data:application/json,[]',
    '/var/www/html/data/frames.json',
    '../data/frames.json',
    'example.com/frames.json',
    'http:///frames.json',
    '',
] as $url) {
    check(!framesSourceIsValid($url), 'source rejected: ' . ($url === '' ? '(empty)' : $url));
}

$frame = ['date' => 1700000000, 'ip' => ['from' => 'c0a80001', 'dest' => 'c0a80002'], 'protocol' => ['name' => 'TCP']];
check(validFrames(json_encode([$frame, $frame])) !== null, 'list of frames with ip.from / ip.dest accepted');
check(validFrames('[]') === '[]', 'empty list accepted');
check(validFrames(file_get_contents($root . '/data/frames.json')) !== null, 'bundled sample capture data/frames.json is valid');
check(validFrames('not json') === null, 'invalid JSON rejected');
check(validFrames('{"ip":{"from":"a","dest":"b"}}') === null, 'single object (not a list) rejected');
check(validFrames('[1, 2]') === null, 'list of scalars rejected');
check(validFrames(json_encode([$frame, ['ip' => ['from' => 'a']]])) === null, 'frame without ip.dest rejected');
check(validFrames(json_encode([['date' => 1]])) === null, 'frame without ip rejected');
check(validFrames('"string"') === null, 'JSON string rejected');
check(validFrames(str_repeat('[', 70) . str_repeat(']', 70)) === null, 'nesting deeper than 64 levels rejected');

section('Rate limiting');

$_SERVER['REMOTE_ADDR'] = '203.0.113.7';
$key = rateKey('Alice');
check($key === rateKey('alice'), 'rate key ignores the case of the login');
check($key !== rateKey('bob'), 'rate key depends on the login');
$_SERVER['REMOTE_ADDR'] = '203.0.113.8';
check($key !== rateKey('alice'), 'rate key depends on the client IP');

check(!tooManyAttempts($pdo, 'login', $key, 5, 15), 'no attempt -> allowed');
for ($i = 0; $i < 4; $i++) {
    recordAttempt($pdo, 'login', $key);
}
check(!tooManyAttempts($pdo, 'login', $key, 5, 15), '4 attempts out of 5 -> still allowed');
recordAttempt($pdo, 'login', $key);
check(tooManyAttempts($pdo, 'login', $key, 5, 15), '5 attempts -> blocked');
check(!tooManyAttempts($pdo, 'signup', $key, 5, 15), 'counters are per action');
check(!tooManyAttempts($pdo, 'login', rateKey('other'), 5, 15), 'counters are per key');
clearAttempts($pdo, 'login', $key);
check(!tooManyAttempts($pdo, 'login', $key, 5, 15), 'clearAttempts() resets the counter');
for ($i = 0; $i < 5; $i++) {
    $pdo->prepare('INSERT INTO ort_rate_limit (action, key_hash, created_at) VALUES (?, ?, NOW() - INTERVAL 20 MINUTE)')->execute(['login', $key]);
}
check(!tooManyAttempts($pdo, 'login', $key, 5, 15), 'attempts older than the window are not counted');
$pdo->prepare('INSERT INTO ort_rate_limit (action, key_hash, created_at) VALUES (?, ?, NOW() - INTERVAL 2 DAY)')->execute(['login', $key]);
tooManyAttempts($pdo, 'login', $key, 5, 15);
check((int) $pdo->query('SELECT COUNT(*) FROM ort_rate_limit WHERE created_at < NOW() - INTERVAL 1 DAY')->fetchColumn() === 0, 'attempts older than a day are purged');
$pdo->exec('DELETE FROM ort_rate_limit');

section('Password-reset tokens');

$aliceId = createUser($pdo, 'alice', 'alice@example.com', 'alice-password');
$token1 = createResetToken($pdo, $aliceId, 60);
$stored = $pdo->query('SELECT reset_token_hash, reset_expires_at > NOW() AS future FROM ort_users WHERE id = ' . $aliceId)->fetch();
check((bool) preg_match('/^[a-f0-9]{64}$/', $token1), 'token is 32 random bytes in hex');
check($stored['reset_token_hash'] === hash('sha256', $token1) && $stored['reset_token_hash'] !== $token1, 'only the SHA-256 of the token is stored');
check((int) $stored['future'] === 1, 'token has an expiry date in the future');
check((findUserByResetToken($pdo, 'alice@example.com', $token1)['id'] ?? null) == $aliceId, 'valid token finds the user');
check(findUserByResetToken($pdo, 'bob@example.com', $token1) === null, 'token with another e-mail rejected');
check(findUserByResetToken($pdo, 'alice@example.com', str_repeat('a', 64)) === null, 'wrong token rejected');
check(findUserByResetToken($pdo, 'alice@example.com', hash('sha256', $token1)) === null, 'the stored hash itself is not a valid token');
check(findUserByResetToken($pdo, 'alice@example.com', 'short') === null, 'malformed token rejected');
check(findUserByResetToken($pdo, '', $token1) === null, 'empty e-mail rejected');
$token2 = createResetToken($pdo, $aliceId, 60);
check($token2 !== $token1, 'each token is different');
check(findUserByResetToken($pdo, 'alice@example.com', $token1) === null, 'a new token replaces the previous one');
$pdo->exec('UPDATE ort_users SET reset_expires_at = NOW() - INTERVAL 1 MINUTE WHERE id = ' . $aliceId);
check(findUserByResetToken($pdo, 'alice@example.com', $token2) === null, 'expired token rejected');

/* ---------- HTTP tests against the real endpoints ---------- */

$base = startServer($root, $db);

section('CSRF on the JSON endpoints');

$client = new Client($base);
$csrf = $client->csrf();
check($csrf !== '', 'pages expose the CSRF token');
[$status] = $client->request('GET', '/ajax/connexion.php');
check($status === 405, 'GET on the login endpoint -> 405');
[$status, $body] = $client->request('POST', '/ajax/connexion.php', ['login' => 'alice', 'password' => 'alice-password']);
check($status === 403 && json_decode($body, true)['success'] === false, 'login without CSRF token -> 403');
[$status] = $client->request('POST', '/ajax/connexion.php', ['login' => 'alice', 'password' => 'alice-password', 'csrf' => str_repeat('f', 64)]);
check($status === 403, 'login with a wrong CSRF token -> 403');
[$status] = (new Client($base))->request('POST', '/ajax/connexion.php', ['login' => 'alice', 'password' => 'alice-password', 'csrf' => $csrf]);
check($status === 403, 'CSRF token of another session -> 403');
[$status] = $client->request('POST', '/ajax/inscription.php', ['pseudo' => 'mallory', 'email' => 'm@example.com', 'password1' => 'mallory-password', 'password2' => 'mallory-password']);
check($status === 403 && !$pdo->query("SELECT id FROM ort_users WHERE pseudo = 'mallory'")->fetch(), 'sign-up without CSRF token -> 403, no account created');

section('Password hashing on sign-up and login');

$client = new Client($base);
$csrf = $client->csrf();
[$status, $body] = $client->request('POST', '/ajax/inscription.php', ['pseudo' => 'bob', 'email' => 'bob@example.com', 'password1' => 'bob-password-1', 'password2' => 'bob-password-1', 'csrf' => $csrf]);
check($status === 200 && (json_decode($body, true)['success'] ?? false) === true, 'sign-up with a valid CSRF token succeeds');
$hash = (string) $pdo->query("SELECT password FROM ort_users WHERE pseudo = 'bob'")->fetchColumn();
check($hash !== '' && $hash !== 'bob-password-1' && !str_contains($hash, 'bob-password-1'), 'the password is not stored in clear text');
check(password_get_info($hash)['algo'] !== null && password_verify('bob-password-1', $hash), 'the password is stored with password_hash()');

$client = new Client($base);
[$status, $json] = $client->login('bob', 'wrong-password');
check($status === 200 && $json['success'] === false, 'wrong password -> refused');
[$status, $json] = $client->login('bob', 'BOB-PASSWORD-1');
check($json['success'] === false, 'password check is case-sensitive');
[$status, $json] = $client->login('bob', 'bob-password-1');
check($json['success'] === true, 'right password (pseudo) -> logged in');
$client = new Client($base);
[$status, $json] = $client->login('bob@example.com', 'bob-password-1');
check($json['success'] === true, 'right password (e-mail) -> logged in');
[$status, $json] = (new Client($base))->login('nobody', 'bob-password-1');
check($json['success'] === false, 'unknown login -> refused');

section('Login rate limit');

$pdo->exec('DELETE FROM ort_rate_limit');
$client = new Client($base);
$csrf = $client->csrf();
$statuses = [];
for ($i = 0; $i < 5; $i++) {
    $statuses[] = $client->login('alice', 'not-the-password', $csrf)[0];
}
check($statuses === [200, 200, 200, 200, 200], '5 failed attempts are answered normally');
[$status, $json] = $client->login('alice', 'alice-password', $csrf);
check($status === 429 && $json['success'] === false, '6th attempt -> 429, even with the right password');
[$status, $json] = $client->login('bob', 'bob-password-1', $csrf);
check($status === 200 && $json['success'] === true, 'another login from the same IP is not blocked');
$pdo->exec('DELETE FROM ort_rate_limit');
$client = new Client($base);
$csrf = $client->csrf();
for ($i = 0; $i < 4; $i++) {
    $client->login('alice', 'not-the-password', $csrf);
}
[$status, $json] = $client->login('alice', 'alice-password', $csrf);
check($json['success'] === true, 'successful login before the limit');
$client = new Client($base);
$csrf = $client->csrf();
$client->login('alice', 'not-the-password', $csrf);
[$status] = $client->login('alice', 'not-the-password', $csrf);
check($status === 200, 'a successful login resets the per-login counter');
$pdo->exec('DELETE FROM ort_rate_limit');
for ($i = 0; $i < 15; $i++) {
    $pdo->prepare("INSERT INTO ort_rate_limit (action, key_hash, created_at) VALUES ('login', ?, NOW())")
        ->execute([hash('sha256', '127.0.0.1|')]);
}
[$status] = (new Client($base))->login('bob', 'bob-password-1');
check($status === 429, '15 failures from one IP block every login from that IP');
$pdo->exec('DELETE FROM ort_rate_limit');

section('Password reset page (single use)');

$token = createResetToken($pdo, $aliceId, 60);
$client = new Client($base);
$path = '/recovery.php?' . http_build_query(['email' => 'alice@example.com', 'token' => $token]);
[, $html] = $client->request('GET', $path);
check(str_contains($html, 'id="new-password"'), 'valid link shows the new-password form');
$csrf = preg_match('/name="csrf-token" content="([a-f0-9]{64})"/', $html, $m) ? $m[1] : '';
[$status, $html] = $client->request('POST', $path, ['password' => 'new-alice-password', 'password-confirm' => 'new-alice-password', 'subrecovery' => '1']);
check(str_contains($html, 'Session expirée') && !str_contains($html, 'a été modifié'), 'reset form without CSRF token -> refused');
[$status, $html] = $client->request('POST', $path, ['password' => 'new-alice-password', 'password-confirm' => 'new-alice-password', 'subrecovery' => '1', 'csrf' => $csrf]);
check(str_contains($html, 'a été modifié'), 'reset form with CSRF token -> password changed');
$row = $pdo->query('SELECT password, reset_token_hash, reset_expires_at FROM ort_users WHERE id = ' . $aliceId)->fetch();
check($row['reset_token_hash'] === null && $row['reset_expires_at'] === null, 'token consumed after use');
check(password_verify('new-alice-password', $row['password']), 'new password stored hashed');
[, $html] = (new Client($base))->request('GET', $path);
check(str_contains($html, 'invalide') && !str_contains($html, 'id="new-password"'), 'the same link cannot be used twice');
check((new Client($base))->login('alice', 'new-alice-password')[1]['success'] === true, 'login with the new password works');
check((new Client($base))->login('alice', 'alice-password')[1]['success'] === false, 'the old password no longer works');
$expired = createResetToken($pdo, $aliceId, 60);
$pdo->exec('UPDATE ort_users SET reset_expires_at = NOW() - INTERVAL 1 MINUTE WHERE id = ' . $aliceId);
[, $html] = (new Client($base))->request('GET', '/recovery.php?' . http_build_query(['email' => 'alice@example.com', 'token' => $expired]));
check(str_contains($html, 'invalide'), 'expired link refused by the page');
$pdo->exec('DELETE FROM ort_rate_limit');

section('Frames endpoint');

[$status, $body] = (new Client($base))->request('GET', '/ajax/frames.php');
check($status === 401 && isset(json_decode($body, true)['error']), 'not logged in -> 401');
$client = new Client($base);
$client->login('bob', 'bob-password-1');
[$status, $body] = $client->request('GET', '/ajax/frames.php');
check($status === 200 && validFrames($body) !== null, 'logged in -> 200 with the bundled frames');

foreach (['file:///etc/passwd', 'php://filter/resource=' . $root . '/inc/config.example.php', 'ftp://127.0.0.1/frames.json', $root . '/data/frames.json'] as $source) {
    $server = startServer($root, $db, ['FRAMES_SOURCE_URL' => $source]);
    $other = new Client($server);
    $other->login('bob', 'bob-password-1');
    [$status, $body] = $other->request('GET', '/ajax/frames.php');
    check($status === 500 && !str_contains($body, 'root:') && !str_contains($body, '<?php'), 'misconfigured source refused: ' . $source);
}
$server = startServer($root, $db, ['FRAMES_SOURCE_URL' => $base . '/data/frames.json']);
$other = new Client($server);
check((new Client($server))->request('GET', '/ajax/frames.php')[0] === 401, 'remote source: still requires login');
$other->login('bob', 'bob-password-1');
[$status, $body] = $other->request('GET', '/ajax/frames.php');
check($status === 200 && validFrames($body) !== null, 'http source with valid frames -> 200');
$server = startServer($root, $db, ['FRAMES_SOURCE_URL' => $base . '/composer.json?no-cache=' . bin2hex(random_bytes(4))]);
$other = new Client($server);
$other->login('bob', 'bob-password-1');
[$status, $body] = $other->request('GET', '/ajax/frames.php');
check($status === 502 && !str_contains($body, 'phpmailer'), 'http source that is not a frames list -> 502, content not relayed');

echo PHP_EOL . ($failures === 0 ? "All tests passed.\n" : "$failures test(s) failed.\n");
exit($failures === 0 ? 0 : 1);
