<?php
require_once 'db_connect.php';

// Vérifier les privilèges admin
if (!est_admin()) {
    header("Location: login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Traitement des actions
$action = $_GET['action'] ?? '';
$message = '';
$messageType = '';

// Supprimer un livre
if ($action === 'delete' && isset($_GET['id'])) {
    $livreId = intval($_GET['id']);
    
    try {
        // Vérifier si le livre est dans des listes de lecture
        $checkQuery = "SELECT COUNT(*) FROM liste_lecture WHERE id_livre = :id";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->execute(['id' => $livreId]);
        $inWishlist = $checkStmt->fetchColumn() > 0;
        
        if ($inWishlist) {
            $message = 'Impossible de supprimer : ce livre est dans des listes de lecture';
            $messageType = 'error';
        } else {
            $deleteQuery = "DELETE FROM livres WHERE id = :id";
            $deleteStmt = $pdo->prepare($deleteQuery);
            $deleteStmt->execute(['id' => $livreId]);
            
            $message = 'Livre supprimé avec succès';
            $messageType = 'success';
        }
    } catch (PDOException $e) {
        error_log("Erreur suppression livre: " . $e->getMessage());
        $message = 'Erreur lors de la suppression du livre';
        $messageType = 'error';
    }
}

// Approuver un avis
if ($action === 'approve-review' && isset($_GET['review_id'])) {
    $reviewId = intval($_GET['review_id']);
    
    try {
        $updateQuery = "UPDATE avis SET approuve = 1 WHERE id = :id";
        $updateStmt = $pdo->prepare($updateQuery);
        $updateStmt->execute(['id' => $reviewId]);
        
        $message = 'Avis approuvé avec succès';
        $messageType = 'success';
    } catch (PDOException $e) {
        error_log("Erreur approbation avis: " . $e->getMessage());
        $message = 'Erreur lors de l\'approbation de l\'avis';
        $messageType = 'error';
    }
}

// Supprimer un avis
if ($action === 'delete-review' && isset($_GET['review_id'])) {
    $reviewId = intval($_GET['review_id']);
    
    try {
        $deleteQuery = "DELETE FROM avis WHERE id = :id";
        $deleteStmt = $pdo->prepare($deleteQuery);
        $deleteStmt->execute(['id' => $reviewId]);
        
        $message = 'Avis supprimé avec succès';
        $messageType = 'success';
    } catch (PDOException $e) {
        error_log("Erreur suppression avis: " . $e->getMessage());
        $message = 'Erreur lors de la suppression de l\'avis';
        $messageType = 'error';
    }
}

// Récupérer les statistiques
try {
    // Statistiques générales
    $statsQuery = "SELECT 
                    COUNT(*) as total_livres,
                    COUNT(DISTINCT auteur) as total_auteurs,
                    SUM(nombre_exemplaires) as total_exemplaires,
                    AVG(notation) as moyenne_notes,
                    COUNT(DISTINCT genre) as total_genres
                   FROM livres";
    $statsStmt = $pdo->query($statsQuery);
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
    // Statistiques utilisateurs
    $usersStatsQuery = "SELECT 
                         COUNT(*) as total_utilisateurs,
                         SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as total_admins,
                         SUM(CASE WHEN abonnement = 'diamant' THEN 1 ELSE 0 END) as total_diamant,
                         SUM(CASE WHEN abonnement = 'or' THEN 1 ELSE 0 END) as total_or,
                         SUM(CASE WHEN abonnement = 'argent' THEN 1 ELSE 0 END) as total_argent
                        FROM utilisateurs";
    $usersStatsStmt = $pdo->query($usersStatsQuery);
    $usersStats = $usersStatsStmt->fetch(PDO::FETCH_ASSOC);
    
    // Derniers livres ajoutés
    $recentLivresQuery = "SELECT * FROM livres ORDER BY date_ajout DESC LIMIT 5";
    $recentLivresStmt = $pdo->query($recentLivresQuery);
    $recentLivres = $recentLivresStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Avis en attente
    $pendingReviewsQuery = "SELECT a.*, l.titre, u.nom, u.prenom 
                            FROM avis a
                            JOIN livres l ON a.id_livre = l.id
                            JOIN utilisateurs u ON a.id_utilisateur = u.id
                            WHERE a.approuve = 0
                            ORDER BY a.date_publication DESC
                            LIMIT 10";
    $pendingReviewsStmt = $pdo->query($pendingReviewsQuery);
    $pendingReviews = $pendingReviewsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Tous les livres (pour la table)
    $allLivresQuery = "SELECT * FROM livres ORDER BY date_ajout DESC";
    $allLivresStmt = $pdo->query($allLivresQuery);
    $allLivres = $allLivresStmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erreur récupération stats admin: " . $e->getMessage());
    $stats = $usersStats = [];
    $recentLivres = $pendingReviews = $allLivres = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Cynel Books</title>
    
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
        .admin-page {
            min-height: 100vh;
            background: var(--light);
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: var(--light);
            padding: 3rem 0;
            border-bottom: 4px solid var(--primary);
        }
        
        .admin-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
        }
        
        .admin-title {
            font-family: var(--font-heading);
            font-size: 2.5rem;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid var(--primary);
        }
        
        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .admin-info h3 {
            margin-bottom: 0.25rem;
        }
        
        .admin-role {
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .admin-content {
            padding: 3rem 0;
        }
        
        .admin-message {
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
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card-admin {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card-admin:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-card-admin::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gold-gradient);
        }
        
        .stat-header-admin {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(201, 169, 110, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .stat-content h3 {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
            color: var(--dark);
        }
        
        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .trend-up {
            color: #27ae60;
        }
        
        .trend-down {
            color: #e74c3c;
        }
        
        .admin-sections {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
        }
        
        .admin-section {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light-gray);
        }
        
        .section-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .section-actions {
            display: flex;
            gap: 1rem;
        }
        
        .btn-admin {
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .btn-primary-admin {
            background: var(--gold-gradient);
            color: var(--secondary);
            border: none;
        }
        
        .btn-primary-admin:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .btn-secondary-admin {
            background: transparent;
            color: var(--dark);
            border: 2px solid var(--light-gray);
        }
        
        .btn-secondary-admin:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background: var(--light);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--light-gray);
        }
        
        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }
        
        .admin-table tr:hover {
            background: var(--light);
        }
        
        .table-cover {
            width: 60px;
            height: 80px;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .table-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .table-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-table {
            width: 36px;
            height: 36px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .btn-view {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }
        
        .btn-view:hover {
            background: #3498db;
            color: white;
        }
        
        .btn-edit {
            background: rgba(241, 196, 15, 0.1);
            color: #f1c40f;
        }
        
        .btn-edit:hover {
            background: #f1c40f;
            color: white;
        }
        
        .btn-delete {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        
        .btn-delete:hover {
            background: #e74c3c;
            color: white;
        }
        
        .review-card-admin {
            background: var(--light);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid var(--light-gray);
        }
        
        .review-header-admin {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .reviewer-info-admin {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .reviewer-avatar-admin {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .reviewer-avatar-admin img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .reviewer-details-admin h4 {
            margin-bottom: 0.25rem;
            color: var(--dark);
        }
        
        .review-book {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .review-rating-admin {
            display: flex;
            gap: 0.25rem;
            color: var(--accent);
        }
        
        .review-content-admin {
            color: var(--dark);
            line-height: 1.6;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .review-actions-admin {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .empty-state-admin {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }
        
        .empty-icon-admin {
            font-size: 3rem;
            color: var(--light-gray);
            margin-bottom: 1rem;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .quick-stat {
            text-align: center;
            padding: 1rem;
            background: var(--light);
            border-radius: var(--radius);
        }
        
        .quick-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.25rem;
        }
        
        .quick-label {
            font-size: 0.8rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        @media (max-width: 1200px) {
            .admin-sections {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .admin-stats {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .section-actions {
                width: 100%;
                justify-content: flex-end;
            }
            
            .admin-table {
                display: block;
                overflow-x: auto;
            }
            
            .quick-stats {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .admin-section {
                padding: 1.5rem;
            }
            
            .table-actions {
                flex-direction: column;
            }
            
            .btn-table {
                width: 100%;
            }
        }
    </style>
</head>
<body class="no-js admin-page">
    <?php include 'includes/navbar.php'; ?>
    
    <main>
        <header class="admin-header">
            <div class="container">
                <div class="admin-header-content">
                    <div>
                        <h1 class="admin-title">Administration</h1>
                        <p>Gestion complète de la bibliothèque Cynel Books</p>
                    </div>
                    
                    <div class="admin-user">
                        <div class="admin-avatar">
                            <img src="<?php echo obtenir_avatar($_SESSION['user_email'], 50); ?>" 
                                 alt="<?php echo $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']; ?>">
                        </div>
                        <div class="admin-info">
                            <h3><?php echo $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']; ?></h3>
                            <div class="admin-role">
                                <i class="fas fa-crown"></i> Administrateur
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <section class="admin-content">
            <div class="container">
                <?php if ($message): ?>
                    <div class="admin-message message-<?php echo $messageType; ?>">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <span><?php echo $message; ?></span>
                    </div>
                <?php endif; ?>
                
                <!-- Statistiques -->
                <div class="admin-stats">
                    <div class="stat-card-admin">
                        <div class="stat-header-admin">
                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Livres</h3>
                                <div class="stat-label">Total dans la bibliothèque</div>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo number_format($stats['total_livres'] ?? 0, 0, ',', ' '); ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>12% ce mois</span>
                        </div>
                    </div>
                    
                    <div class="stat-card-admin">
                        <div class="stat-header-admin">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Utilisateurs</h3>
                                <div class="stat-label">Membres actifs</div>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo number_format($usersStats['total_utilisateurs'] ?? 0, 0, ',', ' '); ?></div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>8% ce mois</span>
                        </div>
                    </div>
                    
                    <div class="stat-card-admin">
                        <div class="stat-header-admin">
                            <div class="stat-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Notes moyennes</h3>
                                <div class="stat-label">Satisfaction globale</div>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo number_format($stats['moyenne_notes'] ?? 0, 1); ?>/5</div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>0.3 points</span>
                        </div>
                    </div>
                    
                    <div class="stat-card-admin">
                        <div class="stat-header-admin">
                            <div class="stat-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Avis en attente</h3>
                                <div class="stat-label">À modérer</div>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo count($pendingReviews); ?></div>
                        <div class="stat-trend trend-down">
                            <i class="fas fa-arrow-down"></i>
                            <span>3 depuis hier</span>
                        </div>
                    </div>
                </div>
                
                <!-- Sections principales -->
                <div class="admin-sections">
                    <!-- Gestion des livres -->
                    <div class="admin-main">
                        <div class="admin-section">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-book"></i>
                                    <span>Gestion des livres</span>
                                </h2>
                                <div class="section-actions">
                                    <a href="admin_add_book.php" class="btn-admin btn-primary-admin">
                                        <i class="fas fa-plus"></i>
                                        <span>Ajouter un livre</span>
                                    </a>
                                </div>
                            </div>
                            
                            <?php if (empty($allLivres)): ?>
                                <div class="empty-state-admin">
                                    <div class="empty-icon-admin">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <h3>Aucun livre dans la bibliothèque</h3>
                                    <p>Commencez par ajouter des livres à la collection</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="admin-table">
                                        <thead>
                                            <tr>
                                                <th>Couverture</th>
                                                <th>Titre</th>
                                                <th>Auteur</th>
                                                <th>Genre</th>
                                                <th>Note</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($allLivres as $livre): ?>
                                                <tr>
                                                    <td>
                                                        <div class="table-cover">
                                                            <img src="<?php echo htmlspecialchars($livre['image_url']); ?>" 
                                                                 alt="<?php echo htmlspecialchars($livre['titre']); ?>">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($livre['titre']); ?></strong>
                                                        <div style="font-size: 0.8rem; color: var(--gray);">
                                                            <?php echo htmlspecialchars($livre['maison_edition']); ?>
                                                        </div>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($livre['auteur']); ?></td>
                                                    <td>
                                                        <span style="padding: 0.25rem 0.5rem; background: rgba(201, 169, 110, 0.1); border-radius: 4px; font-size: 0.8rem;">
                                                            <?php echo htmlspecialchars($livre['genre']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                                            <div style="color: var(--accent);">
                                                                <?php
                                                                $rating = $livre['notation'];
                                                                $fullStars = floor($rating);
                                                                $halfStar = ($rating - $fullStars) >= 0.5;
                                                                
                                                                for ($i = 0; $i < $fullStars; $i++) {
                                                                    echo '<i class="fas fa-star" style="font-size: 0.8rem;"></i>';
                                                                }
                                                                if ($halfStar) {
                                                                    echo '<i class="fas fa-star-half-alt" style="font-size: 0.8rem;"></i>';
                                                                }
                                                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                                for ($i = 0; $i < $emptyStars; $i++) {
                                                                    echo '<i class="far fa-star" style="font-size: 0.8rem;"></i>';
                                                                }
                                                                ?>
                                                            </div>
                                                            <span><?php echo number_format($rating, 1); ?></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-actions">
                                                            <a href="details.html?id=<?php echo $livre['id']; ?>" 
                                                               class="btn-table btn-view" title="Voir">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="admin_edit_book.php?id=<?php echo $livre['id']; ?>" 
                                                               class="btn-table btn-edit" title="Modifier">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <a href="admin.php?action=delete&id=<?php echo $livre['id']; ?>" 
                                                               class="btn-table btn-delete" 
                                                               title="Supprimer"
                                                               onclick="return confirm('Supprimer ce livre définitivement ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Panneau latéral -->
                    <div class="admin-sidebar">
                        <!-- Avis en attente -->
                        <div class="admin-section">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-comment"></i>
                                    <span>Avis en attente</span>
                                </h2>
                            </div>
                            
                            <?php if (empty($pendingReviews)): ?>
                                <div class="empty-state-admin">
                                    <div class="empty-icon-admin">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <h3>Aucun avis en attente</h3>
                                    <p>Tous les avis sont approuvés</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($pendingReviews as $review): ?>
                                    <div class="review-card-admin">
                                        <div class="review-header-admin">
                                            <div class="reviewer-info-admin">
                                                <div class="reviewer-avatar-admin">
                                                    <img src="<?php echo htmlspecialchars($review['avatar']); ?>" 
                                                         alt="<?php echo htmlspecialchars($review['prenom'] . ' ' . $review['nom']); ?>">
                                                </div>
                                                <div class="reviewer-details-admin">
                                                    <h4><?php echo htmlspecialchars($review['prenom'] . ' ' . $review['nom']); ?></h4>
                                                    <div class="review-book">
                                                        <?php echo htmlspecialchars($review['titre']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="review-rating-admin">
                                                <?php
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $review['note']) {
                                                        echo '<i class="fas fa-star"></i>';
                                                    } else {
                                                        echo '<i class="far fa-star"></i>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="review-content-admin">
                                            <?php echo nl2br(htmlspecialchars(substr($review['commentaire'], 0, 200) . '...')); ?>
                                        </div>
                                        <div class="review-actions-admin">
                                            <a href="admin.php?action=approve-review&review_id=<?php echo $review['id']; ?>" 
                                               class="btn-admin btn-primary-admin" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                                <i class="fas fa-check"></i>
                                                <span>Approuver</span>
                                            </a>
                                            <a href="admin.php?action=delete-review&review_id=<?php echo $review['id']; ?>" 
                                               class="btn-admin btn-secondary-admin" style="padding: 0.5rem 1rem; font-size: 0.9rem;"
                                               onclick="return confirm('Supprimer cet avis ?')">
                                                <i class="fas fa-times"></i>
                                                <span>Supprimer</span>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Statistiques rapides -->
                        <div class="admin-section">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <i class="fas fa-chart-pie"></i>
                                    <span>Statistiques rapides</span>
                                </h2>
                            </div>
                            
                            <div class="quick-stats">
                                <div class="quick-stat">
                                    <div class="quick-number"><?php echo number_format($stats['total_auteurs'] ?? 0, 0, ',', ' '); ?></div>
                                    <div class="quick-label">Auteurs</div>
                                </div>
                                <div class="quick-stat">
                                    <div class="quick-number"><?php echo number_format($stats['total_exemplaires'] ?? 0, 0, ',', ' '); ?></div>
                                    <div class="quick-label">Exemplaires</div>
                                </div>
                                <div class="quick-stat">
                                    <div class="quick-number"><?php echo number_format($usersStats['total_diamant'] ?? 0, 0, ',', ' '); ?></div>
                                    <div class="quick-label">Diamant</div>
                                </div>
                                <div class="quick-stat">
                                    <div class="quick-number"><?php echo number_format($usersStats['total_or'] ?? 0, 0, ',', ' '); ?></div>
                                    <div class="quick-label">Or</div>
                                </div>
                            </div>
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
        
        // Animation des statistiques
        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(element => {
                const text = element.textContent.replace(/\s/g, '');
                let target;
                
                if (text.includes('/')) {
                    // C'est une note (ex: "4.5/5")
                    const [value, max] = text.split('/');
                    target = parseFloat(value);
                } else {
                    // C'est un nombre simple
                    target = parseFloat(text);
                }
                
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    
                    if (current >= target) {
                        if (text.includes('/')) {
                            const [_, max] = text.split('/');
                            element.textContent = target.toFixed(1) + '/' + max;
                        } else {
                            element.textContent = Math.round(target).toLocaleString('fr-FR');
                        }
                        clearInterval(timer);
                    } else {
                        if (text.includes('/')) {
                            const [_, max] = text.split('/');
                            element.textContent = current.toFixed(1) + '/' + max;
                        } else {
                            element.textContent = Math.round(current).toLocaleString('fr-FR');
                        }
                    }
                }, 16);
            });
        }
        
        // Observer pour animer les stats quand elles sont visibles
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        const statsSection = document.querySelector('.admin-stats');
        if (statsSection) {
            observer.observe(statsSection);
        }
        
        // Confirmation pour les actions de suppression
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Animation pour les cartes de statistiques
        document.querySelectorAll('.stat-card-admin').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 200);
        });
        
        // Mise en évidence des lignes du tableau au survol
        document.querySelectorAll('.admin-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'var(--light)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    </script>
</body>
</html>