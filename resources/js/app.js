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

    // Property gallery: all photos + optional video, prev/next + keyboard.
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const mainImage = gallery.querySelector('[data-gallery-main]');
        const videoWrap = gallery.querySelector('[data-gallery-video-wrap]');
        const counter = gallery.querySelector('[data-gallery-counter]');
        const strip = gallery.querySelector('[data-gallery-thumbs]');
        const thumbs = strip ? Array.from(strip.querySelectorAll('[data-gallery-thumb]')) : [];
        if (!mainImage || thumbs.length === 0) return;

        let current = 0;

        const show = (index) => {
            current = (index + thumbs.length) % thumbs.length;
            const thumb = thumbs[current];
            const isVideo = thumb.dataset.galleryType === 'video';

            if (isVideo && videoWrap) {
                mainImage.classList.add('invisible');
                videoWrap.classList.remove('hidden');
                const embed = videoWrap.querySelector('[data-gallery-video-embed]');
                if (embed && !embed.src) embed.src = embed.dataset.src;
            } else {
                if (videoWrap) {
                    videoWrap.classList.add('hidden');
                    videoWrap.querySelector('[data-gallery-video-file]')?.pause();
                    const embed = videoWrap.querySelector('[data-gallery-video-embed]');
                    if (embed) embed.removeAttribute('src');
                }
                mainImage.classList.remove('invisible');
                if (thumb.dataset.gallerySrc) mainImage.src = thumb.dataset.gallerySrc;
            }

            thumbs.forEach((item, i) => {
                item.classList.toggle('ring-2', i === current);
                item.classList.toggle('ring-gold-400', i === current);
            });
            if (counter) counter.textContent = `${current + 1} / ${thumbs.length}`;
            thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        };

        thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => show(i)));
        // Side images above the strip jump to their photo too.
        gallery.querySelectorAll(':scope > div [data-gallery-thumb]').forEach((thumb) => {
            if (!strip?.contains(thumb)) {
                thumb.addEventListener('click', () => show(Number(thumb.dataset.galleryIndex || 0)));
            }
        });
        gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', () => show(current - 1));
        gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(current + 1));
        document.addEventListener('keydown', (event) => {
            if (event.target.matches('input, textarea, select')) return;
            if (event.key === 'ArrowLeft') show(current - 1);
            if (event.key === 'ArrowRight') show(current + 1);
        });
    });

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
