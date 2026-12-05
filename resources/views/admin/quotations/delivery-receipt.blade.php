{{-- Admin → Quotations: the Delivery Receipt (DR) for a quotation, in JFL Solar's standard template: the items and
     quantities without prices, an acknowledgment and signature lines. DR No. = the quotation number with DR for Q.
     Needs: $q, $sum, $date. --}}
@php
    $qtyf = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ','), '0'), '.');
    $client = $q->client_name ?: 'Client';
    $drNo = preg_replace('/^JFL-Q-/', 'JFL-DR-', (string) $q->number);
    $fileName = preg_replace('/[\\\\\/:*?"<>|]+/', ' ', $client.' - '.$q->title.' - Delivery Receipt').'.pdf';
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
        .bar button, .bar a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 18px; border-radius: 8px; font: 700 15px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .bar button { background: #f5a800; color: #1f2a3c; border: 0; }
        .bar a { color: #fff; border: 1px solid rgba(255, 255, 255, .5); }
        .bar form { display: inline-flex; align-items: center; gap: 6px; }
        .bar label { color: #cbd5e1; font-size: 13px; }
        .bar input { min-height: 40px; border-radius: 6px; border: 0; padding: 0 8px; font: 14px Arial, sans-serif; }
        .bar span { color: #cbd5e1; font-size: 13px; }
        @media (max-width: 560px) { .bar span { width: 100%; text-align: center; } }
        .wrap { padding: 20px 0 40px; }
        .page { zoom: var(--z); width: 720px; height: 1040px; position: relative; overflow: hidden; padding: 24px 48px 0; margin: 0 auto 20px; background: #fff; box-shadow: 0 4px 18px rgba(0, 0, 0, .15); }
        #src { position: absolute; left: -10000px; top: 0; width: 720px; }
        .logo { height: 48px; display: block; }
        hr { border: 0; border-top: 1px solid #bbb; margin: 6px 0 8px; }
        .title { text-align: center; font-size: 17px; font-weight: 700; letter-spacing: .08em; margin: 2px 0 10px; }
        .meta { display: grid; grid-template-columns: 1.15fr 1fr; gap: 0 32px; font-size: 10.5px; line-height: 1.55; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #c9d9f0; font-weight: 700; padding: 5px 6px; text-align: left; }
        th.c, td.c { text-align: center; }
        td { padding: 3px 6px; height: 19px; line-height: 12px; }
        tr.it td { background: #f3f5f8; border-bottom: 2px solid #fff; }
        tr.sec td { font-weight: 700; padding-top: 6px; height: 21px; }
        tr.tot td { background: #c9d9f0; font-weight: 700; font-size: 11px; padding: 6px; }
        .note { color: #666; font-size: 8.5px; }
        .ack { margin: 14px 0 0; font-size: 10.5px; line-height: 1.5; }
        .remarks { margin: 8px 0 0; font-size: 10px; }
        .remarks .ln { border-bottom: 1px solid #888; height: 18px; }
        .sig { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0 22px; margin-top: 34px; font-size: 9.5px; text-align: center; }
        .sig .ln { border-top: 1px solid #333; padding-top: 4px; margin-top: 34px; font-weight: 700; }
        .sig small { display: block; font-weight: 400; color: #555; margin-top: 2px; }
        .cont { position: absolute; right: 48px; bottom: 24px; color: #777; font-size: 9px; }
        .foot { position: absolute; left: 48px; right: 48px; bottom: 62px; display: flex; justify-content: flex-end; font-size: 9.5px; line-height: 1.55; text-align: right; }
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
    <form method="get" action="/admin/quotations/{{ $q->id }}/delivery-receipt">
        <label for="dr-date">DR date</label>
        <input id="dr-date" type="date" name="date" value="{{ $date->format('Y-m-d') }}" onchange="this.form.submit()">
    </form>
    <a href="/admin/quotations/{{ $q->id }}">Edit quotation</a>
    <a href="/admin/quotations/{{ $q->id }}/print">Client quotation</a>
    <span id="dlnote">Saves “{{ $fileName }}”.</span>
</div>
<div class="wrap" id="pages"></div>

<div id="src" aria-hidden="true">
    <div data-part="head1">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="JFL Solar &amp; Renewables Corp.">
        <hr>
        <div class="title">DELIVERY RECEIPT</div>
        <div class="meta">
            <div>
                <b>Delivered to:</b> {{ $q->client_name ?: '' }}
                <br><b>Contact:</b> {{ $q->client_contact ?: '' }}
                <br><b>Address:</b> {{ $q->client_location ?: '' }}
            </div>
            <div><b>DR No.:</b> {{ $drNo }}<br><b>Date:</b> {{ $date->format('m/d/Y') }}<br><b>Reference:</b> Quotation No. {{ $q->number }}</div>
        </div>
    </div>
    <div data-part="head2">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="">
        <hr>
        <div class="meta"><div><b>Delivery Receipt</b> {{ $drNo }} · {{ $q->client_name }} (page <span data-pno></span>)</div></div>
    </div>
    <table data-part="table">
        <thead><tr><th style="width:30px">No.</th><th>Description</th><th class="c" style="width:50px">Qty</th><th class="c" style="width:46px">Unit</th><th style="width:130px">Remarks</th></tr></thead>
        <tbody>
            @php $count = 0; @endphp
            @foreach ($sum['sections'] as $n => $s)
                <tr class="sec"><td>{{ $n + 1 }}</td><td colspan="4">{{ $s['title'] }}</td></tr>
                @foreach ($s['lines'] as $l)
                    @php $count++; @endphp
                    <tr class="it"><td></td><td><b>{{ $l['desc'] }}</b></td><td class="c">{{ $qtyf($l['qty']) }}</td><td class="c">{{ $l['unit'] }}</td><td></td></tr>
                @endforeach
            @endforeach
            <tr class="tot"><td colspan="5">Total: {{ $count }} {{ $count === 1 ? 'item' : 'items' }}</td></tr>
        </tbody>
    </table>
    <div data-part="tail">
        <p class="ack">Received the above items in good order and condition.</p>
        <div class="remarks"><b>Remarks:</b><div class="ln"></div><div class="ln"></div></div>
        <div class="sig">
            <div><div class="ln">Prepared by<small>JFL Solar &amp; Renewables Corp.</small></div></div>
            <div><div class="ln">Released by<small>JFL Solar &amp; Renewables Corp.</small></div></div>
            <div><div class="ln">Delivered by<small>Driver / courier</small></div></div>
            <div><div class="ln">Received by<small>Signature over printed name and date</small></div></div>
        </div>
    </div>
    <div data-part="foot">
        <div class="foot"><div><h4>Contact Details:</h4>Sales:<br>0969 471 2098</div></div>
        <div class="repro">This document should not be reproduced without the company's consent.</div>
        <div class="band">Unit-12 Garnet Building, Metro Gate Estate, Sampaloc 2, Dasmariñas, Cavite<br>www.jflsolar.ph</div>
    </div>
</div>
<script src="/js/jfl-quote-pdf.js"></script>
<script>
(function () {
    var src = document.getElementById('src'), wrap = document.getElementById('pages');
    var part = function (n) { return src.querySelector('[data-part="' + n + '"]'); };
    var LIMIT = 995, pages = [];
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
                if (prev && prev.className === 'sec') move.unshift(prev);
                move.forEach(function (m) { m.remove(); });
                page = newPage(); body = newTable(page);
                move.forEach(function (m) { body.appendChild(m); });
            }
        });
        var tail = part('tail').cloneNode(true), foot = part('foot').cloneNode(true);
        page.appendChild(tail); page.appendChild(foot);
        var footTop = foot.querySelector('.foot').getBoundingClientRect().top - page.getBoundingClientRect().top;
        if (bottom(tail, page) > footTop - 10) { tail.remove(); foot.remove(); page = newPage(); page.appendChild(tail); page.appendChild(foot); }
        pages.forEach(function (p, i) { if (i < pages.length - 1) { var c = document.createElement('div'); c.className = 'cont'; c.textContent = 'Continued on page ' + (i + 2); p.appendChild(c); } });
        fit();
    }
    function fit() { var z = Math.min(1, (document.documentElement.clientWidth - 16) / 720); document.documentElement.style.setProperty('--z', z.toFixed(4)); }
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
