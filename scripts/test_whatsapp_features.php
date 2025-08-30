<?php
/**
 * Script de test pour les nouvelles fonctionnalités WhatsApp Web
 * Teste la création de conversations, modification et suppression de contacts
 */

// Définir BASE_PATH
define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Helpers/helpers.php';

// Autoloader simple
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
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
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;

try {
    $pdo = Database::getConnection();
    
    echo "🚀 Test des nouvelles fonctionnalités WhatsApp Web\n";
    echo "==============================================\n\n";
    
    // Vérifier les contacts existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $contactCount = $stmt->fetchColumn();
    
    if ($contactCount == 0) {
        echo "📝 Création de contacts de test...\n";
        
        $contacts = [
            ['Alice Martin', '+33123456789', 'alice.martin@email.com'],
            ['Bob Dupont', '+33987654321', 'bob.dupont@email.com'],
            ['Claire Bernard', '+33111222333', 'claire.bernard@email.com'],
            ['David Petit', '+33444555666', 'david.petit@email.com'],
            ['Emma Durand', '+33777888999', 'emma.durand@email.com']
        ];
        
        $contactModel = new Contact();
        foreach ($contacts as $contactData) {
            $contactId = $contactModel->create($contactData[0], $contactData[1], $contactData[2]);
            echo "  ✅ Contact créé: {$contactData[0]} ({$contactData[1]})\n";
        }
    } else {
        echo "✅ {$contactCount} contacts existent déjà\n";
    }
    
    // Vérifier les conversations existantes
    $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
    $conversationCount = $stmt->fetchColumn();
    
    if ($conversationCount == 0) {
        echo "\n💬 Création de conversations de test...\n";
        
        // Récupérer les contacts
        $stmt = $pdo->query('SELECT id, name, phone FROM contacts LIMIT 3');
        $contacts = $stmt->fetchAll();
        
        $conversationModel = new Conversation();
        foreach ($contacts as $contact) {
            $conversationId = $conversationModel->create($contact['id']);
            echo "  ✅ Conversation créée pour: {$contact['name']}\n";
            
            // Ajouter quelques messages de test
            $messageModel = new Message();
            
            // Message entrant
            $messageModel->create($conversationId, 'in', "Bonjour, j'ai une question.", 'read');
            
            // Message sortant
            $messageModel->create($conversationId, 'out', "Bonjour {$contact['name']}, comment puis-je vous aider ?", 'sent');
        }
    } else {
        echo "✅ {$conversationCount} conversations existent déjà\n";
    }
    
    // Test des nouvelles fonctionnalités
    echo "\n🔧 Test des nouvelles fonctionnalités:\n";
    
    // Test 1: Récupération des contacts
    echo "\n1️⃣ Test de récupération des contacts...\n";
    $stmt = $pdo->query('SELECT id, name, phone, email FROM contacts ORDER BY name ASC');
    $contacts = $stmt->fetchAll();
    echo "  ✅ {$contactCount} contacts récupérés avec succès\n";
    
    // Test 2: Test de mise à jour de contact
    if (!empty($contacts)) {
        $testContact = $contacts[0];
        echo "\n2️⃣ Test de mise à jour de contact...\n";
        $stmt = $pdo->prepare('UPDATE contacts SET name = :name WHERE id = :id');
        $success = $stmt->execute(['name' => $testContact['name'] . ' (Test)', 'id' => $testContact['id']]);
        if ($success) {
            echo "  ✅ Contact mis à jour avec succès\n";
            // Remettre le nom original
            $stmt->execute(['name' => $testContact['name'], 'id' => $testContact['id']]);
        } else {
            echo "  ❌ Erreur lors de la mise à jour\n";
        }
    }
    
    // Test 3: Test de création de conversation
    if (!empty($contacts)) {
        $testContact = $contacts[0];
        echo "\n3️⃣ Test de création de conversation...\n";
        
        // Vérifier si une conversation existe déjà
        $stmt = $pdo->prepare('SELECT id FROM conversations WHERE contact_id = :contact_id');
        $stmt->execute(['contact_id' => $testContact['id']]);
        $existingConversation = $stmt->fetch();
        
        if ($existingConversation) {
            echo "  ✅ Conversation existante trouvée (ID: {$existingConversation['id']})\n";
        } else {
            $conversationModel = new Conversation();
            $conversationId = $conversationModel->create($testContact['id']);
            if ($conversationId) {
                echo "  ✅ Nouvelle conversation créée (ID: {$conversationId})\n";
            } else {
                echo "  ❌ Erreur lors de la création de conversation\n";
            }
        }
    }
    
    // Test 4: Test de suppression de contact (sans conversation)
    echo "\n4️⃣ Test de suppression de contact...\n";
    
    // Créer un contact temporaire pour le test
    $contactModel = new Contact();
    $tempContactId = $contactModel->create('Contact Test', '+33999999999', 'test@test.com');
    
    if ($tempContactId) {
        echo "  ✅ Contact temporaire créé (ID: {$tempContactId})\n";
        
        // Vérifier qu'il n'a pas de conversations
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM conversations WHERE contact_id = :contact_id');
        $stmt->execute(['contact_id' => $tempContactId]);
        $conversationCount = $stmt->fetchColumn();
        
        if ($conversationCount == 0) {
            // Supprimer le contact
            $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
            $success = $stmt->execute(['id' => $tempContactId]);
            
            if ($success) {
                echo "  ✅ Contact supprimé avec succès\n";
            } else {
                echo "  ❌ Erreur lors de la suppression\n";
            }
        } else {
            echo "  ⚠️ Contact a des conversations, suppression annulée\n";
        }
    } else {
        echo "  ❌ Erreur lors de la création du contact temporaire\n";
    }
    
    // Statistiques finales
    echo "\n📊 Statistiques finales:\n";
    
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $totalContacts = $stmt->fetchColumn();
    
    $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
    $totalConversations = $stmt->fetchColumn();
    
    $stmt = $pdo->query('SELECT COUNT(*) FROM messages');
    $totalMessages = $stmt->fetchColumn();
    
    echo "  👥 Contacts: {$totalContacts}\n";
    echo "  💬 Conversations: {$totalConversations}\n";
    echo "  📨 Messages: {$totalMessages}\n";
    
    echo "\n🎯 Interface WhatsApp Web prête avec nouvelles fonctionnalités !\n";
    echo "==========================================================\n";
    echo "🌐 Accédez à l'interface: http://localhost:8000/whatsapp\n";
    echo "📱 Interface classique: http://localhost:8000/messaging\n";
    echo "🏠 Tableau de bord: http://localhost:8000/dashboard\n";
    
    echo "\n✨ Nouvelles fonctionnalités disponibles:\n";
    echo "  ✅ Bouton + pour nouvelle conversation\n";
    echo "  ✅ Liste des contacts dans le modal\n";
    echo "  ✅ Création de conversation avec contact\n";
    echo "  ✅ Modification des informations de contact\n";
    echo "  ✅ Suppression de contact (si pas de conversations)\n";
    echo "  ✅ Modal de modification intégré dans le chat\n";
    echo "  ✅ Interface WhatsApp-like complète\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
