{{-- Slowly drifting clouds for banner photos. Markup: <canvas data-hero-sky data-sky=".." data-fg=".." data-w data-h data-sh data-pos="5% 55%">
     placed over the photo. The sky strip slides behind the photo, whose own sky fades softly into it (the -fg image),
     so only the upper sky moves and nothing gets an outline. Drawn on a canvas many times a second; off for reduced
     motion and while scrolled away. --}}
@once
<script>
(() => {
    const SPEED = 12;
    const auto = (img) => {
        const W = Math.min(1280, img.naturalWidth), H = Math.round(img.naturalHeight * W / img.naturalWidth);
        if (!W || !H) return null;
        const mk = (w, h) => { const k = document.createElement('canvas'); k.width = w; k.height = h; return k; };
        const fg = mk(W, H), fx = fg.getContext('2d');
        fx.drawImage(img, 0, 0, W, H);
        let px; try { px = fx.getImageData(0, 0, W, H); } catch (e) { return null; }
        const d = px.data, isSky = (i) => {
            const r = d[i], g = d[i + 1], b = d[i + 2], v = Math.max(r, g, b), s = v ? (v - Math.min(r, g, b)) * 255 / v : 0;
            return (b - r > 12 && v > 140) || (v > 200 && s < 45);
        };
        const depth = new Array(W);
        for (let xx = 0; xx < W; xx++) {
            let y = 0, gap = 0, last = 0;
            for (; y < H * .8; y++) { if (isSky((y * W + xx) * 4)) { last = y + 1; gap = 0; } else if (++gap > 12) break; }
            depth[xx] = last;
        }
        const sorted = depth.slice().sort((p, q) => p - q), pct = (q) => sorted[Math.min(W - 1, Math.floor(q * W))];
        if (pct(.5) < H * .1) return null; // hardly any sky: leave the photo still
        const SH = Math.round(Math.min(H * .75, pct(.95) + 10)), full = Math.max(30, Math.round(pct(.02) * .85));
        let x0 = W, x1 = 0; const p60 = pct(.6);
        depth.forEach((v, i) => { if (v >= p60) { x0 = Math.min(x0, i); x1 = Math.max(x1, i); } });
        // keep a margin away from anything standing in the sky, then soften the edge sideways
        const R = 14, lo = depth.map((_, i) => { let m = 1e9; for (let j = Math.max(0, i - R); j <= Math.min(W - 1, i + R); j++) m = Math.min(m, depth[j]); return m - 14; });
        const edge = lo.map((_, i) => { let t = 0, n = 0; for (let j = Math.max(0, i - 10); j <= Math.min(W - 1, i + 10); j++) { t += lo[j]; n++; } return Math.min(t / n, lo[i] + 6, SH); });
        const F = 26;
        for (let xx = 0; xx < W; xx++) for (let y = 0; y < SH; y++) {
            const al = Math.max(0, Math.min(1, (y - (edge[xx] - F)) / F));
            d[(y * W + xx) * 4 + 3] = Math.round(al * 255);
        }
        fx.putImageData(px, 0, 0);
        const sky = mk(W, SH), sx = sky.getContext('2d'), bh = Math.max(full, 40);
        sx.drawImage(img, x0 * img.naturalWidth / W, 0, (x1 - x0 + 1) * img.naturalWidth / W, bh * img.naturalWidth / W, 0, 0, W, SH);
        let mr = 0, mg = 0, mb = 0, n = 0;
        for (let y = Math.max(0, full - 10); y < full; y++) for (let xx = x0; xx <= x1; xx += 4) { const i = (y * W + xx) * 4; mr += d[i]; mg += d[i + 1]; mb += d[i + 2]; n++; }
        if (n) {
            const col = 'rgba(' + [mr / n, mg / n, mb / n].map(Math.round).join(',');
            const gr = sx.createLinearGradient(0, SH * .6, 0, SH); gr.addColorStop(0, col + ',0)'); gr.addColorStop(1, col + ',1)');
            sx.fillStyle = gr; sx.fillRect(0, SH * .6, W, SH * .4);
        }
        return { W, H, SH, sky, fg };
    };
    const start = (c) => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { c.remove(); return; }
        let W = +c.dataset.w, H = +c.dataset.h, SH = +c.dataset.sh;
        const pos = (c.dataset.pos || '50% 50%').split(/\s+/).map((v) => parseFloat(v) / 100);
        let sky = new Image(), fg = new Image(), left = 2, on = true, run = false;
        const x = c.getContext('2d');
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
        if (c.dataset.src) {
            // Uploaded photo (e.g. course banners): find its sky in the browser and build the strip and the photo layer here.
            const img = new Image();
            img.onload = () => {
                const a = auto(img);
                if (!a) { c.remove(); return; }
                ({ W, H, SH, sky, fg } = a); left = 0; c.style.opacity = '1'; go();
            };
            img.onerror = () => c.remove();
            img.src = c.dataset.src;
        } else {
            sky.onload = fg.onload = ready;
            sky.src = c.dataset.sky; fg.src = c.dataset.fg;
        }
        new IntersectionObserver((es) => { on = es.some((e) => e.isIntersecting); go(); }).observe(c);
    };
    const all = () => document.querySelectorAll('canvas[data-hero-sky]').forEach(start);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', all); else all();
})();
</script>
@endonce
