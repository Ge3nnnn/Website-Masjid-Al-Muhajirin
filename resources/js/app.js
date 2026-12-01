function initPrayerCountdown() {
    const countdownEl = document.getElementById('prayer-countdown');
    if (!countdownEl) {
        return;
    }

    const parsedSeconds = Number.parseInt(countdownEl.dataset.initialSeconds ?? '', 10);
    let totalSeconds = Number.isFinite(parsedSeconds) ? parsedSeconds : (1 * 3600) + (24 * 60) + 10;

    const formatClock = (secondsLeft) => {
        const hours = Math.floor(secondsLeft / 3600);
        const minutes = Math.floor((secondsLeft % 3600) / 60);
        const seconds = secondsLeft % 60;

        return [hours, minutes, seconds]
            .map((unit) => String(unit).padStart(2, '0'))
            .join(':');
    };

    countdownEl.textContent = formatClock(totalSeconds);

    const timer = window.setInterval(() => {
        if (totalSeconds > 0) {
            totalSeconds -= 1;
            countdownEl.textContent = formatClock(totalSeconds);
        } else {
            window.clearInterval(timer);
            window.setTimeout(() => window.location.reload(), 1500);
        }
    }, 1000);
}

function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileNav = document.getElementById('mobile-nav');
    if (!toggleBtn || !mobileNav) {
        return;
    }

    const setOpen = (isOpen) => {
        mobileNav.classList.toggle('hidden', !isOpen);
        toggleBtn.setAttribute('aria-expanded', String(isOpen));
        const iconEl = toggleBtn.querySelector('[data-menu-icon]');
        if (iconEl) {
            iconEl.textContent = isOpen ? 'close' : 'menu';
        }
    };

    toggleBtn.addEventListener('click', () => {
        const isCurrentlyHidden = mobileNav.classList.contains('hidden');
        setOpen(isCurrentlyHidden);
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    // Tutup menu seluler saat menekan Escape atau mengetuk di luar header pada perangkat sentuh
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !mobileNav.classList.contains('hidden')) {
            setOpen(false);
            toggleBtn.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (mobileNav.classList.contains('hidden')) {
            return;
        }
        const header = toggleBtn.closest('header');
        if (header && !header.contains(event.target)) {
            setOpen(false);
        }
    });
}

function initProfileTabs() {
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabPanes = document.querySelectorAll('.tab-pane');
    if (!tabButtons.length || !tabPanes.length) {
        return;
    }

    const activateTab = (targetId) => {
        const matchingButton = Array.from(tabButtons).find((btn) => btn.dataset.tabTarget === targetId);
        if (!matchingButton) {
            return;
        }

        tabPanes.forEach((pane) => {
            const isTarget = pane.id === targetId;
            pane.classList.toggle('hidden', !isTarget);
            pane.classList.toggle('flex', isTarget);
        });

        tabButtons.forEach((btn) => {
            const isActive = btn === matchingButton;
            btn.setAttribute('aria-selected', String(isActive));
            btn.classList.toggle('bg-primary', isActive);
            btn.classList.toggle('text-on-primary', isActive);
            btn.classList.toggle('shadow-sm', isActive);
            btn.classList.toggle('bg-surface-container-low', !isActive);
            btn.classList.toggle('text-on-surface-variant', !isActive);
        });
    };

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.tabTarget;
            activateTab(targetId);
            if (targetId && window.history?.replaceState) {
                window.history.replaceState(null, '', `#${targetId}`);
            }
        });
    });

    const initialHash = window.location.hash.replace(/^#/, '');
    if (initialHash) {
        activateTab(initialHash);
    }
}

function initAccordions() {
    const triggers = document.querySelectorAll('[data-accordion-toggle]');
    if (!triggers.length) {
        return;
    }

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.dataset.accordionToggle;
            const item = document.getElementById(targetId);
            if (!item) {
                return;
            }

            const content = item.querySelector('.acc-content');
            const chevron = item.querySelector('.acc-chevron');
            if (!content) {
                return;
            }

            const isHidden = content.classList.contains('hidden');
            content.classList.toggle('hidden', !isHidden);
            trigger.setAttribute('aria-expanded', String(isHidden));

            if (chevron) {
                chevron.classList.toggle('rotate-180', isHidden);
            }
        });
    });
}

function initActivityFilters() {
    const filterButtons = document.querySelectorAll('[data-filter-category]');
    const cards = document.querySelectorAll('[data-activity-category]');
    if (!filterButtons.length || !cards.length) {
        return;
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.filterCategory;

            filterButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('bg-primary', isActive);
                btn.classList.toggle('text-on-primary', isActive);
                btn.classList.toggle('bg-surface-container-low', !isActive);
                btn.classList.toggle('text-on-surface-variant', !isActive);
            });

            cards.forEach((card) => {
                const matches = category === 'all' || card.dataset.activityCategory === category;
                card.classList.toggle('hidden', !matches);
            });
        });
    });
}

function initCopyButtons() {
    const copyButtons = document.querySelectorAll('[data-copy-text]');
    if (!copyButtons.length) {
        return;
    }

    copyButtons.forEach((button) => {
        button.addEventListener('click', async () => {
            const text = button.dataset.copyText;
            const label = button.querySelector('[data-copy-label]');
            if (!text || !navigator.clipboard) {
                return;
            }

            try {
                await navigator.clipboard.writeText(text);
                if (label) {
                    const original = label.textContent;
                    label.textContent = 'Nomor Tersalin!';
                    window.setTimeout(() => {
                        label.textContent = original;
                    }, 1800);
                }
            } catch {
                // Clipboard API unavailable in restricted context
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPrayerCountdown();
    initMobileMenu();
    initProfileTabs();
    initAccordions();
    initActivityFilters();
    initCopyButtons();
});
