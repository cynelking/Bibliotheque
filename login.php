<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    // Validation basique
    if (empty($email) || empty($mot_de_passe)) {
        header('Location: index.php?error=Tous les champs sont requis');
        exit();
    }
    
    // Vérifier l'utilisateur
    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        // Connexion réussie
        $_SESSION['utilisateur_id'] = $utilisateur['id'];
        $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
        $_SESSION['utilisateur_email'] = $utilisateur['email'];
        
        header('Location: search.php');
        exit();
    } else {
        // Échec de connexion
        header('Location: index.php?error=Email ou mot de passe incorrect');
        exit();
    }
}
?>