<?php
session_start();
require('inc/pdo.php');
require('inc/function.php');


include('inc/header.php'); ?>

    <div class="content">

    <!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&display=swap" rel="stylesheet">
    <title>OnRunTime</title>
</head>
<body>
<div class="Homepage">
  <div class="logo">
    <img src="assets/img/logo.png" class="rounded mx-auto d-block" alt="Responsive image">
  </div>
    <div class="titre">
      <img id="gauche" src="assets/img/capture1.png" class="rounded mx-auto d-block" alt="Responsive image">
      <h1>OnRunTime</h1>
      <img id="droite" src="assets/img/capture2.png" class="rounded mx-auto d-block" alt="Responsive image">
    </div>
    <div class="bouton">
      <form accept-charset="">
          <button id="btnconnect" class="btn" type="button">connexion/inscription</button>
      </form>
    </div>
        <p class="soustitre">Analyse Réseau</p>
        <h2 class="bienvenue">Bienvenue sur le site de OnRunTime</h2>
</div>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>

    </div>

<?php include('inc/footer.php');