<?php
require_once 'db_connect.php';

// Vérifier la connexion
if (!est_connecte()) {
    header("Location: login.html");
    exit();
}

// Vérifier les paramètres
if (!isset($_GET['livre_id'])) {
    header("Location: dashboard.php");
    exit();
}

$livreId = intval($_GET['livre_id']);
$userId = $_SESSION['user_id'];

try {
    // Supprimer de la liste
    $deleteQuery = "DELETE FROM liste_lecture 
                    WHERE id_livre = :livre_id AND id_utilisateur = :user_id";
    $deleteStmt = $pdo->prepare($deleteQuery);
    $deleteStmt->execute([
        'livre_id' => $livreId,
        'user_id' => $userId
    ]);
    
    $_SESSION['success_message'] = 'Livre retiré de votre liste avec succès';
    
} catch (PDOException $e) {
    error_log("Erreur suppression liste: " . $e->getMessage());
    $_SESSION['error_message'] = 'Erreur lors de la suppression de la liste';
}

// Rediriger vers la page précédente
$referer = $_SERVER['HTTP_REFERER'] ?? 'dashboard.php';
header("Location: $referer");
exit();
?>