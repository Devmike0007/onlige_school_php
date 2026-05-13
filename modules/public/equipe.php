<?php require_once '../../config/config.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo CSS_DIR . "css_public/equipe.css" ?>">
    <link rel="icon" type="image/png" href="<?php echo IMAGES_DIR . "fond_et_illustraction/illustration/icon/pile-de-livres.png" ?>">
    <title>equipe</title>
</head>
<body>
    <?php require_once INCLUDES_DIR . 'includes_public/header.php'; ?>
    <main>
        <section id="bannier">
            <div class="top">
                <h1>L'équipe pédagogique du <br> <span> Complexe Scolaire Ado </span></h1>
                <p>Est composée de professionnels dévoués à l'encadrement et à la formation des élèves. 
                    De la maternelle au cycle terminal, chaque enseignant joue un rôle clé dans le parcours éducatif des apprenants. 
                    L'objectif de cette présentation est de mettre en lumière les différents acteurs de l'éducation ainsi que leurs 
                    contributions spécifiques.</p>
            </div>
            <div class="bottom">
                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/Why You Need To Be The CEO Of Your Career.png" ?>" alt="prof">
            </div>
        </section>
        <section id="Les_cycles_organise">
            <div class="entete">
                <h1>Les Cycles d’Enseignement Organisés</h1>
                <p>Notre établissement propose une formation complète et structurée,
                    adaptée aux différents niveaux d’apprentissage. <br>Chaque cycle est conçu pour accompagner 
                    l’élève dans son développement intellectuel, social et personnel.</p>
            </div>
            <div class="cycles">
                    <div class="cartecycle">
                            <div class="entete">
                                <div class="phots">
                                    <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/education-a-la-maternelle.png" ?>" alt="icon" class="icon">
                                </div>
                                <div class="name">
                                    <h2>Cycle Préscolaire (Maternelle)</h2>
                                    <p>Premier -  Troisième</p>
                                </div>
                            </div>
                            <p>✅   Développement de la motricité et du langage<br>
                                ✅ Initiation à la socialisation et à la vie en communauté <br>
                                ✅ Stimulation de la curiosité et de la créativité</p>
                        </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/ecole.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Primaire – <span>L’acquisition des fondamentaux</span></h2>
                                <p>Premier - Sixième</p>
                            </div>
                        </div>
                        <p>✅ Maîtrise des bases : français, maths, sciences <br>
                            ✅ Développement de l’autonomie <br>
                            ✅ Ouverture à la culture et aux langues</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/secondaire.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Secondaire – <span>Education de Base</span></h2>
                                <p>Septième - Huitième</p>
                            </div>
                        </div>
                        <p>✅ Premier cycle : consolidation des acquis<br>
                            ✅ Deuxième cycle : spécialisation et accompagnement vers l’enseignement</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/energie.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur –  Humanitaire</h2>
                                <p>Section : Electricité General</p>
                            </div>
                        </div>
                        <p> ✅ Bases de l’électricité et des circuits<br>
                            ✅ Logique et résolution de problèmes<br>
                            ✅ Sécurité et usage des équipements</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/coupe.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur - Humanitaire</h2>
                                <p>Section : Coupe et Couture</p>
                            </div>
                        </div>
                        <p> ✅ Apprentissage des techniques de base<br>
                            ✅ Développement de la créativité et du sens esthétique<br>
                            ✅ Maîtrise des outils et de la sécurité</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/observation.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur – Humanitaire</h2>
                                <p>Section : Scientifique</p>
                            </div>
                        </div>
                        <p> ✅ Approfondissement des concepts scientifiques de base<br>
                            ✅ Développement de la méthode expérimentale <br>
                            ✅ Encouragement à la curiosité et à l’innovation</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/financier.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur –  Humanitaire</h2>
                                <p>Section : Commerciale </p>
                            </div>
                        </div>
                        <p> ✅ Maîtrise des techniques de vente <br>
                            ✅ Développement des compétences en négociation <br>
                            ✅ Analyse des besoins et gestion de la relation client</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/scientifique.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur - Humanitaire</h2>
                                <p>Section : Math  Physique</p>
                            </div>
                        </div>
                        <p> ✅ Apprentissage des concepts fondamentaux <br>
                            ✅ Développement de la logique et de l’analyse <br>
                            ✅ Résolution de problèmes et expérimentations</p>
                    </div>
                    <div class="cartecycle">
                        <div class="entete">
                            <div class="phots">
                                <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/icon/livre-ouvert.png" ?>" alt="icon" class="icon">
                            </div>
                            <div class="name">
                                <h2>Cycle Supérieur – Humanitaire</h2>
                                <p>Section : Littéraire </p>
                            </div>
                        </div>
                        <p> ✅ Analyse et compréhension des textes<br>
                            ✅ Développement de l’expression écrite et orale<br>
                            ✅ Exploration des genres et courants littéraires</p>
                    </div>
            </div>
        </section>
        <section class=" Adminstration">
            <div class="entete">
                <h1>I. Structure Administrative et Pédagogique</h1>
                <p>Nous sommes fiers de compter sur une équipe  administrative dévouée, dont l’objectif est de garantir un encadrement de qualité à tous les élèves.</p>
            </div>
            <div class="center">
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme.ADO NSHIMBA</h3>
                        <p>Directrice Générale <br>
                            Supervise la gestion globale <br>
                            et la stratégie.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>M.JEAN MUKENDI</h3>
                        <p>Directeur Adjoint <br>
                            Assiste la direction dans <br>
                            la gestion quotidienne.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme. DORCAS KABEDI</h3>
                        <p>Responsable Administratif <br>
                            Gère la logistique, le budget et <br>
                            les ressources humaines.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme. HORNELLA KAPINGA</h3>
                        <p>Responsable Pédagogique <br>
                            Coordonne les programmes et  <br>
                            le suivi pédagogique.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mr. DONA TSHIBUABUA</h3>
                        <p>Conseillère Pédagogique <br>
                            Apporte un appui technique et assure <br>
                            la formation continue des enseignants.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>M.THEOPHILLE NSHIMBA</h3>
                        <p>Promoteur / Fondateur <br>
                        Visionnaire de l'école, oriente <br>
                        la philosophie pédagogique.</p>
                    </div>
                </div>
        </section>
        <section class="Maternelle Adminstration">
            <div class="entete">
                <h1>II. Organisation Pédagogique par Cycle</h1>
                <h2>A. Enseignant de cycle maternelle </h2>
            </div>
            <div class="center">
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme. MEDA KAPINGA</h3>
                        <p> <span>Première année de maternelle</span>
                            Cours : Le développement sensoriel 
                            Description : Animations, jeux sensoriels et activités <br>
                             manuelles pour stimuler la coordination.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme.ADO NSHIMBA</h3>
                        <p><span>Deuxième année de maternelle</span> <br>
                            Cours : Développement moteur global et initiation à 
                            la communicationDescription : Exercices de motricité 
                            globale, chants et premières notions de langage.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/apropos/promo/Multi ethnic group of graduates smiling with success generated by AI _ AI-generated image.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Mme. DORCAS KABEDI</h3>
                        <p><span>Troisième  année de maternelle</span><br>
                            Cours : Préparation à l’entrée en primaire 
                            (pré-lecture, écriture)Description : Activités d’initiation
                             à la lecture et à l’écriture, préparation aux bases scolaires.</p>
                    </div>
                </div>
        </section>
        <section class="Primaire Adminstration">
            <div class="entete">
                <h2>B. Enseignement Primaire (6 à 11 ans)</h2>
                <p>Chaque niveau du primaire dispose de professeurs spécialisés pour offrir une formation progressive :</p>
            </div>
            <div class="center">
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/Corporate headshots _portrait photography.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignante : Mme. Dorcas ILUNGA</h3>
                        <p> <span>classe : Première année Primaire </span>
                            Cours : Initiation à la lecture et écriture <br>
                            Description : Méthodes ludiques pour développer l’alphabétisation.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/smiling-manager-holding-black-clipboard.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignant : M. Richard TSHIBANDA</h3>
                        <p><span>classe : Deuxième année Primaire </span> <br>
                            Cours : Français et mathématiques de base<br>Description : Consolidation des compétences de lecture et des premiers calculs.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/Portrait 🤍 __ Cooperate headshot.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignante : Mme. Nathalie KANYINDA</h3>
                        <p><span>classe : Troisième année Primaire  </span><br>
                            Cours : Français, sciences et histoire locale <br> 
                            Description : Approfondissement du français et introduction aux 
                            sciences naturelles.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/prof.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignant : M. Jean PONGO</h3>
                        <p> <span>classe : Quatrième année Primaire </span>
                            Cours : Mathématiques, géographie et sciences<br>
                            Description : Renforcement des notions mathématiques et découverte du monde.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/What Makes a Perfect Headshot _.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignante : Mme. Florence MAYELE</h3>
                        <p><span>classe : Cinquième année Primaire</span> <br>
                            Cours : Préparation à la transition (anglais, arts, informatique) <br>
                            Description : Initiation à une langue étrangère et aux arts pour développer la créativité..</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/primaire/prof3.jpg.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Enseignant : M. Daniel ILUNGA</h3>
                        <p><span>classe : Sixième année Primaire </span><br>
                            Cours : Mathématiques et introduction à la physique<br>
                            Description : Bases des sciences </p>
                    </div>
                </div>
        </section>
        <section class="Eb Adminstration">
            <div class="entete">
                <h2>C. Cycle d’orientation ( 7e et 8e )</h2>
                <p>Le cycle d'orientation est un moment clé où les élèves sont soutenus par le conseiller d'orientation, le professeur principal et le psychologue scolaire pour les guider dans leurs choix et leur épanouissement.</p>
            </div>
            <div class="center">
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/eb/conc.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>C.d'Orientation : Mme Sophie KABILA</h3>
                        <p> <span>Rôle : Accompagnement dans l'orientation scolaire et professionnelle.</span><br>
                            Description : Guide les élèves dans leurs choix d'avenir.
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/eb/prof5.jpg.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Prof. Principal : M. Jean-Michel MBOKO</h3>
                        <p><span>classe : 7e Education de base </span> <br>
                            Rôle : Mentorat et gestion de la classe. <br>
                            Description : Soutient les élèves dans leur parcours académique.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/eb/happy-young-businesswoman-posing.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Prof. Principal : Mme Isabelle TSHIMANGA</h3>
                        <p><span>classe : 8e Education de base</span><br>
                            Rôle : Mentorat et gestion de la classe. <br>
                            Description : Accompagne les élèves dans leur développement académique et personnel.</p>
                    </div>
                </div>
        </section>
        <section class="Specialisation Adminstration">
            <div class="entete">
                <h2>D. Cycle de Specialisation 1e à  4e</h2>
                <p>Après le secondaire, les élèves se spécialisent dans divers domaines. Voici quelques sections avec les enseignants et les cours correspondants :</p>
            </div>
            <div class="center">
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/ir.jpg" ?>"   alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : M. Patrick Nzuzi</h3>
                        <p> <span>Section Électricité</span><br>
                            Cours : Électricité générale, électrotechnique <br>
                            Desc. : Installations électriques, maintenance, 
                            dépannage et conception de systèmes industriels et domestiques.
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/coupe1.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : Mme Clarisse Mbombo</h3>
                        <p><span>Section Coupe et Couture</span> <br>
                            Rôle : Mentorat et gestion de la classe. <br>
                            Cours : Stylisme, modélisme, couture <br>
                            Description : Création et confection de vêtements, avec une approche pratique et artistique.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/scienc.jpg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : M. Jean-Pierre Kalonji</h3>
                        <p><span>Section Scientifique</span><br>
                            Cours : Biologie, chimie, physique, maths <br>
                            Description : Formation axée sur l’analyse scientifique et l’innovation.</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/com.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : Mme Grâce Ilunga</h3>
                        <p> <span>Section Commerciale</span><br>
                            Cours : Comptabilité, économie, gestion <br>
                            Description : Fondamentaux du commerce et de la gestion d’entreprise.
                        </p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/litter.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : Mme Nadia Kayembe</h3>
                        <p><span>Section Littéraire</span> <br>
                            Cours : Français, philo, histoire-géo, langues <br>
                            Description : Renforcement de la pensée critique et de l’expression</p>
                    </div>
                </div>
                <div class="carte">
                    <div class="cadrephoto">
                        <img src="<?php echo IMAGES_DIR . "Personnages/equipe pedagogique/prof/section/Grant Wiggins.jpeg" ?>" alt="promotion">
                    </div>
                    <div class="titreetdescription">
                        <h3>Responsable : M. Cédric Mukeba</h3>
                        <p><span>Section Math-Physique</span><br>
                            Cours : Mathématiques, physique, informatique <br> 
                            Description : Approfondissement logique et scientifique pour études techniques.</p>
                    </div>
                </div>
        </section>
    </main>
    <?php require_once '<?php echo INCLUDES_DIR . "/include_public/footer.php"; ?>'; ?>
</body>
</html>
