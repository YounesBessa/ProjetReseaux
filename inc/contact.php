<?php
// Contact form in the footer of every page (saved to ort_message). Included by inc/header.php
// before any output; redirects after a successful POST so a refresh does not resend it.

$contactErrors = [];
$contactValues = ['nom' => '', 'prenom' => '', 'email' => '', 'message' => ''];
$contactSent = !empty($_SESSION['contact_sent']);
unset($_SESSION['contact_sent']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['contact_submitted'])) {
    foreach ($contactValues as $key => $value) {
        $contactValues[$key] = field($_POST, $key);
    }

    if (!csrfValid()) {
        $contactErrors['submitted'] = 'Session expirée, merci de renvoyer le formulaire.';
    } else {
        $contactErrors = checkField($contactErrors, $contactValues['nom'], 'nom', 2, 150);
        $contactErrors = checkField($contactErrors, $contactValues['prenom'], 'prenom', 2, 120);
        $contactErrors = checkEmail($contactErrors, $contactValues['email'], 'email');
        $contactErrors = checkField($contactErrors, $contactValues['message'], 'message', 10, 2000, 'Veuillez écrire un message');

        $key = rateKey();
        if (!$contactErrors && tooManyAttempts($pdo, 'contact', $key, 5, 60)) {
            $contactErrors['submitted'] = 'Trop de messages envoyés, réessayez plus tard.';
        }
    }

    if (!$contactErrors) {
        recordAttempt($pdo, 'contact', $key);
        $query = $pdo->prepare('INSERT INTO ort_message (email, nom, prenom, message, created_at) VALUES (:email, :nom, :prenom, :message, NOW())');
        $query->execute([
            ':email'   => $contactValues['email'],
            ':nom'     => $contactValues['nom'],
            ':prenom'  => $contactValues['prenom'],
            ':message' => $contactValues['message'],
        ]);
        $_SESSION['contact_sent'] = true;
        header('Location: ' . ($_SERVER['REQUEST_URI'] ?? 'index.php') . '#contact', true, 303);
        exit;
    }
}
