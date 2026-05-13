<?php require_once 'includes/header_membre.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/emploie_du_temps.css">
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
                <div class="balise un">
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
                <div class="balise">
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
                        <img src="./images/Personnages/monenfant/icon/billets-dargent.png" alt="">
                        <p>Paiements & factures</p>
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
            <div class="centrer">
                <section class="edt-container">
                    <h2>📅 Emploi du Temps - 5e Scientifique</h2>
                  
                    <table class="edt-table">
                      <thead>
                        <tr>
                          <th>Heure</th>
                          <th>Lundi</th>
                          <th>Mardi</th>
                          <th>Mercredi</th>
                          <th>Jeudi</th>
                          <th>Vendredi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>08h00 - 09h00</td>
                          <td>Maths</td>
                          <td>Physique</td>
                          <td>Anglais</td>
                          <td>Maths</td>
                          <td>Histoire</td>
                        </tr>
                        <tr>
                          <td>09h00 - 10h00</td>
                          <td>Français</td>
                          <td>Biologie</td>
                          <td>Informatique</td>
                          <td>Chimie</td>
                          <td>Géographie</td>
                        </tr>
                        <tr>
                          <td>10h00 - 10h15</td>
                          <td colspan="5" class="pause">Pause</td>
                        </tr>
                        <tr>
                          <td>10h15 - 11h15</td>
                          <td>Physique</td>
                          <td>Français</td>
                          <td>Religion</td>
                          <td>Anglais</td>
                          <td>EPS</td>
                        </tr>
                        <tr>
                          <td>11h15 - 12h30</td>
                          <td>Chimie</td>
                          <td>Histoire</td>
                          <td>Biologie</td>
                          <td>Informatique</td>
                          <td>Français</td>
                        </tr>
                      </tbody>
                    </table>
                  </section>
            </div>
        </section>
    </main>
</body>
</html>
