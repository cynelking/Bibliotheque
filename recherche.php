<?php
require_once 'db_connect.php';

// Récupérer les genres pour les filtres
try {
    $genresQuery = "SELECT DISTINCT genre FROM livres WHERE genre IS NOT NULL AND genre != '' ORDER BY genre";
    $genresStmt = $pdo->query($genresQuery);
    $genres = $genresStmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Récupérer quelques livres récents pour l'affichage
    $recentQuery = "SELECT * FROM livres WHERE featured = 1 ORDER BY date_ajout DESC LIMIT 6";
    $recentStmt = $pdo->query($recentQuery);
    $recentLivres = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erreur récupération données recherche: " . $e->getMessage());
    $genres = [];
    $recentLivres = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche | Cynel Books</title>
    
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
        .search-page {
            min-height: 100vh;
            background: var(--light);
        }
        
        .search-hero {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: var(--light);
            padding: 6rem 0 8rem;
            position: relative;
            overflow: hidden;
        }
        
        .search-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1920&q=80') center/cover;
            opacity: 0.1;
        }
        
        .search-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        
        .search-hero-title {
            font-family: var(--font-heading);
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .search-hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 3rem;
            line-height: 1.6;
        }
        
        .search-form-hero {
            max-width: 600px;
            margin: 0 auto 3rem;
        }
        
        .search-input-hero {
            display: flex;
            gap: 1rem;
        }
        
        .search-input-hero input {
            flex: 1;
            padding: 1.2rem 1.5rem;
            font-size: 1.1rem;
            border: 2px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: var(--light);
            border-radius: var(--radius);
            transition: var(--transition);
        }
        
        .search-input-hero input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .search-input-hero input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .search-input-hero button {
            padding: 1.2rem 2.5rem;
            background: var(--gold-gradient);
            color: var(--secondary);
            border: none;
            border-radius: var(--radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .search-input-hero button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .search-tips {
            display: flex;
            justify-content: center;
            gap: 2rem;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }
        
        .search-tip {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .search-content {
            padding: 4rem 0;
        }
        
        .quick-filters {
            margin-bottom: 3rem;
        }
        
        .filters-title {
            font-family: var(--font-heading);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .filter-card {
            background: white;
            border-radius: var(--radius);
            padding: 2rem;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        
        .filter-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            background: rgba(201, 169, 110, 0.05);
        }
        
        .filter-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: rgba(201, 169, 110, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .filter-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }
        
        .filter-count {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .featured-section {
            margin-top: 4rem;
            padding-top: 4rem;
            border-top: 2px solid var(--light-gray);
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-family: var(--font-heading);
            font-size: 2rem;
            color: var(--dark);
        }
        
        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }
        
        .view-all:hover {
            transform: translateX(5px);
        }
        
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .book-card {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
        }
        
        .book-image {
            height: 250px;
            overflow: hidden;
        }
        
        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .book-card:hover .book-image img {
            transform: scale(1.05);
        }
        
        .book-info {
            padding: 1.5rem;
        }
        
        .book-category {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: rgba(201, 169, 110, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .book-title {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
            line-height: 1.3;
        }
        
        .book-author {
            color: var(--gray);
            font-style: italic;
            margin-bottom: 1rem;
        }
        
        .book-description {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .book-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .book-stars {
            color: var(--accent);
        }
        
        .book-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .book-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }
        
        .btn-book {
            padding: 0.75rem;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .btn-details {
            background: var(--dark);
            color: var(--light);
        }
        
        .btn-details:hover {
            background: var(--secondary);
        }
        
        .btn-wishlist {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        
        .btn-wishlist:hover {
            background: var(--primary);
            color: var(--light);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray);
        }
        
        .empty-icon {
            font-size: 4rem;
            color: var(--light-gray);
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-family: var(--font-heading);
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }
        
        @media (max-width: 768px) {
            .search-hero {
                padding: 4rem 0 6rem;
            }
            
            .search-hero-title {
                font-size: 2.5rem;
            }
            
            .search-input-hero {
                flex-direction: column;
            }
            
            .search-tips {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .books-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .search-hero-title {
                font-size: 2rem;
            }
            
            .search-hero-subtitle {
                font-size: 1rem;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="no-js search-page">
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <section class="search-hero">
            <div class="container">
                <div class="search-hero-content">
                    <h1 class="search-hero-title">Explorez Notre Collection</h1>
                    <p class="search-hero-subtitle">
                        Découvrez des milliers de livres d'exception, soigneusement sélectionnés 
                        pour les esprits les plus exigeants. Trouvez votre prochaine lecture favorite.
                    </p>
                    
                    <form action="results.html" method="GET" class="search-form-hero" id="mainSearchForm">
                        <div class="search-input-hero">
                            <input type="text" 
                                   name="query" 
                                   placeholder="Rechercher un livre, un auteur, un genre..." 
                                   autocomplete="off"
                                   required>
                            <button type="submit">
                                <i class="fas fa-search"></i>
                                <span>Rechercher</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="search-tips">
                        <div class="search-tip">
                            <i class="fas fa-lightbulb"></i>
                            <span>Astuce : Utilisez le titre complet ou le nom de l'auteur</span>
                        </div>
                        <div class="search-tip">
                            <i class="fas fa-filter"></i>
                            <span>Filtrez par genre, note ou prix dans la page des résultats</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="search-content">
            <div class="container">
                <!-- Filtres rapides -->
                <div class="quick-filters">
                    <h2 class="filters-title">Parcourir par catégorie</h2>
                    
                    <div class="filters-grid">
                        <a href="results.html?genre=Roman" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="filter-name">Romans</div>
                            <div class="filter-count">Plus de 5,000 titres</div>
                        </a>
                        
                        <a href="results.html?genre=Science-Fiction" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="filter-name">Science-Fiction</div>
                            <div class="filter-count">Plus de 1,200 titres</div>
                        </a>
                        
                        <a href="results.html?genre=Poésie" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-feather-alt"></i>
                            </div>
                            <div class="filter-name">Poésie</div>
                            <div class="filter-count">Plus de 800 titres</div>
                        </a>
                        
                        <a href="results.html?genre=Histoire" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-landmark"></i>
                            </div>
                            <div class="filter-name">Histoire</div>
                            <div class="filter-count">Plus de 2,500 titres</div>
                        </a>
                        
                        <a href="results.html?genre=Philosophie" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <div class="filter-name">Philosophie</div>
                            <div class="filter-count">Plus de 1,800 titres</div>
                        </a>
                        
                        <a href="genres.php" class="filter-card">
                            <div class="filter-icon">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                            <div class="filter-name">Voir tous les genres</div>
                            <div class="filter-count"><?php echo count($genres); ?> genres disponibles</div>
                        </a>
                    </div>
                </div>
                
                <!-- Livres en vedette -->
                <?php if (!empty($recentLivres)): ?>
                    <div class="featured-section">
                        <div class="section-header">
                            <h2 class="section-title">Livres en vedette</h2>
                            <a href="nouveautes.php" class="view-all">
                                Voir toutes les nouveautés
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        
                        <div class="books-grid">
                            <?php foreach ($recentLivres as $livre): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                             loading="lazy">
                                    </div>
                                    <div class="book-info">
                                        <span class="book-category"><?php echo htmlspecialchars($livre['genre']); ?></span>
                                        <h3 class="book-title"><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                        <p class="book-author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                                        
                                        <p class="book-description">
                                            <?php echo htmlspecialchars(substr($livre['description'], 0, 150) . '...'); ?>
                                        </p>
                                        
                                        <div class="book-meta">
                                            <div class="book-rating">
                                                <div class="book-stars">
                                                    <?php
                                                    $rating = $livre['notation'];
                                                    $fullStars = floor($rating);
                                                    $halfStar = ($rating - $fullStars) >= 0.5;
                                                    
                                                    for ($i = 0; $i < $fullStars; $i++) {
                                                        echo '<i class="fas fa-star"></i>';
                                                    }
                                                    if ($halfStar) {
                                                        echo '<i class="fas fa-star-half-alt"></i>';
                                                    }
                                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                    for ($i = 0; $i < $emptyStars; $i++) {
                                                        echo '<i class="far fa-star"></i>';
                                                    }
                                                    ?>
                                                </div>
                                                <span><?php echo number_format($rating, 1); ?></span>
                                            </div>
                                            
                                            <div class="book-price">
                                                <?php echo number_format($livre['prix'], 2, ',', ' '); ?> €
                                            </div>
                                        </div>
                                        
                                        <div class="book-actions">
                                            <a href="details.html?id=<?php echo $livre['id']; ?>" 
                                               class="btn-book btn-details">
                                                <i class="fas fa-info-circle"></i>
                                                <span>Détails</span>
                                            </a>
                                            
                                            <?php if (est_connecte()): ?>
                                                <?php
                                                // Vérifier si le livre est déjà dans la liste
                                                $inWishlist = false;
                                                if (isset($_SESSION['user_id'])) {
                                                    $checkQuery = "SELECT COUNT(*) FROM liste_lecture 
                                                                   WHERE id_livre = :livre_id AND id_utilisateur = :user_id";
                                                    $checkStmt = $pdo->prepare($checkQuery);
                                                    $checkStmt->execute([
                                                        'livre_id' => $livre['id'],
                                                        'user_id' => $_SESSION['user_id']
                                                    ]);
                                                    $inWishlist = $checkStmt->fetchColumn() > 0;
                                                }
                                                ?>
                                                
                                                <?php if ($inWishlist): ?>
                                                    <a href="remove_from_list.php?livre_id=<?php echo $livre['id']; ?>" 
                                                       class="btn-book btn-wishlist">
                                                        <i class="fas fa-heart"></i>
                                                        <span>Retirer</span>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="add_to_list.php?livre_id=<?php echo $livre['id']; ?>" 
                                                       class="btn-book btn-wishlist">
                                                        <i class="fas fa-heart"></i>
                                                        <span>Ajouter</span>
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <a href="login.html" class="btn-book btn-wishlist">
                                                    <i class="fas fa-heart"></i>
                                                    <span>Ajouter</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h2 class="empty-title">Aucun livre disponible pour le moment</h2>
                        <p>Revenez bientôt pour découvrir notre collection</p>
                    </div>
                <?php endif; ?>
                
                <!-- Statistiques -->
                <div class="featured-section">
                    <div class="section-header">
                        <h2 class="section-title">Notre Bibliothèque en Chiffres</h2>
                    </div>
                    
                    <div class="filters-grid">
                        <div class="filter-card" style="cursor: default;">
                            <div class="filter-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="filter-name" style="font-size: 2rem; color: var(--primary);">15,000+</div>
                            <div class="filter-count">Livres premium</div>
                        </div>
                        
                        <div class="filter-card" style="cursor: default;">
                            <div class="filter-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <div class="filter-name" style="font-size: 2rem; color: var(--primary);">1,200+</div>
                            <div class="filter-count">Auteurs d'exception</div>
                        </div>
                        
                        <div class="filter-card" style="cursor: default;">
                            <div class="filter-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="filter-name" style="font-size: 2rem; color: var(--primary);">4.8/5</div>
                            <div class="filter-count">Note moyenne</div>
                        </div>
                        
                        <div class="filter-card" style="cursor: default;">
                            <div class="filter-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="filter-name" style="font-size: 2rem; color: var(--primary);">50,000+</div>
                            <div class="filter-count">Lecteurs satisfaits</div>
                        </div>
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
        
        // Form submission
        const mainSearchForm = document.getElementById('mainSearchForm');
        if (mainSearchForm) {
            mainSearchForm.addEventListener('submit', function(e) {
                const query = this.querySelector('input[name="query"]').value.trim();
                if (!query) {
                    e.preventDefault();
                    alert('Veuillez entrer un terme de recherche');
                }
            });
        }
        
        // Animation des cartes de filtres
        document.querySelectorAll('.filter-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
        
        // Animation des livres
        document.querySelectorAll('.book-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100 + 300);
        });
        
        // Hover effect for filter cards
        document.querySelectorAll('.filter-card').forEach(card => {
            if (!card.style.cursor || card.style.cursor !== 'default') {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            }
        });
        
        // Auto-focus search input on page load
        window.addEventListener('load', function() {
            const searchInput = document.querySelector('.search-input-hero input');
            if (searchInput) {
                setTimeout(() => {
                    searchInput.focus();
                }, 500);
            }
        });
        
        // Search suggestions
        const searchInput = document.querySelector('.search-input-hero input');
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', function(e) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    if (this.value.length >= 2) {
                        fetchSearchSuggestions(this.value);
                    }
                }, 300);
            });
        }
        
        async function fetchSearchSuggestions(query) {
            try {
                // Simuler une requête API (à remplacer par une vraie requête)
                await new Promise(resolve => setTimeout(resolve, 200));
                
                // Suggestions fictives pour la démo
                const suggestions = [
                    'Le Petit Prince',
                    'Les Misérables',
                    '1984',
                    'Dune',
                    'L\'Étranger',
                    'Madame Bovary',
                    'À la recherche du temps perdu',
                    'Les Fleurs du Mal'
                ].filter(title => 
                    title.toLowerCase().includes(query.toLowerCase())
                ).slice(0, 5);
                
                if (suggestions.length > 0) {
                    showSearchSuggestions(suggestions);
                }
            } catch (error) {
                console.error('Erreur suggestions:', error);
            }
        }
        
        function showSearchSuggestions(suggestions) {
            // Créer ou mettre à jour le conteneur de suggestions
            let suggestionsContainer = document.querySelector('.search-suggestions');
            
            if (!suggestionsContainer) {
                suggestionsContainer = document.createElement('div');
                suggestionsContainer.className = 'search-suggestions';
                suggestionsContainer.style.cssText = `
                    position: absolute;
                    top: 100%;
                    left: 0;
                    right: 0;
                    background: white;
                    border-radius: var(--radius);
                    box-shadow: var(--shadow-lg);
                    margin-top: 0.5rem;
                    z-index: 1000;
                    max-height: 300px;
                    overflow-y: auto;
                `;
                
                const searchForm = document.querySelector('.search-input-hero');
                searchForm.style.position = 'relative';
                searchForm.appendChild(suggestionsContainer);
            }
            
            // Remplir les suggestions
            suggestionsContainer.innerHTML = suggestions.map(suggestion => `
                <div class="search-suggestion" 
                     style="padding: 0.75rem 1rem; cursor: pointer; transition: background 0.2s;"
                     onmouseenter="this.style.background='var(--light)'"
                     onmouseleave="this.style.background=''"
                     onclick="document.querySelector('.search-input-hero input').value = '${suggestion}'; this.parentNode.innerHTML = ''">
                    <i class="fas fa-search" style="margin-right: 0.5rem; color: var(--gray);"></i>
                    ${suggestion}
                </div>
            `).join('');
        }
        
        // Fermer les suggestions en cliquant ailleurs
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-input-hero')) {
                const suggestionsContainer = document.querySelector('.search-suggestions');
                if (suggestionsContainer) {
                    suggestionsContainer.innerHTML = '';
                }
            }
        });
    </script>
</body>
</html>