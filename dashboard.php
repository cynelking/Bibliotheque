<?php
require_once 'db_connect.php';

// Vérifier la connexion
if (!est_connecte()) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];
$userNom = $_SESSION['user_nom'];
$userPrenom = $_SESSION['user_prenom'];
$userRole = $_SESSION['user_role'];
$userAbonnement = $_SESSION['user_abonnement'];

// Récupérer les statistiques
try {
    // Livres dans la liste de lecture
    $listeQuery = "SELECT COUNT(*) as total FROM liste_lecture WHERE id_utilisateur = :user_id";
    $listeStmt = $pdo->prepare($listeQuery);
    $listeStmt->execute(['user_id' => $userId]);
    $listeCount = $listeStmt->fetchColumn();
    
    // Emprunts en cours
    $empruntsQuery = "SELECT COUNT(*) as total FROM emprunts 
                      WHERE id_utilisateur = :user_id AND statut = 'en_cours'";
    $empruntsStmt = $pdo->prepare($empruntsQuery);
    $empruntsStmt->execute(['user_id' => $userId]);
    $empruntsCount = $empruntsStmt->fetchColumn();
    
    // Avis donnés
    $avisQuery = "SELECT COUNT(*) as total FROM avis WHERE id_utilisateur = :user_id";
    $avisStmt = $pdo->prepare($avisQuery);
    $avisStmt->execute(['user_id' => $userId]);
    $avisCount = $avisStmt->fetchColumn();
    
    // Derniers livres ajoutés
    $recentLivresQuery = "SELECT l.* FROM liste_lecture ll 
                          JOIN livres l ON ll.id_livre = l.id 
                          WHERE ll.id_utilisateur = :user_id 
                          ORDER BY ll.date_ajout DESC LIMIT 4";
    $recentLivresStmt = $pdo->prepare($recentLivresQuery);
    $recentLivresStmt->execute(['user_id' => $userId]);
    $recentLivres = $recentLivresStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Livres populaires
    $popularQuery = "SELECT l.*, COUNT(ll.id) as ajouts 
                     FROM liste_lecture ll 
                     JOIN livres l ON ll.id_livre = l.id 
                     GROUP BY l.id 
                     ORDER BY ajouts DESC, l.notation DESC 
                     LIMIT 4";
    $popularStmt = $pdo->prepare($popularQuery);
    $popularStmt->execute();
    $popularLivres = $popularStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Statistiques de lecture
    $statsQuery = "SELECT 
                    COUNT(DISTINCT l.genre) as genres_lus,
                    SUM(l.pages) as pages_totales,
                    AVG(l.notation) as moyenne_notes
                   FROM liste_lecture ll 
                   JOIN livres l ON ll.id_livre = l.id 
                   WHERE ll.id_utilisateur = :user_id";
    $statsStmt = $pdo->prepare($statsQuery);
    $statsStmt->execute(['user_id' => $userId]);
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erreur dashboard: " . $e->getMessage());
    $listeCount = $empruntsCount = $avisCount = 0;
    $recentLivres = $popularLivres = [];
    $stats = ['genres_lus' => 0, 'pages_totales' => 0, 'moyenne_notes' => 0];
}

// Récupérer les recommandations
$recommendationsQuery = "SELECT l.* FROM livres l 
                        WHERE l.genre IN (
                            SELECT DISTINCT l2.genre 
                            FROM liste_lecture ll2 
                            JOIN livres l2 ON ll2.id_livre = l2.id 
                            WHERE ll2.id_utilisateur = :user_id
                        ) 
                        AND l.id NOT IN (
                            SELECT id_livre FROM liste_lecture WHERE id_utilisateur = :user_id
                        )
                        ORDER BY l.notation DESC, l.date_ajout DESC 
                        LIMIT 6";
$recommendationsStmt = $pdo->prepare($recommendationsQuery);
$recommendationsStmt->execute(['user_id' => $userId]);
$recommendations = $recommendationsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Cynel Books</title>
    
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
        .dashboard-page {
            min-height: 100vh;
            background: var(--light);
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: var(--light);
            padding: 4rem 0 6rem;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1497636577773-f1231844b336?w=1920&q=80') center/cover;
            opacity: 0.1;
        }
        
        .user-info-header {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .user-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--primary);
            overflow: hidden;
            position: relative;
        }
        
        .user-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .user-badge-large {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--secondary);
        }
        
        .user-badge-large.diamant {
            background: var(--gold-gradient);
        }
        
        .user-badge-large.or {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
        }
        
        .user-badge-large.argent {
            background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%);
        }
        
        .user-details h1 {
            font-family: var(--font-heading);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .user-email {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 1rem;
        }
        
        .user-stats-header {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .stat-header {
            text-align: center;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--radius);
            backdrop-filter: blur(10px);
        }
        
        .stat-number-header {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .stat-label-header {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .dashboard-content {
            padding: 3rem 0;
        }
        
        .section-title-dashboard {
            font-family: var(--font-heading);
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
        
        .books-grid-dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .dashboard-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(201, 169, 110, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .reading-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }
        
        .reading-stat {
            text-align: center;
            padding: 1rem;
            background: var(--light);
            border-radius: var(--radius);
        }
        
        .reading-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }
        
        .reading-label {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .quick-action {
            padding: 1rem;
            background: var(--light);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--dark);
            text-align: center;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
        
        .quick-action:hover {
            background: var(--primary);
            color: var(--secondary);
            transform: translateY(-2px);
        }
        
        .quick-action i {
            font-size: 1.5rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }
        
        .empty-icon {
            font-size: 3rem;
            color: var(--light-gray);
            margin-bottom: 1rem;
        }
        
        @media (max-width: 992px) {
            .user-stats-header {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .books-grid-dashboard {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .user-info-header {
                flex-direction: column;
                text-align: center;
            }
            
            .user-stats-header {
                grid-template-columns: 1fr;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
            
            .reading-stats {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="no-js dashboard-page">
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <header class="dashboard-header">
            <div class="container">
                <div class="user-info-header">
                    <div class="user-avatar-large">
                        <img src="<?php echo obtenir_avatar($_SESSION['user_email'], 120); ?>" alt="<?php echo $userPrenom . ' ' . $userNom; ?>">
                        <div class="user-badge-large <?php echo $userAbonnement; ?>">
                            <i class="fas fa-<?php echo $userAbonnement == 'diamant' ? 'gem' : 'crown'; ?>"></i>
                        </div>
                    </div>
                    
                    <div class="user-details">
                        <h1>Bonjour, <?php echo $userPrenom; ?> !</h1>
                        <p class="user-email"><?php echo $_SESSION['user_email']; ?></p>
                        <div class="user-badges">
                            <span class="badge-premium">
                                <i class="fas fa-<?php echo $userAbonnement == 'diamant' ? 'gem' : 'crown'; ?>"></i>
                                Abonnement <?php echo ucfirst($userAbonnement); ?>
                            </span>
                            <?php if ($userRole === 'admin'): ?>
                                <span class="badge-admin">
                                    <i class="fas fa-crown"></i> Administrateur
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="user-stats-header">
                    <div class="stat-header">
                        <div class="stat-number-header" data-count="<?php echo $listeCount; ?>">0</div>
                        <div class="stat-label-header">Dans ma liste</div>
                    </div>
                    <div class="stat-header">
                        <div class="stat-number-header" data-count="<?php echo $empruntsCount; ?>">0</div>
                        <div class="stat-label-header">Emprunts en cours</div>
                    </div>
                    <div class="stat-header">
                        <div class="stat-number-header" data-count="<?php echo $avisCount; ?>">0</div>
                        <div class="stat-label-header">Avis publiés</div>
                    </div>
                    <div class="stat-header">
                        <div class="stat-number-header" data-count="<?php echo $stats['genres_lus'] ?? 0; ?>">0</div>
                        <div class="stat-label-header">Genres explorés</div>
                    </div>
                </div>
            </div>
        </header>
        
        <section class="dashboard-content">
            <div class="container">
                <!-- Mes livres récents -->
                <div class="dashboard-section">
                    <h2 class="section-title-dashboard">
                        <span>Ma liste de lecture récente</span>
                        <a href="wishlist.html" class="view-all">
                            Voir tout <i class="fas fa-arrow-right"></i>
                        </a>
                    </h2>
                    
                    <?php if (empty($recentLivres)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <h3>Votre liste de lecture est vide</h3>
                            <p>Commencez à explorer notre collection</p>
                            <a href="recherche.php" class="btn btn-primary">Découvrir des livres</a>
                        </div>
                    <?php else: ?>
                        <div class="books-grid-dashboard">
                            <?php foreach ($recentLivres as $livre): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                             loading="lazy">
                                    </div>
                                    <div class="book-info">
                                        <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                        <p class="author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                                        <div class="book-actions">
                                            <a href="details.html?id=<?php echo $livre['id']; ?>" 
                                               class="btn btn-small">
                                                <i class="fas fa-info-circle"></i> Détails
                                            </a>
                                            <a href="remove_from_list.php?livre_id=<?php echo $livre['id']; ?>" 
                                               class="btn btn-small btn-danger"
                                               onclick="return confirm('Retirer ce livre de votre liste ?')">
                                                <i class="fas fa-trash"></i> Retirer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Cartes d'information -->
                <div class="dashboard-cards">
                    <!-- Statistiques de lecture -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-title">
                                <div class="card-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <span>Mes statistiques</span>
                            </div>
                        </div>
                        
                        <div class="reading-stats">
                            <div class="reading-stat">
                                <div class="reading-number">
                                    <?php echo number_format($stats['pages_totales'] ?? 0, 0, ',', ' '); ?>
                                </div>
                                <div class="reading-label">Pages lues</div>
                            </div>
                            <div class="reading-stat">
                                <div class="reading-number">
                                    <?php echo number_format($stats['genres_lus'] ?? 0, 0, ',', ' '); ?>
                                </div>
                                <div class="reading-label">Genres</div>
                            </div>
                            <div class="reading-stat">
                                <div class="reading-number">
                                    <?php echo number_format($stats['moyenne_notes'] ?? 0, 1); ?>/5
                                </div>
                                <div class="reading-label">Note moyenne</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions rapides -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div class="card-title">
                                <div class="card-icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <span>Actions rapides</span>
                            </div>
                        </div>
                        
                        <div class="quick-actions">
                            <a href="recherche.php" class="quick-action">
                                <i class="fas fa-search"></i>
                                <span>Rechercher</span>
                            </a>
                            <a href="wishlist.html" class="quick-action">
                                <i class="fas fa-heart"></i>
                                <span>Ma liste</span>
                            </a>
                            <a href="emprunts.php" class="quick-action">
                                <i class="fas fa-book"></i>
                                <span>Mes emprunts</span>
                            </a>
                            <a href="profile.php" class="quick-action">
                                <i class="fas fa-user"></i>
                                <span>Mon profil</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Recommandations -->
                <div class="dashboard-section">
                    <h2 class="section-title-dashboard">
                        <span>Recommandations pour vous</span>
                        <a href="recommandations.php" class="view-all">
                            Plus de recommandations <i class="fas fa-arrow-right"></i>
                        </a>
                    </h2>
                    
                    <?php if (empty($recommendations)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3>Aucune recommandation pour le moment</h3>
                            <p>Ajoutez des livres à votre liste pour recevoir des recommandations</p>
                        </div>
                    <?php else: ?>
                        <div class="books-grid-dashboard">
                            <?php foreach ($recommendations as $livre): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                             loading="lazy">
                                    </div>
                                    <div class="book-info">
                                        <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                        <p class="author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                                        <div class="book-rating">
                                            <div class="stars">
                                                <?php
                                                $rating = $livre['notation'];
                                                $fullStars = floor($rating);
                                                $halfStar = ($rating - $fullStars) >= 0.5;
                                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                
                                                for ($i = 0; $i < $fullStars; $i++) {
                                                    echo '<i class="fas fa-star"></i>';
                                                }
                                                if ($halfStar) {
                                                    echo '<i class="fas fa-star-half-alt"></i>';
                                                }
                                                for ($i = 0; $i < $emptyStars; $i++) {
                                                    echo '<i class="far fa-star"></i>';
                                                }
                                                ?>
                                            </div>
                                            <span class="rating-value"><?php echo number_format($rating, 1); ?>/5.0</span>
                                        </div>
                                        <div class="book-actions">
                                            <a href="details.html?id=<?php echo $livre['id']; ?>" 
                                               class="btn btn-small">
                                                <i class="fas fa-info-circle"></i> Détails
                                            </a>
                                            <a href="add_to_list.php?livre_id=<?php echo $livre['id']; ?>" 
                                               class="btn btn-small btn-success">
                                                <i class="fas fa-heart"></i> Ajouter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Livres populaires -->
                <div class="dashboard-section">
                    <h2 class="section-title-dashboard">
                        <span>Livres populaires</span>
                    </h2>
                    
                    <?php if (!empty($popularLivres)): ?>
                        <div class="books-grid-dashboard">
                            <?php foreach ($popularLivres as $livre): ?>
                                <div class="book-card">
                                    <div class="book-image">
                                        <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                             alt="<?php echo htmlspecialchars($livre['titre']); ?>"
                                             loading="lazy">
                                        <div class="popular-badge">
                                            <i class="fas fa-fire"></i> Populaire
                                        </div>
                                    </div>
                                    <div class="book-info">
                                        <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                                        <p class="author"><?php echo htmlspecialchars($livre['auteur']); ?></p>
                                        <p class="publisher"><?php echo htmlspecialchars($livre['maison_edition']); ?></p>
                                        <div class="book-actions">
                                            <a href="details.html?id=<?php echo $livre['id']; ?>" 
                                               class="btn btn-small">
                                                <i class="fas fa-info-circle"></i> Détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
        // Détection JS
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js-enabled');
        
        // Animation des compteurs
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number-header[data-count]');
            
            counters.forEach(counter => {
                const target = parseInt(counter.dataset.count);
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current);
                    }
                }, 16);
            });
        }
        
        // Observer pour animer les compteurs quand ils sont visibles
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        const statsSection = document.querySelector('.user-stats-header');
        if (statsSection) {
            observer.observe(statsSection);
        }
        
        // Hover effects for book cards
        document.querySelectorAll('.book-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.2)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            });
        });
    </script>
</body>
</html>