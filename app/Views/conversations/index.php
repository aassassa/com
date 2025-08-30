<div class="card">
    <h2>Tableau de bord des conversations</h2>
    
    <div class="conversation-stats">
        <div class="stat-item">
            <span class="stat-number"><?= count($conversations) ?></span>
            <span class="stat-label">Total</span>
        </div>
        <div class="stat-item active">
            <span class="stat-number"><?= count(array_filter($conversations, fn($c) => strtotime($c['updated_at']) > time() - 3600)) ?></span>
            <span class="stat-label">Actives (1h)</span>
        </div>
        <div class="stat-item urgent">
            <span class="stat-number"><?= count(array_filter($conversations, fn($c) => strtotime($c['updated_at']) > time() - 1800)) ?></span>
            <span class="stat-label">Urgentes (30min)</span>
        </div>
    </div>
    
    <div class="conversation-filters">
        <button class="filter-btn active" data-filter="all">Toutes</button>
        <button class="filter-btn" data-filter="active">Actives</button>
        <button class="filter-btn" data-filter="recent">Récentes</button>
    </div>
    
    <div class="conversations-list">
        <?php foreach ($conversations as $conv): ?>
            <?php 
            $isRecent = strtotime($conv['updated_at']) > time() - 1800;
            $isActive = strtotime($conv['updated_at']) > time() - 3600;
            $statusClass = $isRecent ? 'urgent' : ($isActive ? 'active' : 'normal');
            ?>
            <div class="conversation-item <?= $statusClass ?>" data-status="<?= $statusClass ?>">
                <div class="conversation-header">
                    <div class="contact-info">
                        <strong><?= htmlspecialchars($conv['contact_name']) ?></strong>
                        <span class="conversation-id">#<?= (int)$conv['id'] ?></span>
                    </div>
                    <div class="conversation-meta">
                        <span class="last-activity <?= $statusClass ?>">
                            <?php if ($isRecent): ?>🆕<?php elseif ($isActive): ?>🔄<?php else: ?>⏸️<?php endif; ?>
                            <?= timeAgo($conv['updated_at']) ?>
                        </span>
                    </div>
                </div>
                <div class="conversation-actions">
                    <a href="/conversations/show?id=<?= (int)$conv['id'] ?>" class="btn-primary">Ouvrir</a>
                    <?php if ($isRecent): ?>
                        <span class="urgent-badge">Nouveau</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <script>
        // Filtrage des conversations
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Retirer la classe active de tous les boutons
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                const conversations = document.querySelectorAll('.conversation-item');
                
                conversations.forEach(conv => {
                    if (filter === 'all') {
                        conv.style.display = 'block';
                    } else if (filter === 'active') {
                        conv.style.display = conv.classList.contains('active') || conv.classList.contains('urgent') ? 'block' : 'none';
                    } else if (filter === 'recent') {
                        conv.style.display = conv.classList.contains('urgent') ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
</div>

<?php
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'À l\'instant';
    if ($diff < 3600) return 'Il y a ' . floor($diff / 60) . ' min';
    if ($diff < 86400) return 'Il y a ' . floor($diff / 3600) . 'h';
    return 'Il y a ' . floor($diff / 86400) . 'j';
}
?>


