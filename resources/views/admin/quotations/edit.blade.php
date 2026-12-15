@php
    use App\Support\StaffQuotes;
    $new = ! $q->exists;
    $in = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base text-steel-950';
    $ta = 'w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 py-2 text-base text-steel-950';
    $lbl = 'grid gap-1 font-semibold text-steel-900';
    $btn = 'inline-flex min-h-11 items-center justify-center rounded-[var(--radius-control)] bg-steel-900 px-4 font-semibold text-white hover:bg-steel-800';
    $btn2 = 'inline-flex min-h-11 items-center justify-center rounded-[var(--radius-control)] border border-steel-400 bg-white px-4 font-semibold text-steel-900 hover:border-steel-900';
    $val = fn ($k, $d = '') => old($k, $d);
    $sections = old('sections_json') ? json_decode(old('sections_json'), true) : ((array) $q->sections ?: [['title' => 'Main Components', 'lines' => []]]);
@endphp
<x-admin.layout :title="$new ? 'New quotation' : $q->number">
    <style>
        .sq-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(15rem, 1fr)); }
        .sq-box { background: #fff; border: 1px solid #dfe3e8; border-radius: var(--radius-panel); padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
        .sq-box > h2 { font-size: 1.15rem; font-weight: 700; color: #0f172a; margin-bottom: .75rem; }
        .sq-hint { font-size: .85rem; color: #4b5563; font-weight: 400; }
        .sq-sec { border: 1px solid #cbd5e1; border-radius: 10px; margin-bottom: 1rem; overflow: hidden; }
        .sq-sec-h { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; background: #eef3fa; padding: .6rem .75rem; }
        .sq-sec-h .no { font-weight: 800; color: #1f2a3c; min-width: 1.5rem; }
        .sq-sec-h input { flex: 1 1 14rem; font-weight: 700; }
        .sq-sub { padding: .5rem .75rem; text-align: right; font-weight: 700; color: #1f2a3c; background: #f8fafc; }
        /* Item rows adapt to the width of the section box (not the window): one row when there is room,
           two rows on laptops, a stacked card on phones. */
        .sq-sec { container-type: inline-size; }
        .sq-head, .sq-line { display: grid; grid-template-columns: minmax(12rem, 3fr) minmax(7rem, 1.5fr) 4.5rem 4.5rem 7rem 7rem 3rem 7rem auto; gap: .4rem; align-items: center; padding: .35rem .75rem; }
        .sq-head { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; color: #4b5563; border-bottom: 1px solid #e5e7eb; }
        .sq-line { border-bottom: 1px solid #eef0f3; }
        .sq-line label { min-width: 0; }
        .sq-line input[type=text], .sq-line input[type=number] { min-height: 2.5rem; width: 100%; border: 1px solid #8a94a3; border-radius: 6px; padding: 0 .5rem; font-size: .95rem; background: #fff; }
        .sq-line .amt { text-align: right; font-weight: 700; white-space: nowrap; }
        .sq-line .free { display: flex; justify-content: center; align-items: center; gap: .3rem; }
        .sq-line .free input { width: 1.25rem; height: 1.25rem; }
        .sq-tools { display: flex; gap: .25rem; justify-content: flex-end; }
        .sq-ico { min-width: 2.5rem; min-height: 2.5rem; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; font-weight: 700; color: #1f2a3c; }
        .sq-ico:hover { border-color: #1f2a3c; }
        .sq-ico.del { color: #b42318; }
        .sq-add { display: flex; flex-wrap: wrap; gap: .5rem; padding: .6rem .75rem; }
        .sq-lab { display: none; font-size: .72rem; font-weight: 700; color: #4b5563; text-transform: uppercase; }
        .sq-sum { display: grid; grid-template-columns: 1fr auto; gap: .3rem 1.5rem; max-width: 30rem; margin-left: auto; font-size: 1rem; }
        .sq-sum .big { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        .sq-sum .r { text-align: right; font-weight: 700; white-space: nowrap; }
        .sq-bar { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; background: #fff; border-top: 2px solid #f5a800; padding: .75rem 1rem; margin: 0 -1rem; box-shadow: 0 -6px 16px rgba(0,0,0,.06); }
        @container (max-width: 68rem) {
            .sq-head { display: none; }
            .sq-lab { display: block; }
            .sq-line { grid-template-columns: 4.5rem 4.5rem 1fr 1fr 3.2rem minmax(6.5rem, 1fr) auto; padding: .6rem .75rem; align-items: end; }
            .sq-line > :nth-child(1) { grid-column: 1 / 5; }
            .sq-line > :nth-child(2) { grid-column: 5 / -1; }
            .sq-line .free { flex-direction: column; min-height: 2.5rem; justify-content: flex-end; }
            .sq-line .amt { align-self: center; }
        }
        @container (max-width: 34rem) {
            .sq-line { grid-template-columns: 1fr 1fr; }
            .sq-line > :nth-child(1), .sq-line > :nth-child(2) { grid-column: 1 / -1; }
            .sq-line .free { flex-direction: row; justify-content: flex-start; }
            .sq-line .amt { text-align: left; }
            .sq-tools { justify-content: flex-start; }
        }
    </style>
    <x-admin.page-title :title="$new ? 'New quotation' : 'Quotation '.$q->number" back="/admin/quotations" back-label="All quotations"
        :intro="$new ? 'The quotation number is given when you save.' : 'Made by '.($q->created_by ?: 'staff').' · last saved '.$q->updated_at?->timezone('Asia/Manila')->format('M j, Y g:i A').($q->updated_by ? ' by '.$q->updated_by : '')">
        @unless ($new)
            <x-slot:action>
                <div class="flex flex-wrap gap-2">
                    <a href="/admin/quotations/{{ $q->id }}/print" target="_blank" rel="noopener" class="{{ $btn }}">Open quotation</a>
                    <a href="/admin/quotations/{{ $q->id }}/print?copy=office" target="_blank" rel="noopener" class="{{ $btn2 }}">Office Copy</a>
                    <a href="/admin/quotations/{{ $q->id }}/delivery-receipt" target="_blank" rel="noopener" class="{{ $btn2 }}">Delivery Receipt</a>
                </div>
            </x-slot:action>
        @endunless
    </x-admin.page-title>
    <form method="post" action="{{ $new ? '/admin/quotations' : '/admin/quotations/'.$q->id }}" id="sq-form">
        @csrf
        <input type="hidden" name="sections_json" id="sq-json">
        <section class="sq-box">
            <h2>Client and subject</h2>
            <div class="sq-grid">
                <label class="{{ $lbl }}">Kind of quotation
                    <select name="kind" id="sq-kind" class="{{ $in }}">@foreach (StaffQuotes::KINDS as $k => $label)<option value="{{ $k }}" @selected($val('kind', $q->kind) === $k)>{{ $label }}</option>@endforeach</select>
                </label>
                <label class="{{ $lbl }}" style="grid-column: span 2">Subject <span class="sq-hint">Shown as “Subject : Quotation – …”</span>
                    <input name="title" required maxlength="200" value="{{ $val('title', $q->title) }}" placeholder="12kW Hybrid PV System (Supply Only)" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Date
                    <input type="date" name="quote_date" value="{{ $val('quote_date', $q->quote_date?->format('Y-m-d')) }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Client's name
                    <input name="client_name" maxlength="160" value="{{ $val('client_name', $q->client_name) }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Phone or email <span class="sq-hint">(optional)</span>
                    <input name="client_contact" maxlength="200" value="{{ $val('client_contact', $q->client_contact) }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Location or site address <span class="sq-hint">(optional)</span>
                    <input name="client_location" maxlength="200" value="{{ $val('client_location', $q->client_location) }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Reference <span class="sq-hint">(optional, e.g. system summary)</span>
                    <input name="reference" maxlength="300" value="{{ $val('reference', $q->reference) }}" class="{{ $in }}">
                </label>
            </div>
        </section>

        <section class="sq-box">
            <h2>Items</h2>
            <p class="sq-hint mb-2">Type in the description to pick a website product or an inventory item: the <b>Unit price</b> (Selling Price) and <b>Cost</b> (Unit Price) are filled in from the inventory sheet. Items not in the inventory get the website price. <b>Cost</b> shows only on the Office Copy. Tick <b>Free</b> for items given free (e.g. CT sensor).</p>
            <div class="mb-3 flex flex-wrap items-center gap-2">
                <button type="button" id="sq-fill" class="{{ $btn2 }}">Fill empty prices from the inventory</button>
                <span class="sq-hint" id="sq-fill-note">@if ($pricesAt)Inventory prices received {{ \Illuminate\Support\Carbon::parse($pricesAt)->timezone('Asia/Manila')->format('M j, Y g:i A') }}.@else<b style="color:#b42318">The inventory sheet has not sent its prices yet</b>: an owner updates the sheet's script in Admin → Inventory sync (Make a new link).@endif</span>
            </div>
            <datalist id="sq-products">@foreach ($products as $p)<option value="{{ $p['name'] }}">{{ $p['src'] === 'inventory' ? 'Inventory' : 'Website' }}{{ $p['price'] !== null ? ' · ₱'.number_format($p['price'], 2) : ' · no price' }}{{ $p['stock'] !== null ? ' · stock '.rtrim(rtrim(number_format($p['stock'], 2, '.', ''), '0'), '.') : '' }}</option>@endforeach</datalist>
            <div id="sq-sections"></div>
            <button type="button" id="sq-add-sec" class="{{ $btn2 }}">+ Add section</button>
            <details class="mt-4">
                <summary class="cursor-pointer font-semibold text-steel-900" style="min-height:44px;display:flex;align-items:center">Paste many items at once</summary>
                <p class="sq-hint my-2">One item per line: <b>Description | Note | Qty | Unit | Unit price</b> (Note, Unit and Unit price may be left empty). A line starting with <b>##</b> starts a new section. Descriptions that are exactly a product's name get its price and cost from the inventory.</p>
                <label class="{{ $lbl }}">Items to paste
                    <textarea id="sq-paste" rows="8" style="font-family:ui-monospace,monospace;font-size:.85rem;width:100%" class="{{ $in }}" placeholder="## Main Components&#10;GoodWe 8kW Single Phase Hybrid Inverter | GW8000-ES-C10 | 1 | pc"></textarea>
                </label>
                <button type="button" id="sq-paste-add" class="{{ $btn2 }} mt-2">Add pasted items</button>
            </details>
        </section>

        <section class="sq-box">
            <h2>Price</h2>
            <div class="sq-grid">
                <fieldset class="grid gap-2">
                    <legend class="font-semibold text-steel-900">How to show the price</legend>
                    <label class="inline-flex min-h-11 items-center gap-2"><input type="radio" name="price_mode" value="itemized" class="size-5" @checked($val('price_mode', $q->price_mode) !== 'lump')> Price each item (unit price, amount, subtotals)</label>
                    <label class="inline-flex min-h-11 items-center gap-2"><input type="radio" name="price_mode" value="lump" class="size-5" @checked($val('price_mode', $q->price_mode) === 'lump')> One package price (items without prices)</label>
                </fieldset>
                <label class="{{ $lbl }}" id="sq-pp-wrap">Package price (₱)
                    <input type="number" name="package_price" id="sq-pp" min="0" step="0.01" value="{{ $val('package_price', $q->package_price) }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Special discount (₱) <span class="sq-hint">(optional; shown as “Less special discount”)</span>
                    <input type="number" name="discount" id="sq-disc" min="0" step="0.01" value="{{ $val('discount', $q->discount) }}" class="{{ $in }}">
                </label>
                <label class="inline-flex min-h-11 items-center gap-2 font-semibold text-steel-900" style="align-self:end"><input type="checkbox" name="add_vat" value="1" id="sq-vat" class="size-5" @checked($val('add_vat', $q->add_vat))> Add 12% VAT <span class="sq-hint">(prices are VAT exclusive by default)</span></label>
            </div>
            <div class="sq-sum mt-4" id="sq-sum" aria-live="polite"></div>
        </section>

        @php $fv = fn ($k) => old('fc_'.$k, $fc[$k] ?? ''); $fd = StaffQuotes::FORECAST_DEFAULTS; @endphp
        <section class="sq-box" id="sq-forecast">
            <h2>Production Forecast &amp; Financial Analysis</h2>
            <p class="sq-hint mb-3">On by default for every quotation. Shown on the quotation after the items: yearly production, savings on the electric bill, payback, 25-year savings and CO₂ avoided. The system size and panel count are read from the solar panel lines; type a value to override it.</p>
            <label class="mb-3 inline-flex min-h-11 items-center gap-2 font-semibold text-steel-900"><input type="checkbox" name="fc_on" value="1" class="size-5" @checked(old('fc_on', $fc['on'] ?? false))> Include the production forecast and financial analysis</label>
            <div class="sq-grid">
                <label class="{{ $lbl }}">System size (kWp) <span class="sq-hint">(blank = from the panels)</span>
                    <input type="number" name="fc_kwp" min="0" step="0.01" value="{{ old('fc_kwp', ((array) ($q->notes['forecast'] ?? []))['kwp'] ?? '') }}" placeholder="{{ $fc['kwp'] ?? '' }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Number of panels <span class="sq-hint">(blank = from the items)</span>
                    <input type="number" name="fc_panels" min="0" step="1" value="{{ old('fc_panels', ((array) ($q->notes['forecast'] ?? []))['panels'] ?? '') }}" placeholder="{{ $fc['panels'] ?? '' }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Area per panel (m²)
                    <input type="number" name="fc_panel_area" min="0" step="0.01" value="{{ $fv('panel_area') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Yearly production per kWp (kWh/kWp/yr) <span class="sq-hint">(default {{ $fd['yield'] }}: 17.55 kWp ≈ 1,670 kWh/month, Dasmariñas)</span>
                    <input type="number" name="fc_yield" min="0" step="1" value="{{ $fv('yield') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Client's electricity use (kWh/month) <span class="sq-hint">(savings are capped at this; blank = all production counted)</span>
                    <input type="number" name="fc_use" min="0" step="1" value="{{ old('fc_use', ((array) ($q->notes['forecast'] ?? []))['use'] ?? '') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Electricity rate (₱/kWh)
                    <input type="number" name="fc_rate" min="0" step="0.0001" value="{{ $fv('rate') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Rate source <span class="sq-hint">(shown under the analysis)</span>
                    <input name="fc_rate_note" maxlength="160" value="{{ $fv('rate_note') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Grid emission factor (tCO₂/MWh) <span class="sq-hint">(DOE Luzon-Visayas, solar: {{ $fd['ef'] }})</span>
                    <input type="number" name="fc_ef" min="0" step="0.0001" value="{{ $fv('ef') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Panel degradation, 1st year (%)
                    <input type="number" name="fc_deg1" min="0" step="0.01" value="{{ $fv('deg1') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Panel degradation per year after (%)
                    <input type="number" name="fc_deg" min="0" step="0.01" value="{{ $fv('deg') }}" class="{{ $in }}">
                </label>
                <label class="{{ $lbl }}">Years in the analysis
                    <input type="number" name="fc_years" min="1" max="30" step="1" value="{{ $fv('years') }}" class="{{ $in }}">
                </label>
            </div>
        </section>

        <section class="sq-box">
            <h2>Notes on the quotation</h2>
            <p class="sq-hint mb-3">One point per line. Validity (1 week from the date of issuance), the Mode of Payment box and the footer with the Bank, GCash and contact details are added automatically.</p>
            <div class="sq-grid">
                <label class="{{ $lbl }}">1. Not Included
                    <textarea name="not_included" data-note="not_included" rows="5" maxlength="2000" class="{{ $ta }}">{{ $val('not_included', $notes['not_included']) }}</textarea>
                </label>
                <label class="{{ $lbl }}">2. Warranty Details
                    <textarea name="warranty" data-note="warranty" rows="5" maxlength="2000" class="{{ $ta }}">{{ $val('warranty', $notes['warranty']) }}</textarea>
                </label>
                <div class="grid gap-2">
                    <label class="{{ $lbl }}">3. Heading
                        <input name="availability_title" data-note="availability_title" maxlength="60" value="{{ $val('availability_title', $notes['availability_title']) }}" class="{{ $in }}">
                    </label>
                    <label class="{{ $lbl }}"><span class="sr-only">3. Text</span>
                        <textarea name="availability" data-note="availability" rows="3" maxlength="1500" class="{{ $ta }}">{{ $val('availability', $notes['availability']) }}</textarea>
                    </label>
                </div>
                <label class="{{ $lbl }}">Payment terms <span class="sq-hint">(inside the Mode of Payment box)</span>
                    <textarea name="payment" data-note="payment" rows="3" maxlength="600" class="{{ $ta }}">{{ $val('payment', $notes['payment']) }}</textarea>
                </label>
                <label class="{{ $lbl }}">Remarks <span class="sq-hint">(optional, shown under the table)</span>
                    <textarea name="remarks" data-note="remarks" rows="3" maxlength="2000" class="{{ $ta }}">{{ $val('remarks', $notes['remarks']) }}</textarea>
                </label>
                <label class="{{ $lbl }}">Payment received <span class="sq-hint">(Delivery Receipt only: when filled, the DR shows PAID IN FULL, balance ₱0.00, and these details instead of the Mode of Payment box)</span>
                    <textarea name="paid" rows="2" maxlength="600" placeholder="e.g. ₱62,885.00 by BDO bank transfer on 1 Dec 2026, reference no. …" class="{{ $ta }}">{{ old('paid', (string) ($q->notes['paid'] ?? '')) }}</textarea>
                </label>
            </div>
        </section>

        <div class="sq-bar">
            <button type="submit" class="{{ $btn }}">{{ $new ? 'Save quotation' : 'Save' }}</button>
            @unless ($new)
                <button type="submit" name="then" value="print" class="{{ $btn2 }}">Save and open quotation</button>
                <button type="submit" name="then" value="office" class="{{ $btn2 }}">Save and open Office Copy</button>
            @endunless
            <span class="sq-hint" id="sq-bar-total"></span>
        </div>
    </form>

    @unless ($new)
        <div class="mt-6 flex flex-wrap gap-2">
            <form method="post" action="/admin/quotations/{{ $q->id }}/duplicate">@csrf<button type="submit" class="{{ $btn2 }}">Copy as a new quotation</button></form>
            <x-admin.confirm :action="'/admin/quotations/'.$q->id.'/delete'" label="Delete quotation" :title="'Delete quotation '.$q->number.'?'" confirm-label="Delete permanently">
                <p>The quotation is removed for good. PDFs already sent to the client are not affected. This can’t be undone.</p>
            </x-admin.confirm>
        </div>
    @endunless

    <script type="application/json" id="sq-data">{!! json_encode(['sections' => $sections, 'products' => $products, 'defaults' => $defaults, 'autofill' => $autofill], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
    <script>
    (function () {
        var data = JSON.parse(document.getElementById('sq-data').textContent);
        var sections = data.sections.map(function (s) { return { title: s.title || '', lines: (s.lines || []).map(function (l) { return Object.assign({ product_id: null, desc: '', note: '', qty: 1, unit: 'pc', price: null, cost: null, free: false }, l); }) }; });
        var byName = {}; data.products.forEach(function (p) { byName[p.name.toLowerCase()] = p; });
        var box = document.getElementById('sq-sections');
        var peso = function (v) { return '₱' + Number(v).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
        var num = function (v) { return v === '' || v === null || v === undefined || isNaN(+v) ? null : +v; };
        var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
        var lump = function () { return (document.querySelector('[name=price_mode]:checked') || {}).value === 'lump'; };

        function lineAmount(l) { if (l.free) return 0; var p = num(l.price); return p === null ? null : Math.round(p * (num(l.qty) || 0) * 100) / 100; }
        function render() {
            box.innerHTML = '';
            sections.forEach(function (s, si) {
                var el = document.createElement('div'); el.className = 'sq-sec';
                var h = '<div class="sq-sec-h"><span class="no">' + (si + 1) + '</span><input type="text" aria-label="Section ' + (si + 1) + ' title" data-s="title" value="' + esc(s.title) + '" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 bg-white px-3">'
                    + '<span class="sq-tools"><button type="button" class="sq-ico" data-act="sup" aria-label="Move section up">↑</button><button type="button" class="sq-ico" data-act="sdown" aria-label="Move section down">↓</button><button type="button" class="sq-ico del" data-act="sdel" aria-label="Remove section">✕</button></span></div>'
                    + '<div class="sq-head"><span>Description</span><span>Note</span><span>Qty</span><span>Unit</span><span>Unit price ₱</span><span>Cost ₱</span><span>Free</span><span style="text-align:right">Amount</span><span></span></div>';
                s.lines.forEach(function (l, li) {
                    var a = lineAmount(l);
                    h += '<div class="sq-line" data-li="' + li + '">'
                        + '<label><span class="sq-lab">Description</span><input type="text" list="sq-products" data-f="desc" value="' + esc(l.desc) + '" aria-label="Description"></label>'
                        + '<label><span class="sq-lab">Note</span><input type="text" data-f="note" value="' + esc(l.note) + '" aria-label="Note"></label>'
                        + '<label><span class="sq-lab">Qty</span><input type="number" min="0" step="any" data-f="qty" value="' + esc(l.qty) + '" aria-label="Quantity"></label>'
                        + '<label><span class="sq-lab">Unit</span><input type="text" data-f="unit" value="' + esc(l.unit) + '" aria-label="Unit"></label>'
                        + '<label><span class="sq-lab">Unit price ₱</span><input type="number" min="0" step="0.01" data-f="price" value="' + esc(l.price) + '" aria-label="Unit price"></label>'
                        + '<label><span class="sq-lab">Cost ₱ (office)</span><input type="number" min="0" step="0.01" data-f="cost" value="' + esc(l.cost) + '" aria-label="Cost, inventory unit price"></label>'
                        + '<label class="free"><span class="sq-lab">Free&nbsp;</span><input type="checkbox" data-f="free" ' + (l.free ? 'checked' : '') + ' aria-label="Free item"></label>'
                        + '<span class="amt" data-amt>' + (l.free ? 'FREE' : a === null ? '—' : peso(a)) + '</span>'
                        + '<span class="sq-tools"><button type="button" class="sq-ico" data-act="up" aria-label="Move item up">↑</button><button type="button" class="sq-ico" data-act="down" aria-label="Move item down">↓</button><button type="button" class="sq-ico del" data-act="del" aria-label="Remove item">✕</button></span>'
                        + '</div>';
                });
                h += '<div class="sq-add"><button type="button" class="sq-ico" style="padding:0 .9rem" data-act="add">+ Add item</button></div><div class="sq-sub" data-sub></div>';
                el.innerHTML = h; el.dataset.si = si; box.appendChild(el);
            });
            totals();
        }
        function totals() {
            var sum = 0, cost = 0, miss = 0;
            sections.forEach(function (s, si) {
                var sub = 0;
                s.lines.forEach(function (l) { var a = lineAmount(l); if (a === null) miss++; else sub += a; var c = num(l.cost); if (c !== null) cost += c * (num(l.qty) || 0); });
                sum += sub;
                var el = box.querySelector('[data-si="' + si + '"] [data-sub]'); if (el) el.textContent = lump() ? '' : 'Subtotal: ' + peso(sub);
            });
            var subtotal = lump() ? (num(document.getElementById('sq-pp').value) || 0) : sum;
            var disc = Math.min(subtotal, num(document.getElementById('sq-disc').value) || 0), net = subtotal - disc;
            var vat = document.getElementById('sq-vat').checked ? Math.round(net * 12) / 100 : 0, total = net + vat;
            var rows = [[lump() ? 'Package price' : 'Total of the items', peso(subtotal)]];
            if (disc) rows.push(['Less special discount', '−' + peso(disc)]);
            if (vat) rows.push(['Add 12% VAT', peso(vat)]);
            rows.push(['<span class="big">TOTAL AMOUNT</span>', '<span class="big">' + peso(total) + '</span>']);
            if (miss && !lump()) rows.push(['<span class="sq-hint">' + miss + ' item(s) without a price: “TBD” (shown in red)</span>', '']);
            if (cost) rows.push(['<span class="sq-hint">Office Copy: cost ' + peso(cost) + ' · left for labor, overhead &amp; profit</span>', '<span class="sq-hint">' + peso(net - cost) + '</span>']);
            document.getElementById('sq-sum').innerHTML = rows.map(function (r) { return '<span>' + r[0] + '</span><span class="r">' + r[1] + '</span>'; }).join('');
            document.getElementById('sq-bar-total').textContent = 'Total ' + peso(total);
            document.getElementById('sq-pp-wrap').style.opacity = lump() ? 1 : .5;
        }
        box.addEventListener('input', function (e) {
            var sec = e.target.closest('.sq-sec'); if (!sec) return; var s = sections[+sec.dataset.si];
            if (e.target.dataset.s === 'title') { s.title = e.target.value; return; }
            var row = e.target.closest('.sq-line'); if (!row) return; var l = s.lines[+row.dataset.li], f = e.target.dataset.f;
            l[f] = f === 'free' ? e.target.checked : e.target.value;
            if (f === 'desc') {
                var p = byName[e.target.value.trim().toLowerCase()];
                if (p && (p.id !== l.product_id || !p.id)) {
                    l.product_id = p.id; l.price = p.price; l.cost = p.cost; l.unit = p.unit;
                    row.querySelector('[data-f=price]').value = p.price === null ? '' : p.price;
                    row.querySelector('[data-f=cost]').value = p.cost === null ? '' : p.cost;
                    row.querySelector('[data-f=unit]').value = p.unit;
                } else if (!p) l.product_id = null;
            }
            var a = lineAmount(l); row.querySelector('[data-amt]').textContent = l.free ? 'FREE' : a === null ? '—' : peso(a);
            totals();
        });
        box.addEventListener('click', function (e) {
            var b = e.target.closest('[data-act]'); if (!b) return;
            var sec = b.closest('.sq-sec'), si = +sec.dataset.si, s = sections[si], row = b.closest('.sq-line'), li = row ? +row.dataset.li : -1, act = b.dataset.act, focus = null;
            var swap = function (arr, i, j) { if (j < 0 || j >= arr.length) return false; var t = arr[i]; arr[i] = arr[j]; arr[j] = t; return true; };
            if (act === 'add') { s.lines.push({ product_id: null, desc: '', note: '', qty: 1, unit: 'pc', price: null, cost: null, free: false }); focus = [si, s.lines.length - 1]; }
            if (act === 'del') s.lines.splice(li, 1);
            if (act === 'up' && swap(s.lines, li, li - 1)) focus = [si, li - 1];
            if (act === 'down' && swap(s.lines, li, li + 1)) focus = [si, li + 1];
            if (act === 'sup') swap(sections, si, si - 1);
            if (act === 'sdown') swap(sections, si, si + 1);
            if (act === 'sdel') { if (s.lines.length && !confirm('Remove the section “' + s.title + '” and its ' + s.lines.length + ' item(s)?')) return; sections.splice(si, 1); }
            render();
            if (focus) { var r = box.querySelector('[data-si="' + focus[0] + '"] [data-li="' + focus[1] + '"]'); if (r) (act === 'add' ? r.querySelector('[data-f=desc]') : r.querySelector('[data-act=' + act + ']')).focus(); }
        });
        // Fill empty Unit price / Cost from the inventory: by the picked product, the exact item name,
        // or a model code in the description (e.g. "GW6000-ES-C10", "JKM650N-66QL6-BDV").
        var byId = {}; data.products.forEach(function (p) { if (p.id) byId[p.id] = p; });
        var models = data.products.filter(function (p) { return p.model && p.model.length >= 5; });
        function match(l) {
            if (l.product_id && byId[l.product_id]) return byId[l.product_id];
            var d = String(l.desc || '').trim().toLowerCase(); if (!d) return null;
            if (byName[d]) return byName[d];
            var D = d.toUpperCase(), best = null;
            models.forEach(function (p) { if (D.indexOf(p.model.toUpperCase()) >= 0 && (!best || p.model.length > best.model.length)) best = p; });
            return best;
        }
        function fill() {
            var n = 0;
            sections.forEach(function (s) { s.lines.forEach(function (l) {
                var p = match(l); if (!p) return;
                if (num(l.price) === null && p.price !== null && !l.free) { l.price = p.price; n++; }
                if (num(l.cost) === null && p.cost !== null) { l.cost = p.cost; n++; }
                if (p.id && !l.product_id) l.product_id = p.id;
            }); });
            render(); return n;
        }
        document.getElementById('sq-fill').addEventListener('click', function () {
            var n = fill(); document.getElementById('sq-fill-note').textContent = n ? n + ' price(s) filled in. Items the inventory does not know keep their empty prices.' : 'No empty prices could be matched to the inventory. Pick the item in the description to fill its prices.';
        });
        // Paste many items: "Description | Note | Qty | Unit | Unit price" per line, "## Title" starts a section.
        document.getElementById('sq-paste-add').addEventListener('click', function () {
            var ta = document.getElementById('sq-paste'), cur = null, n = 0;
            ta.value.split(/\r?\n/).forEach(function (raw) {
                var t = raw.trim(); if (!t) return;
                if (t.indexOf('##') === 0) { cur = { title: t.replace(/^#+\s*/, ''), lines: [] }; sections.push(cur); return; }
                var f = t.split(/\s*[|\t]\s*/), desc = (f[0] || '').trim(); if (!desc) return;
                if (!cur) { cur = { title: 'Items', lines: [] }; sections.push(cur); }
                cur.lines.push({ product_id: null, desc: desc, note: (f[1] || '').trim(), qty: num(f[2]) === null ? 1 : num(f[2]), unit: (f[3] || '').trim() || 'pc', price: num(f[4]), cost: null, free: false });
                n++;
            });
            sections = sections.filter(function (s) { return s.lines.length || s.title; });
            sections = sections.filter(function (s) { return !(s.lines.length === 0 && s.title === 'Main Components'); }).filter(function (s) { return s.lines.some(function (l) { return String(l.desc).trim(); }) || s.title; });
            sections.forEach(function (s) { s.lines = s.lines.filter(function (l) { return String(l.desc).trim(); }); });
            fill();
            document.getElementById('sq-fill-note').textContent = n + ' item(s) added from the pasted list; prices and costs filled where the inventory knows the item.';
            ta.value = '';
        });
        document.getElementById('sq-add-sec').addEventListener('click', function () { sections.push({ title: '', lines: [{ product_id: null, desc: '', note: '', qty: 1, unit: 'pc', price: null, cost: null, free: false }] }); render(); var all = box.querySelectorAll('.sq-sec-h input'); all[all.length - 1].focus(); });
        ['sq-pp', 'sq-disc', 'sq-vat'].forEach(function (id) { document.getElementById(id).addEventListener('input', totals); document.getElementById(id).addEventListener('change', totals); });
        document.querySelectorAll('[name=price_mode]').forEach(function (r) { r.addEventListener('change', totals); });
        // Changing the kind swaps the notes that were still the old kind's defaults.
        var kind = document.getElementById('sq-kind'), oldKind = kind.value;
        kind.addEventListener('change', function () {
            var from = data.defaults[oldKind] || {}, to = data.defaults[kind.value] || {};
            document.querySelectorAll('[data-note]').forEach(function (f) { var k = f.dataset.note; if (f.value.trim() === String(from[k] || '').trim()) f.value = to[k] || ''; });
            oldKind = kind.value;
        });
        document.getElementById('sq-form').addEventListener('submit', function () { document.getElementById('sq-json').value = JSON.stringify(sections); });
        render();
        if (data.autofill) fill();   // a new quotation (e.g. from a package) gets the inventory prices it can match
    })();
    </script>
</x-admin.layout>
