<?php require_once BASE_PATH . '/app/Views/layout.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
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
                        <a class="nav-link" href="/messaging">
                            <i class="fas fa-comments"></i> Conversations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/messaging/add-contact">
                            <i class="fas fa-user-plus"></i> Nouveau Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contacts">
                            <i class="fas fa-address-book"></i> Contacts
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <div>
                    <h1 class="h2">
                        <i class="fas fa-user-plus text-success me-2"></i>
                        Nouveau Contact
                    </h1>
                    <p class="text-muted">Ajoutez un nouveau client pour commencer une conversation</p>
                </div>
                <a href="/messaging" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Retour aux conversations
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations du contact
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="/messaging/add-contact" id="contactForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user me-1"></i>Nom complet *
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" required 
                                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                               placeholder="Ex: Jean Dupont">
                                        <div class="form-text">Nom complet du client</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-1"></i>Numéro WhatsApp *
                                        </label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required 
                                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                               placeholder="Ex: +212612345678">
                                        <div class="form-text">Format international recommandé</div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-1"></i>Email
                                        </label>
                                        <input type="email" class="form-control" id="phone" name="email" 
                                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                               placeholder="Ex: client@email.com">
                                        <div class="form-text">Optionnel mais recommandé</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="company" class="form-label">
                                            <i class="fas fa-building me-1"></i>Entreprise
                                        </label>
                                        <input type="text" class="form-control" id="company" name="company" 
                                               value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"
                                               placeholder="Ex: Entreprise ABC">
                                        <div class="form-text">Nom de l'entreprise du client</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="notes" class="form-label">
                                        <i class="fas fa-sticky-note me-1"></i>Notes
                                    </label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" 
                                              placeholder="Informations supplémentaires sur le client..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                                    <div class="form-text">Notes optionnelles pour le suivi</div>
                                </div>

                                <div class="mb-3">
                                    <label for="tags" class="form-label">
                                        <i class="fas fa-tags me-1"></i>Tags
                                    </label>
                                    <input type="text" class="form-control" id="tags" name="tags" 
                                           value="<?= htmlspecialchars($_POST['tags'] ?? '') ?>"
                                           placeholder="Ex: prospect, vip, entreprise">
                                    <div class="form-text">Tags séparés par des virgules</div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="/messaging" class="btn btn-secondary me-md-2">
                                        <i class="fas fa-times me-1"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-1"></i>Créer le contact
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                Conseils
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6><i class="fas fa-check-circle text-success me-2"></i>Bonnes pratiques</h6>
                                <ul class="list-unstyled small">
                                    <li>• Utilisez le format international pour le téléphone</li>
                                    <li>• Ajoutez des notes pour le suivi</li>
                                    <li>• Utilisez des tags pour organiser</li>
                                    <li>• Vérifiez l'email avant envoi</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i>Important</h6>
                                <ul class="list-unstyled small">
                                    <li>• Le numéro de téléphone est obligatoire</li>
                                    <li>• Vérifiez que le client utilise WhatsApp</li>
                                    <li>• Respectez le RGPD pour les données</li>
                                </ul>
                            </div>

                            <hr>

                            <div class="text-center">
                                <i class="fas fa-whatsapp fa-3x text-success mb-2"></i>
                                <p class="small text-muted mb-0">
                                    Une fois le contact créé, vous pourrez commencer une conversation WhatsApp directement depuis le CRM
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-clock me-2"></i>
                                Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-success btn-sm" onclick="fillSampleData()">
                                    <i class="fas fa-magic me-1"></i>Données d'exemple
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="validatePhone()">
                                    <i class="fas fa-check me-1"></i>Valider téléphone
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="clearForm()">
                                    <i class="fas fa-eraser me-1"></i>Vider le formulaire
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Validation du formulaire
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const phone = document.getElementById('phone').value;
    const name = document.getElementById('name').value;
    
    if (!name.trim()) {
        e.preventDefault();
        alert('Le nom est obligatoire');
        return;
    }
    
    if (!phone.trim()) {
        e.preventDefault();
        alert('Le numéro de téléphone est obligatoire');
        return;
    }
    
    // Validation basique du format téléphone
    const phoneRegex = /^\+?[\d\s\-\(\)]+$/;
    if (!phoneRegex.test(phone)) {
        e.preventDefault();
        alert('Format de téléphone invalide');
        return;
    }
});

// Validation du téléphone
function validatePhone() {
    const phone = document.getElementById('phone').value;
    const phoneRegex = /^\+?[\d\s\-\(\)]+$/;
    
    if (phoneRegex.test(phone)) {
        alert('✅ Format de téléphone valide !');
    } else {
        alert('❌ Format de téléphone invalide. Utilisez le format international.');
    }
}

// Remplir avec des données d'exemple
function fillSampleData() {
    document.getElementById('name').value = 'Ahmed Ben Ali';
    document.getElementById('phone').value = '+212612345678';
    document.getElementById('email').value = 'ahmed.benali@email.com';
    document.getElementById('company').value = 'Entreprise ABC';
    document.getElementById('notes').value = 'Client prospect intéressé par nos services';
    document.getElementById('tags').value = 'prospect, maroc, entreprise';
}

// Vider le formulaire
function clearForm() {
    if (confirm('Êtes-vous sûr de vouloir vider tous les champs ?')) {
        document.getElementById('contactForm').reset();
    }
}

// Auto-formatage du téléphone
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    
    if (value.length > 0 && !value.startsWith('+')) {
        value = '+' + value;
    }
    
    e.target.value = value;
});

// Sauvegarde automatique en localStorage
document.querySelectorAll('#contactForm input, #contactForm textarea').forEach(input => {
    input.addEventListener('input', function() {
        const formData = {};
        document.querySelectorAll('#contactForm input, #contactForm textarea').forEach(field => {
            formData[field.name] = field.value;
        });
        localStorage.setItem('contactFormDraft', JSON.stringify(formData));
    });
});

// Restauration des données sauvegardées
document.addEventListener('DOMContentLoaded', function() {
    const savedData = localStorage.getItem('contactFormDraft');
    if (savedData) {
        const formData = JSON.parse(savedData);
        Object.keys(formData).forEach(key => {
            const field = document.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = formData[key];
            }
        });
    }
});

// Nettoyage du localStorage après soumission
document.getElementById('contactForm').addEventListener('submit', function() {
    localStorage.removeItem('contactFormDraft');
});
</script>
