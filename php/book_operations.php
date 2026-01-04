<?php
require_once 'config.php';

// Vérifier si l'utilisateur est administrateur
function isAdmin() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1; // ID 1 = admin
}

// Opération CRUD pour les livres
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Récupérer tous les livres
    if (isset($_GET['action']) && $_GET['action'] === 'get_all') {
        try {
            $conn = getDBConnection();
            $stmt = $conn->query("SELECT * FROM livres ORDER BY titre");
            $books = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'books' => $books
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la récupération des livres: " . $e->getMessage()
            ]);
        }
    }
    
    // Récupérer un livre par ID
    elseif (isset($_GET['id'])) {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT * FROM livres WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $book = $stmt->fetch();
            
            if ($book) {
                echo json_encode([
                    'success' => true,
                    'book' => $book
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'error' => "Livre non trouvé."
                ]);
            }
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la récupération du livre: " . $e->getMessage()
            ]);
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier les droits d'administration
    if (!isAdmin()) {
        echo json_encode([
            'success' => false,
            'error' => "Accès non autorisé."
        ]);
        exit;
    }
    
    // Ajouter un nouveau livre
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        try {
            $conn = getDBConnection();
            
            $titre = htmlspecialchars($_POST['titre'] ?? '');
            $auteur = htmlspecialchars($_POST['auteur'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            $maison_edition = htmlspecialchars($_POST['maison_edition'] ?? '');
            $nombre_exemplaires = intval($_POST['nombre_exemplaires'] ?? 1);
            
            $stmt = $conn->prepare("INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaires) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$titre, $auteur, $description, $maison_edition, $nombre_exemplaires]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Livre ajouté avec succès.',
                'id' => $conn->lastInsertId()
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de l'ajout du livre: " . $e->getMessage()
            ]);
        }
    }
    
    // Modifier un livre
    elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        try {
            $conn = getDBConnection();
            
            $id = intval($_POST['id'] ?? 0);
            $titre = htmlspecialchars($_POST['titre'] ?? '');
            $auteur = htmlspecialchars($_POST['auteur'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            $maison_edition = htmlspecialchars($_POST['maison_edition'] ?? '');
            $nombre_exemplaires = intval($_POST['nombre_exemplaires'] ?? 1);
            
            $stmt = $conn->prepare("UPDATE livres SET titre = ?, auteur = ?, description = ?, maison_edition = ?, nombre_exemplaires = ? WHERE id = ?");
            $stmt->execute([$titre, $auteur, $description, $maison_edition, $nombre_exemplaires, $id]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Livre modifié avec succès.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la modification du livre: " . $e->getMessage()
            ]);
        }
    }
}

elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Vérifier les droits d'administration
    if (!isAdmin()) {
        echo json_encode([
            'success' => false,
            'error' => "Accès non autorisé."
        ]);
        exit;
    }
    
    // Supprimer un livre
    parse_str(file_get_contents("php://input"), $deleteData);
    
    if (isset($deleteData['id'])) {
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("DELETE FROM livres WHERE id = ?");
            $stmt->execute([$deleteData['id']]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Livre supprimé avec succès.'
            ]);
        } catch(PDOException $e) {
            echo json_encode([
                'success' => false,
                'error' => "Erreur lors de la suppression du livre: " . $e->getMessage()
            ]);
        }
    }
}

else {
    header('HTTP/1.0 403 Forbidden');
    echo 'Accès interdit';
}
?>