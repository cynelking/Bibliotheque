<?php
require_once 'config.php';

// Détruire la session
session_destroy();

// Supprimer le cookie "Se souvenir de moi"
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Rediriger vers la page d'accueil
header('Location: ../index.html');
exit;
?>