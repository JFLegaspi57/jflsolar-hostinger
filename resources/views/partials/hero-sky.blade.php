{{-- Slowly drifting clouds for banner photos. Markup: <canvas data-hero-sky data-sky=".." data-fg=".." data-w data-h data-sh data-pos="5% 55%">
     placed over the photo. The sky strip slides behind the photo, whose own sky fades softly into it (the -fg image),
     so only the upper sky moves and nothing gets an outline. Drawn on a canvas many times a second; off for reduced
     motion and while scrolled away. --}}
@once
<script>
(() => {
    const SPEED = 12;
    const start = (c) => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { c.remove(); return; }
        const W = +c.dataset.w, H = +c.dataset.h, SH = +c.dataset.sh;
        const pos = (c.dataset.pos || '50% 50%').split(/\s+/).map((v) => parseFloat(v) / 100);
        const sky = new Image(), fg = new Image(), x = c.getContext('2d');
        let left = 2, on = true, run = false;
        const loop = (ms) => {
            if (!on) { run = false; return; }
            const r = c.getBoundingClientRect(), d = Math.min(window.devicePixelRatio || 1, 2);
            const cw = Math.max(1, Math.round(r.width * d)), ch = Math.max(1, Math.round(r.height * d));
            if (c.width !== cw || c.height !== ch) { c.width = cw; c.height = ch; }
            const s = Math.max(cw / W, ch / H);
            x.setTransform(s, 0, 0, s, (cw - W * s) * (pos[0] || 0), (ch - H * s) * (isNaN(pos[1]) ? .5 : pos[1]));
            const off = (ms / 1000 * SPEED) % (2 * W);
            for (let i = -1; i < 2; i++) {
                const sx = i * 2 * W - off;
                x.drawImage(sky, sx, 0, W, SH);
                x.save(); x.translate(sx + 2 * W, 0); x.scale(-1, 1); x.drawImage(sky, 0, 0, W, SH); x.restore();
            }
            x.drawImage(fg, 0, 0, W, H);
            requestAnimationFrame(loop);
        };
        const go = () => { if (!run && on && left === 0) { run = true; requestAnimationFrame(loop); } };
        const ready = () => { if (--left === 0) { c.style.opacity = '1'; go(); } };
        sky.onload = fg.onload = ready;
        sky.src = c.dataset.sky; fg.src = c.dataset.fg;
        new IntersectionObserver((es) => { on = es.some((e) => e.isIntersecting); go(); }).observe(c);
    };
    const all = () => document.querySelectorAll('canvas[data-hero-sky]').forEach(start);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', all); else all();
})();
</script>
@endonce
