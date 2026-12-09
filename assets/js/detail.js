document.addEventListener('DOMContentLoaded', () => {
    // Accessible tabs for training information
    const tabList = document.querySelector('.detail-tablist');
    if (tabList) {
        const tabs = Array.from(tabList.querySelectorAll('[role="tab"]'));
        const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));

        const activateTab = (targetTab, shouldFocus = false) => {
            tabs.forEach((tab, index) => {
                const isSelected = tab === targetTab;
                tab.classList.toggle('is-active', isSelected);
                tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                tab.setAttribute('tabindex', isSelected ? '0' : '-1');

                const panel = panels[index];
                if (panel) {
                    panel.classList.toggle('is-active', isSelected);
                    panel.hidden = !isSelected;
                }
            });

            if (shouldFocus) {
                targetTab.focus();
            }
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab, false));

            tab.addEventListener('keydown', (event) => {
                let nextIndex = null;
                if (event.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                }

                if (nextIndex !== null) {
                    event.preventDefault();
                    activateTab(tabs[nextIndex], true);
                }
            });
        });
    }

    // Live price estimate in sidebar form
    const priceElement = document.querySelector('.sidebar-card__price');
    const qtyInput = document.getElementById('sb-jumlah-peserta');
    const totalEl = document.getElementById('sb-total-estimate');

    if (priceElement && qtyInput && totalEl) {
        const unitPrice = parseInt(priceElement.dataset.unitPrice || '0', 10);
        if (unitPrice > 0) {
            const updateEstimate = () => {
                const qty = Math.max(1, Math.min(100, parseInt(qtyInput.value || '1', 10) || 1));
                const formatted = new Intl.NumberFormat('id-ID').format(unitPrice * qty);
                totalEl.textContent = `Rp ${formatted}`;
            };

            qtyInput.addEventListener('input', updateEstimate);
            qtyInput.addEventListener('change', updateEstimate);
        }
    }

    // Prevent double-submission on sidebar form
    const sidebarForm = document.querySelector('.sidebar-reg-form');
    if (sidebarForm) {
        let isSidebarSubmitting = false;
        sidebarForm.addEventListener('submit', (event) => {
            if (isSidebarSubmitting) {
                event.preventDefault();
                return;
            }
            if (!sidebarForm.checkValidity()) {
                return;
            }
            isSidebarSubmitting = true;
            const submitBtn = sidebarForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim...';
            }
        });
    }
});
