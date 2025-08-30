<?php
declare(strict_types=1);

// Script pour forcer l'accès à l'interface WhatsApp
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

echo "🔍 Diagnostic de l'accès à l'interface WhatsApp\n";
echo "==============================================\n\n";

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
    
    // Identifier les comptes agents disponibles
    $agents = array_filter($users, function($user) {
        return $user['role'] === 'agent' && $user['is_active'];
    });
    
    echo "\n👤 Comptes agents disponibles pour test :\n";
    if (empty($agents)) {
        echo "   ❌ Aucun agent actif trouvé !\n";
    } else {
        foreach ($agents as $agent) {
            echo "   ✅ {$agent['name']} ({$agent['email']}) - ID: {$agent['id']}\n";
        }
    }
    
    // Vérifier les routes WhatsApp
    echo "\n🔗 Routes WhatsApp disponibles :\n";
    $whatsappRoutes = [
        '/whatsapp' => 'Interface principale WhatsApp',
        '/whatsapp/chat/{id}' => 'Chat individuel',
        '/whatsapp/search' => 'Recherche de conversations',
        '/whatsapp/contacts' => 'Liste des contacts',
        '/whatsapp/create-conversation' => 'Créer une conversation',
        '/whatsapp/update-contact' => 'Mettre à jour un contact',
        '/whatsapp/delete-contact' => 'Supprimer un contact',
        '/whatsapp/send-message' => 'Envoyer un message'
    ];
    
    foreach ($whatsappRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    // Instructions pour accéder à l'interface WhatsApp
    echo "\n🚀 Instructions pour accéder à l'interface WhatsApp :\n";
    echo "1. Déconnectez-vous complètement de l'interface actuelle\n";
    echo "2. Connectez-vous avec un compte AGENT (pas admin) :\n";
    
    if (!empty($agents)) {
        $firstAgent = reset($agents);
        echo "   Email: {$firstAgent['email']}\n";
        echo "   Rôle: {$firstAgent['role']}\n";
    } else {
        echo "   ❌ Créez d'abord un compte agent dans l'interface admin\n";
    }
    
    echo "\n3. Accédez directement à : http://localhost:8000/whatsapp\n";
    echo "4. Ou utilisez le dashboard qui devrait rediriger automatiquement\n";
    
    // Vérifier si l'interface WhatsApp est accessible
    echo "\n🧪 Test d'accessibilité de l'interface WhatsApp :\n";
    
    // Simuler une requête HTTP
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'User-Agent: Mozilla/5.0 (compatible; CRM-Test)',
            'timeout' => 10
        ]
    ]);
    
    $url = 'http://localhost:8000/whatsapp';
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        echo "   ❌ Impossible d'accéder à {$url}\n";
        echo "   💡 Vérifiez que le serveur PHP est démarré\n";
    } else {
        $httpResponseCode = $http_response_header[0] ?? 'Unknown';
        echo "   ✅ Interface accessible - Code: {$httpResponseCode}\n";
        
        if (strpos($httpResponseCode, '302') !== false) {
            echo "   🔄 Redirection détectée (vers login)\n";
        } elseif (strpos($httpResponseCode, '200') !== false) {
            echo "   🎉 Interface accessible directement !\n";
        }
    }
    
    // Vérifier le DashboardController
    echo "\n🔧 Vérification du DashboardController :\n";
    $dashboardFile = BASE_PATH . '/app/Controllers/DashboardController.php';
    if (file_exists($dashboardFile)) {
        $content = file_get_contents($dashboardFile);
        if (strpos($content, 'redirect(\'/whatsapp\')') !== false) {
            echo "   ✅ Redirection vers /whatsapp configurée\n";
        } else {
            echo "   ❌ Redirection vers /whatsapp non trouvée\n";
        }
    } else {
        echo "   ❌ DashboardController non trouvé\n";
    }
    
    // Instructions de débogage
    echo "\n🐛 Débogage si problème persiste :\n";
    echo "1. Vérifiez la console du navigateur pour les erreurs JavaScript\n";
    echo "2. Vérifiez les logs PHP pour les erreurs serveur\n";
    echo "3. Assurez-vous d'être connecté avec un compte AGENT\n";
    echo "4. Essayez d'accéder directement à /whatsapp\n";
    echo "5. Vérifiez que le serveur PHP est démarré sur le port 8000\n";
    
    echo "\n✅ Diagnostic terminé !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors du diagnostic : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
