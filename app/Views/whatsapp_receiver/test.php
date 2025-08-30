<div class="card">
    <h2>Test de réception hybride WhatsApp</h2>
    <p class="muted">Cette interface permet de tester la réception de messages WhatsApp de manière bidirectionnelle.</p>
    
    <div class="test-section">
        <h3>1. Simuler un message entrant</h3>
        <form id="simulateForm" class="test-form">
            <div class="form-group">
                <label>Numéro de téléphone :</label>
                <input type="text" id="phone" name="phone" placeholder="+212643743313" value="+212643743313" required>
            </div>
            <div class="form-group">
                <label>Nom du contact :</label>
                <input type="text" id="name" name="name" placeholder="Nom du client" value="Client Test">
            </div>
            <div class="form-group">
                <label>Message :</label>
                <textarea id="message" name="text" rows="3" placeholder="Votre message" required></textarea>
            </div>
            <button type="submit" class="btn-primary">Simuler la réception</button>
        </form>
        <div id="simulateResult" class="result-box" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3>2. Vérifier les nouveaux messages</h3>
        <button id="checkNewBtn" class="btn-secondary">Vérifier les nouveaux messages</button>
        <div id="checkResult" class="result-box" style="display: none;"></div>
    </div>
    
    <div class="test-section">
        <h3>3. Test de conversation bidirectionnelle</h3>
        <p>Pour tester une vraie conversation :</p>
        <ol>
            <li><strong>Envoyez un message</strong> depuis le CRM vers +212643743313</li>
            <li><strong>Simulez une réponse</strong> ci-dessus</li>
            <li><strong>Vérifiez</strong> que la conversation s'affiche correctement</li>
        </ol>
        <a href="/conversations" class="btn-primary">Voir les conversations</a>
    </div>
    
    <div class="test-section">
        <h3>4. Configuration pour production</h3>
        <p>Pour une vraie conversation bidirectionnelle en production :</p>
        <ul>
            <li><strong>Webhook externe</strong> : Configurez un service comme ngrok ou localtunnel</li>
            <li><strong>URL webhook</strong> : <code>https://votre-domaine.com/whatsapp/receive</code></li>
            <li><strong>Service de réception</strong> : Intégrez avec un service WhatsApp tiers</li>
        </ul>
    </div>
</div>

<script>
document.getElementById('simulateForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const resultDiv = document.getElementById('simulateResult');
    
    try {
        console.log('Envoi de la requête...');
        const response = await fetch('/whatsapp/simulate', {
            method: 'POST',
            body: formData
        });
        
        console.log('Réponse reçue:', response);
        const result = await response.json();
        console.log('Résultat JSON:', result);
        
        resultDiv.style.display = 'block';
        if (result.status === 'success') {
            resultDiv.innerHTML = `
                <div class="success-message">
                    ✅ Message simulé avec succès !<br>
                    Contact ID: ${result.contact_id}<br>
                    Conversation ID: ${result.conversation_id}<br>
                    Message ID: ${result.message_id}<br>
                    Nouveau contact: ${result.is_new_contact ? 'Oui' : 'Non'}<br>
                    Nouvelle conversation: ${result.is_new_conversation ? 'Oui' : 'Non'}
                </div>
            `;
            resultDiv.className = 'result-box success';
        } else {
            resultDiv.innerHTML = `<div class="error-message">❌ Erreur: ${result.message}</div>`;
            resultDiv.className = 'result-box error';
        }
    } catch (error) {
        console.error('Erreur détaillée:', error);
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = `<div class="error-message">❌ Erreur réseau: ${error.message || 'Erreur inconnue'}</div>`;
        resultDiv.className = 'result-box error';
    }
});

document.getElementById('checkNewBtn').addEventListener('click', async function() {
    const resultDiv = document.getElementById('checkResult');
    
    try {
        console.log('Vérification des nouveaux messages...');
        const response = await fetch('/whatsapp/check-new');
        const result = await response.json();
        
        resultDiv.style.display = 'block';
        if (result.status === 'success') {
            if (result.count > 0) {
                resultDiv.innerHTML = `
                    <div class="success-message">
                        🔔 ${result.count} nouveau(x) message(s) trouvé(s) !<br>
                        <small>Vérifiez vos conversations pour les voir.</small>
                    </div>
                `;
                resultDiv.className = 'result-box success';
            } else {
                resultDiv.innerHTML = `<div class="info-message">ℹ️ Aucun nouveau message trouvé.</div>`;
                resultDiv.className = 'result-box info';
            }
        } else {
            resultDiv.innerHTML = `<div class="error-message">❌ Erreur: ${result.message}</div>`;
            resultDiv.className = 'result-box error';
        }
    } catch (error) {
        console.error('Erreur détaillée:', error);
        resultDiv.style.display = 'block';
        resultDiv.innerHTML = `<div class="error-message">❌ Erreur réseau: ${error.message || 'Erreur inconnue'}</div>`;
        resultDiv.className = 'result-box error';
    }
});
</script>
