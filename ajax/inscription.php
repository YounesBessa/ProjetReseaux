<?php
// Sign-up (JSON): unique pseudo and e-mail, hashed password, then automatic login.
require __DIR__ . '/../inc/init.php';
requirePostWithCsrf();

$errors = [];
$pseudo = field($_POST, 'pseudo');
$email = field($_POST, 'email');
$password1 = is_string($_POST['password1'] ?? null) ? $_POST['password1'] : '';
$password2 = is_string($_POST['password2'] ?? null) ? $_POST['password2'] : '';

$key = rateKey();
if (tooManyAttempts($pdo, 'signup', $key, 5, 60)) {
    showJson(['errors' => ['pseudo' => 'Trop d\'inscriptions depuis votre adresse, réessayez plus tard.'], 'success' => false], 429);
}

// pseudo: 3-50 characters, unique
$errors = checkField($errors, $pseudo, 'pseudo', 3, 50);
if (empty($errors['pseudo'])) {
    $query = $pdo->prepare('SELECT id FROM ort_users WHERE pseudo = :pseudo');
    $query->execute([':pseudo' => $pseudo]);
    if ($query->fetch()) {
        $errors['pseudo'] = 'Ce pseudo existe déjà';
    }
}

// e-mail: valid, unique
$errors = checkEmail($errors, $email, 'email');
if (empty($errors['email'])) {
    $query = $pdo->prepare('SELECT id FROM ort_users WHERE email = :email');
    $query->execute([':email' => $email]);
    if ($query->fetch()) {
        $errors['email'] = 'Cet email existe déjà';
    }
}

// password: 8-200 characters, both identical
if ($password1 === '' || $password2 === '') {
    $errors['password'] = 'Veuillez renseigner vos mots de passe';
} elseif ($password1 !== $password2) {
    $errors['password2'] = 'Veuillez renseigner des mots de passe identiques';
} elseif (mb_strlen($password1) < 8) {
    $errors['password'] = 'Min 8 caractères';
} elseif (mb_strlen($password1) > 200) {
    $errors['password'] = 'Max 200 caractères';
}

if ($errors) {
    showJson(['errors' => $errors, 'success' => false]);
}

recordAttempt($pdo, 'signup', $key);
$query = $pdo->prepare("INSERT INTO ort_users (pseudo, email, password, created_at, role) VALUES (:pseudo, :email, :password, NOW(), 'abonne')");
$query->execute([
    ':pseudo'   => $pseudo,
    ':email'    => $email,
    ':password' => password_hash($password1, PASSWORD_DEFAULT),
]);

loginUser(['id' => $pdo->lastInsertId(), 'pseudo' => $pseudo, 'role' => 'abonne']);
showJson(['errors' => [], 'success' => true]);
