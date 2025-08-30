<?php
declare(strict_types=1);

echo "🔍 Débogage approfondi de l'affichage des contacts\n";
echo "==================================================\n\n";

// Lire le fichier de vue WhatsApp
$viewFile = 'app/Views/whatsapp/index.php';
if (!file_exists($viewFile)) {
    echo "❌ Fichier de vue non trouvé: $viewFile\n";
    exit(1);
}

$content = file_get_contents($viewFile);

echo "📁 Analyse du fichier: $viewFile\n";
echo "📏 Taille: " . number_format(strlen($content)) . " caractères\n\n";

// Vérifier la fonction displayContacts
echo "🔍 Vérification de la fonction displayContacts:\n";

if (strpos($content, 'function displayContacts') !== false) {
    echo "   ✅ Fonction displayContacts trouvée\n";
    
    // Vérifier le contenu de la fonction
    $start = strpos($content, 'function displayContacts');
    $end = strpos($content, '}', $start);
    $functionContent = substr($content, $start, $end - $start + 1);
    
    // Vérifier les éléments critiques
    $checks = [
        'contactList' => 'Élément contactList',
        'contacts.length' => 'Vérification de la longueur des contacts',
        'contactsHTML' => 'Génération du HTML des contacts',
        'innerHTML' => 'Assignation innerHTML',
        'querySelectorAll' => 'Sélection des éléments contact-item'
    ];
    
    foreach ($checks as $check => $description) {
        if (strpos($functionContent, $check) !== false) {
            echo "   ✅ $description trouvé dans la fonction\n";
        } else {
            echo "   ❌ $description manquant dans la fonction\n";
        }
    }
} else {
    echo "   ❌ Fonction displayContacts non trouvée\n";
}

// Vérifier la fonction loadContacts
echo "\n📱 Vérification de la fonction loadContacts:\n";

if (strpos($content, 'function loadContacts') !== false) {
    echo "   ✅ Fonction loadContacts trouvée\n";
    
    // Vérifier les appels critiques
    $checks = [
        'fetch(\'/whatsapp/contacts\')' => 'Appel API vers /whatsapp/contacts',
        'response.json()' => 'Parsing JSON de la réponse',
        'data.contacts' => 'Vérification de data.contacts',
        'displayContacts(data.contacts)' => 'Appel à displayContacts'
    ];
    
    foreach ($checks as $check => $description) {
        if (strpos($content, $check) !== false) {
            echo "   ✅ $description trouvé\n";
        } else {
            echo "   ❌ $description manquant\n";
        }
    }
} else {
    echo "   ❌ Fonction loadContacts non trouvée\n";
}

// Vérifier la structure HTML des modals
echo "\n🪟 Vérification de la structure HTML des modals:\n";

$modalChecks = [
    'id="newChatModal"' => 'Modal nouvelle conversation',
    'id="contactList"' => 'Liste des contacts',
    'class="contact-list"' => 'Classe CSS contact-list',
    'class="contact-item"' => 'Classe CSS contact-item'
];

foreach ($modalChecks as $check => $description) {
    if (strpos($content, $check) !== false) {
        echo "   ✅ $description trouvé\n";
    } else {
        echo "   ❌ $description manquant\n";
    }
}

// Vérifier le CSS des contacts
echo "\n🎨 Vérification du CSS des contacts:\n";

$cssChecks = [
    '.contact-item' => 'Style des éléments contact',
    '.contact-avatar' => 'Style des avatars',
    '.contact-info' => 'Style des informations',
    '.contact-name' => 'Style des noms',
    '.contact-phone' => 'Style des téléphones'
];

foreach ($cssChecks as $check => $description) {
    if (strpos($content, $check) !== false) {
        echo "   ✅ $description trouvé\n";
    } else {
        echo "   ❌ $description manquant\n";
    }
}

// Vérifier les appels de débogage
echo "\n🐛 Vérification du débogage:\n";

$debugChecks = [
        'debugLog(' => 'Appels de débogage',
        'console.log(' => 'Logs console',
        'console.error(' => 'Logs d\'erreur'
];

foreach ($debugChecks as $check => $description) {
    $count = substr_count($content, $check);
    echo "   📊 $description: $count occurrences\n";
}

echo "\n✅ Analyse terminée\n";
echo "\n💡 Prochaines étapes de débogage:\n";
echo "   1. Vérifiez que la console affiche bien les messages de débogage\n";
echo "   2. Vérifiez que l'API /whatsapp/contacts retourne bien des données\n";
echo "   3. Vérifiez que la fonction displayContacts est bien appelée\n";
echo "   4. Vérifiez que le DOM est bien mis à jour\n";
echo "\n🔧 Pour tester manuellement:\n";
echo "   - Ouvrez la console du navigateur (F12)\n";
echo "   - Tapez: displayContacts([{id:1, name:'Test', phone:'123'}]) dans la console\n";
echo "   - Vérifiez si le contact s'affiche\n";
