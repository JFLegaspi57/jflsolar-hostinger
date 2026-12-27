{{-- Live "Your setup" picture: over the package banner/poster, it shows the inverter, battery and panels the visitor picked
     (rows with data-role="inv|bat|pv", options with data-img/data-name, data-base-slug/data-base-qty = the package's own choice). --}}
@once
<style>
    .live-setup { position: absolute; inset: 0; z-index: 2; overflow: hidden; display: flex; flex-direction: column; background: radial-gradient(ellipse 70% 70% at 60% 45%, #fff 0%, #f8fafc 60%, #eef1f5 100%); }
    .live-setup[hidden] { display: none; }
    .live-setup .ls-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .6rem .9rem; }
    .live-setup .ls-tag { background: #1f2a3c; color: #fff; font-weight: 800; font-size: .8rem; letter-spacing: .04em; text-transform: uppercase; border-radius: 999px; padding: .25rem .75rem; }
    .live-setup .ls-price { background: #ffb800; color: #1f2a3c; font-weight: 800; border-radius: 999px; padding: .25rem .8rem; font-variant-numeric: tabular-nums; }
    .live-setup .ls-row { flex: 1; min-height: 0; display: flex; align-items: flex-end; justify-content: center; padding: 6% 5% 2%; }
    .live-setup .ls-item { position: relative; display: flex; align-items: flex-end; justify-content: center; flex: none; }
    /* Each picture trimmed to the product and sized by script: as big as fits, never past the picture's edge (JF, 27 Dec 2026). */
    .live-setup img { display: block; width: auto; max-width: none; mix-blend-mode: multiply; }
    .live-setup .ls-n { position: absolute; top: .2rem; right: -.4rem; background: #f5a000; color: #fff; font-weight: 800; font-size: .8rem; border-radius: 999px; padding: .1rem .5rem; }
    .live-setup .ls-cap { text-align: center; font-size: .78rem; font-weight: 600; color: #334155; padding: 0 .5rem .5rem; }
    @media (min-width: 1024px) { [data-wide-banner] .live-setup .ls-row, [data-wide-banner] .live-setup .ls-head, [data-wide-banner] .live-setup .ls-cap { margin-left: 40%; } }
</style>
<script>
            // The banner/poster picture follows the chosen inverter, panels and battery.
    // Crops a product photo to the product itself (drops the white/transparent margin) so it can be shown as big as possible.
    window.jflTrimImg = window.jflTrimImg || ((cache) => (src) => cache[src] || (cache[src] = new Promise((res) => {
        const im = new Image();
        im.onload = () => {
            try {
                const w = im.naturalWidth, h = im.naturalHeight, c = document.createElement('canvas'); c.width = w; c.height = h;
                const x = c.getContext('2d'); x.drawImage(im, 0, 0);
                const d = x.getImageData(0, 0, w, h).data;
                let t = h, b = -1, l = w, r = -1;
                for (let y = 0; y < h; y++) for (let X = 0; X < w; X++) { const i = (y * w + X) * 4; if (d[i + 3] > 20 && (d[i] < 238 || d[i + 1] < 238 || d[i + 2] < 238)) { if (y < t) t = y; if (y > b) b = y; if (X < l) l = X; if (X > r) r = X; } }
                if (b < 0) return res({ src, a: w / h });
                const o = document.createElement('canvas'); o.width = r - l + 1; o.height = b - t + 1;
                o.getContext('2d').drawImage(c, l, t, o.width, o.height, 0, 0, o.width, o.height);
                res({ src: o.toDataURL('image/png'), a: o.width / o.height });
            } catch (e) { res({ src, a: im.naturalWidth / im.naturalHeight }); }
        };
        im.onerror = () => res({ src, a: 1 });
        im.src = src;
    })))({});
    window.jflLiveSetup = window.jflLiveSetup || ((form, total, peso) => {
                const parts = {};
                let changed = false;
                form.querySelectorAll('[data-line][data-role]').forEach((row) => {
                    const role = row.dataset.role;
                    if (!role || parts[role]) return;
                    const pick = row.querySelector('[data-product]');
                    const opt = pick.tagName === 'SELECT' ? pick.selectedOptions[0] : pick;
                    const qty = Math.max(0, parseInt(row.querySelector('[data-qty]').value, 10) || 0);
                    if ((opt.value || pick.value) !== row.dataset.baseSlug || qty !== +row.dataset.baseQty) changed = true;
                    parts[role] = { img: opt.dataset.img, qty, name: opt.dataset.name || (opt.textContent || '').split(' — ')[0].trim() };
                });
                document.querySelectorAll('[data-wide-banner], [data-poster-banner]').forEach((hero) => {
                    let box = hero.querySelector('.live-setup');
                    if (!changed) { if (box) box.hidden = true; return; }
                    if (!box) {
                        if (getComputedStyle(hero).position === 'static') hero.style.position = 'relative';
                        box = document.createElement('div'); box.className = 'live-setup'; box.setAttribute('aria-live', 'polite');
                        box.innerHTML = '<div class="ls-row"></div><p class="ls-cap"></p>';  // no "Your setup" tag or price on the picture (JF, 27 Dec 2026)
                        hero.appendChild(box);
                    }
                    box.hidden = false;
                    const row = box.querySelector('.ls-row');
                    row.replaceChildren();
                    const caps = [], groups = [];
                    [['inv', 1, .7], ['bat', 4, 1], ['pv', 1, 1]].forEach(([role, maxImgs, rel]) => {
                        const p = parts[role];
                        if (!p || !p.qty || !p.img) return;
                        const item = document.createElement('div'); item.className = 'ls-item ls-' + role;
                        const imgs = [];
                        for (let k = 0; k < Math.min(p.qty, maxImgs); k++) { const im = new Image(); im.alt = k ? '' : p.name; im.style.visibility = 'hidden'; item.appendChild(im); imgs.push(im); }
                        if (p.qty > 1) { const n = document.createElement('span'); n.className = 'ls-n'; n.textContent = '× ' + p.qty; item.appendChild(n); }
                        row.appendChild(item);
                        groups.push({ item, imgs, rel, src: p.img });
                        caps.push((p.qty > 1 ? p.qty + ' × ' : '') + p.name);
                    });
                    box.querySelector('.ls-cap').textContent = caps.join(' · ');
                    const tok = box._tok = (box._tok || 0) + 1;
                    Promise.all(groups.map((g) => window.jflTrimImg(g.src))).then((res) => {
                        if (box._tok !== tok) return;
                        groups.forEach((g, k) => { g.a = res[k].a; g.imgs.forEach((im) => { im.src = res[k].src; im.style.visibility = ''; }); });
                        box._layout = () => {
                            const cs = getComputedStyle(row);
                            const W = row.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight);
                            const H = row.clientHeight - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom);
                            if (W <= 0 || H <= 0) return;
                            const g1 = W * .05, g2 = W * .025;
                            let imgW = 0, gaps = Math.max(0, groups.length - 1) * g1;
                            groups.forEach((g) => { imgW += g.imgs.length * g.rel * H * g.a; gaps += (g.imgs.length - 1) * g2; });
                            const sc = Math.min(1, (W - gaps) / imgW);
                            row.style.gap = g1 + 'px';
                            groups.forEach((g) => { g.item.style.gap = g2 + 'px'; g.imgs.forEach((im) => { im.style.height = (g.rel * H * sc) + 'px'; }); });
                        };
                        box._layout();
                        if (!window.jflLsResize) { window.jflLsResize = true; addEventListener('resize', () => document.querySelectorAll('.live-setup').forEach((b) => b._layout && b._layout())); }
                    });
                });
            });
</script>
@endonce
