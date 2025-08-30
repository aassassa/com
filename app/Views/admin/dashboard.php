<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CRM WhatsApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .stat-card .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: white;
        }
        
        .stat-card.messages .stat-icon {
            background: linear-gradient(135deg, #25D366, #20c997);
        }
        
        .stat-card.agents .stat-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .stat-card.conversations .stat-icon {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        
        .stat-card.contacts .stat-icon {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }
        
        .stat-card.today .stat-icon {
            background: linear-gradient(135deg, #fa709a, #fee140);
        }
        
        .stat-card.performance .stat-icon {
            background: linear-gradient(135deg, #a8edea, #fed6e3);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }
        
        .stat-label {
            color: #666;
            font-size: 16px;
            font-weight: 500;
        }
        
        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .chart-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .chart-card h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        /* Recent Activity */
        .recent-activity {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .recent-activity h3 {
            color: #333;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: #25D366;
        }
        
        .activity-content h4 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .activity-content p {
            color: #666;
            font-size: 14px;
        }
        
        .activity-time {
            margin-left: auto;
            color: #999;
            font-size: 12px;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .action-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .action-card i {
            font-size: 32px;
            color: #25D366;
            margin-bottom: 15px;
        }
        
        .action-card h4 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .action-card p {
            color: #666;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
                <a href="/admin" class="nav-item active">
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
                <h1>Dashboard Administrateur</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
                    <a href="/auth/logout" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card messages">
                    <div class="stat-icon">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="stat-number"><?= $stats['total_messages'] ?? 0 ?></div>
                    <div class="stat-label">Messages totaux</div>
                </div>
                
                <div class="stat-card agents">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-number"><?= $stats['active_agents'] ?? 0 ?></div>
                    <div class="stat-label">Agents actifs</div>
                </div>
                
                <div class="stat-card conversations">
                    <div class="stat-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-number"><?= $stats['open_conversations'] ?? 0 ?></div>
                    <div class="stat-label">Conversations ouvertes</div>
                </div>
                
                <div class="stat-card contacts">
                    <div class="stat-icon">
                        <i class="fas fa-address-book"></i>
                    </div>
                    <div class="stat-number"><?= $stats['total_contacts'] ?? 0 ?></div>
                    <div class="stat-label">Contacts totaux</div>
                </div>
                
                <div class="stat-card today">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-number"><?= $stats['messages_today'] ?? 0 ?></div>
                    <div class="stat-label">Messages aujourd'hui</div>
                </div>
                
                <div class="stat-card performance">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-number"><?= $stats['response_rate'] ?? '0' ?>%</div>
                    <div class="stat-label">Taux de réponse</div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='/admin/users'">
                    <i class="fas fa-user-plus"></i>
                    <h4>Gérer les utilisateurs</h4>
                    <p>Créer, modifier ou supprimer des agents</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='/admin/conversations'">
                    <i class="fas fa-eye"></i>
                    <h4>Superviser les conversations</h4>
                    <p>Surveiller et gérer les discussions</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='/admin/settings'">
                    <i class="fas fa-cogs"></i>
                    <h4>Configuration système</h4>
                    <p>Paramètres API et règles</p>
                </div>
                
                <div class="action-card" onclick="window.location.href='/admin/reports'">
                    <i class="fas fa-file-alt"></i>
                    <h4>Générer des rapports</h4>
                    <p>Statistiques et analyses</p>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <h3>Évolution des conversations</h3>
                    <div class="chart-container">
                        <canvas id="conversationsChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>Répartition des messages</h3>
                    <div class="chart-container">
                        <canvas id="messagesChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3>Activité récente</h3>
                
                <?php if (!empty($recentActivities)): ?>
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="<?= $activity['icon'] ?>"></i>
                            </div>
                            <div class="activity-content">
                                <h4><?= htmlspecialchars($activity['title']) ?></h4>
                                <p><?= htmlspecialchars($activity['description']) ?></p>
                            </div>
                            <div class="activity-time">
                                <?= $activity['time'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Aucune activité récente</h4>
                            <p>Les activités apparaîtront ici</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Graphique des conversations
        const conversationsCtx = document.getElementById('conversationsChart').getContext('2d');
        new Chart(conversationsCtx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Nouvelles conversations',
                    data: [12, 19, 15, 25, 22, 18, 24],
                    borderColor: '#25D366',
                    backgroundColor: 'rgba(37, 211, 102, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Graphique des messages
        const messagesCtx = document.getElementById('messagesChart').getContext('2d');
        new Chart(messagesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Messages entrants', 'Messages sortants'],
                datasets: [{
                    data: [<?= $stats['total_messages'] > 0 ? round($stats['total_messages'] * 0.4) : 0 ?>, <?= $stats['total_messages'] > 0 ? round($stats['total_messages'] * 0.6) : 0 ?>],
                    backgroundColor: ['#25D366', '#667eea'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>
