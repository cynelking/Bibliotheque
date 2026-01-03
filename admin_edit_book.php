<?php
require_once 'db_connect.php';

// Vérifier les privilèges admin
if (!est_admin()) {
    header("Location: login.html");
    exit();
}

// Vérifier l'ID du livre
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$livreId = intval($_GET['id']);

// Récupérer les informations du livre
try {
    $query = "SELECT * FROM livres WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $livreId]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$livre) {
        header("Location: admin.php");
        exit();
    }
} catch (PDOException $e) {
    error_log("Erreur récupération livre: " . $e->getMessage());
    header("Location: admin.php");
    exit();
}

// Traitement du formulaire
$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier le token CSRF
    if (!isset($_POST['csrf_token']) || !valider_token_csrf($_POST['csrf_token'])) {
        $message = 'Erreur de sécurité';
        $messageType = 'error';
    } else {
        // Sécuriser les entrées
        $titre = securiser($_POST['titre']);
        $auteur = securiser($_POST['auteur']);
        $description = securiser($_POST['description']);
        $maison_edition = securiser($_POST['maison_edition']);
        $nombre_exemplaires = intval($_POST['nombre_exemplaires']);
        $isbn = securiser($_POST['isbn']);
        $annee_publication = intval($_POST['annee_publication']);
        $genre = securiser($_POST['genre']);
        $langue = securiser($_POST['langue']);
        $image_url = securiser($_POST['image_url']);
        $prix = floatval($_POST['prix']);
        $notation = floatval($_POST['notation']);
        $pages = intval($_POST['pages']);
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        // Validation
        if (empty($titre) || empty($auteur)) {
            $message = 'Le titre et l\'auteur sont obligatoires';
            $messageType = 'error';
        } else {
            try {
                // Mettre à jour le livre
                $updateQuery = "UPDATE livres SET
                    titre = :titre,
                    auteur = :auteur,
                    description = :description,
                    maison_edition = :maison_edition,
                    nombre_exemplaires = :nombre_exemplaires,
                    isbn = :isbn,
                    annee_publication = :annee_publication,
                    genre = :genre,
                    langue = :langue,
                    image_url = :image_url,
                    prix = :prix,
                    notation = :notation,
                    pages = :pages,
                    featured = :featured,
                    date_modification = NOW()
                WHERE id = :id";
                
                $stmt = $pdo->prepare($updateQuery);
                $stmt->execute([
                    'titre' => $titre,
                    'auteur' => $auteur,
                    'description' => $description,
                    'maison_edition' => $maison_edition,
                    'nombre_exemplaires' => $nombre_exemplaires,
                    'isbn' => $isbn,
                    'annee_publication' => $annee_publication,
                    'genre' => $genre,
                    'langue' => $langue,
                    'image_url' => $image_url ?: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop',
                    'prix' => $prix,
                    'notation' => $notation,
                    'pages' => $pages,
                    'featured' => $featured,
                    'id' => $livreId
                ]);
                
                $message = 'Livre modifié avec succès';
                $messageType = 'success';
                
                // Recharger les informations du livre
                $query = "SELECT * FROM livres WHERE id = :id";
                $stmt = $pdo->prepare($query);
                $stmt->execute(['id' => $livreId]);
                $livre = $stmt->fetch(PDO::FETCH_ASSOC);
                
            } catch (PDOException $e) {
                error_log("Erreur modification livre: " . $e->getMessage());
                $message = 'Erreur lors de la modification du livre';
                $messageType = 'error';
            }
        }
    }
}

// Récupérer les genres existants
try {
    $genresQuery = "SELECT DISTINCT genre FROM livres WHERE genre IS NOT NULL ORDER BY genre";
    $genresStmt = $pdo->query($genresQuery);
    $genres = $genresStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $genres = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le livre | Administration Cynel Books</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="styles.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📚</text></svg>">
    
    <style>
        .admin-edit-page {
            min-height: 100vh;
            background: var(--light);
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: var(--light);
            padding: 2rem 0;
            border-bottom: 4px solid var(--primary);
        }
        
        .admin-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .admin-title {
            font-family: var(--font-heading);
            font-size: 2rem;
        }
        
        .book-info-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .book-cover-small {
            width: 60px;
            height: 80px;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .book-cover-small img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .book-details h3 {
            margin-bottom: 0.25rem;
        }
        
        .book-meta {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .admin-actions {
            display: flex;
            gap: 1rem;
        }
        
        .btn-admin {
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: var(--light);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }
        
        .btn-delete:hover {
            background: rgba(231, 76, 60, 0.3);
            transform: translateY(-2px);
        }
        
        .admin-content {
            padding: 3rem 0;
        }
        
        .admin-form-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .admin-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 3rem;
            box-shadow: var(--shadow);
        }
        
        .form-header {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--light-gray);
        }
        
        .form-title {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .form-subtitle {
            color: var(--gray);
        }
        
        .form-message {
            padding: 1rem 1.5rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .required::after {
            content: '*';
            color: #e74c3c;
            margin-left: 0.25rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.1);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-help {
            display: block;
            margin-top: 0.5rem;
            color: var(--gray);
            font-size: 0.85rem;
        }
        
        .form-full {
            grid-column: 1 / -1;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .form-check input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
        }
        
        .form-check label {
            color: var(--dark);
            font-weight: 500;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid var(--light-gray);
        }
        
        .btn-submit {
            padding: 1rem 2rem;
            background: var(--gold-gradient);
            color: var(--secondary);
            border: none;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .btn-cancel {
            padding: 1rem 2rem;
            background: transparent;
            color: var(--dark);
            border: 2px solid var(--light-gray);
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }
        
        .btn-cancel:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .image-preview {
            margin-top: 1rem;
            text-align: center;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 300px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 1rem;
        }
        
        @media (max-width: 992px) {
            .admin-card {
                padding: 2rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .book-info-header {
                justify-content: center;
            }
            
            .admin-actions {
                width: 100%;
                justify-content: center;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn-submit, .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .admin-card {
                padding: 1.5rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="no-js admin-edit-page">
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <header class="admin-header">
            <div class="container">
                <div class="admin-header-content">
                    <div>
                        <h1 class="admin-title">Modifier le livre</h1>
                        <div class="book-info-header">
                            <div class="book-cover-small">
                                <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($livre['titre']); ?>">
                            </div>
                            <div class="book-details">
                                <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                <div class="book-meta">
                                    <?php echo htmlspecialchars($livre['auteur']); ?> • 
                                    ID: <?php echo $livreId; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-actions">
                        <a href="admin.php" class="btn-admin btn-back">
                            <i class="fas fa-arrow-left"></i>
                            <span>Retour à l'administration</span>
                        </a>
                        <a href="admin.php?action=delete&id=<?php echo $livreId; ?>" 
                           class="btn-admin btn-delete"
                           onclick="return confirm('Supprimer définitivement ce livre ?')">
                            <i class="fas fa-trash"></i>
                            <span>Supprimer</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>
        
        <section class="admin-content">
            <div class="container">
                <div class="admin-form-container">
                    <div class="admin-card">
                        <div class="form-header">
                            <h2 class="form-title">
                                <i class="fas fa-edit"></i>
                                <span>Modification du livre</span>
                            </h2>
                            <p class="form-subtitle">
                                Modifiez les informations du livre <?php echo htmlspecialchars($livre['titre']); ?>
                            </p>
                        </div>
                        
                        <?php if ($message): ?>
                            <div class="form-message message-<?php echo $messageType; ?>">
                                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                                <span><?php echo $message; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="editBookForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generer_token_csrf(); ?>">
                            
                            <div class="form-grid">
                                <!-- Titre et Auteur -->
                                <div class="form-group">
                                    <label for="titre" class="form-label required">
                                        <i class="fas fa-heading"></i>
                                        <span>Titre du livre</span>
                                    </label>
                                    <input type="text" 
                                           id="titre" 
                                           name="titre" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['titre']); ?>"
                                           required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="auteur" class="form-label required">
                                        <i class="fas fa-user-edit"></i>
                                        <span>Auteur</span>
                                    </label>
                                    <input type="text" 
                                           id="auteur" 
                                           name="auteur" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['auteur']); ?>"
                                           required>
                                </div>
                                
                                <!-- Description -->
                                <div class="form-group form-full">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-align-left"></i>
                                        <span>Description</span>
                                    </label>
                                    <textarea id="description" 
                                              name="description" 
                                              class="form-control"><?php echo htmlspecialchars($livre['description']); ?></textarea>
                                    <span class="form-help"><?php echo strlen($livre['description']); ?> caractères</span>
                                </div>
                                
                                <!-- Éditeur et Exemplaires -->
                                <div class="form-group">
                                    <label for="maison_edition" class="form-label">
                                        <i class="fas fa-building"></i>
                                        <span>Maison d'édition</span>
                                    </label>
                                    <input type="text" 
                                           id="maison_edition" 
                                           name="maison_edition" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['maison_edition']); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="nombre_exemplaires" class="form-label">
                                        <i class="fas fa-copy"></i>
                                        <span>Nombre d'exemplaires</span>
                                    </label>
                                    <input type="number" 
                                           id="nombre_exemplaires" 
                                           name="nombre_exemplaires" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['nombre_exemplaires']); ?>"
                                           min="0"
                                           max="1000">
                                </div>
                                
                                <!-- ISBN et Année -->
                                <div class="form-group">
                                    <label for="isbn" class="form-label">
                                        <i class="fas fa-barcode"></i>
                                        <span>ISBN</span>
                                    </label>
                                    <input type="text" 
                                           id="isbn" 
                                           name="isbn" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['isbn']); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="annee_publication" class="form-label">
                                        <i class="fas fa-calendar"></i>
                                        <span>Année de publication</span>
                                    </label>
                                    <input type="number" 
                                           id="annee_publication" 
                                           name="annee_publication" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['annee_publication']); ?>"
                                           min="1000"
                                           max="<?php echo date('Y') + 5; ?>">
                                </div>
                                
                                <!-- Genre et Langue -->
                                <div class="form-group">
                                    <label for="genre" class="form-label">
                                        <i class="fas fa-bookmark"></i>
                                        <span>Genre</span>
                                    </label>
                                    <select id="genre" name="genre" class="form-control">
                                        <option value="">Sélectionnez un genre</option>
                                        <?php foreach ($genres as $genre): ?>
                                            <option value="<?php echo htmlspecialchars($genre); ?>"
                                                <?php echo $livre['genre'] === $genre ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($genre); ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <option value="autre" <?php echo !in_array($livre['genre'], $genres) && $livre['genre'] ? 'selected' : ''; ?>>
                                            Autre
                                        </option>
                                    </select>
                                    <input type="text" 
                                           id="genre_autre" 
                                           name="genre_autre" 
                                           class="form-control" 
                                           style="margin-top: 0.5rem; display: <?php echo !in_array($livre['genre'], $genres) && $livre['genre'] ? 'block' : 'none'; ?>;"
                                           value="<?php echo !in_array($livre['genre'], $genres) ? htmlspecialchars($livre['genre']) : ''; ?>"
                                           placeholder="Nouveau genre">
                                </div>
                                
                                <div class="form-group">
                                    <label for="langue" class="form-label">
                                        <i class="fas fa-language"></i>
                                        <span>Langue</span>
                                    </label>
                                    <select id="langue" name="langue" class="form-control">
                                        <option value="Français" <?php echo $livre['langue'] === 'Français' ? 'selected' : ''; ?>>Français</option>
                                        <option value="Anglais" <?php echo $livre['langue'] === 'Anglais' ? 'selected' : ''; ?>>Anglais</option>
                                        <option value="Espagnol" <?php echo $livre['langue'] === 'Espagnol' ? 'selected' : ''; ?>>Espagnol</option>
                                        <option value="Allemand" <?php echo $livre['langue'] === 'Allemand' ? 'selected' : ''; ?>>Allemand</option>
                                        <option value="Italien" <?php echo $livre['langue'] === 'Italien' ? 'selected' : ''; ?>>Italien</option>
                                        <option value="autre" <?php echo !in_array($livre['langue'], ['Français', 'Anglais', 'Espagnol', 'Allemand', 'Italien']) && $livre['langue'] ? 'selected' : ''; ?>>
                                            Autre
                                        </option>
                                    </select>
                                    <input type="text" 
                                           id="langue_autre" 
                                           name="langue_autre" 
                                           class="form-control" 
                                           style="margin-top: 0.5rem; display: <?php echo !in_array($livre['langue'], ['Français', 'Anglais', 'Espagnol', 'Allemand', 'Italien']) ? 'block' : 'none'; ?>;"
                                           value="<?php echo !in_array($livre['langue'], ['Français', 'Anglais', 'Espagnol', 'Allemand', 'Italien']) ? htmlspecialchars($livre['langue']) : ''; ?>"
                                           placeholder="Autre langue">
                                </div>
                                
                                <!-- Prix et Notation -->
                                <div class="form-group">
                                    <label for="prix" class="form-label">
                                        <i class="fas fa-euro-sign"></i>
                                        <span>Prix (€)</span>
                                    </label>
                                    <input type="number" 
                                           id="prix" 
                                           name="prix" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['prix']); ?>"
                                           min="0"
                                           max="1000"
                                           step="0.01">
                                </div>
                                
                                <div class="form-group">
                                    <label for="notation" class="form-label">
                                        <i class="fas fa-star"></i>
                                        <span>Notation</span>
                                    </label>
                                    <input type="number" 
                                           id="notation" 
                                           name="notation" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['notation']); ?>"
                                           min="0"
                                           max="5"
                                           step="0.1">
                                    <span class="form-help">Note sur 5 étoiles</span>
                                </div>
                                
                                <!-- Pages et Image -->
                                <div class="form-group">
                                    <label for="pages" class="form-label">
                                        <i class="fas fa-file-alt"></i>
                                        <span>Nombre de pages</span>
                                    </label>
                                    <input type="number" 
                                           id="pages" 
                                           name="pages" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['pages']); ?>"
                                           min="1"
                                           max="5000">
                                </div>
                                
                                <div class="form-group">
                                    <label for="image_url" class="form-label">
                                        <i class="fas fa-image"></i>
                                        <span>URL de l'image</span>
                                    </label>
                                    <input type="url" 
                                           id="image_url" 
                                           name="image_url" 
                                           class="form-control" 
                                           value="<?php echo htmlspecialchars($livre['image_url']); ?>"
                                           placeholder="https://exemple.com/image.jpg">
                                    <span class="form-help">Laisser vide pour utiliser une image par défaut</span>
                                    
                                    <div class="image-preview">
                                        <img id="imagePreview" 
                                             class="preview-image" 
                                             src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                             alt="Aperçu de la couverture">
                                        <div style="font-size: 0.9rem; color: var(--gray);">
                                            Aperçu de la couverture
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Options supplémentaires -->
                            <div class="form-group form-full">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           id="featured" 
                                           name="featured" 
                                           value="1"
                                           <?php echo $livre['featured'] ? 'checked' : ''; ?>>
                                    <label for="featured">
                                        Mettre en vedette (apparaîtra sur la page d'accueil)
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Métadonnées -->
                            <div class="form-group form-full" style="padding: 1rem; background: var(--light); border-radius: var(--radius);">
                                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                                    <div>
                                        <small style="color: var(--gray); display: block;">Date d'ajout</small>
                                        <strong><?php echo date('d/m/Y H:i', strtotime($livre['date_ajout'])); ?></strong>
                                    </div>
                                    
                                    <?php if ($livre['date_modification']): ?>
                                        <div>
                                            <small style="color: var(--gray); display: block;">Dernière modification</small>
                                            <strong><?php echo date('d/m/Y H:i', strtotime($livre['date_modification'])); ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <small style="color: var(--gray); display: block;">ID du livre</small>
                                        <strong>#<?php echo $livreId; ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <a href="admin.php" class="btn-cancel">
                                    <i class="fas fa-times"></i>
                                    <span>Annuler</span>
                                </a>
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-save"></i>
                                    <span>Enregistrer les modifications</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Détection JS
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js-enabled');
        
        // Gestion du genre "autre"
        const genreSelect = document.getElementById('genre');
        const genreAutreInput = document.getElementById('genre_autre');
        
        if (genreSelect && genreAutreInput) {
            genreSelect.addEventListener('change', function() {
                if (this.value === 'autre') {
                    genreAutreInput.style.display = 'block';
                    genreAutreInput.required = true;
                } else {
                    genreAutreInput.style.display = 'none';
                    genreAutreInput.required = false;
                }
            });
        }
        
        // Gestion de la langue "autre"
        const langueSelect = document.getElementById('langue');
        const langueAutreInput = document.getElementById('langue_autre');
        
        if (langueSelect && langueAutreInput) {
            langueSelect.addEventListener('change', function() {
                if (this.value === 'autre') {
                    langueAutreInput.style.display = 'block';
                    langueAutreInput.required = true;
                } else {
                    langueAutreInput.style.display = 'none';
                    langueAutreInput.required = false;
                }
            });
        }
        
        // Prévisualisation de l'image
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('imagePreview');
        
        if (imageUrlInput && imagePreview) {
            imageUrlInput.addEventListener('input', function() {
                const url = this.value.trim();
                
                if (url && this.checkValidity()) {
                    imagePreview.src = url;
                    
                    // Vérifier si l'image se charge
                    imagePreview.onload = function() {
                        console.log('Image chargée avec succès');
                    };
                    
                    imagePreview.onerror = function() {
                        console.log('Erreur de chargement de l\'image');
                        this.src = 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop';
                    };
                }
            });
        }
        
        // Validation du formulaire
        const editBookForm = document.getElementById('editBookForm');
        if (editBookForm) {
            editBookForm.addEventListener('submit', function(e) {
                let isValid = true;
                let errorMessage = '';
                
                // Vérifier le titre
                const titre = document.getElementById('titre').value.trim();
                if (!titre) {
                    isValid = false;
                    errorMessage = 'Le titre est obligatoire';
                }
                
                // Vérifier l'auteur
                const auteur = document.getElementById('auteur').value.trim();
                if (!auteur) {
                    isValid = false;
                    errorMessage = 'L\'auteur est obligatoire';
                }
                
                // Vérifier le prix
                const prix = parseFloat(document.getElementById('prix').value);
                if (prix < 0 || prix > 1000) {
                    isValid = false;
                    errorMessage = 'Le prix doit être compris entre 0 et 1000€';
                }
                
                // Vérifier la notation
                const notation = parseFloat(document.getElementById('notation').value);
                if (notation < 0 || notation > 5) {
                    isValid = false;
                    errorMessage = 'La notation doit être comprise entre 0 et 5';
                }
                
                // Vérifier le genre si "autre"
                if (genreSelect && genreSelect.value === 'autre') {
                    const genreAutre = genreAutreInput.value.trim();
                    if (!genreAutre) {
                        isValid = false;
                        errorMessage = 'Veuillez spécifier le genre';
                    }
                }
                
                // Vérifier la langue si "autre"
                if (langueSelect && langueSelect.value === 'autre') {
                    const langueAutre = langueAutreInput.value.trim();
                    if (!langueAutre) {
                        isValid = false;
                        errorMessage = 'Veuillez spécifier la langue';
                    }
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert(errorMessage || 'Veuillez corriger les erreurs dans le formulaire');
                }
            });
        }
        
        // Confirmation avant de quitter si modifications non sauvegardées
        let formChanged = false;
        const formInputs = editBookForm.querySelectorAll('input, textarea, select');
        
        formInputs.forEach(input => {
            input.addEventListener('change', () => {
                formChanged = true;
            });
            
            input.addEventListener('input', () => {
                formChanged = true;
            });
        });
        
        editBookForm.addEventListener('submit', () => {
            formChanged = false;
        });
        
        window.addEventListener('beforeunload', (e) => {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = 'Vous avez des modifications non sauvegardées. Voulez-vous vraiment quitter ?';
            }
        });
        
        // Animation des champs du formulaire
        document.querySelectorAll('.form-control, select').forEach((input, index) => {
            input.style.opacity = '0';
            input.style.transform = 'translateY(10px)';
            
            setTimeout(() => {
                input.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                input.style.opacity = '1';
                input.style.transform = 'translateY(0)';
            }, index * 50);
        });
        
        // Auto-save draft (simulation)
        let autoSaveTimer;
        const saveDraft = () => {
            if (formChanged) {
                console.log('Sauvegarde automatique du brouillon...');
                // Ici, on pourrait sauvegarder dans localStorage ou envoyer une requête AJAX
                localStorage.setItem('book_draft_' + <?php echo $livreId; ?>, JSON.stringify({
                    titre: document.getElementById('titre').value,
                    auteur: document.getElementById('auteur').value,
                    description: document.getElementById('description').value,
                    timestamp: new Date().toISOString()
                }));
            }
        };
        
        // Sauvegarde automatique toutes les 30 secondes
        setInterval(saveDraft, 30000);
        
        // Récupérer le brouillon au chargement
        window.addEventListener('load', () => {
            const draft = localStorage.getItem('book_draft_' + <?php echo $livreId; ?>);
            if (draft) {
                const data = JSON.parse(draft);
                const draftTime = new Date(data.timestamp);
                const now = new Date();
                const diffHours = (now - draftTime) / (1000 * 60 * 60);
                
                if (diffHours < 24) { // Brouillon de moins de 24h
                    if (confirm('Un brouillon non sauvegardé a été trouvé. Voulez-vous le charger ?')) {
                        document.getElementById('titre').value = data.titre || '';
                        document.getElementById('auteur').value = data.auteur || '';
                        document.getElementById('description').value = data.description || '';
                        formChanged = true;
                    }
                }
            }
        });
    </script>
</body>
</html>