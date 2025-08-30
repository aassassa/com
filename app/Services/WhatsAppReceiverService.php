<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;

final class WhatsAppReceiverService
{
    /**
     * Méthode 1: Réception via webhook externe (ngrok, localtunnel)
     */
    public function receiveViaWebhook(array $data): array
    {
        $logFile = BASE_PATH . '/logs/whatsapp_receiver.log';
        $logDir = dirname($logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $log = function($message) use ($logFile) {
            $timestamp = date('Y-m-d H:i:s');
            file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
        };

        $log("Réception webhook: " . json_encode($data));

        try {
            // Traitement du message
            $result = $this->processIncomingMessage($data);
            $log("Message traité avec succès: " . json_encode($result));
            return $result;
        } catch (\Exception $e) {
            $log("Erreur: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Méthode 2: Réception via simulation (pour tests)
     */
    public function simulateIncomingMessage(string $phone, string $text, string $name = null): array
    {
        $data = [
            'phone' => $phone,
            'text' => $text,
            'name' => $name ?? 'Client WhatsApp',
            'timestamp' => time(),
            'source' => 'simulation'
        ];

        return $this->processIncomingMessage($data);
    }

    /**
     * Méthode 3: Réception via fichier de surveillance
     */
    public function monitorFileForMessages(string $filePath): array
    {
        if (!file_exists($filePath)) {
            return ['status' => 'error', 'message' => 'Fichier de surveillance non trouvé'];
        }

        $content = file_get_contents($filePath);
        $messages = json_decode($content, true) ?: [];

        $results = [];
        foreach ($messages as $message) {
            try {
                $result = $this->processIncomingMessage($message);
                $results[] = $result;
            } catch (\Exception $e) {
                $results[] = ['status' => 'error', 'message' => $e->getMessage()];
            }
        }

        // Vider le fichier après traitement
        file_put_contents($filePath, '[]');

        return $results;
    }

    /**
     * Traitement principal des messages entrants
     */
    private function processIncomingMessage(array $data): array
    {
        // Validation des données
        if (empty($data['phone']) || empty($data['text'])) {
            throw new \InvalidArgumentException('Données manquantes: phone ou text');
        }

        $phone = trim($data['phone']);
        $text = trim($data['text']);
        $name = trim($data['name'] ?? 'Client WhatsApp');

        // Chercher ou créer le contact
        $contactModel = new Contact();
        $contact = $contactModel->findByPhone($phone);
        
        if (!$contact) {
            $contactId = $contactModel->create($name, $phone);
            $isNewContact = true;
        } else {
            $contactId = $contact['id'];
            $isNewContact = false;
        }
        
        // Chercher une conversation active ou en créer une
        $conversationModel = new Conversation();
        $conversations = $conversationModel->forContact($contactId);
        
        if (!empty($conversations)) {
            // Utiliser la conversation la plus récente
            $conversationId = $conversations[0]['id'];
            $isNewConversation = false;
        } else {
            // Créer une nouvelle conversation
            $conversationId = $conversationModel->create($contactId, "Conversation WhatsApp");
            $isNewConversation = true;
        }
        
        // Créer le message entrant
        $messageModel = new Message();
        $messageId = $messageModel->create($conversationId, 'inbound', $text, 'received');
        
        // Mettre à jour la conversation
        $conversationModel->touch($conversationId);
        
        return [
            'status' => 'success',
            'message' => 'Message reçu et traité',
            'contact_id' => $contactId,
            'conversation_id' => $conversationId,
            'message_id' => $messageId,
            'is_new_contact' => $isNewContact,
            'is_new_conversation' => $isNewConversation,
            'phone' => $phone,
            'text' => $text
        ];
    }

    /**
     * Vérifier les nouveaux messages (pour actualisation automatique)
     */
    public function checkForNewMessages(): array
    {
        $db = \App\Core\Database::getConnection();
        
        // Récupérer les messages reçus dans les dernières 5 minutes
        $stmt = $db->prepare('
            SELECT m.*, c.contact_id, cont.name as contact_name, cont.phone
            FROM messages m
            JOIN conversations c ON m.conversation_id = c.id
            JOIN contacts cont ON c.contact_id = cont.id
            WHERE m.direction = "inbound" 
            AND m.created_at > datetime("now", "-5 minutes")
            ORDER BY m.created_at DESC
        ');
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
