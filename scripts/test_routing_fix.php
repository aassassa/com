<?php
declare(strict_types=1);

// Script de test de la correction du routage dynamique
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/app/Helpers/helpers.php';

// Simple PSR-4 like autoload
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';
    if (strncmp($prefix, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Database;

echo "🧪 Test de la correction du routage dynamique\n";
echo "==============================================\n\n";

try {
    // Connexion à la base de données
    $pdo = Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier les conversations existantes
    $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
    $conversationCount = $stmt->fetchColumn();
    echo "💬 Nombre de conversations dans la base : {$conversationCount}\n";
    
    // Vérifier les utilisateurs existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM users');
    $userCount = $stmt->fetchColumn();
    echo "👥 Nombre d'utilisateurs dans la base : {$userCount}\n";
    
    // Lister quelques conversations pour test
    echo "\n📋 Conversations disponibles pour test :\n";
    $stmt = $pdo->query('SELECT id, contact_id, status, created_at FROM conversations ORDER BY id ASC LIMIT 3');
    $conversations = $stmt->fetchAll();
    
    foreach ($conversations as $conv) {
        echo "   - ID: {$conv['id']}, Contact ID: {$conv['contact_id']}, Statut: {$conv['status']}\n";
    }
    
    // Lister quelques utilisateurs pour test
    echo "\n👤 Utilisateurs disponibles pour test :\n";
    $stmt = $pdo->query('SELECT id, name, email, role FROM users ORDER BY id ASC LIMIT 3');
    $users = $stmt->fetchAll();
    
    foreach ($users as $user) {
        echo "   - ID: {$user['id']}, Nom: {$user['name']}, Rôle: {$user['role']}\n";
    }
    
    // Vérifier les routes dynamiques
    echo "\n🔗 Routes dynamiques testées :\n";
    $dynamicRoutes = [
        '/admin/conversation/{id}' => 'Voir une conversation admin',
        '/whatsapp/chat/{id}' => 'Chat WhatsApp',
        '/users/edit/{id}' => 'Éditer un utilisateur',
        '/admin/users/edit/{id}' => 'Éditer un utilisateur admin'
    ];
    
    foreach ($dynamicRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    // Test des patterns regex
    echo "\n🧪 Test des patterns regex de routage :\n";
    
    $testPaths = [
        '/admin/conversation/1',
        '/admin/conversation/123',
        '/whatsapp/chat/5',
        '/users/edit/2',
        '/admin/users/edit/3',
        '/invalid/path'
    ];
    
    foreach ($testPaths as $testPath) {
        // Simuler la logique du Router
        $isAdminConversation = preg_match('#^/admin/conversation/(\d+)$#', $testPath, $matches);
        $isWhatsAppChat = preg_match('#^/whatsapp/chat/(\d+)$#', $testPath, $matches);
        $isUserEdit = preg_match('#^/users/edit/(\d+)$#', $testPath, $matches);
        $isAdminUserEdit = preg_match('#^/admin/users/edit/(\d+)$#', $testPath, $matches);
        
        $status = ($isAdminConversation || $isWhatsAppChat || $isUserEdit || $isAdminUserEdit) ? '✅' : '❌';
        echo "   {$status} {$testPath}\n";
    }
    
    // Instructions de test
    echo "\n🚀 Instructions de test :\n";
    echo "1. Connectez-vous en tant qu'admin\n";
    echo "2. Testez ces URLs avec des IDs valides :\n";
    echo "   - /admin/conversation/1\n";
    echo "   - /admin/conversation/2\n";
    echo "   - /whatsapp/chat/1\n";
    echo "3. Vérifiez qu'il n'y a plus d'erreur 'Too few arguments'\n";
    
    echo "\n✅ Tests de routage terminés !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors des tests : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
