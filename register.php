<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (empty($nom) || empty($email) || empty($mot_de_passe) || empty($confirm)) {
        header('Location: register.php?error=Tous les champs sont requis');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: register.php?error=Email invalide');
        exit();
    }

    if ($mot_de_passe !== $confirm) {
        header('Location: register.php?error=Les mots de passe ne correspondent pas');
        exit();
    }

    // Vérifier si l'email existe déjà
    $sql = "SELECT id FROM utilisateurs WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header('Location: register.php?error=Un compte existe déjà pour cet email');
        exit();
    }

    // Insérer l'utilisateur
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nom, $email, $hash]);

    header('Location: index.php?success=Compte créé avec succès. Connectez-vous.');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - Bibliothèque en Ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-book"></i> Inscription</h1>
        </header>

        <main class="login-container">
            <div class="login-form">
                <?php if (isset($_GET['error'])): ?>
                    <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm">Confirmer le mot de passe</label>
                        <input type="password" id="confirm" name="confirm" required>
                    </div>
                    <button type="submit" class="btn-submit">S'inscrire</button>
                </form>

                <p>Déjà inscrit ? <a href="index.php">Se connecter</a></p>
            </div>
        </main>

        <footer>
            <p>&copy; Bibliothèque en Ligne</p>
        </footer>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="script.js" defer></script>
</body>
</html>
