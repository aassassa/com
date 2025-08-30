<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervision des Conversations - Admin CRM</title>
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
        
        /* Search and Filters */
        .search-filters {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 12px 45px 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #25D366;
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
        }
        
        .search-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }
        
        .filter-select {
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }
        
        /* Conversations Table */
        .conversations-table {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .table-header h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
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
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-primary {
            background: #25D366;
            color: white;
        }
        
        .btn-primary:hover {
            background: #20c997;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background: #138496;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .conversation-preview {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .contact-name {
            font-weight: 600;
            color: #333;
        }
        
        .contact-phone {
            font-size: 12px;
            color: #666;
        }
        
        .message-count {
            background: #e9ecef;
            color: #495057;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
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
            
            .search-filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                min-width: auto;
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
                <h1>Supervision des Conversations</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
                    <a href="/auth/logout" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" class="search-input" id="searchConversations" placeholder="Rechercher par nom de contact, numéro ou contenu...">
                    <i class="fas fa-search search-icon"></i>
                </div>
                
                <select class="filter-select" id="statusFilter">
                    <option value="">Tous les statuts</option>
                    <option value="active">Actives</option>
                    <option value="resolved">Résolues</option>
                    <option value="pending">En attente</option>
                </select>
                
                <select class="filter-select" id="agentFilter">
                    <option value="">Tous les agents</option>
                    <option value="unassigned">Non assignées</option>
                </select>
            </div>
            
            <!-- Conversations Table -->
            <div class="conversations-table">
                <div class="table-header">
                    <h3>Liste des conversations (<?= count($conversations) ?>)</h3>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Contact</th>
                                <th>Dernier message</th>
                                <th>Agent assigné</th>
                                <th>Statut</th>
                                <th>Messages</th>
                                <th>Mise à jour</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($conversations as $conversation): ?>
                                <tr>
                                    <td>
                                        <div class="contact-info">
                                            <span class="contact-name"><?= htmlspecialchars($conversation['contact_name'] ?? 'Contact inconnu') ?></span>
                                            <span class="contact-phone"><?= htmlspecialchars($conversation['contact_phone'] ?? 'N/A') ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="conversation-preview" title="<?= htmlspecialchars($conversation['last_message'] ?? 'Aucun message') ?>">
                                            <?= htmlspecialchars($conversation['last_message'] ?? 'Aucun message') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($conversation['agent_name']): ?>
                                            <span><?= htmlspecialchars($conversation['agent_name']) ?></span>
                                        <?php else: ?>
                                            <span style="color: #999; font-style: italic;">Non assigné</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <span class="message-count"><?= $conversation['message_count'] ?></span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($conversation['updated_at'])) ?></td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="/admin/conversation/<?= $conversation['id'] ?>" class="btn btn-info">
                                                <i class="fas fa-eye"></i>
                                                Voir
                                            </a>
                                            <button class="btn btn-danger" onclick="deleteConversation(<?= $conversation['id'] ?>, '<?= htmlspecialchars($conversation['contact_name'] ?? 'Contact') ?>')">
                                                <i class="fas fa-trash"></i>
                                                Supprimer
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Recherche en temps réel
        document.getElementById('searchConversations').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Filtre par statut
        document.getElementById('statusFilter').addEventListener('change', function(e) {
            const status = e.target.value;
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (!status || row.querySelector('.status-badge').textContent.toLowerCase().includes(status.toLowerCase())) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Filtre par agent
        document.getElementById('agentFilter').addEventListener('change', function(e) {
            const agent = e.target.value;
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const agentCell = row.cells[2];
                if (!agent || 
                    (agent === 'unassigned' && agentCell.textContent.includes('Non assigné')) ||
                    (agent !== 'unassigned' && !agentCell.textContent.includes('Non assigné'))) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
        
        // Supprimer une conversation
        function deleteConversation(id, contactName) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la conversation avec ${contactName} ?\n\nCette action supprimera également tous les messages associés et est irréversible !`)) {
                // Créer un formulaire temporaire pour la suppression
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/delete-conversation';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'conversation_id';
                input.value = id;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Actualiser la page toutes les 30 secondes
        setInterval(() => {
            // Vérifier s'il y a de nouvelles conversations
            fetch('/admin/conversations/count')
                .then(response => response.json())
                .then(data => {
                    if (data.count !== <?= count($conversations) ?>) {
                        window.location.reload();
                    }
                })
                .catch(error => console.log('Erreur lors de la vérification des nouvelles conversations:', error));
        }, 30000);
    </script>
</body>
</html>
