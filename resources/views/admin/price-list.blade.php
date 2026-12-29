{{-- Admin → Price list: every product on the website, in JFL Solar's quotation template (logo header,
     sections, notes, Mode of Payment, footer with Bank/GCash/Contact details and the address band on the last page).
     Prices come live from the website products. Needs: $sections (category => products), $pay, $date. --}}
@php
    $money = fn ($v) => '₱'.number_format((float) $v, 2);
    $fileName = 'JFL Solar - Price List - Week of '.$date->format('M j, Y').'.pdf';
    $hasBank = ($pay['quote_bank_name'] ?? '') !== '' || ($pay['quote_bank_account_number'] ?? '') !== '';
    $hasGcash = ($pay['quote_gcash_number'] ?? '') !== '';
    $avail = \App\Support\Labels::AVAILABILITY;
    $count = collect($sections)->sum(fn ($s) => count($s['items']));
    $isAdmin = empty($member);
@endphp
<!DOCTYPE html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ substr($fileName, 0, -4) }}</title>
    <link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png">
    <style>
        @page { size: 720px 1040px; margin: 0; }
        * { box-sizing: border-box; }
        :root { --z: 1; }
        body { margin: 0; background: #e5e7eb; font-family: Arial, Helvetica, sans-serif; color: #222; font-size: 10px; }
        .bar { position: sticky; top: 0; z-index: 2; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: center; padding: 10px 12px; background: #1f2a3c; color: #fff; font-size: 14px; }
        .bar button, .bar a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 18px; border-radius: 8px; font: 700 15px Arial, sans-serif; text-decoration: none; cursor: pointer; transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, border-color .15s ease; }
        .bar button { background: #f5a800; color: #1f2a3c; border: 0; }
        .bar a { color: #fff; border: 1px solid rgba(255, 255, 255, .5); }
        .bar span { color: #cbd5e1; font-size: 13px; }
        .bar button:hover, .bar a:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0, 0, 0, .28); }
        .bar button:hover { background: #ffc23d; }
        .bar a:hover { background: rgba(255, 255, 255, .12); border-color: #fff; }
        .bar button:disabled { cursor: wait; transform: none; box-shadow: none; opacity: .75; }
        @media (prefers-reduced-motion: reduce) { .bar button:hover, .bar a:hover { transform: none; } }
        @media (max-width: 560px) { .bar { gap: 8px; } .bar button, .bar a { padding: 0 14px; font-size: 14px; } .bar span { width: 100%; text-align: center; } }
        .wrap { padding: 20px 0 40px; }
        .page { zoom: var(--z); width: 720px; height: 1040px; position: relative; overflow: hidden; padding: 24px 48px 0; margin: 0 auto 20px; background: #fff; box-shadow: 0 4px 18px rgba(0, 0, 0, .15); }
        #src { position: absolute; left: -10000px; top: 0; width: 720px; }
        .logo { height: 48px; display: block; }
        .officetag { position: absolute; top: 30px; right: 48px; border: 2px solid #b42318; color: #b42318; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 4px; text-align: center; line-height: 1.3; }
        .officetag small { display: block; font-weight: 400; font-size: 8.5px; }
        hr { border: 0; border-top: 1px solid #bbb; margin: 6px 0 8px; }
        .subj { display: flex; justify-content: space-between; gap: 16px; font-size: 12.5px; margin-bottom: 9px; }
        .meta { display: grid; grid-template-columns: 1.15fr 1fr; gap: 0 32px; font-size: 10px; line-height: 1.45; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #c9d9f0; font-weight: 700; padding: 5px 6px; text-align: left; }
        th.c, td.c { text-align: center; } th.r, td.r { text-align: right; white-space: nowrap; }
        td { padding: 2px 6px; height: 17px; line-height: 12px; }
        tr.it td { background: #f3f5f8; border-bottom: 2px solid #fff; }
        tr.sec td { font-weight: 700; padding-top: 6px; height: 21px; }
        tr.sub td { font-weight: 700; height: 18px; color: #1f2a3c; }
        tr.tot td { background: #c9d9f0; font-weight: 700; font-size: 12px; padding: 6px; }
        tr.pre td { font-weight: 700; font-size: 11px; padding: 4px 6px; }
        tr.pre td.strike { text-decoration: line-through; color: #555; }
        tr.disc td { font-weight: 700; font-size: 11px; padding: 4px 6px; color: #c62828; }
        tr.mar td { background: #fff4d6; font-weight: 700; font-size: 12px; padding: 6px; color: #1f2a3c; }
        .note { color: #666; font-size: 8.5px; }
        .tbq { color: #92400e; font-style: italic; }
        .free { color: #15803d; font-weight: 700; }
        .basis { margin: 6px 0 0; font-size: 9.5px; color: #1f2a3c; font-weight: 700; }
        .fc { margin-top: 10px; border: 1px solid #c9d6ea; border-radius: 6px; padding: 8px 10px; font-size: 9.5px; color: #1f2a3c; }
        .fc h4 { margin: 0 0 6px; font-size: 11px; color: #0b3a75; }
        .fc .kv { display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px 14px; }
        .fc .kv div { background: #f3f7fc; border-radius: 4px; padding: 4px 6px; }
        .fc .kv b { display: block; font-size: 11px; color: #0b3a75; }
        .fc table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .fc th, .fc td { border: 1px solid #dbe3ee; padding: 2px 6px; text-align: right; }
        .fc th { background: #eaf1fb; font-weight: 700; }
        .fc td:first-child, .fc th:first-child { text-align: center; }
        .fc .basisnote { margin-top: 5px; font-size: 8.5px; color: #4b5563; line-height: 1.4; }
        .remarks { margin: 6px 0 0; font-size: 9.5px; color: #333; white-space: pre-line; line-height: 1.45; }
        .cont { position: absolute; right: 48px; bottom: 24px; color: #777; font-size: 9px; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 36px; margin-top: 8px; font-size: 9.5px; line-height: 1.45; }
        .cols h4 { margin: 6px 0 3px; font-size: 10.5px; }
        .cols ul { margin: 0; padding-left: 14px; }
        .pay { border: 1px solid #b8c7dd; background: #f2f5fa; border-radius: 6px; padding: 7px 14px; margin-top: 14px; font-size: 9.5px; line-height: 1.55; }
        .pay h4 { margin: 0 0 2px; font-size: 11.5px; }
        .sup { border: 1.5px solid #e6a817; background: #fff8e6; border-radius: 6px; padding: 6px 18px; margin-top: 12px; text-align: center; font-size: 10px; line-height: 1.4; font-style: italic; }
        .sup b { display: block; font-style: normal; color: #e6a817; font-size: 13px; margin-top: 2px; }
        .foot { position: absolute; left: 48px; right: 48px; bottom: 62px; display: flex; justify-content: space-between; gap: 24px; font-size: 9.5px; line-height: 1.55; text-align: right; }
        .foot h4 { margin: 0 0 4px; font-size: 11.5px; }
        .repro { position: absolute; left: 0; right: 0; bottom: 42px; text-align: center; font-size: 8px; }
        .band { position: absolute; left: -4px; right: -4px; bottom: -4px; height: 42px; background: #ffd34d; text-align: center; font-size: 9px; line-height: 1.5; padding-top: 8px; }
        th.av, td.av { width: 92px; font-size: 8.5px; }
        .av-available { color: #15803d; } .av-on_request { color: #c2410c; } .av-preorder { color: #a16207; } .av-unavailable { color: #b42318; }
        @media print {
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .bar { display: none !important; }
            .wrap { padding: 0; }
            .page { zoom: 1; margin: 0; box-shadow: none; break-after: page; }
            .page:last-child { break-after: auto; }
        }
        @if (! empty($embed))
            body { background: #fff; } .bar { display: none !important; } .wrap { padding: 8px 0 0; } .page { box-shadow: none; border-bottom: 1px solid #e5e7eb; }
        @endif
    </style>
</head>
<body>
<div class="bar">
    <button type="button" id="dl">Download PDF</button>
    <a href="{{ $backUrl ?? '/admin/products' }}">{{ $backLabel ?? 'Products' }}</a>
    <span id="dlnote">Saves “{{ $fileName }}”. Weekly edition of {{ $date->format('M j, Y') }}; next update Sunday, {{ $nextUpdate->format('M j') }}.@if ($isAdmin) <a href="/admin/price-list?refresh=1" style="min-height:0;padding:2px 8px;font-size:12px">Update now</a>@endif</span>
</div>
<div class="wrap" id="pages"></div>

<div id="src" aria-hidden="true">
    <div data-part="head1">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="JFL Solar &amp; Renewables Corp.">
        <hr>
        <div class="subj"><div>Subject : Price List – Solar PV Equipment, Safety Devices &amp; Accessories</div><div style="white-space:nowrap">Date: {{ $date->format('m/d/Y') }}</div></div>
        <div class="meta">
            <div><b>Prices:</b> in Philippine pesos, VAT exclusive, pickup price at our Dasmariñas, Cavite warehouse. Discount applies for bulk orders.</div>
            <div><b>Items:</b> {{ $count }} products<br><b>Valid until:</b> {{ $nextUpdate->format('m/d/Y') }} (1 week from the date of issuance; updated every Sunday)</div>
        </div>
    </div>
    <div data-part="head2">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="">
        <hr>
        <div class="subj"><div>Price List · {{ $date->format('F j, Y') }} (page <span data-pno></span>)</div></div>
    </div>
    <table data-part="table">
        <thead><tr><th style="width:30px">No.</th><th>Product Description</th><th style="width:150px">Model</th><th class="av">Availability</th><th class="r" style="width:84px">Unit Price</th></tr></thead>
        <tbody>
            @foreach ($sections as $n => $s)
                <tr class="sec"><td>{{ $n + 1 }}</td><td colspan="4">{{ $s['title'] }}</td></tr>
                @foreach ($s['items'] as $i => $p)
                    <tr class="it">
                        <td class="c note">{{ $i + 1 }}</td>
                        <td><b>{{ $p['name'] }}</b></td>
                        <td class="note" style="font-size:9px;color:#444">{{ $p['model'] }}</td>
                        <td class="av av-{{ $p['availability'] }}">{{ $avail[$p['availability']] ?? '' }}</td>
                        <td class="r">@if ($p['price'] !== null){{ $p['price'] }}@else<span class="tbq">Ask Sales</span>@endif</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
    <div data-part="tail">
        <p class="basis">All prices are VAT exclusive. Please confirm the availability of the items with our JFL Solar Sales Staff at 0969 471 2098. Product details and datasheets: www.jflsolar.ph/products</p>
        <div class="cols">
            <div><h4>1. Not Included</h4><ul><li>Delivery or shipping (Lalamove delivery at the client's cost)</li><li>Installation, testing and commissioning</li><li>VAT (prices are VAT exclusive)</li></ul></div>
            <div><h4>2. Warranty Details</h4><ul><li>Manufacturer's warranty of each item applies</li><li>GoodWe hybrid inverter and GoodWe battery installed as a pair: 10 years replacement warranty on both</li><li>FREE technical support on settings and troubleshooting</li></ul></div>
            <div><h4>3. Availability and Pickup</h4>All items are subject to stock availability. Pickup at our Dasmariñas, Cavite warehouse; please call our Sales team before you come.</div>
            <div><h4>4. Validity</h4>This price list is valid for 1 week from the date of issuance, until {{ $nextUpdate->format('F j, Y') }}, when the next weekly edition comes out. Prices may change without prior notice.</div>
        </div>
        <div class="pay"><h4>5. Mode of Payment</h4>
            <div style="display:grid;grid-template-columns:1fr 1.25fr;column-gap:20px"><div>• Bank transfer or deposit{{ $hasBank ? ' (see Bank Details below)' : '' }}</div><div>• Cash or check (payable to JFL Solar &amp; Renewables Corporation)</div><div>• GCash{{ $hasGcash ? ' (see GCash Details below)' : '' }}</div><div>• Credit/debit card (additional charges apply)</div></div>
            <span style="display:block;margin-top:3px">Full payment before release/delivery. No cash on delivery (COD). Please send a photo of the deposit slip or transfer confirmation to our Sales team at 0969 471 2098.</span>
        </div>
        <div class="sup">“We offer free comprehensive and unparalleled technical support, from installation, commissioning, and to troubleshooting, for all clients who purchase their supplies from us.”<b>Sagot ka namin!</b></div>
    </div>
    <div data-part="foot">
        <div class="foot">
            @if ($hasBank)<div style="text-align:left"><h4>Bank Details:</h4>@if ($pay['quote_bank_name'])Bank: {{ $pay['quote_bank_name'] }}<br>@endif @if ($pay['quote_bank_account_name'])Account Name: {{ $pay['quote_bank_account_name'] }}<br>@endif @if ($pay['quote_bank_account_number'])Account No: {{ $pay['quote_bank_account_number'] }}@endif</div>@endif
            @if ($hasGcash)<div style="text-align:left"><h4>GCash Details:</h4>@if ($pay['quote_gcash_number'])GCash No: {{ $pay['quote_gcash_number'] }}<br>@endif @if ($pay['quote_gcash_name'])Account Name: {{ $pay['quote_gcash_name'] }}@endif</div>@endif
            <div style="margin-left:auto"><h4>Contact Details:</h4>Sales:<br>0969 471 2098</div>
        </div>
        <div class="repro">This document should not be reproduced without the company's consent.</div>
        <div class="band">Unit-12 Garnet Building, Metro Gate Estate, Sampaloc 2, Dasmariñas, Cavite<br>www.jflsolar.ph</div>
    </div>
</div>
<script src="/js/jfl-quote-pdf.js"></script>
<script>
(function () {
    var src = document.getElementById('src'), wrap = document.getElementById('pages');
    var part = function (n) { return src.querySelector('[data-part="' + n + '"]'); };
    var LIMIT = 995;   // lowest point for content on a page that continues (the "Continued on page" line is below)
    var pages = [];
    function bottom(el, page) { return el.getBoundingClientRect().bottom - page.getBoundingClientRect().top; }
    function newPage() {
        var p = document.createElement('div'); p.className = 'page';
        [].slice.call(part(pages.length ? 'head2' : 'head1').childNodes).forEach(function (n) { p.appendChild(n.cloneNode(true)); });
        var no = p.querySelector('[data-pno]'); if (no) no.textContent = pages.length + 1;
        wrap.appendChild(p); pages.push(p); return p;
    }
    function newTable(p) { var t = part('table').cloneNode(false); t.appendChild(part('table').tHead.cloneNode(true)); var b = document.createElement('tbody'); t.appendChild(b); p.appendChild(t); return b; }
    function layout() {
        document.documentElement.style.setProperty('--z', '1');
        wrap.innerHTML = ''; pages = [];
        var page = newPage(), body = newTable(page);
        [].slice.call(part('table').tBodies[0].rows).forEach(function (row) {
            var r = row.cloneNode(true); body.appendChild(r);
            if (bottom(r, page) > LIMIT && body.rows.length > 1) {
                var move = [r], prev = r.previousElementSibling;
                if (prev && prev.className === 'sec') move.unshift(prev);   // keep a section title with its first item
                move.forEach(function (m) { m.remove(); });
                if (!body.rows.length) body.parentNode.remove();
                page = newPage(); body = newTable(page);
                move.forEach(function (m) { body.appendChild(m); });
            }
        });
        if (part('fc')) {   // forecast block: after the items, on a new page when it doesn't fit
            var fcb = part('fc').cloneNode(true); page.appendChild(fcb);
            if (bottom(fcb, page) > LIMIT) { fcb.remove(); page = newPage(); page.appendChild(fcb); }
        }
        var tail = part('tail').cloneNode(true), foot = part('foot').cloneNode(true);
        page.appendChild(tail); page.appendChild(foot);
        var footTop = foot.querySelector('.foot').getBoundingClientRect().top - page.getBoundingClientRect().top;
        if (bottom(tail, page) > footTop - 10) { tail.remove(); foot.remove(); page = newPage(); page.appendChild(tail); page.appendChild(foot); }
        pages.forEach(function (p, i) { if (i < pages.length - 1) { var c = document.createElement('div'); c.className = 'cont'; c.textContent = 'Continued on page ' + (i + 2); p.appendChild(c); } });
        fit();
    }
    // Fit the 720px-wide page to narrow screens (phones): zoom it down, never up.
    function fit() { var w = (document.documentElement.clientWidth - 16) / 720, z = {{ ! empty($embed) ? 'true' : 'false' }} ? w : Math.min(1, w); document.documentElement.style.setProperty('--z', z.toFixed(4)); }
    window.addEventListener('resize', fit);
    var imgs = [].slice.call(src.querySelectorAll('img'));
    Promise.all(imgs.map(function (i) { return i.complete ? 0 : new Promise(function (ok) { i.onload = i.onerror = ok; }); })).then(layout);
    var FILE = @json($fileName);
    document.getElementById('dl').addEventListener('click', function () {
        var btn = this, note = document.getElementById('dlnote'), old = btn.textContent;
        btn.disabled = true; btn.textContent = 'Preparing PDF…';
        document.documentElement.style.setProperty('--z', '1');
        window.jflQuotePdf(wrap.querySelectorAll('.page'), FILE).then(function (f) { note.textContent = 'Saved: ' + f; })
            .catch(function () { window.print(); }).then(function () { fit(); btn.disabled = false; btn.textContent = old; });
    });
})();
</script>
</body>
</html>
