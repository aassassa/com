<div class="card">
    <h2><?= htmlspecialchars($contact['name']) ?></h2>
    <div class="muted">Téléphone: <?= htmlspecialchars($contact['phone']) ?></div>
    <h3>Conversations</h3>
    <ul class="list">
        <?php foreach ($conversations as $conv): ?>
            <li>
                <a href="/conversations/show?id=<?= (int)$conv['id'] ?>">#<?= (int)$conv['id'] ?> <?= htmlspecialchars($conv['title'] ?? '') ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
    <p><a href="/contacts"><button class="secondary">Retour</button></a></p>
</div>


