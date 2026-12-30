/* MarbleSequence interactive controls (vanilla JS, zero bloat) */

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const initTheme = () => {
    const root = document.documentElement;
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');

    themeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            try {
                localStorage.setItem('ms-theme', next);
            } catch (_) {}
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', next === 'light' ? '#f6f4ef' : '#0b0d10');
            }
        });
    });
};

const initNavigation = () => {
    const megaTrigger = document.querySelector('[data-mega-trigger]');
    const megaPanel = document.getElementById('mega-platform');
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    const mobileNav = document.getElementById('mobile-nav');

    const closeMega = () => {
        if (megaTrigger && megaPanel) {
            megaTrigger.setAttribute('aria-expanded', 'false');
            megaPanel.hidden = true;
        }
    };

    if (megaTrigger && megaPanel) {
        megaTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = megaTrigger.getAttribute('aria-expanded') === 'true';
            megaTrigger.setAttribute('aria-expanded', String(!open));
            megaPanel.hidden = open;
        });

        document.addEventListener('click', (e) => {
            if (!megaPanel.hidden && !megaPanel.contains(e.target) && !megaTrigger.contains(e.target)) {
                closeMega();
            }
        });
    }

    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', () => {
            const open = mobileToggle.getAttribute('aria-expanded') === 'true';
            mobileToggle.setAttribute('aria-expanded', String(!open));
            mobileNav.hidden = open;
        });

        mobileNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileNav.hidden = true;
            });
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMega();
            if (mobileToggle && mobileNav && !mobileNav.hidden) {
                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileNav.hidden = true;
            }
        }
    });
};

const initScrollSpy = () => {
    const navItems = Array.from(document.querySelectorAll('[data-nav-sections]'));
    if (!navItems.length) return;

    const tracked = [];
    navItems.forEach((item) => {
        const ids = (item.getAttribute('data-nav-sections') || '')
            .split(',')
            .map((s) => s.trim())
            .filter(Boolean);
        ids.forEach((id) => {
            const section = document.getElementById(id);
            if (section) {
                tracked.push({ section, item });
            }
        });
    });

    if (!tracked.length) return;

    const setActive = (activeEl) => {
        navItems.forEach((item) => item.classList.remove('is-active'));
        if (activeEl) activeEl.classList.add('is-active');
    };

    let ticking = false;
    const updateActiveNav = () => {
        ticking = false;
        const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
        const headerOffset = 140;

        // Above the first tracked section: keep all scroll-spy links inactive
        const ordered = tracked
            .slice()
            .sort((a, b) => a.section.getBoundingClientRect().top - b.section.getBoundingClientRect().top);

        let activeItem = null;
        for (const entry of ordered) {
            const top = entry.section.getBoundingClientRect().top + scrollTop;
            if (top - headerOffset <= scrollTop) {
                activeItem = entry.item;
            }
        }

        // At bottom of page, highlight the last tracked section's nav item
        if (window.innerHeight + scrollTop >= document.documentElement.scrollHeight - 24) {
            activeItem = ordered[ordered.length - 1].item;
        }

        setActive(activeItem);
    };

    const requestUpdate = () => {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateActiveNav);
        }
    };

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate, { passive: true });
    updateActiveNav();
};

const initTabs = () => {
    document.querySelectorAll('[data-tabs]').forEach((group) => {
        const tabs = Array.from(group.querySelectorAll('[role="tab"]'));
        const activate = (tab) => {
            const targetId = tab.getAttribute('aria-controls');
            tabs.forEach((t) => {
                const isActive = t === tab;
                t.setAttribute('aria-selected', String(isActive));
                t.setAttribute('tabindex', isActive ? '0' : '-1');
                const panelId = t.getAttribute('aria-controls');
                const panel = panelId ? document.getElementById(panelId) : null;
                if (panel) panel.hidden = !isActive;
            });

            const copyBtn = group.querySelector('[data-copy-active]');
            if (copyBtn && targetId) {
                copyBtn.setAttribute('data-copy-target', '#' + targetId);
            }
        };

        tabs.forEach((tab, idx) => {
            tab.addEventListener('click', () => activate(tab));
            tab.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    e.preventDefault();
                    const dir = e.key === 'ArrowRight' ? 1 : -1;
                    const next = tabs[(idx + dir + tabs.length) % tabs.length];
                    activate(next);
                    next.focus();
                }
            });
        });
    });
};

const initCopyButtons = () => {
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const sel = btn.getAttribute('data-copy-target');
            const target = sel ? document.querySelector(sel) : null;
            if (!target) return;
            const text = target.innerText.trim();
            try {
                await navigator.clipboard.writeText(text);
                const label = btn.querySelector('[data-copy-label]');
                if (label) {
                    const prev = label.textContent;
                    label.textContent = 'Copied';
                    setTimeout(() => (label.textContent = prev), 1600);
                }
            } catch (_) {}
        });
    });
};

const initGatewaySimulator = () => {
    const sim = document.querySelector('[data-ms-sim]');
    if (!sim) return;

    const specs = {
        'meta-llama/llama-3.3-70b-instruct': {
            endpoint: '/v1/chat/completions',
            provider: 'Meta',
            format: 'JSON',
            auth: 'Bearer Key',
            hosting: 'External API',
            status: 'Schema Preview',
            response: {
                example_only: true,
                object: 'marble_x1.request_log_schema',
                model: 'meta-llama/llama-3.3-70b-instruct',
                provider: 'Meta',
                license: 'Llama 3.3 Community License',
                endpoint: '/v1/chat/completions',
                hosting: 'external_endpoint',
                api_key_prefix: 'ms_live_••••9a42',
                tracked_fields: ['request_uid', 'model_id', 'endpoint_id', 'status_code', 'latency_ms', 'total_tokens'],
            },
        },
        'mistralai/codestral-22b': {
            endpoint: '/v1/code/completions',
            provider: 'Mistral AI',
            format: 'JSON',
            auth: 'Bearer Key',
            hosting: 'External API',
            status: 'Schema Preview',
            response: {
                example_only: true,
                object: 'marble_x1.request_log_schema',
                model: 'mistralai/codestral-22b',
                provider: 'Mistral AI',
                license: 'MNPL-0.1',
                endpoint: '/v1/code/completions',
                hosting: 'external_endpoint',
                api_key_prefix: 'ms_live_••••3f18',
                tracked_fields: ['request_uid', 'model_id', 'endpoint_id', 'status_code', 'latency_ms', 'total_tokens'],
            },
        },
        'deepseek-ai/deepseek-coder-33b': {
            endpoint: '/v1/code/fim',
            provider: 'DeepSeek',
            format: 'JSON',
            auth: 'Bearer Key',
            hosting: 'External API',
            status: 'Schema Preview',
            response: {
                example_only: true,
                object: 'marble_x1.request_log_schema',
                model: 'deepseek-ai/deepseek-coder-33b',
                provider: 'DeepSeek',
                license: 'DeepSeek Model License',
                endpoint: '/v1/code/fim',
                hosting: 'external_endpoint',
                api_key_prefix: 'ms_live_••••7e01',
                tracked_fields: ['request_uid', 'model_id', 'endpoint_id', 'status_code', 'latency_ms', 'total_tokens'],
            },
        },
    };

    let currentModel = 'meta-llama/llama-3.3-70b-instruct';
    let streamTimer = null;

    const outEl = sim.querySelector('[data-sim-out]');
    const codeBadge = sim.querySelector('[data-sim-code]');
    const sendBtn = sim.querySelector('[data-sim-send]');
    const modelChips = sim.querySelectorAll('[data-sim-model]');
    const modelNames = sim.querySelectorAll('[data-sim-model-name]');
    const endpointNames = sim.querySelectorAll('[data-sim-endpoint-name]');

    const setStat = (key, value) => {
        const el = sim.querySelector(`[data-sim-stat="${key}"]`);
        if (el) el.textContent = value;
    };

    const renderResponse = (instant = false) => {
        if (streamTimer) clearInterval(streamTimer);
        const spec = specs[currentModel];
        const json = JSON.stringify(spec.response, null, 2);

        if (codeBadge) {
            codeBadge.innerHTML = `<span class="text-ok">${spec.status}</span>`;
        }
        setStat('format', spec.format);
        setStat('auth', spec.auth);
        setStat('provider', spec.provider);
        setStat('hosting', spec.hosting);

        if (!outEl) return;
        if (instant || prefersReducedMotion()) {
            outEl.textContent = json;
            return;
        }

        outEl.textContent = '';
        let cursor = 0;
        const chunk = 16;
        if (codeBadge) {
            codeBadge.innerHTML = '<span class="text-warn">recording…</span>';
        }
        streamTimer = setInterval(() => {
            cursor += chunk;
            outEl.textContent = json.slice(0, cursor);
            outEl.scrollTop = outEl.scrollHeight;
            if (cursor >= json.length) {
                clearInterval(streamTimer);
                streamTimer = null;
                if (codeBadge) {
                    codeBadge.innerHTML = `<span class="text-ok">${spec.status}</span>`;
                }
            }
        }, 18);
    };

    const selectModel = (slug) => {
        if (!specs[slug]) return;
        currentModel = slug;
        const spec = specs[slug];
        modelChips.forEach((chip) => {
            chip.setAttribute('aria-pressed', String(chip.getAttribute('data-sim-model') === slug));
        });
        modelNames.forEach((n) => (n.textContent = slug));
        endpointNames.forEach((n) => (n.textContent = spec.endpoint));
        renderResponse(true);
    };

    modelChips.forEach((chip) => {
        chip.addEventListener('click', () => selectModel(chip.getAttribute('data-sim-model')));
    });

    if (sendBtn) {
        sendBtn.addEventListener('click', () => renderResponse(false));
    }

    sim.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'Enter') {
            e.preventDefault();
            renderResponse(false);
        }
    });

    selectModel(currentModel);
};

const initModelTableFilterAndSort = () => {
    const group = document.querySelector('[data-filter-group="models"]');
    const table = document.querySelector('[data-sort-table]');
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const countEl = document.querySelector('[data-filter-count="models"]');

    if (group) {
        const chips = group.querySelectorAll('[data-filter]');
        chips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const filter = chip.getAttribute('data-filter');
                chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
                let visible = 0;
                rows.forEach((row) => {
                    const cat = row.getAttribute('data-category');
                    const show = filter === 'all' || cat === filter;
                    row.classList.toggle('is-hidden-filter', !show);
                    if (show) visible++;
                });
                if (countEl) countEl.textContent = String(visible);
            });
        });
    }

    const headers = table.querySelectorAll('thead th[data-sort-key]');
    headers.forEach((th) => {
        const btn = th.querySelector('button');
        if (!btn) return;
        btn.addEventListener('click', () => {
            const key = th.getAttribute('data-sort-key');
            const type = th.getAttribute('data-sort-type') || 'text';
            const current = th.getAttribute('aria-sort');
            const nextDir = current === 'ascending' ? 'descending' : 'ascending';

            headers.forEach((h) => h.setAttribute('aria-sort', 'none'));
            th.setAttribute('aria-sort', nextDir);

            const sorted = rows.slice().sort((a, b) => {
                const av = a.getAttribute(`data-sort-${key}`) || '';
                const bv = b.getAttribute(`data-sort-${key}`) || '';
                const cmp =
                    type === 'number'
                        ? Number(av) - Number(bv)
                        : av.localeCompare(bv, undefined, { numeric: true });
                return nextDir === 'ascending' ? cmp : -cmp;
            });

            sorted.forEach((r) => tbody.appendChild(r));
        });
    });
};

const initPricingToggle = () => {
    const toggle = document.querySelector('[data-billing-toggle]');
    if (!toggle) return;

    const buttons = toggle.querySelectorAll('[data-billing]');
    const applyBilling = (mode) => {
        buttons.forEach((b) =>
            b.setAttribute('aria-pressed', String(b.getAttribute('data-billing') === mode))
        );
        document.querySelectorAll('[data-price-monthly]').forEach((el) => {
            el.textContent =
                mode === 'annual'
                    ? el.getAttribute('data-price-annual')
                    : el.getAttribute('data-price-monthly');
        });
        document.querySelectorAll('[data-period-monthly]').forEach((el) => {
            el.textContent =
                mode === 'annual'
                    ? el.getAttribute('data-period-annual')
                    : el.getAttribute('data-period-monthly');
        });
        document.querySelectorAll('[data-stripe-plan-link]').forEach((link) => {
            const nextHref =
                mode === 'annual'
                    ? link.getAttribute('data-href-annual')
                    : link.getAttribute('data-href-monthly');
            if (nextHref) link.setAttribute('href', nextHref);
        });
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => applyBilling(btn.getAttribute('data-billing')));
    });
};

const initRevealAndCounters = () => {
    const reveals = document.querySelectorAll('[data-reveal]');
    const counters = document.querySelectorAll('[data-count]');

    if (!('IntersectionObserver' in window) || prefersReducedMotion()) {
        reveals.forEach((el) => el.classList.add('is-revealed'));
        counters.forEach((el) => (el.textContent = el.getAttribute('data-count')));
        return;
    }

    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    reveals.forEach((el) => revealObserver.observe(el));

    const counterObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const raw = el.getAttribute('data-count') || '0';
                const target = parseFloat(raw);
                const decimals = raw.includes('.') ? raw.split('.')[1].length : 0;
                const duration = 900;
                const start = performance.now();

                const tick = (now) => {
                    const p = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - p, 3);
                    const current = target * eased;
                    el.textContent = current.toFixed(decimals);
                    if (p < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = raw;
                    }
                };
                requestAnimationFrame(tick);
                counterObserver.unobserve(el);
            });
        },
        { threshold: 0.35 }
    );
    counters.forEach((el) => counterObserver.observe(el));
};

const initNewsletterForms = () => {
    document.querySelectorAll('[data-newsletter-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const statusEl = form.querySelector('[data-form-status]');
            const emailInput = form.querySelector('input[name="email"]');
            const submitBtn = form.querySelector('button[type="submit"]');
            if (!emailInput || !statusEl) return;

            const email = emailInput.value.trim();
            if (!email) {
                statusEl.textContent = 'Please enter a valid email address.';
                statusEl.className = 'mt-2 min-h-5 text-[0.8rem] text-err';
                return;
            }

            const formspreeUrl = (form.getAttribute('data-formspree-url') || '').trim();
            const payload = {
                email,
                _formspree_handled: Boolean(formspreeUrl),
            };

            if (submitBtn) submitBtn.disabled = true;
            statusEl.textContent = 'Submitting...';
            statusEl.className = 'mt-2 min-h-5 text-[0.8rem] text-muted';

            try {
                const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                const res = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : '',
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : null;
                    statusEl.textContent = firstErr || data.message || 'Please check your input and try again.';
                    statusEl.className = 'mt-2 min-h-5 text-[0.8rem] text-err';
                } else {
                    if (formspreeUrl && data.status === 'subscribed') {
                        try {
                            const fd = new FormData();
                            fd.append('email', email);
                            fd.append('source', 'MarbleSequence Newsletter');
                            await fetch(formspreeUrl, {
                                method: 'POST',
                                body: fd,
                                headers: { Accept: 'application/json' },
                            });
                        } catch (_) {}
                    }
                    statusEl.textContent = data.message || 'Subscribed!';
                    statusEl.className = 'mt-2 min-h-5 text-[0.8rem] text-ok';
                    if (data.status === 'subscribed') emailInput.value = '';
                }
            } catch (_) {
                statusEl.textContent = 'Unable to subscribe right now. Please try again.';
                statusEl.className = 'mt-2 min-h-5 text-[0.8rem] text-err';
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
};

const initContactForms = () => {
    document.querySelectorAll('[data-contact-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            const formspreeUrl = (form.getAttribute('data-formspree-url') || '').trim();
            if (!formspreeUrl) return;

            e.preventDefault();
            const submitBtn = form.querySelector('[data-contact-submit]');
            const successBanner = document.getElementById('contactSuccessBanner');
            const errorBanner = document.getElementById('contactErrorBanner');

            if (successBanner) successBanner.classList.add('hidden');
            if (errorBanner) errorBanner.classList.add('hidden');
            if (submitBtn) submitBtn.disabled = true;

            const fd = new FormData(form);
            fd.append('_formspree_handled', '1');

            try {
                const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                const res = await fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : '',
                    },
                    body: fd,
                });

                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Please check your input and try again.');
                    if (errorBanner) {
                        errorBanner.textContent = msg;
                        errorBanner.classList.remove('hidden');
                    }
                    return;
                }

                // Dual-send to Formspree
                try {
                    const fsData = new FormData();
                    ['name', 'email', 'company', 'role', 'plan_interest', 'office', 'message'].forEach((k) => {
                        const v = fd.get(k);
                        if (v !== null && v !== '') fsData.append(k, String(v));
                    });
                    fsData.append('_subject', 'MarbleSequence Contact Inquiry: ' + (fd.get('name') || 'Visitor'));
                    await fetch(formspreeUrl, {
                        method: 'POST',
                        body: fsData,
                        headers: { Accept: 'application/json' },
                    });
                } catch (_) {}

                if (successBanner) {
                    successBanner.textContent = data.message || 'Your inquiry has been submitted.';
                    successBanner.classList.remove('hidden');
                }
                form.reset();
            } catch (_) {
                if (errorBanner) {
                    errorBanner.textContent = 'Unable to send your inquiry right now. Please try again.';
                    errorBanner.classList.remove('hidden');
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
                if (window.turnstile && typeof window.turnstile.reset === 'function') {
                    window.turnstile.reset();
                }
            }
        });
    });
};

const initCookieNotice = () => {
    const notice = document.getElementById('msCookieNotice');
    if (!notice) return;

    const details = document.getElementById('msCookieDetails');
    const saveBtn = notice.querySelector('[data-cookie-save]');
    const customizeBtn = notice.querySelector('[data-cookie-customize]');
    const prefCheck = document.getElementById('cookiePrefPreferences');
    const analyticsCheck = document.getElementById('cookiePrefAnalytics');

    const storeKey = 'ms-cookie-consent';
    const saveConsent = (state) => {
        try {
            localStorage.setItem(storeKey, JSON.stringify({ ...state, updatedAt: new Date().toISOString() }));
        } catch (_) {}
        const cookieVal = encodeURIComponent(JSON.stringify(state));
        document.cookie = `ms_cookie_consent=${cookieVal}; path=/; max-age=31536000; SameSite=Lax`;
        notice.classList.add('hidden');
    };

    let existing = null;
    try {
        existing = localStorage.getItem(storeKey);
    } catch (_) {}

    if (!existing) {
        notice.classList.remove('hidden');
    }

    notice.querySelector('[data-cookie-accept-all]')?.addEventListener('click', () => {
        saveConsent({ essential: true, preferences: true, analytics: true });
    });

    notice.querySelector('[data-cookie-essential]')?.addEventListener('click', () => {
        saveConsent({ essential: true, preferences: false, analytics: false });
    });

    customizeBtn?.addEventListener('click', () => {
        if (details) details.classList.toggle('hidden');
        if (saveBtn) saveBtn.classList.toggle('hidden');
    });

    saveBtn?.addEventListener('click', () => {
        saveConsent({
            essential: true,
            preferences: Boolean(prefCheck?.checked),
            analytics: Boolean(analyticsCheck?.checked),
        });
    });

    notice.querySelector('[data-cookie-dismiss]')?.addEventListener('click', () => {
        notice.classList.add('hidden');
    });

    document.querySelectorAll('[data-open-cookie-settings]').forEach((btn) => {
        btn.addEventListener('click', () => {
            notice.classList.remove('hidden');
            if (details) details.classList.remove('hidden');
            if (saveBtn) saveBtn.classList.remove('hidden');
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initNavigation();
    initScrollSpy();
    initTabs();
    initCopyButtons();
    initGatewaySimulator();
    initModelTableFilterAndSort();
    initPricingToggle();
    initRevealAndCounters();
    initNewsletterForms();
    initContactForms();
    initCookieNotice();
});
