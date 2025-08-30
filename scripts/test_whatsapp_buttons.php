<?php
declare(strict_types=1);

// Définir la constante BASE_PATH
define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

echo "🧪 Test des boutons WhatsApp\n";
echo "============================\n\n";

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
    
    // Test 1: Vérifier que l'endpoint /whatsapp/contacts fonctionne
    echo "\n📱 Test 1: Endpoint /whatsapp/contacts\n";
    
    // Simuler une requête GET vers /whatsapp/contacts
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/whatsapp/contacts';
    
    // Capturer la sortie
    ob_start();
    
    // Inclure le contrôleur WhatsApp
    require_once BASE_PATH . '/app/Controllers/WhatsAppController.php';
    $controller = new \App\Controllers\WhatsAppController();
    
    // Appeler la méthode getContacts
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getContacts');
    $method->setAccessible(true);
    $method->invoke($controller);
    
    $output = ob_get_clean();
    
    // Vérifier la réponse
    $response = json_decode($output, true);
    if ($response && isset($response['contacts'])) {
        echo "   ✅ Endpoint /whatsapp/contacts fonctionne\n";
        echo "   📋 Nombre de contacts retournés: " . count($response['contacts']) . "\n";
    } else {
        echo "   ❌ Endpoint /whatsapp/contacts ne fonctionne pas\n";
        echo "   📄 Réponse: $output\n";
    }
    
    // Test 2: Vérifier que l'endpoint /whatsapp/create-conversation fonctionne
    echo "\n💬 Test 2: Endpoint /whatsapp/create-conversation\n";
    
    // Simuler une requête POST
    $_SERVER['REQUEST_METHOD'] = 'POST';
    $_POST['contact_id'] = 1; // Utiliser le premier contact
    
    ob_start();
    
    // Appeler la méthode createConversation
    $method = $reflection->getMethod('createConversation');
    $method->setAccessible(true);
    $method->invoke($controller);
    
    $output = ob_get_clean();
    
    // Vérifier la réponse
    $response = json_decode($output, true);
    if ($response && isset($response['success'])) {
        echo "   ✅ Endpoint /whatsapp/create-conversation fonctionne\n";
        echo "   📋 Réponse: " . ($response['message'] ?? 'Succès') . "\n";
    } else {
        echo "   ❌ Endpoint /whatsapp/create-conversation ne fonctionne pas\n";
        echo "   📄 Réponse: $output\n";
    }
    
    echo "\n✅ Tests des endpoints terminés\n";
    echo "\n💡 Si les endpoints fonctionnent, le problème vient du JavaScript\n";
    echo "   Vérifiez la console du navigateur (F12) pour les erreurs JavaScript\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . "\n";
    echo "📍 Ligne: " . $e->getLine() . "\n";
}
