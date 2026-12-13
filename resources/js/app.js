/**
 * Main application JS
 */
document.addEventListener('DOMContentLoaded', () => {
    initHeaderScroll();
    initMobileNav();
});

function initHeaderScroll() {
    const header = document.querySelector('.header');
    if (!header) return;
    const check = () => header.classList.toggle('scrolled', window.scrollY > 30);
    window.addEventListener('scroll', check, { passive: true });
    check();
}

function initMobileNav() {
    const toggle = document.querySelector('.mobile-toggle');
    const nav = document.querySelector('.mobile-nav');
    const backdrop = document.querySelector('.mobile-nav-backdrop');
    if (!toggle || !nav) return;

    const closeNav = () => {
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('open');
        nav.setAttribute('aria-hidden', 'true');
        if (backdrop) {
            backdrop.classList.remove('open');
            backdrop.setAttribute('aria-hidden', 'true');
        }
        document.body.style.overflow = '';
    };

    const openNav = () => {
        toggle.classList.add('open');
        toggle.setAttribute('aria-expanded', 'true');
        nav.classList.add('open');
        nav.setAttribute('aria-hidden', 'false');
        if (backdrop) {
            backdrop.classList.add('open');
            backdrop.setAttribute('aria-hidden', 'false');
        }
        document.body.style.overflow = 'hidden';
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (nav.classList.contains('open')) {
            closeNav();
        } else {
            openNav();
        }
    });

    if (backdrop) backdrop.addEventListener('click', closeNav);
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && nav.classList.contains('open')) closeNav();
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992 && nav.classList.contains('open')) closeNav();
    });
}
