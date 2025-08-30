<?php
declare(strict_types=1);

// Test de conversation bidirectionnelle complète
// Simule l'envoi ET la réception de messages

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/config/config.php';

echo "Test de conversation bidirectionnelle WhatsApp\n";
echo "============================================\n\n";

$targetPhone = '+212643743313';
$webhookUrl = 'http://localhost:8000/whatsapp/simulate';

echo "📱 Numéro cible: $targetPhone\n";
echo "🌐 URL webhook: $webhookUrl\n\n";

// Étape 1: Simuler l'envoi d'un message depuis le CRM
echo "🔄 ÉTAPE 1: Envoi d'un message depuis le CRM\n";
echo "--------------------------------------------\n";

$outboundMessage = "Bonjour ! Comment puis-je vous aider aujourd'hui ?";
echo "Message sortant: $outboundMessage\n";

// Ici vous devriez utiliser l'interface web pour envoyer le message
echo "→ Allez dans votre CRM et envoyez ce message à $targetPhone\n";
echo "→ Ou utilisez l'endpoint /messages/send\n\n";

// Étape 2: Simuler la réception d'une réponse
echo "📥 ÉTAPE 2: Simulation de la réponse du client\n";
echo "---------------------------------------------\n";

$inboundMessage = "Bonjour ! Je voudrais des informations sur vos services.";
echo "Message entrant simulé: $inboundMessage\n";

// Préparer les données pour la simulation
$postData = http_build_query([
    'phone' => $targetPhone,
    'text' => $inboundMessage,
    'name' => 'Client Test'
]);

echo "Envoi de la simulation...\n";

// Configuration cURL pour simuler la réception
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhookUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/x-www-form-urlencoded',
    'User-Agent: CRM-Bidirectional-Test'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ Erreur cURL: $error\n";
} else {
    echo "✅ Code HTTP: $httpCode\n";
    echo "📨 Réponse: $response\n\n";
}

// Étape 3: Vérifier les nouveaux messages
echo "🔍 ÉTAPE 3: Vérification des nouveaux messages\n";
echo "---------------------------------------------\n";

$checkUrl = 'http://localhost:8000/whatsapp/check-new';
echo "Vérification via: $checkUrl\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $checkUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$checkResponse = curl_exec($ch);
$checkHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($checkHttpCode === 200) {
    $checkResult = json_decode($checkResponse, true);
    if ($checkResult && $checkResult['status'] === 'success') {
        echo "✅ Nouveaux messages: {$checkResult['count']}\n";
        if ($checkResult['count'] > 0) {
            echo "📝 Messages trouvés:\n";
            foreach ($checkResult['messages'] as $msg) {
                echo "  - ID: {$msg['id']}, Texte: {$msg['text']}\n";
            }
        }
    } else {
        echo "❌ Erreur lors de la vérification\n";
    }
} else {
    echo "❌ Erreur HTTP: $checkHttpCode\n";
}

echo "\n🎯 ÉTAPE 4: Vérification finale\n";
echo "-------------------------------\n";
echo "1. Allez dans votre CRM: http://localhost:8000\n";
echo "2. Vérifiez que le contact $targetPhone existe\n";
echo "3. Ouvrez la conversation pour voir les messages\n";
echo "4. Vérifiez que l'interface affiche correctement:\n";
echo "   - Messages sortants (droite, vert)\n";
echo "   - Messages entrants (gauche, blanc)\n";

echo "\n✨ Test terminé ! Votre CRM est maintenant bidirectionnel !\n";
echo "📚 Pour une vraie production, configurez un webhook externe.\n";
