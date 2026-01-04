<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'phpmyadmin');
define('DB_PASS', 'monmotdepasse');
define('DB_NAME', 'cynel_books');

// Connexion à la base de données
function getDBConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
            DB_USER,
            DB_PASS
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $conn;
    } catch(PDOException $e) {
        die("Erreur de connexion à la base de données: " . $e->getMessage());
    }
}

// Démarrer la session
session_start();
?>