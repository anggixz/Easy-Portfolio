import './bootstrap';

function initPortfolio() {
    // 0. Dark / Light Theme Toggle
    const themeToggleBtn = document.getElementById('theme-toggle');
    const applyThemeState = (isDark) => {
        document.documentElement.classList.toggle('dark', isDark);
        if (themeToggleBtn) {
            themeToggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            themeToggleBtn.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            themeToggleBtn.setAttribute('aria-label', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        }
    };

    applyThemeState(document.documentElement.classList.contains('dark'));

    themeToggleBtn?.addEventListener('click', () => {
        const nextIsDark = !document.documentElement.classList.contains('dark');
        applyThemeState(nextIsDark);
        try {
            localStorage.setItem('theme', nextIsDark ? 'dark' : 'light');
        } catch (e) {
            // Ignore storage errors in restricted contexts
        }
    });

    // 1. Top Reading Scroll Progress Bar
    const progressBar = document.getElementById('scroll-progress');
    const updateScrollProgress = () => {
        if (!progressBar) return;
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = totalHeight > 0 ? window.scrollY / totalHeight : 0;
        progressBar.style.transform = `scaleX(${Math.min(Math.max(progress, 0), 1)})`;
    };

    window.addEventListener('scroll', updateScrollProgress, { passive: true });
    updateScrollProgress();

    // 1b. Floating Back to Top Button Visibility
    const backToTopBtn = document.getElementById('back-to-top');
    const toggleBackToTop = () => {
        if (!backToTopBtn) return;
        const isVisible = window.scrollY > 300;
        backToTopBtn.classList.toggle('opacity-100', isVisible);
        backToTopBtn.classList.toggle('pointer-events-auto', isVisible);
        backToTopBtn.classList.toggle('translate-y-0', isVisible);
        backToTopBtn.classList.toggle('opacity-0', !isVisible);
        backToTopBtn.classList.toggle('pointer-events-none', !isVisible);
        backToTopBtn.classList.toggle('translate-y-3', !isVisible);
    };

    window.addEventListener('scroll', toggleBackToTop, { passive: true });
    toggleBackToTop();

    // 1c. Mobile Navigation Drawer Toggle
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('mobile-menu-icon-open');
    const iconClose = document.getElementById('mobile-menu-icon-close');

    if (mobileMenuToggle && mobileMenu) {
        const closeMenu = () => {
            mobileMenu.classList.add('hidden');
            mobileMenuToggle.setAttribute('aria-expanded', 'false');
            iconOpen?.classList.remove('hidden');
            iconClose?.classList.add('hidden');
        };

        mobileMenuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            mobileMenu.classList.toggle('hidden', !isHidden);
            mobileMenuToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            iconOpen?.classList.toggle('hidden', isHidden);
            iconClose?.classList.toggle('hidden', !isHidden);
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    }

    // 2. IntersectionObserver for Reveal on Scroll
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    
    if (revealElements.length > 0) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px 0px -30px 0px',
                threshold: 0.05
            });

            revealElements.forEach(el => {
                // If element is already within viewport on initial load, reveal immediately
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    el.classList.add('is-revealed');
                } else {
                    observer.observe(el);
                }
            });
        } else {
            // Fallback for older browsers
            revealElements.forEach(el => el.classList.add('is-revealed'));
        }
    }

    // 3. Dynamic Active Navigation Highlighting on Scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('header nav a[href*="#"]');
    
    const highlightNav = () => {
        const scrollPosition = window.scrollY + 160;
        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            if (scrollPosition >= top && scrollPosition < top + height) {
                navLinks.forEach(link => {
                    if (link.getAttribute('href').endsWith('#' + id)) {
                        link.classList.add('text-emerald-400', 'bg-zinc-200/80', 'dark:bg-zinc-900/90');
                        link.classList.remove('text-zinc-600', 'dark:text-zinc-400');
                    } else {
                        link.classList.remove('text-emerald-400', 'bg-zinc-200/80', 'dark:bg-zinc-900/90');
                        link.classList.add('text-zinc-600', 'dark:text-zinc-400');
                    }
                });
            }
        });
    };

    window.addEventListener('scroll', highlightNav, { passive: true });
    highlightNav();

    // 4. Smooth Scrolling for In-Page Anchor Links (Guaranteed on Desktop & Mobile)
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href*="#"]');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href) return;

        // Check if the link targets an anchor on current page
        const isCurrentPageAnchor = href.startsWith('#') || 
            (anchor.pathname === window.location.pathname && href.includes('#'));

        if (isCurrentPageAnchor) {
            const hashIndex = href.indexOf('#');
            const targetId = href.substring(hashIndex);

            if (targetId === '#' || targetId === '#top') {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const navHeight = 70;
                const elementTop = targetElement.getBoundingClientRect().top + window.scrollY;

                window.scrollTo({
                    top: Math.max(0, elementTop - navHeight),
                    behavior: 'smooth'
                });

                if (window.history && window.history.pushState) {
                    window.history.pushState(null, '', targetId);
                }
            }
        }
    });
}

// Ensure execution whether DOMContentLoaded has already fired or not
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPortfolio);
} else {
    initPortfolio();
}
