document.addEventListener('DOMContentLoaded', () => {
    // Transparent to solid navbar on scroll
    const header = document.getElementById('dk-header');
    if (header && !header.hasAttribute('data-always-solid')) {
        const updateHeader = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 40);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    // Mobile hamburger drawer
    const hamburger = document.getElementById('dk-hamburger');
    const mobileMenu = document.getElementById('dk-mobile-menu');
    if (hamburger && mobileMenu) {
        const toggleMenu = (forceState) => {
            const nextState = typeof forceState === 'boolean'
                ? forceState
                : !mobileMenu.classList.contains('is-open');
            mobileMenu.classList.toggle('is-open', nextState);
            hamburger.classList.toggle('is-open', nextState);
            hamburger.setAttribute('aria-expanded', String(nextState));
        };

        hamburger.addEventListener('click', () => toggleMenu());
        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => toggleMenu(false));
        });
    }

    // Interactive sector showcase (Hover / Click)
    const sectorTriggers = document.querySelectorAll('[data-sector-index]');
    const sectorPanels = document.querySelectorAll('[data-sector-panel]');
    if (sectorTriggers.length > 0 && sectorPanels.length > 0) {
        const activateSector = (index) => {
            sectorTriggers.forEach((btn) => {
                const isTarget = btn.getAttribute('data-sector-index') === index;
                btn.classList.toggle('is-active', isTarget);
                btn.setAttribute('aria-selected', String(isTarget));
            });

            sectorPanels.forEach((panel) => {
                const isTarget = panel.getAttribute('data-sector-panel') === index;
                panel.classList.toggle('is-active', isTarget);
            });
        };

        sectorTriggers.forEach((btn) => {
            const idx = btn.getAttribute('data-sector-index');
            btn.addEventListener('mouseenter', () => activateSector(idx));
            btn.addEventListener('click', () => activateSector(idx));
        });
    }

    // Coating detail modal ("Detay oku")
    const modal = document.getElementById('dk-coating-modal');
    const modalImg = document.getElementById('dk-modal-img');
    const modalCode = document.getElementById('dk-modal-code');
    const modalTitle = document.getElementById('dk-modal-title');
    const modalDesc = document.getElementById('dk-modal-desc');
    const modalClose = document.getElementById('dk-modal-close');

    if (modal && modalTitle && modalDesc) {
        document.querySelectorAll('[data-coating-trigger]').forEach((btn) => {
            btn.addEventListener('click', () => {
                modalCode.textContent = btn.getAttribute('data-coating-code') || '';
                modalTitle.textContent = btn.getAttribute('data-coating-name') || '';
                modalDesc.textContent = btn.getAttribute('data-coating-detail') || '';
                if (modalImg) {
                    modalImg.src = btn.getAttribute('data-coating-image') || '';
                    modalImg.alt = btn.getAttribute('data-coating-name') || '';
                }
                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            });
        });

        const closeModal = () => {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        };

        if (modalClose) {
            modalClose.addEventListener('click', closeModal);
        }

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                closeModal();
            }
        });
    }

    // Subtle reveal on scroll
    const revealEls = document.querySelectorAll('.dk-reveal');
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
});

document.addEventListener('DOMContentLoaded', () => {
    // Gallery category filter (Galeri page)
    const galFilter = document.querySelector('[data-gallery-filter]');
    if (galFilter) {
        const btns = galFilter.querySelectorAll('[data-gal-cat]');
        const items = document.querySelectorAll('[data-gal-item]');

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-gal-cat');
                btns.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                items.forEach((item) => {
                    const show = cat === 'all' || item.getAttribute('data-gal-item') === cat;
                    item.classList.toggle('is-hidden', !show);
                });
            });
        });
    }

    // Lightbox modal (Galeri, Sektörler & HD Belge Görüntüleyici)
    const lb = document.getElementById('gallery-lightbox');
    const lbImg = document.getElementById('lightbox-image');
    const lbTitle = document.getElementById('lightbox-title');
    const lbClose = document.getElementById('lightbox-close');
    const lbViewport = document.getElementById('lightbox-viewport');
    const lbZoomIn = document.getElementById('lightbox-zoom-in');
    const lbZoomOut = document.getElementById('lightbox-zoom-out');
    const lbZoomReset = document.getElementById('lightbox-zoom-reset');

    if (lb && lbImg && lbTitle) {
        let zoomPct = 100;

        const applyZoom = (nextPct) => {
            zoomPct = Math.max(70, Math.min(240, nextPct));
            if (lbViewport) {
                lbImg.style.width = zoomPct + '%';
                lbImg.classList.toggle('is-zoomed', zoomPct > 105);
            }
            if (lbZoomReset) {
                lbZoomReset.textContent = '%' + zoomPct;
            }
        };

        document.querySelectorAll('[data-lightbox-src]').forEach((card) => {
            card.addEventListener('click', () => {
                const mode = card.getAttribute('data-lightbox-mode') || '';
                lbImg.src = card.getAttribute('data-lightbox-src') || '';
                lbTitle.textContent = card.getAttribute('data-lightbox-title') || '';
                applyZoom(mode === 'document' ? 100 : 100);
                if (lbViewport) {
                    lbViewport.scrollTop = 0;
                    lbViewport.scrollLeft = 0;
                }
                lb.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            });
        });

        if (lbZoomIn) {
            lbZoomIn.addEventListener('click', () => applyZoom(zoomPct + 30));
        }
        if (lbZoomOut) {
            lbZoomOut.addEventListener('click', () => applyZoom(zoomPct - 30));
        }
        if (lbZoomReset) {
            lbZoomReset.addEventListener('click', () => applyZoom(100));
        }
        if (lbViewport) {
            lbImg.addEventListener('click', () => {
                applyZoom(zoomPct <= 105 ? 165 : 100);
            });
        }

        const closeLb = () => {
            lb.classList.remove('is-open');
            document.body.style.overflow = '';
            applyZoom(100);
        };

        if (lbClose) {
            lbClose.addEventListener('click', closeLb);
        }

        lb.addEventListener('click', (event) => {
            if (event.target === lb) {
                closeLb();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!lb.classList.contains('is-open')) {
                return;
            }
            if (event.key === 'Escape') {
                closeLb();
            } else if (event.key === '+' || event.key === '=') {
                applyZoom(zoomPct + 30);
            } else if (event.key === '-') {
                applyZoom(zoomPct - 30);
            } else if (event.key === '0') {
                applyZoom(100);
            }
        });
    }
});
