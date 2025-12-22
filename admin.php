<?php
require_once 'database.php';

// Vérifier la connexion
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit();
}

// Récupérer tous les livres pour l'affichage
$sql = "SELECT * FROM livres ORDER BY date_ajout DESC";
$stmt = $conn->query($sql);
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_book'])) {
        $titre = trim($_POST['titre']);
        $auteur = trim($_POST['auteur']);
        $description = trim($_POST['description']);
        $maison_edition = trim($_POST['maison_edition']);
        $nombre_exemplaires = intval($_POST['nombre_exemplaires']);
        $image_url = trim($_POST['image_url']);
        $livre_url = trim($_POST['livre_url']);
        
        $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaires, image_url, livre_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$titre, $auteur, $description, $maison_edition, $nombre_exemplaires, $image_url, $livre_url]);
        
        header('Location: admin.php?success=Livre ajouté avec succès');
        exit();
    }
    
    // Suppression
    if (isset($_POST['delete_book'])) {
        $id = intval($_POST['delete_book']);
        $sql = "DELETE FROM livres WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);
        
        header('Location: admin.php?success=Livre supprimé avec succès');
        exit();
    }
}

// Message de succès/erreur
$message = '';
if (isset($_GET['success'])) {
    $message = '<div class="success-message"><i class="fas fa-check-circle"></i> ' . htmlspecialchars($_GET['success']) . '</div>';
}
if (isset($_GET['error'])) {
    $message = '<div class="error-message"><i class="fas fa-exclamation-circle"></i> ' . htmlspecialchars($_GET['error']) . '</div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Livres</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-cog"></i> Gestion des Livres</h1>
            <div class="user-info">
                <a href="search.php" class="btn-back"><i class="fas fa-arrow-left"></i> Recherche</a>
                <span>Administration</span>
                <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
            </div>
        </header>
        
        <nav class="main-nav">
            <a href="search.php"><i class="fas fa-home"></i> Accueil</a>
            <a href="wishlist.php"><i class="fas fa-heart"></i> Ma Liste</a>
            <a href="admin.php" class="active"><i class="fas fa-cog"></i> Administration</a>
        </nav>
        
        <main>
            <?php echo $message; ?>
            
            <div class="admin-container">
                <!-- Formulaire d'ajout -->
                <div class="add-book-form">
                    <h2><i class="fas fa-plus-circle"></i> Ajouter un nouveau livre</h2>
                    <form method="POST" action="admin.php">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="titre"><i class="fas fa-heading"></i> Titre *</label>
                                <input type="text" id="titre" name="titre" required>
                            </div>
                            <div class="form-group">
                                <label for="auteur"><i class="fas fa-user"></i> Auteur *</label>
                                <input type="text" id="auteur" name="auteur" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description"><i class="fas fa-align-left"></i> Description</label>
                            <textarea id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="maison_edition"><i class="fas fa-building"></i> Maison d'édition</label>
                                <input type="text" id="maison_edition" name="maison_edition">
                            </div>
                            <div class="form-group">
                                <label for="nombre_exemplaires"><i class="fas fa-copy"></i> Nombre d'exemplaires</label>
                                <input type="number" id="nombre_exemplaires" name="nombre_exemplaires" value="1" min="1">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="image_url"><i class="fas fa-image"></i> URL de l'image</label>
                                <input type="url" id="image_url" name="image_url" placeholder="https://...">
                            </div>
                            <div class="form-group">
                                <label for="livre_url"><i class="fas fa-external-link-alt"></i> URL du livre</label>
                                <input type="url" id="livre_url" name="livre_url" placeholder="https://...">
                            </div>
                        </div>
                        
                        <button type="submit" name="add_book" class="btn-submit">
                            <i class="fas fa-save"></i> Ajouter le livre
                        </button>
                    </form>
                </div>
                
                <!-- Liste des livres existants -->
                <div class="books-list">
                    <h2><i class="fas fa-list"></i> Livres existants (<?php echo count($livres); ?>)</h2>
                    
                    <div class="books-table">
                        <?php if (count($livres) > 0): ?>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Auteur</th>
                                        <th>Exemplaires</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($livres as $livre): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($livre['titre']); ?></td>
                                            <td><?php echo htmlspecialchars($livre['auteur']); ?></td>
                                            <td><?php echo $livre['nombre_exemplaires']; ?></td>
                                            <td class="actions">
                                                <a href="details.php?id=<?php echo $livre['id']; ?>" class="btn-action view">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <form method="POST" action="admin.php" class="inline-form">
                                                    <input type="hidden" name="delete_book" value="<?php echo $livre['id']; ?>">
                                                    <button type="submit" class="btn-action delete" 
                                                            onclick="return confirm('Supprimer ce livre?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="no-books">Aucun livre dans la base de données</p>
                        <?php endif; ?>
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