<?php
require_once 'db_connect.php';

// Vérifier la méthode HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit();
}

// Vérifier le token CSRF
if (!isset($_POST['csrf_token']) || !valider_token_csrf($_POST['csrf_token'])) {
    header("Location: register.html?error=csrf");
    exit();
}

// Sécuriser les entrées
$nom = securiser($_POST['nom']);
$prenom = securiser($_POST['prenom']);
$email = securiser($_POST['email']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$abonnement = securiser($_POST['abonnement'] ?? 'argent');
$newsletter = isset($_POST['newsletter']);
$terms = isset($_POST['terms']);

// Validation basique
if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirm_password)) {
    header("Location: register.html?error=champs_vides");
    exit();
}

if (!$terms) {
    header("Location: register.html?error=terms_not_accepted");
    exit();
}

// Vérifier l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.html?error=email_invalide");
    exit();
}

// Vérifier la force du mot de passe
if (strlen($password) < 8) {
    header("Location: register.html?error=password_too_short");
    exit();
}

if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    header("Location: register.html?error=password_weak");
    exit();
}

// Vérifier la confirmation du mot de passe
if ($password !== $confirm_password) {
    header("Location: register.html?error=passwords_different");
    exit();
}

// Vérifier si l'email existe déjà
try {
    $checkQuery = "SELECT id FROM utilisateurs WHERE email = :email";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute(['email' => $email]);
    
    if ($checkStmt->rowCount() > 0) {
        header("Location: register.html?error=email_existe");
        exit();
    }
    
    // Hacher le mot de passe de façon sécurisée
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Générer un avatar aléatoire
    $avatar = "https://api.dicebear.com/7.x/avataaars/svg?seed=" . urlencode($email . time());
    
    // Insérer le nouvel utilisateur
    $insertQuery = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, abonnement, avatar, newsletter) 
                    VALUES (:nom, :prenom, :email, :password, :abonnement, :avatar, :newsletter)";
    $insertStmt = $pdo->prepare($insertQuery);
    
    $result = $insertStmt->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'password' => $hashedPassword,
        'abonnement' => $abonnement,
        'avatar' => $avatar,
        'newsletter' => $newsletter ? 1 : 0
    ]);
    
    if ($result) {
        // Récupérer l'ID du nouvel utilisateur
        $userId = $pdo->lastInsertId();
        
        // Démarrer la session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_nom'] = $nom;
        $_SESSION['user_prenom'] = $prenom;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'membre';
        $_SESSION['user_abonnement'] = $abonnement;
        $_SESSION['user_avatar'] = $avatar;
        $_SESSION['date_inscription'] = date('Y-m-d H:i:s');
        
        // Log l'inscription
        error_log("Nouvel utilisateur inscrit: $email");
        
        // Rediriger vers le dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: register.html?error=inscription_echouee");
        exit();
    }
    
} catch (PDOException $e) {
    error_log("Erreur inscription: " . $e->getMessage());
    header("Location: register.html?error=erreur_serveur");
    exit();
}
?>