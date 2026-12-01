import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    const mm = gsap.matchMedia();
    const supportsFinePointer = window.matchMedia('(pointer: fine)').matches;

    /* ======================================================================
       1. Live Local Engineering Telemetry Clock (Asia/Aden — UTC+3)
       ====================================================================== */
    const clockEl = document.getElementById('telemetry-clock');
    if (clockEl) {
        const updateClock = () => {
            try {
                const now = new Date();
                const formatted = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Aden',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }).format(now);
                clockEl.textContent = `${formatted} UTC+3`;
            } catch {
                clockEl.textContent = 'UTC+3';
            }
        };
        updateClock();
        window.setInterval(updateClock, 1000);
    }

    /* ======================================================================
       2. Top Reading Progress Hairline
       ====================================================================== */
    const progressEl = document.getElementById('scroll-progress');
    const updateProgress = () => {
        if (!progressEl) return;
        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = maxScroll > 0 ? Math.min(Math.max(window.scrollY / maxScroll, 0), 1) : 0;
        progressEl.style.transform = `scaleX(${ratio})`;
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress, { passive: true });
    updateProgress();

    /* ======================================================================
       3. Floating Pill Navigation — Animated Sliding Indicator
       ====================================================================== */
    const navRail = document.getElementById('nav-pill-rail');
    const navIndicator = document.getElementById('nav-pill-indicator');
    const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
    let activeLink = null;

    const moveIndicatorTo = (target, instant = false) => {
        if (!navRail || !navIndicator) return;
        if (!target) {
            gsap.to(navIndicator, { opacity: 0, duration: instant ? 0 : 0.2, ease: 'power2.out' });
            return;
        }
        const railRect = navRail.getBoundingClientRect();
        const linkRect = target.getBoundingClientRect();
        const x = linkRect.left - railRect.left;
        const width = linkRect.width;

        gsap.to(navIndicator, {
            x,
            width,
            opacity: 1,
            duration: instant ? 0 : 0.34,
            ease: 'power3.out',
        });
    };

    const setActiveNav = (sectionId) => {
        activeLink = null;
        navLinks.forEach((link) => {
            const match = Boolean(sectionId) && link.getAttribute('href') === `#${sectionId}`;
            link.classList.toggle('text-white', match);
            link.classList.toggle('text-zinc-400', !match);
            if (match) {
                link.setAttribute('aria-current', 'location');
                activeLink = link;
            } else {
                link.removeAttribute('aria-current');
            }
        });
        moveIndicatorTo(activeLink);
    };

    if (navRail) {
        navLinks.forEach((link) => {
            link.addEventListener('mouseenter', () => moveIndicatorTo(link));
        });
        navRail.addEventListener('mouseleave', () => moveIndicatorTo(activeLink));
        window.addEventListener('resize', () => moveIndicatorTo(activeLink, true));
    }

    navLinks.forEach((link) => {
        const id = link.getAttribute('href')?.replace('#', '');
        const sectionEl = id ? document.getElementById(id) : null;
        if (!sectionEl) return;

        ScrollTrigger.create({
            trigger: sectionEl,
            start: 'top 42%',
            end: 'bottom 42%',
            onEnter: () => setActiveNav(id),
            onEnterBack: () => setActiveNav(id),
        });
    });

    window.addEventListener(
        'scroll',
        () => {
            if (window.scrollY < 180 && activeLink) {
                setActiveNav(null);
            }
        },
        { passive: true }
    );

    /* ======================================================================
       4. Accessible Mobile Menu Overlay
       ====================================================================== */
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobilePanel = document.getElementById('mobile-menu-panel');
    const mobileItems = mobilePanel ? mobilePanel.querySelectorAll('[data-mobile-item]') : [];

    const setMobileMenu = (open) => {
        if (!mobileToggle || !mobilePanel) return;
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobilePanel.classList.toggle('is-open', open);
        mobilePanel.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';

        if (open && mobileItems.length > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            gsap.fromTo(
                mobileItems,
                { y: 18, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.42, stagger: 0.05, ease: 'power3.out', delay: 0.08 }
            );
        }
    };

    if (mobileToggle && mobilePanel) {
        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
            setMobileMenu(!isOpen);
        });

        mobilePanel.querySelectorAll('a').forEach((anchor) => {
            anchor.addEventListener('click', () => setMobileMenu(false));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenu(false);
                mobileToggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && mobileToggle.getAttribute('aria-expanded') === 'true') {
                setMobileMenu(false);
            }
        });
    }

    /* ======================================================================
       5. GSAP Motion Choreography (Disabled when prefers-reduced-motion)
       ====================================================================== */
    mm.add('(prefers-reduced-motion: no-preference)', () => {
        // Hero Entrance Timeline
        const heroTl = gsap.timeline({ defaults: { ease: 'power4.out' } });

        const telemetry = document.querySelector('[data-hero-telemetry]');
        const heroLines = document.querySelectorAll('.hero-line-inner');
        const heroCells = document.querySelectorAll('[data-hero-cell]');

        if (telemetry) {
            heroTl.from(telemetry, { y: -10, opacity: 0, duration: 0.5 });
        }
        if (heroLines.length > 0) {
            heroTl.from(
                heroLines,
                { yPercent: 112, opacity: 0, duration: 0.85, stagger: 0.09 },
                '-=0.3'
            );
        }
        if (heroCells.length > 0) {
            heroTl.from(
                heroCells,
                { y: 24, opacity: 0, duration: 0.7, stagger: 0.09, ease: 'power3.out' },
                '-=0.45'
            );
        }

        // Scroll-Triggered Section & Block Reveals
        document.querySelectorAll('[data-gsap-reveal]').forEach((el) => {
            gsap.from(el, {
                y: 28,
                opacity: 0,
                duration: 0.72,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    once: true,
                },
            });
        });

        // Staggered Grids & Lists
        document.querySelectorAll('[data-gsap-stagger-group]').forEach((group) => {
            const items = group.querySelectorAll('[data-gsap-stagger-item]');
            if (items.length === 0) return;

            gsap.from(items, {
                y: 22,
                opacity: 0,
                duration: 0.62,
                stagger: 0.075,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 84%',
                    once: true,
                },
            });
        });

        // Magnetic Cursor Interaction for Primary Actions (Desktop fine pointer only)
        if (supportsFinePointer) {
            document.querySelectorAll('[data-magnetic]').forEach((btn) => {
                const xTo = gsap.quickTo(btn, 'x', { duration: 0.35, ease: 'power3.out' });
                const yTo = gsap.quickTo(btn, 'y', { duration: 0.35, ease: 'power3.out' });

                btn.addEventListener('pointermove', (e) => {
                    const rect = btn.getBoundingClientRect();
                    const relX = (e.clientX - rect.left - rect.width / 2) * 0.16;
                    const relY = (e.clientY - rect.top - rect.height / 2) * 0.22;
                    xTo(relX);
                    yTo(relY);
                });

                btn.addEventListener('pointerleave', () => {
                    gsap.to(btn, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1, 0.55)' });
                });
            });
        }
    });

    /* ======================================================================
       6. Pointer Spotlight Tracking on Bento & Case-Study Surfaces
       ====================================================================== */
    if (supportsFinePointer) {
        document.querySelectorAll('[data-spotlight]').forEach((surface) => {
            surface.addEventListener('pointermove', (event) => {
                const rect = surface.getBoundingClientRect();
                surface.style.setProperty('--mx', `${event.clientX - rect.left}px`);
                surface.style.setProperty('--my', `${event.clientY - rect.top}px`);
            });
        });
    }

    /* ======================================================================
       7. Project Category Filter Tabs
       ====================================================================== */
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectItems = document.querySelectorAll('[data-project-item]');

    if (filterButtons.length > 0 && projectItems.length > 0) {
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetCat = btn.getAttribute('data-project-filter');

                filterButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-white', active);
                    b.classList.toggle('text-zinc-950', active);
                    b.classList.toggle('border-white', active);
                    b.classList.toggle('bg-transparent', !active);
                    b.classList.toggle('text-zinc-400', !active);
                    b.classList.toggle('border-white/10', !active);
                    b.setAttribute('aria-pressed', String(active));
                });

                const shown = [];
                projectItems.forEach((item) => {
                    const cat = item.getAttribute('data-project-category');
                    const visible = targetCat === 'all' || cat === targetCat;
                    item.classList.toggle('hidden', !visible);
                    if (visible) shown.push(item);
                });

                if (shown.length > 0 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    gsap.fromTo(
                        shown,
                        { opacity: 0, y: 14 },
                        { opacity: 1, y: 0, duration: 0.42, stagger: 0.06, ease: 'power3.out', clearProps: 'transform,opacity' }
                    );
                }

                ScrollTrigger.refresh();
            });
        });
    }

    /* ======================================================================
       8. Copy Email Action with Visual State Feedback
       ====================================================================== */
    const copyEmailBtn = document.getElementById('copy-email-btn');
    if (copyEmailBtn) {
        copyEmailBtn.addEventListener('click', async () => {
            const email = copyEmailBtn.getAttribute('data-email');
            if (!email) return;

            const labelEl = copyEmailBtn.querySelector('[data-copy-label]');
            try {
                await navigator.clipboard.writeText(email);
                if (labelEl) labelEl.textContent = 'Copied';
                copyEmailBtn.classList.add('border-emerald-500/50', 'text-emerald-400');
                setTimeout(() => {
                    if (labelEl) labelEl.textContent = 'Copy';
                    copyEmailBtn.classList.remove('border-emerald-500/50', 'text-emerald-400');
                }, 2000);
            } catch {
                window.location.href = `mailto:${email}`;
            }
        });
    }

    /* ======================================================================
       9. Contact Form Live Character Counter & Tactile Submit State
       ====================================================================== */
    const msgTextarea = document.getElementById('contact-message');
    const msgCounter = document.getElementById('message-char-count');
    if (msgTextarea && msgCounter) {
        const updateCount = () => {
            const len = msgTextarea.value.length;
            msgCounter.textContent = `${len} ${len === 1 ? 'char' : 'chars'}`;
        };
        msgTextarea.addEventListener('input', updateCount);
        updateCount();
    }

    const contactForm = document.getElementById('portfolio-contact-form');
    const contactSubmitBtn = document.getElementById('contact-submit-btn');
    if (contactForm && contactSubmitBtn) {
        contactForm.addEventListener('submit', () => {
            const label = contactSubmitBtn.querySelector('[data-submit-label]');
            if (label) label.textContent = 'Sending...';
            contactSubmitBtn.disabled = true;
        });
    }

    /* ======================================================================
       10. Scroll to Contact on Server Validation / Flash Feedback
       ====================================================================== */
    const contactSection = document.getElementById('contact');
    if (contactSection && contactSection.dataset.hasFeedback === 'true') {
        contactSection.scrollIntoView({
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        });
    }
});
