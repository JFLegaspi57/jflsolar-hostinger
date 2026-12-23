{{-- Page motion for content pages (Services and its sub-pages, and the About us pages): sections, headings, pictures and cards fade and
     slide in as they come into view (and play again when scrolled back up), and cards lift with a gold edge on hover.
     The page banner (first section) stays put. Off for "reduce motion"; without JavaScript everything just shows. --}}
<style>
    .js-reveal [data-reveal] { opacity: 0; transform: translateY(32px); transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1), box-shadow .3s ease, border-color .3s ease; transition-delay: var(--reveal-delay, 0s); }
    .js-reveal [data-reveal="zoom"] { transform: scale(.94); }
    .js-reveal [data-reveal].is-in { opacity: 1; transform: none; }
    .js-reveal [data-reveal][data-hover].is-in:hover { transform: translateY(-6px); box-shadow: 0 18px 36px -16px rgb(15 23 42 / .3); border-color: var(--color-gold-500); }
    @media (prefers-reduced-motion: reduce) { .js-reveal [data-reveal] { opacity: 1; transform: none; transition: none; } }
</style>
<script>
(() => {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const main = document.getElementById('main');
    if (!main) return;
    document.documentElement.classList.add('js-reveal');
    // Sections of the page; pages built from a plain container (no sections) use their top-level blocks instead.
    // The page banner or header (the part with the page title) stays put.
    let sections = [...main.querySelectorAll(':scope > section, :scope > div > section')];
    sections = sections.concat([...main.children].filter((el) => /^(DIV|ARTICLE)$/.test(el.tagName) && !el.querySelector('section')));
    sections = sections.filter((s) => !s.querySelector('#page-hero-title, h1'));
    const targets = [];
    sections.forEach((sec) => {
        // Cards: boxed panels, grid items and articles (the outermost ones only).
        let cards = [...sec.querySelectorAll('[class*="radius-panel"], article, .grid > li, .grid > div, ul.grid > li')].filter((c) => c !== sec && !c.closest('dialog'));
        cards = cards.filter((c) => !cards.some((o) => o !== c && o.contains(c)));
        const blocks = [...sec.querySelectorAll('h2, h2 + p, picture, img')].filter((el) => !el.closest('dialog') && !cards.some((c) => c.contains(el)));
        if (!cards.length && !blocks.length) { sec.dataset.reveal = ''; targets.push(sec); return; }
        blocks.forEach((el, i) => { if (!el.closest('[data-reveal]')) { el.dataset.reveal = el.tagName === 'IMG' || el.tagName === 'PICTURE' ? 'zoom' : ''; el.style.setProperty('--reveal-delay', (i * 0.08) + 's'); targets.push(el); } });
        cards.forEach((el, i) => {
            el.dataset.reveal = ''; el.style.setProperty('--reveal-delay', (0.1 + (i % 3) * 0.12) + 's');
            if (/radius-panel/.test(el.className) || el.tagName === 'ARTICLE' || el.querySelector(':scope > article, :scope > [class*="radius-panel"]')) el.dataset.hover = '';
            // Once it has landed, hover reacts at once (no stagger delay).
            el.addEventListener('transitionend', (ev) => { if (ev.propertyName === 'opacity' && el.classList.contains('is-in')) el.style.setProperty('--reveal-delay', '0s'); });
            targets.push(el);
        });
    });
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) e.target.classList.add('is-in');
            else if (e.boundingClientRect.top > 0 || e.boundingClientRect.bottom < 0) {
                e.target.classList.remove('is-in');
                if (e.target.dataset.hover !== undefined) e.target.style.setProperty('--reveal-delay', '0.1s');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });
    targets.forEach((t) => io.observe(t));
})();
</script>
