import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * A single, deterministic assembly timeline, sampled from native scroll position.
 * No animation loop, wheel interception, scroll smoothing, WebGL or random state.
 * The stage is CSS-sticky; chapter content always stays in normal document flow.
 */
const world = document.querySelector('#story-world');
if (world) {
    const media = gsap.matchMedia();
    const chapters = [...world.querySelectorAll('[data-scene]')];
    const links = [...document.querySelectorAll('.story-index a')];
    const stageState = world.querySelector('.stage-state');
    const progressBar = document.querySelector('.story-progress span');
    const captions = ['AN IDEA, WAITING TO HAPPEN', 'POSSIBILITY BECOMES A PLAN', 'THE EXPERIENCE TAKES SHAPE', 'EVERY LAYER HAS A PURPOSE', 'A CONNECTED DIGITAL ECOSYSTEM', 'IDEAS OUT IN THE WORLD', 'FROM AN IDEA TO A DIGITAL REALITY'];
    let dispose = () => {};

    function connectStory() {
        media.add({ desktop: '(min-width: 761px)', mobile: '(max-width: 760px)', reduce: '(prefers-reduced-motion: reduce)' }, ({ conditions }) => {
            if (conditions.reduce) return;
            const mobile = conditions.mobile;
            let sceneContext;
            let width = window.innerWidth;
            let height = window.innerHeight;
            let resizeTimer;
            let activeChapter = -1;

            function build() {
                sceneContext?.revert();
                sceneContext = gsap.context(() => {
                    const $ = gsap.utils.selector(world);
                    const assembly = $('.digital-assembly');
                    const fragments = $('.ui-fragment');
                    const detail = $('.ui-intro > *, .ui-art > *, .ui-tile > *');
                    const stage = $('.stage-scale');
                    const total = Math.max(1, world.offsetHeight - window.innerHeight);
                    // Timeline units are CSS pixels. Positions are derived from the real
                    // sections, so longer copy and responsive portfolio rows remain aligned.
                    const points = chapters.map((el, i) => i === 0 ? 0 : Math.min(total, el.offsetTop + (mobile ? 0 : window.innerHeight * .1)));
                    gsap.set(assembly, { rotationX: 51, rotationY: -5, rotationZ: -31, scale: 1 });
                    gsap.set(fragments, {
                        x: i => [-65, 48, -68, 7, 70][i],
                        y: i => [-45, -55, 50, 70, 60][i],
                        z: i => [45, 75, 20, 55, 90][i],
                        rotationZ: i => [-5, 7, -8, 3, 8][i],
                    });
                    gsap.set(detail, { opacity: .58 });
                    gsap.set('.plane-interface', { z: 20 });
                    gsap.set('.plane-logic', { z: -32 });
                    gsap.set('.plane-foundation', { z: -65 });
                    gsap.set('.logic-title, .code-fragment, .logic-modules', { opacity: 0 });
                    gsap.set('.eco-node', { opacity: 0, scale: .8 });
                    gsap.set('.ecosystem-paths', { opacity: 0 });
                    gsap.set('.ecosystem-paths path', { strokeDashoffset: 1 });
                    gsap.set('.blueprint-guides', { opacity: 0 });
                    gsap.set('.responsive-device', { opacity: 0, x: 35, y: 40, z: 180, rotationZ: 8 });
                    gsap.set(progressBar, { scaleX: 0 });

                    const master = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: {
                        id: 'webzy-world', trigger: world, start: 'top top', end: 'bottom bottom', scrub: true,
                        onUpdate(self) {
                            gsap.set(progressBar, { scaleX: self.progress });
                            const position = self.progress * total + window.innerHeight * .24;
                            let index = 0;
                            points.forEach((point, i) => { if (position >= point) index = i; });
                            if (index !== activeChapter) {
                                activeChapter = index;
                                links.forEach((link, i) => i === index ? link.setAttribute('aria-current', 'step') : link.removeAttribute('aria-current'));
                                stageState.textContent = captions[index];
                            }
                        },
                    }});
                    // Leave a quiet reading hold after each transformation.
                    function transition(index, target, vars, from = .15, to = .88) {
                        const previous = points[index - 1];
                        const span = points[index] - previous;
                        master.to(target, { ...vars, duration: span * (to - from) }, previous + span * from);
                    }
                    // 01: the scattered fragments meet on a measured blueprint.
                    transition(1, fragments, { x: 0, y: 0, z: 0, rotationZ: 0 });
                    transition(1, assembly, { rotationX: 32, rotationY: -12, rotationZ: -12, scale: .95 });
                    transition(1, '.blueprint-guides', { opacity: 1 });
                    transition(1, detail, { opacity: .14 });
                    transition(1, '.ui-fragment', { background: 'rgba(12, 30, 51, 0)', borderColor: '#85cde1aa' });
                    transition(1, '.floating-chip', { opacity: 0, y: 25 });
                    transition(1, '.plane-interface', { z: 0 });
                    transition(1, '.plane-logic', { z: -15 });
                    transition(1, '.plane-foundation', { z: -30 });
                    // 02: the blueprint becomes a polished, responsive interface.
                    transition(2, assembly, { rotationX: 8, rotationY: -17, rotationZ: -5, scale: mobile ? 1.03 : 1.02 });
                    transition(2, '.blueprint-guides', { opacity: 0 });
                    transition(2, detail, { opacity: 1 });
                    transition(2, '.plane-interface', { z: 28 });
                    transition(2, '.ui-fragment', { background: '#14283f', borderColor: '#87b6e740' });
                    transition(2, '.responsive-device', { opacity: 1, x: mobile ? -30 : 0, y: 0, rotationZ: 5 }, .4, .98);
                    transition(2, '.chip-design', { opacity: 1, x: -12, y: -8, rotationZ: -3 });
                    // 03: the same product opens into its functional layers.
                    transition(3, assembly, { rotationX: 52, rotationY: 0, rotationZ: -27, scale: .92 });
                    transition(3, '.plane-interface', { z: 135 });
                    transition(3, '.plane-logic', { z: -4 });
                    transition(3, '.plane-foundation', { z: -135 });
                    transition(3, '.logic-title, .code-fragment, .logic-modules', { opacity: 1 });
                    transition(3, detail, { opacity: .4 });
                    transition(3, '.chip-design', { opacity: 0 });
                    transition(3, '.responsive-device', { opacity: 0, x: 25, y: 35 }, 0, .5);
                    transition(3, '.chip-code', { opacity: 1, x: 20, y: 35 });
                    // 04: layers reunite and connect to the wider business ecosystem.
                    transition(4, assembly, { rotationX: 14, rotationY: -16, rotationZ: -8, scale: .72 });
                    transition(4, '.plane-interface', { z: 20 });
                    transition(4, '.plane-logic', { z: -10 });
                    transition(4, '.plane-foundation', { z: -40 });
                    transition(4, detail, { opacity: 1 });
                    transition(4, '.chip-code', { opacity: 0 });
                    transition(4, '.eco-node', { opacity: 1, scale: 1 }, .35, 1);
                    transition(4, '.ecosystem-paths', { opacity: .65 }, .25, .6);
                    transition(4, '.ecosystem-paths path', { strokeDashoffset: 0 }, .25, .95);
                    transition(4, '.coordinate-bottom', { opacity: 0 });
                    // 05: the world recedes to give the real work an uncluttered stage.
                    transition(5, stage, { opacity: .12, y: -35 }, .4, 1);
                    // 06: every layer returns as one connected structure.
                    transition(6, stage, { opacity: 1, y: 0 }, .68, .98);
                    transition(6, assembly, { rotationX: 39, rotationY: -10, rotationZ: -24, scale: .83 }, .7, 1);
                    transition(6, '.plane-interface', { z: 70 }, .7, 1);
                    transition(6, '.plane-logic', { z: 0 }, .7, 1);
                    transition(6, '.plane-foundation', { z: -70 }, .7, 1);
                    transition(6, '.eco-node', { scale: .88 }, .7, 1);
                    // Explicit tail avoids stretching the final segment as copy height changes.
                    master.to({}, { duration: Math.max(1, total - points[6]) }, points[6]);

                    // Local foreground timelines never write to assembly-owned properties.
                    // They are scrubbed too, and reverse with the browser's scroll position.
                    chapters.slice(1).forEach(section => {
                        const heading = section.querySelector('[data-heading]');
                        if (!heading) return;
                        gsap.fromTo(heading, { y: mobile ? 16 : 35, clipPath: 'inset(0 0 12% 0)' }, {
                            y: 0, clipPath: 'inset(0 0 0% 0)', ease: 'none',
                            scrollTrigger: { trigger: section, start: 'top 82%', end: 'top 25%', scrub: true },
                        });
                    });
                    $('.product-card').forEach((card, i) => {
                        gsap.fromTo(card.querySelector('.product-art'), { y: mobile ? 20 : 45, scale: .97 }, {
                            y: 0, scale: 1, ease: 'none',
                            scrollTrigger: { trigger: card, start: 'top 95%', end: 'top 45%', scrub: true },
                        });
                        if (!mobile) gsap.fromTo(card.querySelector('.product-art > div'), { y: -20 }, {
                            y: 25, ease: 'none', scrollTrigger: { trigger: card, start: 'top bottom', end: 'bottom top', scrub: true },
                        });
                    });
                }, world);
                ScrollTrigger.refresh();
            }
            build();
            const onResize = () => {
                // Ignore mobile browser toolbar movement; rebuild on layout/orientation changes.
                if (window.innerWidth === width && Math.abs(window.innerHeight - height) < 120) return;
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    width = window.innerWidth;
                    height = window.innerHeight;
                    build();
                }, 180);
            };
            window.addEventListener('resize', onResize, { passive: true });
            return () => {
                clearTimeout(resizeTimer);
                window.removeEventListener('resize', onResize);
                sceneContext?.revert();
                links.forEach(link => link.removeAttribute('aria-current'));
            };
        });
    }
    connectStory();

    // Retain the existing chat service, loading it only when a visitor requests it.
    const chat = document.querySelector('#story-chat');
    const chatStatus = document.querySelector('#chat-status');
    const openChat = () => {
        if (window.Tawk_API?.maximize) { window.Tawk_API.maximize(); return; }
        chat.disabled = true;
        chatStatus.textContent = 'Connecting you to Webzy…';
        window.Tawk_API = window.Tawk_API || {};
        window.Tawk_LoadStart = new Date();
        const timeout = setTimeout(() => {
            chatStatus.textContent = 'Chat is taking a moment. You can also use our contact form.';
        }, 12000);
        window.Tawk_API.onLoad = () => {
            clearTimeout(timeout);
            chatStatus.textContent = '';
            chat.disabled = false;
            window.Tawk_API.maximize();
        };
        const script = document.createElement('script');
        script.src = 'https://embed.tawk.to/616ed34af7c0440a591efc84/1ficein0j';
        script.async = true;
        script.charset = 'UTF-8';
        script.crossOrigin = 'anonymous';
        script.onerror = () => {
            clearTimeout(timeout);
            chatStatus.textContent = 'Chat is unavailable. Please use our contact form.';
            chat.disabled = false;
            script.remove();
        };
        document.head.appendChild(script);
    };
    chat?.addEventListener('click', openChat);

    // Navigation enhancement is homepage-scoped; the shared header owns its toggle.
    const drawer = document.querySelector('#header-mobile-nav');
    const toggle = document.querySelector('#header-mobile-toggle');
    if (drawer && toggle) {
        const syncDrawer = () => {
            const focusWasInside = drawer.contains(document.activeElement);
            const closed = toggle.getAttribute('aria-expanded') !== 'true';
            drawer.inert = closed;
            if (closed && focusWasInside) toggle.focus();
        };
        const observer = new MutationObserver(syncDrawer);
        observer.observe(toggle, { attributes: true, attributeFilter: ['aria-expanded'] });
        syncDrawer();
        const trapFocus = event => {
            if (event.key !== 'Tab' || toggle.getAttribute('aria-expanded') !== 'true') return;
            const focusable = [toggle, ...drawer.querySelectorAll('a[href], button')].filter(el => el.getClientRects().length);
            const first = focusable[0], last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        };
        document.addEventListener('keydown', trapFocus);
        dispose = () => { observer.disconnect(); document.removeEventListener('keydown', trapFocus); };
    }
    // Preserve live state for bfcache; clean up all owned triggers on real navigation/HMR.
    const cleanup = event => { if (!event?.persisted) { media.revert(); dispose(); chat?.removeEventListener('click', openChat); } };
    const restore = event => { if (event.persisted) ScrollTrigger.refresh(); };
    window.addEventListener('pagehide', cleanup);
    window.addEventListener('pageshow', restore);
    if (import.meta.hot) import.meta.hot.dispose(() => { cleanup(); window.removeEventListener('pagehide', cleanup); window.removeEventListener('pageshow', restore); });
}
