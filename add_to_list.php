<?php
require_once 'db_connect.php';

// Vérifier la connexion
if (!est_connecte()) {
    header("Location: login.html");
    exit();
}

// Vérifier les paramètres
if (!isset($_GET['livre_id'])) {
    header("Location: recherche.php");
    exit();
}

$livreId = intval($_GET['livre_id']);
$userId = $_SESSION['user_id'];

try {
    // Vérifier si le livre existe déjà dans la liste
    $checkQuery = "SELECT COUNT(*) FROM liste_lecture 
                   WHERE id_livre = :livre_id AND id_utilisateur = :user_id";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute([
        'livre_id' => $livreId,
        'user_id' => $userId
    ]);
    
    $alreadyInList = $checkStmt->fetchColumn() > 0;
    
    if (!$alreadyInList) {
        // Ajouter à la liste
        $insertQuery = "INSERT INTO liste_lecture (id_livre, id_utilisateur) 
                        VALUES (:livre_id, :user_id)";
        $insertStmt = $pdo->prepare($insertQuery);
        $insertStmt->execute([
            'livre_id' => $livreId,
            'user_id' => $userId
        ]);
        
        $_SESSION['success_message'] = 'Livre ajouté à votre liste avec succès';
    } else {
        $_SESSION['info_message'] = 'Ce livre est déjà dans votre liste';
    }
    
} catch (PDOException $e) {
    error_log("Erreur ajout liste: " . $e->getMessage());
    $_SESSION['error_message'] = 'Erreur lors de l\'ajout à la liste';
}

// Rediriger vers la page précédente
$referer = $_SERVER['HTTP_REFERER'] ?? 'dashboard.php';
header("Location: $referer");
exit();
?>