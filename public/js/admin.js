/* ==========================================================================
   KMM Blog — Dashboard interactions
   - Sidebar toggle (mobile)
   - Light / dark mode toggle (shared preference with frontend)
   - Auto slug generator (create) & manual generate button (edit)
   - Image preview before upload
   - Delete confirmation
   ========================================================================== */

(function () {
    'use strict';

    var THEME_KEY = 'kmm-blog-theme';

    /* ---------- Theme ---------- */

    function getTheme() {
        var attr = document.documentElement.getAttribute('data-bs-theme');
        return attr === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.querySelectorAll('[data-theme-icon]').forEach(function (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        });
        try {
            localStorage.setItem(THEME_KEY, theme);
        } catch (e) {
            // ignore storage errors
        }
    }

    function initTheme() {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyTheme(getTheme() === 'dark' ? 'light' : 'dark');
            });
        });
    }

    /* ---------- Sidebar ---------- */

    function initSidebar() {
        var toggle = document.getElementById('sidebarToggle');
        var backdrop = document.getElementById('adminBackdrop');

        function close() {
            document.body.classList.remove('sidebar-open');
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-open');
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', close);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                close();
            }
        });
    }

    /* ---------- Slug generator ---------- */

    function initSlugGenerator() {
        function fetchSlug(source, target) {
            var value = source.value.trim();
            if (!value) {
                target.value = '';
                return;
            }

            var url = source.getAttribute('data-slug-url');
            var param = source.getAttribute('data-slug-param') || 'title';
            if (!url || !target) {
                return;
            }

            var seq = (source._slugSeq || 0) + 1;
            source._slugSeq = seq;

            fetch(url + '?' + encodeURIComponent(param) + '=' + encodeURIComponent(value), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Slug request failed');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (seq === source._slugSeq && data && typeof data.slug === 'string') {
                        target.value = data.slug;
                    }
                })
                .catch(function () {
                    // Biarkan pengguna mengisi slug secara manual jika request gagal.
                });
        }

        // Auto-generate saat mengetik (halaman create)
        document.querySelectorAll('[data-slug-source]').forEach(function (source) {
            var target = document.querySelector(source.getAttribute('data-slug-target') || '#slug');
            if (!target) {
                return;
            }

            var timer = null;
            source.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    fetchSlug(source, target);
                }, 350);
            });
        });

        // Tombol generate manual (halaman edit)
        document.querySelectorAll('[data-slug-generate]').forEach(function (button) {
            button.addEventListener('click', function () {
                var source = document.querySelector(button.getAttribute('data-slug-from') || '#title');
                var target = document.querySelector(button.getAttribute('data-slug-target') || '#slug');
                if (source && target) {
                    fetchSlug(source, target);
                }
            });
        });
    }

    /* ---------- Image preview ---------- */

    function initImagePreview() {
        document.querySelectorAll('[data-image-input]').forEach(function (input) {
            var preview = document.querySelector(input.getAttribute('data-image-preview') || '[data-image-preview]');
            var wrapper = document.querySelector(input.getAttribute('data-image-wrapper') || '[data-image-wrapper]');
            var nameLabel = document.querySelector(input.getAttribute('data-image-name') || '[data-image-name]');

            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) {
                    return;
                }

                if (nameLabel) {
                    nameLabel.textContent = file.name;
                }

                var reader = new FileReader();
                reader.onload = function (event) {
                    if (preview) {
                        preview.src = event.target.result;
                    }
                    if (wrapper) {
                        wrapper.classList.remove('d-none');
                    }
                };
                reader.readAsDataURL(file);
            });
        });
    }

    /* ---------- Confirm before delete ---------- */

    function initConfirm() {
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.getAttribute('data-confirm') || 'Apakah Anda yakin?')) {
                    event.preventDefault();
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initSidebar();
        initSlugGenerator();
        initImagePreview();
        initConfirm();
    });
})();
