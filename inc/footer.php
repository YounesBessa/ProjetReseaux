<footer>
        	<div class="divform">
        		<form class="formulaire" action="" method="post">

				<div class="flexform">
        			<div class="form_text form_general">
        				<input placeholder="Votre nom" id="nom" type="text" name="nom" value="<?php if (!empty($_POST['nom'])) {echo $_POST['nom'];} ?>">
        				<span class="error"><?php if (!empty($errors['nom'])) {echo $errors['nom'];} ?></span>
        			</div>

        			<div class="form_text form_general">
        				<input placeholder="Votre prénom" id="prenom" type="text" name="prenom" value="<?php if (!empty($_POST['prenom'])) {echo $_POST['prenom'];} ?>">
        				<span class="error"><?php if (!empty($errors['prenom'])) {echo $errors['prenom'];} ?></span>
					</div>

				</div>

        			<div class="form_text form_general">
        				<input placeholder="Votre e-mail" id="email" type="text" name="email" value="<?php if (!empty($_POST['email'])) {echo $_POST['email'];} ?>">
						<span class="error"><?php if (!empty($errors['email'])) {echo $errors['email'];} ?></span>					
        			</div>

        			<div class="form_message form_general">
        				<textarea placeholder="Votre message" id="message" name="message"><?php if (!empty($_POST['message'])) {echo $_POST['message'];} ?></textarea>
        				<span class="error"><?php if (!empty($errors['message'])) {echo $errors['message'];} ?></span>
        			</div>

        			<div class="form_submit form_general">
        				<input type="submit" name="submitted" value="Envoyer">
        				<span class="succes"><?php if (!empty($errors['submitted'])) {echo $errors['submitted'];} ?></span>
        			</div>

        		</form>
        	</div>
        	<div class="divform">
        		<p>Notre Agence de Sydney<br><br>26 Lavender St, Sydney Nord<br><br>Ouvert 7j/7 de 09h à 13h et de 14h à 20h<br><br>+61 49 78 21 33<br><br>contact@ort.com</p>
        	</div>
			<div class="divform">
				<img src="assets/img/sydney.jpg" />
			</div>
        	


        	<!-- script -->
        	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
        	<script src="https://code.jquery.com/jquery-3.8.0.min.js" integrity="sha384-y+mmtWM/UTOfSHNDviSCB4KK3sjOB+d26CdhTfXdfo+iil53SyrMmplvPuHHGfaD" crossorigin="anonymous"></script>
        	<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>
        	<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js" integrity="sha384-zNy6FEbO50N+Cg5wap8IKA4M/ZnLJgzc6w2NqACZaK0u0FXfOWRRJOnQtpZun8ha" crossorigin="anonymous"></script>
        	<script src="assets/js/main.js"></script>
        </footer>
        </body>

        </html>