import './bootstrap';
import { initThemeDropdowns } from './theme-dropdown';
import { initFormSubmitGuards, unlockFormSubmission } from './form-submit-guard';

document.addEventListener('DOMContentLoaded', () => {
    const revealItems = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => observer.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    initThemeDropdowns();
    initFormSubmitGuards();
    window.unlockFormSubmission = unlockFormSubmission;

    const initTestimonialsMarquee = (root) => {
        const viewport = root.querySelector('[data-marquee-viewport]');
        const track = root.querySelector('[data-marquee-track]');
        const groups = () => Array.from(track.querySelectorAll('[data-marquee-group]'));

        if (! viewport || ! track || groups().length < 2) {
            return;
        }

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) {
            return;
        }

        const mode = root.dataset.marqueeMode || 'flow';
        const speed = 42; // px per second
        let offset = 0;
        let shift = 0;
        let frameId = 0;
        let lastTs = 0;
        let paused = false;
        let resumeTimer = null;

        const gap = () => {
            const styles = window.getComputedStyle(track);
            return Number.parseFloat(styles.columnGap || styles.gap) || 0;
        };

        const syncFillWidths = () => {
            if (mode !== 'fill') {
                groups().forEach((group) => {
                    group.style.width = '';
                });
                return;
            }

            const width = `${viewport.clientWidth}px`;
            groups().forEach((group) => {
                group.style.width = width;
            });
        };

        const measureShift = () => {
            syncFillWidths();
            const [first, second] = groups();
            if (! first || ! second) {
                shift = 0;
                return;
            }

            // Exact distance from start of group 1 to start of group 2 (includes track gap).
            shift = Math.round(second.offsetLeft - first.offsetLeft);
            if (shift <= 0) {
                shift = Math.round(first.getBoundingClientRect().width + gap());
            }
        };

        const applyTransform = () => {
            track.style.transform = `translate3d(${-offset}px, 0, 0)`;
        };

        const tick = (ts) => {
            if (! lastTs) {
                lastTs = ts;
            }

            const delta = Math.min((ts - lastTs) / 1000, 0.05);
            lastTs = ts;

            if (! paused && shift > 0) {
                offset += speed * delta;
                // Seamless wrap: clone sits at the right edge, so no pop — cards exit left
                // while the matching cards enter from the right in the same motion.
                if (offset >= shift) {
                    offset -= shift;
                }
                applyTransform();
            }

            frameId = window.requestAnimationFrame(tick);
        };

        const pause = () => {
            paused = true;
            root.classList.add('is-paused');
            if (resumeTimer) {
                window.clearTimeout(resumeTimer);
                resumeTimer = null;
            }
        };

        const resume = () => {
            paused = false;
            root.classList.remove('is-paused');
            lastTs = 0;
        };

        const resumeSoon = () => {
            if (resumeTimer) {
                window.clearTimeout(resumeTimer);
            }
            resumeTimer = window.setTimeout(resume, 1200);
        };

        const refresh = () => {
            const previousShift = shift;
            measureShift();
            if (previousShift > 0 && shift > 0) {
                offset = offset % shift;
            } else {
                offset = 0;
            }
            applyTransform();
        };

        refresh();
        frameId = window.requestAnimationFrame(tick);

        let resizeTimer = null;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(refresh, 120);
        });

        root.addEventListener('mouseenter', pause);
        root.addEventListener('mouseleave', resume);
        root.addEventListener('focusin', pause);
        root.addEventListener('focusout', (event) => {
            if (! root.contains(event.relatedTarget)) {
                resume();
            }
        });
        root.addEventListener('pointerdown', pause);
        root.addEventListener('pointerup', resumeSoon);
        root.addEventListener('pointercancel', resumeSoon);
        root.addEventListener('click', () => {
            pause();
            resumeSoon();
        });

        window.addEventListener('beforeunload', () => {
            window.cancelAnimationFrame(frameId);
        }, { once: true });
    };

    document.querySelectorAll('[data-testimonials-marquee][data-testimonials-marquee-animate]').forEach(initTestimonialsMarquee);

    document.querySelectorAll('[data-hero-slider]').forEach((root) => {
        const slides = Array.from(root.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(root.querySelectorAll('[data-hero-dot]'));
        if (slides.length === 0) {
            return;
        }

        let index = 0;
        let timer = null;

        const show = (next) => {
            index = (next + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                const active = i === index;
                slide.classList.toggle('is-active', active);
                slide.hidden = ! active;
            });
            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const stop = () => {
            if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const start = () => {
            stop();
            timer = window.setInterval(() => show(index + 1), 4500);
        };

        root.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
            show(index - 1);
            start();
        });
        root.querySelector('[data-hero-next]')?.addEventListener('click', () => {
            show(index + 1);
            start();
        });
        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                show(Number(dot.dataset.heroDot) || 0);
                start();
            });
        });

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', (event) => {
            if (! root.contains(event.relatedTarget)) {
                start();
            }
        });

        show(0);
        start();
    });

    // Keep Contact form custom dropdown (reference UI) working as before.
    const dropdown = document.querySelector('.contact-dropdown');
    const dropdownMenu = document.querySelector('.contact-dropdown-menu');
    const dropdownValue = document.querySelector('.contact-dropdown-value');
    const nativeSelect = document.querySelector('.contact-native-select');

    if (dropdown && dropdownMenu && dropdownValue && nativeSelect) {
        const closeDropdown = () => {
            dropdown.setAttribute('aria-expanded', 'false');
            dropdownMenu.classList.remove('is-open');
        };

        dropdown.addEventListener('click', () => {
            const isOpen = dropdown.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeDropdown();
            } else {
                dropdown.setAttribute('aria-expanded', 'true');
                dropdownMenu.classList.add('is-open');
                dropdownMenu.querySelector('button')?.focus();
            }
        });

        dropdownMenu.querySelectorAll('button').forEach((option) => {
            option.addEventListener('click', () => {
                dropdownMenu.querySelectorAll('button').forEach((item) => item.classList.remove('is-selected'));
                option.classList.add('is-selected');
                dropdownValue.textContent = option.textContent.trim();
                nativeSelect.value = option.dataset.value || '';
                nativeSelect.setCustomValidity('');
                closeDropdown();
                dropdown.focus();
            });
        });

        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeDropdown();
            }
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.contact-form-grid label')) {
                closeDropdown();
            }
        });
    }

    const phoneInput = document.querySelector('.contact-form input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', () => {
            phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
        });
    }

    const contactForm = document.querySelector('.contact-form');
    if (contactForm && nativeSelect) {
        contactForm.setAttribute('data-loading-text', 'Sending...');
        contactForm.addEventListener('submit', (event) => {
            if (!nativeSelect.value) {
                event.preventDefault();
                unlockFormSubmission(contactForm);
                nativeSelect.setCustomValidity('Please choose what you are interested in.');
                nativeSelect.reportValidity();
                dropdown?.focus();
                return;
            }

            nativeSelect.setCustomValidity('');
        });
    }
});
