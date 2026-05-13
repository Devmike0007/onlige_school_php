<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/barre.css">
</head>
<div class="top">
    <p>Bienvenue, <?php echo $_SESSION['username'] ?></p>
    <a class="btn btn-primary" href="logout.php">Se deconnecter</a>
    <a class="btn btn-primary" href="http://localhost/Scolaris/membre/profil.php">Profil</a>
</div>
