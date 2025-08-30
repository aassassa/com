<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Contact;
use App\Services\CallMeBotService;

final class MessagesController extends Controller
{
    public function send(): void
    {
        $conversationId = (int)($_POST['conversation_id'] ?? 0);
        $text = trim($_POST['text'] ?? '');
        if ($conversationId <= 0 || $text === '') {
            $this->redirect('/conversations');
            return;
        }
        $convModel = new Conversation();
        $conversation = $convModel->find($conversationId);
        if (!$conversation) { $this->redirect('/conversations'); return; }

        // Récupère le téléphone du contact
        $contact = (new Contact())->find((int)$conversation['contact_id']);
        if (!$contact) { $this->redirect('/conversations'); return; }

        $service = new CallMeBotService();
        $ok = $service->sendWhatsApp($contact['phone'], $text);
        $status = $ok ? 'sent' : 'failed';
        (new Message())->create($conversationId, 'outbound', $text, $status);
        $convModel->touch($conversationId);
        $this->redirect('/conversations/show?id=' . $conversationId);
    }
}


