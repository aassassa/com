<?php
declare(strict_types=1);

echo "🧪 Test simple des endpoints WhatsApp\n";
echo "===================================\n\n";

// Test 1: Vérifier que les fichiers existent
echo "📁 Test 1: Vérification des fichiers\n";

$files = [
    'app/Controllers/WhatsAppController.php',
    'app/Views/whatsapp/index.php',
    'public/index.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "   ✅ $file existe\n";
    } else {
        echo "   ❌ $file manquant\n";
    }
}

// Test 2: Vérifier que les routes sont définies
echo "\n🛣️  Test 2: Vérification des routes\n";

$indexContent = file_get_contents('public/index.php');
$routes = [
    '/whatsapp/contacts',
    '/whatsapp/create-conversation',
    '/whatsapp/update-contact',
    '/whatsapp/delete-contact'
];

foreach ($routes as $route) {
    if (strpos($indexContent, $route) !== false) {
        echo "   ✅ Route $route trouvée\n";
    } else {
        echo "   ❌ Route $route manquante\n";
    }
}

// Test 3: Vérifier que les méthodes existent dans le contrôleur
echo "\n🔧 Test 3: Vérification des méthodes du contrôleur\n";

$controllerContent = file_get_contents('app/Controllers/WhatsAppController.php');
$methods = [
    'getContacts',
    'createConversation',
    'updateContact',
    'deleteContact'
];

foreach ($methods as $method) {
    if (strpos($controllerContent, "public function $method") !== false) {
        echo "   ✅ Méthode $method trouvée\n";
    } else {
        echo "   ❌ Méthode $method manquante\n";
    }
}

// Test 4: Vérifier que les modals sont définis dans la vue
echo "\n🪟 Test 4: Vérification des modals dans la vue\n";

$viewContent = file_get_contents('app/Views/whatsapp/index.php');
$modals = [
    'newChatModal',
    'editContactModal'
];

foreach ($modals as $modal) {
    if (strpos($viewContent, "id=\"$modal\"") !== false) {
        echo "   ✅ Modal $modal trouvé\n";
    } else {
        echo "   ❌ Modal $modal manquant\n";
    }
}

// Test 5: Vérifier que les fonctions JavaScript sont définies
echo "\n📜 Test 5: Vérification des fonctions JavaScript\n";

$jsFunctions = [
    'initNewChatButton',
    'loadContacts',
    'startConversation',
    'editContact',
    'updateContact',
    'deleteContact'
];

foreach ($jsFunctions as $function) {
    if (strpos($viewContent, "function $function") !== false) {
        echo "   ✅ Fonction $function trouvée\n";
    } else {
        echo "   ❌ Fonction $function manquante\n";
    }
}

echo "\n✅ Tests de vérification terminés\n";
echo "\n💡 Si tous les tests passent, le problème vient probablement du JavaScript\n";
echo "   Ouvrez la console du navigateur (F12) et regardez les erreurs\n";
