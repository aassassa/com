<?php require_once BASE_PATH . '/app/Views/layout.php'; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/users">
                            <i class="fas fa-users"></i> Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contacts">
                            <i class="fas fa-address-book"></i> Contacts
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/conversations">
                            <i class="fas fa-comments"></i> Conversations
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Modifier l'utilisateur</h1>
                <a href="/users" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="/users/edit/<?= $user['id'] ?>">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom complet *</label>
                                    <input type="text" class="form-control" id="name" name="name" required 
                                           value="<?= htmlspecialchars($_POST['name'] ?? $user['name']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required 
                                           value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="role" class="form-label">Rôle *</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="">Sélectionner un rôle</option>
                                        <option value="agent" <?= ($_POST['role'] ?? $user['role']) === 'agent' ? 'selected' : '' ?>>
                                            Agent
                                        </option>
                                        <option value="admin" <?= ($_POST['role'] ?? $user['role']) === 'admin' ? 'selected' : '' ?>>
                                            Administrateur
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               <?= ($_POST['is_active'] ?? $user['is_active']) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="is_active">
                                            Utilisateur actif
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="/users" class="btn btn-secondary me-md-2">Annuler</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Mettre à jour
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle"></i> Informations
                            </h5>
                        </div>
                        <div class="card-body">
                            <h6>Détails de l'utilisateur :</h6>
                            <ul class="list-unstyled">
                                <li><strong>ID :</strong> <?= $user['id'] ?></li>
                                <li><strong>Créé le :</strong> <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></li>
                                <li><strong>Modifié le :</strong> <?= date('d/m/Y H:i', strtotime($user['updated_at'])) ?></li>
                                <?php if ($user['last_login']): ?>
                                    <li><strong>Dernière connexion :</strong> <?= date('d/m/Y H:i', strtotime($user['last_login'])) ?></li>
                                <?php endif; ?>
                            </ul>
                            
                            <hr>
                            
                            <h6>Note :</h6>
                            <p class="text-muted small">
                                Le mot de passe ne peut pas être modifié depuis cette interface. 
                                L'utilisateur devra utiliser la fonction "Mot de passe oublié" 
                                ou contacter l'administrateur.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
