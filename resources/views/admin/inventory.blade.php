@php
    use App\Support\Labels;
    use Illuminate\Support\Carbon;
    $isOwner = auth('web')->user()?->isOwner();
    $btn = 'inline-flex min-h-11 items-center rounded-[var(--radius-control)] px-4 font-semibold';
    $label = fn ($s) => Labels::AVAILABILITY[$s] ?? $s;
    $qty = fn ($q) => rtrim(rtrim(number_format((float) $q, 2), '0'), '.');
@endphp
<x-admin.layout title="Inventory sync">
    <x-admin.page-title title="Inventory sync" intro="Website stock follows the JFL Solar Inventory List in Google Sheets. On hand above 0 → “Available to order”; 0 or less → “Ask about availability” (pre-order items stay on pre-order). Only item names and quantities change the public website; prices sent by the latest sheet script are used only in Admin → Quotations." />

    <section class="mb-6 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4" id="sync-now">
        <h2 class="text-lg font-bold text-steel-950">Sync stock now</h2>
        <p class="mt-1 text-steel-700">Reads the newest month tab of the inventory sheet with the Google account signed in on this browser (it needs access to the sheet) and updates the website stock right away. Item names and on-hand quantities update the website stock. The Unit Price and Selling Price are sent too, for staff only (Office Copies and Admin → Quotations); they never change the public website prices.</p>
        <div class="mt-3 flex flex-wrap items-center gap-3">
            <button type="button" id="sync-now-btn" class="{{ $btn }} bg-steel-900 text-white">Sync stock now</button>
            <span id="sync-now-note" class="text-sm text-steel-700" aria-live="polite"></span>
        </div>
    </section>
    <script>
    (function () {
        var SHEET = '12azfr__4sjk_N-Gv2IWJ9hNzfAjtqxZKSxLZGUFU5iQ';
        var btn = document.getElementById('sync-now-btn'), note = document.getElementById('sync-now-note');
        var MONTHS = [['January', 'Jan'], ['February', 'Feb'], ['March', 'Mar'], ['April', 'Apr'], ['May', 'May'], ['June', 'Jun'], ['July', 'Jul'], ['August', 'Aug'], ['September', 'Sept', 'Sep'], ['October', 'Oct'], ['November', 'Nov'], ['December', 'Dec']];
        function load(tab, range) {   // Google Sheets "gviz" read as a script tag: uses this browser's Google sign-in
            return new Promise(function (ok) {
                var cb = '__jflInv' + Math.random().toString(36).slice(2), s = document.createElement('script'), done = false;
                window[cb] = function (d) { done = true; ok(d && d.status === 'ok' ? d : null); };
                s.onerror = function () { ok(null); };
                s.src = 'https://docs.google.com/spreadsheets/d/' + SHEET + '/gviz/tq?tqx=responseHandler:' + cb + '&headers=0' + (range ? '&range=' + range : '') + '&sheet=' + encodeURIComponent(tab);
                document.head.appendChild(s); setTimeout(function () { if (!done) ok(null); }, 20000);
            });
        }
        async function newestTab() {   // this month, else last month, in the sheet's tab naming ("Dec 2026", "Sept 2026", "January 2026 ")
            var now = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Manila' }));
            for (var back = 0; back < 2; back++) {
                var d = new Date(now.getFullYear(), now.getMonth() - back, 1), y = d.getFullYear();
                var full = MONTHS[d.getMonth()][0];
                for (var name of MONTHS[d.getMonth()].slice().reverse()) for (var tab of [name + ' ' + y, name + ' ' + y + ' ', name + '. ' + y]) {
                    // Google returns the FIRST tab when a name is not found, so only accept a tab whose
                    // top rows show an ON-HAND column and the month's own name (e.g. "December").
                    // Read the top rows on their own: a whole-tab read drops text headings in number columns.
                    // One row per read, so every cell keeps its own text.
                    var heads = await Promise.all([1, 2, 3, 4, 5, 6].map(function (n) { return load(tab, 'A' + n + ':BZ' + n); }));
                    if (!heads[0]) continue;
                    var top = heads.filter(Boolean).map(function (h) { var r = h.table.rows[0]; return r ? r.c.map(function (c) { return c ? String(c.f != null ? c.f : (c.v != null ? c.v : '')).trim() : ''; }) : []; });
                    var col = -1;
                    top.forEach(function (r) { if (col < 0) col = r.findIndex(function (v) { return /on-?\s*hand/i.test(v); }); });
                    var hasMonth = top.some(function (r) { return r.some(function (v) { return v.toLowerCase() === full.toLowerCase(); }); });
                    if (col < 0 || !hasMonth) continue;
                    var data = await load(tab); if (data) return { tab: tab.trim(), data: data, col: col };
                }
            }
            return null;
        }
        btn.addEventListener('click', async function () {
            btn.disabled = true; note.textContent = 'Reading the inventory sheet…';
            try {
                var got = await newestTab();
                if (!got) { note.textContent = 'Could not find this month’s tab with an ON-HAND column. Check that you are signed in to Google on this browser with an account that can open the inventory sheet, then try again.'; return; }
                var rows = got.data.table.rows.map(function (r) { return r.c.map(function (c) { return c ? String(c.f != null ? c.f : (c.v != null ? c.v : '')) : ''; }); });
                var col = got.col;
                var items = [];
                rows.forEach(function (r) { var name = (r[2] || '').trim(), q = (r[col] || '').replace(/[,\s]/g, ''); if (name && q !== '' && !isNaN(Number(q))) items.push({ name: name, qty: Number(q), unit: (r[3] || '').trim(), cost: (r[4] || '').trim(), selling: (r[5] || '').trim() }); });
                note.textContent = 'Sending ' + items.length + ' items from ' + got.tab + '…';
                var res = await fetch('/admin/inventory/sync-now', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ sheet: got.tab, items: items }) });
                var j = await res.json().catch(function () { return {}; });
                if (!res.ok || !j.ok) { note.textContent = (j && j.error) || ('The website answered ' + res.status + '.'); return; }
                note.textContent = 'Synced ' + items.length + ' items from ' + got.tab + '. Reloading…';
                setTimeout(function () { location.reload(); }, 900);
            } finally { btn.disabled = false; }
        });
    })();
    </script>

    <section class="mb-6 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
        <h2 class="text-lg font-bold text-steel-950">Google Sheet link:
            @if ($configured)<span class="text-ok-700">linked</span>@else<span class="text-danger-700">not linked yet</span>@endif
        </h2>
        @if ($script)
            <ol class="mt-3 list-decimal space-y-1 pl-5 text-steel-800">
                <li>Open the <strong>JFL Solar Inventory List</strong> sheet → <strong>Extensions → Apps Script</strong>.</li>
                <li>Delete what is in the editor, paste the script below, and click <strong>Save</strong> (disk icon).</li>
                <li>Choose <strong>setup</strong> in the function list at the top, click <strong>Run</strong>, then <strong>Review permissions → Allow</strong> with your Google account.</li>
                <li>Come back here and reload: the first sync appears below. After that it syncs every hour and shortly after you edit the sheet. The sheet also gets a <strong>JFL Solar → Sync website stock now</strong> menu.</li>
            </ol>
            <p class="mt-3 font-semibold text-danger-700">The script contains the sync key and is shown only this once. Don’t share it.</p>
            <textarea id="inv-script" readonly rows="12" class="mt-2 w-full rounded-[var(--radius-control)] border border-steel-500 p-3 font-mono text-sm" spellcheck="false">{{ $script }}</textarea>
            <button type="button" class="{{ $btn }} mt-2 bg-steel-900 text-white" onclick="navigator.clipboard.writeText(document.getElementById('inv-script').value).then(() => { this.textContent = 'Copied'; })">Copy script</button>
        @elseif ($isOwner)
            <p class="mt-2 text-steel-700">{{ $configured ? 'To set up the sheet again (e.g. after removing the script), make a new link: the old one stops working.' : 'Make a link, then paste the script it gives you into the Google Sheet.' }}</p>
        @else
            <p class="mt-2 text-steel-700">An owner can set this up.</p>
        @endif
        @if ($isOwner && ! $script)
            <div class="mt-3 flex flex-wrap gap-2">
                <form method="post" action="/admin/inventory/connect">@csrf<button type="submit" class="{{ $btn }} bg-steel-900 text-white">{{ $configured ? 'Make a new link' : 'Make sync link' }}</button></form>
                @if ($configured)
                    <form method="post" action="/admin/inventory/disconnect">@csrf<button type="submit" class="{{ $btn }} border border-steel-400 text-steel-900">Remove link</button></form>
                @endif
            </div>
        @endif
    </section>

    @if (! $last)
        <p class="rounded-[var(--radius-panel)] border border-dashed border-steel-300 bg-white p-8 text-center text-steel-700">No sync yet.</p>
    @else
        <section class="mb-6 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
            <h2 class="text-lg font-bold text-steel-950">Last sync</h2>
            <p class="mt-1 text-steel-700">{{ Carbon::parse($last['at'])->timezone('Asia/Manila')->format('j M Y, g:i A') }} from tab “{{ $last['sheet'] }}” · {{ $last['rows'] }} sheet items · {{ count($last['linked']) }} website products updated from the sheet.</p>
            <h3 class="mt-4 font-bold text-steel-950">Changed this time ({{ count($last['changed']) }})</h3>
            @if ($last['changed'])
                <ul class="mt-1 space-y-1 text-steel-800">
                    @foreach ($last['changed'] as $c)
                        <li><a href="/products/{{ $c['slug'] }}" class="underline" target="_blank" rel="noopener">{{ trim(($c['brand'] ?? '').' '.$c['name']) }}</a>: {{ $label($c['from']) }} → <strong>{{ $label($c['to']) }}</strong> ({{ $qty($c['qty']) }} on hand)</li>
                    @endforeach
                </ul>
            @else
                <p class="mt-1 text-steel-700">Nothing changed.</p>
            @endif
        </section>

        @if ($last['unmatched'])
            <section class="mb-6 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                <h2 class="text-lg font-bold text-steel-950">Sheet items not linked to a website product ({{ count($last['unmatched']) }})</h2>
                <p class="mt-1 text-sm text-steel-700">Link an item to its website product, or mark it “Not on the website” to hide it from this list. Takes effect at the next sync.</p>
                <ul class="mt-3 divide-y divide-steel-200">
                    @foreach ($last['unmatched'] as $u)
                        <li class="flex flex-wrap items-center gap-3 py-2">
                            <span class="min-w-0 flex-1 text-steel-900">{{ $u['name'] }} <span class="text-sm text-steel-600 tabular">({{ $qty($u['qty']) }} on hand)</span></span>
                            <form method="post" action="/admin/inventory/link" class="flex flex-wrap gap-2">
                                @csrf
                                <input type="hidden" name="name" value="{{ $u['name'] }}">
                                <label class="sr-only" for="link-{{ $loop->index }}">Website product for {{ $u['name'] }}</label>
                                <select id="link-{{ $loop->index }}" name="slug" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 px-2" style="max-width: 18rem">
                                    <option value="-">Not on the website</option>
                                    @foreach ($products as $p)
                                        <option value="{{ $p->slug }}">{{ trim($p->brand.' '.$p->name) }}{{ $p->model ? ' ('.$p->model.')' : '' }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="{{ $btn }} border border-steel-400 text-steel-900">Save</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <details class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
            <summary class="inline-flex min-h-11 cursor-pointer items-center font-bold text-steel-950">Website products updated from the sheet ({{ count($last['linked']) }})</summary>
            <ul class="mt-2 divide-y divide-steel-200 text-steel-800">
                @foreach ($last['linked'] as $l)
                    <li class="flex flex-wrap justify-between gap-2 py-1.5"><a href="/products/{{ $l['slug'] }}" class="underline" target="_blank" rel="noopener">{{ trim(($l['brand'] ?? '').' '.$l['name']) }}</a><span class="tabular">{{ $qty($l['qty']) }} on hand · {{ $label($l['status']) }}</span></li>
                @endforeach
            </ul>
            <p class="mt-2 text-sm text-steel-600">Products not in the sheet (e.g. Trina, Sungrow, GoodWe Lynx) keep the availability set in Products.</p>
        </details>
    @endif

    @if (! empty($stock))
        <section id="stock" aria-labelledby="stock-h" class="mt-8">
            <h2 id="stock-h" class="text-xl font-bold text-steel-950">Stock on hand</h2>
            <p class="mt-1 text-sm text-steel-600">Every item of the inventory sheet with its on-hand quantity and selling price, as of the last sync{{ ! empty($last['at']) ? ' ('.\Illuminate\Support\Carbon::parse($last['at'])->timezone('Asia/Manila')->format('j M Y, g:i A').')' : '' }}. Staff only.</p>
            <label class="mt-3 block text-sm font-semibold text-steel-900" for="stock-q">Search</label>
            <input id="stock-q" type="search" autocomplete="off" placeholder="e.g. MCB 63A, SPD, ATS 125A, MCCB 250A" class="mt-1 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 py-2 text-base text-steel-950" style="max-width:32rem">
            <ul class="mt-3" style="border:1px solid #e2e8f0;border-radius:var(--radius-panel);background:#fff">
                @foreach ($stock as $it)
                    <li data-stock-row data-q="{{ mb_strtolower($it['name'].' '.$it['model']) }}" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:.25rem 1rem;padding:.55rem .8rem;border-top:1px solid #eef2f6">
                        <span class="text-steel-900" style="flex:1 1 16rem;overflow-wrap:anywhere">{{ $it['name'] }}</span>
                        <span style="white-space:nowrap"><b style="color:{{ $it['stock'] > 0 ? '#166534' : '#b42318' }}">{{ $it['stock'] }} on hand</b>@if ($it['price']) <span class="text-steel-600"> · ₱{{ number_format((float) $it['price'], 2) }}</span>@endif</span>
                    </li>
                @endforeach
            </ul>
        </section>
        <script>
            (function () {
                var q = document.getElementById('stock-q'), rows = document.querySelectorAll('[data-stock-row]');
                q.addEventListener('input', function () {
                    var words = q.value.toLowerCase().split(/\s+/).filter(Boolean);
                    rows.forEach(function (r) { var t = r.getAttribute('data-q'); r.style.display = words.every(function (w) { return t.indexOf(w) !== -1; }) ? 'flex' : 'none'; });
                });
            })();
        </script>
    @endif
</x-admin.layout>
