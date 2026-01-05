<?php
require_once 'db_connect.php';

// Vérifier la méthode HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

// Vérifier le token CSRF
if (!isset($_POST['csrf_token']) || !valider_token_csrf($_POST['csrf_token'])) {
    header("Location: login.html?error=csrf");
    exit();
}

// Sécuriser les entrées
$email = securiser($_POST['email']);
$password = $_POST['password'];
$remember = isset($_POST['remember']);

// Validation basique
if (empty($email) || empty($password)) {
    header("Location: login.html?error=champs_vides");
    exit();
}

// Vérifier l'email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: login.html?error=email_invalide");
    exit();
}

// Rechercher l'utilisateur avec prévention des injections
$query = "SELECT * FROM utilisateurs WHERE email = :email";
$stmt = $pdo->prepare($query);
$stmt->execute(['email' => $email]);

if ($stmt->rowCount() !== 1) {
    // Log la tentative échouée
    error_log("Tentative de connexion échouée pour l'email: $email");
    header("Location: login.html?error=identifiants_incorrects");
    exit();
}

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier le mot de passe de façon sécurisée
// Vérifier le mot de passe avec password_verify
if (!isset($user['mot_de_passe']) || !password_verify($password, $user['mot_de_passe'])) {
    // Mot de passe incorrect
    error_log("Mot de passe incorrect pour l'email: $email");
    header("Location: login.html?error=identifiants_incorrects");
    exit();
}

// Vérifier si le compte est actif
if (isset($user['statut']) && $user['statut'] !== 'actif') {
    header("Location: login.html?error=compte_inactif");
    exit();
}

// Connexion réussie - Mettre à jour la session
// Regénérer l'ID de session pour prévenir fixation
session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
// Régénérer l'ID de session et initialiser les variables de session
$_SESSION['user_nom'] = $user['nom'];
$_SESSION['user_prenom'] = $user['prenom'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['user_abonnement'] = $user['abonnement'];
$_SESSION['user_avatar'] = $user['avatar'];
$_SESSION['date_inscription'] = $user['date_inscription'];
$_SESSION['last_login'] = date('Y-m-d H:i:s');

// Mettre à jour la date de dernière connexion
$updateQuery = "UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = :id";
$updateStmt = $pdo->prepare($updateQuery);
$updateStmt->execute(['id' => $user['id']]);

// Cookie "Se souvenir de moi"
if ($remember) {
    $token = bin2hex(random_bytes(32));
    $expiry = time() + 30 * 24 * 60 * 60; // 30 jours
    
    setcookie('remember_token', $token, $expiry, '/', '', true, true);
    
    // Stocker le token en base de données
    $tokenQuery = "UPDATE utilisateurs SET remember_token = :token WHERE id = :id";
    $tokenStmt = $pdo->prepare($tokenQuery);
    $tokenStmt->execute(['token' => hash('sha256', $token), 'id' => $user['id']]);
}

// Log la connexion réussie
error_log("Connexion réussie pour l'email: $email");

// Redirection basée sur le rôle
if ($user['role'] === 'admin') {
    header("Location: admin.php");
} else {
    header("Location: dashboard.php");
}
exit();
?>