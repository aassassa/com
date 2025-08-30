<?php
declare(strict_types=1);

// Script pour simuler la réception de messages WhatsApp entrants
// Utile pour tester le webhook sans avoir à configurer CallMeBot

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/config/config.php';

echo "Simulation de messages WhatsApp entrants\n";
echo "=====================================\n\n";

// URL du webhook local
$webhookUrl = 'http://localhost:8000/webhook';

// Messages de test
$testMessages = [
    [
        'phone' => '+212665449486',
        'text' => 'Bonjour, je voudrais des informations sur vos services',
        'name' => 'Ahmed Test'
    ],
    [
        'phone' => '+212665449486',
        'text' => 'Quels sont vos tarifs ?',
        'name' => 'Ahmed Test'
    ],
    [
        'phone' => '+33123456789',
        'text' => 'Salut ! Comment ça va ?',
        'name' => 'Marie Client'
    ]
];

foreach ($testMessages as $index => $message) {
    echo "Envoi du message " . ($index + 1) . "...\n";
    echo "De: " . $message['name'] . " (" . $message['phone'] . ")\n";
    echo "Message: " . $message['text'] . "\n";
    
    // Préparer les données POST
    $postData = http_build_query($message);
    
    // Configuration cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $webhookUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded',
        'User-Agent: CRM-Test-Script'
    ]);
    
    // Exécuter la requête
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Afficher le résultat
    if ($error) {
        echo "❌ Erreur cURL: " . $error . "\n";
    } else {
        echo "✅ Code HTTP: " . $httpCode . "\n";
        echo "📨 Réponse: " . $response . "\n";
    }
    
    echo "---\n";
    
    // Pause entre les messages
    if ($index < count($testMessages) - 1) {
        sleep(2);
    }
}

echo "\nSimulation terminée !\n";
echo "Vérifiez votre CRM pour voir les nouveaux messages.\n";
echo "Consultez les logs dans: " . BASE_PATH . "/logs/webhook.log\n";
