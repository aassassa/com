<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\CallMeBotService;

final class WhatsAppController extends Controller
{
    public function __construct()
    {
        // Vérifier l'authentification
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
            return;
        }
    }
    
    public function index(): void
    {
        try {
            $pdo = Database::getConnection();
            
            // Récupérer toutes les conversations avec les contacts
            $stmt = $pdo->prepare('
                SELECT 
                    c.id,
                    c.contact_id,
                    c.assigned_agent_id,
                    c.status,
                    c.created_at,
                    c.updated_at,
                    co.name as contact_name,
                    co.phone as contact_phone,
                    co.email as contact_email,
                    (SELECT m.content FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message,
                    (SELECT m.created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.direction = "in" AND m.status = "unread") as unread_count
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.assigned_agent_id = :agent_id OR c.assigned_agent_id IS NULL
                ORDER BY c.updated_at DESC
            ');
            
            $stmt->execute(['agent_id' => $_SESSION['user_id']]);
            $conversations = $stmt->fetchAll();
            
            // Formater les données pour l'affichage
            foreach ($conversations as &$conv) {
                $conv['display_name'] = $conv['contact_name'] ?: $conv['contact_phone'];
                $conv['last_activity'] = $this->formatLastActivity($conv['last_message_time']);
                $conv['avatar_letter'] = strtoupper(substr($conv['display_name'], 0, 1));
            }
            
            $this->view('whatsapp/index', [
                'conversations' => $conversations,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['user_role']
                ]
            ]);
        } catch (\Exception $e) {
            $this->view('whatsapp/index', [
                'conversations' => [],
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['user_role']
                ],
                'error' => 'Erreur lors du chargement des conversations'
            ]);
        }
    }
    

    
    public function chat(int $conversationId): void
    {
        try {
            $pdo = Database::getConnection();
            
            // Récupérer la conversation actuelle
            $stmt = $pdo->prepare('
                SELECT 
                    c.*,
                    co.name as contact_name,
                    co.phone as contact_phone,
                    co.email as contact_email
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.id = :id
            ');
            $stmt->execute(['id' => $conversationId]);
            $currentConversation = $stmt->fetch();
            
            if (!$currentConversation) {
                $this->redirect('/whatsapp?error=conversation_not_found');
                return;
            }
            
            // Assigner la conversation à l'agent si pas encore assignée
            if (!$currentConversation['assigned_agent_id']) {
                $stmt = $pdo->prepare('UPDATE conversations SET assigned_agent_id = :agent_id WHERE id = :id');
                $stmt->execute(['agent_id' => $_SESSION['user_id'], 'id' => $conversationId]);
                $currentConversation['assigned_agent_id'] = $_SESSION['user_id'];
            }
            
            // Récupérer tous les messages de la conversation
            $stmt = $pdo->prepare('
                SELECT 
                    m.*,
                    u.name as user_name
                FROM messages m
                LEFT JOIN users u ON m.user_id = u.id
                WHERE m.conversation_id = :conversation_id
                ORDER BY m.created_at ASC
            ');
            $stmt->execute(['conversation_id' => $conversationId]);
            $messages = $stmt->fetchAll();
            
            // Marquer les messages comme lus
            $stmt = $pdo->prepare('
                UPDATE messages 
                SET status = "read" 
                WHERE conversation_id = :conversation_id 
                AND direction = "in" 
                AND status = "unread"
            ');
            $stmt->execute(['conversation_id' => $conversationId]);
            
            // Récupérer toutes les conversations pour la sidebar
            $stmt = $pdo->prepare('
                SELECT 
                    c.id,
                    c.contact_id,
                    c.assigned_agent_id,
                    c.status,
                    c.created_at,
                    c.updated_at,
                    co.name as contact_name,
                    co.phone as contact_phone,
                    co.email as contact_email,
                    (SELECT m.content FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message,
                    (SELECT m.created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.direction = "in" AND m.status = "unread") as unread_count
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.assigned_agent_id = :agent_id OR c.assigned_agent_id IS NULL
                ORDER BY c.updated_at DESC
            ');
            
            $stmt->execute(['agent_id' => $_SESSION['user_id']]);
            $conversations = $stmt->fetchAll();
            
            // Formater les données pour l'affichage
            foreach ($conversations as &$conv) {
                $conv['display_name'] = $conv['contact_name'] ?: $conv['contact_phone'];
                $conv['last_activity'] = $this->formatLastActivity($conv['last_message_time']);
                $conv['avatar_letter'] = strtoupper(substr($conv['display_name'], 0, 1));
            }
            
            $this->view('whatsapp/chat', [
                'conversations' => $conversations,
                'currentConversation' => $currentConversation,
                'currentConversationId' => $conversationId,
                'messages' => $messages,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['user_role']
                ]
            ]);
        } catch (\Exception $e) {
            $this->redirect('/whatsapp?error=error');
        }
    }
    
    public function sendMessage(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            return;
        }
        
        $conversationId = (int)($_POST['conversation_id'] ?? 0);
        $text = $_POST['text'] ?? '';
        
        if ($conversationId <= 0 || !$text) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes']);
            return;
        }
        
        try {
            $pdo = Database::getConnection();
            
            // Récupérer les informations de la conversation
            $stmt = $pdo->prepare('
                SELECT c.*, co.phone as contact_phone
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.id = :id
            ');
            $stmt->execute(['id' => $conversationId]);
            $conversation = $stmt->fetch();
            
            if (!$conversation) {
                http_response_code(404);
                echo json_encode(['error' => 'Conversation non trouvée']);
                return;
            }
            
            // Envoyer via CallMeBot
            $callMeBot = new CallMeBotService();
            $success = $callMeBot->sendWhatsApp($conversation['contact_phone'], $text);
            
            error_log("WhatsAppController: Tentative d'envoi vers {$conversation['contact_phone']} - Succès: " . ($success ? 'true' : 'false'));
            
            if ($success) {
                // Sauvegarder le message
                $messageModel = new Message();
                $messageId = $messageModel->create(
                    $conversationId,
                    $conversation['contact_id'],
                    $_SESSION['user_id'],
                    $text,
                    'out',
                    'sent'
                );
                
                // Mettre à jour la conversation
                $stmt = $pdo->prepare('UPDATE conversations SET updated_at = datetime(\'now\') WHERE id = :id');
                $stmt->execute(['id' => $conversationId]);
                
                echo json_encode([
                    'success' => true,
                    'message_id' => $messageId,
                    'timestamp' => date('c'),
                    'message' => [
                        'id' => $messageId,
                        'content' => $text,
                        'direction' => 'out',
                        'status' => 'sent',
                        'created_at' => date('c'),
                        'user_name' => $_SESSION['user_name']
                    ]
                ]);
            } else {
                error_log("WhatsAppController: Échec de l'envoi du message vers {$conversation['contact_phone']}");
                echo json_encode(['error' => 'Erreur lors de l\'envoi du message via WhatsApp. Vérifiez la configuration CallMeBot.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    public function search(): void
    {
        $searchTerm = $_GET['q'] ?? '';
        
        if (empty($searchTerm)) {
            echo json_encode(['conversations' => []]);
            return;
        }
        
        try {
            $pdo = Database::getConnection();
            
            $stmt = $pdo->prepare('
                SELECT 
                    c.id,
                    c.contact_id,
                    c.assigned_agent_id,
                    c.status,
                    c.created_at,
                    c.updated_at,
                    co.name as contact_name,
                    co.phone as contact_phone,
                    co.email as contact_email,
                    (SELECT m.content FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message,
                    (SELECT m.created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id AND m.direction = "in" AND m.status = "unread") as unread_count
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE (c.assigned_agent_id = :agent_id OR c.assigned_agent_id IS NULL)
                AND (co.name LIKE :search OR co.phone LIKE :search)
                ORDER BY c.updated_at DESC
            ');
            
            $searchPattern = "%{$searchTerm}%";
            $stmt->execute(['agent_id' => $_SESSION['user_id'], 'search' => $searchPattern]);
            $conversations = $stmt->fetchAll();
            
            // Formater les données
            foreach ($conversations as &$conv) {
                $conv['display_name'] = $conv['contact_name'] ?: $conv['contact_phone'];
                $conv['last_activity'] = $this->formatLastActivity($conv['last_message_time']);
                $conv['avatar_letter'] = strtoupper(substr($conv['display_name'], 0, 1));
            }
            
            echo json_encode(['conversations' => $conversations]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la recherche']);
        }
    }
    
    public function getContacts(): void
    {
        try {
            $pdo = Database::getConnection();
            
            $stmt = $pdo->prepare('
                SELECT id, name, phone, email, created_at
                FROM contacts
                ORDER BY name ASC
            ');
            $stmt->execute();
            $contacts = $stmt->fetchAll();
            
            echo json_encode(['contacts' => $contacts]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la récupération des contacts']);
        }
    }
    
    public function updateContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            return;
        }
        
        $contactId = $_POST['contact_id'] ?? null;
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $email = $_POST['email'] ?? '';
        
        if (!$contactId || !$name || !$phone) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes']);
            return;
        }
        
        try {
            $pdo = Database::getConnection();
            
            $stmt = $pdo->prepare('
                UPDATE contacts 
                SET name = :name, phone = :phone, email = :email, updated_at = datetime(\'now\')
                WHERE id = :id
            ');
            
            $success = $stmt->execute([
                'id' => $contactId,
                'name' => $name,
                'phone' => $phone,
                'email' => $email
            ]);
            
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Contact mis à jour']);
            } else {
                echo json_encode(['error' => 'Erreur lors de la mise à jour']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    public function deleteContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            return;
        }
        
        $contactId = $_POST['contact_id'] ?? null;
        
        if (!$contactId) {
            http_response_code(400);
            echo json_encode(['error' => 'ID du contact manquant']);
            return;
        }
        
        try {
            $pdo = Database::getConnection();
            
            // Vérifier s'il y a des conversations liées
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM conversations WHERE contact_id = :contact_id');
            $stmt->execute(['contact_id' => $contactId]);
            $conversationCount = $stmt->fetchColumn();
            
            if ($conversationCount > 0) {
                echo json_encode(['error' => 'Impossible de supprimer le contact : il a des conversations actives']);
                return;
            }
            
            // Supprimer le contact
            $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
            $success = $stmt->execute(['id' => $contactId]);
            
            if ($success) {
                echo json_encode(['success' => true, 'message' => 'Contact supprimé']);
            } else {
                echo json_encode(['error' => 'Erreur lors de la suppression']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    public function createConversation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            return;
        }
        
        $contactId = $_POST['contact_id'] ?? null;
        
        if (!$contactId) {
            http_response_code(400);
            echo json_encode(['error' => 'ID du contact manquant']);
            return;
        }
        
        try {
            $pdo = Database::getConnection();
            
            // Récupérer les informations du contact
            $stmt = $pdo->prepare('SELECT name, phone FROM contacts WHERE id = :id');
            $stmt->execute(['id' => $contactId]);
            $contact = $stmt->fetch();
            
            if (!$contact) {
                http_response_code(404);
                echo json_encode(['error' => 'Contact non trouvé']);
                return;
            }
            
            // Vérifier si une conversation existe déjà
            $stmt = $pdo->prepare('SELECT id FROM conversations WHERE contact_id = :contact_id');
            $stmt->execute(['contact_id' => $contactId]);
            $existingConversation = $stmt->fetch();
            
            if ($existingConversation) {
                echo json_encode([
                    'success' => true, 
                    'conversation_id' => $existingConversation['id'],
                    'message' => 'Conversation existante trouvée'
                ]);
                return;
            }
            
            // Créer une nouvelle conversation
            $conversationModel = new Conversation();
            $subject = "Conversation avec " . $contact['name'];
            $conversationId = $conversationModel->create($contactId, $subject);
            
            if ($conversationId) {
                // Assigner la conversation à l'agent actuel
                $stmt = $pdo->prepare('UPDATE conversations SET assigned_agent_id = :agent_id WHERE id = :id');
                $stmt->execute([
                    'agent_id' => $_SESSION['user_id'],
                    'id' => $conversationId
                ]);
                
                // Envoyer un message de bienvenue via CallMeBot
                $welcomeMessage = "Bonjour {$contact['name']} ! 👋\n\nComment puis-je vous aider aujourd'hui ?";
                
                $callMeBot = new CallMeBotService();
                $messageSent = $callMeBot->sendWhatsApp($contact['phone'], $welcomeMessage);
                
                // Sauvegarder le message de bienvenue
                $messageModel = new Message();
                $messageModel->create($conversationId, $contactId, $_SESSION['user_id'], $welcomeMessage, 'out', $messageSent ? 'sent' : 'failed');
                
                echo json_encode([
                    'success' => true, 
                    'conversation_id' => $conversationId,
                    'message' => 'Nouvelle conversation créée avec message de bienvenue',
                    'whatsapp_sent' => $messageSent
                ]);
            } else {
                echo json_encode(['error' => 'Erreur lors de la création de la conversation']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    private function formatLastActivity($timestamp): string
    {
        if (!$timestamp) return '';
        
        $now = new \DateTime();
        $time = new \DateTime($timestamp);
        $diff = $now->diff($time);
        
        if ($diff->days > 0) {
            return $diff->days . 'j';
        } elseif ($diff->h > 0) {
            return $diff->h . 'h';
        } elseif ($diff->i > 0) {
            return $diff->i . 'min';
        } else {
            return 'À l\'instant';
        }
    }
}
