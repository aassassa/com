<?php
declare(strict_types=1);

// Afficher les erreurs
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Définir le chemin de la base de données
$dbPath = __DIR__ . '/../data/crm.sqlite';

echo "=== Test de connexion à la base de données SQLite ===\n";
echo "Chemin de la base de données : $dbPath\n\n";

// Vérifier si le fichier existe
if (!file_exists($dbPath)) {
    die("❌ Erreur : Le fichier de base de données n'existe pas.\n");
}

// Vérifier les permissions
echo "Permissions du fichier : " . substr(sprintf('%o', fileperms($dbPath)), -4) . "\n";

try {
    // Essayer de se connecter à la base de données
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connexion réussie à la base de données SQLite.\n";
    
    // Afficher la version de SQLite
    $version = $pdo->query('SELECT sqlite_version()')->fetchColumn();
    echo "Version de SQLite : $version\n\n";
    
    // Lister les tables
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "Aucune table trouvée dans la base de données.\n";
    } else {
        echo "=== Tables disponibles (" . count($tables) . ") ===\n";
        
        foreach ($tables as $table) {
            echo "\nTable : $table\n";
            echo str_repeat("-", 50) . "\n";
            
            try {
                // Afficher la structure de la table
                $columns = $pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
                
                echo "Colonnes :\n";
                foreach ($columns as $col) {
                    echo "- " . $col['name'] . " (" . $col['type'] . ")" . 
                         ($col['pk'] ? ' [PRIMARY KEY]' : '') . 
                         ($col['notnull'] ? ' [NOT NULL]' : '') . 
                         (isset($col['dflt_value']) ? ' [DEFAULT: ' . $col['dflt_value'] . ']' : '') . "\n";
                }
                
                // Afficher le nombre d'enregistrements
                $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
                echo "\nNombre d'enregistrements : $count\n";
                
                // Afficher un aperçu des données (max 3 lignes)
                if ($count > 0) {
                    $data = $pdo->query("SELECT * FROM $table LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
                    echo "\nAperçu des données :\n";
                    print_r($data);
                }
                
            } catch (Exception $e) {
                echo "Erreur lors de la lecture de la table $table : " . $e->getMessage() . "\n";
            }
            
            echo "\n" . str_repeat("=", 60) . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "❌ Erreur de connexion à la base de données : " . $e->getMessage() . "\n";
    
    // Vérifier les permissions du répertoire
    $dir = dirname($dbPath);
    if (!is_writable($dir)) {
        echo "\nLe répertoire $dir n'est pas accessible en écriture.\n";
        echo "Permissions du répertoire : " . substr(sprintf('%o', fileperms($dir)), -4) . "\n";
    }
    
    if (!is_writable($dbPath)) {
        echo "\nLe fichier $dbPath n'est pas accessible en écriture.\n";
    }
}

echo "\n=== Test terminé ===\n";
?>
