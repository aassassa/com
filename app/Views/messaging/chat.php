<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie - CRM WhatsApp</title>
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
        
        .chat-container {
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
        
        .conversations-header h2 {
            color: #333;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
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
        }
        
        .conversation-info {
            flex: 1;
        }
        
        .conversation-name {
            font-weight: 600;
            color: #333;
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
        }
        
        .chat-info h3 {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 2px;
        }
        
        .chat-status {
            color: #25D366;
            font-size: 14px;
        }
        
        .chat-actions {
            margin-left: auto;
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
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Left Sidebar - Conversations -->
        <div class="conversations-sidebar">
            <div class="conversations-header">
                <h2>Conversations</h2>
                <div class="search-box">
                    <input type="text" placeholder="Rechercher une conversation..." id="searchConversations">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="conversations-list" id="conversationsList">
                <?php foreach ($conversations as $conv): ?>
                    <div class="conversation-item <?= $conv['id'] == $currentConversationId ? 'active' : '' ?>" 
                         data-conversation-id="<?= $conv['id'] ?>">
                        <div class="conversation-avatar">
                            <?= strtoupper(substr($conv['contact_name'], 0, 1)) ?>
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name"><?= htmlspecialchars($conv['contact_name']) ?></div>
                            <div class="conversation-last-message">
                                <?= htmlspecialchars($conv['last_message'] ?? 'Aucun message') ?>
                            </div>
                        </div>
                        <div class="conversation-meta">
                            <div><?= $conv['unread_count'] > 0 ? '🆕' : '' ?></div>
                            <div><?= $conv['last_activity'] ?? '' ?></div>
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
                        <?= strtoupper(substr($currentConversation['contact_name'], 0, 1)) ?>
                    </div>
                    <div class="chat-info">
                        <h3><?= htmlspecialchars($currentConversation['contact_name']) ?></h3>
                        <div class="chat-status">En ligne</div>
                    </div>
                    <div class="chat-actions">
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
                    <?php foreach ($messages as $message): ?>
                        <div class="message <?= $message['direction'] ?>">
                            <div class="message-bubble">
                                <div class="message-content">
                                    <?= nl2br(htmlspecialchars($message['text'])) ?>
                                </div>
                                <div class="message-time">
                                    <?= date('H:i', strtotime($message['created_at'])) ?>
                                </div>
                                <?php if ($message['direction'] === 'outbound'): ?>
                                    <div class="message-status">
                                        <?php if ($message['status'] === 'sent'): ?>✓<?php elseif ($message['status'] === 'delivered'): ?>✓✓<?php elseif ($message['status'] === 'read'): ?>✓✓<span style="color: #4fc3f7;">👁</span><?php else: ?>⏳<?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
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
    
    <script>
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
                window.location.href = `/messaging/chat/${conversationId}`;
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
                
                // Disable send button
                sendBtn.disabled = true;
                
                try {
                    const response = await fetch('/messages/send', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `conversation_id=${<?= $currentConversationId ?? 0 ?>}&text=${encodeURIComponent(message)}`
                    });
                    
                    if (response.ok) {
                        // Clear input
                        messageInput.value = '';
                        
                        // Reload page to show new message
                        window.location.reload();
                    } else {
                        alert('Erreur lors de l\'envoi du message');
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    alert('Erreur lors de l\'envoi du message');
                } finally {
                    sendBtn.disabled = false;
                }
            });
        }
        
        // Search conversations
        const searchInput = document.getElementById('searchConversations');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const conversationItems = document.querySelectorAll('.conversation-item');
                
                conversationItems.forEach(item => {
                    const contactName = item.querySelector('.conversation-name').textContent.toLowerCase();
                    if (contactName.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
        
        // Focus on message input
        if (messageInput) {
            messageInput.focus();
        }
    </script>
</body>
</html>
