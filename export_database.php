<?php
// Script d'export de la base de données

session_start();
if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: index.php');
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibliotheque_online";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Récupérer toutes les tables
    $tables = array('utilisateurs', 'livres', 'liste_lecture');
    $output = "";
    
    foreach ($tables as $table) {
        // Structure de la table
        $output .= "--\n-- Structure de la table `$table`\n--\n\n";
        $output .= "DROP TABLE IF EXISTS `$table`;\n";
        
        $stmt = $conn->query("SHOW CREATE TABLE `$table`");
        $row = $stmt->fetch(PDO::FETCH_NUM);
        $output .= $row[1] . ";\n\n";
        
        // Données de la table
        $output .= "--\n-- Données de la table `$table`\n--\n\n";
        
        $stmt = $conn->query("SELECT * FROM `$table`");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $output .= "INSERT INTO `$table` VALUES(";
            for ($j = 0; $j < count($row); $j++) {
                $row[$j] = addslashes($row[$j]);
                $row[$j] = str_replace("\n", "\\n", $row[$j]);
                if (isset($row[$j])) {
                    $output .= "'" . $row[$j] . "'";
                } else {
                    $output .= "NULL";
                }
                if ($j < (count($row) - 1)) {
                    $output .= ',';
                }
            }
            $output .= ");\n";
        }
        $output .= "\n\n";
    }
    
    // En-tête HTTP pour téléchargement
    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="bibliotheque_backup_' . date('Y-m-d') . '.sql"');
    
    echo $output;
    
} catch(PDOException $e) {
    echo "Erreur: " . $e->getMessage();
}
?>