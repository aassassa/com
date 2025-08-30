<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Message;
use App\Models\Conversation;
use App\Models\Contact;

final class DashboardController extends Controller
{
    public function index(): void
    {
        // Vérifier l'authentification
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }
        
        $userRole = $_SESSION['user_role'] ?? 'agent';
        
        if ($userRole === 'admin') {
            $this->showAdminDashboard();
        } else {
            $this->showAgentDashboard();
        }
    }
    
    private function showAdminDashboard(): void
    {
        // Rediriger vers la nouvelle interface d'administration
        $this->redirect('/admin');
    }
    
    private function showAgentDashboard(): void
    {
        // Rediriger vers l'interface WhatsApp moderne pour les agents
        $this->redirect('/whatsapp');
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
