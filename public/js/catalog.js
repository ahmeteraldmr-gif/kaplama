/**
 * DAS KAPLAMA — Dijital Katalog Etkileşim Katmanı
 * Kategori geçişi, detay önizleme penceresi, galeri geçişi ve tam ekran görsel yakınlaştırma.
 */
(function () {
    const dataNode = document.getElementById('digitalCatalogData');
    if (!dataNode) {
        return;
    }

    let payload;
    try {
        payload = JSON.parse(dataNode.textContent || '{}');
    } catch (error) {
        return;
    }

    const items = Array.isArray(payload.items) ? payload.items : [];
    const categories = Array.isArray(payload.categories) ? payload.categories : [];
    const itemsById = new Map(items.map((item) => [item.id, item]));
    const categoryMap = new Map(categories.map((cat) => [cat.id, cat.label]));

    const categoryTabs = document.querySelectorAll('[data-filter-category]');
    const categoryGroups = document.querySelectorAll('[data-category-group]');

    // Modal DOM
    const modal = document.getElementById('catDetailModal');
    const modalClose = document.getElementById('catModalClose');
    const modalCategory = document.getElementById('catModalCategory');
    const modalPageRef = document.getElementById('catModalPageRef');
    const modalStageBox = document.getElementById('catStageBox');
    const modalStageImg = document.getElementById('catStageImg');
    const modalStageCaption = document.getElementById('catStageCaption');
    const modalStageZoom = document.getElementById('catStageZoomBtn');
    const modalThumbs = document.getElementById('catModalThumbs');
    const modalGalleryWrap = document.getElementById('catModalGalleryWrap');
    const modalSubtitle = document.getElementById('catDetailSubtitle');
    const modalTitle = document.getElementById('catDetailTitle');
    const modalDesc = document.getElementById('catDetailDesc');
    const modalSpecsWrap = document.getElementById('catDetailSpecsWrap');
    const modalSpecsHeading = document.getElementById('catDetailSpecsHeading');
    const modalSpecsList = document.getElementById('catDetailSpecsList');

    // Lightbox DOM
    const lightbox = document.getElementById('catLightbox');
    const lightboxImg = document.getElementById('catLightboxImg');
    const lightboxCap = document.getElementById('catLightboxCap');
    const lightboxPrev = document.getElementById('catLbPrev');
    const lightboxNext = document.getElementById('catLbNext');
    const lightboxZoomToggle = document.getElementById('catLbZoom');
    const lightboxClose = document.getElementById('catLbClose');

    let currentGallery = [];
    let currentGalleryIndex = 0;

    categoryTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const selected = tab.dataset.filterCategory || 'all';
            categoryTabs.forEach((btn) => {
                const active = btn.dataset.filterCategory === selected;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            categoryGroups.forEach((group) => {
                const show = selected === 'all' || group.dataset.categoryGroup === selected;
                group.classList.toggle('is-hidden', !show);
            });
        });
    });

    function setStageImage(index) {
        if (!currentGallery.length) {
            return;
        }
        const safeIdx = ((index % currentGallery.length) + currentGallery.length) % currentGallery.length;
        currentGalleryIndex = safeIdx;
        const entry = currentGallery[safeIdx];

        if (modalStageImg) {
            modalStageImg.src = entry.url || '';
            modalStageImg.alt = entry.caption || '';
        }
        if (modalStageCaption) {
            modalStageCaption.textContent = entry.caption || '';
        }

        if (modalThumbs) {
            modalThumbs.querySelectorAll('.cat-thumb').forEach((thumb, idx) => {
                thumb.classList.toggle('is-active', idx === safeIdx);
            });
        }
    }

    function openDetailModal(itemId) {
        const item = itemsById.get(itemId);
        if (!item || !modal) {
            return;
        }

        const galleryList = Array.isArray(item.gallery) && item.gallery.length
            ? item.gallery
            : [{ url: item.image, caption: item.title }];
        currentGallery = galleryList;
        currentGalleryIndex = 0;

        if (modalCategory) {
            modalCategory.textContent = categoryMap.get(item.category) || item.category;
        }
        if (modalPageRef) {
            modalPageRef.textContent = item.page_ref ? `Katalog Referansı: ${item.page_ref}` : 'Dijital Katalog';
        }
        if (modalSubtitle) {
            modalSubtitle.textContent = item.subtitle || '';
            modalSubtitle.hidden = !item.subtitle;
        }
        if (modalTitle) {
            modalTitle.textContent = item.title || '';
        }
        if (modalDesc) {
            modalDesc.textContent = item.description || '';
        }

        if (modalSpecsWrap && modalSpecsList && modalSpecsHeading) {
            const specs = Array.isArray(item.specs) ? item.specs : [];
            modalSpecsList.innerHTML = '';
            if (specs.length) {
                modalSpecsHeading.textContent = item.specs_title || 'TEKNİK BİLGİLER & DETAYLAR';
                specs.forEach((line) => {
                    const li = document.createElement('li');
                    li.textContent = line;
                    modalSpecsList.appendChild(li);
                });
                modalSpecsWrap.hidden = false;
            } else {
                modalSpecsWrap.hidden = true;
            }
        }

        if (modalThumbs && modalGalleryWrap) {
            modalThumbs.innerHTML = '';
            if (galleryList.length > 0) {
                galleryList.forEach((entry, idx) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `cat-thumb${idx === 0 ? ' is-active' : ''}`;
                    btn.setAttribute('aria-label', entry.caption || `Görsel ${idx + 1}`);
                    const img = document.createElement('img');
                    img.src = entry.url || '';
                    img.alt = entry.caption || '';
                    img.loading = 'lazy';
                    btn.appendChild(img);
                    btn.addEventListener('click', () => setStageImage(idx));
                    modalThumbs.appendChild(btn);
                });
                modalGalleryWrap.hidden = false;
            } else {
                modalGalleryWrap.hidden = true;
            }
        }

        setStageImage(0);
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        if (modalClose) {
            modalClose.focus();
        }
    }

    function closeDetailModal() {
        if (!modal || modal.hidden) {
            return;
        }
        modal.hidden = true;
        if (!lightbox || lightbox.hidden) {
            document.body.style.overflow = '';
        }
    }

    function updateLightboxImage() {
        if (!currentGallery.length || !lightboxImg) {
            return;
        }
        const entry = currentGallery[currentGalleryIndex];
        lightboxImg.src = entry.url || '';
        lightboxImg.alt = entry.caption || '';
        lightboxImg.classList.remove('is-zoomed');
        if (lightboxZoomToggle) {
            lightboxZoomToggle.textContent = 'Yakınlaştır (+)';
        }
        if (lightboxCap) {
            lightboxCap.textContent = `${entry.caption || ''} (${currentGalleryIndex + 1} / ${currentGallery.length})`;
        }
    }

    function openLightbox(galleryArray, startIndex) {
        if (!lightbox || !galleryArray.length) {
            return;
        }
        currentGallery = galleryArray;
        currentGalleryIndex = ((startIndex % galleryArray.length) + galleryArray.length) % galleryArray.length;
        updateLightboxImage();
        const showNav = galleryArray.length > 1;
        if (lightboxPrev) {
            lightboxPrev.hidden = !showNav;
        }
        if (lightboxNext) {
            lightboxNext.hidden = !showNav;
        }
        lightbox.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        if (!lightbox || lightbox.hidden) {
            return;
        }
        lightbox.hidden = true;
        if (!modal || modal.hidden) {
            document.body.style.overflow = '';
        }
    }

    function toggleZoomScale() {
        if (!lightboxImg) {
            return;
        }
        const zoomed = lightboxImg.classList.toggle('is-zoomed');
        if (lightboxZoomToggle) {
            lightboxZoomToggle.textContent = zoomed ? 'Uzaklaştır (-)' : 'Yakınlaştır (+)';
        }
    }

    document.querySelectorAll('[data-open-item]').forEach((el) => {
        el.addEventListener('click', (event) => {
            if (event.target.closest('[data-quick-zoom]')) {
                return;
            }
            const itemId = el.dataset.openItem;
            if (itemId) {
                openDetailModal(itemId);
            }
        });
    });

    document.querySelectorAll('[data-quick-zoom]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const itemId = btn.dataset.quickZoom;
            const item = itemsById.get(itemId);
            if (!item) {
                return;
            }
            const gallery = Array.isArray(item.gallery) && item.gallery.length
                ? item.gallery
                : [{ url: item.image, caption: item.title }];
            openLightbox(gallery, 0);
        });
    });

    if (modalClose) {
        modalClose.addEventListener('click', closeDetailModal);
    }

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeDetailModal();
            }
        });
    }

    if (modalStageBox) {
        modalStageBox.addEventListener('click', () => {
            openLightbox(currentGallery, currentGalleryIndex);
        });
    }

    if (modalStageZoom) {
        modalStageZoom.addEventListener('click', () => {
            openLightbox(currentGallery, currentGalleryIndex);
        });
    }

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }

    if (lightbox) {
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });
    }

    if (lightboxImg) {
        lightboxImg.addEventListener('click', toggleZoomScale);
    }

    if (lightboxZoomToggle) {
        lightboxZoomToggle.addEventListener('click', toggleZoomScale);
    }

    if (lightboxPrev) {
        lightboxPrev.addEventListener('click', () => {
            currentGalleryIndex = (currentGalleryIndex - 1 + currentGallery.length) % currentGallery.length;
            updateLightboxImage();
        });
    }

    if (lightboxNext) {
        lightboxNext.addEventListener('click', () => {
            currentGalleryIndex = (currentGalleryIndex + 1) % currentGallery.length;
            updateLightboxImage();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (lightbox && !lightbox.hidden) {
                closeLightbox();
                return;
            }
            if (modal && !modal.hidden) {
                closeDetailModal();
            }
        } else if (lightbox && !lightbox.hidden && currentGallery.length > 1) {
            if (event.key === 'ArrowLeft') {
                currentGalleryIndex = (currentGalleryIndex - 1 + currentGallery.length) % currentGallery.length;
                updateLightboxImage();
            } else if (event.key === 'ArrowRight') {
                currentGalleryIndex = (currentGalleryIndex + 1) % currentGallery.length;
                updateLightboxImage();
            }
        }
    });
})();
