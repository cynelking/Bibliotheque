<?php
// config.php - Configuration de la base de données et fonctions principales

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'phpmyadmin');
define('DB_PASS', 'monmotdepasse');
define('DB_NAME', 'bibliotheque_prestige');

// Connexion à la base de données
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Sécuriser les entrées utilisateur
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_id']);
}

// Vérifier si l'utilisateur est admin
function isAdmin() {
    session_start();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Rediriger vers une page
function redirect($url) {
    header("Location: $url");
    exit();
}

// Générer un token CSRF
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Valider le token CSRF
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Logger les actions
function logAction($action, $userId = null) {
    $conn = connectDB();
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $stmt = $conn->prepare("INSERT INTO logs (user_id, action, ip_address) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $userId, $action, $ip);
    $stmt->execute();
    $stmt->close();
}
?>