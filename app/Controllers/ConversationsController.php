<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Conversation;
use App\Models\Message;

final class ConversationsController extends Controller
{
    public function index(): void
    {
        // Simple liste: dernières conversations (join contact)
        $db = Database::getConnection();
        $stmt = $db->query('SELECT conversations.*, contacts.name as contact_name FROM conversations JOIN contacts ON contacts.id = conversations.contact_id ORDER BY conversations.updated_at DESC');
        $conversations = $stmt->fetchAll();
        $this->view('conversations/index', compact('conversations'));
    }

    public function show(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) { $this->redirect('/conversations'); return; }
        $convModel = new Conversation();
        $msgModel = new Message();
        $conversation = $convModel->find($id);
        if (!$conversation) { $this->redirect('/conversations'); return; }
        $messages = $msgModel->forConversation($id);
        $this->view('conversations/show', compact('conversation', 'messages'));
    }
}


