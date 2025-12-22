<?php
// init_database.php - Script d'initialisation complet

$servername = "localhost";
$username = "phpmyadmin";
$password = "monmotdepasse";

try {
    // 1. Connexion au serveur MySQL
    $conn = new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Initialisation de la Base de Données</h2>";
    
    // 2. Créer la base de données
    $conn->exec("CREATE DATABASE IF NOT EXISTS bibliotheque_online 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Base de données 'bibliotheque_online' créée</p>";
    
    // 3. Utiliser la base de données
    $conn->exec("USE bibliotheque_online");
    
    // 4. Table utilisateurs
    $conn->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        mot_de_passe VARCHAR(255) NOT NULL,
        date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "<p style='color: green;'>✅ Table 'utilisateurs' créée</p>";
    
    // 5. Table livres
    $conn->exec("CREATE TABLE IF NOT EXISTS livres (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(100) NOT NULL,
        auteur VARCHAR(100) NOT NULL,
        description TEXT,
        maison_edition VARCHAR(100),
        nombre_exemplaires INT DEFAULT 1,
        image_url VARCHAR(500),
        livre_url VARCHAR(500),
        date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    echo "<p style='color: green;'>✅ Table 'livres' créée</p>";
    
    // 6. Table liste_lecture
    $conn->exec("CREATE TABLE IF NOT EXISTS liste_lecture (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_livre INT,
        id_utilisateur INT,
        date_ajout DATE,
        FOREIGN KEY (id_livre) REFERENCES livres(id) ON DELETE CASCADE,
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    echo "<p style='color: green;'>✅ Table 'liste_lecture' créée</p>";
    
    // 7. GÉNÉRER LE HASH POUR 'admin123'
    $mot_de_passe_hash = password_hash('admin123', PASSWORD_DEFAULT);
    echo "<p style='color: blue;'>🔐 Hash généré pour 'admin123' : " . substr($mot_de_passe_hash, 0, 30) . "...</p>";
    
    // 8. Insérer l'utilisateur admin avec le hash
    $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) 
            VALUES ('Administrateur', 'admin@bibliotheque.com', ?)
            ON DUPLICATE KEY UPDATE mot_de_passe = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$mot_de_passe_hash, $mot_de_passe_hash]);
    echo "<p style='color: green;'>✅ Utilisateur administrateur créé</p>";
    
    // 9. Insérer des livres d'exemple
    $livres = [
        ['Les Misérables', 'Victor Hugo', 'Roman historique français qui se déroule au début du XIXe siècle.', 'Hachette', 5, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400', 'https://www.gutenberg.org/ebooks/135'],
        ['Le Petit Prince', 'Antoine de Saint-Exupéry', 'Conte philosophique sous l\'apparence d\'un livre pour enfants.', 'Gallimard', 3, 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?w=400', 'https://www.gutenberg.org/ebooks/35709'],
        ['1984', 'George Orwell', 'Roman dystopique publié en 1949 qui décrit une société totalitaire.', 'Secker & Warburg', 4, 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400', 'https://www.gutenberg.org/ebooks/2734'],
        ['L\'Étranger', 'Albert Camus', 'Roman philosophique publié en 1942, œuvre majeure de la littérature du XXe siècle.', 'Gallimard', 2, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400', 'https://www.gutenberg.org/ebooks/3825'],
        ['Madame Bovary', 'Gustave Flaubert', 'Roman réaliste publié en 1857, portrait d\'une femme insatisfaite de sa vie.', 'Michel Lévy Frères', 3, 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400', 'https://www.gutenberg.org/ebooks/2413'],
        ['Le Comte de Monte-Cristo', 'Alexandre Dumas', 'Roman d\'aventures publié en 1844-1846.', 'Baudry', 4, 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=400', 'https://www.gutenberg.org/ebooks/1184']
    ];
    
    $count = 0;
    foreach ($livres as $livre) {
        $sql = "INSERT IGNORE INTO livres (titre, auteur, description, maison_edition, nombre_exemplaires, image_url, livre_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute($livre);
        $count++;
    }
    echo "<p style='color: green;'>✅ $count livres d'exemple insérés</p>";
    
    // 10. Message final
    echo "<div style='margin-top: 30px; padding: 20px; background-color: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;'>";
    echo "<h3 style='color: #155724;'>🎉 Base de données initialisée avec succès !</h3>";
    echo "<p><strong>Identifiants de test :</strong></p>";
    echo "<p>📧 Email : <code style='background: #f8f9fa; padding: 5px; border-radius: 3px;'>admin@bibliotheque.com</code></p>";
    echo "<p>🔐 Mot de passe : <code style='background: #f8f9fa; padding: 5px; border-radius: 3px;'>admin123</code></p>";
    echo "<p><a href='index.php' style='display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>👉 Accéder au site</a></p>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "<div style='color: red; padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px;'>";
    echo "<h3>❌ Erreur lors de l'initialisation</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Vérifiez que :</p>";
    echo "<ul>";
    echo "<li>MySQL est démarré dans XAMPP/WAMP</li>";
    echo "<li>Le serveur MySQL écoute sur localhost</li>";
    echo "<li>Les identifiants MySQL sont corrects</li>";
    echo "</ul>";
    echo "</div>";
}
?>