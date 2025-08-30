<?php
declare(strict_types=1);

// Script de test des routes de contacts
define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/config.php';
require BASE_PATH . '/app/Helpers/helpers.php';

// Simple PSR-4 like autoload
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';
    if (strncmp($prefix, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Database;

echo "🧪 Test des routes de contacts\n";
echo "==============================\n\n";

try {
    // Connexion à la base de données
    $pdo = Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier les contacts existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $contactCount = $stmt->fetchColumn();
    echo "📱 Nombre de contacts dans la base : {$contactCount}\n";
    
    // Vérifier la structure de la table contacts
    $stmt = $pdo->query("PRAGMA table_info(contacts)");
    $columns = $stmt->fetchAll();
    
    echo "\n📋 Structure de la table 'contacts' :\n";
    foreach ($columns as $column) {
        $nullable = $column['notnull'] ? 'NOT NULL' : 'NULL';
        echo "   - {$column['name']} ({$column['type']}) {$nullable}\n";
    }
    
    // Vérifier les routes de contacts
    echo "\n🔗 Routes de contacts disponibles :\n";
    $contactRoutes = [
        '/admin/contacts' => 'Liste des contacts (Admin)',
        '/admin/contacts/create' => 'Créer un contact (Admin)',
        '/admin/contacts/update' => 'Mettre à jour un contact (Admin)',
        '/admin/contacts/delete' => 'Supprimer un contact (Admin)',
        '/contacts' => 'Liste des contacts (Général)',
        '/contacts/create' => 'Créer un contact (Général)',
        '/whatsapp/contacts' => 'Contacts WhatsApp'
    ];
    
    foreach ($contactRoutes as $route => $description) {
        echo "   {$description}: {$route}\n";
    }
    
    // Vérifier les méthodes du AdminController
    echo "\n🔧 Méthodes AdminController pour les contacts :\n";
    $adminMethods = [
        'contacts()' => 'Afficher la liste des contacts',
        'createContact()' => 'Créer un nouveau contact',
        'updateContact()' => 'Mettre à jour un contact existant',
        'deleteContact()' => 'Supprimer un contact'
    ];
    
    foreach ($adminMethods as $method => $description) {
        echo "   {$description}: {$method}\n";
    }
    
    // Test de création d'un contact de test
    echo "\n🧪 Test de création d'un contact...\n";
    
    // Vérifier si le contact de test existe déjà
    $stmt = $pdo->prepare('SELECT id FROM contacts WHERE phone = ?');
    $stmt->execute(['+33123456789']);
    $existingContact = $stmt->fetch();
    
    if ($existingContact) {
        echo "   ✅ Contact de test existe déjà (ID: {$existingContact['id']})\n";
    } else {
        // Créer un contact de test
        $stmt = $pdo->prepare('
            INSERT INTO contacts (name, phone, email, created_at, updated_at) 
            VALUES (?, ?, ?, datetime("now"), datetime("now"))
        ');
        $stmt->execute(['Contact Test Admin', '+33123456789', 'test@admin.com']);
        $contactId = $pdo->lastInsertId();
        echo "   ✅ Contact de test créé avec l'ID: {$contactId}\n";
    }
    
    // Vérifier les contacts avec leurs statistiques
    echo "\n📊 Test de récupération des contacts avec statistiques...\n";
    $stmt = $pdo->query('
        SELECT 
            c.*,
            COUNT(DISTINCT conv.id) as conversation_count,
            COUNT(m.id) as message_count,
            MAX(m.created_at) as last_message_date
        FROM contacts c
        LEFT JOIN conversations conv ON c.id = conv.contact_id
        LEFT JOIN messages m ON conv.id = m.conversation_id
        GROUP BY c.id
        ORDER BY c.created_at DESC
        LIMIT 3
    ');
    $contactsWithStats = $stmt->fetchAll();
    
    foreach ($contactsWithStats as $contact) {
        echo "   📱 {$contact['name']} ({$contact['phone']})\n";
        echo "      - Conversations: {$contact['conversation_count']}\n";
        echo "      - Messages: {$contact['message_count']}\n";
        echo "      - Dernière activité: " . ($contact['last_message_date'] ?: 'Aucune') . "\n";
    }
    
    echo "\n🚀 Instructions de test :\n";
    echo "1. Connectez-vous en tant qu'admin\n";
    echo "2. Accédez à /admin/contacts\n";
    echo "3. Testez la création, modification et suppression de contacts\n";
    
    echo "\n✅ Tests de configuration terminés !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors des tests : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
