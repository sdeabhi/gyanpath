import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const drawer = document.getElementById('mobile-drawer');
    const openTriggers = [
        document.getElementById('sidebar-toggle'),
        document.getElementById('chapters-chip-btn'),
    ].filter(Boolean);
    const closeTriggers = [
        document.getElementById('close-drawer-btn'),
        document.getElementById('drawer-backdrop'),
    ].filter(Boolean);

    openTriggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (drawer) {
                drawer.hidden = false;
            }
        });
    });

    closeTriggers.forEach((el) => {
        el.addEventListener('click', () => {
            if (drawer) {
                drawer.hidden = true;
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

    document.querySelectorAll('[data-mcq-group]').forEach((group) => {
        const section = group.closest('section');
        const feedback = section?.querySelector('[data-mcq-feedback]');
        const options = group.querySelectorAll('[data-mcq-option]');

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
                        feedback.textContent = 'Correct answer!';
                    }
                } else {
                    btn.classList.add('border-error', 'bg-error-container');
                    if (feedback) {
                        feedback.hidden = false;
                        feedback.className = 'text-sm px-gutter-md py-gutter-sm rounded-sm bg-error-container text-on-error-container';
                        feedback.textContent = 'Not quite — try another option.';
                    }
                }
            });
        });
    });
});
