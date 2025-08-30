<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\WhatsAppReceiverService;

final class WhatsAppReceiverController extends Controller
{
    /**
     * Endpoint pour recevoir les messages via webhook externe
     */
    public function webhook(): void
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true) ?: $_POST;

        try {
            $service = new WhatsAppReceiverService();
            $result = $service->receiveViaWebhook($data);
            
            http_response_code(200);
            echo json_encode($result);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Endpoint pour simuler la réception de messages (tests)
     */
    public function simulate(): void
    {
        $phone = $_POST['phone'] ?? $_GET['phone'] ?? '';
        $text = $_POST['text'] ?? $_GET['text'] ?? '';
        $name = $_POST['name'] ?? $_GET['name'] ?? null;

        if (empty($phone) || empty($text)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Phone et text requis']);
            return;
        }

        try {
            $service = new WhatsAppReceiverService();
            $result = $service->simulateIncomingMessage($phone, $text, $name);
            
            http_response_code(200);
            echo json_encode($result);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Endpoint pour vérifier les nouveaux messages
     */
    public function checkNew(): void
    {
        try {
            $service = new WhatsAppReceiverService();
            $newMessages = $service->checkForNewMessages();
            
            http_response_code(200);
            echo json_encode([
                'status' => 'success',
                'count' => count($newMessages),
                'messages' => $newMessages
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Interface de test pour la réception hybride
     */
    public function test(): void
    {
        $this->view('whatsapp_receiver/test');
    }
}
