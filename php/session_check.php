<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
function checkSession() {
    if (!isset($_SESSION['user_id'])) {
        // Vérifier le cookie "remember me"
        if (isset($_COOKIE['remember_token'])) {
            try {
                $conn = getDBConnection();
                $token = $_COOKIE['remember_token'];
                
                $stmt = $conn->prepare("SELECT * FROM lecteurs WHERE remember_token = ? AND token_expiry > NOW()");
                $stmt->execute([$token]);
                $user = $stmt->fetch();
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_prenom'] = $user['prenom'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['is_admin'] = $user['is_admin'];
                    return true;
                }
            } catch(PDOException $e) {
                // Erreur silencieuse, l'utilisateur n'est pas connecté
            }
        }
        return false;
    }
    return true;
}

// Vérifier et renvoyer l'état de la session
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $isLoggedIn = checkSession();
    
    if ($isLoggedIn) {
        echo json_encode([
            'success' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'nom' => $_SESSION['user_nom'],
                'prenom' => $_SESSION['user_prenom'],
                'email' => $_SESSION['user_email'],
                'is_admin' => $_SESSION['is_admin'] ?? false
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Non connecté'
        ]);
    }
}
?>