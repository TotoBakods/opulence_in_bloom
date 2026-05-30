<footer class="main-footer">
    <div class="footer-content">
        <p>&copy; <?= date('Y') ?> Opulence in Bloom. All rights reserved.</p>
        <p class="footer-sub">Preserving the world's rarest flowers</p>
    </div>
</footer>

<script>
document.getElementById('navToggle')?.addEventListener('click', function() {
    document.querySelector('.nav-links').classList.toggle('nav-open');
});

document.querySelectorAll('.expand-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const card = this.closest('.flower-card');
        card.classList.toggle('expanded');
        const icon = this.querySelector('.expand-icon');
        icon.textContent = card.classList.contains('expanded') ? '▲' : '▼';
    });
});

const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        const cards = document.querySelectorAll('.flower-card');
        let found = 0;

        cards.forEach(card => {
            const nameEl = card.querySelector('.card-header h3');
            const name = (nameEl ? nameEl.textContent : '').toLowerCase().trim();
            const match = term.length === 0 || name.includes(term);
            if (match) {
                card.style.display = '';
                found++;
            } else {
                card.style.display = 'none';
            }
        });

        const results = document.getElementById('searchResults');
        if (results && term.length > 0) {
            results.textContent = `${found} flower(s) found`;
        } else if (results) {
            results.textContent = '';
        }
    });
}
</script>
</body>
</html>