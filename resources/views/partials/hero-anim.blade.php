{{-- Gentle "breeze" movement on parts of a banner photo (e.g. loose plastic wrap). Markup:
     <canvas data-hero-anim data-src="photo.jpg" data-cfg="photo-anim.json" data-pos="35% 60%"> over the photo.
     The photo is redrawn on the canvas and each listed area is shifted a few pixels, strip by strip, so it sways:
     [x, y, w, h, 'h' hangs down and sways sideways | 'v' lies across and lifts, amplitude px, phase].
     Off for reduced motion and while scrolled away. --}}
@once
<script>
(() => {
    const start = async (c) => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { c.remove(); return; }
        let cfg; try { cfg = await (await fetch(c.dataset.cfg)).json(); } catch (e) { c.remove(); return; }
        const W = cfg.w, H = cfg.h, F = cfg.flaps || [];
        const pos = (c.dataset.pos || '50% 50%').split(/\s+/).map((v) => parseFloat(v) / 100);
        const img = new Image(), x = c.getContext('2d');
        let on = true, run = false, loaded = false;
        const loop = (ms) => {
            if (!on) { run = false; return; }
            const r = c.getBoundingClientRect(), d = Math.min(window.devicePixelRatio || 1, 2);
            const cw = Math.max(1, Math.round(r.width * d)), ch = Math.max(1, Math.round(r.height * d));
            if (c.width !== cw || c.height !== ch) { c.width = cw; c.height = ch; }
            const s = Math.max(cw / W, ch / H);
            x.setTransform(s, 0, 0, s, (cw - W * s) * (pos[0] || 0), (ch - H * s) * (isNaN(pos[1]) ? .5 : pos[1]));
            const t = ms / 1000, gust = .55 + .45 * Math.sin(t * .6);
            x.drawImage(img, 0, 0, W, H);
            for (const [fx, fy, fw, fh, dir, a, ph] of F) {
                if (dir === 'h') for (let y = 0; y < fh; y += 2) { const k = y / fh; x.drawImage(img, fx, fy + y, fw, 2, fx + gust * a * k * Math.sin(t * 2.2 + ph + k * 2.5), fy + y, fw, 2); }
                else for (let i = 0; i < fw; i += 2) { const k = i / fw; x.drawImage(img, fx + i, fy, 2, fh, fx + i, fy + gust * a * k * Math.sin(t * 2.4 + ph + k * 3), 2, fh); }
            }
            requestAnimationFrame(loop);
        };
        const go = () => { if (!run && on && loaded) { run = true; requestAnimationFrame(loop); } };
        img.onload = () => { loaded = true; c.style.opacity = '1'; go(); };
        img.src = c.dataset.src;
        new IntersectionObserver((es) => { on = es.some((e) => e.isIntersecting); go(); }).observe(c);
    };
    const all = () => document.querySelectorAll('canvas[data-hero-anim]').forEach(start);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', all); else all();
})();
</script>
@endonce
