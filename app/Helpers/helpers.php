<?php

if (!function_exists('csrf_token')) {
    /**
     * Génère un jeton CSRF s'il n'existe pas déjà dans la session
     * et retourne le jeton
     */
    function csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Génère un champ caché avec le jeton CSRF
     */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    /**
     * Vérifie si le jeton CSRF est valide
     */
    function verify_csrf_token(string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }
}

// Fonction pour afficher les données de débogage
if (!function_exists('dd')) {
    function dd($data) {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

// Fonction pour échapper les sorties
if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);
    }
}

// Fonction pour rediriger
if (!function_exists('redirect')) {
    function redirect(string $path) {
        header('Location: ' . $path);
        exit();
    }
}

// Fonction pour obtenir l'URL de base
if (!function_exists('base_url')) {
    function base_url(string $path = ''): string {
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                   '://' . $_SERVER['HTTP_HOST'];
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}

// Fonction pour obtenir l'URL complète
if (!function_exists('url')) {
    function url(string $path = ''): string {
        return base_url($path);
    }
}

// Fonction pour obtenir l'URL de l'asset
if (!function_exists('asset')) {
    function asset(string $path): string {
        return base_url('public/' . ltrim($path, '/'));
    }
}

// Fonctions de gestion de session
if (!function_exists('session_get')) {
    /**
     * Récupère une valeur de session
     * @param string $key Clé de la session
     * @param mixed $default Valeur par défaut si la clé n'existe pas
     * @return mixed
     */
    function session_get(string $key, $default = null) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION[$key] ?? $default;
    }
}

if (!function_exists('session_set')) {
    /**
     * Définit une valeur de session
     * @param string $key Clé de la session
     * @param mixed $value Valeur à stocker
     * @return void
     */
    function session_set(string $key, $value): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION[$key] = $value;
    }
}

if (!function_exists('session_has')) {
    /**
     * Vérifie si une clé de session existe
     * @param string $key Clé de la session
     * @return bool
     */
    function session_has(string $key): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION[$key]);
    }
}

if (!function_exists('session_remove')) {
    /**
     * Supprime une clé de session
     * @param string $key Clé de la session à supprimer
     * @return void
     */
    function session_remove(string $key): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        unset($_SESSION[$key]);
    }
}

if (!function_exists('session_flash')) {
    /**
     * Définit un message flash
     * @param string $key Clé du message
     * @param string $message Message à afficher
     * @return void
     */
    function session_flash(string $key, string $message): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['flash'])) {
            $_SESSION['flash'] = [];
        }
        
        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('session_get_flash')) {
    /**
     * Récupère et supprime un message flash
     * @param string $key Clé du message
     * @param mixed $default Valeur par défaut si la clé n'existe pas
     * @return mixed
     */
    function session_get_flash(string $key, $default = null) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $message = $_SESSION['flash'][$key] ?? $default;
        unset($_SESSION['flash'][$key]);
        
        return $message;
    }
}

if (!function_exists('old')) {
    /**
     * Récupère une ancienne valeur de formulaire
     * @param string $key Clé de la valeur à récupérer
     * @param mixed $default Valeur par défaut si la clé n'existe pas
     * @return mixed
     */
    function old(string $key, $default = '') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION['old'][$key] ?? $default;
    }
}
