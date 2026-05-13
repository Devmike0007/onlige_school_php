<?php
// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Configuration de l'application
define('APP_NAME', 'Système de Caisse');
define('APP_VERSION', '1.0.0');

// Configuration de la base de données (si utilisée plus tard)
define('DB_HOST', 'localhost');
define('DB_NAME', 'onligne_schools');
define('DB_USER', 'root');
define('DB_PASS', '');

// URL de base de l'application
define('BASE_URL', '/scolaris/');

// Chemins des fichiers de données
define('ASSETS', '../../assets/');
define('IMAGES_DIR','../../assets/images/');
define('CSS_DIR', '../../assets/css/');
define('JS_DIR', '../../assets/js/');
define('INCLUDES_DIR', '../../includes/');
// define('PRODUITS_FILE', DATA_DIR . 'produits.json');
// define('FACTURES_FILE', DATA_DIR . 'factures.json');
// define('UTILISATEURS_FILE', DATA_DIR . 'utilisateurs.json');


// Rôles utilisateur
define('ROLES', [
    'super_admin' => 'Super Administrateur',
    'manager' => 'Manager',
    'caissier' => 'Caissier'
]);

// Comptes de démonstration
define('DEMO_USERS', [
    'admin' => [
        'password' => 'admin123',
        'role' => 'super_admin',
        'name' => 'Super Administrateur'
    ],
    'manager' => [
        'password' => 'manager123',
        'role' => 'manager',
        'name' => 'Manager'
    ],
    'caissier' => [
        'password' => 'caissier123',
        'role' => 'caissier',
        'name' => 'Caissier'
    ]
]);

// Connexion à la base de données
$dsn = 'mysql:dbname=' . DB_NAME . ';host=' . DB_HOST;
$user = DB_USER;
$password = DB_PASS;

try {
    $bdd = new PDO($dsn, $user, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Échec de la connexion : ' . $e->getMessage();
}
?>