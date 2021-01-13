<?php
session_start();

require('inc/pdo.php');
require('inc/function.php');


include('inc/header.php'); ?>

        <div class="clear"></div>
        <div class="content">
            <h1 class="aboutus">A propos de nous</h1>
            <div class="partie1">
                <h1 class="aboutenterprise">Notre entreprise...</h1>
                <p class="nindotitle">Nos trois mots d'ordre :</p>
                <div class="captions">
                    <div class="nindo">
                        <div class="icons">
                            <img class="reverse" src="assets/img/clock.png" alt="">  
                        </div>
                        <h4>Rapidité</h4>
                    </div>
                    <div class="nindo">
                        <div class="icons">
                            <img class="reverse" src="assets/img/lock.png" alt="">
                        </div>
                        <h4>Sécurité</h4>
                    </div>
                    <div class="nindo">
                        <div class="icons">
                            <img class="reverse" src="assets/img/zen.png" alt="">
                        </div>
                        <h4>Sérénité</h4>
                    </div>
                    <div class="nindo">

                    </div>
                </div>
                <p class="textabout">La société OnRunTime, fondée en 2000, est spécialisée en analyse réseau. Nos clients font confiance à notre expertise en matière d'architecture et de sécurité réseau depuis plus de 20 ans et font appel à nous pour les aider à protéger leur entreprise contre toutes les menaces auxquelles ils peuvent être exposés.</p>
            </div>
            <div class="clear"></div>
            <div class="partie2">
                <h1 class="teamTitle">Notre équipe est à votre écoute...</h1>
                <div class="groupeslider">
                    <div class="loremwrap">
                        <p class="loremslider">"Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."</p>
                    </div>
                    <div class="carouselwrap">
                        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
                            <ol class="carousel-indicators">
                                <li data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></li>
                                <li data-bs-target="#myCarousel" data-bs-slide-to="1"></li>
                                <li data-bs-target="#myCarousel" data-bs-slide-to="2"></li>
                                <li data-bs-target="#myCarousel" data-bs-slide-to="3"></li>
                            </ol>
                            <div class="team">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="assets/img/sahel.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Sahel</h5>
                                            <p>"Tout vient à point à qui sait attendre"</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/Kristen.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Kristen</h5>
                                            <p>"Pierre qui roule n'amasse pas mousse"</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/younes.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Younès</h5>
                                            <p>"Salut à toi jeune entrepreneur"</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/maxime.jpg" class="d-block w-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Maxime</h5>
                                            <p>"Je crois que la question elle est vite répondue"</p>
                                        </div>
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#myCarousel" role="button" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#myCarousel" role="button" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clear"></div>
            <div class="partie3">
                <h1>Nos serveurs</h1>
                <p>Vous nous retrouverai dans dans les endroits clé du globe.</p>
                <div class="list">
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/melbourne.png" alt="melbourne">
                        </div>
                        <span class="city">Melbourne</span>
                        <p>Australie</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/los_angeles.png" alt="melbourne">
                        </div>
                        <span class="city">Los_Angeles</span>
                        <p>Etat_Unis</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/guadalajara.png" alt="melbourne">
                        </div>
                        <span class="city">Guadalajara</span>
                        <p>Mexique</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/remote.png" alt="melbourne">
                        </div>
                        <span class="city">Remote Work</span>
                        <p>Partout depuis l'Australie</p>
                    </div>
                </div>
            </div>
            <div class="clear"></div>
        </div>
        
<?php include('inc/footer.php');