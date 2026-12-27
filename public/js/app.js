/* ==========================================================================
   KMM Blog — Frontend interactions
   - Light / dark mode toggle (persisted in localStorage)
   - Reading progress bar on article pages
   - Share / copy link buttons
   - Back to top button
   ========================================================================== */

(function () {
    'use strict';

    var STORAGE_KEY = 'kmm-blog-theme';

    function getStoredTheme() {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch (e) {
            return null;
        }
    }

    function storeTheme(theme) {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch (e) {
            // localStorage can be unavailable in private mode; ignore.
        }
    }

    function preferredTheme() {
        var stored = getStoredTheme();
        if (stored === 'light' || stored === 'dark') {
            return stored;
        }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.querySelectorAll('[data-theme-icon]').forEach(function (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        });
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        });
    }

    function initTheme() {
        applyTheme(preferredTheme());

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                storeTheme(next);
            });
        });
    }

    function initReadingProgress() {
        var article = document.querySelector('[data-reading-progress]');
        var bar = document.getElementById('readingBar');
        if (!article || !bar) {
            return;
        }

        function update() {
            var rect = article.getBoundingClientRect();
            var total = article.offsetHeight - window.innerHeight;
            var scrolled = -rect.top;
            var progress = total > 0 ? Math.min(1, Math.max(0, scrolled / total)) : 0;
            bar.style.width = (progress * 100).toFixed(2) + '%';
        }

        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    }

    function initShareButtons() {
        document.querySelectorAll('[data-copy-link]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                var url = button.getAttribute('data-copy-link') || window.location.href;
                var icon = button.querySelector('i');

                function onCopied() {
                    button.classList.add('is-copied');
                    if (icon) {
                        icon.className = 'bi bi-check2';
                    }
                    setTimeout(function () {
                        button.classList.remove('is-copied');
                        if (icon) {
                            icon.className = 'bi bi-link-45deg';
                        }
                    }, 1800);
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(onCopied).catch(function () {
                        window.prompt('Salin tautan berikut:', url);
                    });
                } else {
                    var input = document.createElement('input');
                    input.value = url;
                    document.body.appendChild(input);
                    input.select();
                    try {
                        document.execCommand('copy');
                        onCopied();
                    } catch (e) {
                        window.prompt('Salin tautan berikut:', url);
                    }
                    document.body.removeChild(input);
                }
            });
        });
    }

    function initBackToTop() {
        var button = document.getElementById('backToTop');
        if (!button) {
            return;
        }

        function update() {
            button.classList.toggle('is-visible', window.scrollY > 480);
        }

        window.addEventListener('scroll', update, { passive: true });
        button.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        update();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initReadingProgress();
        initShareButtons();
        initBackToTop();
    });
})();
