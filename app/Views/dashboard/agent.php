<?php
/**
 * Tableau de bord de l'agent
 * 
 * @var array $user Données de l'utilisateur connecté
 * @var array $conversations Liste des conversations de l'agent
 * @var array $stats Statistiques de l'agent
 */
?>

<div class="dashboard-container">
    <div class="welcome-section">
        <h1>Bonjour, <?= htmlspecialchars($user['name'] ?? 'Agent') ?> 👋</h1>
        <p>Voici un aperçu de votre activité</p>
    </div>

    <!-- Statistiques rapides -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-comments"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['total_messages'] ?? 0 ?></h3>
                <p>Messages</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['open_conversations'] ?? 0 ?></h3>
                <p>Conversations actives</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['resolved_today'] ?? 0 ?></h3>
                <p>Résolues aujourd'hui</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3><?= $stats['avg_response_time'] ?? '0' ?> min</h3>
                <p>Temps moyen de réponse</p>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="quick-actions">
        <div class="section-header">
            <h2>Actions rapides</h2>
        </div>
        <div class="action-buttons">
            <a href="/whatsapp" class="action-btn whatsapp-btn">
                <i class="fab fa-whatsapp"></i>
                <span>WhatsApp Web</span>
                <small>Interface moderne</small>
            </a>
            <a href="/messaging" class="action-btn messaging-btn">
                <i class="fas fa-comments"></i>
                <span>Messagerie classique</span>
                <small>Interface traditionnelle</small>
            </a>
        </div>
    </div>

    <!-- Dernières conversations -->
    <div class="recent-conversations">
        <div class="section-header">
            <h2>Vos conversations récentes</h2>
            <a href="/whatsapp" class="view-all">WhatsApp Web</a>
        </div>
        
        <?php if (!empty($conversations)): ?>
            <div class="conversation-list">
                <?php foreach ($conversations as $conv): ?>
                    <a href="/messaging/conversation/<?= $conv['id'] ?>" class="conversation-item">
                        <div class="conversation-avatar">
                            <?= strtoupper(substr($conv['contact_name'] ?? '?', 0, 1)) ?>
                        </div>
                        <div class="conversation-details">
                            <div class="conversation-header">
                                <h4><?= htmlspecialchars($conv['contact_name'] ?? 'Contact inconnu') ?></h4>
                                <span class="conversation-time">
                                    <?= date('H:i', strtotime($conv['last_message_time'] ?? 'now')) ?>
                                </span>
                            </div>
                            <p class="conversation-preview">
                                <?= htmlspecialchars(substr($conv['last_message'] ?? 'Aucun message', 0, 50)) ?>
                            </p>
                        </div>
                        <?php if (($conv['unread_count'] ?? 0) > 0): ?>
                            <span class="unread-badge"><?= $conv['unread_count'] ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-comment-slash"></i>
                <p>Aucune conversation récente</p>
                <a href="/messaging" class="btn btn-primary">Commencer une conversation</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.dashboard-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.welcome-section {
    margin-bottom: 30px;
}

.welcome-section h1 {
    font-size: 28px;
    color: #333;
    margin-bottom: 5px;
}

.welcome-section p {
    color: #666;
    font-size: 16px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #f0f7ff;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    color: #2196F3;
    font-size: 20px;
}

.stat-info h3 {
    margin: 0;
    font-size: 24px;
    color: #333;
}

.stat-info p {
    margin: 5px 0 0;
    color: #666;
    font-size: 14px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-header h2 {
    font-size: 20px;
    color: #333;
    margin: 0;
}

.view-all {
    color: #2196F3;
    text-decoration: none;
    font-size: 14px;
}

.view-all:hover {
    text-decoration: underline;
}

.conversation-list {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.conversation-item {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
    color: inherit;
    position: relative;
    transition: background 0.2s;
}

.conversation-item:hover {
    background: #f9f9f9;
}

.conversation-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-weight: bold;
    color: #555;
}

.conversation-details {
    flex: 1;
    min-width: 0;
}

.conversation-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 5px;
}

.conversation-header h4 {
    margin: 0;
    font-size: 15px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 70%;
}

.conversation-time {
    font-size: 12px;
    color: #999;
}

.conversation-preview {
    margin: 0;
    font-size: 14px;
    color: #666;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.unread-badge {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    background: #f44336;
    color: white;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.empty-state i {
    font-size: 48px;
    color: #ccc;
    margin-bottom: 15px;
}

.empty-state p {
    color: #666;
    margin-bottom: 20px;
}

.btn-primary {
    background: #2196F3;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s;
}

.btn-primary:hover {
    background: #1976D2;
}

/* Quick Actions */
.quick-actions {
    margin-bottom: 30px;
}

.action-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.action-btn {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
}

.whatsapp-btn {
    border-color: #25D366;
}

.whatsapp-btn:hover {
    background: #25D366;
    color: white;
}

.messaging-btn {
    border-color: #2196F3;
}

.messaging-btn:hover {
    background: #2196F3;
    color: white;
}

.action-btn i {
    font-size: 32px;
    margin-bottom: 10px;
}

.whatsapp-btn i {
    color: #25D366;
}

.messaging-btn i {
    color: #2196F3;
}

.action-btn:hover i {
    color: white;
}

.action-btn span {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
}

.action-btn small {
    font-size: 12px;
    opacity: 0.7;
}
</style>
