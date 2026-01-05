<?php
session_start();

// Détruire toutes les données de session
$_SESSION = array();

// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();

// Supprimer le cookie remember me
setcookie('remember_token', '', time() - 3600, '/', '', true, true);

// Rediriger vers la page d'accueil
header("Location: index.html");
exit();
?>