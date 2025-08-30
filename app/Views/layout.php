<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRM WhatsApp - Gestion des Relations Clients</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --whatsapp-green: #25D366;
            --whatsapp-dark: #128C7E;
            --light-bg: #f8f9fa;
            --border-color: #dee2e6;
            --text-primary: #2c3e50;
            --text-secondary: #6c757d;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
            --shadow-hover: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
            color: var(--text-primary);
            line-height: 1.6;
        }
        
        /* Header et Navigation */
        .navbar {
            background: var(--white);
            box-shadow: var(--shadow);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--whatsapp-green) !important;
            font-size: 1.5rem;
        }
        
        .navbar-nav .nav-link {
            color: var(--text-secondary);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--whatsapp-green);
            background-color: rgba(37, 211, 102, 0.1);
        }
        
        /* Boutons */
        .btn-whatsapp {
            background-color: var(--whatsapp-green);
            border-color: var(--whatsapp-green);
            color: var(--white);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-whatsapp:hover {
            background-color: var(--whatsapp-dark);
            border-color: var(--whatsapp-dark);
            color: var(--white);
            transform: translateY(-1px);
            box-shadow: var(--shadow-hover);
        }
        
        .btn-outline-whatsapp {
            color: var(--whatsapp-green);
            border-color: var(--whatsapp-green);
            background-color: transparent;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-outline-whatsapp:hover {
            background-color: var(--whatsapp-green);
            color: var(--white);
            transform: translateY(-1px);
        }
        
        /* Cards et Conteneurs */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
            background: var(--white);
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }
        
        .card-header {
            background-color: var(--white);
            border-bottom: 1px solid var(--border-color);
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Sidebar */
        .sidebar {
            background: var(--white);
            border-right: 1px solid var(--border-color);
            min-height: 100vh;
            box-shadow: var(--shadow);
        }
        
        .sidebar .nav-link {
            color: var(--text-secondary);
            border-radius: 8px;
            margin: 0.25rem 0.75rem;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--whatsapp-green);
            color: var(--white);
            transform: translateX(3px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        /* Dashboard Stats */
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--white);
            border-radius: 12px;
            border: none;
        }
        
        .stats-card .card-body {
            padding: 2rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stats-label {
            font-size: 0.875rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Activités */
        .activity-item {
            padding: 1.25rem;
            border-left: 4px solid var(--whatsapp-green);
            margin-bottom: 1rem;
            background: var(--white);
            border-radius: 0 8px 8px 0;
            transition: all 0.2s ease;
        }
        
        .activity-item:hover {
            transform: translateX(3px);
            box-shadow: var(--shadow);
        }
        
        .activity-item .icon {
            color: var(--whatsapp-green);
            font-size: 1.25rem;
            margin-right: 0.75rem;
        }
        
        /* Interface de messagerie */
        .chat-container {
            height: calc(100vh - 120px);
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }
        
        .conversation-list {
            border-right: 1px solid var(--border-color);
            height: 100%;
            overflow-y: auto;
            background: var(--light-bg);
        }
        
        .conversation-item {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            background: var(--white);
            margin: 0.25rem;
            border-radius: 8px;
        }
        
        .conversation-item:hover {
            background-color: rgba(37, 211, 102, 0.1);
            transform: translateX(3px);
        }
        
        .conversation-item.active {
            background-color: var(--whatsapp-green);
            color: var(--white);
        }
        
        .chat-area {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            padding: 1.25rem;
            background: var(--white);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .chat-header .contact-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--whatsapp-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }
        
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 1.5rem;
            max-width: 70%;
            animation: fadeInUp 0.3s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .message.outbound {
            margin-left: auto;
        }
        
        .message.inbound {
            margin-right: auto;
        }
        
        .message-bubble {
            padding: 1rem 1.25rem;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .message.outbound .message-bubble {
            background-color: var(--whatsapp-green);
            color: var(--white);
            border-bottom-right-radius: 5px;
        }
        
        .message.inbound .message-bubble {
            background-color: var(--white);
            color: var(--text-primary);
            border-bottom-left-radius: 5px;
            border: 1px solid var(--border-color);
        }
        
        .message-time {
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 0.5rem;
            text-align: right;
        }
        
        .message-status {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .chat-input {
            padding: 1.25rem;
            background: var(--white);
            border-top: 1px solid var(--border-color);
        }
        
        .chat-input .form-control {
            border-radius: 25px;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
        }
        
        .chat-input .form-control:focus {
            border-color: var(--whatsapp-green);
            box-shadow: 0 0 0 0.2rem rgba(37, 211, 102, 0.25);
        }
        
        .chat-input .btn {
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Recherche et filtres */
        .search-box {
            padding: 0.75rem 1.25rem;
            border: 1px solid var(--border-color);
            border-radius: 25px;
            background: var(--white);
            margin: 1rem;
            font-size: 0.875rem;
        }
        
        .search-box:focus {
            border-color: var(--whatsapp-green);
            box-shadow: 0 0 0 0.2rem rgba(37, 211, 102, 0.25);
        }
        
        /* Notifications */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: var(--white);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        /* Boutons de réponse rapide */
        .quick-reply-btn {
            background: var(--whatsapp-green);
            color: var(--white);
            border: none;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            margin: 0.25rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        .quick-reply-btn:hover {
            background: var(--whatsapp-dark);
            transform: scale(1.05);
            box-shadow: var(--shadow-hover);
        }
        
        /* Formulaires */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--whatsapp-green);
            box-shadow: 0 0 0 0.2rem rgba(37, 211, 102, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        /* Tables */
        .table {
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .table th {
            background-color: var(--light-bg);
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: var(--text-primary);
            padding: 1rem;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background-color: rgba(37, 211, 102, 0.05);
        }
        
        /* Badges */
        .badge {
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                z-index: 1000;
                transition: left 0.3s ease;
                width: 280px;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .chat-container {
                height: calc(100vh - 80px);
            }
            
            .message {
                max-width: 85%;
            }
        }
        
        /* Animations et transitions */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .slide-in-right {
            animation: slideInRight 0.3s ease;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Styles pour la messagerie */
        .messaging-container {
            display: flex;
            min-height: calc(100vh - 60px);
            background-color: #f8f9fa;
        }
        
        .messaging-sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid var(--border-color);
            height: calc(100vh - 60px);
            overflow-y: auto;
            position: sticky;
            top: 60px;
        }
        
        .messaging-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            max-height: calc(100vh - 60px);
        }
        
        @media (max-width: 768px) {
            .messaging-container {
                flex-direction: column;
            }
            
            .messaging-sidebar {
                width: 100%;
                height: auto;
                max-height: 300px;
                position: relative;
                top: 0;
            }
            
            .messaging-content {
                max-height: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation principale -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">
                <i class="fab fa-whatsapp me-2"></i>
                CRM WhatsApp
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i>
                                <?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur') ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/dashboard">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a></li>
                                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                                    <li><a class="dropdown-item" href="/users">
                                        <i class="fas fa-users me-2"></i>Gestion Utilisateurs
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/auth/logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/auth/login">
                                <i class="fas fa-sign-in-alt me-1"></i>Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/auth/register">
                                <i class="fas fa-user-plus me-1"></i>Inscription
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="main-content">
        <?= $content ?? '' ?>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    <script>
        // Toggle sidebar sur mobile
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
        
        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.classList.contains('alert-dismissible')) {
                        const closeBtn = alert.querySelector('.btn-close');
                        if (closeBtn) {
                            closeBtn.click();
                        }
                    }
                }, 5000);
            });
        });
        
        // Smooth scrolling pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>


