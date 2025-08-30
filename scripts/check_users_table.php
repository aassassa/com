<?php
declare(strict_types=1);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

// Initialize database connection
$db = Database::getConnection();

try {
    // Check if users table exists
    $tableExists = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn();
    
    if (!$tableExists) {
        echo "Creating users table...\n";
        $db->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'user',
                is_active INTEGER NOT NULL DEFAULT 1,
                last_login TEXT,
                email_verified_at TEXT,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");
        echo "Users table created successfully.\n";
    } else {
        echo "Users table already exists. Checking structure...\n";
        
        // Check for required columns
        $requiredColumns = [
            'id', 'name', 'email', 'password', 'role', 
            'is_active', 'last_login', 'email_verified_at',
            'created_at', 'updated_at'
        ];
        
        $stmt = $db->query("PRAGMA table_info(users)");
        $existingColumns = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
        
        $missingColumns = array_diff($requiredColumns, $existingColumns);
        
        if (!empty($missingColumns)) {
            echo "Adding missing columns: " . implode(', ', $missingColumns) . "\n";
            
            foreach ($missingColumns as $column) {
                $type = match($column) {
                    'id' => 'INTEGER PRIMARY KEY AUTOINCREMENT',
                    'name', 'email', 'password', 'role' => 'TEXT NOT NULL',
                    'is_active' => 'INTEGER NOT NULL DEFAULT 1',
                    'last_login', 'email_verified_at', 'created_at', 'updated_at' => 'TEXT',
                    default => 'TEXT'
                };
                
                if ($column === 'email') {
                    $db->exec("CREATE UNIQUE INDEX IF NOT EXISTS idx_users_email ON users(email)");
                }
                
                $db->exec("ALTER TABLE users ADD COLUMN $column $type");
                echo "Added column: $column\n";
            }
        } else {
            echo "All required columns exist in the users table.\n";
        }
    }
    
    // Check if there are any users
    $userCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "Total users in database: $userCount\n";
    
    if ($userCount > 0) {
        // Show first user as sample
        $user = $db->query("SELECT id, name, email, role, is_active FROM users LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        echo "Sample user: " . print_r($user, true) . "\n";
    }
    
    echo "Database check completed successfully.\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
