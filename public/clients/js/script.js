(() => {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const supportsFinePointer = window.matchMedia('(pointer: fine)').matches;

    /* ----------------------------------------------------------------------
       1. Theme Switcher (Light Architectural Paper <-> Dark Carbon Slate)
       ---------------------------------------------------------------------- */
    const themeToggleButtons = document.querySelectorAll('[data-theme-toggle]');
    const metaThemeColor = document.getElementById('meta-theme-color');

    const applyTheme = (theme) => {
        const isDark = theme === 'dark';
        if (isDark) {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }

        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', isDark ? '#0E1116' : '#F6F4EF');
        }

        themeToggleButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(isDark));
            btn.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    const initialTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    applyTheme(initialTheme);

    themeToggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
            try {
                localStorage.setItem('portfolio-theme', nextTheme);
            } catch {
                // Ignore storage errors in restricted browsing contexts
            }
        });
    });

    /* ----------------------------------------------------------------------
       2. Header Elevation & Reading Scroll Progress
       ---------------------------------------------------------------------- */
    const header = document.getElementById('site-header');
    const scrollProgress = document.getElementById('scroll-progress');

    const handleScrollMetrics = () => {
        const scrollTop = window.scrollY;
        if (header) {
            header.classList.toggle('is-scrolled', scrollTop > 12);
        }
        if (scrollProgress) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const progress = docHeight > 0 ? Math.min(Math.max(scrollTop / docHeight, 0), 1) : 0;
            scrollProgress.style.transform = `scaleX(${progress})`;
        }
    };

    window.addEventListener('scroll', handleScrollMetrics, { passive: true });
    window.addEventListener('resize', handleScrollMetrics, { passive: true });
    handleScrollMetrics();

    /* ----------------------------------------------------------------------
       3. Accessible Mobile Navigation Drawer
       ---------------------------------------------------------------------- */
    const navToggle = document.getElementById('nav-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');

    const setDrawerState = (open) => {
        if (!navToggle || !mobileDrawer) return;
        navToggle.setAttribute('aria-expanded', String(open));
        mobileDrawer.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';
    };

    if (navToggle && mobileDrawer) {
        navToggle.addEventListener('click', () => {
            const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
            setDrawerState(!isOpen);
        });

        mobileDrawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setDrawerState(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
                setDrawerState(false);
                navToggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 880 && navToggle.getAttribute('aria-expanded') === 'true') {
                setDrawerState(false);
            }
        });
    }

    /* ----------------------------------------------------------------------
       4. Active Section Scroll-Spy
       ---------------------------------------------------------------------- */
    const navLinks = Array.from(document.querySelectorAll('.nav-links .nav-link'));
    const sections = navLinks
        .map((link) => {
            const id = link.getAttribute('href')?.replace('#', '');
            return id ? document.getElementById(id) : null;
        })
        .filter(Boolean);

    const setActiveLink = (sectionId) => {
        navLinks.forEach((link) => {
            const isMatch = Boolean(sectionId) && link.getAttribute('href') === `#${sectionId}`;
            link.classList.toggle('is-active', isMatch);
            if (isMatch) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    if (sections.length > 0 && 'IntersectionObserver' in window) {
        const spyObserver = new IntersectionObserver(
            (entries) => {
                if (window.scrollY < 160) {
                    setActiveLink(null);
                    return;
                }
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        setActiveLink(entry.target.id);
                    }
                });
            },
            {
                rootMargin: '-25% 0px -60% 0px',
                threshold: 0.01,
            }
        );

        sections.forEach((section) => spyObserver.observe(section));

        window.addEventListener(
            'scroll',
            () => {
                if (window.scrollY < 160) {
                    setActiveLink(null);
                }
            },
            { passive: true }
        );
    }

    /* ----------------------------------------------------------------------
       5. Subtle Pointer Ambient Spotlight on Architectural Cards
       ---------------------------------------------------------------------- */
    if (!prefersReducedMotion && supportsFinePointer) {
        document.querySelectorAll('[data-spotlight]').forEach((card) => {
            card.addEventListener('pointermove', (event) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
                card.style.setProperty('--my', `${event.clientY - rect.top}px`);
            });
        });
    }

    /* ----------------------------------------------------------------------
       6. Project Category Filtering
       ---------------------------------------------------------------------- */
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-card]');

    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.getAttribute('data-project-filter');

                filterButtons.forEach((btn) => btn.classList.toggle('is-active', btn === button));

                projectCards.forEach((card) => {
                    const category = card.getAttribute('data-project-category');
                    const show = selected === 'all' || category === selected;
                    card.classList.toggle('project-item-hidden', !show);
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       7. Subtle Scroll Reveal Animations
       ---------------------------------------------------------------------- */
    const revealElements = document.querySelectorAll('[data-reveal]');

    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealElements.length > 0) {
        document.documentElement.classList.add('js-enhanced');

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.08,
                rootMargin: '0px 0px -40px 0px',
            }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    }

    /* ----------------------------------------------------------------------
       8. Copy Email Micro-Interaction
       ---------------------------------------------------------------------- */
    const copyEmailBtn = document.getElementById('copy-email-btn');
    if (copyEmailBtn) {
        copyEmailBtn.addEventListener('click', async () => {
            const email = copyEmailBtn.getAttribute('data-email');
            if (!email) return;

            const originalLabel = copyEmailBtn.textContent;
            try {
                await navigator.clipboard.writeText(email);
                copyEmailBtn.textContent = 'Copied';
                setTimeout(() => {
                    copyEmailBtn.textContent = originalLabel;
                }, 2000);
            } catch {
                window.location.href = `mailto:${email}`;
            }
        });
    }

    /* ----------------------------------------------------------------------
       9. Preserve Contact Form Feedback Position on Redirect
       ---------------------------------------------------------------------- */
    const contactSection = document.getElementById('contact');
    if (contactSection && contactSection.dataset.hasFeedback === 'true') {
        contactSection.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    }
})();
