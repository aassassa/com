<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation - Admin CRM</title>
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
        
        /* Conversation Header */
        .conversation-header {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .conversation-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            font-weight: 500;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .conversation-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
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
        
        /* Messages Container */
        .messages-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .messages-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .messages-header h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
        }
        
        .messages-count {
            background: #25D366;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .messages-list {
            max-height: 600px;
            overflow-y: auto;
            padding: 20px;
        }
        
        .message-item {
            display: flex;
            margin-bottom: 20px;
            gap: 15px;
        }
        
        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #25D366;
            font-weight: 600;
            flex-shrink: 0;
        }
        
        .message-content {
            flex: 1;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
            position: relative;
        }
        
        .message-content.outgoing {
            background: #25D366;
            color: white;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .message-sender {
            font-weight: 600;
            font-size: 14px;
        }
        
        .message-time {
            font-size: 12px;
            color: #666;
        }
        
        .message-content.outgoing .message-time {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .message-text {
            line-height: 1.5;
            word-wrap: break-word;
        }
        
        .message-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .message-content:hover .message-actions {
            opacity: 1;
        }
        
        .message-delete-btn {
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            cursor: pointer;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .message-delete-btn:hover {
            background: #dc3545;
            transform: scale(1.1);
        }
        
        .message-direction {
            font-size: 10px;
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .message-content.outgoing .message-direction {
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-resolved {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-pending {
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
            
            .conversation-info {
                grid-template-columns: 1fr;
            }
            
            .conversation-actions {
                flex-direction: column;
            }
            
            .messages-list {
                max-height: 400px;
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
                <a href="/admin/conversations" class="nav-item active">
                    <i class="fas fa-comments"></i>
                    Conversations
                </a>
                <a href="/admin/contacts" class="nav-item">
                    <i class="fas fa-address-book"></i>
                    Contacts
                </a>
                <a href="/admin/settings" class="nav-item">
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
                <h1>Conversation avec <?= htmlspecialchars($conversation['contact_name'] ?? 'Contact') ?></h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
                    <a href="/auth/logout" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <!-- Conversation Header -->
            <div class="conversation-header">
                <div class="conversation-info">
                    <div class="info-item">
                        <span class="info-label">Contact</span>
                        <span class="info-value"><?= htmlspecialchars($conversation['contact_name'] ?? 'N/A') ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Téléphone</span>
                        <span class="info-value"><?= htmlspecialchars($conversation['contact_phone'] ?? 'N/A') ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Agent assigné</span>
                        <span class="info-value">
                            <?= $conversation['agent_name'] ? htmlspecialchars($conversation['agent_name']) : 'Non assigné' ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Statut</span>
                        <span class="status-badge status-<?= $conversation['status'] ?>">
                            <?php
                            switch($conversation['status']) {
                                case 'active':
                                    echo 'Active';
                                    break;
                                case 'resolved':
                                    echo 'Résolue';
                                    break;
                                case 'pending':
                                    echo 'En attente';
                                    break;
                                default:
                                    echo ucfirst($conversation['status']);
                            }
                            ?>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Créée le</span>
                        <span class="info-value"><?= date('d/m/Y H:i', strtotime($conversation['created_at'])) ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Dernière activité</span>
                        <span class="info-value"><?= date('d/m/Y H:i', strtotime($conversation['updated_at'])) ?></span>
                    </div>
                </div>
                
                <div class="conversation-actions">
                    <a href="/admin/conversations" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Retour aux conversations
                    </a>
                    
                    <button class="btn btn-warning" onclick="changeStatus('<?= $conversation['status'] === 'active' ? 'resolved' : 'active' ?>')">
                        <i class="fas fa-<?= $conversation['status'] === 'active' ? 'check' : 'play' ?>"></i>
                        <?= $conversation['status'] === 'active' ? 'Marquer comme résolue' : 'Réactiver' ?>
                    </button>
                    
                    <button class="btn btn-danger" onclick="deleteConversation()">
                        <i class="fas fa-trash"></i>
                        Supprimer la conversation
                    </button>
                </div>
            </div>
            
            <!-- Messages Container -->
            <div class="messages-container">
                <div class="messages-header">
                    <h3>Messages de la conversation</h3>
                    <span class="messages-count"><?= count($messages) ?> message<?= count($messages) > 1 ? 's' : '' ?></span>
                </div>
                
                <div class="messages-list">
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message-item">
                                <div class="message-avatar">
                                    <?php if ($message['user_name']): ?>
                                        <?= strtoupper(substr($message['user_name'], 0, 1)) ?>
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="message-content <?= $message['direction'] === 'out' ? 'outgoing' : '' ?>">
                                    <div class="message-direction">
                                        <?= $message['direction'] === 'out' ? 'Sortant' : 'Entrant' ?>
                                    </div>
                                    
                                    <div class="message-header">
                                        <span class="message-sender">
                                            <?= $message['user_name'] ? htmlspecialchars($message['user_name']) : 'Système' ?>
                                        </span>
                                        <span class="message-time">
                                            <?= date('d/m/Y H:i', strtotime($message['created_at'])) ?>
                                        </span>
                                    </div>
                                    
                                    <div class="message-text">
                                        <?= nl2br(htmlspecialchars($message['content'])) ?>
                                    </div>
                                    
                                    <div class="message-actions">
                                        <button class="message-delete-btn" onclick="deleteMessage(<?= $message['id'] ?>)" title="Supprimer ce message">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-comments" style="font-size: 48px; margin-bottom: 20px; color: #ddd;"></i>
                            <p>Aucun message dans cette conversation</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Changer le statut de la conversation
        function changeStatus(newStatus) {
            const statusText = newStatus === 'active' ? 'active' : 'résolue';
            if (confirm(`Êtes-vous sûr de vouloir marquer cette conversation comme ${statusText} ?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/conversation/<?= $conversation['id'] ?>/status';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'status';
                input.value = newStatus;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Supprimer la conversation
        function deleteConversation() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette conversation ?\n\nCette action supprimera également tous les messages associés et est irréversible !')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/delete-conversation';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'conversation_id';
                input.value = <?= $conversation['id'] ?>;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Supprimer un message
        function deleteMessage(messageId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce message ?\n\nCette action est irréversible !')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/delete-message';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'message_id';
                input.value = messageId;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Auto-scroll vers le bas des messages
        const messagesList = document.querySelector('.messages-list');
        if (messagesList) {
            messagesList.scrollTop = messagesList.scrollHeight;
        }
        
        // Actualiser la page toutes les 30 secondes pour voir les nouveaux messages
        setInterval(() => {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>
