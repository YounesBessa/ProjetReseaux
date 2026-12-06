<?php
// "Forgot password" (JSON): e-mails a single-use reset link that expires (see createResetToken()).
require __DIR__ . '/../inc/init.php';
requirePostWithCsrf();

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

$email = field($_POST, 'emailverif');
$errors = checkEmail([], $email, 'email');
if ($errors) {
    showJson(['errors' => $errors, 'success' => false]);
}

if ($config['demo']) {
    showJson([
        'errors'  => ['email' => 'Envoi d\'e-mails désactivé dans la démo (e-mail disabled in demo).'],
        'success' => false,
        'demo'    => true,
    ]);
}

if ($config['smtp']['host'] === '') {
    showJson(['errors' => ['email' => 'L\'envoi d\'e-mails n\'est pas configuré sur ce serveur.'], 'success' => false]);
}

$key = rateKey();
if (tooManyAttempts($pdo, 'reset', $key, 5, 60)) {
    showJson(['errors' => ['email' => 'Trop de demandes, réessayez plus tard.'], 'success' => false], 429);
}
recordAttempt($pdo, 'reset', $key);

// Same answer whether or not the address exists, so the form cannot be used to list accounts.
$message = 'Si un compte existe pour cette adresse, un e-mail de récupération vient d\'être envoyé.';

$query = $pdo->prepare('SELECT id, pseudo, email FROM ort_users WHERE email = :email');
$query->execute([':email' => $email]);
$user = $query->fetch();
if (!$user) {
    showJson(['errors' => [], 'success' => true, 'message' => $message]);
}

$token = createResetToken($pdo, (int) $user['id'], $config['reset_token_ttl']);
$scheme = ($_SERVER['HTTPS'] ?? '') === 'on' ? 'https' : 'http';
$basePath = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
$link = $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath . '/recovery.php?' . http_build_query(['email' => $user['email'], 'token' => $token]);

require __DIR__ . '/../vendor/autoload.php';
$mail = new PHPMailer(true);
$mail->CharSet = 'UTF-8';
try {
    $mail->isSMTP();
    $mail->Host       = $config['smtp']['host'];
    $mail->SMTPAuth   = $config['smtp']['username'] !== '';
    $mail->Username   = $config['smtp']['username'];
    $mail->Password   = $config['smtp']['password'];
    $mail->SMTPSecure = $config['smtp']['secure'] === 'none' ? '' : $config['smtp']['secure'];
    $mail->SMTPAutoTLS = $config['smtp']['secure'] !== 'none';
    $mail->Port       = $config['smtp']['port'];

    $mail->setFrom($config['smtp']['from'], $config['smtp']['from_name']);
    $mail->addAddress($user['email'], $user['pseudo']);

    $mail->isHTML(true);
    $mail->Subject = 'Récupération de mot de passe';
    $mail->Body    = '<div style="text-align: center;"><h3 style="color:#000;">Récupération de mot de passe</h3>'
        . '<p><a href="' . e($link) . '" style="color: #000EFF;">Cliquez ici pour changer votre mot de passe</a></p>'
        . '<p>Ce lien est valable ' . (int) $config['reset_token_ttl'] . ' minutes et ne peut servir qu\'une fois.</p></div>';
    $mail->AltBody = 'Lien pour changer votre mot de passe (valable ' . (int) $config['reset_token_ttl'] . ' minutes) : ' . $link;
    $mail->send();
} catch (MailException $e) {
    error_log('[OnRunTime] Password recovery mail failed: ' . $mail->ErrorInfo);
    showJson(['errors' => ['email' => 'L\'email n\'a pas pu être envoyé, réessayez plus tard'], 'success' => false]);
}

showJson(['errors' => [], 'success' => true, 'message' => $message]);
