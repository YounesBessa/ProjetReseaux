<?php
/**
 * Page layout (bottom): contact form, agency address, scripts. $pageScripts: extra <script> tags.
 */
$contactError = fn (string $key) => !empty($contactErrors[$key]) ? '<span class="error">' . e($contactErrors[$key]) . '</span>' : '';
?>
  <footer id="contact">
    <div class="divform">
      <form class="formulaire" action="" method="post" novalidate>
        <?= csrfField() ?>
        <div class="flexform">
          <div class="form_text form_general">
            <label class="visually-hidden" for="nom">Nom</label>
            <input placeholder="Votre nom" id="nom" type="text" name="nom" maxlength="150" value="<?= e($contactValues['nom']) ?>">
            <?= $contactError('nom') ?>
          </div>
          <div class="form_text form_general">
            <label class="visually-hidden" for="prenom">Prénom</label>
            <input placeholder="Votre prénom" id="prenom" type="text" name="prenom" maxlength="120" value="<?= e($contactValues['prenom']) ?>">
            <?= $contactError('prenom') ?>
          </div>
        </div>
        <div class="form_text form_general">
          <label class="visually-hidden" for="contact-email">E-mail</label>
          <input placeholder="Votre e-mail" id="contact-email" type="email" name="email" maxlength="160" value="<?= e($contactValues['email']) ?>">
          <?= $contactError('email') ?>
        </div>
        <div class="form_message form_general">
          <label class="visually-hidden" for="message">Message</label>
          <textarea placeholder="Votre message" id="message" name="message" maxlength="2000"><?= e($contactValues['message']) ?></textarea>
          <?= $contactError('message') ?>
        </div>
        <div class="form_submit form_general">
          <input type="submit" name="contact_submitted" value="Envoyer">
          <?= $contactError('submitted') ?>
          <?php if ($contactSent) { ?><span class="succes" role="status">Message enregistré, merci !</span><?php } ?>
        </div>
      </form>
    </div>
    <div class="divform agency">
      <p>Notre Agence de Sydney<br><br>26 Lavender St, Sydney Nord<br><br>Ouvert 7j/7 de 09h à 13h et de 14h à 20h<br><br>+61 49 78 21 33<br><br>contact@ort.com</p>
    </div>
    <div class="divform agency-photo">
      <img src="assets/img/sydney.jpg" alt="Rue de Sydney près de notre agence" width="200" height="200" loading="lazy">
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  <?= $pageScripts ?? '' ?>
  <script src="assets/js/main.js"></script>
</body>

</html>
