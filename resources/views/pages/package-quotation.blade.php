@php
    $money = fn ($v) => '₱'.number_format((float) $v, 2);
    $inclusions = array_values(array_filter((array) ($pkg->inclusions ?? [])));
    $exclusions = array_values(array_filter((array) ($pkg->exclusions ?? [])));
    $warranty = array_values(array_filter(array_map('trim', preg_split('/;\s*/', (string) $pkg->warranty_terms))));
    $n = 0;
    $hasBank = ($pay['quote_bank_name'] ?? '') !== '' || ($pay['quote_bank_account_number'] ?? '') !== '';
    $hasGcash = ($pay['quote_gcash_number'] ?? '') !== '';
@endphp
<!DOCTYPE html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>JFL Solar - {{ $pkg->name }} - Quotation</title>
    <link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png">
    <style>
        @page { size: 720px 1040px; margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e5e7eb; font-family: Arial, Helvetica, sans-serif; color: #222; font-size: 10px; }
        .bar { position: sticky; top: 0; z-index: 2; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: center; padding: 10px 12px; background: #1f2a3c; color: #fff; font-size: 14px; }
        .bar button, .bar a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 18px; border-radius: 8px; font: 700 15px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .bar button { background: #f5a800; color: #1f2a3c; border: 0; }
        .bar a { color: #fff; border: 1px solid rgba(255, 255, 255, .5); }
        .bar span { color: #cbd5e1; font-size: 13px; }
        .bar button.send { background: #fff; color: #1f2a3c; }
        /* Hover: buttons lift a little and brighten. */
        .bar button, .bar a, .sendbox .acts button { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease, color .15s ease, border-color .15s ease; }
        .bar button:hover, .bar a:hover, .sendbox .acts button:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0, 0, 0, .28); }
        .bar button:active, .bar a:active, .sendbox .acts button:active { transform: translateY(0); box-shadow: none; }
        .bar #dl:hover { background: #ffc23d; }
        .bar a:hover { background: rgba(255, 255, 255, .12); border-color: #fff; }
        .bar button.send:hover { background: #fff4d6; }
        .sendbox .acts button[type=submit]:hover { background: #ffc23d; }
        .sendbox .acts button.cancel:hover { background: #d5dae1; }
        .bar button:disabled { cursor: wait; transform: none; box-shadow: none; opacity: .75; }
        @media (prefers-reduced-motion: reduce) { .bar button:hover, .bar a:hover, .sendbox .acts button:hover { transform: none; } }
        .sendbox { position: sticky; top: 64px; z-index: 2; max-width: 720px; margin: 0 auto 16px; background: #fff; border: 2px solid #f5a800; border-radius: 12px; padding: 16px 18px; font: 14px Arial, sans-serif; color: #1f2a3c; box-shadow: 0 8px 24px rgba(0,0,0,.18); }
        .sendbox h3 { margin: 0 0 4px; font-size: 17px; }
        .sendbox p { margin: 0 0 10px; color: #475262; font-size: 13px; }
        .sendbox .g { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .sendbox label { display: block; font-weight: 700; font-size: 12px; }
        .sendbox input, .sendbox textarea { display: block; width: 100%; margin-top: 4px; min-height: 40px; padding: 6px 9px; border: 1px solid #8a94a3; border-radius: 6px; font: 14px Arial, sans-serif; box-sizing: border-box; }
        .sendbox textarea { min-height: 60px; }
        .sendbox .acts { display: flex; gap: 10px; align-items: center; margin-top: 12px; }
        .sendbox .acts button { min-height: 44px; padding: 0 18px; border-radius: 8px; border: 0; font: 700 15px Arial, sans-serif; cursor: pointer; background: #f5a800; color: #1f2a3c; }
        .sendbox .acts button.cancel { background: #e6e9ee; }
        @media (max-width: 560px) { .sendbox .g { grid-template-columns: 1fr; } }
        .wrap { overflow-x: auto; padding: 20px 0 40px; }
        .page { width: 720px; height: 1040px; position: relative; overflow: hidden; padding: 24px 48px 0; margin: 0 auto 20px; background: #fff; box-shadow: 0 4px 18px rgba(0, 0, 0, .15); }
        .logo { height: 48px; display: block; }
        hr { border: 0; border-top: 1px solid #bbb; margin: 6px 0 8px; }
        .subj { display: flex; justify-content: space-between; gap: 16px; font-size: 12.5px; margin-bottom: 9px; }
        .meta { display: grid; grid-template-columns: 1.15fr 1fr; gap: 0 32px; font-size: 10px; line-height: 1.45; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #c9d9f0; font-weight: 700; padding: 5px 6px; text-align: left; }
        th.c, td.c { text-align: center; } th.r, td.r { text-align: right; }
        td { padding: 0 6px; height: 17px; }
        tr.it td { background: #f3f5f8; border-bottom: 2px solid #fff; }
        tr.sec td { font-weight: 700; padding-top: 6px; height: 21px; }
        tr.tot td { background: #c9d9f0; font-weight: 700; font-size: 12px; padding: 6px; }
        tr.sub td { font-weight: 700; color: #1f2a3c; border-top: 1px solid #c9d9f0; }
        tr.mat td { background: #eef3fa; font-weight: 700; font-size: 11.5px; padding: 5px 6px; }
        /* With the price breakdown (subtotal rows), the rows are a little tighter so the totals, the VAT line and the
           notes still fit on page 1. */
        table.compact td { height: 14.5px; }
        table.compact tr.it td { border-bottom-width: 1px; }
        table.compact tr.sec td { height: 17px; padding-top: 3px; }
        table.compact tr.mat td, table.compact tr.tot td { padding: 4px 6px; }
        .note { color: #666; font-size: 8.5px; }
        .basis { margin-top: 8px; font-size: 9.5px; color: #444; }
        .cont { position: absolute; right: 48px; bottom: 24px; color: #777; font-size: 9px; }
        .cols { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 36px; margin-top: 4px; font-size: 9.5px; line-height: 1.45; }
        .cols h4 { margin: 8px 0 3px; font-size: 10.5px; }
        .cols ul { margin: 0; padding-left: 14px; }
        .an { margin-top: 12px; }
        .an h4 { margin: 0 0 4px; font-size: 10.5px; }
        .an .two { display: grid; grid-template-columns: 1fr 1fr; gap: 0 18px; align-items: start; }
        .an th { padding: 3px 6px; font-size: 9.5px; }
        .an td { height: 15px; font-size: 9.5px; background: #f3f5f8; border-bottom: 2px solid #fff; }
        .an td.r { font-weight: 700; white-space: nowrap; }
        .an p { margin: 4px 0 0; font-size: 8.5px; color: #555; line-height: 1.4; }
        .pay { border: 1px solid #b8c7dd; background: #f2f5fa; border-radius: 6px; padding: 7px 14px; margin-top: 14px; font-size: 9.5px; line-height: 1.55; }
        .pay h4 { margin: 0 0 2px; font-size: 11.5px; }
        .sup { border: 1.5px solid #e6a817; background: #fff8e6; border-radius: 6px; padding: 6px 18px; margin-top: 12px; text-align: center; font-size: 10px; line-height: 1.4; font-style: italic; }
        .sup b { display: block; font-style: normal; color: #e6a817; font-size: 13px; margin-top: 2px; }
        .foot { position: absolute; left: 48px; right: 48px; bottom: 62px; display: flex; justify-content: space-between; gap: 24px; font-size: 9.5px; line-height: 1.55; text-align: right; }
        .foot h4 { margin: 0 0 4px; font-size: 11.5px; }
        .repro { position: absolute; left: 0; right: 0; bottom: 42px; text-align: center; font-size: 8px; }
        .band { position: absolute; left: -4px; right: -4px; bottom: -4px; height: 42px; background: #ffd34d; text-align: center; font-size: 9px; line-height: 1.5; padding-top: 8px; }
        @media print {
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .bar, .sendbox { display: none !important; }
            .wrap { padding: 0; overflow: visible; }
            .page { margin: 0; box-shadow: none; break-after: page; }
            .page:last-child { break-after: auto; }
        }
    </style>
</head>
<body>
<div class="bar">
    <button type="button" id="dl">Download PDF</button>
    <a href="/packages/{{ $pkg->slug }}" id="close">Close</a>
    <button type="button" class="send" id="sendbtn" aria-expanded="false" aria-controls="sendbox">{{ $bundle ? 'Send to JFL Solar for pickup' : 'Send to JFL Solar' }}</button>
    <span id="dlnote">Saves the quotation as a PDF file.</span>
</div>
@if (true)
    {{-- Send to JFL Solar: the client sends this quotation to our Sales team. Equipment bundles: we prepare the
         items for pickup. Complete packages: we confirm availability and schedule the site ocular inspection.
         It goes through the website's inquiry form (anti-spam token, rate limits, admin Inquiries list, email alert). --}}
    <form class="sendbox" id="sendbox" method="post" action="/contact" hidden>
        @csrf
        <input type="hidden" name="token" value="{{ $inquiryToken }}">
        <input type="hidden" name="inquiry_type" value="package">
        <input type="hidden" name="quotation" value="{{ $bundle ? 'pickup' : 'site' }}">
        <input type="hidden" name="item_type" value="package">
        <input type="hidden" name="item_slug" value="{{ $pkg->slug }}">
        <input type="hidden" name="message" id="sendmsg" value="">
        <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        @if ($bundle)
            <h3>Send to JFL Solar for pickup preparation</h3>
            <p>We will check stock, prepare the items of this quotation and contact you to confirm your pickup at our Dasmariñas, Cavite warehouse.</p>
        @else
            <h3>Send to JFL Solar</h3>
            <p>Our Sales team will contact you to confirm the availability of this package and schedule the site ocular inspection.</p>
        @endif
        <div class="g">
            <label>Name<input type="text" name="name" id="sendname" required maxlength="100" autocomplete="name"></label>
            <label>Mobile number<input type="tel" name="phone" required maxlength="30" autocomplete="tel" placeholder="0917 123 4567"></label>
            <label>Email<input type="email" name="email" required maxlength="254" autocomplete="email"></label>
            <label>City or province<input type="text" name="location" required maxlength="120" autocomplete="address-level2"></label>
        </div>
        <label style="margin-top:10px">{{ $bundle ? 'Preferred pickup date or note (optional)' : 'Preferred site visit date or note (optional)' }}<textarea id="sendnote" maxlength="600"></textarea></label>
        <div class="acts"><button type="submit">Send to JFL Solar</button><button type="button" class="cancel" id="sendcancel">Cancel</button></div>
    </form>
@endif
<div class="wrap">
    <div class="page">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="JFL Solar &amp; Renewables Corp.">
        <hr>
        <div class="subj"><div>Subject : Quotation – {{ $q['subject'] }}{{ $customized ? ' – Customized' : '' }}</div><div style="white-space:nowrap">Date: <span data-q-date data-q-client-mdy>{{ $date->format('m/d/Y') }}</span></div></div>
        <div class="meta">
            <div><b>To:</b> <span data-q-client>Valued Client</span><br><b>Reference:</b> {{ $q['reference'] }}</div>
            <div><b>Quotation No.:</b> <span data-q-number>{{ $number }}</span><br><b>Valid until:</b> <span data-q-valid data-q-client-valid-mdy>{{ $validUntil->format('m/d/Y') }}</span> (1 week from the date of issuance)</div>
        </div>
        @php
            // Installed packages, and kits with a long list of materials (e.g. the DIY Kit), take two pages:
            // the items on the first, the notes and the footer on the second.
            $twoPages = ! $bundle || collect($sections)->sum(fn ($items) => count($items)) > 12;
        @endphp
        <table data-quotation-items @if (! empty($breakdown)) class="compact" @endif>
            <tr><th style="width:30px">No.</th><th>Components Description</th><th class="c" style="width:52px">Qty</th><th class="c" style="width:52px">Unit</th></tr>
            @foreach ($sections as $section => $items)
                <tr class="sec"><td>{{ ++$n }}</td><td colspan="3">{{ $section }}</td></tr>
                @foreach ($items as [$item, $note, $qty, $unit])
                    <tr class="it"><td></td><td><b>{{ $item }}</b>@if ($note) <span class="note">· {{ $note }}</span>@endif</td><td class="c">{{ $qty }}</td><td class="c">{{ $unit }}</td></tr>
                @endforeach
                @if (! empty($breakdown))
                    @if ($section === 'Services')
                        <tr class="sub"><td colspan="3" class="r">Installation, testing and commissioning:</td><td class="r" style="white-space:nowrap">{{ $money($breakdown['fee']) }}</td></tr>
                    @elseif (isset($breakdown['sections'][$section]))
                        <tr class="sub"><td colspan="3" class="r">Subtotal – {{ $section }}:</td><td class="r" style="white-space:nowrap">{{ $money($breakdown['sections'][$section]) }}</td></tr>
                    @endif
                    @if ($loop->remaining === 1 && array_key_exists('Services', $sections))
                        <tr class="mat"><td colspan="3" class="r">MATERIALS SUBTOTAL:</td><td class="r" style="white-space:nowrap">{{ $money($breakdown['materials']) }}</td></tr>
                    @endif
                @endif
            @endforeach
            <tr class="tot"><td colspan="3" class="r">@if ($bundle)PICKUP PRICE (equipment only, VAT exclusive):@else {{ $customized ? 'ESTIMATED PRICE, CUSTOMIZED SETUP' : 'PACKAGE PRICE' }} (supply, installation &amp; commissioning, VAT exclusive):@endif</td><td class="r" style="white-space:nowrap">{{ $money($price) }}</td></tr>
            <tr class="pre"><td colspan="3" class="r">VAT inclusive price (with 12% VAT):</td><td class="r" style="white-space:nowrap">{{ $money(round($price * 1.12, 2)) }}</td></tr>
        </table>
        @if ($pkg->price_basis)<p class="basis">{{ $pkg->price_basis }}</p>@endif
        @if ($customized)<p class="basis" style="margin-top:4px;font-weight:700;color:#1f2a3c">Customized setup: the package price of {{ $money($pkg->price_php) }} with the parts changed, removed or added at our current prices.</p>@endif
        @if ($bundle)
            <p class="basis" style="margin-top:4px;font-weight:700;color:#1f2a3c">The pickup price is for the equipment only and is VAT exclusive. Installation and delivery are not included. Pickup at our Dasmariñas, Cavite warehouse.</p>
        @else
            <p class="basis" style="margin-top:4px;font-weight:700;color:#1f2a3c">The {{ $customized ? 'estimated' : 'package' }} price includes installation and is VAT exclusive.</p>
        @endif
        <p class="basis" style="margin-top:4px;font-weight:700;color:#1f2a3c">Please confirm the availability of this package with our JFL Solar Sales Staff at 0969 471 2098.</p>
        @if ($twoPages)
        <div class="cont">Continued on page 2</div>
    </div>

    <div class="page">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="">
        <hr>
        <div class="subj"><div>Quotation No. <span data-q-number>{{ $number }}</span> · {{ $pkg->name }} (page 2)</div></div>
        @endif
        <div class="cols">
            <div>
                <h4>1. Included in the Package</h4>
                <ul>@foreach ($inclusions as $line)<li>{{ $line }}</li>@endforeach</ul>
            </div>
            <div>
                <h4>2. Not Included</h4>
                <ul>@foreach ($exclusions as $line)<li>{{ $line }}</li>@endforeach</ul>
            </div>
            <div>
                <h4>3. Warranty Details</h4>
                <ul>@foreach ($warranty as $line)<li>{{ $line }}</li>@endforeach<li>FREE technical support on settings and troubleshooting.</li></ul>
            </div>
            <div>
                <h4>4. Validity</h4>
                @if ($bundle)
                    This quotation is valid for 1 week from the date of issuance<span data-q-client-valid-until></span>. Please confirm the availability of the package with our JFL Solar Sales Staff at 0969 471 2098.
                    <h4>5. Pickup and Delivery</h4>
                    {{ $pkg->fulfillment_notes ?: 'Pickup at our Dasmariñas, Cavite warehouse.' }}@if ($pkg->installation_terms) {{ $pkg->installation_terms }}@endif
                @else
                    This quotation is valid for 1 week from the date of issuance<span data-q-client-valid-until></span>. Please confirm the availability of the package with our JFL Solar Sales Staff at 0969 471 2098. The final price is confirmed in a project proposal after the site ocular inspection.
                    <h4>5. Options</h4>
                    The price is for the GoodWe inverter and ATE battery. A LuxPower inverter or a GoodWe Lynx A G4 battery can be chosen instead; the price changes accordingly.
                @endif
            </div>
        </div>
        @if ($est)
            @php
                $nf = fn ($v, $d = 0) => number_format((float) $v, $d);
                $c = config('solar_estimate');
                $forecast = [
                    ['PV array power', rtrim(rtrim(number_format($est['kwp'], 2), '0'), '.').' kWp'],
                    ['PV array surface', $nf($est['area'], 2).' m²'],
                    ['Annual production', $nf($est['annual_kwh']).' kWh'],
                    ['PV system coverage', '100% on average'],
                    ['CO₂ emissions avoided', $nf($est['co2'] / 1000, 2).' tons/yr'],
                ];
                $finance = [
                    ['Total investment cost', '₱'.$nf($est['price'])],
                    ['Assessment period', $c['years'].' years'],
                    ['Internal Rate of Return', $est['irr'] !== null ? $nf($est['irr'] * 100, 2).'%' : '—'],
                    ['Return On Investment', $est['payback'] !== null ? $nf($est['payback'], 1).' years' : '—'],
                    ['Electricity production cost', $est['cost_per_kwh'] !== null ? '₱'.$nf($est['cost_per_kwh'], 2).' /kWh' : '—'],
                ];
            @endphp
            <div class="an" data-quotation-analysis>
                <h4>6. Production Forecast &amp; Financial Analysis</h4>
                <div class="two">
                    <table><tr><th colspan="2">Production Forecast</th></tr>@foreach ($forecast as [$k, $v])<tr><td>{{ $k }}</td><td class="r">{{ $v }}</td></tr>@endforeach</table>
                    <table><tr><th colspan="2">Financial Analysis</th></tr>@foreach ($finance as [$k, $v])<tr><td>{{ $k }}</td><td class="r">{{ $v }}</td></tr>@endforeach</table>
                </div>
                <p>Estimates based on {{ $c['sun_hours'] }} peak sun hours a day, an {{ round(($c['performance_ratio'] ?? 1) * 100) }}% performance ratio (weather, temperature, rainy season and losses), the inverter's own consumption of {{ $c['inverter_w'] }} W, and Meralco's rate of ₱{{ $nf($c['tariff'], 2) }}/kWh ({{ $c['tariff_label'] }}). Actual results depend on the roof, the household's consumption and the tariff.</p>
            </div>
        @endif
        <div class="pay"><h4>{{ $est ? 7 : 6 }}. Mode of Payment</h4>
            <div style="display:grid;grid-template-columns:1fr 1.25fr;column-gap:20px"><div>• Bank transfer or deposit{{ $hasBank ? ' (see Bank Details below)' : '' }}</div><div>• Cash or check (payable to JFL Solar &amp; Renewables Corporation)</div><div>• GCash{{ $hasGcash ? ' (see GCash Details below)' : '' }}</div><div>• Credit/debit card (additional charges apply)</div></div>
            <span style="display:block;margin-top:3px">{{ $bundle ? 'Full payment before release/delivery.' : 'The payment schedule is given in the final project proposal.' }} No cash on delivery (COD). Please send a photo of the deposit slip or transfer confirmation to our Sales team at 0969 471 2098.</span>
        </div>
        <div class="sup">“We offer free comprehensive and unparalleled technical support, from installation, commissioning, and to troubleshooting, for all clients who purchase their supplies from us.”<b>Sagot ka namin!</b></div>
        <div class="foot">
            @if ($hasBank)<div style="text-align:left"><h4>Bank Details:</h4>@if ($pay['quote_bank_name'])Bank: {{ $pay['quote_bank_name'] }}<br>@endif @if ($pay['quote_bank_account_name'])Account Name: {{ $pay['quote_bank_account_name'] }}<br>@endif @if ($pay['quote_bank_account_number'])Account No: {{ $pay['quote_bank_account_number'] }}@endif</div>@endif
            @if ($hasGcash)<div style="text-align:left"><h4>GCash Details:</h4>@if ($pay['quote_gcash_number'])GCash No: {{ $pay['quote_gcash_number'] }}<br>@endif @if ($pay['quote_gcash_name'])Account Name: {{ $pay['quote_gcash_name'] }}@endif</div>@endif
            <div><h4>Contact Details:</h4>Sales:<br>0969 471 2098</div>
        </div>
        <div class="repro">This document should not be reproduced without the company's consent.</div>
        <div class="band">Unit-12 Garnet Building, Metro Gate Estate, Sampaloc 2, Dasmariñas, Cavite<br>www.jflsolar.ph</div>
    </div>
</div>
<script>
    // The date, quotation number and validity follow the day the PDF is saved (Philippine time),
    // even if this page was opened on an earlier day.
    function stamp() {
        var parts = {};
        new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Manila', year: 'numeric', month: '2-digit', day: '2-digit' })
            .formatToParts(new Date()).forEach(function (p) { parts[p.type] = p.value; });
        var today = new Date(Date.UTC(+parts.year, +parts.month - 1, +parts.day));
        var until = new Date(today.getTime() + 7 * 86400000);
        var pad = function (n) { return String(n).padStart(2, '0'); };
        var mdy = function (d) { return pad(d.getUTCMonth() + 1) + '/' + pad(d.getUTCDate()) + '/' + d.getUTCFullYear(); };
        var long = until.toLocaleDateString('en-US', { timeZone: 'UTC', month: 'long', day: 'numeric', year: 'numeric' });
        var ymd = parts.year + parts.month + parts.day;
        // A date the visitor entered on the package page wins over today's date.
        var own = window.__jflClient && window.__jflClient.date;
        document.querySelectorAll('[data-q-date]').forEach(function (e) { if (!(own && e.hasAttribute('data-q-client-mdy'))) e.textContent = mdy(today); });
        document.querySelectorAll('[data-q-valid]').forEach(function (e) { if (!(own && e.hasAttribute('data-q-client-valid-mdy'))) e.textContent = mdy(until); });
        document.querySelectorAll('[data-q-valid-long]').forEach(function (e) { e.textContent = long; });
        document.querySelectorAll('[data-q-number]').forEach(function (e) { e.textContent = e.textContent.replace(/JFL-Q-\d{8}-/, 'JFL-Q-' + ymd + '-'); });
    }
    stamp();
    // Each visitor's quotation gets its own short code after the number (e.g. JFL-Q-20261203-D08-K7P3).
    // Made in the browser and nothing is saved on the website; the same browser keeps the same code for
    // the same quotation on the same day, so reopening or refreshing does not change it.
    (function () {
        var el = document.querySelector('[data-q-number]'); if (!el) return;
        var base = el.textContent.trim(), key = 'jflQuoteCode:' + base + ':' + location.search, code = '';
        try { code = localStorage.getItem(key) || ''; } catch (e) {}
        if (!/^[A-Z2-9]{4}$/.test(code)) {
            var abc = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', r = new Uint32Array(4);
            (window.crypto || window.msCrypto).getRandomValues(r);
            code = ''; for (var i = 0; i < 4; i++) code += abc[r[i] % abc.length];
            try { localStorage.setItem(key, code); } catch (e) {}
        }
        document.querySelectorAll('[data-q-number]').forEach(function (e) { e.textContent = e.textContent.trim() + '-' + code; });
    })();
    // Name and date the visitor entered on the package page (kept in their browser only).
    try {
        var c = JSON.parse(localStorage.getItem('jflQuoteClient') || '{}') || {};
        window.__jflClient = c;
        if (c.name) document.querySelectorAll('[data-q-client]').forEach(function (e) { e.textContent = c.name; });
        if (c.date && /^\d{4}-\d{2}-\d{2}$/.test(c.date)) {
            var d = new Date(c.date + 'T00:00:00Z');
            document.querySelectorAll('[data-q-client-date]').forEach(function (e) { e.textContent = d.toLocaleDateString('en-US', { timeZone: 'UTC', month: 'long', day: 'numeric', year: 'numeric' }); });
            var mdy2 = function (x) { return String(x.getUTCMonth() + 1).padStart(2, '0') + '/' + String(x.getUTCDate()).padStart(2, '0') + '/' + x.getUTCFullYear(); };
            document.querySelectorAll('[data-q-client-mdy]').forEach(function (e) { e.textContent = mdy2(d); });
            document.querySelectorAll('[data-q-client-valid-mdy]').forEach(function (e) { e.textContent = mdy2(new Date(d.getTime() + 7 * 86400000)); });
            var u = new Date(d.getTime() + 7 * 86400000).toLocaleDateString('en-US', { timeZone: 'UTC', month: 'long', day: 'numeric', year: 'numeric' });
            document.querySelectorAll('[data-q-client-valid-until]').forEach(function (e) { e.textContent = ', until ' + u; });
        }
    } catch (e) {}
    window.addEventListener('beforeprint', stamp);
    var IS_BUNDLE = @json((bool) $bundle);
    (function () {
        var btn = document.getElementById('sendbtn'), box = document.getElementById('sendbox');
        if (!btn || !box) return;
        var toggle = function (open) { box.hidden = !open; btn.setAttribute('aria-expanded', open ? 'true' : 'false'); if (open) { var n = document.getElementById('sendname'); if (!n.value && window.__jflClient && window.__jflClient.name) n.value = window.__jflClient.name; (n.value ? box.querySelector('[name=phone]') : n).focus(); } };
        btn.addEventListener('click', function () { toggle(box.hidden); });
        document.getElementById('sendcancel').addEventListener('click', function () { toggle(false); });
        box.addEventListener('submit', function () {
            var no = (document.querySelector('[data-q-number]') || {}).textContent || '';
            var dt = (document.querySelector('[data-q-client-mdy]') || {}).textContent || '';
            var vu = (document.querySelector('[data-q-client-valid-mdy]') || {}).textContent || '';
            var note = document.getElementById('sendnote').value.trim();
            document.getElementById('sendmsg').value = (IS_BUNDLE ? 'Please prepare this quotation for pickup.\n' : 'Please contact me about this quotation: availability and site ocular inspection.\n')
                + 'Quotation No.: ' + no + '\n'
                + 'Package: ' + PKG_NAME + '\n'
                + (IS_BUNDLE ? 'Pickup price: ' + @json($money($price)) + ' (equipment only, VAT exclusive)\n' : (@json($customized) ? 'Estimated price (customized): ' : 'Package price: ') + @json($money($price)) + ' (supply, installation & commissioning, VAT exclusive)\n')
                + 'Quotation date: ' + dt + ' · Valid until: ' + vu
                + (note ? '\nClient note: ' + note : '');
        });
    })();
    // Download PDF: each page is captured as a picture (html2canvas, served from this site) and written
    // into a PDF file named "Client's Name - Package Name - Quotation.pdf". If that fails, the print window opens.
    var PKG_NAME = @json($pkg->name);
    function loadH2C() {
        return new Promise(function (ok, fail) {
            if (window.html2canvas) return ok();
            var sc = document.createElement('script'); sc.src = '/js/html2canvas-1.4.1.min.js'; sc.onload = ok; sc.onerror = fail; document.head.appendChild(sc);
        });
    }
    function dataUrlBytes(u) { var b = atob(u.split(',')[1]), a = new Uint8Array(b.length); for (var i = 0; i < b.length; i++) a[i] = b.charCodeAt(i); return a; }
    function jpegPdf(pages, pw, ph) {
        var enc = new TextEncoder(), parts = [], len = 0, offs = [];
        var put = function (x) { var b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); len += b.length; };
        var obj = function (n, body) { offs[n] = len; put(n + ' 0 obj\n'); body(); put('\nendobj\n'); };
        put('%PDF-1.4\n%\xE2\xE3\xCF\xD3\n');
        var n = pages.length, kids = [];
        for (var i = 0; i < n; i++) kids.push((3 + i * 3) + ' 0 R');
        obj(1, function () { put('<< /Type /Catalog /Pages 2 0 R >>'); });
        obj(2, function () { put('<< /Type /Pages /Kids [' + kids.join(' ') + '] /Count ' + n + ' >>'); });
        pages.forEach(function (pg, i) {
            var po = 3 + i * 3, co = po + 1, io = po + 2;
            var content = 'q ' + pw + ' 0 0 ' + ph + ' 0 0 cm /Im' + i + ' Do Q';
            obj(po, function () { put('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' + pw + ' ' + ph + '] /Resources << /XObject << /Im' + i + ' ' + io + ' 0 R >> >> /Contents ' + co + ' 0 R >>'); });
            obj(co, function () { put('<< /Length ' + content.length + ' >>\nstream\n' + content + '\nendstream'); });
            obj(io, function () { put('<< /Type /XObject /Subtype /Image /Width ' + pg.w + ' /Height ' + pg.h + ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' + pg.bytes.length + ' >>\nstream\n'); put(pg.bytes); put('\nendstream'); });
        });
        var xref = len, total = 3 + n * 3;
        put('xref\n0 ' + total + '\n0000000000 65535 f \n');
        for (var k = 1; k < total; k++) put(String(offs[k]).padStart(10, '0') + ' 00000 n \n');
        put('trailer\n<< /Size ' + total + ' /Root 1 0 R >>\nstartxref\n' + xref + '\n%%EOF');
        return new Blob(parts, { type: 'application/pdf' });
    }
    function fileName() {
        var c = window.__jflClient || {}, who = (c.name || 'Client').replace(/[\\/:*?"<>|]+/g, ' ').trim();
        return who + ' - ' + PKG_NAME + ' - Quotation.pdf';
    }
    document.getElementById('dl').addEventListener('click', function () {
        stamp();
        var btn = this, note = document.getElementById('dlnote'), old = btn.textContent;
        btn.disabled = true; btn.textContent = 'Preparing PDF…';
        loadH2C().then(function () {
            var els = [].slice.call(document.querySelectorAll('.page'));
            return els.reduce(function (p, el) {
                return p.then(function (acc) {
                    return window.html2canvas(el, { scale: 2, backgroundColor: '#ffffff', useCORS: true, logging: false }).then(function (cv) {
                        acc.push({ bytes: dataUrlBytes(cv.toDataURL('image/jpeg', 0.92)), w: cv.width, h: cv.height }); return acc;
                    });
                });
            }, Promise.resolve([]));
        }).then(function (pages) {
            var blob = jpegPdf(pages, 540, 780), a = document.createElement('a');
            a.href = URL.createObjectURL(blob); a.download = fileName(); document.body.appendChild(a); a.click();
            setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 4000);
            if (note) note.textContent = 'Saved: ' + a.download;
        }).catch(function () { window.print(); }).then(function () { btn.disabled = false; btn.textContent = old; });
    });
    document.getElementById('close').addEventListener('click', function (e) {
        // Opened as a popup or new tab: close it. Opened directly: the link goes back to the package.
        if (window.opener || history.length === 1) { e.preventDefault(); window.close(); }
    });
</script>
</body>
</html>
