document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.site-nav-toggle');
    const nav = document.getElementById('primary-navigation');

    if (!toggle || !nav) {
        return;
    }

    const setMenuOpen = (isOpen) => {
        nav.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
        setMenuOpen(!isOpen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            setMenuOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (
            nav.classList.contains('is-open') &&
            !nav.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            setMenuOpen(false);
        }
    });
});
