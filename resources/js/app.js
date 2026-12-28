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
    if (!navItems.length || !('IntersectionObserver' in window)) return;

    const sectionMap = new Map();
    navItems.forEach((item) => {
        const ids = (item.getAttribute('data-nav-sections') || '')
            .split(',')
            .map((s) => s.trim())
            .filter(Boolean);
        ids.forEach((id) => {
            const section = document.getElementById(id);
            if (section) sectionMap.set(section, item);
        });
    });

    if (sectionMap.size === 0) return;

    const setActive = (activeEl) => {
        navItems.forEach((item) => item.classList.remove('is-active'));
        if (activeEl) activeEl.classList.add('is-active');
    };

    const observer = new IntersectionObserver(
        (entries) => {
            const visible = entries
                .filter((e) => e.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
            if (visible.length > 0) {
                const targetNav = sectionMap.get(visible[0].target);
                if (targetNav) setActive(targetNav);
            }
        },
        {
            rootMargin: '-25% 0px -55% 0px',
            threshold: [0.1, 0.3, 0.6],
        }
    );

    sectionMap.forEach((_, section) => observer.observe(section));

    window.addEventListener('scroll', () => {
        if (window.scrollY < 160) {
            navItems.forEach((item) => item.classList.remove('is-active'));
        }
    }, { passive: true });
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
        'ms-llama-3.3-70b-v2': {
            endpoint: '/v1/chat/completions',
            version: 'v2.4.1',
            latency: '138 ms',
            tps: '164 tok/s',
            owner: 'Core Inference Team',
            status: '200 OK',
            response: {
                id: 'req_ms_01JFQ8K9V2X4M',
                object: 'gateway.inference.record',
                model: 'ms-llama-3.3-70b-v2',
                model_version: 'v2.4.1',
                endpoint: '/v1/chat/completions',
                api_key_prefix: 'ms_live_••••9a42',
                serving_runtime: 'TensorRT-LLM / Triton',
                usage: { prompt_tokens: 48, completion_tokens: 186, total_tokens: 234 },
                telemetry: { latency_ms: 138, status_code: 200, environment: 'production' },
                status: 'recorded',
            },
        },
        'ms-nemotron-49b-v1': {
            endpoint: '/v1/reasoning/completions',
            version: 'v1.8.0',
            latency: '154 ms',
            tps: '142 tok/s',
            owner: 'Platform Architecture',
            status: '200 OK',
            response: {
                id: 'req_ms_01JFQ8M4P8R2D',
                object: 'gateway.inference.record',
                model: 'ms-nemotron-49b-v1',
                model_version: 'v1.8.0',
                endpoint: '/v1/reasoning/completions',
                api_key_prefix: 'ms_live_••••3f18',
                serving_runtime: 'Containerized Serving',
                usage: { prompt_tokens: 62, completion_tokens: 214, total_tokens: 276 },
                telemetry: { latency_ms: 154, status_code: 200, environment: 'production' },
                status: 'recorded',
            },
        },
        'ms-mistral-codestral-22b': {
            endpoint: '/v1/code/completions',
            version: 'v2.1.3',
            latency: '96 ms',
            tps: '218 tok/s',
            owner: 'Developer Platform',
            status: '200 OK',
            response: {
                id: 'req_ms_01JFQ8N9T1C6H',
                object: 'gateway.inference.record',
                model: 'ms-mistral-codestral-22b',
                model_version: 'v2.1.3',
                endpoint: '/v1/code/completions',
                api_key_prefix: 'ms_live_••••7e01',
                serving_runtime: 'TensorRT-LLM',
                usage: { prompt_tokens: 112, completion_tokens: 148, total_tokens: 260 },
                telemetry: { latency_ms: 96, status_code: 200, environment: 'production' },
                status: 'recorded',
            },
        },
    };

    let currentModel = 'ms-llama-3.3-70b-v2';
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
        setStat('latency', spec.latency);
        setStat('tps', spec.tps);
        setStat('version', spec.version);
        setStat('state', 'Active');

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

const initChatbot = () => {
    const root = document.querySelector('[data-chatbot]');
    if (!root) return;

    const toggle = document.getElementById('msChatbotToggle');
    const panel = document.getElementById('msChatbotPanel');
    const closeBtn = root.querySelector('[data-chatbot-close]');
    const messages = document.getElementById('msChatbotMessages');
    const form = document.getElementById('msChatbotForm');
    const input = document.getElementById('msChatbotInput');
    if (!toggle || !panel || !messages || !form || !input) return;

    const replyFor = (query) => {
        const q = query.toLowerCase();
        if (q.includes('product') || q.includes('nvidia') || q.includes('module') || q.includes('overview')) {
            return 'MarbleSequence includes 6 core modules: Model Registry, API Endpoint Management, API Key Management, Inference Request History, Configuration Management, and Analytics. Explore the full architecture on <a href="/product" class="underline text-accent-ink">Product</a>.';
        }
        if (q.includes('price') || q.includes('pricing') || q.includes('plan') || q.includes('stripe') || q.includes('cost')) {
            return 'We offer 3 plans: Developer ($0), Model Endpoint Management ($149/mo or $119/mo annual), and Enterprise ($499/mo or $399/mo annual). Checkout with Stripe Sandbox on <a href="/pricing" class="underline text-accent-ink">Pricing</a>.';
        }
        if (q.includes('office') || q.includes('address') || q.includes('phone') || q.includes('kandy') || q.includes('san francisco')) {
            return 'USA HQ: 101 California Street, San Francisco, CA 94111 (+1 415 104 0247).<br>Sri Lanka: No. 42, Peradeniya Road, Kandy 20000 (+94 81 083 0247). See <a href="/company#offices" class="underline text-accent-ink">Global Offices</a>.';
        }
        if (q.includes('api') || q.includes('security') || q.includes('rbac') || q.includes('key') || q.includes('role')) {
            return 'API keys are SHA-256 hashed with masked prefixes. Access is governed by 4 RBAC roles (Administrator, ML Engineer, Developer, Viewer) with CSRF and Turnstile security. See <a href="/workflows" class="underline text-accent-ink">Workflows</a>.';
        }
        if (q.includes('login') || q.includes('dashboard') || q.includes('console') || q.includes('sign in') || q.includes('register')) {
            return 'You can access the console or create an account (with Email or Google Sign-In) in a new tab: <a href="/login" target="_blank" rel="noopener noreferrer" class="underline text-accent-ink">Sign In</a> or <a href="/register" target="_blank" rel="noopener noreferrer" class="underline text-accent-ink">Create Account</a>.';
        }
        if (q.includes('contact') || q.includes('sales') || q.includes('demo') || q.includes('support') || q.includes('email')) {
            return 'Reach our engineering and enterprise sales teams through the <a href="/contact" class="underline text-accent-ink">Contact page</a> or email enterprise@marblesequence.com.';
        }
        return 'Thanks for reaching out! You can explore our <a href="/product" class="underline text-accent-ink">Product</a>, check <a href="/pricing" class="underline text-accent-ink">Pricing</a>, or send your question directly on the <a href="/contact" class="underline text-accent-ink">Contact page</a>.';
    };

    const appendMsg = (html, isUser = false) => {
        const bubble = document.createElement('div');
        bubble.className = isUser
            ? 'ml-8 rounded-xl rounded-tr-sm bg-accent px-3.5 py-2.5 text-on-accent leading-relaxed'
            : 'mr-4 rounded-xl rounded-tl-sm border border-line bg-bg-raised px-3.5 py-2.5 text-text leading-relaxed';
        if (isUser) {
            bubble.textContent = html;
        } else {
            bubble.innerHTML = html;
        }
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
    };

    const setOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        if (open) input.focus();
    };

    toggle.addEventListener('click', () => {
        setOpen(panel.classList.contains('hidden'));
    });
    if (closeBtn) {
        closeBtn.addEventListener('click', () => setOpen(false));
    }

    const handleSend = (text) => {
        const cleaned = text.trim();
        if (!cleaned) return;
        appendMsg(cleaned, true);
        setTimeout(() => appendMsg(replyFor(cleaned), false), 160);
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        handleSend(input.value);
        input.value = '';
    });

    root.querySelectorAll('[data-chat-prompt]').forEach((chip) => {
        chip.addEventListener('click', () => {
            handleSend(chip.getAttribute('data-chat-prompt') || '');
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) {
            setOpen(false);
        }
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
    initChatbot();
    initCookieNotice();
});
