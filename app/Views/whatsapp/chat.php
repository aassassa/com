<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat WhatsApp - CRM</title>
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
            border: none;
            background: #25D366;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            font-size: 16px;
        }
        
        .new-chat-btn:hover {
            background: #20bd5a;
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
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .conversation-item:hover {
            background: #f8f9fa;
        }
        
        .conversation-item.active {
            background: #e3f2fd;
            border-left: 3px solid #25D366;
        }
        
        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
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
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
        }
        
        .conversation-last-message {
            color: #666;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .conversation-meta {
            text-align: right;
            font-size: 12px;
            color: #999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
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
        }
        
        /* Right Side - Chat */
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f0f2f5;
        }
        
        .chat-header {
            padding: 20px;
            background: white;
            border-bottom: 1px solid #e1e1e1;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            flex-shrink: 0;
        }
        
        .chat-info {
            flex: 1;
        }
        
        .chat-info h3 {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 2px;
        }
        
        .chat-phone {
            color: #666;
            font-size: 14px;
            margin-bottom: 2px;
        }
        
        .chat-status {
            color: #25D366;
            font-size: 14px;
        }
        
        .chat-actions {
            display: flex;
            gap: 10px;
        }
        
        .chat-action-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: none;
            background: #f8f9fa;
            color: #666;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .chat-action-btn:hover {
            background: #e9ecef;
            color: #333;
        }
        
        /* Messages Area */
        .messages-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f0f2f5;
        }
        
        .message {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-end;
        }
        
        .message.outbound {
            justify-content: flex-end;
        }
        
        .message.inbound {
            justify-content: flex-start;
        }
        
        .message-bubble {
            max-width: 60%;
            padding: 12px 16px;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
            line-height: 1.4;
        }
        
        .message.outbound .message-bubble {
            background: #25D366;
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .message.inbound .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e1e1e1;
            border-bottom-left-radius: 4px;
        }
        
        .message-time {
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.7;
        }
        
        .message-status {
            font-size: 10px;
            margin-top: 3px;
            opacity: 0.8;
        }
        
        /* Message Input */
        .message-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #e1e1e1;
        }
        
        .input-container {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f8f9fa;
            border-radius: 25px;
            padding: 10px 20px;
        }
        
        .input-container input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 10px 0;
            font-size: 16px;
            outline: none;
            font-family: inherit;
        }
        
        .input-container input::placeholder {
            color: #999;
        }
        
        .send-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: #25D366;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .send-btn:hover {
            background: #20c997;
            transform: scale(1.05);
        }
        
        .send-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Scrollbar */
        .conversations-list::-webkit-scrollbar,
        .messages-area::-webkit-scrollbar {
            width: 6px;
        }
        
        .conversations-list::-webkit-scrollbar-track,
        .messages-area::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .conversations-list::-webkit-scrollbar-thumb,
        .messages-area::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .conversations-list::-webkit-scrollbar-thumb:hover,
        .messages-area::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .conversations-sidebar {
                width: 100%;
                display: none;
            }
            
            .conversations-sidebar.show {
                display: block;
            }
            
            .chat-main {
                width: 100%;
            }
        }
        
        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #25D366;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Typing indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 10px 20px;
            color: #666;
            font-size: 14px;
        }
        
        .typing-dots {
            display: flex;
            gap: 2px;
        }
        
        .typing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #999;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-dot:nth-child(1) { animation-delay: -0.32s; }
        .typing-dot:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }
        
        /* Modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal {
            background: white;
            border-radius: 12px;
            padding: 0;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #e1e1e1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            margin: 0;
            color: #333;
            font-size: 18px;
            font-weight: 600;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #666;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-close:hover {
            color: #333;
        }
        
        .modal-body {
            padding: 20px;
            max-height: 60vh;
            overflow-y: auto;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e1e1e1;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn-primary {
            background: #25D366;
            color: white;
        }
        
        .btn-primary:hover {
            background: #20c997;
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #333;
            border: 1px solid #e1e1e1;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e1e1e1;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #25D366;
        }
    </style>
</head>
<body>
    <div class="whatsapp-container">
        <!-- Left Sidebar - Conversations -->
        <div class="conversations-sidebar">
            <div class="conversations-header">
                <div class="header-top">
                    <h2>Conversations WhatsApp</h2>
                    <button class="new-chat-btn" onclick="openModal('newContactModal')" title="Nouveau contact">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div class="search-box">
                    <input type="text" placeholder="Rechercher par nom ou numéro..." id="searchConversations">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="conversations-list" id="conversationsList">
                <?php foreach ($conversations as $conv): ?>
                    <div class="conversation-item <?= $conv['id'] == $currentConversationId ? 'active' : '' ?>" 
                         data-conversation-id="<?= $conv['id'] ?>">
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
                            <div><?= $conv['last_activity'] ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Right Side - Chat -->
        <div class="chat-main">
            <?php if ($currentConversation): ?>
                <div class="chat-header">
                    <div class="chat-avatar">
                        <?= strtoupper(substr($currentConversation['contact_name'] ?: $currentConversation['contact_phone'], 0, 1)) ?>
                    </div>
                    <div class="chat-info">
                        <h3><?= htmlspecialchars($currentConversation['contact_name'] ?: 'Contact') ?></h3>
                        <div class="chat-phone"><?= htmlspecialchars($currentConversation['contact_phone']) ?></div>
                        <div class="chat-status">En ligne</div>
                    </div>
                    <div class="chat-actions">
                        <button class="chat-action-btn" title="Modifier le contact" onclick="editContact(<?= $currentConversation['contact_id'] ?>, '<?= htmlspecialchars($currentConversation['contact_name'] ?? '') ?>', '<?= htmlspecialchars($currentConversation['contact_phone'] ?? '') ?>', '<?= htmlspecialchars($currentConversation['contact_email'] ?? '') ?>')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="chat-action-btn" title="Appel vocal">
                            <i class="fas fa-phone"></i>
                        </button>
                        <button class="chat-action-btn" title="Appel vidéo">
                            <i class="fas fa-video"></i>
                        </button>
                        <button class="chat-action-btn" title="Plus d'options">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>
                
                <div class="messages-area" id="messagesArea">
                    <?php if (empty($messages)): ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-comments" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                            <p>Aucun message</p>
                            <p style="font-size: 14px; margin-top: 10px;">Commencez la conversation en envoyant un message</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="message <?= $message['direction'] ?>">
                                <div class="message-bubble">
                                    <div class="message-content">
                                        <?= nl2br(htmlspecialchars($message['content'])) ?>
                                    </div>
                                    <div class="message-time">
                                        <?= date('H:i', strtotime($message['created_at'])) ?>
                                    </div>
                                    <?php if ($message['direction'] === 'out'): ?>
                                        <div class="message-status">
                                            <?php if ($message['status'] === 'sent'): ?>✓<?php elseif ($message['status'] === 'delivered'): ?>✓✓<?php elseif ($message['status'] === 'read'): ?>✓✓<span style="color: #4fc3f7;">👁</span><?php else: ?>⏳<?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div class="message-input">
                    <form id="messageForm" class="input-container">
                        <input type="text" id="messageInput" placeholder="Tapez un message..." required>
                        <button type="submit" class="send-btn" id="sendBtn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="chat-main" style="display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center; color: #666;">
                        <i class="fas fa-comments" style="font-size: 64px; margin-bottom: 20px; color: #ccc;"></i>
                        <h3>Sélectionnez une conversation</h3>
                        <p>Choisissez une conversation dans la liste pour commencer à discuter</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal Modifier Contact -->
    <div class="modal-overlay" id="editContactModal">
        <div class="modal">
            <div class="modal-header">
                <h3>Modifier le contact</h3>
                <button class="modal-close" onclick="closeModal('editContactModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editContactForm">
                    <input type="hidden" id="editContactId">
                    <div class="form-group">
                        <label class="form-label" for="editContactName">Nom</label>
                        <input type="text" class="form-control" id="editContactName" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editContactPhone">Téléphone</label>
                        <input type="tel" class="form-control" id="editContactPhone" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editContactEmail">Email</label>
                        <input type="email" class="form-control" id="editContactEmail">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" onclick="deleteContact()">Supprimer</button>
                <button class="btn btn-secondary" onclick="closeModal('editContactModal')">Annuler</button>
                <button class="btn btn-primary" onclick="updateContact()">Enregistrer</button>
            </div>
        </div>
    </div>
    
    <!-- Modal Nouveau Contact -->
    <div class="modal-overlay" id="newContactModal">
        <div class="modal">
            <div class="modal-header">
                <h3>Nouveau contact</h3>
                <button class="modal-close" onclick="closeModal('newContactModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="newContactForm">
                    <div class="form-group">
                        <label class="form-label" for="newContactName">Nom</label>
                        <input type="text" class="form-control" id="newContactName" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="newContactPhone">Téléphone</label>
                        <input type="tel" class="form-control" id="newContactPhone" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="newContactEmail">Email</label>
                        <input type="email" class="form-control" id="newContactEmail">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal('newContactModal')">Annuler</button>
                <button class="btn btn-primary" onclick="createContact()">Créer</button>
            </div>
        </div>
    </div>
    
    <script>
        const currentConversationId = <?= $currentConversationId ?? 0 ?>;
        
        // Auto-scroll to bottom of messages
        function scrollToBottom() {
            const messagesArea = document.getElementById('messagesArea');
            if (messagesArea) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        }
        
        // Scroll to bottom on page load
        window.addEventListener('load', scrollToBottom);
        
        // Handle conversation selection
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.addEventListener('click', function() {
                const conversationId = this.dataset.conversationId;
                if (conversationId != currentConversationId) {
                    window.location.href = `/whatsapp/chat/${conversationId}`;
                }
            });
        });
        
        // Handle message sending
        const messageForm = document.getElementById('messageForm');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        
        if (messageForm) {
            messageForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const message = messageInput.value.trim();
                if (!message) return;
                
                // Disable send button and show loading
                sendBtn.disabled = true;
                sendBtn.innerHTML = '<div class="loading"></div>';
                
                try {
                    const formData = new FormData();
                    formData.append('conversation_id', currentConversationId);
                    formData.append('text', message);
                    
                    const response = await fetch('/whatsapp/send-message', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Clear input
                        messageInput.value = '';
                        
                        // Add message to chat
                        addMessageToChat(data.message);
                        
                        // Scroll to bottom
                        scrollToBottom();
                    } else {
                        alert('Erreur lors de l\'envoi du message: ' + (data.error || 'Erreur inconnue'));
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    alert('Erreur lors de l\'envoi du message');
                } finally {
                    // Re-enable send button
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
                }
            });
        }
        
        function addMessageToChat(message) {
            const messagesArea = document.getElementById('messagesArea');
            
            // Remove empty state if exists
            const emptyState = messagesArea.querySelector('div[style*="text-align: center"]');
            if (emptyState) {
                emptyState.remove();
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message outbound';
            messageDiv.innerHTML = `
                <div class="message-bubble">
                    <div class="message-content">
                        ${escapeHtml(message.content)}
                    </div>
                    <div class="message-time">
                        ${new Date(message.created_at).toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'})}
                    </div>
                    <div class="message-status">✓</div>
                </div>
            `;
            
            messagesArea.appendChild(messageDiv);
        }
        
        // Search conversations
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
        }
        
        async function performSearch(searchTerm) {
            try {
                const response = await fetch(`/whatsapp/search?q=${encodeURIComponent(searchTerm)}`);
                const data = await response.json();
                
                if (data.conversations) {
                    updateConversationsList(data.conversations);
                }
            } catch (error) {
                console.error('Erreur lors de la recherche:', error);
            }
        }
        
        function updateConversationsList(conversations) {
            const list = document.getElementById('conversationsList');
            
            if (conversations.length === 0) {
                list.innerHTML = `
                    <div style="padding: 40px 20px; text-align: center; color: #666;">
                        <i class="fas fa-search" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                        <p>Aucun résultat trouvé</p>
                    </div>
                `;
                return;
            }
            
            list.innerHTML = conversations.map(conv => `
                <div class="conversation-item ${conv.id == currentConversationId ? 'active' : ''}" data-conversation-id="${conv.id}">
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
                        <div>${conv.last_activity}</div>
                    </div>
                </div>
            `).join('');
            
            // Re-attach event listeners
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.addEventListener('click', function() {
                    const conversationId = this.dataset.conversationId;
                    if (conversationId != currentConversationId) {
                        window.location.href = `/whatsapp/chat/${conversationId}`;
                    }
                });
            });
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Focus on message input
        if (messageInput) {
            messageInput.focus();
        }
        
        // Auto-refresh conversations every 30 seconds
        setInterval(() => {
            if (!searchInput.value.trim()) {
                window.location.reload();
            }
        }, 30000);
        
        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Edit contact functionality
        function editContact(contactId, name, phone, email) {
            document.getElementById('editContactId').value = contactId;
            document.getElementById('editContactName').value = name || '';
            document.getElementById('editContactPhone').value = phone || '';
            document.getElementById('editContactEmail').value = email || '';
            openModal('editContactModal');
        }
        
        async function updateContact() {
            const contactId = document.getElementById('editContactId').value;
            const name = document.getElementById('editContactName').value;
            const phone = document.getElementById('editContactPhone').value;
            const email = document.getElementById('editContactEmail').value;
            
            if (!name || !phone) {
                alert('Le nom et le téléphone sont requis');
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
                
                const data = await response.json();
                
                if (data.success) {
                    closeModal('editContactModal');
                    alert('Contact mis à jour avec succès');
                    window.location.reload();
                } else {
                    alert('Erreur: ' + (data.error || 'Erreur inconnue'));
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la mise à jour du contact');
            }
        }
        
        async function deleteContact() {
            const contactId = document.getElementById('editContactId').value;
            
            if (!confirm('Êtes-vous sûr de vouloir supprimer ce contact ?')) {
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('contact_id', contactId);
                
                const response = await fetch('/whatsapp/delete-contact', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    closeModal('editContactModal');
                    alert('Contact supprimé avec succès');
                    window.location.href = '/whatsapp';
                } else {
                    alert('Erreur: ' + (data.error || 'Erreur inconnue'));
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression du contact');
            }
        }
        
        // Create contact functionality
        async function createContact() {
            const name = document.getElementById('newContactName').value;
            const phone = document.getElementById('newContactPhone').value;
            const email = document.getElementById('newContactEmail').value;
            
            if (!name || !phone) {
                alert('Le nom et le téléphone sont requis');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('name', name);
                formData.append('phone', phone);
                formData.append('email', email);
                
                const response = await fetch('/contacts/create', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    closeModal('newContactModal');
                    alert('Contact créé avec succès');
                    window.location.reload();
                } else {
                    alert('Erreur: ' + (data.error || 'Erreur inconnue'));
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la création du contact');
            }
        }
        
        // Close modal when clicking outside
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });
    </script>
</body>
</html>
