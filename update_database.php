<?php
// Script pour mettre à jour la structure de la base de données

require_once 'database.php';

$updates_applied = [];

try {
    // Ajouter la table contacts si elle n'existe pas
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
    $updates_applied[] = "Table 'contacts' créée";
    
    // Ajouter la colonne date_ajout à la table livres si elle n'existe pas
    $sql = "SHOW COLUMNS FROM livres LIKE 'date_ajout'";
    $stmt = $conn->query($sql);
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE livres ADD COLUMN date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
        $conn->exec($sql);
        $updates_applied[] = "Colonne 'date_ajout' ajoutée à la table 'livres'";
    }
    
    // Ajouter la colonne date_inscription à la table utilisateurs
    $sql = "SHOW COLUMNS FROM utilisateurs LIKE 'date_inscription'";
    $stmt = $conn->query($sql);
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE utilisateurs ADD COLUMN date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
        $conn->exec($sql);
        $updates_applied[] = "Colonne 'date_inscription' ajoutée à la table 'utilisateurs'";
    }
    
    // Corriger le nom de la colonne dans liste_lecture
    $sql = "SHOW COLUMNS FROM liste_lecture LIKE 'date_ajout'";
    $stmt = $conn->query($sql);
    if ($stmt->rowCount() == 0) {
        $sql = "ALTER TABLE liste_lecture CHANGE COLUMN date_emprunt date_ajout DATE";
        $conn->exec($sql);
        $updates_applied[] = "Colonne 'date_emprunt' renommée en 'date_ajout'";
    }
    
    echo "<h2>Mise à jour de la base de données</h2>";
    if (count($updates_applied) > 0) {
        echo "<div class='success-message'>";
        echo "<h3>Mises à jour appliquées:</h3>";
        echo "<ul>";
        foreach ($updates_applied as $update) {
            echo "<li>$update</li>";
        }
        echo "</ul>";
        echo "</div>";
    } else {
        echo "<div class='success-message'>La base de données est déjà à jour.</div>";
    }
    
    echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
    
} catch(PDOException $e) {
    echo "<div class='error-message'>Erreur: " . $e->getMessage() . "</div>";
}
?>