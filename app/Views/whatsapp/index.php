<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Web - CRM Agent</title>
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
            height: 100vh;
            overflow: hidden;
        }
        
        .whatsapp-container {
            display: flex;
            height: 100vh;
            background: white;
        }
        
        /* Left Sidebar - Conversations */
        .conversations-sidebar {
            width: 400px;
            background: white;
            border-right: 1px solid #e1e1e1;
            display: flex;
            flex-direction: column;
        }
        
        .conversations-header {
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #e1e1e1;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .conversations-header h2 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }
        
        .new-chat-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #25D366;
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.2s ease;
        }
        
        .new-chat-btn:hover {
            background: #20c997;
            transform: scale(1.05);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border: 1px solid #e1e1e1;
            border-radius: 20px;
            font-size: 14px;
            background: white;
            transition: border-color 0.3s ease;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #25D366;
        }
        
        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        
        .conversations-list {
            flex: 1;
            overflow-y: auto;
        }
        
        .conversation-item {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background-color 0.2s ease;
            position: relative;
        }
        
        .conversation-item:hover {
            background-color: #f8f9fa;
        }
        
        .conversation-item.active {
            background-color: #e3f2fd;
        }
        
        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 600;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .conversation-info {
            flex: 1;
            min-width: 0;
        }
        
        .conversation-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .conversation-phone {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }
        
        .conversation-last-message {
            font-size: 13px;
            color: #999;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .conversation-meta {
            text-align: right;
            margin-left: 10px;
        }
        
        .unread-badge {
            background: #25D366;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            margin: 0 auto 5px;
        }
        
        .last-activity {
            font-size: 11px;
            color: #999;
        }
        
        /* Right Side - Welcome */
        .welcome-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            text-align: center;
        }
        
        .welcome-icon {
            font-size: 80px;
            color: #25D366;
            margin-bottom: 20px;
        }
        
        .welcome-title {
            font-size: 32px;
            color: #333;
            margin-bottom: 15px;
            font-weight: 500;
        }
        
        .welcome-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
            max-width: 400px;
            line-height: 1.5;
        }
        
        .welcome-stats {
            display: flex;
            gap: 30px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: 600;
            color: #25D366;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        /* Modals */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay.show {
            display: flex !important;
        }
        
        .modal {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .modal-overlay.show .modal {
            transform: scale(1);
            opacity: 1;
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e1e1e1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
        }
        
        .modal-header h3 {
            margin: 0;
            color: #333;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }
        
        .modal-close:hover {
            background-color: #f0f0f0;
            color: #666;
        }
        
        .modal-body {
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e1e1e1;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            background: #f8f9fa;
        }
        
        /* Contact List */
        .contact-list {
            max-height: 300px;
            overflow-y: auto;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.2s ease;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        
        .contact-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .contact-item:last-child {
            border-bottom: none;
        }
        
        .contact-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .contact-info {
            flex: 1;
            min-width: 0;
        }
        
        .contact-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            font-size: 14px;
        }
        
        .contact-phone {
            color: #666;
            font-size: 13px;
        }
        
        /* Form styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.2s ease;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #25D366;
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
        }
        
        /* Button styles */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: #25D366;
            color: white;
        }
        
        .btn-primary:hover {
            background: #20c997;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        
        /* Loading */
        .loading {
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #25D366;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Empty states */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .conversations-sidebar {
                width: 100%;
            }
            
            .welcome-area {
                display: none;
            }
            
            .modal {
                width: 95%;
                margin: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="whatsapp-container">
        <!-- Left Sidebar - Conversations -->
        <div class="conversations-sidebar">
            <div class="conversations-header">
                <div class="header-top">
                    <h2>Conversations</h2>
                    <button class="new-chat-btn" id="newChatBtn" title="Nouvelle conversation">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="search-box">
                    <input type="text" id="searchConversations" placeholder="Rechercher des conversations...">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="conversations-list" id="conversationsList">
                <?php if (empty($conversations)): ?>
                    <div class="empty-state">
                        <i class="fas fa-comments"></i>
                        <p>Aucune conversation</p>
                        <p style="font-size: 14px; margin-top: 10px;">Les nouvelles conversations apparaîtront ici</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <div class="conversation-item" data-conversation-id="<?= $conv['id'] ?>">
                            <div class="conversation-avatar">
                                <?= $conv['avatar_letter'] ?>
                            </div>
                            <div class="conversation-info">
                                <div class="conversation-name"><?= htmlspecialchars($conv['display_name']) ?></div>
                                <div class="conversation-phone"><?= htmlspecialchars($conv['contact_phone']) ?></div>
                                <div class="conversation-last-message">
                                    <?= htmlspecialchars($conv['last_message'] ?? 'Aucun message') ?>
                                </div>
                            </div>
                            <div class="conversation-meta">
                                <?php if ($conv['unread_count'] > 0): ?>
                                    <div class="unread-badge"><?= $conv['unread_count'] ?></div>
                                <?php endif; ?>
                                <div class="last-activity"><?= $conv['last_activity'] ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Right Side - Welcome -->
        <div class="welcome-area">
            <div class="welcome-icon">
                <i class="fab fa-whatsapp"></i>
            </div>
            <h1 class="welcome-title">WhatsApp Web</h1>
            <p class="welcome-subtitle">
                Sélectionnez une conversation dans la liste pour commencer à discuter avec vos contacts
            </p>
            
            <div class="welcome-stats">
                <div class="stat-item">
                    <div class="stat-number"><?= count($conversations) ?></div>
                    <div class="stat-label">Conversations</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?= array_sum(array_column($conversations, 'unread_count')) ?></div>
                    <div class="stat-label">Messages non lus</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Nouvelle Conversation -->
    <div class="modal-overlay" id="newChatModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> Nouvelle conversation</h3>
                <button class="modal-close" onclick="closeModal('newChatModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="contact-list" id="contactList">
                    <div class="empty-state">
                        <div class="loading"></div>
                        <p>Chargement des contacts...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Modifier Contact -->
    <div class="modal-overlay" id="editContactModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Modifier le contact</h3>
                <button class="modal-close" onclick="closeModal('editContactModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editContactForm">
                    <input type="hidden" id="editContactId">
                    <div class="form-group">
                        <label class="form-label" for="editContactName">Nom *</label>
                        <input type="text" class="form-control" id="editContactName" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editContactPhone">Téléphone *</label>
                        <input type="tel" class="form-control" id="editContactPhone" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editContactEmail">Email</label>
                        <input type="email" class="form-control" id="editContactEmail">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" onclick="deleteContact()">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
                <button class="btn btn-secondary" onclick="closeModal('editContactModal')">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button class="btn btn-primary" onclick="updateContact()">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Debug mode
        const DEBUG = true;
        
        function debugLog(message, data = null) {
            if (DEBUG) {
                console.log(`[WhatsApp Debug] ${message}`, data);
            }
        }
        
        // Utility functions
        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function showNotification(message, type = 'info') {
            debugLog(`Affichage notification: ${message} (${type})`);
            
            // Simple notification system
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 1001;
                animation: slideIn 0.3s ease;
                background: ${type === 'success' ? '#25D366' : type === 'error' ? '#dc3545' : '#667eea'};
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Modal functions
        function openModal(modalId) {
            debugLog(`Ouverture du modal: ${modalId}`);
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'flex';
                // Ajouter la classe show pour l'animation
                setTimeout(() => {
                    modal.classList.add('show');
                }, 10);
                document.body.style.overflow = 'hidden';
                debugLog(`Modal ${modalId} ouvert avec succès`);
            } else {
                console.error(`Modal ${modalId} non trouvé`);
            }
        }
        
        function closeModal(modalId) {
            debugLog(`Fermeture du modal: ${modalId}`);
            const modal = document.getElementById(modalId);
            if (modal) {
                // Retirer la classe show pour l'animation
                modal.classList.remove('show');
                // Attendre la fin de l'animation avant de cacher
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }, 300);
                debugLog(`Modal ${modalId} fermé avec succès`);
            } else {
                console.error(`Modal ${modalId} non trouvé`);
            }
        }
        
        // New chat functionality
        function initNewChatButton() {
            debugLog('Initialisation du bouton nouvelle conversation');
            const newChatBtn = document.getElementById('newChatBtn');
            
            if (newChatBtn) {
                debugLog('Bouton + trouvé, ajout de l\'event listener');
                
                // Supprimer les event listeners existants
                newChatBtn.replaceWith(newChatBtn.cloneNode(true));
                const newBtn = document.getElementById('newChatBtn');
                
                newBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    debugLog('Bouton + cliqué');
                    
                    try {
                        openModal('newChatModal');
                        loadContacts();
                    } catch (error) {
                        console.error('Erreur lors de l\'ouverture du modal:', error);
                        showNotification('❌ Erreur lors de l\'ouverture du modal', 'error');
                    }
                });
                
                debugLog('Event listener ajouté au bouton +');
            } else {
                console.error('❌ Bouton + non trouvé dans le DOM');
            }
        }
        
        // Load contacts for new chat
        async function loadContacts() {
            try {
                debugLog('Chargement des contacts...');
                showNotification('📱 Chargement des contacts...', 'info');
                
                const response = await fetch('/whatsapp/contacts');
                debugLog('Réponse reçue:', response);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                debugLog('Données des contacts reçues:', data);
                
                if (data.contacts) {
                    displayContacts(data.contacts);
                    showNotification(`✅ ${data.contacts.length} contacts chargés`, 'success');
                } else {
                    throw new Error('Format de réponse invalide');
                }
            } catch (error) {
                console.error('Erreur lors du chargement des contacts:', error);
                showNotification(`❌ Erreur: ${error.message}`, 'error');
                
                document.getElementById('contactList').innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Erreur lors du chargement des contacts</p>
                        <p style="font-size: 12px; color: #666; margin-top: 10px;">${error.message}</p>
                        <button class="btn btn-primary" onclick="loadContacts()">Réessayer</button>
                    </div>
                `;
            }
        }
        
        function displayContacts(contacts) {
            debugLog(`Affichage de ${contacts.length} contacts`);
            
            // Trouver l'élément contactList
            const contactList = document.getElementById('contactList');
            debugLog('Recherche de l\'élément contactList:', contactList);
            
            if (!contactList) {
                console.error('❌ Element contactList non trouvé dans le DOM');
                showNotification('❌ Erreur: Élément contactList non trouvé', 'error');
                return;
            }
            
            debugLog('✅ Element contactList trouvé, mise à jour du contenu');
            
            if (contacts.length === 0) {
                contactList.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>Aucun contact disponible</p>
                        <p style="font-size: 14px; margin-top: 10px;">Créez d'abord des contacts dans l'interface d'administration</p>
                    </div>
                `;
                return;
            }
            
            // Créer le HTML pour chaque contact avec un style amélioré
            const contactsHTML = contacts.map(contact => {
                const name = contact.name || 'Sans nom';
                const phone = contact.phone || 'Pas de téléphone';
                const avatarLetter = name.charAt(0).toUpperCase();
                
                debugLog(`Génération HTML pour le contact: ${name} (${phone})`);
                
                return `
                    <div class="contact-item" data-contact-id="${contact.id}" style="cursor: pointer;">
                        <div class="contact-avatar">
                            ${avatarLetter}
                        </div>
                        <div class="contact-info">
                            <div class="contact-name">${escapeHtml(name)}</div>
                            <div class="contact-phone">${escapeHtml(phone)}</div>
                        </div>
                        <div style="margin-left: auto; color: #25D366;">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                `;
            }).join('');
            
            debugLog('HTML des contacts généré:', contactsHTML);
            
            // Mettre à jour le contenu
            contactList.innerHTML = contactsHTML;
            debugLog('✅ Contenu HTML mis à jour dans contactList');
            
            // Use event delegation for contact items
            contactList.addEventListener('click', function(e) {
                const contactItem = e.target.closest('.contact-item');
                if (!contactItem) return;
                
                const contactId = contactItem.dataset.contactId;
                const contactName = contactItem.querySelector('.contact-name')?.textContent || 'Contact';
                const contactPhone = contactItem.querySelector('.contact-phone')?.textContent || '';
                
                debugLog(`Contact cliqué: ${contactName} (ID: ${contactId})`);
                
                // Start a new conversation with this contact
                startConversation(contactId);
            });
        }
        
        // Start conversation with contact
        async function startConversation(contactId) {
            try {
                debugLog(`Démarrage de conversation avec le contact ${contactId}`);
                
                // Afficher un message de chargement
                const contactList = document.getElementById('contactList');
                contactList.innerHTML = `
                    <div class="empty-state">
                        <div class="loading"></div>
                        <p>Création de la conversation...</p>
                    </div>
                `;
                
                const formData = new FormData();
                formData.append('contact_id', contactId);
                
                const response = await fetch('/whatsapp/create-conversation', {
                    method: 'POST',
                    body: formData
                });
                
                debugLog('Réponse create-conversation reçue:', response);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                debugLog('Données de création de conversation:', data);
                
                if (data.success) {
                    closeModal('newChatModal');
                    showNotification('✅ Conversation créée avec succès !', 'success');
                    
                    // Rediriger vers la conversation
                    setTimeout(() => {
                        window.location.href = `/whatsapp/chat/${data.conversation_id}`;
                    }, 1000);
                } else {
                    throw new Error(data.error || 'Erreur inconnue');
                }
            } catch (error) {
                console.error('Erreur lors de la création de conversation:', error);
                showNotification(`❌ Erreur: ${error.message}`, 'error');
                // Recharger la liste des contacts en cas d'erreur
                loadContacts();
            }
        }
        
        // Edit contact functionality
        function editContact(contactId, name, phone, email) {
            debugLog(`Édition du contact ${contactId}: ${name} (${phone})`);
            
            document.getElementById('editContactId').value = contactId;
            document.getElementById('editContactName').value = name || '';
            document.getElementById('editContactPhone').value = phone || '';
            document.getElementById('editContactEmail').value = email || '';
            openModal('editContactModal');
        }
        
        async function updateContact() {
            const contactId = document.getElementById('editContactId').value;
            const name = document.getElementById('editContactName').value.trim();
            const phone = document.getElementById('editContactPhone').value.trim();
            const email = document.getElementById('editContactEmail').value.trim();
            
            debugLog(`Mise à jour du contact ${contactId}: ${name} (${phone})`);
            
            if (!name || !phone) {
                showNotification('❌ Le nom et le téléphone sont requis', 'error');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('contact_id', contactId);
                formData.append('name', name);
                formData.append('phone', phone);
                formData.append('email', email);
                
                const response = await fetch('/whatsapp/update-contact', {
                    method: 'POST',
                    body: formData
                });
                
                debugLog('Réponse update-contact reçue:', response);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                debugLog('Données de mise à jour:', data);
                
                if (data.success) {
                    closeModal('editContactModal');
                    showNotification('✅ Contact mis à jour avec succès', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    throw new Error(data.error || 'Erreur inconnue');
                }
            } catch (error) {
                console.error('Erreur lors de la mise à jour:', error);
                showNotification(`❌ Erreur: ${error.message}`, 'error');
            }
        }
        
        async function deleteContact() {
            const contactId = document.getElementById('editContactId').value;
            
            debugLog(`Suppression du contact ${contactId}`);
            
            if (!confirm('Êtes-vous sûr de vouloir supprimer ce contact ? Cette action est irréversible.')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('contact_id', contactId);
                
                const response = await fetch('/whatsapp/delete-contact', {
                    method: 'POST',
                    body: formData
                });
                
                debugLog('Réponse delete-contact reçue:', response);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                debugLog('Données de suppression:', data);
                
                if (data.success) {
                    closeModal('editContactModal');
                    showNotification('✅ Contact supprimé avec succès', 'success');
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    throw new Error(data.error || 'Erreur inconnue');
                }
            } catch (error) {
                console.error('Erreur lors de la suppression:', error);
                showNotification(`❌ Erreur: ${error.message}`, 'error');
            }
        }
        
        // Handle conversation selection
        function initConversationListeners() {
            debugLog('Initialisation des listeners de conversation');
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.addEventListener('click', function() {
                    const conversationId = this.dataset.conversationId;
                    debugLog(`Clic sur la conversation ${conversationId}`);
                    window.location.href = `/whatsapp/chat/${conversationId}`;
                });
            });
        }
        
        // Search conversations
        function initSearch() {
            debugLog('Initialisation de la recherche');
            const searchInput = document.getElementById('searchConversations');
            let searchTimeout;
            
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const searchTerm = this.value.trim();
                    
                    if (searchTerm.length === 0) {
                        // Show all conversations
                        document.querySelectorAll('.conversation-item').forEach(item => {
                            item.style.display = 'flex';
                        });
                        return;
                    }
                    
                    // Debounce search
                    searchTimeout = setTimeout(() => {
                        performSearch(searchTerm);
                    }, 300);
                });
                debugLog('Event listener de recherche ajouté');
            } else {
                console.error('Barre de recherche non trouvée');
            }
        }
        
        async function performSearch(searchTerm) {
            try {
                debugLog(`Recherche: ${searchTerm}`);
                const response = await fetch(`/whatsapp/search?q=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();
                
                if (data.conversations) {
                    updateConversationsList(data.conversations);
                }
            } catch (error) {
                console.error('Erreur lors de la recherche:', error);
                showNotification('❌ Erreur lors de la recherche', 'error');
            }
        }
        
        function updateConversationsList(conversations) {
            debugLog(`Mise à jour de la liste avec ${conversations.length} conversations`);
            const list = document.getElementById('conversationsList');
            
            if (conversations.length === 0) {
                list.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <p>Aucun résultat trouvé</p>
                    </div>
                `;
                return;
            }
            
            list.innerHTML = conversations.map(conv => `
                <div class="conversation-item" data-conversation-id="${conv.id}">
                    <div class="conversation-avatar">
                        ${conv.avatar_letter}
                    </div>
                    <div class="conversation-info">
                        <div class="conversation-name">${escapeHtml(conv.display_name)}</div>
                        <div class="conversation-phone">${escapeHtml(conv.contact_phone)}</div>
                        <div class="conversation-last-message">
                            ${escapeHtml(conv.last_message || 'Aucun message')}
                        </div>
                    </div>
                    <div class="conversation-meta">
                        ${conv.unread_count > 0 ? `<div class="unread-badge">${conv.unread_count}</div>` : ''}
                        <div class="last-activity">${conv.last_activity}</div>
                    </div>
                </div>
            `).join('');
            
            // Re-attach event listeners
            initConversationListeners();
        }
        
        // Close modal when clicking outside
        function initModalOverlays() {
            debugLog('Initialisation des overlays de modal');
            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.addEventListener('click', function(e) {
                    if (e.target === this) {
                        const modalId = this.id;
                        debugLog(`Clic en dehors du modal ${modalId}, fermeture`);
                        closeModal(modalId);
                    }
                });
            });
        }
        
        // Auto-refresh conversations every 30 seconds
        function initAutoRefresh() {
            debugLog('Initialisation de l\'auto-refresh');
            setInterval(() => {
                const searchInput = document.getElementById('searchConversations');
                if (!searchInput || !searchInput.value.trim()) {
                    debugLog('Auto-refresh des conversations');
                    window.location.reload();
                }
            }, 30000);
        }
        
        // Initialize everything when DOM is ready
        function init() {
            debugLog('🚀 Initialisation de l\'interface WhatsApp...');
            
            try {
                // Initialize all components
                initNewChatButton();
                initConversationListeners();
                initSearch();
                initModalOverlays();
                initAutoRefresh();
                
                debugLog('✅ Interface WhatsApp initialisée avec succès');
                showNotification('🚀 Interface WhatsApp chargée', 'success');
                
            } catch (error) {
                console.error('❌ Erreur lors de l\'initialisation:', error);
                showNotification('❌ Erreur lors de l\'initialisation', 'error');
            }
        }
        
        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            debugLog('DOM en cours de chargement, attente de DOMContentLoaded');
            document.addEventListener('DOMContentLoaded', init);
        } else {
            debugLog('DOM déjà chargé, initialisation immédiate');
            init();
        }
        
        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
        
        // Test des boutons au chargement
        window.addEventListener('load', function() {
            debugLog('Page complètement chargée, test des boutons');
            
            // Test du bouton +
            const newChatBtn = document.getElementById('newChatBtn');
            if (newChatBtn) {
                debugLog('✅ Bouton + trouvé et prêt');
            } else {
                console.error('❌ Bouton + non trouvé après chargement complet');
            }
            
            // Test des modals
            const newChatModal = document.getElementById('newChatModal');
            if (newChatModal) {
                debugLog('✅ Modal nouvelle conversation trouvé');
            } else {
                console.error('❌ Modal nouvelle conversation non trouvé');
            }
            
            // Test de l'affichage des modals
            setTimeout(() => {
                testModalDisplay();
            }, 1000);
            
            // Ajouter un bouton de test temporaire
            addTestButton();
        });
        
        // Ajouter un bouton de test temporaire
        function addTestButton() {
            const header = document.querySelector('.conversations-header');
            if (header) {
                const testBtn = document.createElement('button');
                testBtn.innerHTML = '🧪 Test Contacts';
                testBtn.style.cssText = `
                    background: #ff6b6b;
                    color: white;
                    border: none;
                    padding: 8px 16px;
                    border-radius: 6px;
                    margin-left: 10px;
                    cursor: pointer;
                    font-size: 12px;
                `;
                testBtn.onclick = function() {
                    debugLog('🧪 Bouton de test cliqué');
                    testContactsDisplay();
                };
                header.appendChild(testBtn);
                debugLog('✅ Bouton de test ajouté');
            }
        }
        
        // Fonction de test des contacts
        function testContactsDisplay() {
            debugLog('🧪 Test d\'affichage des contacts');
            
            // Test 1: Vérifier que l'élément contactList existe
            const contactList = document.getElementById('contactList');
            if (contactList) {
                debugLog('✅ Element contactList trouvé:', contactList);
                debugLog('Contenu actuel:', contactList.innerHTML);
            } else {
                console.error('❌ Element contactList non trouvé');
                return;
            }
            
            // Test 2: Vérifier que le modal est ouvert
            const modal = document.getElementById('newChatModal');
            if (modal) {
                const isVisible = modal.style.display === 'flex' || 
                                getComputedStyle(modal).display === 'flex';
                debugLog('Modal visible:', isVisible);
                
                if (!isVisible) {
                    debugLog('Ouverture du modal pour le test');
                    openModal('newChatModal');
                }
            }
            
            // Test 3: Créer des contacts de test
            const testContacts = [
                { id: 999, name: 'Contact Test 1', phone: '+33123456789' },
                { id: 998, name: 'Contact Test 2', phone: '+33987654321' }
            ];
            
            debugLog('Test avec des contacts fictifs:', testContacts);
            displayContacts(testContacts);
            
            // Test 4: Vérifier le résultat
            setTimeout(() => {
                const finalContent = contactList.innerHTML;
                debugLog('Contenu final après test:', finalContent);
                
                if (finalContent.includes('Contact Test 1')) {
                    debugLog('✅ Test réussi: contacts affichés');
                    showNotification('✅ Test des contacts réussi !', 'success');
                } else {
                    debugLog('❌ Test échoué: contacts non affichés');
                    showNotification('❌ Test des contacts échoué', 'error');
                }
            }, 100);
        }
        
        // Fonction de test des modals
        function testModalDisplay() {
            debugLog('🧪 Test d\'affichage des modals');
            
            // Test du modal nouvelle conversation
            const newChatModal = document.getElementById('newChatModal');
            if (newChatModal) {
                // Vérifier que le modal est caché par défaut
                const isHidden = newChatModal.style.display === 'none' || 
                               newChatModal.style.display === '' || 
                               getComputedStyle(newChatModal).display === 'none';
                
                if (isHidden) {
                    debugLog('✅ Modal nouvelle conversation correctement caché par défaut');
                } else {
                    console.warn('⚠️ Modal nouvelle conversation visible par défaut');
                }
                
                // Vérifier la structure du modal
                const modalBody = newChatModal.querySelector('.modal-body');
                const contactList = newChatModal.querySelector('#contactList');
                
                if (modalBody && contactList) {
                    debugLog('✅ Structure du modal correcte');
                    debugLog('Modal body trouvé:', modalBody);
                    debugLog('Contact list trouvé:', contactList);
                    
                    // Vérifier le contenu initial
                    debugLog('Contenu initial de contactList:', contactList.innerHTML);
                } else {
                    console.error('❌ Structure du modal incorrecte');
                    if (!modalBody) console.error('Modal body manquant');
                    if (!contactList) console.error('Contact list manquant');
                }
            }
            
            // Test du modal modifier contact
            const editContactModal = document.getElementById('editContactModal');
            if (editContactModal) {
                debugLog('✅ Modal modifier contact trouvé');
            } else {
                console.error('❌ Modal modifier contact non trouvé');
            }
            
            // Test de tous les éléments critiques
            const criticalElements = [
                'newChatBtn',
                'newChatModal',
                'contactList',
                'editContactModal'
            ];
            
            debugLog('🔍 Vérification de tous les éléments critiques:');
            criticalElements.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    debugLog(`   ✅ ${id}: trouvé (${element.tagName})`);
                } else {
                    console.error(`   ❌ ${id}: manquant`);
                }
            });
        }
        
        // Gestion globale des erreurs de promesse
        window.addEventListener('unhandledrejection', function(event) {
            console.error('❌ Erreur de promesse non gérée:', event.reason);
            debugLog('Erreur de promesse capturée:', event.reason);
            
            // Empêcher l'erreur de s'afficher dans la console
            event.preventDefault();
            
            // Afficher une notification d'erreur
            showNotification('❌ Une erreur est survenue, vérifiez la console', 'error');
        });
    </script>
</body>
</html>
