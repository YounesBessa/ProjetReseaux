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
        <li class="active"><a href="#connexion" data-toggle="tab">connexion</a></li>
        <li><a href="#inscription" data-toggle="tab">inscription</a></li>
</ul>
  
      <div class="tab-content">
        
        <div class="tab-pane active" id="connexion">
         <!--Body-->
         <form action="ajax/connexion.php" id="formulaireco"  class="d-flex flex-column align-items-center my-3" method="POST">
                <!-- LOGIN -->
                <div class="form-group">
                <input type="text" id="login" name="login" class="form-control" value="" placeholder="Pseudo ou Email">
                <span class="error" id="error_login"></span>
                </div>
                <!-- PASSWORD -->
                <div class="form-group">
                <input type="password" name="password" id="password" class="form-control" value="" placeholder="Mot De Passe"/>
                <span class="error" id="error_password"></span>
                </div>
                <input type="submit" id="subconnect" class="btn btn-primary" name="submitconnexion" value="Connexion" />
            </form>
            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-center text-md-right mt-1">
                <p>pas encore membre ? <a href="#inscription" data-toggle="tab" class="blue-text">s'inscrire</a></p>
                <p>un oublie ? <a href="#" class="blue-text">mot de passe ?</a></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>
        </div> 


        <div class="tab-pane" id="inscription">
        <form method="POST" action="ajax/inscription.php" class="d-flex flex-column align-items-center my-3" id="forminscription" novalidate>
                <!-- PSEUDO -->
                <div class="form-group">
                <input type="text" name="pseudo" id="pseudo" class="form-control" value="<?php if(!empty($_POST['pseudo'])) { echo $_POST['pseudo']; } ?>" placeholder="Pseudo" />
                <span class="error"><?php if(!empty($errors['pseudo'])) { echo $errors['pseudo']; } ?></span>
                </div>
                <!-- EMAIL -->
                <div class="form-group">
                <input type="email" name="email" id="email" class="form-control" value="<?php if(!empty($_POST['email'])) { echo $_POST['email']; } ?>" placeholder="Email" />
                <span class="error"><?php if(!empty($errors['email'])) { echo $errors['email']; } ?></span>
                </div>
                <!-- PASSWORD1 -->
                <div class="form-group">
                <input type="password" name="password1" id="password1" class="form-control" value="" placeholder="Mot De Passe"/>
                <span class="error"><?php if(!empty($errors['password'])) { echo $errors['password']; } ?></span>
                </div>
                <!-- PASSWORD2 -->
                <div class="form-group">
                <input type="password" name="password2" id="password2" class="form-control" value="" placeholder="Confirmer Le Mot De Passe"/>
                <span class="error"><?php if(!empty($errors['password2'])) { echo $errors['password2']; } ?></span>
                </div>
                <input type="submit" id="subinscription" class="btn btn-primary" name="submitinscription" value="Je m'inscris" />
            </form>

            <!--Footer-->
            <div class="modal-footer">
              <div class="options text-right">
                <p class="pt-1">déjà inscrit ? <a href="#connexion" data-toggle="tab" class="blue-text">connecte toi !</a></p>
              </div>
              <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Fermer</button>
            </div>
       </div> 
</div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>
<script src="asset/flexslider/jquery.flexslider-min.js" charset="utf-8"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
<script src="asset/js/main.js" charset="utf-8"></script>

<?php include('inc/footer.php');
