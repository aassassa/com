<?php
declare(strict_types=1);

// Script de mise à jour de la base de données
// Ajoute les nouvelles tables pour l'authentification et les utilisateurs

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/config/config.php';

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Database;

$pdo = Database::getConnection();

echo "🔄 Mise à jour de la base de données...\n\n";

try {
    // 1. Table des utilisateurs
    echo "📝 Création de la table 'users'...\n";
    // Vérifier si la table users existe déjà
    $tableExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn();
    
    if ($tableExists) {
        // Ajouter la colonne email_verified_at si elle n'existe pas
        $columns = $pdo->query("PRAGMA table_info(users)")->fetchAll();
        $hasEmailVerifiedAt = false;
        foreach ($columns as $column) {
            if ($column['name'] === 'email_verified_at') {
                $hasEmailVerifiedAt = true;
                break;
            }
        }
        
        if (!$hasEmailVerifiedAt) {
            $pdo->exec('ALTER TABLE users ADD COLUMN email_verified_at TEXT;');
            echo "✅ Colonne 'email_verified_at' ajoutée à la table 'users'\n";
        } else {
            echo "ℹ️ La colonne 'email_verified_at' existe déjà dans 'users'\n";
        }
    } else {
        // Créer la table users avec toutes les colonnes nécessaires
        $pdo->exec('CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            role TEXT NOT NULL CHECK(role IN ("admin","agent")),
            is_active INTEGER NOT NULL DEFAULT 1,
            last_login TEXT,
            email_verified_at TEXT,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );');
        echo "✅ Table 'users' créée avec succès\n";
    }
    echo "✅ Table 'users' créée/mise à jour\n\n";

    // 2. Table des sessions (pour l'authentification)
    echo "🔐 Création de la table 'sessions'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS sessions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        session_id TEXT NOT NULL UNIQUE,
        ip_address TEXT,
        user_agent TEXT,
        payload TEXT NOT NULL,
        last_activity INTEGER NOT NULL,
        expires_at TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );');
    echo "✅ Table 'sessions' créée/mise à jour\n\n";
    
    // Créer un index sur la colonne session_id
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_sessions_session_id ON sessions(session_id);');
    echo "✅ Index sur 'sessions.session_id' créé/mis à jour\n\n";

    // 3. Table des permissions (pour les rôles)
    echo "🔑 Création de la table 'permissions'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS permissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        role TEXT NOT NULL,
        resource TEXT NOT NULL,
        action TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(role, resource, action)
    );');
    echo "✅ Table 'permissions' créée/mise à jour\n\n";

    // 4. Table des activités (pour le dashboard)
    echo "📊 Création de la table 'activities'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS activities (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        type TEXT NOT NULL,
        title TEXT NOT NULL,
        description TEXT,
        metadata TEXT,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    );');
    echo "✅ Table 'activities' créée/mise à jour\n\n";
    
    // 5. Table des réinitialisations de mot de passe
    echo "🔐 Création de la table 'password_resets'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS password_resets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL,
        token TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        expires_at TEXT NOT NULL
    );');
    echo "✅ Table 'password_resets' créée/mise à jour\n\n";
    
    // Créer un index sur la colonne email de password_resets
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_password_resets_email ON password_resets(email);');
    echo "✅ Index sur 'password_resets.email' créé/mis à jour\n\n";

    // 5. Vérifier si la table messages existe avant de la mettre à jour
    $messagesTableExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='messages'")->fetchColumn();
    
    if ($messagesTableExists) {
        echo "💬 Mise à jour de la table 'messages'...\n";
        
        // Vérifier si la colonne user_id existe déjà
        $columns = $pdo->query("PRAGMA table_info(messages)")->fetchAll();
        $hasUserId = false;
        foreach ($columns as $column) {
            if ($column['name'] === 'user_id') {
                $hasUserId = true;
                break;
            }
        }
        
        if (!$hasUserId) {
            $pdo->exec('ALTER TABLE messages ADD COLUMN user_id INTEGER REFERENCES users(id);');
            echo "✅ Colonne 'user_id' ajoutée à la table 'messages'\n";
        } else {
            echo "ℹ️ Colonne 'user_id' existe déjà dans 'messages'\n";
        }
        
        echo "✅ Table 'messages' mise à jour\n\n";
    } else {
        echo "ℹ️ La table 'messages' n'existe pas encore, elle sera créée lors de sa première utilisation\n\n";
    }

    // 6. Vérifier si la table conversations existe avant de la mettre à jour
    $conversationsTableExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='conversations'")->fetchColumn();
    
    if ($conversationsTableExists) {
        echo "💭 Mise à jour de la table 'conversations'...\n";
        
        // Vérifier si la colonne assigned_agent_id existe déjà
        $columns = $pdo->query("PRAGMA table_info(conversations)")->fetchAll();
        $hasAssignedAgent = false;
        foreach ($columns as $column) {
            if ($column['name'] === 'assigned_agent_id') {
                $hasAssignedAgent = true;
                break;
            }
        }
        
        if (!$hasAssignedAgent) {
            $pdo->exec('ALTER TABLE conversations ADD COLUMN assigned_agent_id INTEGER REFERENCES users(id);');
            echo "✅ Colonne 'assigned_agent_id' ajoutée à la table 'conversations'\n";
        } else {
            echo "ℹ️ Colonne 'assigned_agent_id' existe déjà dans 'conversations'\n";
        }
        
        echo "✅ Table 'conversations' mise à jour\n\n";
    } else {
        echo "ℹ️ La table 'conversations' n'existe pas encore, elle sera créée lors de sa première utilisation\n\n";
    }

    // 7. Création de la table 'contacts' si elle n'existe pas
    echo "📇 Création de la table 'contacts'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT,
        company TEXT,
        notes TEXT,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE(phone, email)
    );');
    echo "✅ Table 'contacts' créée/mise à jour\n\n";

    // 8. Création de la table 'conversations' si elle n'existe pas
    echo "💬 Création de la table 'conversations'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS conversations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        contact_id INTEGER NOT NULL,
        status TEXT NOT NULL DEFAULT \'open\',
        subject TEXT,
        last_message TEXT,
        last_message_at TEXT,
        assigned_agent_id INTEGER,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_agent_id) REFERENCES users(id) ON DELETE SET NULL
    );');
    echo "✅ Table 'conversations' créée/mise à jour\n\n";

    // 9. Création de la table 'messages' si elle n'existe pas
    echo "📨 Création de la table 'messages'...\n";
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        conversation_id INTEGER NOT NULL,
        user_id INTEGER,
        content TEXT NOT NULL,
        direction TEXT NOT NULL CHECK(direction IN (\'in\', \'out\')),
        status TEXT NOT NULL DEFAULT \'sent\',
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    );');
    echo "✅ Table 'messages' créée/mise à jour\n\n";

    // 10. Insertion des données de base
    echo "👥 Insertion des utilisateurs de base...\n";
    
    // Vérifier si l'admin existe déjà
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute(['admin@crm.com']);
    $adminExists = $stmt->fetchColumn() > 0;
    
    if (!$adminExists) {
        $pdo->exec("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (
            'Administrateur',
            'admin@crm.com',
            '" . password_hash('password', PASSWORD_DEFAULT) . "',
            'admin',
            datetime('now'),
            datetime('now')
        );");
        echo "✅ Utilisateur admin créé\n";
    } else {
        echo "ℹ️ Utilisateur admin existe déjà\n";
    }
    
    // Créer un agent de test
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute(['agent@crm.com']);
    $agentExists = $stmt->fetchColumn() > 0;
    
    if (!$agentExists) {
        $pdo->exec("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (
            'Agent Test',
            'agent@crm.com',
            '" . password_hash('password', PASSWORD_DEFAULT) . "',
            'agent',
            datetime('now'),
            datetime('now')
        );");
        echo "✅ Utilisateur agent créé\n";
    } else {
        echo "ℹ️ Utilisateur agent existe déjà\n";
    }
    
    echo "✅ Utilisateurs de base créés\n\n";

    // 11. Insertion des permissions de base
    echo "🔐 Insertion des permissions de base...\n";
    
    $permissions = [
        ['admin', 'users', 'read'],
        ['admin', 'users', 'write'],
        ['admin', 'users', 'delete'],
        ['admin', 'conversations', 'read'],
        ['admin', 'conversations', 'write'],
        ['admin', 'conversations', 'delete'],
        ['admin', 'dashboard', 'read'],
        ['admin', 'reports', 'read'],
        ['agent', 'conversations', 'read'],
        ['agent', 'conversations', 'write'],
        ['agent', 'contacts', 'read'],
        ['agent', 'contacts', 'write']
    ];
    
    foreach ($permissions as $perm) {
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO permissions (role, resource, action, created_at) VALUES (?, ?, ?, datetime("now"))');
        $stmt->execute($perm);
    }
    
    echo "✅ Permissions de base créées\n\n";

    echo "🎉 Mise à jour de la base de données terminée avec succès !\n\n";
    
    echo "📋 Résumé des modifications :\n";
    echo "  • Table 'users' créée\n";
    echo "  • Table 'sessions' créée\n";
    echo "  • Table 'permissions' créée\n";
    echo "  • Table 'activities' créée\n";
    echo "  • Table 'messages' mise à jour\n";
    echo "  • Table 'conversations' mise à jour\n";
    echo "  • Table 'contacts' créée\n";
    echo "  • Utilisateurs de base créés\n";
    echo "  • Permissions configurées\n\n";
    
    echo "🔑 Identifiants de test :\n";
    echo "  • Admin: admin@crm.com / password\n";
    echo "  • Agent: agent@crm.com / password\n\n";
    
    echo "🚀 Vous pouvez maintenant tester l'authentification !\n";

} catch (Exception $e) {
    echo "❌ Erreur lors de la mise à jour : " . $e->getMessage() . "\n";
    echo "Stack trace :\n" . $e->getTraceAsString() . "\n";
}
