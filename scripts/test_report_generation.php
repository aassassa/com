<?php
declare(strict_types=1);

// Script de test de la génération de rapports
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

echo "🧪 Test de la génération de rapports\n";
echo "====================================\n\n";

try {
    // Connexion à la base de données
    $pdo = Database::getConnection();
    echo "✅ Connexion à la base de données réussie\n";
    
    // Vérifier les conversations existantes
    $stmt = $pdo->query('SELECT COUNT(*) FROM conversations');
    $conversationCount = $stmt->fetchColumn();
    echo "💬 Nombre de conversations dans la base : {$conversationCount}\n";
    
    // Vérifier les messages existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM messages');
    $messageCount = $stmt->fetchColumn();
    echo "📝 Nombre de messages dans la base : {$messageCount}\n";
    
    // Vérifier les contacts existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM contacts');
    $contactCount = $stmt->fetchColumn();
    echo "👥 Nombre de contacts dans la base : {$contactCount}\n";
    
    // Vérifier les utilisateurs existants
    $stmt = $pdo->query('SELECT COUNT(*) FROM users');
    $userCount = $stmt->fetchColumn();
    echo "👤 Nombre d'utilisateurs dans la base : {$userCount}\n";
    
    // Tester la récupération des données pour les rapports
    echo "\n📊 Test de récupération des données pour rapports...\n";
    
    // Test avec la période 'week'
    $dateFilter = date('Y-m-d', strtotime('-7 days'));
    
    $stmt = $pdo->prepare("
        SELECT 
            c.*, co.name as contact_name, co.phone as contact_phone,
            u.name as agent_name,
            (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id) as message_count
        FROM conversations c
        LEFT JOIN contacts co ON c.contact_id = co.id
        LEFT JOIN users u ON c.assigned_agent_id = u.id
        WHERE c.created_at >= ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$dateFilter]);
    $conversations = $stmt->fetchAll();
    
    echo "   📅 Période : {$dateFilter} à aujourd'hui\n";
    echo "   📋 Conversations trouvées : " . count($conversations) . "\n";
    
    if (!empty($conversations)) {
        echo "   📊 Exemple de données :\n";
        $sample = $conversations[0];
        echo "      - ID: {$sample['id']}\n";
        echo "      - Contact: {$sample['contact_name']}\n";
        echo "      - Téléphone: {$sample['contact_phone']}\n";
        echo "      - Agent: {$sample['agent_name']}\n";
        echo "      - Statut: {$sample['status']}\n";
        echo "      - Messages: {$sample['message_count']}\n";
    }
    
    // Tester la génération de HTML
    echo "\n🧪 Test de génération de HTML...\n";
    
    // Simuler la génération de rapport HTML
    $periodLabel = 'Cette semaine';
    $currentDate = date('d/m/Y H:i');
    
    $html = '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport CRM - Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { color: #2c3e50; margin: 0; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat-box { text-align: center; padding: 15px; background: #f8f9fa; border-radius: 5px; }
        .stat-number { font-size: 24px; font-weight: bold; color: #3498db; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f8f9fa; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Rapport CRM - Test</h1>
        <p><strong>Période :</strong> ' . $periodLabel . '</p>
        <p><strong>Généré le :</strong> ' . $currentDate . '</p>
    </div>
    
    <div class="stats">
        <div class="stat-box">
            <div class="stat-number">' . count($conversations) . '</div>
            <div class="stat-label">Conversations</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">' . $messageCount . '</div>
            <div class="stat-label">Messages Totaux</div>
        </div>
    </div>
    
    <h2>📋 Détail des Conversations</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Contact</th>
                <th>Téléphone</th>
                <th>Agent</th>
                <th>Statut</th>
                <th>Messages</th>
            </tr>
        </thead>
        <tbody>';
    
    foreach ($conversations as $conv) {
        $html .= '
        <tr>
            <td>' . htmlspecialchars($conv['id']) . '</td>
            <td>' . htmlspecialchars($conv['contact_name'] ?? 'N/A') . '</td>
            <td>' . htmlspecialchars($conv['contact_phone'] ?? 'N/A') . '</td>
            <td>' . htmlspecialchars($conv['agent_name'] ?? 'Non assigné') . '</td>
            <td>' . htmlspecialchars($conv['status']) . '</td>
            <td>' . htmlspecialchars($conv['message_count']) . '</td>
        </tr>';
    }
    
    $html .= '
        </tbody>
    </table>
    
    <div style="margin-top: 30px; text-align: center; color: #7f8c8d; font-size: 12px;">
        <p>Rapport de test généré automatiquement</p>
    </div>
</body>
</html>';
    
    // Sauvegarder le fichier de test
    $testFile = BASE_PATH . '/test_report.html';
    file_put_contents($testFile, $html);
    echo "   ✅ Fichier HTML de test généré : {$testFile}\n";
    echo "   📏 Taille du fichier : " . number_format(strlen($html)) . " caractères\n";
    
    // Instructions de test
    echo "\n🚀 Instructions de test :\n";
    echo "1. Connectez-vous en tant qu'admin\n";
    echo "2. Accédez à /admin/reports\n";
    echo "3. Testez l'export en différents formats :\n";
    echo "   - PDF (génère un fichier HTML)\n";
    echo "   - Excel (génère un fichier HTML)\n";
    echo "   - CSV (génère un fichier CSV)\n";
    echo "   - JSON (génère un fichier JSON)\n";
    echo "4. Ouvrez le fichier test_report.html dans votre navigateur\n";
    
    echo "\n✅ Tests de génération de rapports terminés !\n";
    
} catch (Exception $e) {
    echo "❌ Erreur lors des tests : " . $e->getMessage() . "\n";
    echo "📍 Fichier : " . $e->getFile() . "\n";
    echo "📍 Ligne : " . $e->getLine() . "\n";
}
