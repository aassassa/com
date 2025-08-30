<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

try {
    echo "Tentative de connexion à la base de données...\n";
    echo "Chemin de la base de données : " . DB_DATABASE . "\n\n";
    
    // Vérifier si le fichier existe
    if (!file_exists(DB_DATABASE)) {
        throw new Exception("Le fichier de base de données n'existe pas à l'emplacement : " . DB_DATABASE);
    }
    
    // Vérifier si le fichier est accessible en lecture/écriture
    if (!is_readable(DB_DATABASE) || !is_writable(DB_DATABASE)) {
        throw new Exception("Le fichier de base de données n'est pas accessible en lecture/écriture : " . DB_DATABASE);
    }
    
    // Tester la connexion
    $pdo = Database::getConnection();
    
    // Vérifier la version de SQLite
    $sqliteVersion = $pdo->query('SELECT sqlite_version()')->fetchColumn();
    echo "✓ Connexion réussie à SQLite version : " . $sqliteVersion . "\n";
    
    // Lister les tables
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%';")->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "Aucune table trouvée dans la base de données.\n";
    } else {
        echo "\nTables disponibles (" . count($tables) . ") :\n";
        foreach ($tables as $table) {
            echo "- " . $table . "\n";
            
            // Afficher les colonnes de chaque table
            $columns = $pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($columns as $column) {
                echo "  - " . $column['name'] . " (" . $column['type'] . ")" . 
                     ($column['pk'] ? ' [PRIMARY KEY]' : '') . 
                     ($column['notnull'] ? ' [NOT NULL]' : '') . 
                     (isset($column['dflt_value']) ? ' [DEFAULT: ' . $column['dflt_value'] . ']' : '') . "\n";
            }
            echo "\n";
        }
    }
    
    // Vérifier la table users
    if (in_array('users', $tables)) {
        $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        echo "\nNombre d'utilisateurs dans la table 'users' : " . $userCount . "\n";
        
        if ($userCount > 0) {
            $users = $pdo->query("SELECT id, name, email, role, is_active FROM users LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
            echo "\nExemple d'utilisateurs :\n";
            foreach ($users as $user) {
                echo "- ID: " . $user['id'] . ", Nom: " . $user['name'] . ", Email: " . $user['email'] . 
                     ", Rôle: " . $user['role'] . ", Actif: " . ($user['is_active'] ? 'Oui' : 'Non') . "\n";
            }
        }
    } else {
        echo "\nLa table 'users' n'existe pas dans la base de données.\n";
    }
    
} catch (Exception $e) {
    echo "\nERREUR : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . " (ligne " . $e->getLine() . ")\n";
    echo "\nDétails de l'erreur PDO :\n";
    if (isset($pdo)) {
        echo "Code d'erreur : " . $pdo->errorCode() . "\n";
        $errorInfo = $pdo->errorInfo();
        echo "Message d'erreur : " . ($errorInfo[2] ?? 'Inconnu') . "\n";
    }
    
    // Vérifier les permissions du fichier
    if (file_exists(DB_DATABASE)) {
        echo "\nPermissions du fichier " . DB_DATABASE . " : " . substr(sprintf('%o', fileperms(DB_DATABASE)), -4) . "\n";
        echo "Propriétaire : " . posix_getpwuid(fileowner(DB_DATABASE))['name'] . "\n";
        echo "Groupe : " . posix_getgrgid(filegroup(DB_DATABASE))['name'] . "\n";
    }
    
    exit(1);
}

echo "\nVérification terminée avec succès.\n";
?>
