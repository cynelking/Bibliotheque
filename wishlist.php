<?php
require_once 'database.php';

// Vérifier la connexion
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit();
}

// Ajouter un livre à la liste
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_wishlist'])) {
    $livre_id = intval($_POST['add_to_wishlist']);
    $utilisateur_id = $_SESSION['utilisateur_id'];
    
    // Vérifier si déjà dans la liste
    $check_sql = "SELECT * FROM liste_lecture WHERE id_livre = ? AND id_utilisateur = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->execute([$livre_id, $utilisateur_id]);
    
    if ($check_stmt->rowCount() === 0) {
        $sql = "INSERT INTO liste_lecture (id_livre, id_utilisateur, date_ajout) VALUES (?, ?, CURDATE())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$livre_id, $utilisateur_id]);
    }
}

// Supprimer de la liste
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    $sql = "DELETE FROM liste_lecture WHERE id = ? AND id_utilisateur = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$remove_id, $_SESSION['utilisateur_id']]);
}

// Récupérer la liste de lecture
$sql = "SELECT l.*, ll.id as wishlist_id, ll.date_ajout 
        FROM liste_lecture ll 
        JOIN livres l ON ll.id_livre = l.id 
        WHERE ll.id_utilisateur = ? 
        ORDER BY ll.date_ajout DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['utilisateur_id']]);
$wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Liste de Lecture</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-heart"></i> Ma Liste de Lecture</h1>
            <div class="user-info">
                <a href="search.php" class="btn-back"><i class="fas fa-arrow-left"></i> Recherche</a>
                <span>Bonjour, <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?>!</span>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </header>
        
        <nav class="main-nav">
            <a href="search.php"><i class="fas fa-home"></i> Accueil</a>
            <a href="wishlist.php" class="active"><i class="fas fa-heart"></i> Ma Liste de Lecture</a>
            <a href="admin.php"><i class="fas fa-plus-circle"></i> Ajouter un Livre</a>
        </nav>
        
        <main>
            <?php if (count($wishlist) > 0): ?>
                <div class="wishlist-info">
                    <p>Vous avez <?php echo count($wishlist); ?> livre(s) dans votre liste</p>
                </div>
                
                <div class="books-grid">
                    <?php foreach ($wishlist as $item): ?>
                        <div class="book-card">
                            <div class="book-image">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['titre']); ?>">
                                <div class="wishlist-date">
                                    <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y', strtotime($item['date_ajout'])); ?>
                                </div>
                            </div>
                            <div class="book-info">
                                <h3><?php echo htmlspecialchars($item['titre']); ?></h3>
                                <p class="author"><i class="fas fa-user"></i> <?php echo htmlspecialchars($item['auteur']); ?></p>
                                
                                <div class="book-actions">
                                    <a href="details.php?id=<?php echo $item['id']; ?>" class="btn-details">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                    <?php if ($item['livre_url']): ?>
                                        <a href="<?php echo htmlspecialchars($item['livre_url']); ?>" target="_blank" class="btn-read">
                                            <i class="fas fa-external-link-alt"></i> Lire
                                        </a>
                                    <?php endif; ?>
                                    <a href="?remove=<?php echo $item['wishlist_id']; ?>" class="btn-remove" 
                                       onclick="return confirm('Retirer ce livre de votre liste?')">
                                        <i class="fas fa-trash-alt"></i> Retirer
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-wishlist">
                    <i class="fas fa-heart-broken"></i>
                    <h3>Votre liste de lecture est vide</h3>
                    <p>Ajoutez des livres à partir de la page de recherche</p>
                    <a href="search.php" class="btn-browse">
                        <i class="fas fa-search"></i> Parcourir les livres
                    </a>
                </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>Bibliothèque en Ligne &copy; 2024 - Programme D-CLIC OIF</p>
        </footer>
    </div>
</body>
</html>