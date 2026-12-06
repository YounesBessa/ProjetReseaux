<?php
// Login by pseudo or e-mail (JSON). 5 failed attempts per 15 minutes per IP and login.
require __DIR__ . '/../inc/init.php';
requirePostWithCsrf();

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_WINDOW_MINUTES = 15;

$errors = [];
$login = field($_POST, 'login');
$password = $_POST['password'] ?? '';
$password = is_string($password) ? $password : '';

if ($login === '' || $password === '') {
    $errors['login'] = 'Veuillez renseigner les champs';
    showJson(['errors' => $errors, 'success' => false]);
}

$ipKey = rateKey();
$loginKey = rateKey($login);
if (tooManyAttempts($pdo, 'login', $ipKey, LOGIN_MAX_ATTEMPTS * 3, LOGIN_WINDOW_MINUTES)
    || tooManyAttempts($pdo, 'login', $loginKey, LOGIN_MAX_ATTEMPTS, LOGIN_WINDOW_MINUTES)) {
    $errors['login'] = 'Trop de tentatives de connexion. Réessayez dans ' . LOGIN_WINDOW_MINUTES . ' minutes.';
    showJson(['errors' => $errors, 'success' => false], 429);
}

$query = $pdo->prepare('SELECT * FROM ort_users WHERE pseudo = :pseudo OR email = :email LIMIT 1');
$query->execute([':pseudo' => $login, ':email' => $login]);
$user = $query->fetch();

if ($user && password_verify($password, $user['password'])) {
    clearAttempts($pdo, 'login', $loginKey);
    loginUser($user);
    showJson(['errors' => [], 'success' => true]);
}

recordAttempt($pdo, 'login', $ipKey);
recordAttempt($pdo, 'login', $loginKey);
$errors['login'] = 'Identifiant ou mot de passe incorrect';
showJson(['errors' => $errors, 'success' => false]);
