/* MarbleSequence Dashboard interaction logic */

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
    const mobileCloseBtn = document.getElementById('mobileSidebarCloseBtn');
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
    if (mobileCloseBtn) {
        mobileCloseBtn.addEventListener('click', closeMobileSidebar);
    }
    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', closeMobileSidebar);
    }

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

    // Global live search dropdown (Ctrl/Cmd + K)
    const searchForm = document.querySelector('[data-global-search-form]');
    const searchInput = document.getElementById('globalSearchInput');
    const searchResults = document.getElementById('globalSearchResults');
    const hideSearchResults = () => {
        if (searchResults) searchResults.hidden = true;
    };

    const escapeHtml = (str) =>
        String(str).replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[ch]));

    if (searchForm && searchInput && searchResults) {
        const searchUrl = searchForm.getAttribute('data-search-url') || '/dashboard/search';
        let timer = null;
        let activeAbort = null;

        const renderSection = (label, items) => {
            if (!items || !items.length) return '';
            const rows = items
                .map(
                    (it) =>
                        `<a href="${escapeHtml(it.url)}" class="flex items-center justify-between gap-2 px-3 py-2 text-[0.8rem] hover:bg-[var(--surface-sunken)] transition-colors">
                            <span class="font-medium text-[var(--text-primary)] truncate">${escapeHtml(it.title)}</span>
                            <span class="font-mono text-[0.7rem] text-[var(--text-tertiary)] shrink-0">${escapeHtml(it.meta)}</span>
                        </a>`
                )
                .join('');
            return `<div class="border-b border-[var(--border-subtle)] last:border-0">
                <p class="px-3 pt-2 pb-1 text-[0.65rem] font-bold uppercase tracking-wider text-[var(--text-tertiary)]">${escapeHtml(label)}</p>
                ${rows}
            </div>`;
        };

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim();
            if (timer) clearTimeout(timer);
            if (q.length < 2) {
                hideSearchResults();
                return;
            }
            timer = setTimeout(async () => {
                if (activeAbort) activeAbort.abort();
                activeAbort = new AbortController();
                try {
                    const res = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
                        headers: { Accept: 'application/json' },
                        signal: activeAbort.signal,
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.total === 0) {
                        searchResults.innerHTML = `<div class="px-4 py-3 text-[0.8rem] text-[var(--text-tertiary)]">No matches for "${escapeHtml(q)}".</div>`;
                    } else {
                        searchResults.innerHTML =
                            renderSection('Models', data.models) +
                            renderSection('API Endpoints', data.endpoints) +
                            renderSection('API Keys', data.keys) +
                            renderSection('Configurations', data.configs) +
                            renderSection('Inference Requests', data.requests) +
                            `<a href="${searchUrl}?q=${encodeURIComponent(q)}" class="block bg-[var(--surface-sunken)] px-3 py-2 text-center text-[0.76rem] font-semibold text-primary-600 dark:text-primary-400 hover:underline">View all ${data.total} results</a>`;
                    }
                    searchResults.hidden = false;
                } catch (_) {}
            }, 220);
        });
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown-wrap]')) {
            closeAllDropdowns();
        }
        if (searchForm && !searchForm.contains(e.target)) {
            hideSearchResults();
        }
    });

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
            hideSearchResults();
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
