<?php
declare(strict_types=1);

// Front controller

// Configuration des erreurs
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Définition des constantes
define('BASE_PATH', dirname(__DIR__));

date_default_timezone_set('Europe/Paris');

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure le fichier de configuration
require BASE_PATH . '/config/config.php';

// Inclure les helpers
require BASE_PATH . '/app/Helpers/helpers.php';

// Simple PSR-4 like autoload
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Page d'accueil - Redirection vers login
$router->get('/', 'AuthController@showLogin');

// Routes d'authentification
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/auth/authenticate', 'AuthController@login'); // Alias pour la compatibilité
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->post('/logout', 'AuthController@logout');

// Route du tableau de bord (protégée)
$router->get('/dashboard', 'DashboardController@index');

// Contacts
$router->get('/contacts', 'ContactsController@index');
$router->get('/contacts/create', 'ContactsController@create');
$router->post('/contacts/create', 'ContactsController@store');
$router->post('/contacts/store', 'ContactsController@store');
$router->get('/contacts/show', 'ContactsController@show'); // id via query

// Conversations
$router->get('/conversations', 'ConversationsController@index');
$router->get('/conversations/show', 'ConversationsController@show'); // id via query

// Messages
$router->post('/messages/send', 'MessagesController@send');

// Webhook pour recevoir les messages WhatsApp
$router->post('/webhook', 'WebhookController@receive');

// Réception hybride des messages WhatsApp
$router->post('/whatsapp/receive', 'WhatsAppReceiverController@webhook');
$router->get('/whatsapp/simulate', 'WhatsAppReceiverController@simulate');
$router->post('/whatsapp/simulate', 'WhatsAppReceiverController@simulate');
$router->get('/whatsapp/check-new', 'WhatsAppReceiverController@checkNew');
$router->get('/whatsapp/test', 'WhatsAppReceiverController@test');

// Authentification
$router->get('/auth/login', 'AuthController@showLogin');
$router->post('/auth/login', 'AuthController@login');
$router->get('/auth/register', 'AuthController@showRegister');
$router->post('/auth/register', 'AuthController@register');
$router->get('/auth/logout', 'AuthController@logout');

// Dashboard
$router->get('/dashboard', 'DashboardController@index');

// Routes de gestion des utilisateurs (Admin uniquement)
$router->get('/users', 'UsersController@index');
$router->get('/users/create', 'UsersController@create');
$router->post('/users/create', 'UsersController@create');
$router->get('/users/edit/{id}', 'UsersController@edit');
$router->post('/users/edit/{id}', 'UsersController@edit');
$router->post('/users/delete/{id}', 'UsersController@delete');

// Routes de messagerie (Agents)
$router->get('/messaging', 'MessagingController@index');
$router->get('/messaging/show/{id}', 'MessagingController@show');
$router->post('/messaging/send', 'MessagingController@send');
$router->get('/messaging/add-contact', 'MessagingController@addContact');
$router->post('/messaging/add-contact', 'MessagingController@addContact');

// Routes WhatsApp
$router->get('/whatsapp', 'WhatsAppController@index');
$router->get('/whatsapp/chat/{id}', 'WhatsAppController@chat');
$router->post('/whatsapp/send-message', 'WhatsAppController@sendMessage');
$router->post('/whatsapp/search', 'WhatsAppController@search');
$router->get('/whatsapp/contacts', 'WhatsAppController@getContacts');
$router->post('/whatsapp/update-contact', 'WhatsAppController@updateContact');
$router->post('/whatsapp/delete-contact', 'WhatsAppController@deleteContact');
$router->post('/whatsapp/create-conversation', 'WhatsAppController@createConversation');

// Routes d'administration
$router->get('/admin', 'AdminController@index');
$router->get('/admin/users', 'AdminController@users');
$router->post('/admin/create-user', 'AdminController@createUser');
$router->post('/admin/update-user', 'AdminController@updateUser');
$router->post('/admin/delete-user', 'AdminController@deleteUser');
$router->get('/admin/conversations', 'AdminController@conversations');
$router->get('/admin/conversation/{id}', 'AdminController@viewConversation');
$router->post('/admin/conversation/{id}/status', 'AdminController@changeConversationStatus');
$router->post('/admin/delete-conversation', 'AdminController@deleteConversation');
$router->post('/admin/delete-message', 'AdminController@deleteMessage');
$router->get('/admin/settings', 'AdminController@settings');
$router->post('/admin/update-settings', 'AdminController@updateSettings');
$router->get('/admin/reports', 'AdminController@reports');
$router->post('/admin/test-api', 'AdminController@testApiConnection');
$router->post('/admin/clear-cache', 'AdminController@clearSystemCache');
$router->get('/admin/export-report', 'AdminController@exportReport');
$router->get('/admin/conversations/count', 'AdminController@getConversationsCount');
$router->get('/admin/reports/refresh', 'AdminController@checkReportsRefresh');

// Routes de gestion des contacts (Admin)
$router->get('/admin/contacts', 'AdminController@contacts');
$router->post('/admin/contacts/create', 'AdminController@createContact');
$router->post('/admin/contacts/update', 'AdminController@updateContact');
$router->post('/admin/contacts/delete', 'AdminController@deleteContact');

$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
