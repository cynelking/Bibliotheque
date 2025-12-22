<?php
require_once 'database.php';

// Vérifier la connexion
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit();
}

// Récupérer l'ID du livre
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Récupérer les détails du livre
$sql = "SELECT * FROM livres WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$livre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livre) {
    header('Location: search.php?error=Livre non trouvé');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Livre</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-book-open"></i> Détails du Livre</h1>
            <div class="user-info">
                <a href="search.php" class="btn-back"><i class="fas fa-arrow-left"></i> Retour</a>
                <a href="wishlist.php" class="btn-wishlist"><i class="fas fa-heart"></i> Ma Liste</a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </header>
        
        <main class="book-details">
            <div class="details-container">
                <div class="details-image">
                    <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" alt="<?php echo htmlspecialchars($livre['titre']); ?>">
                </div>
                
                <div class="details-info">
                    <h2><?php echo htmlspecialchars($livre['titre']); ?></h2>
                    
                    <div class="detail-item">
                        <strong><i class="fas fa-user"></i> Auteur:</strong>
                        <span><?php echo htmlspecialchars($livre['auteur']); ?></span>
                    </div>
                    
                    <div class="detail-item">
                        <strong><i class="fas fa-building"></i> Maison d'édition:</strong>
                        <span><?php echo htmlspecialchars($livre['maison_edition']); ?></span>
                    </div>
                    
                    <div class="detail-item">
                        <strong><i class="fas fa-copy"></i> Exemplaires disponibles:</strong>
                        <span class="copies-count"><?php echo $livre['nombre_exemplaires']; ?></span>
                    </div>
                    
                    <div class="detail-item full-width">
                        <strong><i class="fas fa-align-left"></i> Description:</strong>
                        <p><?php echo nl2br(htmlspecialchars($livre['description'])); ?></p>
                    </div>
                    
                    <div class="detail-actions">
                        <form action="wishlist.php" method="POST">
                            <input type="hidden" name="add_to_wishlist" value="<?php echo $livre['id']; ?>">
                            <button type="submit" class="btn-add-wishlist">
                                <i class="fas fa-plus-circle"></i> Ajouter à ma liste
                            </button>
                        </form>
                        
                        <?php if ($livre['livre_url']): ?>
                            <a href="<?php echo htmlspecialchars($livre['livre_url']); ?>" target="_blank" class="btn-read-online">
                                <i class="fas fa-external-link-alt"></i> Lire en ligne
                            </a>
                        <?php endif; ?>
                        
                        <a href="search.php" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Retour à la recherche
                        </a>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
            <p>Bibliothèque en Ligne &copy; 2024 - Programme D-CLIC OIF</p>
        </footer>
    </div>
</body>
</html>