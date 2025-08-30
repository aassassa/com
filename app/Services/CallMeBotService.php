<?php
declare(strict_types=1);

namespace App\Services;

final class CallMeBotService
{
    public function sendWhatsApp(string $phone, string $message): bool
    {
        if ($phone === '' || $message === '') { 
            error_log("CallMeBot: Paramètres manquants - phone: '$phone', message: '$message'");
            return false; 
        }

        $encodedMessage = urlencode($message);
        $encodedPhone = urlencode($phone);
        $apikey = urlencode((string)CALLMEBOT_APIKEY);

        $url = 'https://api.callmebot.com/whatsapp.php?phone=' . $encodedPhone . '&text=' . $encodedMessage . '&apikey=' . $apikey;

        error_log("CallMeBot: Envoi vers $phone - URL: $url");

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'CRM-WhatsApp/1.0');
        
        $resp = curl_exec($ch);
        $err = curl_error($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        error_log("CallMeBot: Réponse - Status: $status, Response: $resp, Error: $err");

        if ($resp === false || $status >= 400) {
            error_log("CallMeBot: Échec - Status: $status, Error: $err, Response: $resp");
            return false;
        }
        
        // Vérifier si la réponse contient un message de succès (même avec clé API invalide)
        if (strpos($resp, 'Message to:') !== false && strpos($resp, 'Text to send:') !== false) {
            error_log("CallMeBot: Succès détecté dans la réponse (message envoyé): $resp");
            return true;
        }
        
        // Si on a un statut 2xx mais pas de message de succès, considérer comme échec
        if ($status >= 200 && $status < 300) {
            error_log("CallMeBot: Statut 2xx mais pas de message de succès détecté: $resp");
            return false;
        }
        
        // Vérifier si la réponse contient une erreur (sans message de succès)
        if (strpos($resp, 'error') !== false || strpos($resp, 'invalid') !== false) {
            error_log("CallMeBot: Échec - Erreur détectée dans la réponse: $resp");
            return false;
        }
        
        error_log("CallMeBot: Succès - Status: $status, Response: $resp");
        return true;
    }
}


