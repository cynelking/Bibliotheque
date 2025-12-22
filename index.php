<?php
require_once 'database.php';

// Rediriger si l'utilisateur est déjà connecté
if (isset($_SESSION['utilisateur_id'])) {
    header('Location: search.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en Ligne - Accueil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-book"></i> Bibliothèque en Ligne</h1>
            <p class="subtitle">Découvrez, lisez et partagez vos livres préférés</p>
        </header>
        
        <main class="login-container">
            <div class="welcome-section">
                <h2>Bienvenue à la Bibliothèque en Ligne</h2>
                <p>Accédez à notre vaste collection de livres numériques gratuitement.</p>
                <div class="features">
                    <div class="feature">
                        <i class="fas fa-search"></i>
                        <h3>Recherche Avancée</h3>
                        <p>Trouvez rapidement les livres qui vous intéressent</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-book-open"></i>
                        <h3>Lecture en Ligne</h3>
                        <p>Lisez vos livres préférés directement depuis votre navigateur</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-heart"></i>
                        <h3>Liste de Lecture</h3>
                        <p>Créez votre liste personnelle de livres à lire</p>
                    </div>
                </div>
            </div>
            
            <div class="login-form">
                <h2><i class="fas fa-sign-in-alt"></i> Connexion</h2>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($_GET['success']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email" required placeholder="votre@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="mot_de_passe"><i class="fas fa-lock"></i> Mot de passe</label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="Votre mot de passe">
                    </div>
                    
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </button>
                </form>
                
                <div class="demo-credentials">
                    <h4><i class="fas fa-info-circle"></i> Identifiants de démonstration</h4>
                    <p>Email: <strong>admin@bibliotheque.com</strong></p>
                    <p>Mot de passe: <strong>admin123</strong></p>
                </div>
                
                <div class="register-link">
                    <p>Pas encore de compte? <a href="register.php">S'inscrire ici</a></p>
                </div>
            </div>
        </main>
        
        <footer>
            <p>Programme D-CLIC de l'Organisation internationale de la Francophonie</p>
            <p>Formations aux métiers du numérique</p>
        </footer>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="script.js" defer></script>
</body>
</html>