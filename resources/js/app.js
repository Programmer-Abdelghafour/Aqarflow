import './map.js';

const ready = (callback) => {
    if (document.readyState !== 'loading') {
        callback();
    } else {
        document.addEventListener('DOMContentLoaded', callback);
    }
};

ready(() => {
    const root = document.documentElement;
    const themeKey = 'aqarflow-theme';

    const syncThemeButtons = () => {
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-pressed', root.classList.contains('dark') ? 'true' : 'false');
        });
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = root.classList.toggle('dark');
            localStorage.setItem(themeKey, isDark ? 'dark' : 'light');
            syncThemeButtons();
        });
    });

    syncThemeButtons();

    document.querySelectorAll('[data-toggle]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const target = document.querySelector(button.dataset.toggle);

            if (!target) {
                return;
            }

            const willOpen = target.classList.contains('hidden');
            target.classList.toggle('hidden');
            button.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

            if (willOpen) {
                document.querySelectorAll('[data-toggle]').forEach((other) => {
                    if (other === button) {
                        return;
                    }

                    const otherTarget = document.querySelector(other.dataset.toggle);

                    if (otherTarget && !otherTarget.classList.contains('hidden') && otherTarget.dataset.autoClose !== 'false') {
                        otherTarget.classList.add('hidden');
                        other.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    });

    document.addEventListener('click', (event) => {
        document.querySelectorAll('[data-toggle]').forEach((button) => {
            const target = document.querySelector(button.dataset.toggle);

            if (!target || target.classList.contains('hidden')) {
                return;
            }

            if (target.contains(event.target) || button.contains(event.target)) {
                return;
            }

            target.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        });
    });

    const mainImage = document.querySelector('[data-gallery-main]');

    if (mainImage) {
        document.querySelectorAll('[data-gallery-src]').forEach((thumb) => {
            thumb.addEventListener('click', () => {
                mainImage.src = thumb.dataset.gallerySrc;

                document.querySelectorAll('[data-gallery-src]').forEach((item) => {
                    item.classList.remove('ring-2', 'ring-gold-400');
                });

                thumb.classList.add('ring-2', 'ring-gold-400');
            });
        });
    }

    document.querySelectorAll('[data-preview-input]').forEach((input) => {
        const container = document.querySelector(input.dataset.previewInput);

        if (!container) {
            return;
        }

        input.addEventListener('change', () => {
            container.innerHTML = '';

            Array.from(input.files).forEach((file) => {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = (event) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative h-20 w-20 overflow-hidden rounded-xl border border-cream-300';
                    const image = document.createElement('img');
                    image.src = event.target.result;
                    image.className = 'h-full w-full object-cover';
                    wrapper.appendChild(image);
                    container.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        });
    });

    document.querySelectorAll('[data-flash]').forEach((flash) => {
        const dismiss = () => {
            flash.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => flash.remove(), 350);
        };

        flash.querySelector('[data-dismiss]')?.addEventListener('click', dismiss);
        setTimeout(dismiss, 4800);
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    const sidebar = document.querySelector('[data-sidebar]');
    const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
    const sidebarClosedClass = () => (document.documentElement.dir === 'rtl' ? 'translate-x-full' : '-translate-x-full');

    const closeSidebar = () => {
        if (!sidebar) {
            return;
        }

        sidebar.classList.remove('-translate-x-full', 'translate-x-full');
        sidebar.classList.add(sidebarClosedClass());
        sidebarOverlay?.classList.add('hidden');
    };

    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full', 'translate-x-full');
        sidebarOverlay?.classList.remove('hidden');
    };

    document.querySelectorAll('[data-sidebar-open]').forEach((button) => {
        button.addEventListener('click', openSidebar);
    });

    sidebarOverlay?.addEventListener('click', closeSidebar);
    document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
        button.addEventListener('click', closeSidebar);
    });

    document.querySelectorAll('[data-auto-submit]').forEach((field) => {
        field.addEventListener('change', () => field.closest('form')?.submit());
    });

    const roleInputs = document.querySelectorAll('[data-role-input]');
    const agencyFields = document.querySelector('[data-agency-fields]');

    const syncRoleFields = () => {
        if (!agencyFields) {
            return;
        }

        const selected = document.querySelector('[data-role-input]:checked');
        const isAgency = selected?.value === 'agency';

        agencyFields.classList.toggle('hidden', !isAgency);
        agencyFields.querySelectorAll('input, select').forEach((field) => {
            field.disabled = !isAgency;
        });
    };

    if (roleInputs.length && agencyFields) {
        roleInputs.forEach((input) => input.addEventListener('change', syncRoleFields));
        syncRoleFields();
    }
});
