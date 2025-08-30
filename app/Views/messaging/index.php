<div class="messaging-container">
    <div class="messaging-sidebar">
        <div class="position-sticky pt-3">
            <div class="d-flex align-items-center mb-3 px-3">
                <i class="fas fa-comments text-success me-2"></i>
                <h6 class="mb-0">Messagerie</h6>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/messaging">
                        <i class="fas fa-comments"></i> Conversations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/messaging/add-contact">
                        <i class="fas fa-user-plus"></i> Nouveau Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/contacts">
                        <i class="fas fa-address-book"></i> Contacts
                    </a>
                </li>
            </ul>
            
            <hr class="my-3">
            
            <div class="px-3">
                <h6 class="text-muted text-uppercase small mb-2">Filtres</h6>
                <div class="d-grid gap-2">
                    <button class="btn btn-sm btn-outline-success" onclick="filterConversations('all')">
                        <i class="fas fa-list me-1"></i>Toutes
                    </button>
                    <button class="btn btn-sm btn-outline-warning" onclick="filterConversations('active')">
                        <i class="fas fa-clock me-1"></i>En cours
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="filterConversations('urgent')">
                        <i class="fas fa-exclamation-triangle me-1"></i>Urgentes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="messaging-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">
                        <i class="fas fa-comments text-success me-2"></i>
                        Conversations WhatsApp
                    </h1>
                    <p class="text-muted">Gérez vos conversations avec les clients</p>
                </div>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="/messaging/add-contact" class="btn btn-success me-2">
                        <i class="fas fa-user-plus me-1"></i>Nouveau Contact
                    </a>
                    <button class="btn btn-outline-secondary" onclick="refreshConversations()">
                        <i class="fas fa-sync-alt me-1"></i>Actualiser
                    </button>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php
                    $message = match($_GET['success']) {
                        'contact_added' => 'Contact ajouté avec succès !',
                        default => 'Opération réussie !'
                    };
                    echo $message;
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php
                    $message = match($_GET['error']) {
                        'conversation_not_found' => 'Conversation non trouvée.',
                        default => 'Une erreur est survenue.'
                    };
                    echo $message;
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistiques rapides -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body text-center">
                            <div class="stats-number"><?= count($conversations) ?></div>
                            <div class="stats-label">Conversations</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                        <div class="card-body text-center">
                            <div class="stats-number"><?= array_reduce($conversations, function($carry, $conv) { return $carry + ($conv['message_count'] ?? 0); }, 0) ?></div>
                            <div class="stats-label">Messages</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                        <div class="card-body text-center">
                            <div class="stats-number"><?= array_reduce($conversations, function($carry, $conv) { return $carry + (strtotime($conv['last_message_time'] ?? '') > strtotime('-1 hour') ? 1 : 0); }, 0) ?></div>
                            <div class="stats-label">Actives (1h)</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                        <div class="card-body text-center">
                            <div class="stats-number"><?= array_reduce($conversations, function($carry, $conv) { return $carry + (strtotime($conv['last_message_time'] ?? '') > strtotime('-24 hours') ? 1 : 0); }, 0) ?></div>
                            <div class="stats-label">Aujourd'hui</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recherche -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchConversations" 
                               placeholder="Rechercher une conversation...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <select class="form-select" id="sortConversations">
                            <option value="recent">Plus récentes</option>
                            <option value="oldest">Plus anciennes</option>
                            <option value="active">Plus actives</option>
                            <option value="name">Par nom</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Liste des conversations -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-list me-2"></i>
                                Conversations (<?= count($conversations) ?>)
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if (empty($conversations)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Aucune conversation</h5>
                                    <p class="text-muted">Commencez par ajouter un contact ou attendre de nouveaux messages</p>
                                    <a href="/messaging/add-contact" class="btn btn-success">
                                        <i class="fas fa-user-plus me-1"></i>Ajouter un contact
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="conversations-list">
                                    <?php foreach ($conversations as $conversation): ?>
                                        <div class="conversation-item" data-conversation-id="<?= $conversation['id'] ?>"
                                             data-contact-name="<?= htmlspecialchars($conversation['contact_name'] ?? 'Sans nom') ?>"
                                             data-last-activity="<?= $conversation['last_message_time'] ?? '' ?>"
                                             data-message-count="<?= $conversation['message_count'] ?? 0 ?>">
                                            <div class="d-flex align-items-center">
                                                <div class="contact-avatar me-3">
                                                    <?= strtoupper(substr($conversation['contact_name'] ?? 'C', 0, 1)) ?>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="mb-1 fw-bold">
                                                                <?= htmlspecialchars($conversation['contact_name'] ?? 'Sans nom') ?>
                                                            </h6>
                                                            <p class="mb-1 text-muted small">
                                                                <?= htmlspecialchars($conversation['contact_phone'] ?? 'Téléphone inconnu') ?>
                                                            </p>
                                                        </div>
                                                        <div class="text-end">
                                                            <small class="text-muted d-block">
                                                                <?= $conversation['last_message_time'] ? date('d/m H:i', strtotime($conversation['last_message_time'])) : 'Jamais' ?>
                                                            </small>
                                                            <?php if (($conversation['message_count'] ?? 0) > 0): ?>
                                                                <span class="badge bg-success rounded-pill">
                                                                    <?= $conversation['message_count'] ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                                        <span class="badge bg-<?= $conversation['status'] === 'active' ? 'success' : 'secondary' ?>">
                                                            <?= ucfirst($conversation['status'] ?? 'inactive') ?>
                                                        </span>
                                                        <a href="/messaging/show/<?= $conversation['id'] ?>" 
                                                           class="btn btn-sm btn-outline-success">
                                                            <i class="fas fa-comment me-1"></i>Ouvrir
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>

<script>
// Recherche en temps réel
document.getElementById('searchConversations').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const conversations = document.querySelectorAll('.conversation-item');
    
    conversations.forEach(conv => {
        const contactName = conv.dataset.contactName.toLowerCase();
        const phone = conv.querySelector('.text-muted.small').textContent.toLowerCase();
        
        if (contactName.includes(searchTerm) || phone.includes(searchTerm)) {
            conv.style.display = 'block';
        } else {
            conv.style.display = 'none';
        }
    });
});

// Tri des conversations
document.getElementById('sortConversations').addEventListener('change', function(e) {
    const sortBy = e.target.value;
    const conversationsList = document.querySelector('.conversations-list');
    const conversations = Array.from(conversationsList.children);
    
    conversations.sort((a, b) => {
        switch(sortBy) {
            case 'recent':
                return new Date(b.dataset.lastActivity) - new Date(a.dataset.lastActivity);
            case 'oldest':
                return new Date(a.dataset.lastActivity) - new Date(b.dataset.lastActivity);
            case 'active':
                return parseInt(b.dataset.messageCount) - parseInt(a.dataset.messageCount);
            case 'name':
                return a.dataset.contactName.localeCompare(b.dataset.contactName);
            default:
                return 0;
        }
    });
    
    conversations.forEach(conv => conversationsList.appendChild(conv));
});

// Filtrage des conversations
function filterConversations(filter) {
    const conversations = document.querySelectorAll('.conversation-item');
    
    conversations.forEach(conv => {
        const status = conv.querySelector('.badge').textContent.toLowerCase();
        const messageCount = parseInt(conv.dataset.messageCount);
        const lastActivity = conv.dataset.lastActivity;
        
        let show = true;
        
        switch(filter) {
            case 'active':
                show = status === 'active' || (lastActivity && new Date(lastActivity) > new Date(Date.now() - 24*60*60*1000));
                break;
            case 'urgent':
                show = messageCount > 5 || (lastActivity && new Date(lastActivity) > new Date(Date.now() - 2*60*60*1000));
                break;
            case 'all':
            default:
                show = true;
                break;
        }
        
        conv.style.display = show ? 'block' : 'none';
    });
}

// Actualisation des conversations
function refreshConversations() {
    location.reload();
}

// Auto-refresh toutes les 30 secondes
setInterval(() => {
    // Vérifier s'il y a de nouvelles conversations
    fetch('/messaging')
        .then(response => response.text())
        .then(html => {
            // Mettre à jour seulement si nécessaire
            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, 'text/html');
            const newCount = newDoc.querySelectorAll('.conversation-item').length;
            const currentCount = document.querySelectorAll('.conversation-item').length;
            
            if (newCount !== currentCount) {
                refreshConversations();
            }
        })
        .catch(error => console.log('Erreur lors de la vérification:', error));
}, 30000);
</script>
