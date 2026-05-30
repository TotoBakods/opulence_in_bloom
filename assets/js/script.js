(function () {
    'use strict';

    const state = {
        searchInput: null,
        searchResults: null,
        flowerCards: [],
        fullscreenModal: null,
        modalImage: null,
        modalClose: null,
        modalDescription: null,
        modalOverlay: null
    };

    function ensureModalExists() {
        if (document.getElementById('fullscreenModal')) return;
        const modal = document.createElement('div');
        modal.id = 'fullscreenModal';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('aria-label', 'Flower details');
        modal.innerHTML = `
            <div id="modalOverlay"></div>
            <div class="modal-content">
                <button class="modal-close" id="modalClose" aria-label="Close">
                    <i class="fas fa-times">&times;</i>
                </button>
                <div class="modal-image-wrap">
                    <img id="modalImage" src="" alt="">
                </div>
                <div class="modal-description" id="modalDescription"></div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    function initElements() {
        ensureModalExists();
        state.searchInput      = document.getElementById('searchInput');
        state.searchResults    = document.getElementById('searchResults');
        state.flowerCards      = document.querySelectorAll('.flower-card');
        state.fullscreenModal  = document.getElementById('fullscreenModal');
        state.modalImage       = document.getElementById('modalImage');
        state.modalClose       = document.getElementById('modalClose');
        state.modalDescription = document.getElementById('modalDescription');
        state.modalOverlay     = document.getElementById('modalOverlay');
    }

    function performClientSearch(query) {
        if (!state.searchResults || !state.flowerCards.length) return;
        if (!query.trim()) {
            state.flowerCards.forEach(card => { card.style.display = ''; });
            state.searchResults.textContent = '';
            return;
        }
        let count = 0;
        const term = query.toLowerCase();
        state.flowerCards.forEach(card => {
            const nameEl = card.querySelector('.card-header h3');
            const name = (nameEl ? nameEl.textContent : '').toLowerCase().trim();
            const escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const match = new RegExp('\\b' + escaped + '\\b').test(name);
            card.style.display = match ? '' : 'none';
            if (match) count++;
        });
        state.searchResults.textContent =
            count === 0
                ? `No flowers found matching "${query}"`
                : `Found ${count} flower${count > 1 ? 's' : ''} matching "${query}"`;
    }

    function openModal(imgSrc, imgAlt, title, scientificName, detailItems, flowerId) {
        if (!state.fullscreenModal) return;
        state.modalImage.src = imgSrc;
        state.modalImage.alt = imgAlt;

        const wikiQuery = encodeURIComponent(scientificName || title);
        const wikiUrl   = `https://en.wikipedia.org/wiki/Special:Search?search=${wikiQuery}`;

        const detailsHtml = detailItems.map(text => {
            const trimmed = text.trim();
            if (!trimmed) return '';
            const colonIdx = trimmed.indexOf(':');
            if (colonIdx > -1) {
                const label = trimmed.substring(0, colonIdx).trim();
                const value = trimmed.substring(colonIdx + 1).trim();
                return `<p><strong>${escapeHtml(label)}:</strong> ${escapeHtml(value)}</p>`;
            }
            return `<p>${escapeHtml(trimmed)}</p>`;
        }).join('');

        const seeMoreHtml = flowerId
            ? `<a href="index.php?page=viewFlower&id=${encodeURIComponent(flowerId)}" class="modal-seemore">
                   <i class="fas fa-arrow-right"></i> See More
               </a>`
            : '';

        state.modalDescription.innerHTML = `
            <h2>${escapeHtml(title)}</h2>
            <em>${escapeHtml(scientificName)}</em>
            ${detailsHtml}
            <p class="modal-link">
                ${seeMoreHtml}
                <a href="${wikiUrl}" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-external-link-alt"></i> Wikipedia
                </a>
            </p>
        `;
        state.fullscreenModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!state.fullscreenModal) return;
        state.fullscreenModal.classList.remove('active');
        document.body.style.overflow = '';
        if (state.modalDescription) state.modalDescription.innerHTML = '';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function openCardModal(card) {
        const img       = card.querySelector('.card-image-wrapper img');
        const titleEl   = card.querySelector('.card-header h3');
        const sciEl     = card.querySelector('.scientific-name');
        const detailEls = card.querySelectorAll('.flower-info li');
        if (!img || !titleEl || !sciEl) return;
        const detailItems = Array.from(detailEls).map(li => li.textContent);
        const flowerId = card.dataset.id || null;
        openModal(img.src, img.alt, titleEl.textContent.trim(), sciEl.textContent.trim(), detailItems, flowerId);
    }

    function handleExpandButtonClick(event) {
        event.preventDefault();
        event.stopImmediatePropagation();
        const card = event.currentTarget.closest('.flower-card');
        if (card) openCardModal(card);
    }

    function handleImageClick(event) {
        event.stopPropagation();
        const card = event.target.closest('.card-image-wrapper')?.closest('.flower-card');
        if (card) openCardModal(card);
    }

    function setupEventListeners() {
        state.flowerCards.forEach(card => {
            const btn = card.querySelector('.expand-btn');
            if (btn) btn.addEventListener('click', handleExpandButtonClick);
            const imgWrapper = card.querySelector('.card-image-wrapper');
            if (imgWrapper) {
                imgWrapper.addEventListener('click', handleImageClick);
                imgWrapper.style.cursor = 'pointer';
            }
        });

        if (state.searchInput) {
            let debounceTimer;
            state.searchInput.addEventListener('input', e => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => performClientSearch(e.target.value), 200);
            });
        }

        if (state.modalClose)   state.modalClose.addEventListener('click', closeModal);
        if (state.modalOverlay) state.modalOverlay.addEventListener('click', closeModal);

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
        });

        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });

        setupScrollToTop();
    }

    function setupScrollToTop() {
        const btn = document.createElement('button');
        btn.className = 'scroll-top-btn';
        btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        btn.setAttribute('aria-label', 'Scroll to top');
        btn.style.display = 'none';
        document.body.appendChild(btn);
        window.addEventListener('scroll', () => {
            btn.style.display = window.scrollY > 400 ? 'flex' : 'none';
        });
        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    function init() {
        initElements();
        setupEventListeners();
    }

    document.readyState === 'loading'
        ? document.addEventListener('DOMContentLoaded', init)
        : init();
})();

document.getElementById('navToggle')?.addEventListener('click', function () {
    document.getElementById('navLinks').classList.toggle('nav-open');
});
