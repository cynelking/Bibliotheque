<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;
    
    // Validation des données
    $errors = [];
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'adresse email n'est pas valide.";
    if (empty($password)) $errors[] = "Le mot de passe est obligatoire.";
    
    if (empty($errors)) {
        try {
            $conn = getDBConnection();
            
            // Rechercher l'utilisateur
            $stmt = $conn->prepare("SELECT * FROM lecteurs WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Définir les variables de session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_email'] = $user['email'];
                
                // Si "Se souvenir de moi" est coché
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
                    
                    $stmt = $conn->prepare("UPDATE lecteurs SET remember_token = ?, token_expiry = ? WHERE id = ?");
                    $stmt->execute([$token, $expiry, $user['id']]);
                    
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
                }
                
                // Réponse JSON
                echo json_encode([
                    'success' => true,
                    'message' => 'Connexion réussie !',
                    'user' => [
                        'id' => $user['id'],
                        'nom' => $user['nom'],
                        'prenom' => $user['prenom'],
                        'email' => $user['email']
                    ]
                ]);
                exit;
            } else {
                $errors[] = "Identifiants incorrects.";
            }
        } catch(PDOException $e) {
            $errors[] = "Erreur lors de la connexion: " . $e->getMessage();
        }
    }
    
    // Si il y a des erreurs
    echo json_encode([
        'success' => false,
        'errors' => $errors
    ]);
} else {
    header('HTTP/1.0 403 Forbidden');
    echo 'Accès interdit';
}
?>