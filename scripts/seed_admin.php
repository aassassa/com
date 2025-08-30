<?php
declare(strict_types=1);

// Charger l'autoloader et la configuration
define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/config/config.php';

// Configuration de l'affichage des erreurs
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Configuration de l'autoloader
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

// Inclure les helpers
require BASE_PATH . '/app/Helpers/helpers.php';

// Inclure la configuration de la base de données
require_once BASE_PATH . '/app/Core/Database.php';

// Utiliser les classes nécessaires
use App\Models\User;

// Créer une instance du modèle User
$userModel = new User();

// Vérifier si l'utilisateur admin existe déjà
$adminEmail = 'admin@example.com';
$existingAdmin = $userModel->findByEmail($adminEmail);

if ($existingAdmin) {
    echo "L'administrateur existe déjà.\n";
    exit(0);
}

// Créer l'utilisateur administrateur
$adminData = [
    'name' => 'Administrateur',
    'email' => $adminEmail,
    'password' => 'admin123', // Mot de passe temporaire
    'role' => 'admin',
    'is_active' => 1,
    'email_verified_at' => date('Y-m-d H:i:s')
];

try {
    $userId = $userModel->create($adminData);
    echo "Administrateur créé avec succès!\n";
    echo "Email: $adminEmail\n";
    echo "Mot de passe: admin123\n";
    echo "\nIMPORTANT: Changez ce mot de passe immédiatement après la première connexion.\n";
} catch (Exception $e) {
    echo "Erreur lors de la création de l'administrateur: " . $e->getMessage() . "\n";
    exit(1);
}
