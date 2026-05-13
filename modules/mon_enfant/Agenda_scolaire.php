<?php require_once 'includes/header_membre.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/Agenda_scolaire.css">
    <title>mon enfant</title>
</head>
<body>
    <main>
        <section class="gauche">
            <div class="top">
                <img src="./images/fond_et_illustraction/illustration/Logo.png" alt="logo">
            </div>
            <div class="center">
                <div class="balise">
                    <a href="mon_enfants.php">
                        <img src="./images/Personnages/monenfant/icon/utilisateur.png" alt="">
                        <p>Mon enfant</p>
                    </a>
                </div>
                <div class="balise">
                    <a href="Résultat_&_Bulletin.php">
                        <img src="./images/Personnages/monenfant/icon/notes.png" alt="">
                        <p>Résultat & Bulletin</p>
                     </a>
                </div>
                <div class="balise">
                    <a href="Emploi_du_Temps.php">
                        <img src="./images/Personnages/monenfant/icon/calendrier.png" alt="">
                        <p>Emploi du Temps</p>
                    </a>
                </div>
                <div class="balise">
                    <a href="Documents_officiels.php">
                        <img src="./images/Personnages/monenfant/icon/collection.png" alt="">
                        <p>Documents officiels</p>
                    </a>
                </div>
                <div class="balise">
                    <a href="Messagerie.php">
                        <img src="./images/Personnages/monenfant/icon/utilisateur.png" alt="">
                        <p>Messagerie</p>
                    </a>
                </div>
                <div class="balise un">
                    <a href="Agenda_scolaire.php">
                        <img src="./images/Personnages/monenfant/icon/agenda.png" alt="">
                        <p>Agenda scolaire</p>
                    </a>
                </div>
                <div class="balise">
                    <a href="Paiements_&_factures.php">
                        <img src="./images/Personnages/monenfant/icon/billets-dargent.png" alt="">
                        <p>Paiements & factures</p>
                    </a>
                </div>
                <div class="balise">
                    <a href="virtualisation.php">
                        <img src="./images/Personnages/monenfant/icon/vr-glasses.png" alt="">
                        <p>Virtualisation</p>
                    </a>
                </div>
            </div>
            <div class="bottom">
                <div class="resaux">
                    <a href="www.facebook.com"><img src="./images/Personnages/monenfant/icon/facebook.png" alt="facebook"></a>
                    <a href="www.linkedin.com"><img src="./images/Personnages/monenfant/icon/logo-linkedin.png" alt="facebook"></a>
                    <a href="www.youtube.com"><img src="./images/Personnages/monenfant/icon/youtube.png" alt="facebook"></a>
                    <a href="www.instagram.com"><img src="./images/Personnages/monenfant/icon/instagram.png" alt="facebook"></a>
                </div>
            </div>

        </section>
        <section class="centre">
            <?php require_once 'includes/topbar.php' ?>

            <div class="centre">
                <section class="agenda-container">
                    <h2>🗓️ Agenda scolaire</h2>
                
                    <div class="event">
                      <h4>Examen de Mathématiques <span class="badge badge-examen">Examen</span></h4>
                      <p>10 mai 2025 | 08:00</p>
                      <p>Chapitres 3 à 5 - Salle B2</p>
                    </div>
                
                    <div class="event">
                      <h4>Réunion des Parents <span class="badge badge-reunion">Réunion</span></h4>
                      <p>14 mai 2025 | 16:30</p>
                      <p>Amphithéâtre principal</p>
                    </div>
                
                    <div class="event">
                      <h4>Sortie pédagogique <span class="badge badge-sortie">Sortie</span></h4>
                      <p>1er juin 2025 | 07:00</p>
                      <p>Visite du Musée national</p>
                    </div>
                
                  </section>
                
            </div>
        </section>
    </main>
</body>
</html>
