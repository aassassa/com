<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $template, array $data = [], bool $noLayout = false): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = BASE_PATH . '/app/Views/' . $template . '.php';
        $layoutFile = BASE_PATH . '/app/Views/layout.php';

        ob_start();
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo 'View not found: ' . htmlspecialchars($template);
        }
        $content = ob_get_clean();
        
        // Si noLayout est défini et vrai, n'utilisez pas le layout
        if ($noLayout === true) {
            echo $content;
        } else {
            require $layoutFile;
        }
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
    
    /**
     * Définit un message flash
     * @param string $type Type de message (success, error, etc.)
     * @param string $message Message à afficher
     */
    protected function setFlash(string $type, string $message): void
    {
        session_flash($type, $message);
    }
    
    /**
     * Vérifie si un utilisateur est connecté
     * @return bool True si un utilisateur est connecté, false sinon
     */
    protected function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    protected function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Envoie une réponse JSON
     * @param array $data Données à envoyer au format JSON
     * @param int $statusCode Code de statut HTTP (par défaut: 200)
     * @param array $headers En-têtes HTTP supplémentaires
     */
    protected function jsonResponse(array $data, int $statusCode = 200, array $headers = []): void
    {
        // Désactiver la mise en mémoire tampon de sortie
        if (ob_get_level() > 0) {
            ob_clean();
        }
        
        // Définir le code d'état HTTP
        http_response_code($statusCode);
        
        // Définir l'en-tête Content-Type par défaut
        header('Content-Type: application/json');
        
        // Ajouter les en-têtes personnalisés
        foreach ($headers as $name => $value) {
            header("$name: $value");
        }
        
        // Désactiver la mise en cache pour les réponses JSON
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');
        
        // Encoder et envoyer les données JSON
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        
        // Arrêter l'exécution du script
        exit;
    }
}
