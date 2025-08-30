<?php
// Script to check and fix database schema

// Include the configuration
require_once __DIR__ . '/../config/config.php';

// Database connection
try {
    $dbPath = __DIR__ . '/../data/crm.sqlite';
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Vérification de la base de données ===\n";
    
    // Check if database file is writable
    if (!is_writable($dbPath)) {
        die("ERREUR: Le fichier de base de données n'est pas accessible en écriture: $dbPath\n");
    }
    
    // Check if users table exists
    $stmt = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
    $tableExists = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$tableExists) {
        echo "Création de la table 'users'...\n";
        $db->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'user',
                is_active INTEGER NOT NULL DEFAULT 1,
                email_verified_at TEXT DEFAULT NULL,
                remember_token TEXT DEFAULT NULL,
                created_at TEXT NOT NULL,
                updated_at TEXT NOT NULL
            )
        ");
        echo "Table 'users' créée avec succès.\n";
    } else {
        echo "La table 'users' existe déjà. Vérification des colonnes...\n";
        
        // Required columns and their definitions
        $requiredColumns = [
            'id' => 'INTEGER PRIMARY KEY AUTOINCREMENT',
            'name' => 'TEXT NOT NULL',
            'email' => 'TEXT UNIQUE NOT NULL',
            'password' => 'TEXT NOT NULL',
            'role' => 'TEXT NOT NULL DEFAULT \'user\'',
            'is_active' => 'INTEGER NOT NULL DEFAULT 1',
            'email_verified_at' => 'TEXT',
            'remember_token' => 'TEXT',
            'created_at' => 'TEXT NOT NULL',
            'updated_at' => 'TEXT NOT NULL'
        ];
        
        // Get existing columns
        $stmt = $db->query("PRAGMA table_info(users)");
        $existingColumns = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $existingColumns[$row['name']] = $row;
        }
        
        // Check and add missing columns
        foreach ($requiredColumns as $column => $definition) {
            if (!array_key_exists($column, $existingColumns)) {
                echo "Ajout de la colonne manquante: $column...\n";
                $db->exec("ALTER TABLE users ADD COLUMN $column $definition");
                echo "Colonne '$column' ajoutée avec succès.\n";
            }
        }
        
        echo "Vérification des colonnes terminée.\n";
    }
    
    // Check if there are any users
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    if ($count == 0) {
        echo "\n=== Création d'un utilisateur administrateur par défaut ===\n";
        $password = password_hash('admin123', PASSWORD_BCRYPT, ['cost' => 12]);
        $now = date('Y-m-d H:i:s');
        
        try {
            $stmt = $db->prepare("
                INSERT INTO users (name, email, password, role, is_active, created_at, updated_at)
                VALUES (:name, :email, :password, :role, 1, :created_at, :updated_at)
            ");
            
            $stmt->execute([
                'name' => 'Administrateur',
                'email' => 'admin@example.com',
                'password' => $password,
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now
            ]);
            
            echo "Utilisateur administrateur créé avec succès.\n";
            echo "Email: admin@example.com\n";
            echo "Mot de passe: admin123\n";
            echo "\n!!! IMPORTANT: Changez ce mot de passe après votre première connexion !!!\n";
            
        } catch (PDOException $e) {
            echo "ERREUR lors de la création de l'utilisateur administrateur: " . $e->getMessage() . "\n";
        }
    } else {
        echo "\nNombre d'utilisateurs dans la base de données: $count\n";
    }
    
    echo "\n=== Vérification terminée avec succès ===\n";
    
} catch (PDOException $e) {
    die("ERREUR de base de données: " . $e->getMessage() . "\n");
}

echo "\nExécution terminée.\n";
