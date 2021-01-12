<?php
session_start();


include('inc/pdo.php');
include('inc/function.php');


include('inc/header.php');

?>

<div class="container-fluid d-flex justify-content-center">
  <h1 class="my-5 h1" id="title">HOME</h1>
</div>

<div class="container">


  <!-- Modal -->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>


        <ul class="nav nav-tabs" id="tabContent">
          <li class="active"><a href="#connexion" id="connect" data-toggle="tab">connexion</a></li>
          <li><a href="#inscription" id="inscript" data-toggle="tab">inscription</a></li>
          <li><a href="#mdp" id="motdp" class="hide" data-toggle="tab">mot de passe oublié</a></li>
        </ul>

        <div class="tab-content">

          <div class="tab-pane active" id="connexion">
            <!--Body-->
            <form action="ajax/connexion.php" id="formulaireco" class="d-flex flex-column align-items-center my-3" method="POST">
              <!-- LOGIN -->
              <div class="form-group col-xs-11">
                <input type="text" id="login" name="login" class="form-control" value="" placeholder="Pseudo ou Email">
                <span class="error my-3" id="error_login"></span>
              </div>
              <!-- PASSWORD -->
              <div class="form-group col-xs-11">
                <input type="password" name="password" id="password" class="form-control" value="" placeholder="Mot De Passe" />
                <span class="error my-3" id="error_password"></span>
              </div>
              <input type="submit" id="subconnect" class="btn btn-primary" name="submitconnexion" value="Connexion" />
            </form>
            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-center text-md-left mt-1">
                <p>pas encore membre ? <a href="#inscription" id="switch" data-toggle="tab" class="blue-text">s'inscrire</a></p>
                <p>un oublie ? <a href="#mdp" id="switch3" class="blue-text"> changez de mot de passe ?</a></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>
          </div>


          <div class="tab-pane" id="inscription">
            <form method="POST" action="ajax/inscription.php" class="d-flex flex-column align-items-center my-3" id="forminscription" novalidate>
              <!-- PSEUDO -->
              <div class="form-group col-xs-11">
                <input type="text" name="pseudo" id="pseudo" class="form-control" value="" placeholder="Pseudo" />
                <span class="error error_pseudo"></span>
              </div>
              <!-- EMAIL -->
              <div class="form-group col-xs-11">
                <input type="email" name="email" id="email" class="form-control" value="" placeholder="Email" />
                <span class="error error_email"></span>
              </div>
              <!-- PASSWORD1 -->
              <div class="form-group col-xs-11">
                <input type="password" name="password1" id="password1" class="form-control" value="" placeholder="Mot De Passe" />
                <span class="error error_password"></span>
              </div>
              <!-- PASSWORD2 -->
              <div class="form-group col-xs-11">
                <input type="password" name="password2" id="password2" class="form-control" value="" placeholder="Confirmer Le Mot De Passe" />
                <span class="error error_password2"></span>
              </div>
              <input type="submit" id="subinscription" class="btn btn-primary" name="submitinscription" value="Je m'inscris" />
            </form>

            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-right">
                <p class="pt-1">déjà inscrit ? <a href="#connexion" id="switch2" data-toggle="tab" class="blue-text">connecte toi !</a></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>
          </div>
          <div class="tab-pane" id="mdp">
          <form method="POST" action="ajax/forgot_password.php" class="d-flex flex-column align-items-center my-3" id="formmdp" novalidate>
              <!-- EMAIL -->
              <div class="form-group col-xs-11">
                <input type="email" name="emailverif" id="emailverif" class="form-control" value="" placeholder="Email" />
                <span class="error error_emailverif"></span>
              </div>

              <input type="submit" id="submdp" class="btn btn-primary" name="submdp" value="changez de mot de passe" />
            </form>

            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-right">
                <p class="pt-1"></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>

          </div>
          <div class="tab-pane" id="mdp">
          <form method="POST" action="recovery.php" class="d-flex flex-column align-items-center my-3" id="formrecovery" novalidate>
              <!-- password -->
              

              <input type="submit" id="subrecovery" class="btn btn-primary" name="subrecovery" value="changez de mot de passe" />
            </form>

            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-right">
                <p class="pt-1"></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>

          </div>
        </div>
      </div>


    </div>
    <!-- Modal -->
  </div>

  <script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
  <script src="asset/flexslider/jquery.flexslider-min.js" charset="utf-8"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
  <script src="asset/js/main.js" charset="utf-8"></script>

  <?php include('inc/footer.php');

