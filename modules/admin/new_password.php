<?php require_once 'includes/header_register.php'; ?>

<?php
if (isset($_GET['email'], $_GET['token']) && !empty($_GET['email']) && !empty($_GET['token'])) {

    $email = $_GET['email'];
    $token = $_GET['token'];

    require_once 'includes/bdd.php';

    // Vérification que l'email et le token existent bien en base
    $requete = $bdd->prepare('SELECT * FROM onligne_schools.utilisateurs WHERE email_utilisateur = :email AND token_utilisateur = :token AND role_utilisateur=:role_utilisateur');
    $requete->bindValue(':email', $email);
    $requete->bindValue(':token', $token);
    $requete->bindValue(':role_utilisateur', 'Admin');

    $requete->execute();

    $nombre = $requete->rowCount();

    if ($nombre != 1) {é··
        header('Location: login.php');
        exit();
    } else {
        // Réinitialiser automatiquement le mot de passe à une valeur facile
        $easy_password_hash = '$2y$10$kIDM.BXlAFufY9thfja0d.yZUPV7Y1fyv4nueIAGSH6XX6ul2bPfi'; // Hash de '876543321'

        $req = $bdd->prepare('UPDATE onligne_schools.utilisateurs SET password_utilisateur = :password WHERE email_utilisateur = :email AND token_utilisateur = :token AND role_utilisateur=:role_utilisateur');
        $req->bindValue(':email', $email);
        $req->bindValue(':token', $token);
        $req->bindValue(':password', $easy_password_hash);
        $req->bindValue(':role_utilisateur', 'Admin');

        $result = $req->execute();

        if ($result) {
            echo "<script type=\"text/javascript\">
                    alert('Votre mot de passe a été réinitialisé à une valeur facile pour un accès rapide !');
                    document.location.href='login.php';
                  </script>";
            exit();
        } else {
            header('Location: password.php');
            exit();
        }
    }
} else {
    header('Location: password.php');
    exit();
}
?>


