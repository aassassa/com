<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\CallMeBotService;

final class MessagingController extends Controller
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
            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer les conversations de l'agent connecté
            $stmt = $pdo->prepare('
                SELECT c.*, co.name as contact_name, co.phone as contact_phone,
                       (SELECT COUNT(*) FROM messages m WHERE m.conversation_id = c.id) as message_count,
                       (SELECT m.created_at FROM messages m WHERE m.conversation_id = c.id ORDER BY m.created_at DESC LIMIT 1) as last_message_time
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.assigned_agent_id = :agent_id OR c.assigned_agent_id IS NULL
                ORDER BY c.updated_at DESC
            ');
            
            $stmt->execute(['agent_id' => $_SESSION['user_id']]);
            $conversations = $stmt->fetchAll();
            
            $this->view('messaging/index', [
                'conversations' => $conversations,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['user_role']
                ]
            ]);
        } catch (\Exception $e) {
            $this->view('messaging/index', [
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
    
    public function show(int $conversationId): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer la conversation
            $stmt = $pdo->prepare('
                SELECT c.*, co.name as contact_name, co.phone as contact_phone
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                WHERE c.id = :id
            ');
            $stmt->execute(['id' => $conversationId]);
            $conversation = $stmt->fetch();
            
            if (!$conversation) {
                $this->redirect('/messaging?error=conversation_not_found');
                return;
            }
            
            // Récupérer les messages
            $stmt = $pdo->prepare('
                SELECT m.*, u.name as user_name
                FROM messages m
                LEFT JOIN users u ON m.user_id = u.id
                WHERE m.conversation_id = :conversation_id
                ORDER BY m.created_at ASC
            ');
            $stmt->execute(['conversation_id' => $conversationId]);
            $messages = $stmt->fetchAll();
            
            // Assigner la conversation à l'agent si pas encore assignée
            if (!$conversation['assigned_agent_id']) {
                $stmt = $pdo->prepare('UPDATE conversations SET assigned_agent_id = :agent_id WHERE id = :id');
                $stmt->execute(['agent_id' => $_SESSION['user_id'], 'id' => $conversationId]);
            }
            
            $this->view('messaging/show', [
                'conversation' => $conversation,
                'messages' => $messages,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'name' => $_SESSION['user_name'],
                    'role' => $_SESSION['user_role']
                ]
            ]);
        } catch (\Exception $e) {
            $this->redirect('/messaging?error=error');
        }
    }
    
    public function send(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
            return;
        }
        
        $conversationId = $_POST['conversation_id'] ?? null;
        $message = $_POST['message'] ?? '';
        $contactPhone = $_POST['contact_phone'] ?? '';
        
        if (!$conversationId || !$message || !$contactPhone) {
            http_response_code(400);
            echo json_encode(['error' => 'Données manquantes']);
            return;
        }
        
        try {
            // Envoyer via CallMeBot
            $callMeBot = new CallMeBotService();
            $success = $callMeBot->sendMessage($contactPhone, $message);
            
            if ($success) {
                // Sauvegarder le message
                $messageModel = new Message();
                $messageId = $messageModel->create([
                    'conversation_id' => $conversationId,
                    'contact_id' => $_POST['contact_id'] ?? null,
                    'user_id' => $_SESSION['user_id'],
                    'content' => $message,
                    'direction' => 'outbound',
                    'status' => 'sent'
                ]);
                
                // Mettre à jour la conversation
                $conversationModel = new Conversation();
                $conversationModel->touch($conversationId);
                
                echo json_encode([
                    'success' => true,
                    'message_id' => $messageId,
                    'timestamp' => date('c')
                ]);
            } else {
                echo json_encode(['error' => 'Erreur lors de l\'envoi']);
            }
        } catch (\Exception $e) {
            echo json_encode(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    public function addContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $email = $_POST['email'] ?? '';
            
            if (empty($name) || empty($phone)) {
                $this->view('messaging/add_contact', ['error' => 'Nom et téléphone requis']);
                return;
            }
            
            try {
                $contactModel = new Contact();
                $contactId = $contactModel->create($name, $phone, $email);
                
                if ($contactId) {
                    $this->redirect('/messaging?success=contact_added');
                } else {
                    $this->view('messaging/add_contact', ['error' => 'Erreur lors de la création']);
                }
            } catch (\Exception $e) {
                $this->view('messaging/add_contact', ['error' => 'Erreur: ' . $e->getMessage()]);
            }
        } else {
            $this->view('messaging/add_contact');
        }
    }
}
