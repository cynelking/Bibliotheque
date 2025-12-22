<?php
// Configuration globale du site

// Configuration de la base de données (alternatif à database.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliotheque_online');
define('DB_USER', 'phpmyadmin');
define('DB_PASS', 'monmotdepasse');

// Configuration du site
define('SITE_NAME', 'Bibliothèque en Ligne');
define('SITE_URL', 'http://localhost'); // À modifier en production
define('ADMIN_EMAIL', 'admin@bibliotheque.com');

// Paramètres de sécurité
define('SESSION_TIMEOUT', 3600); // 1 heure en secondes

// Chemins des dossiers
define('UPLOAD_DIR', 'uploads/'); // Si vous ajoutez des uploads

// Fonctions utiles
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function check_session() {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_destroy();
        header('Location: index.php?error=Session expirée');
        exit();
    }
    $_SESSION['last_activity'] = time();
}

function is_admin() {
    return isset($_SESSION['utilisateur_email']) && $_SESSION['utilisateur_email'] === ADMIN_EMAIL;
}

function redirect($url, $delay = 0) {
    if ($delay > 0) {
        header("Refresh: $delay; URL=$url");
    } else {
        header("Location: $url");
    }
    exit();
}

// Démarrer la session avec des paramètres de sécurité
session_start([
    'cookie_lifetime' => SESSION_TIMEOUT,
    'cookie_secure' => isset($_SERVER['HTTPS']), // Secure en HTTPS
    'cookie_httponly' => true, // Empêche l'accès JS aux cookies
    'use_strict_mode' => true
]);

// Vérifier la session si l'utilisateur est connecté
if (isset($_SESSION['utilisateur_id'])) {
    check_session();
}
?>