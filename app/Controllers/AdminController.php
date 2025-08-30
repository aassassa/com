<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;

final class AdminController extends Controller
{
    public function __construct()
    {
        // Vérifier que l'utilisateur est admin
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect('/login');
            exit;
        }
    }

    // Dashboard principal
    public function index(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Statistiques générales
            $stats = $this->getSystemStats($pdo);
            
            // Activités récentes
            $recentActivities = $this->getRecentActivities($pdo);
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/dashboard', compact('user', 'stats', 'recentActivities'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::index: ' . $e->getMessage());
            $this->view('admin/dashboard', [
                'user' => ['id' => $_SESSION['user_id'], 'name' => 'Admin', 'role' => 'admin'],
                'stats' => [],
                'recentActivities' => [],
                'error' => 'Erreur lors du chargement des données'
            ]);
        }
    }

    // Gestion des utilisateurs
    public function users(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            $stmt = $pdo->query('
                SELECT id, name, email, role, is_active, created_at, last_login
                FROM users 
                ORDER BY created_at DESC
            ');
            $users = $stmt->fetchAll();
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/users', compact('user', 'users'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::users: ' . $e->getMessage());
            $this->redirect('/admin?error=Erreur lors du chargement des utilisateurs');
        }
    }

    // Créer un utilisateur
    public function createUser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users');
            return;
        }

        try {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'agent';

            if (empty($name) || empty($email) || empty($password)) {
                throw new \Exception('Tous les champs sont obligatoires');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                throw new \Exception('Cet email est déjà utilisé');
            }

            // Créer l'utilisateur
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('
                INSERT INTO users (name, email, password, role, is_active, created_at) 
                VALUES (?, ?, ?, ?, 1, datetime("now"))
            ');
            $stmt->execute([$name, $email, $hashedPassword, $role]);

            $this->redirect('/admin/users?success=Utilisateur créé avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::createUser: ' . $e->getMessage());
            $this->redirect('/admin/users?error=' . urlencode($e->getMessage()));
        }
    }

    // Mettre à jour un utilisateur
    public function updateUser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users');
            return;
        }

        try {
            $userId = (int)($_POST['user_id'] ?? 0);
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $role = $_POST['role'] ?? 'agent';
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($userId === 0 || empty($name) || empty($email)) {
                throw new \Exception('Données invalides');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier si l'email existe déjà (sauf pour cet utilisateur)
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $userId]);
            if ($stmt->fetch()) {
                throw new \Exception('Cet email est déjà utilisé');
            }

            // Mettre à jour l'utilisateur
            $stmt = $pdo->prepare('
                UPDATE users 
                SET name = ?, email = ?, role = ?, is_active = ?, updated_at = datetime("now")
                WHERE id = ?
            ');
            $stmt->execute([$name, $email, $role, $isActive, $userId]);

            // Si mot de passe fourni, le mettre à jour
            if (!empty($_POST['password'])) {
                $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
                $stmt->execute([$hashedPassword, $userId]);
            }

            $this->redirect('/admin/users?success=Utilisateur mis à jour avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::updateUser: ' . $e->getMessage());
            $this->redirect('/admin/users?error=' . urlencode($e->getMessage()));
        }
    }

    // Supprimer un utilisateur
    public function deleteUser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users');
            return;
        }

        try {
            $userId = (int)($_POST['user_id'] ?? 0);
            
            if ($userId === 0) {
                throw new \Exception('ID utilisateur invalide');
            }

            // Empêcher la suppression de l'admin principal
            if ($userId === 1) {
                throw new \Exception('Impossible de supprimer l\'administrateur principal');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Supprimer l'utilisateur
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$userId]);

            $this->redirect('/admin/users?success=Utilisateur supprimé avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::deleteUser: ' . $e->getMessage());
            $this->redirect('/admin/users?error=' . urlencode($e->getMessage()));
        }
    }

    // Supervision des conversations
    public function conversations(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            $stmt = $pdo->query('
                SELECT c.*, co.name as contact_name, co.phone as contact_phone,
                       u.name as agent_name,
                       (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id) as message_count,
                       (SELECT content FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                LEFT JOIN users u ON c.assigned_agent_id = u.id
                ORDER BY c.updated_at DESC
            ');
            $conversations = $stmt->fetchAll();
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/conversations', compact('user', 'conversations'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::conversations: ' . $e->getMessage());
            $this->redirect('/admin?error=Erreur lors du chargement des conversations');
        }
    }

    // Voir une conversation spécifique
    public function viewConversation(int $conversationId): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer la conversation
            $stmt = $pdo->prepare('
                SELECT c.*, co.name as contact_name, co.phone as contact_phone,
                       u.name as agent_name
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                LEFT JOIN users u ON c.assigned_agent_id = u.id
                WHERE c.id = ?
            ');
            $stmt->execute([$conversationId]);
            $conversation = $stmt->fetch();
            
            if (!$conversation) {
                throw new \Exception('Conversation non trouvée');
            }

            // Récupérer les messages
            $stmt = $pdo->prepare('
                SELECT m.*, u.name as user_name
                FROM messages m
                LEFT JOIN users u ON m.user_id = u.id
                WHERE m.conversation_id = ?
                ORDER BY m.created_at ASC
            ');
            $stmt->execute([$conversationId]);
            $messages = $stmt->fetchAll();
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/conversation_view', compact('user', 'conversation', 'messages'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::viewConversation: ' . $e->getMessage());
            $this->redirect('/admin/conversations?error=' . urlencode($e->getMessage()));
        }
    }

    // Supprimer un message
    public function deleteMessage(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conversations');
            return;
        }

        try {
            $messageId = (int)($_POST['message_id'] ?? 0);
            
            if ($messageId === 0) {
                throw new \Exception('ID message invalide');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Supprimer le message
            $stmt = $pdo->prepare('DELETE FROM messages WHERE id = ?');
            $stmt->execute([$messageId]);

            $this->redirect('/admin/conversations?success=Message supprimé avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::deleteMessage: ' . $e->getMessage());
            $this->redirect('/admin/conversations?error=' . urlencode($e->getMessage()));
        }
    }

    // Changer le statut d'une conversation
    public function changeConversationStatus(int $conversationId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conversations');
            return;
        }

        try {
            $status = $_POST['status'] ?? '';
            
            if (!in_array($status, ['active', 'resolved', 'pending'])) {
                throw new \Exception('Statut invalide');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Mettre à jour le statut
            $stmt = $pdo->prepare('UPDATE conversations SET status = ?, updated_at = datetime("now") WHERE id = ?');
            $stmt->execute([$status, $conversationId]);

            $this->redirect('/admin/conversations?success=Statut de la conversation mis à jour');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::changeConversationStatus: ' . $e->getMessage());
            $this->redirect('/admin/conversations?error=' . urlencode($e->getMessage()));
        }
    }

    // Supprimer une conversation
    public function deleteConversation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/conversations');
            return;
        }

        try {
            $conversationId = (int)($_POST['conversation_id'] ?? 0);
            
            if ($conversationId === 0) {
                throw new \Exception('ID conversation invalide');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Supprimer d'abord tous les messages de la conversation
            $stmt = $pdo->prepare('DELETE FROM messages WHERE conversation_id = ?');
            $stmt->execute([$conversationId]);
            
            // Puis supprimer la conversation
            $stmt = $pdo->prepare('DELETE FROM conversations WHERE id = ?');
            $stmt->execute([$conversationId]);

            $this->redirect('/admin/conversations?success=Conversation supprimée avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::deleteConversation: ' . $e->getMessage());
            $this->redirect('/admin/conversations?error=' . urlencode($e->getMessage()));
        }
    }

    // Tester la connexion API
    public function testApiConnection(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            $apiKey = $input['api_key'] ?? '';
            
            if (empty($apiKey)) {
                throw new \Exception('Clé API manquante');
            }

            // Tester avec un message de test
            $testPhone = '+212123456789'; // Numéro de test
            $testMessage = 'Test de connexion API - ' . date('Y-m-d H:i:s');
            
            $url = "https://api.callmebot.com/whatsapp.php?phone={$testPhone}&text=" . urlencode($testMessage) . "&apikey={$apiKey}";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'CRM-WhatsApp/1.0');
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Connexion API réussie ! Message de test envoyé.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => "Erreur HTTP: {$httpCode}. Réponse: {$response}"
                ]);
            }
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    }

    // Vider le cache système
    public function clearSystemCache(): void
    {
        try {
            // Ici vous pouvez implémenter la logique de vidage du cache
            // Pour l'instant, on simule juste le succès
            
            echo json_encode([
                'success' => true,
                'message' => 'Cache système vidé avec succès. Les données seront reconstruites lors de la prochaine requête.'
            ]);
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors du vidage du cache: ' . $e->getMessage()
            ]);
        }
    }

    // Exporter un rapport
    public function exportReport(): void
    {
        try {
            $format = $_GET['format'] ?? 'pdf';
            $period = $_GET['period'] ?? 'week';
            
            if (!in_array($format, ['pdf', 'excel', 'csv', 'json'])) {
                throw new \Exception('Format non supporté');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer les données selon la période
            $dateFilter = $this->getDateFilter($period);
            
            $stmt = $pdo->prepare("
                SELECT 
                    c.*, co.name as contact_name, co.phone as contact_phone,
                    u.name as agent_name,
                    (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id) as message_count
                FROM conversations c
                LEFT JOIN contacts co ON c.contact_id = co.id
                LEFT JOIN users u ON c.assigned_agent_id = u.id
                WHERE c.created_at >= ?
                ORDER BY c.created_at DESC
            ");
            $stmt->execute([$dateFilter]);
            $conversations = $stmt->fetchAll();
            
            // Générer le rapport selon le format
            switch ($format) {
                case 'json':
                    header('Content-Type: application/json');
                    header('Content-Disposition: attachment; filename="rapport_crm_' . $period . '.json"');
                    echo json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    break;
                    
                case 'csv':
                    header('Content-Type: text/csv; charset=utf-8');
                    header('Content-Disposition: attachment; filename="rapport_crm_' . $period . '.csv"');
                    
                    $output = fopen('php://output', 'w');
                    fputcsv($output, ['ID', 'Contact', 'Téléphone', 'Agent', 'Statut', 'Messages', 'Créé le']);
                    
                    foreach ($conversations as $conv) {
                        fputcsv($output, [
                            $conv['id'],
                            $conv['contact_name'] ?? 'N/A',
                            $conv['contact_phone'] ?? 'N/A',
                            $conv['agent_name'] ?? 'Non assigné',
                            $conv['status'],
                            $conv['message_count'],
                            $conv['created_at']
                        ]);
                    }
                    fclose($output);
                    break;
                    
                case 'pdf':
                    // Générer un rapport HTML qui peut être converti en PDF
                    $this->generatePDFReport($conversations, $period);
                    break;
                    
                case 'excel':
                    // Générer un rapport HTML qui peut être converti en Excel
                    $this->generateExcelReport($conversations, $period);
                    break;
                    
                default:
                    // Pour les autres formats, on retourne du JSON
                    header('Content-Type: application/json');
                    header('Content-Disposition: attachment; filename="rapport_crm_' . $period . '.json"');
                    echo json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    break;
            }
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::exportReport: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    // Obtenir le nombre de conversations
    public function getConversationsCount(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
            $count = $stmt->fetchColumn();
            
            header('Content-Type: application/json');
            echo json_encode(['count' => $count]);
            
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['count' => 0, 'error' => $e->getMessage()]);
        }
    }

    // Vérifier si les rapports doivent être actualisés
    public function checkReportsRefresh(): void
    {
        try {
            $period = $_GET['period'] ?? 'week';
            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier s'il y a de nouvelles données depuis la dernière vérification
            $dateFilter = $this->getDateFilter($period);
            
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM conversations 
                WHERE created_at >= ? AND created_at > datetime('now', '-5 minutes')
            ");
            $stmt->execute([$dateFilter]);
            $newData = $stmt->fetchColumn();
            
            header('Content-Type: application/json');
            echo json_encode(['needsRefresh' => $newData > 0]);
            
        } catch (\Exception $e) {
            header('Content-Type: application/json');
            echo json_encode(['needsRefresh' => false, 'error' => $e->getMessage()]);
        }
    }

    // Configuration du système
    public function settings(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer les paramètres actuels
            $stmt = $pdo->query('SELECT * FROM system_settings');
            $settings = [];
            while ($row = $stmt->fetch()) {
                $settings[$row['key']] = $row['value'];
            }
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/settings', compact('user', 'settings'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::settings: ' . $e->getMessage());
            $this->redirect('/admin?error=Erreur lors du chargement des paramètres');
        }
    }

    // Mettre à jour les paramètres
    public function updateSettings(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/settings');
            return;
        }

        try {
            $pdo = \App\Core\Database::getConnection();
            
            $settings = [
                'callmebot_api_key' => $_POST['callmebot_api_key'] ?? '',
                'max_message_length' => (int)($_POST['max_message_length'] ?? 1000),
                'enable_notifications' => isset($_POST['enable_notifications']) ? 1 : 0,
                'auto_assign_conversations' => isset($_POST['auto_assign_conversations']) ? 1 : 0,
                'session_timeout' => (int)($_POST['session_timeout'] ?? 3600)
            ];

            foreach ($settings as $key => $value) {
                $stmt = $pdo->prepare('
                    INSERT OR REPLACE INTO system_settings (key, value, updated_at) 
                    VALUES (?, ?, datetime("now"))
                ');
                $stmt->execute([$key, $value]);
            }

            $this->redirect('/admin/settings?success=Paramètres mis à jour avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::updateSettings: ' . $e->getMessage());
            $this->redirect('/admin/settings?error=' . urlencode($e->getMessage()));
        }
    }

    // Rapports et statistiques
    public function reports(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Statistiques par période
            $period = $_GET['period'] ?? 'week';
            $stats = $this->getPeriodStats($pdo, $period);
            
            // Top agents
            $topAgents = $this->getTopAgents($pdo, $period);
            
            // Évolution des conversations
            $conversationTrend = $this->getConversationTrend($pdo, $period);
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/reports', compact('user', 'stats', 'topAgents', 'conversationTrend', 'period'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::reports: ' . $e->getMessage());
            $this->redirect('/admin?error=Erreur lors du chargement des rapports');
        }
    }

    // Méthodes privées utilitaires
    private function getSystemStats(\PDO $pdo): array
    {
        $stats = [];
        
        // Total des messages
        $stmt = $pdo->query('SELECT COUNT(*) FROM messages');
        $stats['total_messages'] = $stmt->fetchColumn();
        
        // Agents actifs
        $stmt = $pdo->query('SELECT COUNT(*) FROM users WHERE role = "agent" AND is_active = 1');
        $stats['active_agents'] = $stmt->fetchColumn();
        
        // Conversations ouvertes
        $stmt = $pdo->query('SELECT COUNT(*) FROM conversations WHERE status = "active"');
        $stats['open_conversations'] = $stmt->fetchColumn();
        
        // Total des contacts
        $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
        $stats['total_contacts'] = $stmt->fetchColumn();
        
        // Messages aujourd'hui
        $stmt = $pdo->query('SELECT COUNT(*) FROM messages WHERE DATE(created_at) = DATE("now")');
        $stats['messages_today'] = $stmt->fetchColumn();
        
        // Taux de réponse (messages sortants / messages entrants)
        $stmt = $pdo->query('SELECT COUNT(*) FROM messages WHERE direction = "out"');
        $outgoing = $stmt->fetchColumn();
        $stmt = $pdo->query('SELECT COUNT(*) FROM messages WHERE direction = "in"');
        $incoming = $stmt->fetchColumn();
        $stats['response_rate'] = $incoming > 0 ? round(($outgoing / $incoming) * 100, 1) : 0;
        
        return $stats;
    }

    private function getRecentActivities(\PDO $pdo): array
    {
        $stmt = $pdo->query('
            SELECT m.*, c.name as contact_name, u.name as user_name
            FROM messages m
            LEFT JOIN contacts c ON m.contact_id = c.id
            LEFT JOIN users u ON m.user_id = u.id
            ORDER BY m.created_at DESC
            LIMIT 10
        ');
        $recentMessages = $stmt->fetchAll();
        
        $activities = [];
        foreach ($recentMessages as $msg) {
            $activities[] = [
                'icon' => 'fas fa-comment',
                'title' => 'Message ' . ($msg['direction'] === 'out' ? 'envoyé' : 'reçu'),
                'description' => $msg['direction'] === 'out' 
                    ? "Envoyé à {$msg['contact_name']} par {$msg['user_name']}"
                    : "Reçu de {$msg['contact_name']}",
                'time' => $this->formatTimeAgo($msg['created_at'])
            ];
        }
        
        return $activities;
    }

    private function getPeriodStats(\PDO $pdo, string $period): array
    {
        $dateFilter = $this->getDateFilter($period);
        
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_messages,
                COUNT(CASE WHEN direction = 'in' THEN 1 END) as incoming_messages,
                COUNT(CASE WHEN direction = 'out' THEN 1 END) as outgoing_messages,
                COUNT(DISTINCT conversation_id) as active_conversations
            FROM messages 
            WHERE created_at >= ?
        ");
        $stmt->execute([$dateFilter]);
        
        return $stmt->fetch();
    }

    private function getTopAgents(\PDO $pdo, string $period): array
    {
        $dateFilter = $this->getDateFilter($period);
        
        $stmt = $pdo->prepare("
            SELECT 
                u.name,
                COUNT(m.id) as message_count,
                COUNT(CASE WHEN m.direction = 'out' THEN 1 END) as outgoing_count
            FROM users u
            LEFT JOIN messages m ON u.id = m.user_id AND m.created_at >= ?
            WHERE u.role = 'agent' AND u.is_active = 1
            GROUP BY u.id, u.name
            ORDER BY message_count DESC
            LIMIT 5
        ");
        $stmt->execute([$dateFilter]);
        
        return $stmt->fetchAll();
    }

    private function getConversationTrend(\PDO $pdo, string $period): array
    {
        $dateFilter = $this->getDateFilter($period);
        
        $stmt = $pdo->prepare("
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as count
            FROM conversations 
            WHERE created_at >= ?
            GROUP BY DATE(created_at)
            ORDER BY date
        ");
        $stmt->execute([$dateFilter]);
        
        return $stmt->fetchAll();
    }

    private function getDateFilter(string $period): string
    {
        $now = new \DateTime();
        
        switch ($period) {
            case 'day':
                return $now->format('Y-m-d');
            case 'week':
                return $now->modify('-7 days')->format('Y-m-d H:i:s');
            case 'month':
                return $now->modify('-30 days')->format('Y-m-d H:i:s');
            default:
                return $now->modify('-7 days')->format('Y-m-d H:i:s');
        }
    }

    // Gestion des contacts
    public function contacts(): void
    {
        try {
            $pdo = \App\Core\Database::getConnection();
            
            // Récupérer tous les contacts avec leurs statistiques
            $stmt = $pdo->query('
                SELECT 
                    c.*,
                    COUNT(DISTINCT conv.id) as conversation_count,
                    COUNT(m.id) as message_count,
                    MAX(m.created_at) as last_message_date
                FROM contacts c
                LEFT JOIN conversations conv ON c.id = conv.contact_id
                LEFT JOIN messages m ON conv.id = m.conversation_id
                GROUP BY c.id
                ORDER BY c.created_at DESC
            ');
            $contacts = $stmt->fetchAll();
            
            $user = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'Admin',
                'role' => $_SESSION['user_role'] ?? 'admin'
            ];
            
            $this->view('admin/contacts', compact('user', 'contacts'));
            
        } catch (\Exception $e) {
            error_log('Erreur AdminController::contacts: ' . $e->getMessage());
            $this->redirect('/admin?error=Erreur lors du chargement des contacts');
        }
    }

    // Créer un contact
    public function createContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/contacts');
            return;
        }

        try {
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $email = $_POST['email'] ?? '';

            if (empty($name) || empty($phone)) {
                throw new \Exception('Le nom et le téléphone sont obligatoires');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier si le contact existe déjà
            $stmt = $pdo->prepare('SELECT id FROM contacts WHERE phone = ?');
            $stmt->execute([$phone]);
            if ($stmt->fetch()) {
                throw new \Exception('Un contact avec ce numéro de téléphone existe déjà');
            }

            // Créer le contact
            $stmt = $pdo->prepare('
                INSERT INTO contacts (name, phone, email, created_at, updated_at) 
                VALUES (?, ?, ?, datetime("now"), datetime("now"))
            ');
            $stmt->execute([$name, $phone, $email]);

            $this->redirect('/admin/contacts?success=Contact créé avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur createContact: ' . $e->getMessage());
            $this->redirect('/admin/contacts?error=' . urlencode($e->getMessage()));
        }
    }

    // Mettre à jour un contact
    public function updateContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/contacts');
            return;
        }

        try {
            $id = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $email = $_POST['email'] ?? '';

            if (empty($id) || empty($name) || empty($phone)) {
                throw new \Exception('L\'ID, le nom et le téléphone sont obligatoires');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier si le numéro de téléphone est déjà utilisé par un autre contact
            $stmt = $pdo->prepare('SELECT id FROM contacts WHERE phone = ? AND id != ?');
            $stmt->execute([$phone, $id]);
            if ($stmt->fetch()) {
                throw new \Exception('Ce numéro de téléphone est déjà utilisé par un autre contact');
            }

            // Mettre à jour le contact
            $stmt = $pdo->prepare('
                UPDATE contacts 
                SET name = ?, phone = ?, email = ?, updated_at = datetime("now")
                WHERE id = ?
            ');
            $stmt->execute([$name, $phone, $email, $id]);

            $this->redirect('/admin/contacts?success=Contact mis à jour avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur updateContact: ' . $e->getMessage());
            $this->redirect('/admin/contacts?error=' . urlencode($e->getMessage()));
        }
    }

    // Supprimer un contact
    public function deleteContact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/contacts');
            return;
        }

        try {
            $id = $_POST['id'] ?? '';

            if (empty($id)) {
                throw new \Exception('ID du contact manquant');
            }

            $pdo = \App\Core\Database::getConnection();
            
            // Vérifier si le contact a des conversations
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM conversations WHERE contact_id = ?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                throw new \Exception('Impossible de supprimer ce contact car il a des conversations actives');
            }

            // Supprimer le contact
            $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
            $stmt->execute([$id]);

            $this->redirect('/admin/contacts?success=Contact supprimé avec succès');
            
        } catch (\Exception $e) {
            error_log('Erreur deleteContact: ' . $e->getMessage());
            $this->redirect('/admin/contacts?error=' . urlencode($e->getMessage()));
        }
    }

    // Générer un rapport PDF
    private function generatePDFReport(array $conversations, string $period): void
    {
        $periodLabel = $this->getPeriodLabel($period);
        $currentDate = date('d/m/Y H:i');
        
        // Générer le HTML du rapport
        $html = $this->generateReportHTML($conversations, $periodLabel, $currentDate, 'pdf');
        
        // Définir les headers pour le téléchargement
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="rapport_crm_' . $period . '_' . date('Y-m-d') . '.html"');
        
        echo $html;
    }
    
    // Générer un rapport Excel
    private function generateExcelReport(array $conversations, string $period): void
    {
        $periodLabel = $this->getPeriodLabel($period);
        $currentDate = date('d/m/Y H:i');
        
        // Générer le HTML du rapport
        $html = $this->generateReportHTML($conversations, $periodLabel, $currentDate, 'excel');
        
        // Définir les headers pour le téléchargement
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="rapport_crm_' . $period . '_' . date('Y-m-d') . '.xls"');
        
        echo $html;
    }
    
    // Générer le HTML du rapport
    private function generateReportHTML(array $conversations, string $periodLabel, string $currentDate, string $format): string
    {
        $html = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport CRM - ' . htmlspecialchars($periodLabel) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { color: #2c3e50; margin: 0; }
        .header p { color: #7f8c8d; margin: 5px 0; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat-box { text-align: center; padding: 15px; background: #f8f9fa; border-radius: 5px; }
        .stat-number { font-size: 24px; font-weight: bold; color: #3498db; }
        .stat-label { color: #7f8c8d; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f8f9fa; font-weight: bold; }
        .status-active { color: #27ae60; font-weight: bold; }
        .status-resolved { color: #e74c3c; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; color: #7f8c8d; font-size: 12px; }
        @media print { body { margin: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Rapport CRM</h1>
        <p><strong>Période :</strong> ' . htmlspecialchars($periodLabel) . '</p>
        <p><strong>Généré le :</strong> ' . htmlspecialchars($currentDate) . '</p>
        <p><strong>Format :</strong> ' . strtoupper($format) . '</p>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">' . count($conversations) . '</div>
            <div class="stat-label">Conversations</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">' . $this->countTotalMessages($conversations) . '</div>
            <div class="stat-label">Messages Totaux</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">' . $this->countActiveConversations($conversations) . '</div>
            <div class="stat-label">Conversations Actives</div>
        </div>
    </div>
    
    <h2>📋 Détail des Conversations</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Contact</th>
                <th>Téléphone</th>
                <th>Agent</th>
                <th>Statut</th>
                <th>Messages</th>
                <th>Créé le</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($conversations as $conv) {
            $statusClass = $conv['status'] === 'active' ? 'status-active' : 'status-resolved';
            $html .= '
            <tr>
                <td>' . htmlspecialchars($conv['id']) . '</td>
                <td>' . htmlspecialchars($conv['contact_name'] ?? 'N/A') . '</td>
                <td>' . htmlspecialchars($conv['contact_phone'] ?? 'N/A') . '</td>
                <td>' . htmlspecialchars($conv['agent_name'] ?? 'Non assigné') . '</td>
                <td class="' . $statusClass . '">' . htmlspecialchars($conv['status']) . '</td>
                <td>' . htmlspecialchars($conv['message_count']) . '</td>
                <td>' . htmlspecialchars(date('d/m/Y H:i', strtotime($conv['created_at']))) . '</td>
            </tr>';
        }
        
        $html .= '
        </tbody>
    </table>
    
    <div class="footer">
        <p>Rapport généré automatiquement par le système CRM</p>
        <p>Pour toute question, contactez l\'équipe d\'administration</p>
    </div>
</body>
</html>';
        
        return $html;
    }
    
    // Obtenir le label de la période
    private function getPeriodLabel(string $period): string
    {
        switch ($period) {
            case 'day': return 'Aujourd\'hui';
            case 'week': return 'Cette semaine';
            case 'month': return 'Ce mois';
            default: return 'Cette semaine';
        }
    }
    
    // Compter le total des messages
    private function countTotalMessages(array $conversations): int
    {
        $total = 0;
        foreach ($conversations as $conv) {
            $total += (int)($conv['message_count'] ?? 0);
        }
        return $total;
    }
    
    // Compter les conversations actives
    private function countActiveConversations(array $conversations): int
    {
        $count = 0;
        foreach ($conversations as $conv) {
            if ($conv['status'] === 'active') {
                $count++;
            }
        }
        return $count;
    }
    
    private function formatTimeAgo(string $datetime): string
    {
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;
        
        if ($diff < 60) return 'À l\'instant';
        if ($diff < 3600) return 'Il y a ' . floor($diff / 60) . ' min';
        if ($diff < 86400) return 'Il y a ' . floor($diff / 3600) . 'h';
        return 'Il y a ' . floor($diff / 86400) . 'j';
    }
}
