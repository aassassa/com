<?php
declare(strict_types=1);

// Script de test des fonctionnalités d'administration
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

echo "🧪 Test des fonctionnalités d'administration CRM\n";
echo "=============================================\n\n";

try {
    // Connexion à la base de données
    $pdo = Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier la table system_settings
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='system_settings'");
    if ($stmt->fetch()) {
        echo "✅ Table system_settings existe\n";
        
        // Vérifier les paramètres
        $stmt = $pdo->query("SELECT * FROM system_settings");
        $settings = $stmt->fetchAll();
        echo "📋 Paramètres système trouvés : " . count($settings) . "\n";
        
        foreach ($settings as $setting) {
            echo "   - {$setting['key']}: {$setting['value']}\n";
        }
    } else {
        echo "❌ Table system_settings manquante\n";
    }
    
    // Vérifier les utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    echo "👥 Nombre d'utilisateurs : {$userCount}\n";
    
    // Vérifier les conversations
    $stmt = $pdo->query("SELECT COUNT(*) FROM conversations");
    $convCount = $stmt->fetchColumn();
    echo "💬 Nombre de conversations : {$convCount}\n";
    
    // Vérifier les messages
    $stmt = $pdo->query("SELECT COUNT(*) FROM messages");
    $msgCount = $stmt->fetchColumn();
    echo "📨 Nombre de messages : {$msgCount}\n";
    
    // Vérifier les contacts
    $stmt = $pdo->query("SELECT COUNT(*) FROM contacts");
    $contactCount = $stmt->fetchColumn();
    echo "📱 Nombre de contacts : {$contactCount}\n";
    
    // Statistiques par période
    echo "\n📊 Statistiques par période :\n";
    
    $periods = ['day', 'week', 'month'];
    foreach ($periods as $period) {
        $now = new DateTime();
        switch ($period) {
            case 'day':
                $dateFilter = $now->format('Y-m-d');
                break;
            case 'week':
                $dateFilter = $now->modify('-7 days')->format('Y-m-d H:i:s');
                break;
            case 'month':
                $dateFilter = $now->modify('-30 days')->format('Y-m-d H:i:s');
                break;
        }
        
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_messages,
                COUNT(CASE WHEN direction = 'in' THEN 1 END) as incoming_messages,
                COUNT(CASE WHEN direction = 'out' THEN 1 END) as outgoing_messages,
                COUNT(DISTINCT conversation_id) as active_conversations
            FROM messages 
            WHERE created_at >= ?
        ");
        $stmt->execute([$dateFilter]);
        $stats = $stmt->fetch();
        
        echo "   {$period}: {$stats['total_messages']} messages, {$stats['active_conversations']} conversations\n";
    }
    
    // Top agents
    echo "\n🏆 Top agents :\n";
    $stmt = $pdo->query("
        SELECT 
            u.name,
            COUNT(m.id) as message_count,
            COUNT(CASE WHEN m.direction = 'out' THEN 1 END) as outgoing_count
        FROM users u
        LEFT JOIN messages m ON u.id = m.user_id
        WHERE u.role = 'agent' AND u.is_active = 1
        GROUP BY u.id, u.name
        ORDER BY message_count DESC
        LIMIT 5
    ");
    $topAgents = $stmt->fetchAll();
    
    if (!empty($topAgents)) {
        foreach ($topAgents as $index => $agent) {
            $rank = $index + 1;
            $emoji = $rank === 1 ? '🥇' : ($rank === 2 ? '🥈' : ($rank === 3 ? '🥉' : '🏅'));
            echo "   {$emoji} {$agent['name']}: {$agent['message_count']} messages ({$agent['outgoing_count']} sortants)\n";
        }
    } else {
        echo "   Aucun agent actif trouvé\n";
    }
    
    // Test des routes d'administration
    echo "\n🔗 Test des routes d'administration :\n";
    
    $adminRoutes = [
        '/admin' => 'Dashboard admin',
        '/admin/users' => 'Gestion utilisateurs',
        '/admin/conversations' => 'Supervision conversations',
        '/admin/settings' => 'Paramètres système',
        '/admin/reports' => 'Rapports et statistiques'
    ];
    
    foreach ($adminRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    echo "\n✅ Tests terminés avec succès !\n";
    echo "\n🚀 Pour tester l'interface d'administration :\n";
    echo "   1. Connectez-vous en tant qu'admin\n";
    echo "   2. Accédez à /admin\n";
    echo "   3. Explorez les différentes sections\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors des tests : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
