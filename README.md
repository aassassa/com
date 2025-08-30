CRM WhatsApp (PHP + SQLite, MVC sans framework)

Prerequis
- PHP 8.1+
- Extension cURL activée
- SQLite3

Installation
1) Créer la base de données:
php /Users/macintoshsd/Desktop/crm2/scripts/init_db.php

2) Exporter les variables d'environnement (exemple macOS/Linux):
export CALLMEBOT_PHONE="+33123456789"
export CALLMEBOT_APIKEY="votre_apikey"
export APP_CSRF_KEY="une-cle-au-hasard"

3) Démarrer le serveur local PHP:
php -S localhost:8000 -t /Users/macintoshsd/Desktop/crm2/public

4) Ouvrir http://localhost:8000

Utilisation
- Créez des contacts, ouvrez une conversation, envoyez un message WhatsApp.
- Les messages sortants passent par CallMeBot et sont journalisés dans SQLite.

Notes
- CallMeBot n'offre pas de webhook inbound standard. Pour simuler la réception, insérez un message dans la table messages avec direction = 'inbound'.
- Pas d'authentification incluse.

Structure
- public/ : front controller et routes
- app/Core/ : noyau MVC
- app/Models/ : modèles
- app/Controllers/ : contrôleurs
- app/Views/ : vues PHP
- app/Services/ : intégrations (CallMeBot)
- app/Automation/ : templates de réponses
- scripts/ : scripts utilitaires
- data/ : base SQLite (créée automatiquement)


# com
