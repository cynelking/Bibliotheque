<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = $_GET['query'] ?? '';
    $searchType = $_GET['search-type'] ?? 'all';
    
    try {
        $conn = getDBConnection();
        
        // Construire la requête SQL en fonction du type de recherche
        $sql = "SELECT * FROM livres WHERE ";
        $params = [];
        
        switch ($searchType) {
            case 'titre':
                $sql .= "titre LIKE ?";
                $params[] = "%$query%";
                break;
            case 'auteur':
                $sql .= "auteur LIKE ?";
                $params[] = "%$query%";
                break;
            case 'maison_edition':
                $sql .= "maison_edition LIKE ?";
                $params[] = "%$query%";
                break;
            case 'all':
            default:
                $sql .= "(titre LIKE ? OR auteur LIKE ? OR maison_edition LIKE ?)";
                $params[] = "%$query%";
                $params[] = "%$query%";
                $params[] = "%$query%";
                break;
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $books = $stmt->fetchAll();
        
        // Réponse JSON
        echo json_encode([
            'success' => true,
            'count' => count($books),
            'books' => $books
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => "Erreur lors de la recherche: " . $e->getMessage()
        ]);
    }
} else {
    header('HTTP/1.0 403 Forbidden');
    echo 'Accès interdit';
}
?>