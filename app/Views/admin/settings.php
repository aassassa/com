<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres du Système - Admin CRM</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background: #f0f2f5;
            color: #333;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid #e1e1e1;
            text-align: center;
        }
        
        .sidebar-header h2 {
            color: #25D366;
            font-size: 24px;
            font-weight: 700;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .nav-item:hover, .nav-item.active {
            background: #f8f9fa;
            color: #25D366;
            border-left-color: #25D366;
        }
        
        .nav-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #333;
            font-size: 32px;
            font-weight: 700;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .logout-btn {
            padding: 8px 16px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        /* Settings Container */
        .settings-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
        }
        
        .settings-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .settings-card h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .settings-card h3 i {
            color: #25D366;
        }
        
        /* Form */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #25D366;
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
        }
        
        .form-control[type="number"] {
            width: 150px;
        }
        
        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            accent-color: #25D366;
        }
        
        .form-check-label {
            font-weight: 500;
            color: #333;
        }
        
        .form-help {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }
        
        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #25D366;
            color: white;
        }
        
        .btn-primary:hover {
            background: #20c997;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .settings-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        
        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid transparent;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-color: #ffeaa7;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }
        
        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .settings-container {
                grid-template-columns: 1fr;
            }
            
            .settings-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>📱 CRM WhatsApp</h2>
            </div>
            
            <nav class="sidebar-nav">
                <a href="/admin" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="/admin/users" class="nav-item">
                    <i class="fas fa-users"></i>
                    Utilisateurs
                </a>
                <a href="/admin/conversations" class="nav-item">
                    <i class="fas fa-comments"></i>
                    Conversations
                </a>
                <a href="/admin/contacts" class="nav-item">
                    <i class="fas fa-address-book"></i>
                    Contacts
                </a>
                <a href="/admin/settings" class="nav-item active">
                    <i class="fas fa-cog"></i>
                    Paramètres
                </a>
                <a href="/admin/reports" class="nav-item">
                    <i class="fas fa-chart-bar"></i>
                    Rapports
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Paramètres du Système</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
                    <a href="/auth/logout" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <!-- Alerts -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>
            
            <!-- Settings Form -->
            <form method="POST" action="/admin/update-settings">
                <div class="settings-container">
                    <!-- API Configuration -->
                    <div class="settings-card">
                        <h3>
                            <i class="fas fa-key"></i>
                            Configuration API
                        </h3>
                        
                        <div class="form-group">
                            <label class="form-label" for="callmebot_api_key">Clé API CallMeBot *</label>
                            <input type="text" class="form-control" id="callmebot_api_key" name="callmebot_api_key" 
                                   value="<?= htmlspecialchars($settings['callmebot_api_key'] ?? '') ?>" required>
                            <div class="form-help">
                                Clé d'API CallMeBot pour l'envoi de messages WhatsApp
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="whatsapp_business_api">Clé API WhatsApp Business (optionnel)</label>
                            <input type="text" class="form-control" id="whatsapp_business_api" name="whatsapp_business_api" 
                                   value="<?= htmlspecialchars($settings['whatsapp_business_api'] ?? '') ?>">
                            <div class="form-help">
                                Clé d'API WhatsApp Business pour les fonctionnalités avancées
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="webhook_url">URL Webhook (optionnel)</label>
                            <input type="url" class="form-control" id="webhook_url" name="webhook_url" 
                                   value="<?= htmlspecialchars($settings['webhook_url'] ?? '') ?>">
                            <div class="form-help">
                                URL pour recevoir les notifications en temps réel
                            </div>
                        </div>
                    </div>
                    
                    <!-- System Rules -->
                    <div class="settings-card">
                        <h3>
                            <i class="fas fa-rules"></i>
                            Règles du Système
                        </h3>
                        
                        <div class="form-group">
                            <label class="form-label" for="max_message_length">Longueur maximale des messages</label>
                            <input type="number" class="form-control" id="max_message_length" name="max_message_length" 
                                   value="<?= $settings['max_message_length'] ?? 1000 ?>" min="100" max="5000">
                            <div class="form-help">
                                Nombre maximum de caractères par message (100-5000)
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="session_timeout">Délai d'expiration de session (secondes)</label>
                            <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                                   value="<?= $settings['session_timeout'] ?? 3600 ?>" min="900" max="86400">
                            <div class="form-help">
                                Délai avant déconnexion automatique (15 min - 24h)
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="max_file_size">Taille maximale des fichiers (MB)</label>
                            <input type="number" class="form-control" id="max_file_size" name="max_file_size" 
                                   value="<?= $settings['max_file_size'] ?? 10 ?>" min="1" max="100">
                            <div class="form-help">
                                Taille maximale des fichiers partagés (1-100 MB)
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notifications & Automation -->
                    <div class="settings-card">
                        <h3>
                            <i class="fas fa-bell"></i>
                            Notifications & Automatisation
                        </h3>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="enable_notifications" name="enable_notifications" value="1"
                                       <?= ($settings['enable_notifications'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="enable_notifications">
                                    Activer les notifications
                                </label>
                            </div>
                            <div class="form-help">
                                Notifications par email et push pour les nouveaux messages
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="auto_assign_conversations" name="auto_assign_conversations" value="1"
                                       <?= ($settings['auto_assign_conversations'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="auto_assign_conversations">
                                    Attribution automatique des conversations
                                </label>
                            </div>
                            <div class="form-help">
                                Assigner automatiquement les nouvelles conversations aux agents disponibles
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="auto_responder" name="auto_responder" value="1"
                                       <?= ($settings['auto_responder'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="auto_responder">
                                    Répondeur automatique
                                </label>
                            </div>
                            <div class="form-help">
                                Envoyer automatiquement un message de bienvenue aux nouveaux contacts
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="message_encryption" name="message_encryption" value="1"
                                       <?= ($settings['message_encryption'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="message_encryption">
                                    Chiffrement des messages
                                </label>
                            </div>
                            <div class="form-help">
                                Chiffrer les messages sensibles dans la base de données
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security & Privacy -->
                    <div class="settings-card">
                        <h3>
                            <i class="fas fa-shield-alt"></i>
                            Sécurité & Confidentialité
                        </h3>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="two_factor_auth" name="two_factor_auth" value="1"
                                       <?= ($settings['two_factor_auth'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="two_factor_auth">
                                    Authentification à deux facteurs
                                </label>
                            </div>
                            <div class="form-help">
                                Exiger une vérification supplémentaire pour la connexion
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="audit_logging" name="audit_logging" value="1"
                                       <?= ($settings['audit_logging'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="audit_logging">
                                    Journalisation des actions
                                </label>
                            </div>
                            <div class="form-help">
                                Enregistrer toutes les actions des utilisateurs pour l'audit
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="data_retention" name="data_retention" value="1"
                                       <?= ($settings['data_retention'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="data_retention">
                                    Politique de rétention des données
                                </label>
                            </div>
                            <div class="form-help">
                                Supprimer automatiquement les anciennes données selon la politique
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="retention_days">Jours de rétention des données</label>
                            <input type="number" class="form-control" id="retention_days" name="retention_days" 
                                   value="<?= $settings['retention_days'] ?? 365 ?>" min="30" max="2555">
                            <div class="form-help">
                                Nombre de jours avant suppression automatique (30 jours - 7 ans)
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="settings-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Sauvegarder les paramètres
                    </button>
                    
                    <button type="button" class="btn btn-secondary" onclick="resetToDefaults()">
                        <i class="fas fa-undo"></i>
                        Restaurer les valeurs par défaut
                    </button>
                    
                    <button type="button" class="btn btn-warning" onclick="testApiConnection()">
                        <i class="fas fa-plug"></i>
                        Tester la connexion API
                    </button>
                    
                    <button type="button" class="btn btn-danger" onclick="clearSystemCache()">
                        <i class="fas fa-broom"></i>
                        Vider le cache système
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Tester la connexion API
        function testApiConnection() {
            const apiKey = document.getElementById('callmebot_api_key').value;
            if (!apiKey) {
                alert('Veuillez d\'abord configurer la clé API CallMeBot');
                return;
            }
            
            // Afficher un indicateur de chargement
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Test en cours...';
            btn.disabled = true;
            
            // Tester l'API
            fetch('/admin/test-api', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ api_key: apiKey })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Connexion API réussie !\n\n' + data.message);
                } else {
                    alert('❌ Échec de la connexion API\n\n' + data.message);
                }
            })
            .catch(error => {
                alert('❌ Erreur lors du test : ' + error.message);
            })
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
        
        // Restaurer les valeurs par défaut
        function resetToDefaults() {
            if (confirm('Êtes-vous sûr de vouloir restaurer tous les paramètres aux valeurs par défaut ?\n\nCette action ne peut pas être annulée !')) {
                // Réinitialiser les champs
                document.getElementById('callmebot_api_key').value = '';
                document.getElementById('whatsapp_business_api').value = '';
                document.getElementById('webhook_url').value = '';
                document.getElementById('max_message_length').value = '1000';
                document.getElementById('session_timeout').value = '3600';
                document.getElementById('max_file_size').value = '10';
                document.getElementById('retention_days').value = '365';
                
                // Réinitialiser les checkboxes
                document.getElementById('enable_notifications').checked = true;
                document.getElementById('auto_assign_conversations').checked = false;
                document.getElementById('auto_responder').checked = false;
                document.getElementById('message_encryption').checked = false;
                document.getElementById('two_factor_auth').checked = false;
                document.getElementById('audit_logging').checked = true;
                document.getElementById('data_retention').checked = true;
                
                alert('Paramètres restaurés aux valeurs par défaut. N\'oubliez pas de sauvegarder !');
            }
        }
        
        // Vider le cache système
        function clearSystemCache() {
            if (confirm('Êtes-vous sûr de vouloir vider le cache système ?\n\nCela peut temporairement ralentir le système pendant la reconstruction du cache.')) {
                fetch('/admin/clear-cache', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Cache système vidé avec succès !\n\n' + data.message);
                    } else {
                        alert('❌ Erreur lors du vidage du cache : ' + data.message);
                    }
                })
                .catch(error => {
                    alert('❌ Erreur lors du vidage du cache : ' + error.message);
                });
            }
        }
        
        // Validation des formulaires
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('change', function() {
                const value = parseInt(this.value);
                const min = parseInt(this.min);
                const max = parseInt(this.max);
                
                if (value < min) {
                    this.value = min;
                    alert(`La valeur minimale est ${min}`);
                } else if (value > max) {
                    this.value = max;
                    alert(`La valeur maximale est ${max}`);
                }
            });
        });
        
        // Sauvegarde automatique des paramètres sensibles
        document.getElementById('callmebot_api_key').addEventListener('blur', function() {
            if (this.value.length > 0) {
                // Masquer partiellement la clé pour la sécurité
                const maskedValue = this.value.substring(0, 4) + '...' + this.value.substring(this.value.length - 4);
                this.setAttribute('data-masked', maskedValue);
            }
        });
    </script>
</body>
</html>
