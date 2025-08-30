<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;

final class WebhookController extends Controller
{
    public function receive(): void
    {
        // Log des données reçues
        $logFile = BASE_PATH . '/logs/webhook.log';
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // Fonction de log locale
        $logWebhook = function($message) use ($logFile) {
            $timestamp = date('Y-m-d H:i:s');
            file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
        };

        // Récupérer les données POST
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        // Si pas de JSON, essayer les paramètres POST
        if (!$data) {
            $data = $_POST;
        }

        $logWebhook("Données reçues: " . json_encode($data));

        // Vérifier les données minimales
        if (empty($data['phone']) || empty($data['text'])) {
            $logWebhook("Données manquantes: phone ou text");
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Données manquantes']);
            return;
        }

        $phone = trim($data['phone']);
        $text = trim($data['text']);
        $name = trim($data['name'] ?? 'Client WhatsApp');

        $logWebhook("Message reçu de $phone: $text");

        try {
            // Chercher ou créer le contact
            $contactModel = new Contact();
            $contact = $contactModel->findByPhone($phone);
            
            if (!$contact) {
                // Créer un nouveau contact
                $contactId = $contactModel->create($name, $phone);
                $logWebhook("Nouveau contact créé: ID $contactId");
            } else {
                $contactId = $contact['id'];
                $logWebhook("Contact existant trouvé: ID $contactId");
            }
            
            // Chercher une conversation active ou en créer une
            $conversationModel = new Conversation();
            $conversations = $conversationModel->forContact($contactId);
            
            $conversationId = null;
            if (!empty($conversations)) {
                // Utiliser la conversation la plus récente
                $conversationId = $conversations[0]['id'];
                $logWebhook("Conversation existante utilisée: ID $conversationId");
            } else {
                // Créer une nouvelle conversation
                $conversationId = $conversationModel->create($contactId, "Conversation WhatsApp");
                $logWebhook("Nouvelle conversation créée: ID $conversationId");
            }
            
            // Créer le message entrant
            $messageModel = new Message();
            $messageId = $messageModel->create($conversationId, 'inbound', $text, 'received');
            
            // Mettre à jour la conversation
            $conversationModel->touch($conversationId);
            
            $logWebhook("Message enregistré: ID $messageId, Conversation $conversationId");
            
            // Réponse de succès
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'message' => 'Message reçu et traité',
                'contact_id' => $contactId,
                'conversation_id' => $conversationId,
                'message_id' => $messageId
            ]);
            
        } catch (\Exception $e) {
            $logWebhook("Erreur: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'Erreur interne du serveur'
            ]);
        }
    }
}
