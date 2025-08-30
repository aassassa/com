<?php
declare(strict_types=1);

echo "🧪 Test direct de l'API des contacts\n";
echo "====================================\n\n";

// Définir la constante BASE_PATH
define('BASE_PATH', dirname(__DIR__));

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

echo "📡 Test de l'endpoint /whatsapp/contacts\n\n";

// Simuler une session utilisateur
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Test Agent';
$_SESSION['user_role'] = 'agent';

try {
    $pdo = \App\Core\Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n\n";
    
    // Test 1: Vérifier que les contacts existent dans la base
    echo "📱 Test 1: Vérification des contacts en base\n";
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $contactCount = $stmt->fetchColumn();
    echo "   Nombre de contacts en base: $contactCount\n";
    
    if ($contactCount > 0) {
        $stmt = $pdo->query('SELECT id, name, phone, email FROM contacts LIMIT 5');
        $contacts = $stmt->fetchAll();
        echo "   Détail des contacts:\n";
        foreach ($contacts as $contact) {
            echo "   - ID: {$contact['id']}, Nom: {$contact['name']}, Téléphone: {$contact['phone']}\n";
        }
    }
    
    // Test 2: Simuler l'appel à l'API
    echo "\n🌐 Test 2: Simulation de l'appel API\n";
    
    // Inclure le contrôleur WhatsApp
    require_once BASE_PATH . '/app/Controllers/WhatsAppController.php';
    
    // Simuler une requête GET
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/whatsapp/contacts';
    
    // Capturer la sortie
    ob_start();
    
    try {
        $controller = new \App\Controllers\WhatsAppController();
        $reflection = new ReflectionClass($controller);
        $method = $reflection->getMethod('getContacts');
        $method->setAccessible(true);
        $method->invoke($controller);
        
        $output = ob_get_clean();
        echo "   ✅ Méthode getContacts exécutée avec succès\n";
        
        // Vérifier la réponse
        $response = json_decode($output, true);
        if ($response && isset($response['contacts'])) {
            echo "   ✅ Réponse JSON valide reçue\n";
            echo "   📋 Nombre de contacts retournés: " . count($response['contacts']) . "\n";
            echo "   📄 Contenu de la réponse:\n";
            foreach ($response['contacts'] as $contact) {
                echo "     - ID: {$contact['id']}, Nom: {$contact['name']}, Téléphone: {$contact['phone']}\n";
            }
        } else {
            echo "   ❌ Réponse JSON invalide\n";
            echo "   📄 Sortie brute: $output\n";
        }
        
    } catch (Exception $e) {
        ob_end_clean();
        echo "   ❌ Erreur lors de l'exécution: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ Test de l'API terminé\n";
    echo "\n💡 Si l'API fonctionne mais l'affichage ne marche pas:\n";
    echo "   - Le problème vient du JavaScript côté client\n";
    echo "   - Vérifiez que l'élément #contactList existe dans le DOM\n";
    echo "   - Vérifiez que la fonction displayContacts est bien appelée\n";
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "📍 Fichier: " . $e->getFile() . "\n";
    echo "📍 Ligne: " . $e->getLine() . "\n";
}
