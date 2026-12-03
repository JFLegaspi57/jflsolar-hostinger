{{-- Printable "Make a Quotation" list, laid out as JFL Solar's standard quotation (same template as the package
     quotations: logo header, numbered sections with subtotals, notes, Mode of Payment, footer on the last page only).
     Needs: $q, $sum, $member, $settings, $pay. --}}
@php
    use App\Support\Quotations;
    $money = fn ($v) => '₱'.number_format((float) $v, 2);
    $today = now('Asia/Manila');
    $validUntil = $today->copy()->addWeek();
    $number = 'JFL-Q-'.$today->format('Ymd').'-'.str_replace('-', '', $q->reference());
    $client = trim((string) $member->name) !== '' ? trim((string) $member->name) : 'Valued Client';
    $hasBank = ($pay['quote_bank_name'] ?? '') !== '' || ($pay['quote_bank_account_number'] ?? '') !== '';
    $hasGcash = ($pay['quote_gcash_number'] ?? '') !== '';
    $unitShort = fn (string $u) => ['piece' => 'pc', 'pieces' => 'pcs', 'metre' => 'm', 'metres' => 'm'][$u] ?? $u;

    // Rows of the items table: one numbered section per category, its items, then the section subtotal.
    $rows = [];
    $sec = 0;
    $groups = collect($sum['lines'])->groupBy('category', true);
    foreach ($groups as $category => $lines) {
        $rows[] = ['t' => 'sec', 'no' => ++$sec, 'name' => $category, 'h' => 21];
        $subtotal = 0; $priced = 0;
        foreach ($lines as $l) {
            $desc = $l['name'].' '.Quotations::brandModel($l);
            $rows[] = ['t' => 'it', 'l' => $l, 'h' => 17 + (max(1, (int) ceil(mb_strlen($desc) / 70)) - 1) * 13];
            if ($l['total'] !== null) { $subtotal += $l['total']; $priced++; }
        }
        $rows[] = ['t' => 'sub', 'name' => $category, 'amount' => $priced ? $subtotal : null, 'h' => 18];
    }
    $rows[] = ['t' => 'tot', 'h' => 24];

    // Pages: the table flows over as many pages as it needs; the notes, payment box and footer follow the
    // table on the last page (a new page when they do not fit under it). Heights are in page pixels.
    $notesText = trim((string) $q->notes);
    $tail = 372 + ($sum['unpriced'] ? 16 : 0) + ($notesText !== '' ? 16 + 12 * (int) ceil(mb_strlen($notesText) / 120) : 0);
    $pages = [[]]; $y = 168;
    foreach ($rows as $r) {
        if ($y + $r['h'] > 972 && $pages[count($pages) - 1]) { $pages[] = []; $y = 131; }
        $pages[count($pages) - 1][] = $r; $y += $r['h'];
    }
    $tailOwnPage = $y + $tail > 900;
    if ($tailOwnPage) { $pages[] = []; }
    $last = count($pages) - 1;
@endphp
<!DOCTYPE html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $client }} - {{ $q->title }} - Quotation</title>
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
        .bar a.send { background: #fff; color: #1f2a3c; border-color: #fff; }
        .bar span { color: #cbd5e1; font-size: 13px; }
        .bar button:hover, .bar a:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0, 0, 0, .28); }
        .bar button:active, .bar a:active { transform: none; box-shadow: none; }
        .bar #dl:hover { background: #ffc23d; }
        .bar a:hover { background: rgba(255, 255, 255, .12); border-color: #fff; }
        .bar a.send:hover { background: #fff4d6; }
        .bar button:disabled { cursor: wait; transform: none; box-shadow: none; opacity: .75; }
        @media (prefers-reduced-motion: reduce) { .bar button:hover, .bar a:hover { transform: none; } }
        @media (max-width: 560px) { .bar { gap: 8px; } .bar button, .bar a { padding: 0 14px; font-size: 14px; } .bar span { width: 100%; text-align: center; } }
        .wrap { padding: 20px 0 40px; }
        /* The page keeps its A4-like proportions; on narrow screens it is zoomed down to fit (see the script). */
        .page { zoom: var(--z); width: 720px; height: 1040px; position: relative; overflow: hidden; padding: 24px 48px 0; margin: 0 auto 20px; background: #fff; box-shadow: 0 4px 18px rgba(0, 0, 0, .15); }
        .logo { height: 48px; display: block; }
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
        .note { color: #666; font-size: 8.5px; }
        .tbq { color: #92400e; font-style: italic; }
        .basis { margin-top: 6px; font-size: 9.5px; color: #1f2a3c; font-weight: 700; }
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
        @media print {
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .bar { display: none !important; }
            .wrap { padding: 0; }
            .page { zoom: 1; margin: 0; box-shadow: none; break-after: page; }
            .page:last-child { break-after: auto; }
        }
    </style>
</head>
<body>
<div class="bar">
    <button type="button" id="dl">Download PDF</button>
    <a href="/account/quotation/{{ $q->id }}">Back to your quotation</a>
    @unless ($q->sent_at && ! $q->edited_after_send)
        <a class="send" href="/account/quotation/{{ $q->id }}#send">Send to JFL Solar</a>
    @endunless
    <span id="dlnote">Saves the quotation as a PDF file.</span>
</div>
<div class="wrap">
@foreach ($pages as $p => $pageRows)
    <div class="page">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="{{ $p === 0 ? 'JFL Solar & Renewables Corp.' : '' }}">
        <hr>
        @if ($p === 0)
            <div class="subj"><div>Subject : Quotation – {{ $q->title }}</div><div style="white-space:nowrap">Date: {{ $today->format('m/d/Y') }}</div></div>
            <div class="meta">
                <div><b>To:</b> {{ $client }}@if ($q->location) ({{ $q->location }})@endif<br><b>Reference:</b> {{ $q->title }} ({{ $q->reference() }})</div>
                <div><b>Quotation No.:</b> {{ $number }}<br><b>Valid until:</b> {{ $validUntil->format('m/d/Y') }} (1 week from the date of issuance)</div>
            </div>
        @else
            <div class="subj"><div>Quotation No. {{ $number }} · {{ $q->title }} (page {{ $p + 1 }})</div></div>
        @endif

        @if ($pageRows)
            <table data-quotation-items>
                <tr><th style="width:30px">No.</th><th>Components Description</th><th class="c" style="width:44px">Qty</th><th class="c" style="width:40px">Unit</th><th class="r" style="width:84px">Unit Price</th><th class="r" style="width:92px">Amount</th></tr>
                @foreach ($pageRows as $r)
                    @if ($r['t'] === 'sec')
                        <tr class="sec"><td>{{ $r['no'] }}</td><td colspan="5">{{ $r['name'] }}</td></tr>
                    @elseif ($r['t'] === 'it')
                        @php $l = $r['l']; $bm = Quotations::brandModel($l); @endphp
                        <tr class="it">
                            <td></td>
                            <td><b>{{ $l['name'] }}</b>@if ($bm !== '') <span class="note">· {{ $bm }}</span>@endif @if ($l['unavailable'])<span class="note tbq">· currently not available</span>@endif</td>
                            <td class="c">{{ $l['qty'] }}</td>
                            <td class="c">{{ $unitShort((string) $l['unit']) }}</td>
                            <td class="r">@if ($l['price'] !== null){{ $money($l['price']) }}@else<span class="tbq">To be quoted</span>@endif</td>
                            <td class="r">{{ $l['total'] !== null ? $money($l['total']) : '—' }}</td>
                        </tr>
                    @elseif ($r['t'] === 'sub')
                        <tr class="sub"><td></td><td colspan="4" class="r">Subtotal – {{ $r['name'] }}:</td><td class="r">{{ $r['amount'] !== null ? $money($r['amount']) : '—' }}</td></tr>
                    @else
                        <tr class="tot"><td colspan="5" class="r">TOTAL AMOUNT (pickup price, VAT exclusive):</td><td class="r">{{ $money($sum['total']) }}</td></tr>
                    @endif
                @endforeach
            </table>
        @endif

        @if ($p === $last)
            @if ($sum['unpriced'])<p class="basis" style="color:#92400e">+ {{ $sum['unpriced'] }} {{ $sum['unpriced'] === 1 ? 'item' : 'items' }} to be quoted by JFL Solar (not included in the total).</p>@endif
            <p class="basis">All prices are pickup prices and VAT exclusive. Please confirm the availability of the items with our JFL Solar Sales Staff at 0969 471 2098.</p>
            @if ($notesText !== '')<p class="basis" style="font-weight:400;color:#444;white-space:pre-line"><b>Client notes:</b> {{ $notesText }}</p>@endif
            <div class="cols">
                <div>
                    <h4>1. Not Included</h4>
                    <ul><li>Delivery or shipping</li><li>Installation, testing and commissioning</li><li>Items not listed in this quotation</li><li>VAT (all prices are VAT exclusive)</li></ul>
                </div>
                <div>
                    <h4>2. Warranty Details</h4>
                    <ul><li>Manufacturer's warranty of each item applies (see the product pages on www.jflsolar.ph).</li><li>FREE technical support on settings and troubleshooting.</li></ul>
                </div>
                <div>
                    <h4>3. Availability and Pickup</h4>
                    All items are subject to stock availability. Pickup at our Dasmariñas, Cavite warehouse once paid and prepared; we will contact you when the items are ready.
                </div>
                <div>
                    <h4>4. Validity</h4>
                    This quotation is valid for 1 week from the date of issuance, until {{ $validUntil->format('F j, Y') }}. Prices are JFL Solar's website prices on the date of issuance.
                </div>
            </div>
            <div class="pay"><h4>5. Mode of Payment</h4>
                <div style="display:grid;grid-template-columns:1fr 1.25fr;column-gap:20px"><div>• Bank transfer or deposit{{ $hasBank ? ' (see Bank Details below)' : '' }}</div><div>• Cash or check (payable to JFL Solar &amp; Renewables Corporation)</div><div>• GCash{{ $hasGcash ? ' (see GCash Details below)' : '' }}</div><div>• Credit/debit card (additional charges apply)</div></div>
                <span style="display:block;margin-top:3px">Full payment before release/delivery. No cash on delivery (COD). Please send a photo of the deposit slip or transfer confirmation to our Sales team at 0969 471 2098.</span>
            </div>
            <div class="sup">“We offer free comprehensive and unparalleled technical support, from installation, commissioning, and to troubleshooting, for all clients who purchase their supplies from us.”<b>Sagot ka namin!</b></div>
            <div class="foot">
                @if ($hasBank)<div style="text-align:left"><h4>Bank Details:</h4>@if ($pay['quote_bank_name'])Bank: {{ $pay['quote_bank_name'] }}<br>@endif @if ($pay['quote_bank_account_name'])Account Name: {{ $pay['quote_bank_account_name'] }}<br>@endif @if ($pay['quote_bank_account_number'])Account No: {{ $pay['quote_bank_account_number'] }}@endif</div>@endif
                @if ($hasGcash)<div style="text-align:left"><h4>GCash Details:</h4>@if ($pay['quote_gcash_number'])GCash No: {{ $pay['quote_gcash_number'] }}<br>@endif @if ($pay['quote_gcash_name'])Account Name: {{ $pay['quote_gcash_name'] }}@endif</div>@endif
                <div><h4>Contact Details:</h4>Sales:<br>0969 471 2098</div>
            </div>
            <div class="repro">This document should not be reproduced without the company's consent.</div>
            <div class="band">Unit-12 Garnet Building, Metro Gate Estate, Sampaloc 2, Dasmariñas, Cavite<br>www.jflsolar.ph</div>
        @else
            <div class="cont">Continued on page {{ $p + 2 }}</div>
        @endif
    </div>
@endforeach
</div>
<script>
    // Fit the 720px-wide page to narrow screens (phones): zoom it down, never up.
    function fit() { var z = Math.min(1, (document.documentElement.clientWidth - 16) / 720); document.documentElement.style.setProperty('--z', z.toFixed(4)); }
    fit(); window.addEventListener('resize', fit);
    // Download PDF: each page is captured as a picture (html2canvas, served from this site) and written into a
    // PDF named "Client's Name - Quotation Title - Quotation.pdf". If that fails, the print window opens.
    var FILE = @json(preg_replace('/[\\\\\/:*?"<>|]+/', ' ', $client.' - '.$q->title.' - Quotation').'.pdf');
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
    document.getElementById('dl').addEventListener('click', function () {
        var btn = this, note = document.getElementById('dlnote'), old = btn.textContent;
        btn.disabled = true; btn.textContent = 'Preparing PDF…';
        document.documentElement.style.setProperty('--z', '1');   // capture at full size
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
            a.href = URL.createObjectURL(blob); a.download = FILE; document.body.appendChild(a); a.click();
            setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 4000);
            if (note) note.textContent = 'Saved: ' + a.download;
        }).catch(function () { window.print(); }).then(function () { fit(); btn.disabled = false; btn.textContent = old; });
    });
</script>
</body>
</html>
