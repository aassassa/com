<?php
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/app/Core/Database.php';
require_once BASE_PATH . '/app/Core/Model.php';
require_once BASE_PATH . '/app/Models/Message.php';
require_once BASE_PATH . '/app/Services/CallMeBotService.php';

// Simuler une session utilisateur agent
session_start();
$_SESSION['user_id'] = 2; // Agent Test
$_SESSION['user_name'] = 'Agent Test';
$_SESSION['user_role'] = 'agent';

echo "🧪 Test de l'interface web WhatsApp\n";
echo "================================\n\n";

try {
    $pdo = \App\Core\Database::getConnection();
    
    // Récupérer une conversation
    $stmt = $pdo->prepare('SELECT c.*, co.phone as contact_phone FROM conversations c LEFT JOIN contacts co ON c.contact_id = co.id LIMIT 1');
    $stmt->execute();
    $conversation = $stmt->fetch();
    
    if (!$conversation) {
        echo "❌ Aucune conversation trouvée\n";
        exit;
    }
    
    echo "✅ Conversation trouvée: ID {$conversation['id']}, Contact: {$conversation['contact_phone']}\n";
    
    // Test d'envoi via CallMeBot
    $callMeBot = new \App\Services\CallMeBotService();
    $testMessage = "Test interface web - " . date('H:i:s');
    
    echo "📤 Envoi du message: $testMessage\n";
    $success = $callMeBot->sendWhatsApp($conversation['contact_phone'], $testMessage);
    
    if ($success) {
        echo "✅ Message envoyé avec succès via CallMeBot\n";
        
        // Sauvegarder le message
        $messageModel = new \App\Models\Message();
        $messageId = $messageModel->create(
            $conversation['id'],
            $conversation['contact_id'],
            $_SESSION['user_id'],
            $testMessage,
            'out',
            'sent'
        );
        
        echo "✅ Message sauvegardé en base avec ID: $messageId\n";
        echo "\n🎯 Interface web prête !\n";
        echo "🌐 Accédez à: http://localhost:8000/whatsapp\n";
        echo "🔑 Connectez-vous avec: agent@crm.com / password\n";
        
    } else {
        echo "❌ Erreur lors de l'envoi du message\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
}
