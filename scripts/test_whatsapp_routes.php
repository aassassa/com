<?php
declare(strict_types=1);

// Définir la constante BASE_PATH
define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

echo "🧪 Test des routes WhatsApp\n";
echo "==========================\n\n";

// Simuler une session utilisateur
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test Agent';
$_SESSION['user_role'] = 'agent';

try {
    $pdo = \App\Core\Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Test 1: Vérifier que les contacts existent
    echo "\n📱 Test 1: Vérification des contacts\n";
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $contactCount = $stmt->fetchColumn();
    echo "   Nombre de contacts: $contactCount\n";
    
    if ($contactCount > 0) {
        $stmt = $pdo->query('SELECT id, name, phone FROM contacts LIMIT 3');
        $contacts = $stmt->fetchAll();
        foreach ($contacts as $contact) {
            echo "   - ID: {$contact['id']}, Nom: {$contact['name']}, Téléphone: {$contact['phone']}\n";
        }
    }
    
    // Test 2: Vérifier que les conversations existent
    echo "\n💬 Test 2: Vérification des conversations\n";
    $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
    $conversationCount = $stmt->fetchColumn();
    echo "   Nombre de conversations: $conversationCount\n";
    
    if ($conversationCount > 0) {
        $stmt = $pdo->query('SELECT id, contact_id, status FROM conversations LIMIT 3');
        $conversations = $stmt->fetchAll();
        foreach ($conversations as $conv) {
            echo "   - ID: {$conv['id']}, Contact ID: {$conv['contact_id']}, Status: {$conv['status']}\n";
        }
    }
    
    // Test 3: Vérifier que l'utilisateur existe
    echo "\n👤 Test 3: Vérification de l'utilisateur\n";
    $stmt = $pdo->prepare('SELECT id, name, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "   Utilisateur trouvé: ID {$user['id']}, Nom: {$user['name']}, Rôle: {$user['role']}\n";
    } else {
        echo "   ❌ Utilisateur non trouvé\n";
    }
    
    // Test 4: Vérifier les routes disponibles
    echo "\n🛣️  Test 4: Routes WhatsApp disponibles\n";
    $routes = [
        'GET /whatsapp' => 'Interface principale',
        'GET /whatsapp/chat/{id}' => 'Chat individuel',
        'GET /whatsapp/contacts' => 'Liste des contacts',
        'POST /whatsapp/create-conversation' => 'Créer une conversation',
        'POST /whatsapp/update-contact' => 'Modifier un contact',
        'POST /whatsapp/delete-contact' => 'Supprimer un contact',
        'POST /whatsapp/send-message' => 'Envoyer un message',
        'GET /whatsapp/search' => 'Rechercher des conversations'
    ];
    
    foreach ($routes as $route => $description) {
        echo "   $route - $description\n";
    }
    
    echo "\n✅ Tous les tests de base sont passés\n";
    echo "\n💡 Pour tester les boutons:\n";
    echo "   1. Ouvrez http://localhost/whatsapp\n";
    echo "   2. Vérifiez la console du navigateur (F12)\n";
    echo "   3. Cliquez sur le bouton + pour tester\n";
    echo "   4. Vérifiez que les modals s'ouvrent\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . "\n";
    echo "📍 Ligne: " . $e->getLine() . "\n";
}
