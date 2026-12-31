/**
 * x64emkei — Public Client-Side Interactions
 * - Windows 10-style loading screen dismissal
 * - Theme management (dark / light)
 * - Responsive mobile drawer navigation
 * - Lightweight publication notifications popover & dismissal persistence
 * - Dynamic project grid category filtering
 * - Optional birthday greeting interaction
 */
(() => {
    const loader = document.getElementById('win10Loader');
    if (!loader) return;

    const getNow = () => (
        typeof performance !== 'undefined' && performance.now
            ? performance.now()
            : Date.now()
    );
    const startTime = getNow();
    const prefersReducedMotion = Boolean(
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );

    const bootKey = loader.getAttribute('data-boot-key') || 'x64emkei_booted';
    const bootVariant = loader.getAttribute('data-boot-variant') || 'portfolio';

    let alreadyBooted = false;
    try {
        alreadyBooted = sessionStorage.getItem(bootKey) === '1';
    } catch (_) {}

    if (alreadyBooted) {
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
        loader.style.display = 'none';
        loader.hidden = true;
        return;
    }

    const maxWaitMs = prefersReducedMotion ? 1200 : 6500;
    let dismissed = false;
    let scheduled = false;

    const dismissLoader = (immediate = false) => {
        if (dismissed) return;
        dismissed = true;
        try {
            sessionStorage.setItem(bootKey, '1');
        } catch (_) {}
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
        if (immediate) {
            loader.style.display = 'none';
            loader.hidden = true;
            return;
        }
        let finalized = false;
        const finalize = () => {
            if (finalized) return;
            finalized = true;
            loader.style.display = 'none';
            loader.hidden = true;
        };
        loader.addEventListener('transitionend', finalize, { once: true });
        window.setTimeout(finalize, prefersReducedMotion ? 160 : 480);
    };

    const computeTargetDuration = (elapsed) => {
        if (prefersReducedMotion) return 200;

        let actualLoadMs = elapsed;
        let uncachedCount = 0;

        try {
            if (typeof performance !== 'undefined' && performance.getEntriesByType) {
                const navEntries = performance.getEntriesByType('navigation');
                const navEntry = navEntries && navEntries.length > 0 ? navEntries[0] : null;
                if (navEntry) {
                    const navLoad = navEntry.loadEventEnd || navEntry.domComplete || elapsed;
                    actualLoadMs = Math.max(elapsed, navLoad);
                }
                const resources = performance.getEntriesByType('resource') || [];
                resources.forEach((r) => {
                    if (typeof r.transferSize === 'number' && r.transferSize > 0) {
                        uncachedCount++;
                    }
                });
            }
        } catch (_) {}

        const jitter = Math.floor(Math.random() * 180);
        const isJournal = bootVariant === 'journal';
        const baseMs = isJournal ? 1150 : 1600;
        const minMs = isJournal ? 1150 : 1650;
        const maxMs = isJournal ? 2100 : 3000;
        const raw = baseMs + Math.round(actualLoadMs * 0.4) + Math.min(480, uncachedCount * 35) + jitter;
        const targetDurationMs = Math.max(minMs, Math.min(maxMs, raw));

        try {
            sessionStorage.setItem(bootKey, '1');
            sessionStorage.setItem(bootKey + '_last_ms', String(targetDurationMs));
        } catch (_) {}

        return targetDurationMs;
    };

    const scheduleDismiss = () => {
        if (scheduled || dismissed) return;
        scheduled = true;
        const elapsed = Math.max(0, getNow() - startTime);
        const targetDurationMs = computeTargetDuration(elapsed);
        const delay = Math.max(0, targetDurationMs - elapsed);
        if (delay === 0) {
            dismissLoader(false);
        } else {
            window.setTimeout(() => dismissLoader(false), delay);
        }
    };

    const waitForLoad = new Promise((resolve) => {
        if (document.readyState === 'complete') {
            resolve();
        } else {
            window.addEventListener('load', resolve, { once: true });
        }
    });

    const waitForFonts = (document.fonts && document.fonts.ready)
        ? Promise.race([
            document.fonts.ready.catch(() => {}),
            new Promise((resolve) => window.setTimeout(resolve, 1400)),
        ])
        : Promise.resolve();

    Promise.all([waitForLoad, waitForFonts]).then(scheduleDismiss);

    window.setTimeout(() => dismissLoader(false), maxWaitMs);

    window.addEventListener('pageshow', (e) => {
        if (e.persisted) dismissLoader(true);
    });
})();

document.addEventListener('DOMContentLoaded', () => {
    // 1. Theme Toggle
    const applyTheme = (theme) => {
        const isLight = theme === 'light';
        document.body.classList.toggle('light-theme', isLight);
        const label = document.getElementById('themeLabel');
        if (label) label.textContent = isLight ? 'Light Mode' : 'Dark Mode';
        try { localStorage.setItem('x64emkei_theme', theme); } catch (_) {}
    };

    try {
        const savedTheme = localStorage.getItem('x64emkei_theme');
        if (savedTheme === 'light' || savedTheme === 'dark') {
            applyTheme(savedTheme);
        }
    } catch (_) {}

    ['themeToggle', 'utilityThemeToggle'].forEach((id) => {
        const btn = document.getElementById(id);
        if (!btn) return;
        btn.addEventListener('click', () => {
            const next = document.body.classList.contains('light-theme') ? 'dark' : 'light';
            applyTheme(next);
        });
    });

    // 2. Mobile Sidebar Drawer
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const closeBtn = document.getElementById('sidebarCloseBtn');

    const setDrawer = (open) => {
        if (!sidebar) return;
        sidebar.classList.toggle('open', open);
        if (backdrop) backdrop.classList.toggle('active', open);
        if (mobileToggle) {
            mobileToggle.classList.toggle('active', open);
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        document.body.classList.toggle('sidebar-locked', open);
    };

    if (mobileToggle) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            setDrawer(!(sidebar && sidebar.classList.contains('open')));
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
    if (backdrop) backdrop.addEventListener('click', () => setDrawer(false));
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) setDrawer(false);
    });

    // 3. Notifications Widget (subtle bell + dismiss persistence by id:updated_at)
    const notifPanel = document.getElementById('notificationsPanel');
    const notifList = document.getElementById('notifPanelList');
    const notifClose = document.getElementById('notifCloseBtn');
    const notifDismissAll = document.getElementById('notifDismissAllBtn');
    const notifToggles = document.querySelectorAll('[data-notif-toggle]');
    const notifBadges = document.querySelectorAll('[data-notif-badge]');
    const STORAGE_KEY = 'x64emkei_dismissed_notifications';

    const getDismissed = () => {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    };

    const saveDismissed = (list) => {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(list.slice(-100))); } catch (_) {}
    };

    const notifKey = (n) => `${n.id}:${n.updated_at || ''}`;

    const escapeHtml = (s) => String(s ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    let currentNotifications = [];
    if (notifPanel) {
        try {
            currentNotifications = JSON.parse(notifPanel.getAttribute('data-notifications') || '[]') || [];
        } catch (_) {
            currentNotifications = [];
        }
    }

    const renderNotifications = () => {
        if (!notifPanel || !notifList) return;
        const dismissed = new Set(getDismissed());
        const visible = currentNotifications.filter((n) => !dismissed.has(notifKey(n)));

        notifBadges.forEach((badge) => {
            if (visible.length > 0) {
                badge.textContent = visible.length > 9 ? '9+' : String(visible.length);
                badge.hidden = false;
            } else {
                badge.hidden = true;
            }
        });

        if (visible.length === 0) {
            notifList.innerHTML = '<div class="notif-empty">You are all caught up. No unread publications or announcements.</div>';
            if (notifDismissAll) notifDismissAll.hidden = true;
            return;
        }

        if (notifDismissAll) notifDismissAll.hidden = false;
        notifList.innerHTML = visible.map((n) => {
            const linkHtml = n.link_url
                ? `<a href="${escapeHtml(n.link_url)}" class="notif-item-link">${escapeHtml(n.link_label || 'Read article')} &rarr;</a>`
                : '';
            return `
                <article class="notif-item" data-notif-key="${escapeHtml(notifKey(n))}">
                    <div class="notif-item-top">
                        <span class="notif-item-label">${escapeHtml(n.label || 'UPDATE')}</span>
                        <span class="notif-item-date">${escapeHtml(n.date || '')}</span>
                    </div>
                    <h4 class="notif-item-title">${escapeHtml(n.title)}</h4>
                    <p class="notif-item-msg">${escapeHtml(n.message)}</p>
                    <div class="notif-item-foot">
                        ${linkHtml}
                        <button type="button" class="notif-item-dismiss" data-dismiss-key="${escapeHtml(notifKey(n))}">Dismiss</button>
                    </div>
                </article>
            `;
        }).join('');
    };

    const setNotifOpen = (open) => {
        if (!notifPanel) return;
        notifPanel.hidden = !open;
        notifToggles.forEach((btn) => btn.setAttribute('aria-expanded', open ? 'true' : 'false'));
    };

    notifToggles.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            setNotifOpen(notifPanel ? notifPanel.hidden : false);
        });
    });

    if (notifClose) notifClose.addEventListener('click', () => setNotifOpen(false));
    if (notifDismissAll) {
        notifDismissAll.addEventListener('click', () => {
            const next = new Set(getDismissed());
            currentNotifications.forEach((n) => next.add(notifKey(n)));
            saveDismissed(Array.from(next));
            renderNotifications();
        });
    }

    if (notifList) {
        notifList.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dismiss-key]');
            if (!btn) return;
            const key = btn.getAttribute('data-dismiss-key');
            const next = new Set(getDismissed());
            next.add(key);
            saveDismissed(Array.from(next));
            renderNotifications();
        });
    }

    document.addEventListener('click', (e) => {
        if (notifPanel && !notifPanel.hidden && !notifPanel.contains(e.target) && !e.target.closest('[data-notif-toggle]')) {
            setNotifOpen(false);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setDrawer(false);
            setNotifOpen(false);
        }
    });

    renderNotifications();

    // 4. Dynamic Project Grid Filter
    document.querySelectorAll('[data-project-filter]').forEach((tab) => {
        tab.addEventListener('click', () => {
            const filter = tab.getAttribute('data-project-filter') || 'all';
            const section = tab.closest('.dyn-project-grid');
            if (!section) return;
            section.querySelectorAll('[data-project-filter]').forEach((t) => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            section.querySelectorAll('[data-project-item]').forEach((card) => {
                const cat = card.getAttribute('data-project-category') || '';
                card.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
            });
        });
    });

    // 5. Optional Birthday Greeting Interaction
    const birthdayPoke = document.querySelector('[data-birthday-poke]');
    const birthdayResponse = document.querySelector('[data-birthday-response]');
    if (birthdayPoke && birthdayResponse) {
        birthdayPoke.addEventListener('click', () => {
            birthdayResponse.textContent = 'Thank you for the birthday greeting!';
            birthdayPoke.disabled = true;
            birthdayPoke.textContent = 'Sent';
        }, { once: true });
    }

    // 6. Journal Focused Category & Archive Dropdowns
    const journalDropTriggers = Array.from(document.querySelectorAll('[data-journal-dropdown]'));
    const closeJournalDropdowns = (exceptId = null) => {
        journalDropTriggers.forEach((btn) => {
            const targetId = btn.getAttribute('aria-controls');
            if (!targetId || targetId === exceptId) return;
            const panel = document.getElementById(targetId);
            if (panel) panel.hidden = true;
            btn.setAttribute('aria-expanded', 'false');
        });
    };

    if (journalDropTriggers.length > 0) {
        journalDropTriggers.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const targetId = btn.getAttribute('aria-controls');
                const panel = targetId ? document.getElementById(targetId) : null;
                if (!panel) return;
                const willOpen = panel.hidden;
                closeJournalDropdowns(willOpen ? targetId : null);
                panel.hidden = !willOpen;
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.journal-dropdown')) {
                closeJournalDropdowns();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeJournalDropdowns();
            }
        });
    }

    // 7. Journal Multi-Mode Feed Display Organization (List / Grid / Compact)
    const journalFeeds = Array.from(document.querySelectorAll('[data-journal-feed]'));
    const journalViewBtns = Array.from(document.querySelectorAll('[data-journal-view]'));
    const JOURNAL_VIEW_KEY = 'x64emkei_journal_view';
    const ALLOWED_VIEWS = ['list', 'grid', 'compact'];

    if (journalFeeds.length > 0 && journalViewBtns.length > 0) {
        const applyJournalView = (mode, persist = true) => {
            const safeMode = ALLOWED_VIEWS.includes(mode) ? mode : 'list';
            journalFeeds.forEach((feed) => {
                feed.setAttribute('data-view', safeMode);
            });
            journalViewBtns.forEach((btn) => {
                const isActive = btn.getAttribute('data-journal-view') === safeMode;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
            if (persist) {
                try {
                    localStorage.setItem(JOURNAL_VIEW_KEY, safeMode);
                } catch (_) { /* ignore storage errors */ }
            }
        };

        let savedView = 'list';
        try {
            const stored = localStorage.getItem(JOURNAL_VIEW_KEY);
            if (stored && ALLOWED_VIEWS.includes(stored)) {
                savedView = stored;
            }
        } catch (_) { /* ignore storage errors */ }
        applyJournalView(savedView, false);

        journalViewBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                applyJournalView(btn.getAttribute('data-journal-view') || 'list', true);
            });
        });
    }

    // 8. Journal Web Browser Notifications (Native Notifications API for Article Updates)
    const browserNotifBtns = Array.from(document.querySelectorAll('[data-journal-browser-notif]'));
    const browserNotifStatusEls = Array.from(document.querySelectorAll('[data-journal-notif-status]'));
    const BROWSER_NOTIF_OPTIN_KEY = 'x64emkei_journal_browser_notif';
    const BROWSER_NOTIF_SEEN_KEY = 'x64emkei_journal_seen_browser_notifs';

    if (browserNotifBtns.length > 0) {
        const supportsBrowserNotif = typeof window !== 'undefined' && 'Notification' in window;

        const getOptIn = () => {
            try { return localStorage.getItem(BROWSER_NOTIF_OPTIN_KEY) === '1'; } catch (_) { return false; }
        };
        const setOptIn = (enabled) => {
            try { localStorage.setItem(BROWSER_NOTIF_OPTIN_KEY, enabled ? '1' : '0'); } catch (_) {}
        };
        const getSeenIds = () => {
            try {
                const raw = localStorage.getItem(BROWSER_NOTIF_SEEN_KEY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (_) { return []; }
        };
        const saveSeenIds = (ids) => {
            try { localStorage.setItem(BROWSER_NOTIF_SEEN_KEY, JSON.stringify(ids.slice(-50))); } catch (_) {}
        };

        const setStatusText = (msg) => {
            browserNotifStatusEls.forEach((el) => { el.textContent = msg; });
        };

        const updateBrowserNotifUI = () => {
            if (!supportsBrowserNotif) {
                browserNotifBtns.forEach((btn) => {
                    btn.disabled = true;
                    btn.classList.remove('is-enabled');
                    btn.setAttribute('aria-pressed', 'false');
                    const lbl = btn.querySelector('[data-journal-notif-label]');
                    if (lbl) lbl.textContent = 'Alerts Unsupported';
                });
                setStatusText('Browser notifications are not supported in this browser.');
                return;
            }

            const perm = Notification.permission;
            const active = perm === 'granted' && getOptIn();

            browserNotifBtns.forEach((btn) => {
                btn.disabled = (perm === 'denied');
                btn.classList.toggle('is-enabled', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                const lbl = btn.querySelector('[data-journal-notif-label]');
                if (lbl) {
                    if (perm === 'denied') {
                        lbl.textContent = 'Alerts Blocked';
                    } else if (active) {
                        lbl.textContent = 'Alerts Active';
                    } else {
                        lbl.textContent = btn.classList.contains('journal-alert-btn-full')
                            ? 'Enable Article Alerts'
                            : 'Article Alerts';
                    }
                }
            });

            if (perm === 'denied') {
                setStatusText('Notifications are blocked in your browser site settings.');
            } else if (active) {
                setStatusText('Active — you will be alerted when new articles are published.');
            } else {
                setStatusText('');
            }
        };

        const pollJournalNotifications = async (seedOnly = false) => {
            if (!supportsBrowserNotif || Notification.permission !== 'granted' || !getOptIn()) return;
            try {
                const res = await fetch('/api/notifications', { headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const payload = await res.json();
                const items = Array.isArray(payload.data) ? payload.data : [];
                const articleItems = items.filter((item) => (
                    item.source_publication === 'journal' || item.type === 'publication'
                ));

                const seen = new Set(getSeenIds());
                if (seedOnly && seen.size === 0) {
                    articleItems.forEach((item) => seen.add(String(item.id) + ':' + String(item.updated_at || '')));
                    saveSeenIds(Array.from(seen));
                    return;
                }

                const fresh = articleItems.filter((item) => !seen.has(String(item.id) + ':' + String(item.updated_at || '')));
                fresh.slice(0, 2).forEach((item) => {
                    const key = String(item.id) + ':' + String(item.updated_at || '');
                    seen.add(key);
                    const n = new Notification('x64emkei Journal: ' + (item.title || 'New Article'), {
                        body: item.message || 'A new article has been published on x64emkei Journal.',
                        tag: 'x64emkei-journal-' + item.id,
                    });
                    n.onclick = () => {
                        window.focus();
                        if (item.link_url) {
                            window.location.href = item.link_url;
                        }
                        n.close();
                    };
                });
                if (fresh.length > 0) {
                    saveSeenIds(Array.from(seen));
                }
            } catch (_) { /* ignore transient network errors */ }
        };

        browserNotifBtns.forEach((btn) => {
            btn.addEventListener('click', async () => {
                if (!supportsBrowserNotif) return;

                if (Notification.permission === 'granted' && getOptIn()) {
                    setOptIn(false);
                    updateBrowserNotifUI();
                    setStatusText('Browser article alerts paused.');
                    return;
                }

                let perm = Notification.permission;
                if (perm === 'default') {
                    try {
                        perm = await Notification.requestPermission();
                    } catch (_) {
                        perm = 'denied';
                    }
                }

                if (perm === 'granted') {
                    setOptIn(true);
                    updateBrowserNotifUI();
                    try {
                        const welcome = new Notification('x64emkei | Journal Alerts Enabled', {
                            body: 'You will receive browser alerts whenever new Journal articles are published.',
                            tag: 'x64emkei-journal-welcome',
                        });
                        welcome.onclick = () => { window.focus(); welcome.close(); };
                    } catch (_) {}
                    pollJournalNotifications(true);
                } else {
                    setOptIn(false);
                    updateBrowserNotifUI();
                }
            });
        });

        updateBrowserNotifUI();
        if (supportsBrowserNotif && Notification.permission === 'granted' && getOptIn()) {
            pollJournalNotifications(false);
            window.setInterval(() => {
                if (document.visibilityState === 'visible') {
                    pollJournalNotifications(false);
                }
            }, 300000);
        }
    }

    // 9. Journal Article Section Outline (2-Column Rail Table of Contents)
    const articleProse = document.querySelector('[data-article-prose]');
    const tocWrap = document.querySelector('[data-article-toc-wrap]');
    const tocList = document.querySelector('[data-article-toc]');
    if (articleProse && tocWrap && tocList) {
        const headings = Array.from(articleProse.querySelectorAll('h2, h3'));
        if (headings.length > 0) {
            const usedIds = new Set();
            headings.forEach((h, idx) => {
                let id = h.getAttribute('id');
                if (!id) {
                    const base = (h.textContent || 'section')
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '') || ('section-' + (idx + 1));
                    id = base;
                    let n = 2;
                    while (usedIds.has(id) || document.getElementById(id)) {
                        id = base + '-' + n++;
                    }
                    h.setAttribute('id', id);
                }
                usedIds.add(id);

                const li = document.createElement('li');
                if (h.tagName.toLowerCase() === 'h3') li.className = 'is-sub';
                const a = document.createElement('a');
                a.href = '#' + id;
                a.textContent = (h.textContent || '').trim();
                li.appendChild(a);
                tocList.appendChild(li);
            });
            tocWrap.hidden = false;
        }
    }
});
