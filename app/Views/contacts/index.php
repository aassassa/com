<div class="card">
    <h2>Contacts</h2>
    <div class="search-box">
        <input type="text" id="searchContacts" placeholder="Rechercher un contact..." onkeyup="searchContacts()">
    </div>
    <p><a href="/contacts/create"><button>Ajouter un contact</button></a></p>
    <ul class="list">
        <?php foreach ($contacts as $c): ?>
            <li class="contact-item" data-name="<?= strtolower(htmlspecialchars($c['name'])) ?>" data-phone="<?= htmlspecialchars($c['phone']) ?>">
                <strong><?= htmlspecialchars($c['name']) ?></strong>
                <div class="muted"><?= htmlspecialchars($c['phone']) ?></div>
                <a href="/contacts/show?id=<?= (int)$c['id'] ?>">Ouvrir</a>
            </li>
        <?php endforeach; ?>
    </ul>
    
    <script>
        function searchContacts() {
            const searchTerm = document.getElementById('searchContacts').value.toLowerCase();
            const contacts = document.querySelectorAll('.contact-item');
            
            contacts.forEach(contact => {
                const name = contact.dataset.name;
                const phone = contact.dataset.phone;
                
                if (name.includes(searchTerm) || phone.includes(searchTerm)) {
                    contact.style.display = 'block';
                } else {
                    contact.style.display = 'none';
                }
            });
        }
    </script>
</div>


