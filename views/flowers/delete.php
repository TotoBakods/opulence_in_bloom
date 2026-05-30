    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="delete-confirm">
                    <div class="delete-icon">
                        <iconify-icon icon="fa6-solid:triangle-exclamation"></iconify-icon>
                    </div>

                    <h2>Confirm Delete</h2>

                    <div class="delete-preview">
                        <img src="<?php echo htmlspecialchars($flower->image); ?>"
                            alt="<?php echo htmlspecialchars($flower->alt); ?>"
                            class="preview-img">
                    </div>

                    <p class="delete-warning">
                        Are you sure you want to delete
                        <strong>"<?php echo htmlspecialchars($flower->name); ?>"</strong>?
                    </p>
                    <p class="delete-sub">
                        <iconify-icon icon="fa6-solid:circle-info"></iconify-icon>
                        This action cannot be undone. The flower and its image will be permanently removed.
                    </p>

                    <div class="form-actions">
                        <form action="index.php?page=deleteFlower" method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $flower->id; ?>">
                            <button type="submit" class="btn btn-delete-confirm">
                                <iconify-icon icon="fa6-solid:trash"></iconify-icon> Yes, Delete
                            </button>
                        </form>
                        <a href="index.php?page=records" class="btn btn-cancel">
                            <iconify-icon icon="fa6-solid:xmark"></iconify-icon> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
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
                const text = card.textContent.toLowerCase();
                if (text.includes(term)) {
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
