<?php
declare(strict_types=1);

// Script de test des redirections du dashboard
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/app/Helpers/helpers.php';

// Simple PSR-4 like autoload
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

echo "🧪 Test des redirections du dashboard\n";
echo "====================================\n\n";

try {
    // Connexion à la base de données
    $pdo = Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier les utilisateurs et leurs rôles
    $stmt = $pdo->query('SELECT id, name, email, role, is_active FROM users ORDER BY id');
    $users = $stmt->fetchAll();
    
    echo "\n👥 Utilisateurs dans la base :\n";
    foreach ($users as $user) {
        $status = $user['is_active'] ? '✅ Actif' : '❌ Inactif';
        echo "   - ID {$user['id']}: {$user['name']} ({$user['email']}) - Rôle: {$user['role']} - {$status}\n";
    }
    
    // Vérifier les routes d'administration
    echo "\n🔗 Routes d'administration disponibles :\n";
    $adminRoutes = [
        '/admin' => 'Dashboard principal admin',
        '/admin/users' => 'Gestion des utilisateurs',
        '/admin/conversations' => 'Supervision des conversations',
        '/admin/settings' => 'Paramètres système',
        '/admin/reports' => 'Rapports et statistiques'
    ];
    
    foreach ($adminRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    // Vérifier les routes WhatsApp pour les agents
    echo "\n📱 Routes WhatsApp pour les agents :\n";
    $whatsappRoutes = [
        '/whatsapp' => 'Interface principale WhatsApp',
        '/whatsapp/chat/{id}' => 'Chat individuel',
        '/whatsapp/search' => 'Recherche de contacts',
        '/whatsapp/contacts' => 'Liste des contacts'
    ];
    
    foreach ($whatsappRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    // Instructions de test
    echo "\n🚀 Instructions de test :\n";
    echo "1. Connectez-vous en tant qu'admin (rôle 'admin')\n";
    echo "2. Accédez à /dashboard - vous devriez être redirigé vers /admin\n";
    echo "3. Connectez-vous en tant qu'agent (rôle 'agent')\n";
    echo "4. Accédez à /dashboard - vous devriez être redirigé vers /whatsapp\n";
    
    echo "\n✅ Tests de configuration terminés !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors des tests : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
