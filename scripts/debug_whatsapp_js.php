<?php
declare(strict_types=1);

echo "🧪 Débogage JavaScript WhatsApp\n";
echo "================================\n\n";

// Lire le fichier de vue WhatsApp
$viewFile = 'app/Views/whatsapp/index.php';
if (!file_exists($viewFile)) {
    echo "❌ Fichier de vue non trouvé: $viewFile\n";
    exit(1);
}

$content = file_get_contents($viewFile);

echo "📁 Analyse du fichier: $viewFile\n";
echo "📏 Taille: " . number_format(strlen($content)) . " caractères\n\n";

// Vérifier les éléments HTML critiques
echo "🔍 Vérification des éléments HTML:\n";

$elements = [
    'newChatBtn' => 'Bouton nouvelle conversation',
    'newChatModal' => 'Modal nouvelle conversation',
    'editContactModal' => 'Modal modifier contact',
    'contactList' => 'Liste des contacts',
    'searchConversations' => 'Barre de recherche'
];

foreach ($elements as $id => $description) {
    if (strpos($content, "id=\"$id\"") !== false) {
        echo "   ✅ $description (ID: $id) trouvé\n";
    } else {
        echo "   ❌ $description (ID: $id) manquant\n";
    }
}

// Vérifier les fonctions JavaScript
echo "\n📜 Vérification des fonctions JavaScript:\n";

$functions = [
    'initNewChatButton',
    'loadContacts',
    'startConversation',
    'editContact',
    'updateContact',
    'deleteContact',
    'openModal',
    'closeModal'
];

foreach ($functions as $function) {
    if (strpos($content, "function $function") !== false) {
        echo "   ✅ Fonction $function trouvée\n";
    } else {
        echo "   ❌ Fonction $function manquante\n";
    }
}

// Vérifier les event listeners
echo "\n🎯 Vérification des event listeners:\n";

$eventListeners = [
    'addEventListener',
    'onclick',
    'DOMContentLoaded'
];

foreach ($eventListeners as $event) {
    $count = substr_count($content, $event);
    echo "   📊 $event: $count occurrences\n";
}

// Vérifier les appels AJAX
echo "\n🌐 Vérification des appels AJAX:\n";

$ajaxCalls = [
    'fetch',
    '/whatsapp/contacts',
    '/whatsapp/create-conversation',
    '/whatsapp/update-contact',
    '/whatsapp/delete-contact'
];

foreach ($ajaxCalls as $ajax) {
    $count = substr_count($content, $ajax);
    echo "   📊 $ajax: $count occurrences\n";
}

// Vérifier la fonction d'initialisation
echo "\n🚀 Vérification de l'initialisation:\n";

if (strpos($content, 'function init()') !== false) {
    echo "   ✅ Fonction init() trouvée\n";
    
    // Vérifier les appels dans init()
    $initCalls = [
        'initNewChatButton',
        'initConversationListeners',
        'initSearch',
        'initModalOverlays',
        'initAutoRefresh'
    ];
    
    foreach ($initCalls as $call) {
        if (strpos($content, "$call()") !== false) {
            echo "   ✅ Appel à $call() dans init()\n";
        } else {
            echo "   ❌ Appel à $call() manquant dans init()\n";
        }
    }
} else {
    echo "   ❌ Fonction init() manquante\n";
}

// Vérifier l'événement DOMContentLoaded
echo "\n📅 Vérification de l'événement DOMContentLoaded:\n";

if (strpos($content, 'DOMContentLoaded') !== false) {
    echo "   ✅ Événement DOMContentLoaded trouvé\n";
} else {
    echo "   ❌ Événement DOMContentLoaded manquant\n";
}

echo "\n✅ Analyse terminée\n";
echo "\n💡 Si tous les éléments sont présents, le problème peut venir de:\n";
echo "   1. Erreurs JavaScript dans la console du navigateur\n";
echo "   2. Conflits CSS\n";
echo "   3. Problèmes de timing d'initialisation\n";
echo "\n🔧 Pour déboguer:\n";
echo "   1. Ouvrez http://localhost/whatsapp\n";
echo "   2. Appuyez sur F12 pour ouvrir les outils de développement\n";
echo "   3. Allez dans l'onglet Console\n";
echo "   4. Cliquez sur le bouton + et regardez les erreurs\n";
