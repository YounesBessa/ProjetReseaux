<?php
require __DIR__ . '/inc/init.php';

$title = 'OnRunTime - Analyse réseau';
include __DIR__ . '/inc/header.php'; ?>

<main class="content">
  <div class="Homepage">
    <div class="titre">
      <img id="gauche" src="assets/img/moustacheGauche.png" alt="">
      <h1>OnRunTime</h1>
      <img id="droite" src="assets/img/moustacheDroite.png" alt="">
    </div>
    <p class="soustitre">Analyse Réseau</p>
    <p class="bienvenue">L'analyse de l'usage réseau en entreprise est devenue essentielle dans un contexte où les sollicitations se multiplient. Aujourd'hui, une infrastructure réseau doit supporter le recours à tout un champ applicatif tel que les outils collaboratifs, les applications voix, vidéo ou encore métier. Dans ce contexte, l'analyse de l'usage réseau en entreprise permet de collecter des données claires et immédiates. Les outils mettent en avant les applications ou utilisateurs les plus consommateurs de bande passante. Il devient alors possible d'optimiser les performances réseau et de trouver des solutions pour l'expérience utilisateur.</p>
    <div class="cta">
      <?php if (isLogged()) { ?>
        <a href="dashboard.php" class="login">Voir mon dashboard</a>
      <?php } else { ?>
        <button type="button" class="login" data-bs-toggle="modal" data-bs-target="#myModal">Accéder au dashboard</button>
      <?php } ?>
    </div>
  </div>
</main>

<?php include __DIR__ . '/inc/footer.php';
