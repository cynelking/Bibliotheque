<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'error' => "Vous devez être connecté pour accéder à votre liste de lecture."
    ]);
    exit;
}

$userId = $_SESSION['user_id'];

// Opérations sur la liste de lecture
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Récupérer la liste de lecture de l'utilisateur
    try {
        $conn = getDBConnection();
        
        $stmt = $conn->prepare("
            SELECT l.* FROM livres l
            INNER JOIN liste_lecture ll ON l.id = ll.id_livre
            WHERE ll.id_lecteur = ?
            ORDER BY ll.date_emprun DESC
        ");
        $stmt->execute([$userId]);
        $wishlist = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'wishlist' => $wishlist,
            'count' => count($wishlist)
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => "Erreur lors de la récupération de la liste de lecture: " . $e->getMessage()
        ]);
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ajouter un livre à la liste de lecture
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $bookId = intval($_POST['book_id'] ?? 0);
        
        if ($bookId <= 0) {
            echo json_encode([
                'success' => false,
                'error' => "ID de livre invalide."
            ]);
            exit;
        }
        
        try {
            $conn = getDBConnection();
            
            // Vérifier si le livre est déjà dans la liste
            $stmt = $conn->prepare("SELECT id FROM liste_lecture WHERE id_lecteur = ? AND id_livre = ?");
            $stmt->execute([$userId, $bookId]);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => false,
                    'error' => "Ce livre est déjà dans votre liste de lecture."
                ]);
                exit;
            }
            
            // Ajouter le livre à la liste
            $stmt = $conn->prepare("INSERT INTO liste_lecture (id_lecteur, id_livre, date_emprun) VALUES (?, ?, NOW())");
            $stmt->execute([$userId, $bookId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Livre ajouté à votre liste de lecture.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de l'ajout du livre: " . $e->getMessage()
            ]);
        }
    }
    
    // Retirer un livre de la liste de lecture
    elseif (isset($_POST['action']) && $_POST['action'] === 'remove') {
        $bookId = intval($_POST['book_id'] ?? 0);
        
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("DELETE FROM liste_lecture WHERE id_lecteur = ? AND id_livre = ?");
            $stmt->execute([$userId, $bookId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Livre retiré de votre liste de lecture.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors du retrait du livre: " . $e->getMessage()
            ]);
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Vider la liste de lecture
    parse_str(file_get_contents("php://input"), $deleteData);
    
    if (isset($deleteData['action']) && $deleteData['action'] === 'clear') {
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("DELETE FROM liste_lecture WHERE id_lecteur = ?");
            $stmt->execute([$userId]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Liste de lecture vidée avec succès.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors du vidage de la liste: " . $e->getMessage()
            ]);
        }
    }
}

else {
    header('HTTP/1.0 403 Forbidden');
    echo 'Accès interdit';
}
?>