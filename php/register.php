<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $nom = htmlspecialchars($_POST['nom'] ?? '');
    $prenom = htmlspecialchars($_POST['prenom'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    // Validation des données
    $errors = [];
    
    if (empty($nom)) $errors[] = "Le nom est obligatoire.";
    if (empty($prenom)) $errors[] = "Le prénom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'adresse email n'est pas valide.";
    if (strlen($password) < 8) $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    
    if (empty($errors)) {
        try {
            $conn = getDBConnection();
            
            // Vérifier si l'email existe déjà
            $stmt = $conn->prepare("SELECT id FROM lecteurs WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $errors[] = "Cette adresse email est déjà utilisée.";
            } else {
                // Hasher le mot de passe
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // Insérer le nouvel utilisateur
                $stmt = $conn->prepare("INSERT INTO lecteurs (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nom, $prenom, $email, $hashedPassword]);
                
                // Récupérer l'ID du nouvel utilisateur
                $userId = $conn->lastInsertId();
                
                // Définir les variables de session
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_nom'] = $nom;
                $_SESSION['user_prenom'] = $prenom;
                $_SESSION['user_email'] = $email;
                
                // Réponse JSON
                echo json_encode([
                    'success' => true,
                    'message' => 'Inscription réussie !',
                    'user' => [
                        'id' => $userId,
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'email' => $email
                    ]
                ]);
                exit;
            }
        } catch(PDOException $e) {
            $errors[] = "Erreur lors de l'inscription: " . $e->getMessage();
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