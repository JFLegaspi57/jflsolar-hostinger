{{-- Live "Your setup" picture: over the package banner/poster, it shows the inverter, battery and panels the visitor picked
     (rows with data-role="inv|bat|pv", options with data-img/data-name, data-base-slug/data-base-qty = the package's own choice). --}}
@once
<style>
    .live-setup { position: absolute; inset: 0; z-index: 2; display: flex; flex-direction: column; background: radial-gradient(ellipse 70% 70% at 60% 45%, #fff 0%, #f8fafc 60%, #eef1f5 100%); }
    .live-setup[hidden] { display: none; }
    .live-setup .ls-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .6rem .9rem; }
    .live-setup .ls-tag { background: #1f2a3c; color: #fff; font-weight: 800; font-size: .8rem; letter-spacing: .04em; text-transform: uppercase; border-radius: 999px; padding: .25rem .75rem; }
    .live-setup .ls-price { background: #ffb800; color: #1f2a3c; font-weight: 800; border-radius: 999px; padding: .25rem .8rem; font-variant-numeric: tabular-nums; }
    .live-setup .ls-row { flex: 1; min-height: 0; display: flex; align-items: flex-end; justify-content: center; gap: 2%; padding: 0 3% 2%; }
    .live-setup .ls-item { position: relative; height: 100%; display: flex; align-items: flex-end; justify-content: center; min-width: 0; }
    .live-setup img { max-height: 100%; max-width: 100%; object-fit: contain; mix-blend-mode: multiply; }
    .live-setup .ls-inv { height: 72%; } .live-setup .ls-bat { height: 92%; } .live-setup .ls-pv { height: 100%; }
    .live-setup .ls-inv img, .live-setup .ls-bat img { transform: scale(1.35); transform-origin: center bottom; }
    .live-setup .ls-bat img + img { margin-left: -55%; }
    .live-setup .ls-n { position: absolute; top: .2rem; right: -.4rem; background: #f5a000; color: #fff; font-weight: 800; font-size: .8rem; border-radius: 999px; padding: .1rem .5rem; }
    .live-setup .ls-cap { text-align: center; font-size: .78rem; font-weight: 600; color: #334155; padding: 0 .5rem .5rem; }
    @media (min-width: 1024px) { [data-wide-banner] .live-setup .ls-row, [data-wide-banner] .live-setup .ls-head, [data-wide-banner] .live-setup .ls-cap { margin-left: 40%; } }
</style>
<script>
            // The banner/poster picture follows the chosen inverter, panels and battery.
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
                        box.innerHTML = '<div class="ls-head"><span class="ls-tag">Your setup</span><span class="ls-price"></span></div><div class="ls-row"></div><p class="ls-cap"></p>';
                        hero.appendChild(box);
                    }
                    box.hidden = false;
                    box.querySelector('.ls-price').textContent = peso(total);
                    const row = box.querySelector('.ls-row');
                    row.replaceChildren();
                    const caps = [];
                    [['inv', 1], ['bat', 4], ['pv', 1]].forEach(([role, maxImgs]) => {
                        const p = parts[role];
                        if (!p || !p.qty || !p.img) return;
                        const item = document.createElement('div'); item.className = 'ls-item ls-' + role;
                        for (let k = 0; k < Math.min(p.qty, maxImgs); k++) { const im = new Image(); im.src = p.img; im.alt = k ? '' : p.name; item.appendChild(im); }
                        if (p.qty > 1) { const n = document.createElement('span'); n.className = 'ls-n'; n.textContent = '× ' + p.qty; item.appendChild(n); }
                        row.appendChild(item);
                        caps.push((p.qty > 1 ? p.qty + ' × ' : '') + p.name);
                    });
                    box.querySelector('.ls-cap').textContent = caps.join(' · ');
                });
            });
</script>
@endonce
