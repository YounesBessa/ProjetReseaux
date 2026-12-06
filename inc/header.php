<?php
/**
 * Page layout (top). Expects inc/init.php to be loaded; optional $title.
 */
require __DIR__ . '/contact.php';

$title = $title ?? 'OnRunTime - Analyse réseau';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$navClass = fn (string $page) => 'btnnav' . ($currentPage === $page ? ' active' : '');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title><?= e($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <header>
    <nav class="navigation" aria-label="Navigation principale">
      <div class="flexnav">
        <ul class="redir">
          <li><a class="<?= $navClass('index.php') ?>" href="index.php">Accueil</a></li>
          <li><a class="<?= $navClass('about.php') ?>" href="about.php">A propos</a></li>
        </ul>
        <a href="index.php" class="logo-link"><img class="logo reverse" src="assets/img/logo3.png" alt="OnRunTime"></a>
        <ul class="getin">
          <?php if (isLogged()) { ?>
            <li><a href="dashboard.php" class="<?= $navClass('dashboard.php') ?>">Mon dashboard</a></li>
            <li>
              <form action="logout.php" method="post" class="m-0">
                <?= csrfField() ?>
                <button type="submit" class="login" id="subdisconnect">Déconnexion</button>
              </form>
            </li>
          <?php } else { ?>
            <li><button type="button" id="btnNav" class="login" data-bs-toggle="modal" data-bs-target="#myModal">Connexion / Inscription</button></li>
          <?php } ?>
        </ul>
      </div>
    </nav>

    <?php if (!isLogged()) { ?>
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content auth-modal">
          <div class="modal-header">
            <h2 class="modal-title" id="myModalLabel">Espace client</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>

          <ul class="nav nav-tabs px-3 pt-2" id="tabContent" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="connect" data-bs-toggle="tab" data-bs-target="#connexion" type="button" role="tab" aria-controls="connexion" aria-selected="true">Connexion</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="inscript" data-bs-toggle="tab" data-bs-target="#inscription" type="button" role="tab" aria-controls="inscription" aria-selected="false">Inscription</button>
            </li>
            <li class="nav-item d-none" role="presentation">
              <button class="nav-link" id="motdp" data-bs-toggle="tab" data-bs-target="#mdp" type="button" role="tab" aria-controls="mdp" aria-selected="false">Mot de passe oublié</button>
            </li>
          </ul>

          <div class="tab-content">
            <div class="tab-pane fade show active" id="connexion" role="tabpanel" aria-labelledby="connect">
              <form action="ajax/connexion.php" id="formulaireco" class="ajax-form" method="post" novalidate>
                <?= csrfField() ?>
                <?php if ($config['demo']) { ?>
                  <p class="demo-hint">Compte de démo : <strong>demo@example.com</strong> / <strong>demo-password</strong></p>
                <?php } ?>
                <div class="mb-3">
                  <label class="visually-hidden" for="login">Pseudo ou e-mail</label>
                  <input type="text" id="login" name="login" class="form-control" placeholder="Pseudo ou E-mail" autocomplete="username" required>
                </div>
                <div class="mb-3">
                  <label class="visually-hidden" for="password">Mot de passe</label>
                  <input type="password" name="password" id="password" class="form-control" placeholder="Mot de passe" autocomplete="current-password" required>
                </div>
                <p class="error" data-error="login" role="alert"></p>
                <button type="submit" id="subconnect" class="btn btn-primary">Connexion</button>
              </form>
              <div class="modal-footer">
                <a href="#mdp" id="switch3" class="me-auto">Mot de passe oublié ?</a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
              </div>
            </div>

            <div class="tab-pane fade" id="inscription" role="tabpanel" aria-labelledby="inscript">
              <form method="post" action="ajax/inscription.php" class="ajax-form" id="forminscription" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                  <label class="visually-hidden" for="pseudo">Pseudo</label>
                  <input type="text" name="pseudo" id="pseudo" class="form-control" placeholder="Pseudo" autocomplete="nickname" maxlength="50" required>
                  <p class="error" data-error="pseudo"></p>
                </div>
                <div class="mb-3">
                  <label class="visually-hidden" for="signup-email">Email</label>
                  <input type="email" name="email" id="signup-email" class="form-control" placeholder="Email" autocomplete="email" maxlength="160" required>
                  <p class="error" data-error="email"></p>
                </div>
                <div class="mb-3">
                  <label class="visually-hidden" for="password1">Mot de passe</label>
                  <input type="password" name="password1" id="password1" class="form-control" placeholder="Mot de passe (8 caractères min.)" autocomplete="new-password" required>
                  <p class="error" data-error="password"></p>
                </div>
                <div class="mb-3">
                  <label class="visually-hidden" for="password2">Confirmer le mot de passe</label>
                  <input type="password" name="password2" id="password2" class="form-control" placeholder="Confirmer le mot de passe" autocomplete="new-password" required>
                  <p class="error" data-error="password2"></p>
                </div>
                <p class="error" data-error="global" role="alert"></p>
                <button type="submit" id="subinscription" class="btn btn-primary">Je m'inscris</button>
              </form>
              <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
              </div>
            </div>

            <div class="tab-pane fade" id="mdp" role="tabpanel" aria-labelledby="motdp">
              <form method="post" action="ajax/forgot_password.php" class="ajax-form" id="formmdp" novalidate>
                <?= csrfField() ?>
                <p class="form-intro">Entrez l'adresse de votre compte : nous vous enverrons un lien (valable <?= (int) $config['reset_token_ttl'] ?> minutes) pour choisir un nouveau mot de passe.</p>
                <div class="mb-3">
                  <label class="visually-hidden" for="emailverif">Email</label>
                  <input type="email" name="emailverif" id="emailverif" class="form-control" placeholder="Email" autocomplete="email" required>
                </div>
                <p class="error" data-error="email" role="alert"></p>
                <p class="success" data-success></p>
                <button type="submit" id="submdp" class="btn btn-primary">Recevoir le lien</button>
              </form>
              <div class="modal-footer">
                <a href="#connexion" class="me-auto" data-tab="connect">Retour à la connexion</a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>
  </header>
