<?php
declare(strict_types=1);

// Test de l'API CallMeBot
define('CALLMEBOT_PHONE', '+212665449486');
define('CALLMEBOT_APIKEY', '1258712');

echo "Test de l'API CallMeBot\n";
echo "Numéro: " . CALLMEBOT_PHONE . "\n";
echo "API Key: " . CALLMEBOT_APIKEY . "\n\n";

$phone = CALLMEBOT_PHONE;
$message = "Test CRM WhatsApp - " . date('Y-m-d H:i:s');
$apikey = CALLMEBOT_APIKEY;

$encodedMessage = urlencode($message);
$encodedPhone = urlencode($phone);
$encodedApikey = urlencode($apikey);

$url = 'https://api.callmebot.com/whatsapp.php?phone=' . $encodedPhone . '&text=' . $encodedMessage . '&apikey=' . $encodedApikey;

echo "URL de test:\n";
echo $url . "\n\n";

echo "Envoi du message...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "Code HTTP: " . $httpCode . "\n";
echo "Réponse: " . $response . "\n";

if ($error) {
    echo "Erreur cURL: " . $error . "\n";
}

if ($httpCode === 200) {
    echo "\n✅ Message envoyé avec succès !\n";
} else {
    echo "\n❌ Échec de l'envoi\n";
}
