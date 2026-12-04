/* ==========================================================================
   DAS KAPLAMA — Referans Hareket, Scroll Reveal & Kaplama Karşılaştırma Sistemi
   Gereksiz JS yok, sayfa geçiş perdesi yok, yüksek scroll performansı.
   ========================================================================== */

(function () {
    'use strict';

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var root = document.documentElement;

    root.classList.add('dk-motion-ready');

    /* ----------------------------------------------------------------------
       1. Hero Açılışı (H1 kaplama süpürme + kademeli fade-up)
       ---------------------------------------------------------------------- */
    function initHeroEntrance() {
        var homeHeroTitle = document.querySelector('.dk-hero .dk-hero-title');
        if (homeHeroTitle && !reducedMotion) {
            homeHeroTitle.classList.add('dk-coat-ready');
        }

        var heroContainer = document.querySelector('.dk-hero, .pg-hero, .tech-hero, .cat-hero, .sk-hero');
        if (!heroContainer) {
            return;
        }

        var targets = heroContainer.querySelectorAll(
            '.dk-hero-brand-badge, .dk-eyebrow, .pg-breadcrumb, .cat-hero-eyebrow, .pg-title, .tech-hero-title, .cat-hero-title, .sk-hero-title, .dk-hero-slogan, .dk-hero-desc, .pg-subtitle, .tech-hero-sub, .cat-hero-desc, .sk-hero-intro, .dk-hero-actions, .cat-hero-actions, .tech-hero-counter, .cat-hero-showcase'
        );

        var delayStep = heroContainer.classList.contains('dk-hero') ? 140 : 90;
        var baseDelay = heroContainer.classList.contains('dk-hero') ? 420 : 60;

        targets.forEach(function (el, idx) {
            el.classList.add('dk-hero-enter');
            el.style.setProperty('--dk-delay', (baseDelay + idx * delayStep) + 'ms');
        });

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                targets.forEach(function (el) {
                    el.classList.add('is-in');
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       2. Bölüm Başlıkları (Satır Maskesi), Ayırıcı Çizgiler ve Scroll Reveal
       ---------------------------------------------------------------------- */
    function initScrollReveals() {
        // Bölüm H2 başlıklarını satır maskesi ile sarmala (footer hariç — referansa uygun)
        var sectionHeadings = document.querySelectorAll('main section:not(.dk-hero):not(.pg-hero):not(.tech-hero):not(.cat-hero) h2.dk-heading-xl, main section h2.cat-group-title, main section h2.tech-title');
        sectionHeadings.forEach(function (h2) {
            if (h2.querySelector('.dk-line-mask-inner') || h2.children.length > 0) {
                return;
            }
            var text = h2.textContent;
            h2.textContent = '';
            var mask = document.createElement('span');
            mask.className = 'dk-line-mask';
            var inner = document.createElement('span');
            inner.className = 'dk-line-mask-inner';
            inner.textContent = text;
            mask.appendChild(inner);
            h2.appendChild(mask);
        });

        // Ayırıcı çizgi süpürmeleri
        var dividers = document.querySelectorAll('.dk-section-header, .cat-group-head, .tech-header-row');
        dividers.forEach(function (el) {
            el.classList.add('dk-hairline');
        });

        // Kademeli gecikmeler (yan yana satırlar ve kompakt kartlar)
        var grids = document.querySelectorAll('.dk-split-compact-grid, .pg-photo-grid, .dk-gallery-grid');
        grids.forEach(function (grid) {
            Array.prototype.forEach.call(grid.children, function (child, idx) {
                if (!child.classList.contains('dk-reveal')) {
                    child.classList.add('dk-reveal');
                }
                child.style.setProperty('--dk-delay', Math.min(idx * 85, 340) + 'ms');
            });
        });

        var revealTargets = document.querySelectorAll('.dk-reveal, .dk-line-mask, .dk-hairline');

        if (reducedMotion || !('IntersectionObserver' in window)) {
            revealTargets.forEach(function (el) {
                el.classList.add('is-in');
            });
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                rootMargin: '0px 0px -8% 0px',
                threshold: 0.06
            }
        );

        revealTargets.forEach(function (el) {
            observer.observe(el);
        });
    }

    /* ----------------------------------------------------------------------
       3. Scroll-Coupled Hero Zoom (1 -> 1.06) & Mobil Hızlı Bar (<= 760px)
       ---------------------------------------------------------------------- */
    function initScrollBindings() {
        var hero = document.querySelector('.dk-hero');
        var quickbar = document.getElementById('dk-mobile-quickbar');
        var ticking = false;

        function onScrollFrame() {
            ticking = false;
            var scrollY = window.scrollY || window.pageYOffset || 0;

            // Hero arka plan yumuşak yakınlaşma (referans: --acilis * 0.06)
            if (hero && !reducedMotion) {
                var heroH = hero.offsetHeight || 800;
                var progress = Math.max(0, Math.min(1, scrollY / heroH));
                hero.style.setProperty('--dk-hero-progress', progress.toFixed(3));
            }

            // Mobil hızlı iletişim çubuğu (referans: 360px sonra .is-visible)
            if (quickbar) {
                var mobileMenu = document.getElementById('dk-mobile-menu');
                var menuOpen = mobileMenu && mobileMenu.classList.contains('is-open');
                var modalOpen = !!document.querySelector('.dk-modal.is-open, .cat-modal.is-open');

                if (scrollY > 360 && !menuOpen && !modalOpen) {
                    quickbar.classList.add('is-visible');
                } else {
                    quickbar.classList.remove('is-visible');
                }
            }
        }

        function requestFrame() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(onScrollFrame);
            }
        }

        window.addEventListener('scroll', requestFrame, { passive: true });
        window.addEventListener('resize', requestFrame, { passive: true });

        // Menü açılış/kapanışında hızlı barı anlık senkronize et
        var hamburger = document.getElementById('dk-hamburger');
        if (hamburger && quickbar) {
            hamburger.addEventListener('click', function () {
                setTimeout(requestFrame, 30);
            });
        }

        requestFrame();
    }

    /* ----------------------------------------------------------------------
       4. Kaplama Karşılaştırma & Ön Eleme Filtresi (#dk-coating-filter)
       ---------------------------------------------------------------------- */
    function initCoatingFilter() {
        var panel = document.getElementById('dk-coating-filter');
        if (!panel) {
            return;
        }

        var slider = panel.querySelector('#dk-temp-slider');
        var tempOutput = panel.querySelector('#dk-temp-value');
        var pills = panel.querySelectorAll('.dk-dir-prop-btn, .dk-filter-pill');
        var summaryEl = panel.querySelector('#dk-filter-summary');
        var resetBtn = panel.querySelector('#dk-filter-reset');
        var quoteLink = panel.querySelector('#dk-filter-quote-link');
        var emptyEl = document.getElementById('dk-dir-empty');
        var items = document.querySelectorAll('[data-coating-item]');

        if (!slider || items.length === 0) {
            return;
        }

        var baseQuoteUrl = quoteLink ? quoteLink.getAttribute('data-base-url') || quoteLink.getAttribute('href') : '';

        function updateFilter() {
            var temp = parseInt(slider.value, 10) || 20;
            var min = parseInt(slider.min, 10) || 20;
            var max = parseInt(slider.max, 10) || 300;
            var pct = ((temp - min) / (max - min)) * 100;

            slider.style.setProperty('--fill', pct.toFixed(2) + '%');
            if (tempOutput) {
                tempOutput.textContent = '+' + temp + ' °C';
            }

            var activeProps = [];
            pills.forEach(function (pill) {
                if (pill.getAttribute('aria-pressed') === 'true') {
                    activeProps.push(pill.getAttribute('data-prop'));
                }
            });

            var hasFilter = temp > min || activeProps.length > 0;
            var matchCount = 0;
            var uncertainCount = 0;

            items.forEach(function (item) {
                item.classList.remove('is-match', 'is-dimmed', 'is-uncertain');
                if (!hasFilter) {
                    return;
                }

                var rawTemp = item.getAttribute('data-max-temp');
                var maxTemp = rawTemp ? parseInt(rawTemp, 10) : null;
                var itemProps = (item.getAttribute('data-props') || '').split(',').filter(Boolean);

                var propsOk = activeProps.every(function (p) {
                    return itemProps.indexOf(p) !== -1;
                });

                if (!propsOk) {
                    item.classList.add('is-dimmed');
                    return;
                }

                if (temp > min) {
                    if (maxTemp === null) {
                        item.classList.add('is-uncertain');
                        uncertainCount++;
                    } else if (maxTemp >= temp) {
                        item.classList.add('is-match');
                        matchCount++;
                    } else {
                        item.classList.add('is-dimmed');
                    }
                } else {
                    item.classList.add('is-match');
                    matchCount++;
                }
            });

            if (emptyEl) {
                emptyEl.hidden = !(hasFilter && matchCount === 0 && uncertainCount === 0);
            }

            if (summaryEl) {
                if (!hasFilter) {
                    summaryEl.textContent = 'Tüm kaplamalar listede.';
                } else if (matchCount > 0 && uncertainCount > 0) {
                    summaryEl.textContent = matchCount + ' kaplama uygun görünüyor, ' + uncertainCount + ' kaplama için değer sorulmalı.';
                } else if (matchCount > 0) {
                    summaryEl.textContent = matchCount + ' kaplama uygun görünüyor.';
                } else if (uncertainCount > 0) {
                    summaryEl.textContent = 'Sıcaklık değeri belirtilmemiş ' + uncertainCount + ' kaplama için teknik teyit gerekiyor.';
                } else {
                    summaryEl.textContent = 'Doğrudan eşleşen kaplama bulunamadı.';
                }
            }

            if (quoteLink && baseQuoteUrl) {
                if (!hasFilter) {
                    quoteLink.setAttribute('href', baseQuoteUrl);
                } else {
                    var params = [];
                    if (temp > min) {
                        params.push('sicaklik=' + encodeURIComponent(temp));
                    }
                    if (activeProps.length > 0) {
                        params.push('ihtiyac=' + encodeURIComponent(activeProps.join(',')));
                    }
                    var sep = baseQuoteUrl.indexOf('?') === -1 ? '?' : '&';
                    quoteLink.setAttribute('href', baseQuoteUrl + sep + params.join('&'));
                }
            }
        }

        slider.addEventListener('input', updateFilter);

        pills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                var pressed = pill.getAttribute('aria-pressed') === 'true';
                pill.setAttribute('aria-pressed', pressed ? 'false' : 'true');
                updateFilter();
            });
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                slider.value = slider.min || '20';
                pills.forEach(function (pill) {
                    pill.setAttribute('aria-pressed', 'false');
                });
                updateFilter();
            });
        }

        updateFilter();
    }

    /* ----------------------------------------------------------------------
       5. Akıllı Video Yönetimi (Aynı Anda Yalnızca Görünür Video Oynar)
       ---------------------------------------------------------------------- */
    function initAmbientVideos() {
        var videos = Array.prototype.slice.call(document.querySelectorAll('[data-dk-ambient-video]'));
        if (videos.length === 0) {
            return;
        }

        if (reducedMotion) {
            videos.forEach(function (v) {
                v.pause();
                v.classList.remove('is-playing');
            });
            return;
        }

        function safePlay(video) {
            video.muted = true;
            video.playsInline = true;
            var promise = video.play();
            if (promise && typeof promise.catch === 'function') {
                promise.catch(function () {
                    // Autoplay engellenirse poster görseli sorunsuz kalır
                });
            }
        }

        videos.forEach(function (video) {
            video.addEventListener('playing', function () {
                video.classList.add('is-playing');
            });
            video.addEventListener('canplay', function () {
                if (!video.paused) {
                    video.classList.add('is-playing');
                }
            });
            video.addEventListener('error', function () {
                video.classList.remove('is-playing');
            });
        });

        if (!('IntersectionObserver' in window)) {
            safePlay(videos[0]);
            return;
        }

        var visibleSet = new Set();

        function syncActiveVideo() {
            var activeVideo = null;
            videos.forEach(function (v) {
                if (visibleSet.has(v) && !activeVideo) {
                    activeVideo = v;
                }
            });

            videos.forEach(function (v) {
                if (v === activeVideo) {
                    if (v.readyState === 0) {
                        v.load();
                    }
                    safePlay(v);
                } else if (!v.paused) {
                    v.pause();
                }
            });
        }

        var videoObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        visibleSet.add(entry.target);
                    } else {
                        visibleSet.delete(entry.target);
                    }
                });
                syncActiveVideo();
            },
            { threshold: 0.2 }
        );

        videos.forEach(function (v) {
            videoObserver.observe(v);
        });
    }

    /* ----------------------------------------------------------------------
       6. Çok Sayfalı Belge / Rapor Görsel Seçicisi ([data-doc-viewer])
       ---------------------------------------------------------------------- */
    function initDocumentViewers() {
        var viewers = document.querySelectorAll('[data-doc-viewer]');
        viewers.forEach(function (viewer) {
            var frame = viewer.querySelector('[data-doc-active-frame]');
            var img = viewer.querySelector('[data-doc-active-img]');
            var caption = viewer.querySelector('[data-doc-active-caption]');
            var tabs = viewer.querySelectorAll('[data-doc-page-src]');
            var section = viewer.closest('section');
            var zoomBtn = section ? section.querySelector('[data-doc-zoom-trigger]') : null;

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var src = tab.getAttribute('data-doc-page-src');
                    var cap = tab.getAttribute('data-doc-page-caption') || '';

                    tabs.forEach(function (t) {
                        var active = t === tab;
                        t.classList.toggle('is-active', active);
                        t.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    if (img && src) {
                        img.src = src;
                        img.alt = cap;
                    }
                    if (caption) {
                        caption.textContent = cap;
                    }
                    if (frame && src) {
                        frame.setAttribute('data-lightbox-src', src);
                        frame.setAttribute('data-lightbox-title', cap);
                    }
                    if (zoomBtn && src) {
                        zoomBtn.setAttribute('data-lightbox-src', src);
                        zoomBtn.setAttribute('data-lightbox-title', cap);
                    }
                });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initHeroEntrance();
        initScrollReveals();
        initScrollBindings();
        initCoatingFilter();
        initAmbientVideos();
        initDocumentViewers();
    });
})();
