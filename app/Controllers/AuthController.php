<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use Exception;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        // Vérifier si l'utilisateur est déjà connecté
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }
        
        // Afficher le formulaire de connexion
        $data = [
            'title' => 'Connexion',
            'old' => session_get('old', []),
            'errors' => session_get('errors', []),
            'success' => session_get('success')
        ];
        
        // Effacer les données de session après les avoir récupérées
        session_remove('old');
        session_remove('errors');
        session_remove('success');
        
        $this->view('auth/login', $data, true);
    }
    
    public function showRegister(): void
    {
        // Vérifier si l'utilisateur est déjà connecté
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }
        
        // Afficher le formulaire d'inscription
        $data = [
            'title' => 'Inscription',
            'old' => session_get('old', []),
            'errors' => session_get('errors', []),
            'success' => session_get('success')
        ];
        
        // Effacer les données de session après les avoir récupérées
        session_remove('old');
        session_remove('errors');
        session_remove('success');
        
        $this->view('auth/register', $data, true);
    }
    
    public function login(): void
    {
        // Vérifier si c'est une requête AJAX
        $isAjax = $this->isAjaxRequest();
        
        // Vérifier le jeton CSRF
        if (!$this->validateCsrfToken()) {
            $errorMessage = 'Jeton de sécurité invalide. Veuillez rafraîchir la page et réessayer.';
            if ($isAjax) {
                $this->jsonResponse(['error' => $errorMessage], 400);
            } else {
                $this->setFlash('error', $errorMessage);
                $this->redirect('/login');
            }
            return;
        }
        
        // Récupérer et valider les données du formulaire
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        $errors = [];
        
        // Validation des entrées
        if (!$email) {
            $errors['email'] = 'Veuillez entrer une adresse email valide';
        }
        
        if (empty($password)) {
            $errors['password'] = 'Le mot de passe est requis';
        }
        
        // S'il y a des erreurs, renvoyer les erreurs
        if (!empty($errors)) {
            if ($isAjax) {
                $this->jsonResponse(['errors' => $errors], 422);
            } else {
                session_set('errors', $errors);
                session_set('old', ['email' => $_POST['email'] ?? '']);
                $this->redirect('/login');
            }
            return;
        }
        
        try {
            // Vérifier les identifiants de l'utilisateur
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                // Vérifier si le compte est actif
                if (isset($user['is_active']) && !$user['is_active']) {
                    $errorMessage = 'Votre compte est désactivé. Veuillez contacter l\'administrateur.';
                    if ($isAjax) {
                        $this->jsonResponse(['error' => $errorMessage], 403);
                    } else {
                        $this->setFlash('error', $errorMessage);
                        $this->redirect('/login');
                    }
                    return;
                }
                
                // Authentification réussie
                $this->createUserSession($user, $remember);
                
                // Mettre à jour la date de dernière connexion
                $userModel->updateLastLogin($user['id']);
                
                // Rediriger vers la page demandée ou le tableau de bord
                $redirectTo = session_get('redirect_after_login', '/dashboard');
                session_remove('redirect_after_login');
                
                if ($isAjax) {
                    $this->jsonResponse([
                        'success' => true,
                        'redirect' => $redirectTo,
                        'message' => 'Connexion réussie !'
                    ]);
                } else {
                    $this->setFlash('success', 'Connexion réussie !');
                    $this->redirect($redirectTo);
                }
                return;
            }
            
            // Échec de l'authentification
            $errors['email'] = 'Email ou mot de passe incorrect';
            
            if ($isAjax) {
                $this->jsonResponse(['errors' => $errors], 401);
            } else {
                session_set('errors', $errors);
                session_set('old', ['email' => $email]);
                $this->redirect('/login');
            }
            
        } catch (Exception $e) {
            // Enregistrer l'erreur dans les logs
            error_log('Login error: ' . $e->getMessage());
            
            $errorMessage = 'Une erreur est survenue lors de la connexion. Veuillez réessayer plus tard.';
            
            if ($isAjax) {
                $this->jsonResponse(['error' => $errorMessage], 500);
            } else {
                $this->setFlash('error', $errorMessage);
                $this->redirect('/login');
            }
        }
    }
    
    public function register(): void 
    {
        // Enable error reporting for debugging
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
        
        try {
            // Log the incoming POST data for debugging
            error_log('Registration attempt with data: ' . print_r($_POST, true));
            
            // Vérifier le jeton CSRF
            if (!$this->validateCsrfToken()) {
                error_log('CSRF token validation failed');
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(['error' => 'Jeton de sécurité invalide. Veuillez rafraîchir la page et réessayer.']);
                } else {
                    $this->setFlash('error', 'Jeton de sécurité invalide. Veuillez réessayer.');
                    $this->redirect('/register');
                }
                return;
            }
            
            // Récupérer et valider les données du formulaire
            $name = trim($_POST['name'] ?? '');
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirmation'] ?? '';
            $terms = isset($_POST['terms']) && $_POST['terms'] === '1';
            
            $errors = [];
            
            // Validation des entrées
            if (empty($name)) {
                $errors['name'] = 'Le nom est requis';
            } elseif (strlen($name) < 2) {
                $errors['name'] = 'Le nom doit contenir au moins 2 caractères';
            }
            
            if (!$email) {
                $errors['email'] = 'Veuillez entrer une adresse email valide';
            }
            
            if (strlen($password) < 8) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères';
            }
            
            if ($password !== $passwordConfirm) {
                $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas';
            }
            
            if (!$terms) {
                $errors['terms'] = 'Vous devez accepter les conditions d\'utilisation';
            }
            
            // S'il y a des erreurs, renvoyer les erreurs
            if (!empty($errors)) {
                error_log('Validation errors: ' . print_r($errors, true));
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(['errors' => $errors]);
                } else {
                    session_set('errors', $errors);
                    session_set('old', [
                        'name' => $name,
                        'email' => $_POST['email'] ?? ''
                    ]);
                    $this->redirect('/register');
                }
                return;
            }
            
            $userModel = new User();
            
            // Vérifier si l'email existe déjà
            if ($userModel->findByEmail($email)) {
                $errors['email'] = 'Cet email est déjà utilisé';
                error_log('Email already exists: ' . $email);
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(['errors' => $errors]);
                } else {
                    session_set('errors', $errors);
                    session_set('old', ['name' => $name, 'email' => $email]);
                    $this->redirect('/register');
                }
                return;
            }
            
            // Créer l'utilisateur
            error_log('Attempting to create user with data: ' . print_r([
                'name' => $name,
                'email' => $email,
                'role' => 'user',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ], true));
            
            // Vérifier la connexion à la base de données
            try {
                $db = $userModel->getDb();
                $db->query('SELECT 1'); // Simple query to test connection
                error_log('Database connection successful');
                
                // Check if users table exists
                $stmt = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
                $tableExists = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$tableExists) {
                    error_log('ERROR: Users table does not exist');
                    throw new Exception('La table des utilisateurs n\'existe pas dans la base de données.');
                }
                
                // Check table structure
                $stmt = $db->query("PRAGMA table_info(users)");
                $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
                error_log('Users table columns: ' . print_r($columns, true));
                
            } catch (Exception $e) {
                error_log('Database connection/check error: ' . $e->getMessage());
                throw new Exception('Erreur de connexion à la base de données: ' . $e->getMessage());
            }
            
            // Try to create user with detailed error handling
            try {
                $userId = $userModel->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => 'user',
                    'is_active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'email_verified_at' => null
                ]);
                
                if (!$userId) {
                    error_log('ERROR: User creation failed - no ID returned');
                    throw new Exception('Échec de la création de l\'utilisateur dans la base de données (pas d\'ID retourné)');
                }
                
                error_log('User created successfully with ID: ' . $userId);
                
                // Récupérer l'utilisateur créé
                $user = $userModel->find($userId);
                if (!$user) {
                    throw new Exception('Impossible de récupérer les informations de l\'utilisateur après la création.');
                }
                
                // Connecter automatiquement l'utilisateur
                $this->createUserSession($user);
                
                // Préparer la réponse
                $response = [
                    'redirect' => '/dashboard',
                    'message' => 'Votre compte a été créé avec succès !'
                ];
                
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse($response);
                } else {
                    $this->setFlash('success', $response['message']);
                    $this->redirect($response['redirect']);
                }
                
            } catch (Exception $e) {
                // Enregistrer l'erreur dans les logs
                $errorMessage = 'Registration error: ' . $e->getMessage();
                error_log($errorMessage);
                error_log('Stack trace: ' . $e->getTraceAsString());
                
                $userMessage = 'Une erreur est survenue lors de la création de votre compte. ';
                $userMessage .= 'Veuillez réessayer plus tard ou contacter le support si le problème persiste.';
                
                if ($this->isAjaxRequest()) {
                    $this->jsonResponse(['error' => $userMessage]);
                } else {
                    $this->setFlash('error', $userMessage);
                    $this->redirect('/register');
                }
            }
            
        } catch (Exception $e) {
            // Enregistrer l'erreur dans les logs
            $errorMessage = 'Registration error: ' . $e->getMessage();
            error_log($errorMessage);
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            $userMessage = 'Une erreur est survenue lors de la création de votre compte. ';
            $userMessage .= 'Veuillez réessayer plus tard ou contacter le support si le problème persiste.';
            
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['error' => $userMessage]);
            } else {
                $this->setFlash('error', $userMessage);
                $this->redirect('/register');
            }
        }
    }
    
    public function logout(): void
    {
        // Démarrer la session si ce n'est pas déjà fait
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Supprimer toutes les variables de session
        $_SESSION = [];
        
        // Supprimer le cookie de session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        // Détruire la session
        session_destroy();
        
        // Supprimer le cookie "Se souvenir de moi" s'il existe
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }
        
        // Rediriger vers la page de connexion
        $this->redirect('/login');
    }
    
    /**
     * Crée une session utilisateur
     */
    private function createUserSession(array $user, bool $remember = false): void
    {
        // Démarrer la session si ce n'est pas déjà fait
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Régénérer l'ID de session pour prévenir les attaques de fixation de session
        session_regenerate_id(true);
        
        // Stocker les informations de l'utilisateur dans la session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'] ?? 'user';
        $_SESSION['last_activity'] = time();
        
        // Si l'utilisateur a coché "Se souvenir de moi"
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $expires = time() + (86400 * 30); // 30 jours
            
            // Stocker le token dans la base de données (à implémenter)
            // $this->storeRememberToken($user['id'], $token, $expires);
            
            // Définir un cookie sécurisé
            setcookie(
                'remember_token',
                $token,
                $expires,
                '/',
                '',
                isset($_SERVER['HTTPS']),
                true // httpOnly
            );
        }
    }
    
    /**
     * Vérifie si l'utilisateur est connecté
     */
    protected function isLoggedIn(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifier la session
        if (isset($_SESSION['user_id'])) {
            // Vérifier l'activité de la session
            if (isset($_SESSION['last_activity']) && 
                (time() - $_SESSION['last_activity'] > SESSION_LIFETIME * 60)) {
                // La session a expiré
                $this->logout();
                return false;
            }
            
            // Mettre à jour le temps d'activité
            $_SESSION['last_activity'] = time();
            return true;
        }
        
        // Vérifier le cookie "Se souvenir de moi"
        if (isset($_COOKIE['remember_token'])) {
            // Vérifier le token dans la base de données (à implémenter)
            // $user = $this->getUserByRememberToken($_COOKIE['remember_token']);
            // if ($user) {
            //     $this->createUserSession($user);
            //     return true;
            // }
        }
        
        return false;
    }
    
    /**
     * Vérifie le jeton CSRF
     */
    private function validateCsrfToken(): bool
    {
        $token = $_POST['_token'] ?? '';
        $sessionToken = session_get('csrf_token');
        return $sessionToken && hash_equals($sessionToken, $token);
    }
    
    /**
     * Définit un message flash
     */
    protected function setFlash(string $type, string $message): void
    {
        session_flash($type, $message);
    }
}
