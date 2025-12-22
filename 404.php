<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée - Bibliothèque en Ligne</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-book"></i> Bibliothèque en Ligne</h1>
        </header>
        
        <main style="text-align: center; padding: 50px 20px;">
            <div style="font-size: 8rem; color: #667eea; margin-bottom: 20px;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            
            <h2 style="color: #2c3e50; margin-bottom: 20px;">Erreur 404</h2>
            <p style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 30px;">
                La page que vous recherchez n'existe pas ou a été déplacée.
            </p>
            
            <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="btn-back" style="padding: 12px 24px;">
                    <i class="fas fa-home"></i> Page d'accueil
                </a>
                
                <?php if (isset($_SESSION['utilisateur_id'])): ?>
                    <a href="search.php" class="btn-admin" style="padding: 12px 24px;">
                        <i class="fas fa-search"></i> Rechercher des livres
                    </a>
                <?php endif; ?>
                
                <a href="javascript:history.back()" class="btn-wishlist" style="padding: 12px 24px;">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </main>
        
        <footer>
            <p>Bibliothèque en Ligne &copy; 2024 - Programme D-CLIC OIF</p>
        </footer>
    </div>
</body>
</html>