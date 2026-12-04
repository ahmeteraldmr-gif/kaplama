/* ==========================================================================
   DAS KAPLAMA — Sektörler Sayfası Sabit Dizin Scroll-Spy
   ========================================================================== */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var links = Array.prototype.slice.call(document.querySelectorAll('[data-sk-link]'));
        var sections = Array.prototype.slice.call(document.querySelectorAll('[data-sk-section]'));

        if (links.length === 0 || sections.length === 0) {
            return;
        }

        function setActive(id) {
            links.forEach(function (link) {
                var isMatch = link.getAttribute('data-sk-link') === id;
                link.classList.toggle('is-active', isMatch);
                if (isMatch) {
                    link.setAttribute('aria-current', 'true');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            setActive(entry.target.id);
                        }
                    });
                },
                {
                    rootMargin: '-18% 0px -62% 0px',
                    threshold: 0
                }
            );

            sections.forEach(function (section) {
                observer.observe(section);
            });
        }

        links.forEach(function (link) {
            link.addEventListener('click', function () {
                var targetId = link.getAttribute('data-sk-link');
                if (targetId) {
                    setActive(targetId);
                }
            });
        });
    });
})();
