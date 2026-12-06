<?php
session_start();

include('../inc/pdo.php');
include('../inc/function.php');
// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require('../vendor/autoload.php');

$errors = array();
$success = false;
$mail  = CleanXss($_POST['emailverif'] ?? '');
$errors = checkEmail($errors, $mail, 'email');
$user = select($pdo, 'ort_users', '*', 'email', $mail);
if (empty($user)) $errors['email'] = 'Email introuvable';
else {
    if (count($errors) == 0) {
        $currentLink = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $recoveryLink = str_replace(basename(__FILE__), 'recovery.php', str_replace('/ajax','',$currentLink));
        $mail = new PHPMailer(true);
        $mail->CharSet = "UTF-8";
        try {
            //Server settings
            $mail->isSMTP();                                            // Send using SMTP
            // SMTP settings come from inc/config.php (see inc/config.example.php)
            $mail->Host       = $config['smtp']['host'];                // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->Username   = $config['smtp']['username'];            // SMTP username
            $mail->Password   = $config['smtp']['password'];            // SMTP password
            $mail->SMTPSecure = $config['smtp']['secure'];
            $mail->Port       = $config['smtp']['port'];                // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            //Recipients
            $mail->setFrom($config['smtp']['from'], $config['smtp']['from_name']);
            $mail->addAddress($user['email'], $user['pseudo']);     // Add a recipient


            // Content
            $mail->isHTML(true);                                  // Set email format to HTML
            $mail->Subject = 'Récupération de mot de passe';
            $mail->Body    = '<div style="text-align: center;"><h3 style="color:#000;" >Récupération de mot de passe</h3><a href="' . $recoveryLink . '?email=' . urlencode($user["email"]) . '&token=' . $user["token"] . '" style="color: #000EFF;">Cliquez ici pour changez votre mot de passe</a></div>';
            $mail->AltBody = 'Cliquez sur le lien pour récupérer votre mot de passe: ' . $recoveryLink . '?email=' . urlencode($user["email"]) . '&token=' . $user["token"];

            $mail->send();
            $success = true;
        } catch (Exception $e) {
            // Keep the response valid JSON; the details go to the server log.
            error_log("Password recovery mail failed: {$mail->ErrorInfo}");
            $errors['email'] = "L'email n'a pas pu être envoyé, réessayez plus tard";
        }
    }
}

$data = array(
    'errors' => $errors,
    'success' => $success
);
showJson($data);