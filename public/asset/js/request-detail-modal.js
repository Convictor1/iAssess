(function () {
    const modal = document.getElementById('requestDetailModal');
    if (!modal) return;

    function openModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        modal.querySelector('.req-modal__dialog').classList.add('req-animate-in');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Close buttons
    modal.addEventListener('click', function (e) {
        if (e.target.matches('[data-req-close]')) {
            closeModal();
        }
        // Clicking outside dialog closes as well
        if (e.target === modal) {
            closeModal();
        }
    });

    // Tabs
    const tabs = modal.querySelectorAll('[data-req-tab]');
    const panels = modal.querySelectorAll('[data-req-panel]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const name = tab.getAttribute('data-req-tab');
            tabs.forEach(function (t) { t.classList.remove('req-tab--active'); });
            tab.classList.add('req-tab--active');
            panels.forEach(function (p) {
                if (p.getAttribute('data-req-panel') === name) {
                    p.classList.add('req-tabpanel--active');
                } else {
                    p.classList.remove('req-tabpanel--active');
                }
            });
        });
    });

    // Public API to open/close from page
    window.RequestDetailModal = {
        open: openModal,
        close: closeModal
    };
})();



