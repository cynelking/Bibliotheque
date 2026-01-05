<?php
// Démarrer la session avec des paramètres de sécurité
// Activer cookie_secure seulement si la connexion utilise HTTPS
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
         (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

session_start([
    'cookie_lifetime' => 86400,
    'cookie_secure' => $isHttps,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict'
]);

header('Content-Type: text/html; charset=utf-8');

// Configuration de la base de données
$host = 'localhost';
$dbname = 'bibliotheque_prestige';
$username = 'phpmyadmin';
$password = 'monmotdepasse';

// Tentative de connexion
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
} catch(PDOException $e) {
    // Log l'erreur (en production) et affiche un message générique
    error_log("Erreur de connexion DB: " . $e->getMessage());
    die("<div style='text-align:center;padding:50px;font-family:Arial;'>
            <h1 style='color:#c9a96e;'>Cynel Books - Maintenance</h1>
            <p>Notre bibliothèque est temporairement indisponible.</p>
            <p>Veuillez réessayer dans quelques instants.</p>
        </div>");
}

// Fonction pour sécuriser les entrées
function securiser($data) {
    if (is_array($data)) {
        return array_map('securiser', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $data;
}

// Fonction pour générer un token CSRF
function generer_token_csrf() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Fonction pour valider le token CSRF
function valider_token_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Fonction de vérification de connexion
function est_connecte() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

// Fonction de vérification de rôle admin
function est_admin() {
    return est_connecte() && $_SESSION['user_role'] === 'admin';
}

// Fonction pour vérifier l'abonnement
function est_premium() {
    return est_connecte() && ($_SESSION['user_abonnement'] === 'or' || $_SESSION['user_abonnement'] === 'diamant');
}

// Fonction pour obtenir le niveau d'abonnement
function niveau_abonnement() {
    return est_connecte() ? $_SESSION['user_abonnement'] : 'visiteur';
}

// Fonction pour formater le prix
function formater_prix($prix) {
    return number_format($prix, 2, ',', ' ') . ' €';
}

// Fonction pour obtenir l'URL de l'avatar
function obtenir_avatar($email, $taille = 80) {
    if (isset($_SESSION['user_avatar']) && !empty($_SESSION['user_avatar'])) {
        return $_SESSION['user_avatar'];
    }
    $hash = md5(strtolower(trim($email)));
    return "https://www.gravatar.com/avatar/{$hash}?s={$taille}&d=mp&r=g";
}

// Initialiser le token CSRF
generer_token_csrf();
?>