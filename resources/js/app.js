import './bootstrap';

function initPortfolio() {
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
                        link.classList.add('text-emerald-400', 'bg-zinc-900/90');
                        link.classList.remove('text-zinc-400');
                    } else {
                        link.classList.remove('text-emerald-400', 'bg-zinc-900/90');
                        link.classList.add('text-zinc-400');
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
