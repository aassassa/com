# Interface WhatsApp Web pour Agents

## 🎯 Vue d'ensemble

L'interface WhatsApp Web offre aux agents une expérience de messagerie moderne et intuitive, similaire à WhatsApp Web, pour gérer les conversations avec les clients.

## ✨ Fonctionnalités principales

### 📱 Interface moderne
- **Design WhatsApp-like** : Interface familière et intuitive
- **Responsive** : Compatible desktop et mobile
- **Temps réel** : Mise à jour automatique des conversations
- **Recherche** : Recherche rapide par nom ou numéro de téléphone

### 💬 Gestion des conversations
- **Liste des conversations** : Vue d'ensemble avec derniers messages
- **Indicateurs visuels** : Messages non lus, statut en ligne
- **Tri automatique** : Conversations les plus récentes en premier
- **Assignation automatique** : Les conversations sont assignées aux agents

### 📨 Messagerie avancée
- **Envoi en temps réel** : Messages envoyés instantanément
- **Statuts de message** : ✓ envoyé, ✓✓ livré, ✓✓👁 lu
- **Historique complet** : Tous les messages de la conversation
- **Formatage** : Support des retours à la ligne

## 🚀 Installation et configuration

### 1. Prérequis
- PHP 8.0+
- Base de données SQLite configurée
- Serveur web (Apache/Nginx) ou serveur de développement PHP

### 2. Configuration CallMeBot
Assurez-vous que CallMeBot est configuré dans `config/config.php` :
```php
define('CALLMEBOT_API_KEY', 'votre_clé_api');
define('CALLMEBOT_PHONE', 'votre_numéro_whatsapp');
```

### 3. Base de données
Exécutez le script d'initialisation :
```bash
php scripts/init_db.php
```

### 4. Données de test
Pour tester l'interface avec des données simulées :
```bash
php scripts/test_whatsapp_interface.php
```

## 📖 Guide d'utilisation

### Accès à l'interface
1. Connectez-vous en tant qu'agent
2. Accédez au tableau de bord
3. Cliquez sur "WhatsApp Web" dans les actions rapides
4. Ou naviguez directement vers `/whatsapp`

### Navigation
- **Sidebar gauche** : Liste des conversations
- **Zone principale** : Interface de chat
- **Barre de recherche** : Recherche rapide des contacts

### Envoi de messages
1. Sélectionnez une conversation dans la liste
2. Tapez votre message dans la zone de saisie
3. Appuyez sur Entrée ou cliquez sur l'icône d'envoi
4. Le message est envoyé via CallMeBot

### Recherche de conversations
- Utilisez la barre de recherche en haut de la sidebar
- Recherchez par nom de contact ou numéro de téléphone
- Les résultats s'affichent en temps réel

## 🔧 Configuration avancée

### Personnalisation du design
Les styles CSS sont dans les fichiers de vue :
- `app/Views/whatsapp/index.php` : Page principale
- `app/Views/whatsapp/chat.php` : Interface de chat

### Modification des routes
Les routes sont définies dans `public/index.php` :
```php
$router->get('/whatsapp', 'WhatsAppController@index');
$router->get('/whatsapp/chat/{id}', 'WhatsAppController@chat');
$router->post('/whatsapp/send-message', 'WhatsAppController@sendMessage');
$router->get('/whatsapp/search', 'WhatsAppController@search');
```

### API endpoints
- `GET /whatsapp` : Liste des conversations
- `GET /whatsapp/chat/{id}` : Interface de chat
- `POST /whatsapp/send-message` : Envoi de message
- `GET /whatsapp/search?q=term` : Recherche de conversations

## 🎨 Personnalisation

### Couleurs WhatsApp
Les couleurs principales utilisées :
- **Vert WhatsApp** : `#25D366`
- **Vert foncé** : `#128C7E`
- **Fond gris** : `#f0f2f5`
- **Blanc** : `#ffffff`

### Modifier les couleurs
Éditez les variables CSS dans les fichiers de vue :
```css
:root {
    --whatsapp-green: #25D366;
    --whatsapp-dark: #128C7E;
    --light-bg: #f0f2f5;
}
```

## 🔍 Dépannage

### Problèmes courants

#### Messages non envoyés
- Vérifiez la configuration CallMeBot
- Assurez-vous que le numéro de téléphone est au bon format
- Consultez les logs d'erreur

#### Interface ne se charge pas
- Vérifiez les permissions de fichiers
- Assurez-vous que la base de données est accessible
- Consultez les erreurs PHP

#### Recherche ne fonctionne pas
- Vérifiez la connexion JavaScript
- Assurez-vous que les routes sont correctement définies
- Consultez la console du navigateur

### Logs et debugging
- **Logs PHP** : Vérifiez les erreurs PHP
- **Console navigateur** : F12 pour les erreurs JavaScript
- **Réseau** : Onglet Network pour les requêtes API

## 📱 Compatibilité mobile

L'interface est entièrement responsive et optimisée pour :
- **Smartphones** : Interface adaptée tactile
- **Tablettes** : Mise en page optimisée
- **Desktop** : Interface complète avec sidebar

## 🔄 Mises à jour automatiques

- **Conversations** : Rafraîchissement toutes les 30 secondes
- **Messages** : Mise à jour en temps réel lors de l'envoi
- **Statuts** : Indicateurs de statut dynamiques

## 🎯 Bonnes pratiques

### Pour les agents
- Utilisez la recherche pour trouver rapidement les contacts
- Surveillez les indicateurs de messages non lus
- Répondez rapidement aux nouveaux messages
- Utilisez des messages clairs et professionnels

### Pour les administrateurs
- Surveillez les performances de CallMeBot
- Vérifiez régulièrement les logs d'erreur
- Maintenez la base de données à jour
- Formez les agents à l'utilisation de l'interface

## 📞 Support

Pour toute question ou problème :
1. Consultez ce guide
2. Vérifiez les logs d'erreur
3. Testez avec les données de test
4. Contactez l'équipe technique

---

**Interface WhatsApp Web** - Version 1.0  
Développé pour une expérience de messagerie optimale
