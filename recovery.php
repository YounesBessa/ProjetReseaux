<?php
// Password reset page, opened from the recovery e-mail (recovery.php?email=...&token=...).
// The token is single-use and expires (see createResetToken() in inc/function.php).
require __DIR__ . '/inc/init.php';

$email = field($_GET, 'email');
$token = field($_GET, 'token');
$user = findUserByResetToken($pdo, $email, $token);
$errors = [];
$done = false;

if ($user && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subrecovery'])) {
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $passwordConfirm = is_string($_POST['password-confirm'] ?? null) ? $_POST['password-confirm'] : '';

    if (!csrfValid()) {
        $errors['password'] = 'Session expirée, merci de renvoyer le formulaire.';
    } else {
        $errors = checkField($errors, $password, 'password', 8, 200);
        if ($password !== $passwordConfirm) {
            $errors['password-confirm'] = 'Les mots de passe ne sont pas identiques';
        }
    }

    if (!$errors) {
        // New password, token consumed: the link cannot be used again.
        $pdo->prepare('UPDATE ort_users SET password = :password, reset_token_hash = NULL, reset_expires_at = NULL WHERE id = :id')
            ->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':id' => $user['id']]);
        $done = true;
    }
}

$title = 'Changement de mot de passe - OnRunTime';
include __DIR__ . '/inc/header.php';
?>

<main class="content">
  <section class="panel recovery">
    <h1 class="page-title">Nouveau mot de passe</h1>

    <?php if ($done) { ?>
      <p class="success">Votre mot de passe a été modifié. Vous pouvez maintenant vous connecter.</p>
      <p><a class="login mx-auto" href="index.php">Retour à l'accueil</a></p>
    <?php } elseif (!$user) { ?>
      <p class="error">Ce lien de récupération est invalide, a déjà été utilisé ou a expiré.</p>
      <p>Refaites une demande depuis « Mot de passe oublié ? » dans la fenêtre de connexion.</p>
    <?php } else { ?>
      <p>Compte : <strong><?= e($user['pseudo']) ?></strong></p>
      <form method="post" action="" id="formrecovery" novalidate>
        <?= csrfField() ?>
        <div class="mb-3">
          <label class="visually-hidden" for="new-password">Mot de passe</label>
          <input type="password" name="password" id="new-password" class="form-control" placeholder="Nouveau mot de passe (8 caractères min.)" autocomplete="new-password">
          <?php if (!empty($errors['password'])) { ?><p class="error"><?= e($errors['password']) ?></p><?php } ?>
        </div>
        <div class="mb-3">
          <label class="visually-hidden" for="new-password-confirm">Confirmer le mot de passe</label>
          <input type="password" name="password-confirm" id="new-password-confirm" class="form-control" placeholder="Confirmer le mot de passe" autocomplete="new-password">
          <?php if (!empty($errors['password-confirm'])) { ?><p class="error"><?= e($errors['password-confirm']) ?></p><?php } ?>
        </div>
        <button type="submit" id="subrecovery" class="btn btn-primary" name="subrecovery" value="1">Changer mon mot de passe</button>
      </form>
    <?php } ?>
  </section>
</main>

<?php include __DIR__ . '/inc/footer.php';
