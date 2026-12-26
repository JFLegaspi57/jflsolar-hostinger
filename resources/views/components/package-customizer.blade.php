{{-- "Customize this package" on complete (installed) packages: change the linked parts (e.g. panels and batteries), see the estimated price, then ask about that setup. --}}
@props(['pkg', 'lines'])
@php
    use App\Support\PackageBuilder;
    use App\Support\PackageCustomizer;
    use App\Support\Pricing;
    use App\Support\Ui;
    $base = PackageCustomizer::basePrice($pkg);
    $extras = PackageCustomizer::extras();
    // A part's photo (cover image), for the live "Your setup" picture over the package banner/poster.
    $img = function ($o) { $m = $o->images?->firstWhere('is_cover', true) ?? $o->images?->first(); return $m ? $m->url($m->bestWidth(640)) : ''; };
    // Main parts shown in that picture: inverter, solar panels, battery (not breakers or cables).
    $role = fn ($l) => preg_match('/inverter/i', $l) ? 'inv' : (preg_match('/panel/i', $l) ? 'pv' : (preg_match('/^batter(y|ies)$/i', trim($l)) ? 'bat' : ''));
    $label = fn ($o) => trim(($o->brand && $o->brand !== 'Generic' && ! str_starts_with($o->name, $o->brand) ? $o->brand.' ' : '').$o->name);
@endphp
{{-- Hidden until the visitor clicks "Customize This Package" (link to #customize); stays open after that. --}}
<style>
    #customize:not(:target):not(.is-open) { display: none; }
    /* Live "Your setup" picture over the banner/poster while the visitor changes the main parts. */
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
    body:has(#customize:target) [data-ask-package], body:has(#customize.is-open) [data-ask-package] { margin-top: 0; }
    body:has(#customize:target) [data-components-list], body:has(#customize.is-open) [data-components-list] { display: none; }
    body:has(#customize:target) [data-solar-overview], body:has(#customize.is-open) [data-solar-overview] { display: none; }
</style>
<section id="customize" aria-labelledby="customize-title" style="scroll-margin-top: 7rem" class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-5 sm:p-6">
    <h2 id="customize-title" class="text-xl font-bold text-steel-950">Customize this package</h2>
    <p class="mt-1 text-steel-700">Change the quantity of any part, set it to 0 to remove it, or add other parts we have available. You'll see the estimated price of your own setup.</p>
    <form method="get" action="/contact" class="mt-4" data-pkg-custom data-base="{{ $base }}">
        <input type="hidden" name="package" value="{{ $pkg->slug }}">
        <input type="hidden" name="custom" value="1">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-[0.95rem]">
                <caption class="sr-only">Parts you can change in {{ $pkg->name }}</caption>
                <thead class="border-b border-steel-300 text-xs tracking-wide text-steel-600 uppercase">
                    <tr><th scope="col" class="py-2 pr-4 font-semibold">Part</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Unit price</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Qty</th><th scope="col" class="py-2 text-right font-semibold">Change</th></tr>
                </thead>
                <tbody class="divide-y divide-steel-200">
                    @foreach ($lines as $line)
                        @php $first = $line['options'][0]; $i = $line['index']; @endphp
                        <tr data-line data-base-qty="{{ $line['quantity'] }}" data-base-price="{{ (float) $first->price_php }}" data-role="{{ $role($line['label']) }}" data-base-slug="{{ $first->slug }}">
                            <td class="py-3 pr-4 align-top" style="min-width: 14rem">
                                <span class="block font-semibold text-steel-950">{{ $line['label'] }}</span>
                                <span class="block text-sm text-steel-600">Package has {{ $line['quantity'] }}</span>
                                @if (count($line['options']) > 1)
                                    <label for="cp-{{ $i }}" class="sr-only">Choose the {{ mb_strtolower($line['label']) }}</label>
                                    <select id="cp-{{ $i }}" name="p[{{ $i }}]" data-product class="mt-1 min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-2.5 text-[0.95rem] text-steel-950">
                                        @foreach ($line['options'] as $o)
                                            <option value="{{ $o->slug }}" data-img="{{ $img($o) }}" data-price="{{ (float) $o->price_php }}" data-w="{{ PackageBuilder::rating($o, 'W') }}" data-kwh="{{ PackageBuilder::rating($o, 'kWh') }}">{{ $label($o) }} — {{ Pricing::formatPhp($o->price_php) }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="hidden" name="p[{{ $i }}]" value="{{ $first->slug }}" data-product data-name="{{ $label($first) }}" data-img="{{ $img($first) }}" data-price="{{ (float) $first->price_php }}" data-w="{{ PackageBuilder::rating($first, 'W') }}" data-kwh="{{ PackageBuilder::rating($first, 'kWh') }}">
                                    <a href="/products/{{ $first->slug }}" class="text-steel-700 underline">{{ $label($first) }}</a>
                                @endif
                            </td>
                            <td class="py-3 pr-4 text-right align-top whitespace-nowrap tabular" data-unit>{{ Pricing::formatPhp($first->price_php) }}</td>
                            <td class="py-3 pr-4 text-right align-top">
                                <label for="cq-{{ $i }}" class="sr-only">Quantity of {{ mb_strtolower($line['label']) }}</label>
                                <input id="cq-{{ $i }}" name="q[{{ $i }}]" type="number" inputmode="numeric" min="0" max="99" step="1" value="{{ $line['quantity'] }}" data-qty
                                    style="width: 5rem" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 bg-white px-2.5 text-right text-base text-steel-950 tabular">
                                <button type="button" data-remove class="mt-1 block w-full text-right text-sm font-semibold text-steel-700 underline">Remove<span class="sr-only"> {{ mb_strtolower($line['label']) }}</span></button>
                            </td>
                            <td class="py-3 text-right align-top font-semibold whitespace-nowrap text-steel-950 tabular" data-change>₱0</td>
                        </tr>
                    @endforeach
                </tbody>
                <tbody class="divide-y divide-steel-200" data-added></tbody>
            </table>
        </div>
        @if ($extras)
            <div class="mt-4 rounded-[var(--radius-panel)] border border-dashed border-steel-400 p-4" data-add-part>
                <p class="font-semibold text-steel-950">Add a part</p>
                <div class="mt-2 flex flex-wrap items-end gap-3">
                    <label class="grid min-w-0 flex-1 gap-1 text-sm font-semibold text-steel-800" style="min-width: 14rem">Part
                        <select data-add-select class="min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-2.5 text-[0.95rem] font-normal text-steel-950">
                            <option value="">Choose a part…</option>
                            @foreach ($extras as $group => $items)
                                <optgroup label="{{ $group }}">
                                    @foreach ($items as $o)
                                        <option value="{{ $o->slug }}" data-price="{{ (float) $o->price_php }}" data-name="{{ $label($o) }}" data-w="{{ PackageBuilder::rating($o, 'W') }}" data-kwh="{{ PackageBuilder::rating($o, 'kWh') }}">{{ $label($o) }} — {{ Pricing::formatPhp($o->price_php) }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-steel-800">Qty
                        <input type="number" inputmode="numeric" min="1" max="999" step="1" value="1" data-add-qty style="width: 5rem" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 bg-white px-2.5 text-right text-base font-normal text-steel-950 tabular">
                    </label>
                    <button type="button" data-add-button class="{{ Ui::button('secondary', 'md') }}">Add</button>
                </div>
            </div>
        @endif
        <dl class="mt-5 space-y-1 rounded-[var(--radius-panel)] bg-steel-50 p-4">
            <div class="flex justify-between gap-4 text-steel-700"><dt>Package price</dt><dd class="tabular">{{ Pricing::formatPhp($base) }}</dd></div>
            <div class="flex justify-between gap-4 text-steel-700"><dt>Your changes</dt><dd class="tabular" data-changes>₱0</dd></div>
            <div class="flex justify-between gap-4 text-steel-700" data-cap hidden><dt>Your setup</dt><dd class="text-right" data-cap-text></dd></div>
            <div class="flex justify-between gap-4 border-t border-steel-300 text-lg font-extrabold text-steel-950" style="padding-top: .5rem; margin-top: .5rem"><dt>Estimated price</dt><dd class="tabular" data-total>{{ Pricing::formatPhp($base) }}</dd></div>
        </dl>
        <p class="mt-2 text-sm text-steel-600">Parts are added or taken away at our current prices; installation stays included. Availability of each part is confirmed by our Sales staff, and the final price after the site ocular inspection.</p>
    </form>
    <script>
        (() => {
            const box = document.getElementById('customize');
            const open = () => { if (location.hash === '#customize') box.classList.add('is-open'); };
            open();
            window.addEventListener('hashchange', open);
            document.addEventListener('click', (e) => {
                const a = e.target.closest('a[href="#customize"]');
                if (a) { box.classList.add('is-open'); }
            });
        })();
        (() => {
            const form = document.querySelector('[data-pkg-custom]');
            if (!form) return;
            const peso = (n) => (n < 0 ? '−₱' : '₱') + Math.round(Math.abs(n)).toLocaleString('en-PH');
            // The banner/poster picture follows the chosen inverter, panels and battery.
            const livePicture = (total) => {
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
            };
            const update = () => {
                let changes = 0, watts = 0, kwh = 0, hasW = false, hasKwh = false;
                form.querySelectorAll('[data-line]').forEach((row) => {
                    const pick = row.querySelector('[data-product]');
                    const opt = pick.tagName === 'SELECT' ? pick.selectedOptions[0] : pick;
                    const price = parseFloat(opt.dataset.price) || 0;
                    const qty = Math.max(0, Math.min(99, parseInt(row.querySelector('[data-qty]').value, 10) || 0));
                    const change = qty * price - (+row.dataset.baseQty) * (+row.dataset.basePrice);
                    row.querySelector('[data-unit]').textContent = peso(price);
                    row.querySelector('[data-change]').textContent = change > 0 ? '+' + peso(change) : peso(change);
                    changes += change;
                    if (+opt.dataset.w) { watts += qty * (+opt.dataset.w); hasW = true; }
                    if (+opt.dataset.kwh) { kwh += qty * (+opt.dataset.kwh); hasKwh = true; }
                });
                form.querySelector('[data-changes]').textContent = changes > 0 ? '+' + peso(changes) : peso(changes);
                // The Download BOM Quotation button follows this setup.
                const link = document.querySelector('a[data-quotation-link]');
                if (link) {
                    const params = new URLSearchParams();
                    new FormData(form).forEach((v, k) => { if (k !== 'package' && k !== 'custom') params.append(k, v); });
                    const base = link.getAttribute('href').split('?')[0];
                    link.setAttribute('href', changes !== 0 || form.querySelector('[data-extra]') || [...form.querySelectorAll('[data-line]:not([data-extra])')].some((r) => +r.querySelector('[data-qty]').value !== +r.dataset.baseQty || (r.querySelector('select[data-product]') && r.querySelector('select[data-product]').selectedIndex > 0)) ? base + '?' + params.toString() : base);
                }
                const total = Math.max(0, (+form.dataset.base) + changes);
                form.querySelector('[data-total]').textContent = peso(total);
                // The price at the upper right follows the setup in real time.
                const head = document.querySelector('[data-aside-price] p.font-extrabold');
                if (head) {
                    if (!head.dataset.orig) head.dataset.orig = head.textContent;
                    head.textContent = changes !== 0 ? peso(total) : head.dataset.orig;
                    let tag = document.querySelector('[data-aside-est]');
                    if (!tag) { tag = document.createElement('p'); tag.setAttribute('data-aside-est', ''); tag.className = 'text-sm font-bold tracking-wide uppercase'; tag.style.color = '#b45309'; head.before(tag); }
                    tag.textContent = changes !== 0 ? 'Your estimated price' : '';
                    tag.hidden = changes === 0;
                }
                livePicture(total);
                const parts = [];
                if (hasW) parts.push((Math.round(watts / 10) / 100) + ' kWp of solar panels');
                if (hasKwh) parts.push((Math.round(kwh * 100) / 100) + ' kWh of batteries');
                form.querySelector('[data-cap]').hidden = !parts.length;
                form.querySelector('[data-cap-text]').textContent = parts.join(' · ');
            };
            form.addEventListener('input', update);
            form.addEventListener('change', update);
            form.addEventListener('click', (e) => {
                const rm = e.target.closest('[data-remove]');
                if (rm) {
                    const row = rm.closest('tr');
                    if (row.hasAttribute('data-extra')) { row.remove(); } else { row.querySelector('[data-qty]').value = 0; }
                    update();
                    return;
                }
                if (e.target.closest('[data-add-button]')) {
                    const sel = form.querySelector('[data-add-select]');
                    const opt = sel.selectedOptions[0];
                    const n = Math.max(1, Math.min(999, parseInt(form.querySelector('[data-add-qty]').value, 10) || 1));
                    if (!opt || !opt.value) { sel.focus(); return; }
                    let row = form.querySelector('[data-extra="' + CSS.escape(opt.value) + '"]');
                    if (row) {
                        const q = row.querySelector('[data-qty]');
                        q.value = Math.min(999, (parseInt(q.value, 10) || 0) + n);
                    } else {
                        row = document.createElement('tr');
                        row.setAttribute('data-line', '');
                        row.setAttribute('data-extra', opt.value);
                        row.dataset.baseQty = '0';
                        row.dataset.basePrice = '0';
                        const td = (cls) => { const c = document.createElement('td'); c.className = cls; row.appendChild(c); return c; };
                        const c1 = td('py-3 pr-4 align-top');
                        const name = document.createElement('span'); name.className = 'block font-semibold text-steel-950'; name.textContent = opt.dataset.name;
                        const note = document.createElement('span'); note.className = 'block text-sm text-steel-600'; note.textContent = 'Added part';
                        const hid = document.createElement('input'); hid.type = 'hidden'; hid.setAttribute('data-product', ''); hid.value = opt.value;
                        ['price', 'w', 'kwh'].forEach((k) => { hid.dataset[k] = opt.dataset[k] || '0'; });
                        c1.append(name, note, hid);
                        td('py-3 pr-4 text-right align-top whitespace-nowrap tabular').setAttribute('data-unit', '');
                        const c3 = td('py-3 pr-4 text-right align-top');
                        const q = document.createElement('input');
                        q.type = 'number'; q.min = '0'; q.max = '999'; q.step = '1'; q.value = n; q.name = 'a[' + opt.value + ']';
                        q.setAttribute('data-qty', ''); q.setAttribute('aria-label', 'Quantity of ' + opt.dataset.name);
                        q.style.width = '5rem'; q.className = 'min-h-11 rounded-[var(--radius-control)] border border-steel-500 bg-white px-2.5 text-right text-base text-steel-950 tabular';
                        const rm2 = document.createElement('button'); rm2.type = 'button'; rm2.setAttribute('data-remove', ''); rm2.className = 'mt-1 block w-full text-right text-sm font-semibold text-steel-700 underline'; rm2.textContent = 'Remove';
                        c3.append(q, rm2);
                        td('py-3 text-right align-top font-semibold whitespace-nowrap text-steel-950 tabular').setAttribute('data-change', '');
                        form.querySelector('[data-added]').appendChild(row);
                    }
                    sel.value = '';
                    form.querySelector('[data-add-qty]').value = 1;
                    update();
                }
            });
            update();
        })();
    </script>
</section>
