<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports & Statistiques - Admin CRM</title>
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
        
        /* Period Selector */
        .period-selector {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .period-selector h3 {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin: 0;
        }
        
        .period-buttons {
            display: flex;
            gap: 10px;
        }
        
        .period-btn {
            padding: 8px 16px;
            border: 2px solid #e9ecef;
            background: white;
            color: #666;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .period-btn.active, .period-btn:hover {
            border-color: #25D366;
            background: #25D366;
            color: white;
        }
        
        /* Stats Overview */
        .stats-overview {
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
        
        .stat-card.conversations .stat-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .stat-card.agents .stat-icon {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }
        
        .stat-card.performance .stat-icon {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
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
        
        .stat-change {
            font-size: 14px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .stat-change.positive {
            color: #28a745;
        }
        
        .stat-change.negative {
            color: #dc3545;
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
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .chart-card h3 i {
            color: #25D366;
        }
        
        .chart-container {
            position: relative;
            height: 300px;
        }
        
        /* Top Agents */
        .top-agents {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        .top-agents h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .top-agents h3 i {
            color: #25D366;
        }
        
        .agent-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .agent-item:last-child {
            border-bottom: none;
        }
        
        .agent-rank {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: 600;
            color: #25D366;
        }
        
        .agent-rank.rank-1 {
            background: #ffd700;
            color: #333;
        }
        
        .agent-rank.rank-2 {
            background: #c0c0c0;
            color: #333;
        }
        
        .agent-rank.rank-3 {
            background: #cd7f32;
            color: white;
        }
        
        .agent-info {
            flex: 1;
        }
        
        .agent-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }
        
        .agent-stats {
            font-size: 12px;
            color: #666;
        }
        
        .agent-performance {
            text-align: right;
        }
        
        .performance-bar {
            width: 100px;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 5px;
        }
        
        .performance-fill {
            height: 100%;
            background: linear-gradient(90deg, #25D366, #20c997);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .performance-text {
            font-size: 12px;
            color: #666;
        }
        
        /* Export Section */
        .export-section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 40px;
        }
        
        .export-section h3 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .export-section h3 i {
            color: #25D366;
        }
        
        .export-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .export-option {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .export-option:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }
        
        .export-option i {
            font-size: 32px;
            color: #25D366;
            margin-bottom: 15px;
        }
        
        .export-option h4 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .export-option p {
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
            
            .stats-overview {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
            
            .period-selector {
                flex-direction: column;
                align-items: stretch;
            }
            
            .period-buttons {
                justify-content: center;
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
                <a href="/admin/settings" class="nav-item">
                    <i class="fas fa-cog"></i>
                    Paramètres
                </a>
                <a href="/admin/reports" class="nav-item active">
                    <i class="fas fa-chart-bar"></i>
                    Rapports
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Rapports & Statistiques</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($user['name'] ?? 'Admin') ?></span>
                    <a href="/auth/logout" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <!-- Period Selector -->
            <div class="period-selector">
                <h3>Période d'analyse :</h3>
                <div class="period-buttons">
                    <button class="period-btn <?= $period === 'day' ? 'active' : '' ?>" onclick="changePeriod('day')">
                        Aujourd'hui
                    </button>
                    <button class="period-btn <?= $period === 'week' ? 'active' : '' ?>" onclick="changePeriod('week')">
                        Cette semaine
                    </button>
                    <button class="period-btn <?= $period === 'month' ? 'active' : '' ?>" onclick="changePeriod('month')">
                        Ce mois
                    </button>
                </div>
            </div>
            
            <!-- Stats Overview -->
            <div class="stats-overview">
                <div class="stat-card messages">
                    <div class="stat-icon">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="stat-number"><?= $stats['total_messages'] ?? 0 ?></div>
                    <div class="stat-label">Messages totaux</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +12% vs période précédente
                    </div>
                </div>
                
                <div class="stat-card conversations">
                    <div class="stat-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-number"><?= $stats['active_conversations'] ?? 0 ?></div>
                    <div class="stat-label">Conversations actives</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +8% vs période précédente
                    </div>
                </div>
                
                <div class="stat-card agents">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-number"><?= count($topAgents) ?></div>
                    <div class="stat-label">Agents actifs</div>
                    <div class="stat-change">
                        <i class="fas fa-minus"></i>
                        Stable
                    </div>
                </div>
                
                <div class="stat-card performance">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-number"><?= $stats['outgoing_messages'] > 0 && $stats['incoming_messages'] > 0 ? round(($stats['outgoing_messages'] / $stats['incoming_messages']) * 100, 1) : 0 ?>%</div>
                    <div class="stat-label">Taux de réponse</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +5% vs période précédente
                    </div>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <h3>
                        <i class="fas fa-chart-line"></i>
                        Évolution des conversations
                    </h3>
                    <div class="chart-container">
                        <canvas id="conversationsChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>
                        <i class="fas fa-chart-pie"></i>
                        Répartition des messages
                    </h3>
                    <div class="chart-container">
                        <canvas id="messagesChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Top Agents -->
            <div class="top-agents">
                <h3>
                    <i class="fas fa-trophy"></i>
                    Top 5 des agents
                </h3>
                
                <?php if (!empty($topAgents)): ?>
                    <?php foreach ($topAgents as $index => $agent): ?>
                        <div class="agent-item">
                            <div class="agent-rank rank-<?= $index + 1 ?>">
                                <?= $index + 1 ?>
                            </div>
                            
                            <div class="agent-info">
                                <div class="agent-name"><?= htmlspecialchars($agent['name']) ?></div>
                                <div class="agent-stats">
                                    <?= $agent['message_count'] ?> messages • 
                                    <?= $agent['outgoing_count'] ?> sortants
                                </div>
                            </div>
                            
                            <div class="agent-performance">
                                <div class="performance-bar">
                                    <?php 
                                    $maxMessages = max(array_column($topAgents, 'message_count'));
                                    $percentage = $maxMessages > 0 ? ($agent['message_count'] / $maxMessages) * 100 : 0;
                                    ?>
                                    <div class="performance-fill" style="width: <?= $percentage ?>%"></div>
                                </div>
                                <div class="performance-text"><?= round($percentage) ?>%</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-users" style="font-size: 48px; margin-bottom: 20px; color: #ddd;"></i>
                        <p>Aucun agent actif pour cette période</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Export Section -->
            <div class="export-section">
                <h3>
                    <i class="fas fa-download"></i>
                    Exporter les rapports
                </h3>
                
                <div class="export-options">
                    <div class="export-option" onclick="exportReport('pdf')">
                        <i class="fas fa-file-pdf"></i>
                        <h4>Rapport PDF</h4>
                        <p>Rapport détaillé au format PDF</p>
                    </div>
                    
                    <div class="export-option" onclick="exportReport('excel')">
                        <i class="fas fa-file-excel"></i>
                        <h4>Données Excel</h4>
                        <p>Données brutes au format Excel</p>
                    </div>
                    
                    <div class="export-option" onclick="exportReport('csv')">
                        <i class="fas fa-file-csv"></i>
                        <h4>Fichier CSV</h4>
                        <p>Données au format CSV</p>
                    </div>
                    
                    <div class="export-option" onclick="exportReport('json')">
                        <i class="fas fa-file-code"></i>
                        <h4>Format JSON</h4>
                        <p>Données au format JSON</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Changer la période d'analyse
        function changePeriod(newPeriod) {
            window.location.href = `/admin/reports?period=${newPeriod}`;
        }
        
        // Graphique des conversations
        const conversationsCtx = document.getElementById('conversationsChart').getContext('2d');
        new Chart(conversationsCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($conversationTrend, 'date')) ?>,
                datasets: [{
                    label: 'Nouvelles conversations',
                    data: <?= json_encode(array_column($conversationTrend, 'count')) ?>,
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
                    data: [
                        <?= $stats['incoming_messages'] ?? 0 ?>,
                        <?= $stats['outgoing_messages'] ?? 0 ?>
                    ],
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
        
        // Exporter un rapport
        function exportReport(format) {
            const period = '<?= $period ?>';
            
            // Afficher un indicateur de chargement
            const exportOption = event.currentTarget;
            const originalHTML = exportOption.innerHTML;
            exportOption.innerHTML = '<i class="fas fa-spinner fa-spin"></i><h4>Génération...</h4><p>Veuillez patienter</p>';
            
            // Générer et télécharger le rapport
            fetch(`/admin/export-report?format=${format}&period=${period}`)
                .then(response => {
                    if (response.ok) {
                        return response.blob();
                    }
                    throw new Error('Erreur lors de la génération du rapport');
                })
                .then(blob => {
                    // Créer un lien de téléchargement
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `rapport_crm_${period}_${new Date().toISOString().split('T')[0]}.${format}`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    
                    // Afficher un message de succès
                    alert(`✅ Rapport ${format.toUpperCase()} généré et téléchargé avec succès !`);
                })
                .catch(error => {
                    alert(`❌ Erreur lors de la génération du rapport : ${error.message}`);
                })
                .finally(() => {
                    // Restaurer l'interface
                    exportOption.innerHTML = originalHTML;
                });
        }
        
        // Actualiser les données toutes les 5 minutes
        setInterval(() => {
            // Vérifier s'il y a de nouvelles données
            fetch(`/admin/reports/refresh?period=<?= $period ?>`)
                .then(response => response.json())
                .then(data => {
                    if (data.needsRefresh) {
                        window.location.reload();
                    }
                })
                .catch(error => console.log('Erreur lors de la vérification des mises à jour:', error));
        }, 300000); // 5 minutes
    </script>
</body>
</html>
