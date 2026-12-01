document.addEventListener('DOMContentLoaded', () => {
    const jumpLinks = document.querySelectorAll('[data-tech-jump]');
    const sections = document.querySelectorAll('[data-tech-section]');

    if (jumpLinks.length === 0 || sections.length === 0) {
        return;
    }

    const setActiveLink = (slug) => {
        jumpLinks.forEach((link) => {
            const isMatch = link.getAttribute('data-tech-jump') === slug;
            link.classList.toggle('is-active', isMatch);
            if (isMatch) {
                link.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const slug = entry.target.getAttribute('id');
                    if (slug) {
                        setActiveLink(slug);
                    }
                }
            });
        }, {
            rootMargin: '-32% 0px -58% 0px',
            threshold: 0,
        });

        sections.forEach((section) => observer.observe(section));
    }

    jumpLinks.forEach((link) => {
        link.addEventListener('click', () => {
            const slug = link.getAttribute('data-tech-jump');
            if (slug) {
                setActiveLink(slug);
            }
        });
    });
});
