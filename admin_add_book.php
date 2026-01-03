<?php
require_once 'db_connect.php';

// Vérifier les privilèges admin
if (!est_admin()) {
    header("Location: login.html");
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
                // Insérer le livre
                $query = "INSERT INTO livres (
                    titre, auteur, description, maison_edition, 
                    nombre_exemplaires, isbn, annee_publication, genre, 
                    langue, image_url, prix, notation, pages, featured
                ) VALUES (
                    :titre, :auteur, :description, :maison_edition,
                    :nombre_exemplaires, :isbn, :annee_publication, :genre,
                    :langue, :image_url, :prix, :notation, :pages, :featured
                )";
                
                $stmt = $pdo->prepare($query);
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
                    'featured' => $featured
                ]);
                
                $message = 'Livre ajouté avec succès';
                $messageType = 'success';
                
                // Réinitialiser le formulaire
                $_POST = [];
                
            } catch (PDOException $e) {
                error_log("Erreur ajout livre: " . $e->getMessage());
                $message = 'Erreur lors de l\'ajout du livre';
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
    <title>Ajouter un livre | Administration Cynel Books</title>
    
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
        .admin-add-page {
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
            justify-content: flex-end;
            gap: 1rem;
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
        
        .btn-reset {
            padding: 1rem 2rem;
            background: transparent;
            color: var(--dark);
            border: 2px solid var(--light-gray);
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-reset:hover {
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
            display: none;
        }
        
        .preview-placeholder {
            width: 200px;
            height: 300px;
            background: var(--light);
            border: 2px dashed var(--light-gray);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            margin: 0 auto 1rem;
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
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn-submit, .btn-reset {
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
<body class="no-js admin-add-page">
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <header class="admin-header">
            <div class="container">
                <div class="admin-header-content">
                    <div>
                        <h1 class="admin-title">Ajouter un livre</h1>
                        <p>Ajoutez un nouveau livre à la collection Cynel Books</p>
                    </div>
                    
                    <div class="admin-actions">
                        <a href="admin.php" class="btn-admin btn-back">
                            <i class="fas fa-arrow-left"></i>
                            <span>Retour à l'administration</span>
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
                                <i class="fas fa-book-medical"></i>
                                <span>Nouveau livre</span>
                            </h2>
                            <p class="form-subtitle">
                                Remplissez les informations du livre à ajouter à la collection
                            </p>
                        </div>
                        
                        <?php if ($message): ?>
                            <div class="form-message message-<?php echo $messageType; ?>">
                                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                                <span><?php echo $message; ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="addBookForm">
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
                                           value="<?php echo htmlspecialchars($_POST['titre'] ?? ''); ?>"
                                           required
                                           placeholder="Ex: Le Petit Prince">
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
                                           value="<?php echo htmlspecialchars($_POST['auteur'] ?? ''); ?>"
                                           required
                                           placeholder="Ex: Antoine de Saint-Exupéry">
                                </div>
                                
                                <!-- Description -->
                                <div class="form-group form-full">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-align-left"></i>
                                        <span>Description</span>
                                    </label>
                                    <textarea id="description" 
                                              name="description" 
                                              class="form-control" 
                                              placeholder="Description détaillée du livre..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                    <span class="form-help">Minimum 100 caractères recommandé</span>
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
                                           value="<?php echo htmlspecialchars($_POST['maison_edition'] ?? ''); ?>"
                                           placeholder="Ex: Gallimard">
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
                                           value="<?php echo htmlspecialchars($_POST['nombre_exemplaires'] ?? '10'); ?>"
                                           min="1"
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
                                           value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>"
                                           placeholder="Ex: 978-2070612758">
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
                                           value="<?php echo htmlspecialchars($_POST['annee_publication'] ?? date('Y')); ?>"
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
                                                <?php echo ($_POST['genre'] ?? '') === $genre ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($genre); ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <option value="autre">Autre (à spécifier ci-dessous)</option>
                                    </select>
                                    <input type="text" 
                                           id="genre_autre" 
                                           name="genre_autre" 
                                           class="form-control" 
                                           style="margin-top: 0.5rem; display: none;"
                                           placeholder="Nouveau genre">
                                </div>
                                
                                <div class="form-group">
                                    <label for="langue" class="form-label">
                                        <i class="fas fa-language"></i>
                                        <span>Langue</span>
                                    </label>
                                    <select id="langue" name="langue" class="form-control">
                                        <option value="Français" <?php echo ($_POST['langue'] ?? 'Français') === 'Français' ? 'selected' : ''; ?>>Français</option>
                                        <option value="Anglais" <?php echo ($_POST['langue'] ?? '') === 'Anglais' ? 'selected' : ''; ?>>Anglais</option>
                                        <option value="Espagnol" <?php echo ($_POST['langue'] ?? '') === 'Espagnol' ? 'selected' : ''; ?>>Espagnol</option>
                                        <option value="Allemand" <?php echo ($_POST['langue'] ?? '') === 'Allemand' ? 'selected' : ''; ?>>Allemand</option>
                                        <option value="Italien" <?php echo ($_POST['langue'] ?? '') === 'Italien' ? 'selected' : ''; ?>>Italien</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                    <input type="text" 
                                           id="langue_autre" 
                                           name="langue_autre" 
                                           class="form-control" 
                                           style="margin-top: 0.5rem; display: none;"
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
                                           value="<?php echo htmlspecialchars($_POST['prix'] ?? '24.99'); ?>"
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
                                           value="<?php echo htmlspecialchars($_POST['notation'] ?? '4.5'); ?>"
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
                                           value="<?php echo htmlspecialchars($_POST['pages'] ?? '300'); ?>"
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
                                           value="<?php echo htmlspecialchars($_POST['image_url'] ?? ''); ?>"
                                           placeholder="https://exemple.com/image.jpg">
                                    <span class="form-help">Laisser vide pour utiliser une image par défaut</span>
                                    
                                    <div class="image-preview">
                                        <div class="preview-placeholder" id="imagePlaceholder">
                                            <i class="fas fa-book fa-3x"></i>
                                        </div>
                                        <img id="imagePreview" class="preview-image" src="" alt="Aperçu">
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
                                           <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                                    <label for="featured">
                                        Mettre en vedette (apparaîtra sur la page d'accueil)
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="reset" class="btn-reset">
                                    <i class="fas fa-redo"></i>
                                    <span>Réinitialiser</span>
                                </button>
                                <button type="submit" class="btn-submit">
                                    <i class="fas fa-plus-circle"></i>
                                    <span>Ajouter le livre</span>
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
            
            // Initialiser l'état
            if (genreSelect.value === 'autre') {
                genreAutreInput.style.display = 'block';
                genreAutreInput.required = true;
            }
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
            
            // Initialiser l'état
            if (langueSelect.value === 'autre') {
                langueAutreInput.style.display = 'block';
                langueAutreInput.required = true;
            }
        }
        
        // Prévisualisation de l'image
        const imageUrlInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        
        if (imageUrlInput && imagePreview && imagePlaceholder) {
            imageUrlInput.addEventListener('input', function() {
                const url = this.value.trim();
                
                if (url && this.checkValidity()) {
                    imagePreview.src = url;
                    imagePreview.style.display = 'block';
                    imagePlaceholder.style.display = 'none';
                    
                    // Vérifier si l'image se charge
                    imagePreview.onload = function() {
                        console.log('Image chargée avec succès');
                    };
                    
                    imagePreview.onerror = function() {
                        console.log('Erreur de chargement de l\'image');
                        imagePreview.style.display = 'none';
                        imagePlaceholder.style.display = 'flex';
                        imagePlaceholder.innerHTML = '<i class="fas fa-exclamation-triangle fa-3x"></i>';
                    };
                } else {
                    imagePreview.style.display = 'none';
                    imagePlaceholder.style.display = 'flex';
                    imagePlaceholder.innerHTML = '<i class="fas fa-book fa-3x"></i>';
                }
            });
        }
        
        // Validation du formulaire
        const addBookForm = document.getElementById('addBookForm');
        if (addBookForm) {
            addBookForm.addEventListener('submit', function(e) {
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
                
                // Vérifier la description
                const description = document.getElementById('description').value.trim();
                if (description.length > 0 && description.length < 100) {
                    if (!confirm('La description est courte (moins de 100 caractères). Continuer ?')) {
                        isValid = false;
                    }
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
        
        // Auto-remplissage pour les tests
        const isLocalhost = window.location.hostname === 'localhost' || 
                           window.location.hostname === '127.0.0.1';
        
        if (isLocalhost && !document.getElementById('titre').value) {
            // Données de test
            const testData = {
                titre: 'Le Nom du Vent',
                auteur: 'Patrick Rothfuss',
                description: 'Premier tome de la trilogie Chronique du tueur de roi, ce roman fantasy suit les aventures de Kvothe, un homme légendaire dont l\'histoire est enfin racontée.',
                maison_edition: 'Bragelonne',
                nombre_exemplaires: '15',
                isbn: '978-2352944313',
                annee_publication: '2009',
                genre: 'Fantasy',
                langue: 'Français',
                image_url: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=600&fit=crop',
                prix: '24.99',
                notation: '4.7',
                pages: '768',
                featured: true
            };
            
            // Remplir les champs
            Object.keys(testData).forEach(key => {
                const element = document.getElementById(key);
                if (element) {
                    if (element.type === 'checkbox') {
                        element.checked = testData[key];
                    } else {
                        element.value = testData[key];
                    }
                }
            });
            
            // Déclencher les événements de changement
            if (imageUrlInput) {
                imageUrlInput.dispatchEvent(new Event('input'));
            }
            
            console.log('Données de test chargées pour le développement');
        }
        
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
    </script>
</body>
</html>