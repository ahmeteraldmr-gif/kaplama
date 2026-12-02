/**
 * DAS KAPLAMA — Premium Animasyon & Sayfa Geçiş Motoru
 * Hafif, sıfır bağımlılıklı, IntersectionObserver + GPU transform tabanlı.
 */
(function () {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isTouchOrMobile = window.matchMedia && window.matchMedia('(max-width: 768px), (hover: none)').matches;

    // 1. Ensure page curtain exists & clear leaving state on bfcache back/forward
    let curtain = document.getElementById('dk-page-curtain');
    if (!curtain && document.body) {
        curtain = document.createElement('div');
        curtain.id = 'dk-page-curtain';
        curtain.className = 'dk-page-curtain';
        curtain.setAttribute('aria-hidden', 'true');
        document.body.appendChild(curtain);
    }

    function resetPageTransition() {
        document.body.classList.remove('dk-page-leaving');
    }

    window.addEventListener('pageshow', resetPageTransition);

    if (prefersReduced) {
        return;
    }

    document.documentElement.classList.add('dk-motion-ready');
    document.body.classList.add('dk-page-entering');

    // 2. Staggered Page-Opening Hero Choreography
    function initHeroOpening() {
        const heroSections = document.querySelectorAll('.dk-hero, .pg-hero, .tech-hero, .cat-hero, .hero');
        heroSections.forEach((hero) => {
            const sequence = [
                hero.querySelector('.pg-breadcrumb'),
                hero.querySelector('.dk-eyebrow, .cat-hero-eyebrow'),
                hero.querySelector('h1'),
                hero.querySelector('.dk-hero-slogan'),
                hero.querySelector('.dk-hero-subtitle, .pg-subtitle, .tech-hero-sub, .cat-hero-desc'),
                hero.querySelector('.dk-hero-actions, .cat-hero-actions, .tech-hero-counter'),
            ].filter(Boolean);

            sequence.forEach((el, idx) => {
                el.classList.add('dk-hero-enter');
                el.style.setProperty('--dk-delay', `${40 + idx * 75}ms`);
            });

            const heroVisuals = hero.querySelectorAll('.dk-hero-media, .cat-hero-showcase');
            heroVisuals.forEach((vis) => {
                vis.classList.add('dk-mask-reveal');
                vis.style.setProperty('--dk-delay', '60ms');
            });

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    sequence.forEach((el) => el.classList.add('is-in'));
                    heroVisuals.forEach((vis) => vis.classList.add('is-in'));
                });
            });
        });
    }

    // 3. Scroll Reveal via Single IntersectionObserver
    function initScrollReveals() {
        const revealTargets = [];

        // Auto-instrument headings, cards, blocks, and images across all public pages
        const fadeSelectors = [
            '.pg-section .pg-card',
            '.pg-section .pg-card-dark',
            '.cat-group-head',
            '.cat-card',
            '.cat-info-box',
            '.tech-header-row',
            '.tech-block',
            '.dk-cta-inner',
            '.dk-section-header',
            '.dk-coating-card',
            '.dk-gallery-item',
            '.dk-corporate-left',
            '.dk-corporate-right',
            '.dk-sectors-showcase',
        ];

        const zoomSelectors = [
            '.pg-photo-card',
            '.gallery-card',
        ];

        const maskSelectors = [
            '.dk-corporate-figure-frame',
            '.tech-visual-frame',
        ];

        function collect(selectors, mode) {
            selectors.forEach((selector) => {
                const nodes = document.querySelectorAll(selector);
                nodes.forEach((el, index) => {
                    if (el.closest('.dk-modal, .cat-modal, .cat-lightbox, .lightbox')) {
                        return;
                    }
                    if (mode === 'mask') {
                        el.classList.add('dk-mask-reveal');
                    } else if (!el.hasAttribute('data-dk-motion')) {
                        el.setAttribute('data-dk-motion', mode);
                    }

                    // Stagger sibling grid items cleanly (capped at 4 per row)
                    const parent = el.parentElement;
                    if (parent && (parent.classList.contains('cat-grid') || parent.classList.contains('dk-coatings-grid') || parent.classList.contains('pg-photo-grid') || parent.classList.contains('dk-gallery-grid') || parent.classList.contains('grid-4') || parent.classList.contains('grid-3'))) {
                        const staggerMs = (index % 4) * (isTouchOrMobile ? 45 : 70);
                        el.style.setProperty('--dk-delay', `${staggerMs}ms`);
                    }

                    revealTargets.push(el);
                });
            });
        }

        collect(fadeSelectors, 'fade-up');
        collect(zoomSelectors, 'zoom-in');
        collect(maskSelectors, 'mask');

        document.querySelectorAll('.cat-group-head, .tech-header-row').forEach((el) => {
            el.classList.add('dk-hairline');
        });

        if (!('IntersectionObserver' in window) || revealTargets.length === 0) {
            revealTargets.forEach((el) => el.classList.add('is-in'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.06,
            rootMargin: '0px 0px -30px 0px',
        });

        revealTargets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.96) {
                el.classList.add('is-in');
            } else {
                observer.observe(el);
            }
        });
    }

    // 4. Lightweight Viewport-Gated Parallax (Desktop Only)
    function initParallax() {
        if (isTouchOrMobile) {
            return;
        }

        const parallaxNodes = Array.from(document.querySelectorAll('.dk-hero-media img, .cat-hero-bg, .dk-corporate-figure-frame img'));
        if (parallaxNodes.length === 0) {
            return;
        }

        parallaxNodes.forEach((el) => el.setAttribute('data-dk-parallax', ''));

        let ticking = false;

        function updateParallax() {
            ticking = false;
            const vh = window.innerHeight || 900;

            parallaxNodes.forEach((el) => {
                const container = el.parentElement;
                if (!container) {
                    return;
                }
                const rect = container.getBoundingClientRect();
                if (rect.bottom < 0 || rect.top > vh) {
                    return;
                }
                const progress = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                const shift = Math.max(-22, Math.min(22, progress * -28));
                el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0) scale(1.06)`;
            });
        }

        function onScroll() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateParallax);
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        updateParallax();
    }

    // 5. Smooth Page-to-Page Fade Transitions (Preserving Laravel Routing & Back/Forward)
    function initPageTransitions() {
        document.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.button !== 0) {
                return;
            }
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const link = event.target.closest('a[href]');
            if (!link) {
                return;
            }

            const href = link.getAttribute('href') || '';
            if (
                href === ''
                || href.startsWith('#')
                || href.startsWith('mailto:')
                || href.startsWith('tel:')
                || href.startsWith('javascript:')
                || link.hasAttribute('download')
                || (link.getAttribute('target') && link.getAttribute('target') !== '_self')
            ) {
                return;
            }

            let targetUrl;
            try {
                targetUrl = new URL(link.href, window.location.href);
            } catch (e) {
                return;
            }

            if (targetUrl.origin !== window.location.origin) {
                return;
            }

            // Same-page hash jump — let browser scroll normally
            if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash !== '') {
                return;
            }

            event.preventDefault();
            document.body.classList.add('dk-page-leaving');

            window.setTimeout(() => {
                window.location.href = targetUrl.href;
            }, 170);
        });
    }

    // 6. Mobile Quick-Action Contact Bar on Scroll
    function initMobileQuickbar() {
        const bar = document.getElementById('dk-mobile-quickbar');
        if (!bar) {
            return;
        }

        const updateBar = () => {
            const menuOpen = Boolean(document.querySelector('.dk-mobile-menu.is-open, .dk-modal.is-open, .cat-modal:not([hidden]), .cat-lightbox:not([hidden])'));
            const shouldShow = window.scrollY > 260 && !menuOpen;
            bar.classList.toggle('is-visible', shouldShow);
        };

        window.addEventListener('scroll', updateBar, { passive: true });
        document.addEventListener('click', () => window.setTimeout(updateBar, 40));
        updateBar();
    }

    initHeroOpening();
    initScrollReveals();
    initParallax();
    initPageTransitions();
    initMobileQuickbar();
})();
