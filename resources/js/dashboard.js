/* MarbleSequence Dashboard — Dreams Core interaction logic */

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const shell = document.getElementById('appShell');
    const sidebar = document.getElementById('appSidebar');
    const mobileBackdrop = document.getElementById('sidebarBackdrop');

    // Theme toggle (light default, dark optional)
    document.querySelectorAll('[data-admin-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            root.style.colorScheme = next;
            try {
                localStorage.setItem('ms-admin-theme', next);
            } catch (_) {}
        });
    });

    // Desktop sidebar collapse toggle
    const collapseBtn = document.getElementById('sidebarCollapseBtn');
    if (collapseBtn && shell) {
        try {
            if (localStorage.getItem('ms-sidebar-collapsed') === '1') {
                shell.classList.add('is-collapsed');
            }
        } catch (_) {}

        collapseBtn.addEventListener('click', () => {
            const collapsed = shell.classList.toggle('is-collapsed');
            try {
                localStorage.setItem('ms-sidebar-collapsed', collapsed ? '1' : '0');
            } catch (_) {}
        });
    }

    // Mobile sidebar off-canvas drawer
    const mobileBtn = document.getElementById('mobileSidebarBtn');
    const closeMobileSidebar = () => {
        if (sidebar) sidebar.classList.remove('is-mobile-open');
        if (mobileBackdrop) mobileBackdrop.hidden = true;
    };
    if (mobileBtn && sidebar) {
        mobileBtn.addEventListener('click', () => {
            const open = sidebar.classList.toggle('is-mobile-open');
            if (mobileBackdrop) mobileBackdrop.hidden = !open;
        });
    }
    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', closeMobileSidebar);
    }

    // Favorites panel collapse
    document.querySelectorAll('[data-fav-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            panel.hidden = expanded;
        });
    });

    // Dropdown menus (Quick Create, User Menu)
    const closeAllDropdowns = () => {
        document.querySelectorAll('[data-dropdown-panel]').forEach((p) => (p.hidden = true));
        document.querySelectorAll('[data-dropdown-trigger]').forEach((t) =>
            t.setAttribute('aria-expanded', 'false')
        );
    };

    document.querySelectorAll('[data-dropdown-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = trigger.getAttribute('aria-controls');
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;
            const wasOpen = !panel.hidden;
            closeAllDropdowns();
            if (!wasOpen) {
                panel.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-wrap]')) {
            closeAllDropdowns();
        }
    });

    // Global search shortcut (Ctrl/Cmd + K)
    const searchInput = document.getElementById('globalSearchInput');
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            if (searchInput) {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        }
        if (e.key === 'Escape') {
            closeAllDropdowns();
            closeMobileSidebar();
            document.querySelectorAll('.dc-modal-backdrop').forEach((m) => (m.hidden = true));
        }
    });

    // Modals
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modalId = btn.getAttribute('data-modal-open');
            const modal = modalId ? document.getElementById(modalId) : null;
            if (modal) {
                closeAllDropdowns();
                modal.hidden = false;
                const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea');
                if (firstInput) firstInput.focus();
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.dc-modal-backdrop');
            if (modal) modal.hidden = true;
        });
    });

    document.querySelectorAll('.dc-modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) {
                backdrop.hidden = true;
            }
        });
    });

    // Copy buttons
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text);
                const prev = btn.textContent;
                btn.textContent = 'Copied';
                setTimeout(() => (btn.textContent = prev), 1500);
            } catch (_) {}
        });
    });
});
