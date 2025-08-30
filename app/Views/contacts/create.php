<div class="card">
    <h2>Nouveau contact</h2>
    <?php if (!empty($error)): ?>
        <p style="color:#b00020;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="/contacts/store">
        <label>Nom</label>
        <input name="name" required>
        <label>Téléphone (format international)</label>
        <input name="phone" placeholder="+33123456789" required>
        <br><br>
        <button type="submit">Enregistrer</button>
        <a href="/contacts"><button type="button" class="secondary">Annuler</button></a>
    </form>
</div>


