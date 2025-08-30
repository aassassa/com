<?php
declare(strict_types=1);

// Configuration de l'application
define('APP_NAME', 'CRM WhatsApp');
define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', (getenv('APP_DEBUG') === 'true' || getenv('APP_DEBUG') === '1'));
define('APP_URL', getenv('APP_URL') ?: 'http://localhost:8000');

// Configuration de la base de données
define('DB_CONNECTION', getenv('DB_CONNECTION') ?: 'sqlite');
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_DATABASE', getenv('DB_DATABASE') ?: __DIR__ . '/../database/database.sqlite');
define('DB_USERNAME', getenv('DB_USERNAME') ?: '');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');

// Configuration de la session
define('SESSION_LIFETIME', 120); // en minutes
define('SESSION_NAME', 'crm_whatsapp_session');

// Configuration de sécurité
define('APP_KEY', getenv('APP_KEY') ?: 'base64:' . base64_encode(random_bytes(32))); // Génère une clé aléatoire si non définie
define('HASH_COST', 12); // Coût du hachage Bcrypt

// Configuration CallMeBot
define('CALLMEBOT_PHONE', getenv('CALLMEBOT_PHONE') ?: '+212665449486');
define('CALLMEBOT_APIKEY', getenv('CALLMEBOT_APIKEY') ?: '1258712');

// Configuration des chemins
define('VIEWS_PATH', __DIR__ . '/../app/Views');

// Configuration du fuseau horaire
date_default_timezone_set('Europe/Paris');

// Configuration des logs
define('LOG_PATH', __DIR__ . '/../logs');
if (!file_exists(LOG_PATH)) {
    mkdir(LOG_PATH, 0777, true);
}

// Configuration CSRF
if (!defined('APP_CSRF_KEY')) {
    define('APP_CSRF_KEY', getenv('APP_CSRF_KEY') ?: bin2hex(random_bytes(32)));
}

// Configuration des e-mails (à personnaliser selon votre fournisseur)
define('MAIL_DRIVER', getenv('MAIL_DRIVER') ?: 'smtp');
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.mailtrap.io');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 2525);
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: '');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
define('MAIL_ENCRYPTION', getenv('MAIL_ENCRYPTION') ?: 'tls');
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'noreply@example.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: APP_NAME);
