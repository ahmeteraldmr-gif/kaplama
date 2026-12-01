document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('site-header');
    if (header) {
        const updateHeader = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileDrawer.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Smooth scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Category filter & search
    document.querySelectorAll('[data-filter-group]').forEach((group) => {
        const buttons = group.querySelectorAll('[data-filter-value]');
        const targetSelector = group.getAttribute('data-filter-target');
        const searchSelector = group.getAttribute('data-search-input');
        const items = targetSelector ? document.querySelectorAll(targetSelector) : [];
        const searchInput = searchSelector ? document.querySelector(searchSelector) : null;
        const emptyState = document.querySelector('[data-filter-empty]');

        let activeCategory = 'all';
        let searchTerm = '';

        const applyFilters = () => {
            let visible = 0;
            items.forEach((item) => {
                const cat = item.getAttribute('data-category') || '';
                const text = (item.getAttribute('data-search') || item.textContent || '').toLowerCase();
                const show = (activeCategory === 'all' || cat === activeCategory)
                    && (searchTerm === '' || text.includes(searchTerm));

                item.classList.toggle('is-hidden', !show);
                if (show) {
                    visible += 1;
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('is-hidden', visible > 0);
            }
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                buttons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                activeCategory = btn.getAttribute('data-filter-value') || 'all';
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                searchTerm = (event.target.value || '').trim().toLowerCase();
                applyFilters();
            });
        }
    });

    // Gallery lightbox
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxClose = document.getElementById('lightbox-close');

    if (lightbox && lightboxImg && lightboxTitle) {
        document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                if (trigger.tagName.toLowerCase() === 'a') {
                    return;
                }
                event.preventDefault();
                lightboxImg.src = trigger.getAttribute('data-lightbox-src') || '';
                lightboxTitle.textContent = trigger.getAttribute('data-lightbox-title') || '';
                lightbox.classList.add('is-open');
            });
        });

        const closeLightbox = () => {
            lightbox.classList.remove('is-open');
        };

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });
    }
});
