<?php
require_once 'database.php';

$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $sujet = trim($_POST['sujet']);
    $message = trim($_POST['message']);
    
    // Validation
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $error = 'Tous les champs sont requis.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } else {
        // Simuler l'envoi d'email
        $to = "delicoifrogo@gmail.com";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $email_body = "
        <html>
        <head>
            <title>Contact Bibliothèque en Ligne</title>
        </head>
        <body>
            <h2>Nouveau message de contact</h2>
            <p><strong>Nom:</strong> $nom</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Sujet:</strong> $sujet</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        </body>
        </html>
        ";
        
        // Dans un environnement réel, utiliser mail() ou une bibliothèque
        $message_sent = true;
        
        // Enregistrer dans la base de données
        try {
            $sql = "INSERT INTO contacts (nom, email, sujet, message, date_envoi) 
                    VALUES (?, ?, ?, ?, NOW())";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$nom, $email, $sujet, $message]);
        } catch(Exception $e) {
            // Ignorer l'erreur si la table n'existe pas
        }
    }
}

// Créer la table contacts si elle n'existe pas
try {
    $sql = "CREATE TABLE IF NOT EXISTS contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        sujet VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
        lu BOOLEAN DEFAULT FALSE
    )";
    $conn->exec($sql);
} catch(Exception $e) {
    // Table peut déjà exister
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Bibliothèque en Ligne</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-envelope"></i> Contactez-nous</h1>
            <div class="user-info">
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Accueil</a>
                <?php if (isset($_SESSION['utilisateur_id'])): ?>
                    <a href="search.php" class="btn-admin"><i class="fas fa-search"></i> Recherche</a>
                <?php endif; ?>
            </div>
        </header>
        
        <main>
            <div class="contact-container" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
                
                <?php if ($message_sent): ?>
                    <div class="success-message" style="margin-bottom: 30px;">
                        <i class="fas fa-check-circle"></i> 
                        Votre message a été envoyé avec succès! Nous vous répondrons dans les plus brefs délais.
                    </div>
                    <div style="text-align: center; margin-top: 30px;">
                        <a href="index.php" class="btn-login" style="width: auto; display: inline-block; padding: 12px 30px;">
                            <i class="fas fa-home"></i> Retour à l'accueil
                        </a>
                    </div>
                <?php else: ?>
                    
                    <?php if ($error): ?>
                        <div class="error-message" style="margin-bottom: 20px;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="contact-info" style="margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                        <h3><i class="fas fa-info-circle"></i> Informations de contact</h3>
                        <p><i class="fas fa-envelope"></i> <strong>Email:</strong> delicoifrogo@gmail.com</p>
                        <p><i class="fas fa-phone"></i> <strong>Téléphone:</strong> (+228) 719 987 05</p>
                        <p><i class="fas fa-map-marker-alt"></i> <strong>Adresse:</strong> Programme D-CLIC OIF</p>
                    </div>
                    
                    <form method="POST" action="contact.php">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nom"><i class="fas fa-user"></i> Nom complet *</label>
                                <input type="text" id="nom" name="nom" required 
                                       value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                                <input type="email" id="email" name="email" required 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="sujet"><i class="fas fa-tag"></i> Sujet *</label>
                            <input type="text" id="sujet" name="sujet" required 
                                   value="<?php echo isset($_POST['sujet']) ? htmlspecialchars($_POST['sujet']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="message"><i class="fas fa-comment"></i> Message *</label>
                            <textarea id="message" name="message" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>Bibliothèque en Ligne &copy; 2024 - Programme D-CLIC OIF</p>
        </footer>
    </div>
</body>
</html>