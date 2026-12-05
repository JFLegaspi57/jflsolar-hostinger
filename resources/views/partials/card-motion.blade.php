{{-- Loading motion for card grids (Products, Packages, Projects): the cards fade and slide up one after another
 (row by row) as the page loads and as they scroll into view, scrolling down or back up (from above they slide down);
 headings ($heads) slide in from the left. Off for visitors who prefer reduced motion; without JavaScript everything just shows.
 $grids: CSS selector of the grid containers (their children are the cards). --}}
<style>
    .js-pr [data-pr] { opacity: 0; transform: translateY(28px) scale(.98); transition: opacity .6s ease, transform .6s cubic-bezier(.2, .7, .2, 1); transition-delay: var(--pr-delay, 0s); }
    .js-pr [data-pr][data-pr-from="top"] { transform: translateY(-28px) scale(.98); }
    .js-pr [data-pr="head"] { transform: translateX(-24px); }
    .js-pr [data-pr].is-in { opacity: 1; transform: none; }
    .js-pr [data-pr].is-in img { animation: prImg .9s ease backwards; animation-delay: var(--pr-delay, 0s); }
    @keyframes prImg { from { transform: scale(1.08); } to { transform: scale(1); } }
    @media (prefers-reduced-motion: reduce) { .js-pr [data-pr] { opacity: 1; transform: none; transition: none; } .js-pr [data-pr].is-in img { animation: none; } }
</style>
<script>
(() => {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const lists = document.querySelectorAll(@js($grids));
    if (!lists.length) return;
    document.documentElement.classList.add('js-pr');
    const targets = [];
    @if (! empty($heads))document.querySelectorAll(@js($heads)).forEach((h) => { h.dataset.pr = 'head'; targets.push(h); });@endif
    lists.forEach((ul) => [...ul.children].forEach((li) => { li.dataset.pr = ''; targets.push(li); }));
    const io = new IntersectionObserver((entries) => {
        // Fully out of view: reset, and remember which side it left from (scrolling back up, it comes in from the top).
        entries.filter((e) => !e.isIntersecting).forEach((e) => {
            e.target.style.transition = 'none';
            e.target.dataset.prFrom = e.boundingClientRect.top < 0 ? 'top' : '';
            e.target.classList.remove('is-in');
            e.target.offsetWidth; e.target.style.transition = '';
        });
        // Cards entering together come in one after another, in reading order (reversed when coming from the top).
        const inc = entries.filter((e) => e.isIntersecting && e.intersectionRatio >= 0.08 && !e.target.classList.contains('is-in'))
            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left);
        if (inc.length && inc[0].target.dataset.prFrom === 'top') inc.reverse();
        inc.forEach((e, i) => { e.target.style.setProperty('--pr-delay', Math.min(i * 0.07, 0.6) + 's'); e.target.classList.add('is-in'); });
    }, { threshold: [0, 0.08] });
    targets.forEach((t) => io.observe(t));
})();
</script>
