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
        const d = px.data, N = W * H, sky = new Uint8Array(N);
        for (let i = 0; i < N; i++) {
            const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2], v = Math.max(r, g, b), s = v ? (v - Math.min(r, g, b)) * 255 / v : 0;
            sky[i] = ((b - r > 12 && v > 140) || (v > 200 && s < 45)) ? 1 : 0;
        }
        // the sun and its bright core stay put: very bright pixels (and 40px around them) never count as sky
        const sun = new Uint8Array(N); let sunN = 0;
        for (let i = 0; i < N; i++) { const v = Math.min(d[i * 4], d[i * 4 + 1], d[i * 4 + 2]); if (v >= 250) { sun[i] = 1; sunN++; } }
        if (sunN && sunN < N * .05) {
            const R = 40, xs = [], ys = [];
            for (let i = 0; i < N; i++) if (sun[i]) { xs.push(i % W); ys.push((i / W) | 0); }
            const cx = xs.reduce((p, q) => p + q, 0) / xs.length, cy = ys.reduce((p, q) => p + q, 0) / ys.length;
            const rad = Math.sqrt(sunN / Math.PI) + R;
            for (let y = Math.max(0, cy - rad | 0); y < Math.min(H, cy + rad + 1); y++) for (let x = Math.max(0, cx - rad | 0); x < Math.min(W, cx + rad + 1); x++) if ((x - cx) ** 2 + (y - cy) ** 2 < rad * rad) sky[y * W + x] = 0;
        }
        // keep only sky joined to the top edge
        const top = new Uint8Array(N), q = new Int32Array(N); let qh = 0, qt = 0;
        for (let x = 0; x < W; x++) if (sky[x]) { top[x] = 1; q[qt++] = x; }
        while (qh < qt) {
            const i = q[qh++], x = i % W, y = (i / W) | 0;
            const nb = [x > 0 ? i - 1 : -1, x < W - 1 ? i + 1 : -1, y > 0 ? i - W : -1, y < H - 1 ? i + W : -1];
            for (const j of nb) if (j >= 0 && sky[j] && !top[j]) { top[j] = 1; q[qt++] = j; }
        }
        let skyPx = 0, SH = 0;
        for (let y = 0; y < H; y++) { let c = 0; for (let x = 0; x < W; x++) c += top[y * W + x]; skyPx += c; if (c > W * .03) SH = y + 1; }
        if (skyPx < N * .06) return null; // hardly any sky: leave the photo still
        SH = Math.min(SH + 4, Math.round(H * .8));
        // fill small holes (birds, wires, thin cloud gaps) inside the sky: close = dilate then erode
        const minmax = (src, r, isMin) => {
            const t = new Uint8Array(N), o = new Uint8Array(N);
            for (let y = 0; y < SH; y++) for (let x = 0; x < W; x++) {
                let m = isMin ? 1 : 0; for (let k = -r; k <= r && (isMin ? m : !m); k++) { const xx = x + k; const v = xx < 0 || xx >= W ? (isMin ? 0 : 0) : src[y * W + xx]; m = isMin ? Math.min(m, v) : Math.max(m, v); }
                t[y * W + x] = m;
            }
            for (let y = 0; y < SH; y++) for (let x = 0; x < W; x++) {
                let m = isMin ? 1 : 0; for (let k = -r; k <= r && (isMin ? m : !m); k++) { const yy = y + k; const v = yy < 0 ? (isMin ? 1 : 0) : yy >= SH ? 0 : t[yy * W + x]; m = isMin ? Math.min(m, v) : Math.max(m, v); }
                o[y * W + x] = m;
            }
            return o;
        };
        const closed = minmax(minmax(top, 3, false), 3, true);
        const core = minmax(closed, 12, true); // stay 12px away from roofs, people, vents
        // soft edge: blur the core (three box passes ~ gaussian 12)
        let a = new Float32Array(N); for (let i = 0; i < N; i++) a[i] = core[i];
        const box = (src, r) => {
            const t = new Float32Array(N), o = new Float32Array(N);
            for (let y = 0; y < SH; y++) { let s = 0; const row = y * W; for (let x = -r; x < W; x++) { if (x + r < W) s += src[row + x + r]; if (x - r - 1 >= 0) s -= src[row + x - r - 1]; if (x >= 0) t[row + x] = s / (2 * r + 1); } }
            for (let x = 0; x < W; x++) { let s = 0; for (let y = -r; y < SH; y++) { if (y + r < SH) s += t[(y + r) * W + x]; if (y - r - 1 >= 0) s -= t[(y - r - 1) * W + x]; if (y >= 0) o[y * W + x] = s / (2 * r + 1); } }
            return o;
        };
        a = box(box(box(a, 7), 7), 7);
        const src = new Uint8ClampedArray(d);
        // only the open sky above roofs and people moves (nothing has to be made up there); it fades out above them
        let cut = SH; for (let y = 0; y < SH; y++) { let c = 0; for (let x = 0; x < W; x++) c += core[y * W + x]; if (c < W * .85) { cut = y; break; } }
        if (cut < H * .12) return null;
        for (let y = 0; y < SH; y++) { const vr = Math.max(0, Math.min(1, (cut - y) / 60)); for (let x = 0; x < W; x++) { const i = y * W + x, al = Math.min(1, a[i] * 1.15, vr); d[i * 4 + 3] = Math.round(255 * (1 - al)); } }
        fx.putImageData(px, 0, 0);
        // moving layer: the photo's own sky; where something blocks it, filled sideways from the nearest open sky in that row
        const st = mk(W, SH), sx = st.getContext('2d'), out = sx.createImageData(W, SH), o = out.data, near = new Int32Array(W);
        for (let y = 0; y < SH; y++) {
            let last = -1; for (let x = 0; x < W; x++) { if (core[y * W + x]) last = x; near[x] = last; }
            let next = -1, any = false;
            for (let x = W - 1; x >= 0; x--) {
                if (core[y * W + x]) next = x;
                const l = near[x], k = l < 0 ? next : next < 0 ? l : (x - l <= next - x ? l : next), t = (y * W + x) * 4;
                if (k >= 0) { const f = (y * W + k) * 4; o[t] = src[f]; o[t + 1] = src[f + 1]; o[t + 2] = src[f + 2]; any = true; }
                o[t + 3] = 255;
            }
            if (!any && y > 0) o.copyWithin(y * W * 4, (y - 1) * W * 4, y * W * 4);
        }
        sx.putImageData(out, 0, 0);
        return { W, H, SH, sky: st, fg };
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
            const off = (ms / 1000 * (+c.dataset.speed || SPEED)) % (2 * W);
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
