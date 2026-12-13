/**
 * CINEMATIC PAGES — Lightweight GSAP + Lenis animation engine
 * Used by all inner pages (About, Contact, Services, Portfolio, Blog)
 * No Three.js — keeps pages fast while feeling cinematic
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from '@studio-freight/lenis';

gsap.registerPlugin(ScrollTrigger);

let lenis;

document.addEventListener('DOMContentLoaded', () => {
    initLenis();
    initCursorGlow();
    initHeaderScroll();
    initMobileNav();
    initPageHeroAnimation();
    initScrollReveals();
    initGlassCardTilt();
    initParallaxElements();
    initCounterAnimations();
    initStaggerGrids();
});

// ═══════════════════════════════════════════
// LENIS SMOOTH SCROLL
// ═══════════════════════════════════════════
function initLenis() {
    lenis = new Lenis({
        duration: 1.6,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        touchMultiplier: 1.5,
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

// ═══════════════════════════════════════════
// CURSOR GLOW (follows mouse)
// ═══════════════════════════════════════════
function initCursorGlow() {
    const glow = document.getElementById('cursor-glow');
    if (!glow) return;
    let mx = 0, my = 0, cx = 0, cy = 0;
    window.addEventListener('mousemove', (e) => { mx = e.clientX; my = e.clientY; }, { passive: true });
    function tick() {
        cx += (mx - cx) * 0.08;
        cy += (my - cy) * 0.08;
        glow.style.transform = `translate(${cx - 200}px, ${cy - 200}px)`;
        requestAnimationFrame(tick);
    }
    tick();
}

// ═══════════════════════════════════════════
// HEADER SCROLL + MOBILE NAV
// ═══════════════════════════════════════════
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

// ═══════════════════════════════════════════
// PAGE HERO — cinematic title reveal
// ═══════════════════════════════════════════
function initPageHeroAnimation() {
    const hero = document.querySelector('.cin-page-hero');
    if (!hero) return;

    const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });

    const label = hero.querySelector('.cin-section-label');
    const title = hero.querySelector('.cin-page-hero__title');
    const desc = hero.querySelector('.cin-page-hero__desc');
    const breadcrumb = hero.querySelector('.cin-breadcrumb');

    if (label) tl.from(label, { y: 30, opacity: 0, duration: 1 }, 0.2);
    if (title) tl.from(title, { y: 50, opacity: 0, duration: 1.2, filter: 'blur(8px)' }, 0.3);
    if (desc) tl.from(desc, { y: 40, opacity: 0, duration: 1 }, 0.6);
    if (breadcrumb) tl.from(breadcrumb, { y: 20, opacity: 0, duration: 0.8 }, 0.8);
}

// ═══════════════════════════════════════════
// SCROLL REVEALS — .cin-reveal elements
// ═══════════════════════════════════════════
function initScrollReveals() {
    gsap.utils.toArray('.cin-reveal').forEach((el) => {
        gsap.from(el, {
            y: 60, opacity: 0, duration: 1.2,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Left reveals
    gsap.utils.toArray('.cin-reveal-left').forEach((el) => {
        gsap.from(el, {
            x: -80, opacity: 0, duration: 1.2,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Right reveals
    gsap.utils.toArray('.cin-reveal-right').forEach((el) => {
        gsap.from(el, {
            x: 80, opacity: 0, duration: 1.2,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 85%',
                toggleActions: 'play none none none',
            },
        });
    });

    // Scale reveals
    gsap.utils.toArray('.cin-reveal-scale').forEach((el) => {
        gsap.from(el, {
            scale: 0.85, opacity: 0, duration: 1.2,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
        });
    });
}

// ═══════════════════════════════════════════
// GLASS CARD 3D TILT (mouse-driven)
// ═══════════════════════════════════════════
function initGlassCardTilt() {
    document.querySelectorAll('.cin-tilt-card').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            gsap.to(card, {
                rotateY: x * 12,
                rotateX: -y * 12,
                duration: 0.4,
                ease: 'power2.out',
                transformPerspective: 800,
            });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { rotateY: 0, rotateX: 0, duration: 0.6, ease: 'power2.out' });
        });
    });
}

// ═══════════════════════════════════════════
// PARALLAX ELEMENTS
// ═══════════════════════════════════════════
function initParallaxElements() {
    gsap.utils.toArray('.cin-parallax').forEach((el) => {
        const speed = parseFloat(el.dataset.speed || '0.3');
        gsap.to(el, {
            yPercent: speed * 100,
            ease: 'none',
            scrollTrigger: {
                trigger: el,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1.5,
            },
        });
    });
}

// ═══════════════════════════════════════════
// COUNTER ANIMATIONS (e.g. 98%, 150+)
// ═══════════════════════════════════════════
function initCounterAnimations() {
    document.querySelectorAll('.cin-counter').forEach((el) => {
        const target = parseInt(el.dataset.target, 10);
        if (isNaN(target)) return;
        const suffix = el.dataset.suffix || '';

        ScrollTrigger.create({
            trigger: el,
            start: 'top 85%',
            once: true,
            onEnter: () => {
                gsap.to({ val: 0 }, {
                    val: target,
                    duration: 2,
                    ease: 'power2.out',
                    onUpdate: function () {
                        el.textContent = Math.round(this.targets()[0].val) + suffix;
                    },
                });
            },
        });
    });
}

// ═══════════════════════════════════════════
// STAGGER GRIDS — cards animate in sequence
// ═══════════════════════════════════════════
function initStaggerGrids() {
    document.querySelectorAll('.cin-stagger-grid').forEach((grid) => {
        const children = grid.querySelectorAll('.cin-stagger-item');
        if (!children.length) return;

        // Set all cards invisible at start
        gsap.set(children, { opacity: 0, y: 60, scale: 0.97 });

        // Each card gets its own scroll trigger — fires when the card itself enters view.
        // This prevents later-column cards from being stuck at opacity 0 when the
        // trigger fires on the grid top before those cards are in view.
        children.forEach((card, i) => {
            ScrollTrigger.create({
                trigger: card,
                start: 'top 88%',
                once: true,
                onEnter: () => {
                    gsap.to(card, {
                        opacity: 1,
                        y: 0,
                        scale: 1,
                        duration: 0.9,
                        ease: 'power3.out',
                        delay: (i % 3) * 0.08, // slight stagger per column only
                    });
                },
            });
        });
    });
}

// Cleanup
window.addEventListener('beforeunload', () => {
    lenis?.destroy();
    ScrollTrigger.getAll().forEach((st) => st.kill());
});
