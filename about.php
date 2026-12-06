<?php
require __DIR__ . '/inc/init.php';

$title = 'A propos - OnRunTime';
include __DIR__ . '/inc/header.php'; ?>

        <main class="content">
            <h1 class="aboutus">A propos de nous</h1>
            <div class="partie1">
                <h2 class="aboutenterprise">Notre entreprise...</h2>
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
                </div>
                <p class="textabout">La société OnRunTime, fondée en 2000, est spécialisée en analyse réseau. Nos clients font confiance à notre expertise en matière d'architecture et de sécurité réseau depuis plusieurs années et font appel à nous pour les aider à protéger leur entreprise contre toutes les menaces auxquelles ils peuvent être exposés.</p>
            </div>
            <div class="clear"></div>
            <div class="partie2">
                <h2 class="teamTitle">Notre équipe est à votre écoute...</h2>
                <div class="groupeslider">
                    <div class="loremwrap">
                        <p class="loremslider">"Notre équipe est composée de personnes compétentes et talentueuses. Nous sommes là pour vous, nous mettons notre expertise et notre savoir-faire à votre disposition. Pour nous le client est roi, votre satisfaction est donc notre priorité, nous feront donc tout notre possible pour satisfaire vos exigences. <br> Nous encourageons nos clients à parler de nous à leur connaissance, le travail est toujours bien fait et dans les temps."</p>
                    </div>
                    <div class="carouselwrap">
                        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Sahel Julienne"></button>
                                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Kristen Jamet"></button>
                                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Younès Bessa"></button>
                                <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="3" aria-label="Maxime Kock Bouabid"></button>
                            </div>
                            <div class="team">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="assets/img/sahel.jpg" class="d-block w-100" alt="Sahel Julienne">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Sahel JULIENNE</h5>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/Kristen.jpg" class="d-block w-100" alt="Kristen Jamet">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Kristen JAMET</h5>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/younes.jpg" class="d-block w-100" alt="Younès Bessa">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Younès BESSA</h5>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/maxime.jpg" class="d-block w-100" alt="Maxime Kock Bouabid">
                                        <div class="carousel-caption d-none d-md-block">
                                            <h5>Maxime KOCK BOUABID</h5>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Précédent</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Suivant</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clear"></div>
            <div class="partie3">
                <h2 class="servers-title">Nos serveurs</h2>
                <p>Nous sommes présents dans différents pays du globe :</p>
                <div class="list">
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/melbourne.png" alt="Melbourne">
                        </div>
                        <span class="city">Melbourne</span>
                        <p>Australie</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/los_angeles.png" alt="Los Angeles">
                        </div>
                        <span class="city">Los Angeles</span>
                        <p>Etats-Unis</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/guadalajara.png" alt="Guadalajara">
                        </div>
                        <span class="city">Guadalajara</span>
                        <p>Mexique</p>
                    </div>
                    <div class="localisation">
                        <div class="img_box">
                            <img class="img_locaux reverse" src="assets/img/remote.png" alt="Carte de l'Australie">
                        </div>
                        <span class="city">Remote Work</span>
                        <p>Partout depuis l'Australie</p>
                    </div>
                </div>
            </div>
        </main>

<?php include('inc/footer.php');