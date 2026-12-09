document.addEventListener('DOMContentLoaded', () => {
    const filterForm = document.getElementById('training-filter-panel');
    const mobileToggle = document.querySelector('.filter-mobile-toggle');

    if (mobileToggle && filterForm) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = filterForm.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (filterForm) {
        const autoSubmitControls = filterForm.querySelectorAll('[data-auto-submit="true"]');
        autoSubmitControls.forEach((control) => {
            control.addEventListener('change', () => {
                filterForm.submit();
            });
        });
    }
});
