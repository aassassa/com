<div class="card">
    <h2>Conversation #<?= (int)$conversation['id'] ?></h2>
    <div class="muted">Créée le: <?= htmlspecialchars($conversation['created_at']) ?></div>
    <div class="muted">Maj: <?= htmlspecialchars($conversation['updated_at']) ?></div>
    <h3>Conversation</h3>
    <div class="chat-container">
        <div class="chat-messages" id="chatMessages">
            <?php foreach ($messages as $m): ?>
                <div class="message-bubble <?= $m['direction'] === 'outbound' ? 'outbound' : 'inbound' ?>">
                    <div class="message-content">
                        <?= nl2br(htmlspecialchars($m['text'])) ?>
                    </div>
                    <div class="message-meta">
                        <span class="message-time"><?= date('H:i', strtotime($m['created_at'])) ?></span>
                        <?php if ($m['direction'] === 'outbound'): ?>
                            <span class="message-status status-<?= $m['status'] ?>">
                                <?php if ($m['status'] === 'sent'): ?>✓<?php elseif ($m['status'] === 'delivered'): ?>✓✓<?php elseif ($m['status'] === 'read'): ?>✓✓<span class="read-indicator">👁</span><?php else: ?>⏳<?php endif; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <h3>Réponses rapides</h3>
    <div class="templates">
        <?php foreach (\App\Automation\Templates::list() as $key => $template): ?>
            <button class="template-btn" data-template="<?= htmlspecialchars($template) ?>"><?= htmlspecialchars($key) ?></button>
        <?php endforeach; ?>
    </div>
    
    <h3>Envoyer un message WhatsApp</h3>
    <form method="post" action="/messages/send">
        <input type="hidden" name="conversation_id" value="<?= (int)$conversation['id'] ?>">
        <textarea name="text" id="messageText" rows="3" placeholder="Votre message" required></textarea>
        <br><br>
        <button type="submit">Envoyer</button>
        <a href="/conversations"><button type="button" class="secondary">Retour</button></a>
    </form>
    
    <script>
        // Templates de réponses rapides
        document.querySelectorAll('.template-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const template = this.dataset.template;
                document.getElementById('messageText').value = template;
            });
        });
        
        // Auto-scroll vers le bas du chat
        function scrollToBottom() {
            const chatContainer = document.getElementById('chatMessages');
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
        
        // Scroll au chargement de la page
        window.addEventListener('load', scrollToBottom);
        
        // Focus sur le champ de message
        document.getElementById('messageText').focus();
        
        // Auto-scroll après envoi
        document.querySelector('form').addEventListener('submit', function() {
            setTimeout(scrollToBottom, 100);
        });
        
        // Actualisation automatique des messages (toutes les 10 secondes)
        function refreshMessages() {
            // Ici vous pourriez faire un appel AJAX pour récupérer les nouveaux messages
            // Pour l'instant, on simule juste
            console.log('Vérification des nouveaux messages...');
        }
        
        setInterval(refreshMessages, 10000);
    </script>
</div>


