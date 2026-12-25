import './bootstrap';

function bindDrawer(drawerId, openIds, closeIds) {
    const drawer = document.getElementById(drawerId);
    if (!drawer) {
        return;
    }

    openIds.forEach((id) => {
        document.getElementById(id)?.addEventListener('click', () => {
            drawer.hidden = false;
        });
    });

    closeIds.forEach((id) => {
        document.getElementById(id)?.addEventListener('click', () => {
            drawer.hidden = true;
        });
    });
}

window.GyanPathPagination = {
    render(container, meta, onPageChange, labels = {}) {
        if (!container || !meta || !meta.total) {
            if (container) {
                container.innerHTML = '';
            }
            return;
        }

        const text = {
            label: labels.label || 'Pagination',
            showing: labels.showing || 'Showing',
            to: labels.to || 'to',
            of: labels.of || 'of',
            results: labels.results || 'results',
            prev: labels.prev || 'Prev',
            next: labels.next || 'Next',
        };

        const current = Number(meta.current_page || 1);
        const last = Number(meta.last_page || 1);
        const from = Number(meta.from || 0);
        const to = Number(meta.to || 0);
        const total = Number(meta.total || 0);

        container.innerHTML = '';
        container.className = 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md pt-gutter-md border-t border-outline-variant';

        const summary = document.createElement('p');
        summary.className = 'text-xs sm:text-sm text-on-surface-variant tabular-nums';
        summary.textContent = `${text.showing} ${from} ${text.to} ${to} ${text.of} ${total} ${text.results}`;
        container.appendChild(summary);

        if (last <= 1) {
            return;
        }

        const nav = document.createElement('nav');
        nav.setAttribute('aria-label', text.label);
        nav.className = 'flex items-center flex-wrap gap-gutter-xs';

        const makeBtn = (label, page, disabled, active = false) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = label;
            btn.disabled = disabled;
            btn.className = active
                ? 'inline-flex items-center justify-center min-h-[38px] min-w-[38px] px-gutter-sm rounded-sm bg-primary text-on-primary text-xs font-semibold tabular-nums'
                : 'inline-flex items-center justify-center min-h-[38px] min-w-[38px] px-gutter-sm rounded-sm border border-outline-variant bg-surface text-xs font-medium text-on-surface hover:border-primary hover:text-primary tabular-nums cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed';

            if (active) {
                btn.setAttribute('aria-current', 'page');
            }

            if (!disabled && !active && typeof onPageChange === 'function') {
                btn.addEventListener('click', () => onPageChange(page));
            }

            return btn;
        };

        nav.appendChild(makeBtn(text.prev, current - 1, current <= 1));

        for (let p = Math.max(1, current - 1); p <= Math.min(last, current + 1); p++) {
            nav.appendChild(makeBtn(String(p), p, false, p === current));
        }

        nav.appendChild(makeBtn(text.next, current + 1, current >= last));
        container.appendChild(nav);
    },
};

document.addEventListener('DOMContentLoaded', () => {
    bindDrawer('mobile-drawer', ['sidebar-toggle', 'chapters-chip-btn'], ['close-drawer-btn', 'drawer-backdrop']);
    bindDrawer('admin-mobile-drawer', ['admin-sidebar-toggle'], ['admin-close-drawer-btn', 'admin-drawer-backdrop']);

    document.querySelectorAll('[data-per-page-select]').forEach((select) => {
        select.addEventListener('change', () => {
            select.closest('form')?.submit();
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('gyanpath_theme', isDark ? 'dark' : 'light');
        });
    }

    const chapterFilter = document.getElementById('chapter-filter');
    if (chapterFilter) {
        const cards = document.querySelectorAll('[data-chapter-card]');
        chapterFilter.addEventListener('input', () => {
            const term = chapterFilter.value.trim().toLowerCase();
            cards.forEach((card) => {
                const haystack = card.getAttribute('data-search') || '';
                card.hidden = term !== '' && !haystack.includes(term);
            });
        });
    }

    document.querySelectorAll('[data-copy-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-copy-url') || '';
            const label = btn.querySelector('[data-copy-label]');
            const copiedText = btn.getAttribute('data-copied-label') || 'Copied!';
            const originalText = label?.textContent;

            if (url && navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(url);
                    if (label) {
                        label.textContent = copiedText;
                        window.setTimeout(() => {
                            label.textContent = originalText;
                        }, 2000);
                    }
                } catch {
                    // Clipboard blocked silently
                }
            }
        });
    });

    document.querySelectorAll('[data-share-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = window.location.href;
            const title = btn.getAttribute('data-share-title') || document.title;
            const label = btn.querySelector('[data-share-label]');
            const copiedText = btn.getAttribute('data-copied-label') || 'Copied!';
            const originalText = label?.textContent;

            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                    return;
                } catch {
                    // User dismissed or share unavailable — fall through to clipboard
                }
            }

            if (navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(url);
                    if (label) {
                        label.textContent = copiedText;
                        window.setTimeout(() => {
                            label.textContent = originalText;
                        }, 2000);
                    }
                } catch {
                    // Clipboard blocked silently
                }
            }
        });
    });

    document.querySelectorAll('[data-mcq-group]').forEach((group) => {
        const section = group.closest('section');
        const feedback = section?.querySelector('[data-mcq-feedback]');
        const options = group.querySelectorAll('[data-mcq-option]');
        const correctMsg = group.getAttribute('data-correct-msg') || 'Correct answer!';
        const incorrectMsg = group.getAttribute('data-incorrect-msg') || 'Not quite — try another option.';

        options.forEach((btn) => {
            btn.addEventListener('click', () => {
                const isCorrect = btn.getAttribute('data-correct') === '1';

                options.forEach((opt) => {
                    opt.classList.remove('border-success', 'bg-success-container', 'border-error', 'bg-error-container');
                });

                if (isCorrect) {
                    btn.classList.add('border-success', 'bg-success-container');
                    if (feedback) {
                        feedback.hidden = false;
                        feedback.className = 'text-sm px-gutter-md py-gutter-sm rounded-sm bg-success-container text-on-success-container';
                        feedback.textContent = correctMsg;
                    }
                } else {
                    btn.classList.add('border-error', 'bg-error-container');
                    if (feedback) {
                        feedback.hidden = false;
                        feedback.className = 'text-sm px-gutter-md py-gutter-sm rounded-sm bg-error-container text-on-error-container';
                        feedback.textContent = incorrectMsg;
                    }
                }
            });
        });
    });
});
