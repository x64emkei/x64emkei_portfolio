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

    let alreadyBooted = false;
    try {
        alreadyBooted = sessionStorage.getItem('x64emkei_booted') === '1';
    } catch (_) {}

    const maxWaitMs = prefersReducedMotion ? 1200 : 6500;
    let dismissed = false;
    let scheduled = false;

    const dismissLoader = (immediate = false) => {
        if (dismissed) return;
        dismissed = true;
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
        if (immediate) {
            loader.hidden = true;
            return;
        }
        let finalized = false;
        const finalize = () => {
            if (finalized) return;
            finalized = true;
            loader.hidden = true;
        };
        loader.addEventListener('transitionend', finalize, { once: true });
        window.setTimeout(finalize, prefersReducedMotion ? 160 : 380);
    };

    const computeTargetDuration = (elapsed) => {
        if (prefersReducedMotion) return 200;

        let actualLoadMs = elapsed;
        let uncachedCount = 0;
        let cachedCount = 0;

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
                    if (typeof r.transferSize === 'number') {
                        if (r.transferSize > 0) {
                            uncachedCount++;
                        } else if (typeof r.encodedBodySize === 'number' && r.encodedBodySize > 0) {
                            cachedCount++;
                        }
                    }
                });
            }
        } catch (_) {}

        const isWarmCached = alreadyBooted && (cachedCount >= uncachedCount || uncachedCount <= 2);
        let targetDurationMs;

        if (isWarmCached) {
            const jitter = Math.floor(Math.random() * 140);
            const raw = 1000 + Math.round(actualLoadMs * 0.35) + Math.min(420, uncachedCount * 35) + jitter;
            targetDurationMs = Math.max(1050, Math.min(1900, raw));
        } else {
            const jitter = Math.floor(Math.random() * 180);
            const raw = 1600 + Math.round(actualLoadMs * 0.45) + Math.min(560, uncachedCount * 40) + jitter;
            targetDurationMs = Math.max(1650, Math.min(3000, raw));
        }

        try {
            sessionStorage.setItem('x64emkei_booted', '1');
            sessionStorage.setItem('x64emkei_last_boot_ms', String(targetDurationMs));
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
});
