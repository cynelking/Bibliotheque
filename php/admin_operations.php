<?php
require_once 'config.php';

// Vérifier si l'utilisateur est administrateur
function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
}

// Vérifier l'accès administrateur
if (!isAdmin()) {
    echo json_encode([
        'success' => false,
        'error' => "Accès non autorisé. Administration seulement."
    ]);
    exit;
}

// Opérations d'administration
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Récupérer les statistiques
    if (isset($_GET['action']) && $_GET['action'] === 'stats') {
        try {
            $conn = getDBConnection();
            
            // Nombre total de livres
            $stmt = $conn->query("SELECT COUNT(*) as total FROM livres");
            $totalBooks = $stmt->fetch()['total'];
            
            // Nombre total d'utilisateurs
            $stmt = $conn->query("SELECT COUNT(*) as total FROM lecteurs");
            $totalUsers = $stmt->fetch()['total'];
            
            // Nombre total de listes de lecture actives
            $stmt = $conn->query("SELECT COUNT(DISTINCT id_lecteur) as total FROM liste_lecture");
            $totalWishlists = $stmt->fetch()['total'];
            
            // Nombre total d'emprunts en cours
            $stmt = $conn->query("SELECT COUNT(*) as total FROM liste_lecture WHERE date_retour IS NULL");
            $totalLoans = $stmt->fetch()['total'];
            
            echo json_encode([
                'success' => true,
                'stats' => [
                    'totalBooks' => $totalBooks,
                    'totalUsers' => $totalUsers,
                    'totalWishlists' => $totalWishlists,
                    'totalLoans' => $totalLoans
                ]
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la récupération des statistiques: " . $e->getMessage()
            ]);
        }
    }
    
    // Récupérer tous les utilisateurs
    elseif (isset($_GET['action']) && $_GET['action'] === 'users') {
        try {
            $conn = getDBConnection();
            $stmt = $conn->query("SELECT id, nom, prenom, email, created_at FROM lecteurs ORDER BY created_at DESC");
            $users = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'users' => $users
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la récupération des utilisateurs: " . $e->getMessage()
            ]);
        }
    }
    
    // Récupérer tous les emprunts
    elseif (isset($_GET['action']) && $_GET['action'] === 'loans') {
        try {
            $conn = getDBConnection();
            $stmt = $conn->query("
                SELECT 
                    ll.id,
                    l.titre as livre_titre,
                    CONCAT(lec.prenom, ' ', lec.nom) as utilisateur,
                    ll.date_emprun,
                    ll.date_retour,
                    CASE 
                        WHEN ll.date_retour IS NULL THEN 'En cours'
                        ELSE 'Retourné'
                    END as statut
                FROM liste_lecture ll
                JOIN livres l ON ll.id_livre = l.id
                JOIN lecteurs lec ON ll.id_lecteur = lec.id
                ORDER BY ll.date_emprun DESC
            ");
            $loans = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'loans' => $loans
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la récupération des emprunts: " . $e->getMessage()
            ]);
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Marquer un emprunt comme retourné
    if (isset($_POST['action']) && $_POST['action'] === 'return_loan') {
        $loanId = intval($_POST['loan_id'] ?? 0);
        
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("UPDATE liste_lecture SET date_retour = NOW() WHERE id = ?");
            $stmt->execute([$loanId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Emprunt marqué comme retourné.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la mise à jour de l'emprunt: " . $e->getMessage()
            ]);
        }
    }
    
    // Supprimer un utilisateur
    elseif (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
        $userId = intval($_POST['user_id'] ?? 0);
        
        // Empêcher la suppression de l'administrateur principal
        if ($userId == 1) {
            echo json_encode([
                'success' => false,
                'error' => "Impossible de supprimer l'administrateur principal."
            ]);
            exit;
        }
        
        try {
            $conn = getDBConnection();
            
            // Supprimer d'abord les entrées de liste_lecture de l'utilisateur
            $stmt = $conn->prepare("DELETE FROM liste_lecture WHERE id_lecteur = ?");
            $stmt->execute([$userId]);
            
            // Supprimer l'utilisateur
            $stmt = $conn->prepare("DELETE FROM lecteurs WHERE id = ?");
            $stmt->execute([$userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Utilisateur supprimé avec succès.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la suppression de l'utilisateur: " . $e->getMessage()
            ]);
        }
    }
    
    // Mettre à jour les informations d'un utilisateur
    elseif (isset($_POST['action']) && $_POST['action'] === 'update_user') {
        $userId = intval($_POST['id'] ?? 0);
        $nom = htmlspecialchars($_POST['nom'] ?? '');
        $prenom = htmlspecialchars($_POST['prenom'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $isAdmin = isset($_POST['is_admin']) ? 1 : 0;
        
        try {
            $conn = getDBConnection();
            
            // Vérifier si l'email existe déjà pour un autre utilisateur
            $stmt = $conn->prepare("SELECT id FROM lecteurs WHERE email = ? AND id != ?");
            $stmt->execute([$email, $userId]);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => false,
                    'error' => "Cet email est déjà utilisé par un autre utilisateur."
                ]);
                exit;
            }
            
            $stmt = $conn->prepare("UPDATE lecteurs SET nom = ?, prenom = ?, email = ?, is_admin = ? WHERE id = ?");
            $stmt->execute([$nom, $prenom, $email, $isAdmin, $userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Utilisateur mis à jour avec succès.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la mise à jour de l'utilisateur: " . $e->getMessage()
            ]);
        }
    }
}

else {
    header('HTTP/1.0 403 Forbidden');
    echo 'Accès interdit';
}
?>