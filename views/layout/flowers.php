    <div class="floral-bg floral-bg--flowers">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>
</div>
    
    
    <main role="main">
        <section class="search-section" aria-labelledby="search-heading">
            <h2 id="search-heading">Rare &amp; Exotic Flowers Collection</h2>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="search-container">
                <label for="searchInput" class="search-label">Search Flowers</label>
                <div class="search-wrapper">
                    <input
                        type="text"
                        id="searchInput"
                        class="search-input"
                        placeholder="Search by name, type, origin, color, or description..."
                        aria-label="Search flowers"
                        autocomplete="off"
                    />
                    <span class="search-icon" aria-hidden="true">
                        <iconify-icon icon="mdi:magnify"></iconify-icon>
                    </span>
                </div>
                <div id="searchResults" class="search-results" aria-live="polite" aria-atomic="true"></div>
            </div>
        </section>

        <div class="flower-grid" role="list">
            <?php if (empty($flowers)): ?>
                <p style="text-align:center; color:var(--color-text-muted); grid-column: 1/-1;">
                    No flowers found. <a href="index.php?page=addFlower">Add one!</a>
                </p>
            <?php else: ?>
                <?php foreach ($flowers as $flower): ?>
                    <article class="flower-card" role="listitem" tabindex="0"
                            data-id="<?php echo $flower->id; ?>"
                            aria-label="<?php echo htmlspecialchars($flower->name); ?> flower card">

                        <div class="card-preview">
                            <div class="card-image-wrapper">
                                <img src="<?php echo htmlspecialchars($flower->image); ?>"
                                    alt="<?php echo htmlspecialchars($flower->alt); ?>"
                                    loading="lazy">
                            </div>
                            <div class="card-header">
                                <h3><?php echo htmlspecialchars($flower->name); ?></h3>
                                <p class="scientific-name">
                                    <em><?php echo htmlspecialchars($flower->scientific); ?></em>
                                </p>
                            </div>
                        </div>

                        <div class="card-details" aria-hidden="true">
                            <ul class="flower-info">
                                <li><strong>Type:</strong> <?php echo htmlspecialchars($flower->type); ?></li>
                                <li><strong>Description:</strong> <?php echo htmlspecialchars($flower->description); ?></li>
                                <li><strong>Origin:</strong> <?php echo htmlspecialchars($flower->origin); ?></li>
                                <li><strong>Climate:</strong> <?php echo htmlspecialchars($flower->climate); ?></li>
                                <li><strong>Color:</strong> <?php echo htmlspecialchars($flower->color); ?></li>
                                <li><strong>Fact:</strong> <?php echo htmlspecialchars($flower->fact); ?></li>
                            </ul>
                        </div>

                        <div class="card-actions">
                            <button class="expand-btn" type="button"
                                    aria-label="View details for <?php echo htmlspecialchars($flower->name); ?>"
                                    onclick="openFlowerModal(this)">
                                <iconify-icon icon="fa6-solid:eye"></iconify-icon> View Details
                            </button>
                        </div>

                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div id="fullscreenModal" role="dialog" aria-modal="true" aria-label="Flower details">
            <div id="modalOverlay" onclick="closeFlowerModal()"></div>
            <div class="modal-content">
                <button class="modal-close" id="modalClose" aria-label="Close" onclick="closeFlowerModal()">
                    <iconify-icon icon="fa6-solid:xmark"></iconify-icon>
                </button>
                <div class="modal-image-wrap">
                    <img id="modalImage" src="" alt="">
                </div>
                <div class="modal-description" id="modalDescription"></div>
            </div>
        </div>
    </main>

    <script>
    function openFlowerModal(btn) {
        var card = btn.closest('.flower-card');
        var img = card.querySelector('.card-image-wrapper img');
        var title = card.querySelector('.card-header h3');
        var sci = card.querySelector('.scientific-name em');
        var items = card.querySelectorAll('.flower-info li');
        var flowerId = card.dataset.id || null;

        document.getElementById('modalImage').src = img ? img.src : '';
        document.getElementById('modalImage').alt = img ? img.alt : '';

        var sciText = sci ? sci.textContent.trim() : '';
        var titleText = title ? title.textContent.trim() : '';

        var detailsHtml = '';
        items.forEach(function(li) {
            var text = li.textContent.trim();
            var colonIdx = text.indexOf(':');
            if (colonIdx > -1) {
                var label = text.substring(0, colonIdx).trim();
                var value = text.substring(colonIdx + 1).trim();
                detailsHtml += '<p><strong>' + escHtml(label) + ':</strong> ' + escHtml(value) + '</p>';
            } else if (text) {
                detailsHtml += '<p>' + escHtml(text) + '</p>';
            }
        });

        var wikiUrl = 'https://en.wikipedia.org/wiki/Special:Search?search=' + encodeURIComponent(sciText || titleText);
        var seeMoreHtml = flowerId
            ? '<a href="index.php?page=viewFlower&id=' + encodeURIComponent(flowerId) + '" class="modal-seemore"><iconify-icon icon="fa6-solid:arrow-right"></iconify-icon> See More</a>'
            : '';

        document.getElementById('modalDescription').innerHTML =
            '<h2>' + escHtml(titleText) + '</h2>' +
            '<em>' + escHtml(sciText) + '</em>' +
            detailsHtml +
            '<p class="modal-link">' +
                seeMoreHtml +
                '<a href="' + wikiUrl + '" target="_blank" rel="noopener noreferrer">' +
                    '<iconify-icon icon="fa6-solid:arrow-up-right-from-square"></iconify-icon> Wikipedia' +
                '</a>' +
            '</p>';

    document.getElementById('fullscreenModal').classList.add('active');
        document.body.style.overflow = 'hidden';
        var footer = document.querySelector('.main-footer');
        if (footer) footer.style.visibility = 'hidden';
    }
    function closeFlowerModal() {
        document.getElementById('fullscreenModal').classList.remove('active');
        document.body.style.overflow = '';
        document.getElementById('modalDescription').innerHTML = '';
        var footer = document.querySelector('.main-footer');
        if (footer) footer.style.visibility = 'visible';
    }

    function escHtml(text) {
        var div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeFlowerModal();
    });
    </script>
