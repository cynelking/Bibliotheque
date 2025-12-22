<?php
require_once 'database.php';

// Vérifier la connexion
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php?error=Veuillez vous connecter d\'abord');
    exit();
}

// Récupérer les livres
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM livres";

if (!empty($search)) {
    $sql .= " WHERE titre LIKE ? OR auteur LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $conn->query($sql);
}

$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de Livres</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-search"></i> Recherche de Livres</h1>
            <div class="user-info">
                <span>Bonjour, <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?>!</span>
                <a href="wishlist.php" class="btn-wishlist"><i class="fas fa-heart"></i> Ma Liste</a>
                <a href="admin.php" class="btn-admin"><i class="fas fa-cog"></i> Admin</a>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </header>
        
        <nav class="main-nav">
            <a href="search.php" class="active"><i class="fas fa-home"></i> Accueil</a>
            <a href="wishlist.php"><i class="fas fa-heart"></i> Ma Liste de Lecture</a>
            <a href="admin.php"><i class="fas fa-plus-circle"></i> Ajouter un Livre</a>
        </nav>
        
        <main>
            <div class="search-container">
                <form method="GET" action="search.php" class="search-form">
                    <input type="text" name="search" placeholder="Rechercher un livre par titre ou auteur..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
                    <a href="search.php" class="btn-clear"><i class="fas fa-times"></i> Effacer</a>
                </form>
            </div>
            
            <div class="books-grid">
                <?php if (count($livres) > 0): ?>
                    <?php foreach ($livres as $livre): ?>
                        <div class="book-card">
                            <div class="book-image">
                                <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" alt="<?php echo htmlspecialchars($livre['titre']); ?>">
                            </div>
                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                <p class="author"><i class="fas fa-user"></i> <?php echo htmlspecialchars($livre['auteur']); ?></p>
                                <p class="publisher"><i class="fas fa-building"></i> <?php echo htmlspecialchars($livre['maison_edition']); ?></p>
                                <p class="copies"><i class="fas fa-copy"></i> Exemplaires: <?php echo $livre['nombre_exemplaires']; ?></p>
                                
                                <div class="book-actions">
                                    <a href="details.php?id=<?php echo $livre['id']; ?>" class="btn-details">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                    <form action="wishlist.php" method="POST" class="inline-form">
                                        <input type="hidden" name="add_to_wishlist" value="<?php echo $livre['id']; ?>">
                                        <button type="submit" class="btn-wishlist">
                                            <i class="fas fa-plus"></i> À Lire
                                        </button>
                                    </form>
                                    <?php if ($livre['livre_url']): ?>
                                        <a href="<?php echo htmlspecialchars($livre['livre_url']); ?>" target="_blank" class="btn-read">
                                            <i class="fas fa-external-link-alt"></i> Lire
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-book-open"></i>
                        <h3>Aucun livre trouvé</h3>
                        <p>Essayez avec d'autres termes de recherche</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>Bibliothèque en Ligne &copy; 2024 - Programme D-CLIC OIF</p>
        </footer>
    </div>
</body>
</html>