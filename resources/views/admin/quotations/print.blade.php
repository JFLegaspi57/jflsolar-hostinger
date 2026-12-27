{{-- Admin → Quotations: the quotation in JFL Solar's standard template. ?copy=office = the internal Office Copy
     (inventory Unit Price vs selling price, and what is left for labor, overhead and profit).
     The page is laid out in the browser: the table flows over as many pages as it needs and the footer
     (Bank/GCash/Contact details, address band) is on the last page only. Needs: $q, $sum, $office, $pay, $notes. --}}
@php
    $money = fn ($v) => '₱'.number_format((float) $v, 2);
    $qtyf = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ','), '0'), '.');
    $lines = fn ($t) => array_values(array_filter(array_map('trim', explode("\n", (string) $t))));
    $validUntil = $q->quote_date->copy()->addWeek();
    $client = $q->client_name ?: 'Client';
    $dr = $dr ?? null;   // Delivery Receipt: the DR date (Carbon); same template, no validity or payment notes
    $paid = $dr ? trim((string) ($notes['paid'] ?? '')) : '';   // DR of a fully paid order
    $drNo = $dr ? preg_replace('/^JFL-Q-/', 'JFL-DR-', (string) $q->number) : null;
    $fileName = preg_replace('/[\\\\\/:*?"<>|]+/', ' ', $client.' - '.$q->title.' - '.($dr ? 'Delivery Receipt' : ($office ? 'Office Copy' : 'Quotation'))).'.pdf';
    $lump = $sum['lump'] && ! $office;
    $vatWord = $q->add_vat ? 'VAT inclusive' : 'VAT exclusive';
    $priceLabel = ['supply' => 'pickup price, ', 'installed' => 'supply, installation & commissioning, '][$q->kind] ?? '';
    $cols = $office ? 8 : ($lump ? 4 : 6);
    $hasBank = ($pay['quote_bank_name'] ?? '') !== '' || ($pay['quote_bank_account_number'] ?? '') !== '';
    $hasGcash = ($pay['quote_gcash_number'] ?? '') !== '';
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
        .tbq { color: #c00000; font-weight: 700; }
        tr.it.tbd td, tr.it.tbd td .note { color: #c00000; }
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
        .paidrow td { background: #e7f6ec; color: #067647; font-weight: 700; font-size: 11px; }
        .pay.paid { border-color: #9fd8b3; background: #eefaf2; }
        .paidtag { display: inline-block; margin-left: 6px; padding: 1px 7px; border: 1.5px solid #067647; color: #067647; border-radius: 3px; font-size: 10px; letter-spacing: .5px; }
        .ack { margin: 12px 0 0; font-size: 10.5px; line-height: 1.5; }
        .drsig { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0 22px; margin-top: 30px; font-size: 9.5px; text-align: center; }
        .drsig div { border-top: 1px solid #333; padding-top: 4px; margin-top: 34px; font-weight: 700; }
        .drsig small { display: block; font-weight: 400; color: #555; margin-top: 2px; }
        .bar form { display: inline-flex; align-items: center; gap: 6px; } .bar label { color: #cbd5e1; font-size: 13px; } .bar input { min-height: 40px; border-radius: 6px; border: 0; padding: 0 8px; font: 14px Arial, sans-serif; }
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
    @if ($dr)
        <form method="get" action="/admin/quotations/{{ $q->id }}/delivery-receipt"><label for="dr-date">DR date</label><input id="dr-date" type="date" name="date" value="{{ $dr->format('Y-m-d') }}" onchange="this.form.submit()"></form>
        <a href="/admin/quotations/{{ $q->id }}">Edit quotation</a>
        <a href="/admin/quotations/{{ $q->id }}/print">Client quotation</a>
    @elseif (! empty($standalone))
        <a href="{{ $standalone }}">Back to the package</a>
        @if (! empty($materialsUrl))
            <a href="{{ $materialsUrl }}{{ $office ? '' : '?copy=office' }}">{{ $office ? 'Client quotation' : 'Office Copy' }}</a>
            <a href="{{ $editable }}">Save as a numbered quotation</a>
        @endif
    @else
        <a href="/admin/quotations/{{ $q->id }}">Edit quotation</a>
        <a href="/admin/quotations/{{ $q->id }}/print{{ $office ? '' : '?copy=office' }}">{{ $office ? 'Client quotation' : 'Office Copy' }}</a>
    @endif
    <span id="dlnote">Saves “{{ $fileName }}”.</span>
</div>
<div class="wrap" id="pages"></div>

{{-- The parts of the quotation; the script below lays them out on pages. --}}
<div id="src" aria-hidden="true">
    <div data-part="head1">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="JFL Solar &amp; Renewables Corp.">
        @if ($office)<div class="officetag">OFFICE COPY<small>Internal: not for the client</small></div>@endif
        <hr>
        <div class="subj"><div>Subject : {{ $dr ? 'Delivery Receipt' : 'Quotation' }} – {{ $q->title }}</div><div style="white-space:nowrap">Date: <span data-q-mdy>{{ ($dr ?: $q->quote_date)->format('m/d/Y') }}</span></div></div>
        <div class="meta">
            <div>
                <b>To:</b> <span data-q-client>{{ $q->client_name ?: 'Valued Client' }}</span>
                @if ($q->client_contact)<br><b>Contact:</b> {{ $q->client_contact }}@endif
                @if ($q->client_location)<br><b>Location:</b> {{ $q->client_location }}@endif
                @if ($q->reference)<br><b>Reference:</b> {{ $q->reference }}@endif
            </div>
            @if ($dr)
                <div><b>DR No.:</b> {{ $drNo }}<br><b>Quotation No.:</b> {{ $q->number }}</div>
            @else
                <div><b>Quotation No.:</b> {{ $q->number }}<br><b>Valid until:</b> <span data-q-valid-mdy>{{ $validUntil->format('m/d/Y') }}</span> (1 week from the date of issuance)</div>
            @endif
        </div>
    </div>
    <div data-part="head2">
        <img class="logo" src="/brand/jfl-renewables-logo-682.png" alt="">
        @if ($office)<div class="officetag">OFFICE COPY<small>Internal: not for the client</small></div>@endif
        <hr>
        <div class="subj"><div>{{ $dr ? 'Delivery Receipt No. '.$drNo : 'Quotation No. '.$q->number }} · {{ $q->title }} (page <span data-pno></span>)</div></div>
    </div>
    <table data-part="table">
        <thead>
            @if ($office)
                <tr><th style="width:26px">No.</th><th>Components Description</th><th class="c" style="width:36px">Qty</th><th class="c" style="width:34px">Unit</th><th class="r" style="width:68px">Unit Cost</th><th class="r" style="width:76px">Cost Amount</th><th class="r" style="width:68px">Selling Price</th><th class="r" style="width:78px">Selling Amount</th></tr>
            @elseif ($lump)
                <tr><th style="width:30px">No.</th><th>Components Description</th><th class="c" style="width:52px">Qty</th><th class="c" style="width:52px">Unit</th></tr>
            @else
                <tr><th style="width:30px">No.</th><th>Components Description</th><th class="c" style="width:44px">Qty</th><th class="c" style="width:40px">Unit</th><th class="r" style="width:84px">Unit Price</th><th class="r" style="width:92px">Amount</th></tr>
            @endif
        </thead>
        <tbody>
            @foreach ($sum['sections'] as $n => $s)
                <tr class="sec"><td>{{ $n + 1 }}</td><td colspan="{{ $cols - 1 }}">{{ $s['title'] }}</td></tr>
                @foreach ($s['lines'] as $l)
                    @php $free = ! empty($l['free']); $tbd = ! $free && $l['price'] === null; @endphp
                    <tr class="it{{ $tbd ? ' tbd' : '' }}">
                        <td></td>
                        <td><b>{{ $l['desc'] }}</b>@if ($l['note'] !== '') <span class="note">· {{ $l['note'] }}</span>@endif @if ($free && $lump)<span class="free">· FREE</span>@endif</td>
                        <td class="c">{{ $qtyf($l['qty']) }}</td>
                        <td class="c">{{ $l['unit'] }}</td>
                        @if ($office)
                            <td class="r">{{ $l['cost'] !== null ? $money($l['cost']) : '—' }}</td>
                            <td class="r">{{ $l['cost_amount'] !== null ? $money($l['cost_amount']) : '—' }}</td>
                            <td class="r">@if ($free)<span class="free">FREE</span>@else{{ $l['price'] !== null ? $money($l['price']) : '—' }}@endif</td>
                            <td class="r">@if ($free)<span class="free">FREE</span>@else{{ $l['amount'] !== null ? $money($l['amount']) : '—' }}@endif</td>
                        @elseif (! $lump)
                            <td class="r">@if ($free)<span class="free">FREE</span>@elseif ($l['price'] !== null){{ $money($l['price']) }}@else<span class="tbq">TBD</span>@endif</td>
                            <td class="r">@if ($free)<span class="free">FREE</span>@elseif ($tbd)<span class="tbq">TBD</span>@else{{ $l['amount'] !== null ? $money($l['amount']) : '—' }}@endif</td>
                        @endif
                    </tr>
                @endforeach
                @if ($office)
                    <tr class="sub"><td></td><td colspan="4" class="r">Subtotal – {{ $s['title'] }}:</td><td class="r">{{ $money($s['cost_subtotal']) }}</td><td></td><td class="r">{{ $money($s['subtotal']) }}</td></tr>
                @elseif (! $lump)
                    <tr class="sub"><td></td><td colspan="4" class="r">Subtotal – {{ $s['title'] }}:</td><td class="r">{{ $money($s['subtotal']) }}</td></tr>
                @endif
            @endforeach
            @if ($office)
                <tr class="pre"><td colspan="7" class="r">Total cost (inventory Unit Price){{ $sum['uncosted'] ? ', '.$sum['uncosted'].' item(s) without cost' : '' }}:</td><td class="r">{{ $money($sum['cost']) }}</td></tr>
                <tr class="pre"><td colspan="7" class="r">{{ $sum['lump'] ? 'Package price' : 'Selling price' }} (VAT exclusive):</td><td class="r">{{ $money($sum['subtotal']) }}</td></tr>
                @if ($sum['discount'])<tr class="disc"><td colspan="7" class="r">Less special discount:</td><td class="r">−{{ $money($sum['discount']) }}</td></tr>@endif
                <tr class="tot"><td colspan="7" class="r">NET SELLING PRICE (VAT exclusive):</td><td class="r">{{ $money($sum['net']) }}</td></tr>
                <tr class="mar"><td colspan="7" class="r">{{ $q->kind === 'supply' ? 'Materials profit' : 'Left for labor, overhead & profit' }}{{ $sum['net'] > 0 ? ' ('.number_format($sum['margin'] / $sum['net'] * 100, 1).'% of the net selling price)' : '' }}:</td><td class="r">{{ $money($sum['margin']) }}</td></tr>
            @else
                @php $c = $cols - 1; $mainLabel = ($lump ? 'PACKAGE PRICE' : 'TOTAL AMOUNT').' ('.$priceLabel.'VAT exclusive)'; @endphp
                @if ($sum['discount'] || $sum['vat'])
                    <tr class="pre"><td colspan="{{ $c }}" class="r">{{ $lump ? 'Package price' : 'Total amount' }} (VAT exclusive):</td><td class="r {{ $sum['discount'] ? 'strike' : '' }}">{{ $money($sum['subtotal']) }}</td></tr>
                    @if ($sum['discount'])<tr class="disc"><td colspan="{{ $c }}" class="r">Less special discount:</td><td class="r">−{{ $money($sum['discount']) }}</td></tr>@endif
                    @if ($sum['vat'])<tr class="pre"><td colspan="{{ $c }}" class="r">Add 12% VAT:</td><td class="r">{{ $money($sum['vat']) }}</td></tr>@endif
                    <tr class="tot"><td colspan="{{ $c }}" class="r">{{ $sum['discount'] && ! $sum['vat'] ? 'TOTAL AFTER DISCOUNT ('.$priceLabel.'VAT exclusive)' : 'TOTAL AMOUNT ('.$priceLabel.$vatWord.')' }}:</td><td class="r">{{ $money($sum['total']) }}</td></tr>
                @else
                    <tr class="tot"><td colspan="{{ $c }}" class="r">{{ $mainLabel }}:</td><td class="r">{{ $money($sum['total']) }}</td></tr>
                @endif
                @if (! $sum['vat'] && $sum['total'] > 0)<tr class="pre"><td colspan="{{ $c }}" class="r">VAT inclusive price (with 12% VAT):</td><td class="r">{{ $money(round($sum['total'] * 1.12, 2)) }}</td></tr>@endif
                @if ($paid !== '')<tr class="paidrow"><td colspan="{{ $c }}" class="r">PAID IN FULL · BALANCE DUE:</td><td class="r">{{ $money(0) }}</td></tr>@endif

            @endif
        </tbody>
    </table>
    @if ($forecast && ! $dr)
    @php $kwh = fn ($v) => number_format($v, 0); $peso = fn ($v) => '₱'.number_format($v, 0); @endphp
    <div data-part="fc">
        <div class="fc">
            <h4>Production Forecast &amp; Financial Analysis</h4>
            <div class="kv">
                <div>System size<b>{{ rtrim(rtrim(number_format($forecast['kwp'], 2), '0'), '.') }} kWp{{ $forecast['panels'] ? ' ('.$forecast['panels'].' panels)' : '' }}</b></div>
                <div>Estimated production, year 1<b>{{ $kwh($forecast['y1']) }} kWh/year</b></div>
                <div>Average per month / per day<b>{{ $kwh($forecast['month']) }} kWh · {{ number_format($forecast['day'], 1) }} kWh</b></div>
                <div>Estimated savings, year 1<b>{{ $peso($forecast['save1']) }}/year ({{ $peso($forecast['save1'] / 12) }}/month)</b></div>
                <div>Payback period<b>{{ $forecast['payback'] !== null ? number_format($forecast['payback'], 1).' years' : 'beyond '.$forecast['years'].' years' }}</b></div>
                <div>{{ $forecast['years'] }}-year savings<b>{{ $peso($forecast['cum_save']) }}</b></div>
                <div>Net gain after the investment<b>{{ $peso($forecast['net']) }}{{ $forecast['roi'] !== null ? ' (ROI '.number_format($forecast['roi'], 0).'%)' : '' }}</b></div>
                <div>CO₂ avoided<b>{{ number_format($forecast['co2_year'], 1) }} t/year · {{ number_format($forecast['co2_total'], 0) }} t in {{ $forecast['years'] }} years</b></div>
                <div>{{ $forecast['area'] ? 'Array area' : 'Electricity rate used' }}<b>{{ $forecast['area'] ? number_format($forecast['area'], 1).' m²' : '₱'.rtrim(rtrim(number_format($forecast['rate'], 4), '0'), '.').'/kWh' }}</b></div>
            </div>
            <table>
                <thead><tr><th>Year</th><th>Production (kWh)</th><th>Savings (₱)</th><th>Cumulative savings (₱)</th></tr></thead>
                <tbody>@foreach ($forecast['rows'] as $r)<tr><td>{{ $r['year'] }}</td><td>{{ $kwh($r['kwh']) }}</td><td>{{ number_format($r['save'], 0) }}</td><td>{{ number_format($r['cum'], 0) }}</td></tr>@endforeach</tbody>
            </table>
            <div class="basisnote">Estimates only. Basis: {{ number_format($forecast['yield'], 0) }} kWh per kWp per year (reference yield, Dasmariñas, Cavite; the yield at your site may differ); electricity rate ₱{{ rtrim(rtrim(number_format($forecast['rate'], 4), '0'), '.') }}/kWh ({{ $forecast['rate_note'] }}), kept constant (no future rate increases counted); panel output {{ rtrim(rtrim(number_format($forecast['deg1'], 2), '0'), '.') }}% lower after the 1st year, then {{ rtrim(rtrim(number_format($forecast['deg'], 2), '0'), '.') }}% per year; payback against the total amount of ₱{{ number_format($forecast['invest'], 2) }}{{ $forecast['vat'] ? ' (VAT inclusive)' : '' }}; CO₂ at {{ $forecast['ef'] }} t per MWh (DOE Luzon-Visayas grid emission factor). @if ($forecast['use'])Savings are counted only up to your electricity use of about {{ number_format($forecast['use'], 0) }} kWh a month; solar energy above that is extra capacity for future loads.@else Savings assume all the solar energy produced is used in the home, directly or from the batteries.@endif Actual results depend on the weather, shading, roof orientation and the household's electricity use.</div>
        </div>
    </div>
    @endif
    <div data-part="tail">
        @if (! $office && $sum['unpriced'])<p class="basis" style="color:#92400e">+ {{ $sum['unpriced'] }} {{ $sum['unpriced'] === 1 ? 'item' : 'items' }} to be quoted (not included in the total).</p>@endif
        @if (! $office)<p class="basis">{{ $q->add_vat ? 'The total includes 12% VAT.' : 'All prices are VAT exclusive.' }}@unless ($dr) Please confirm the availability of the items with our JFL Solar Sales Staff at 0969 471 2098.@endunless</p>@endif
        @if (trim((string) ($notes['remarks'] ?? '')) !== '')<p class="remarks"><b>Remarks:</b> {{ $notes['remarks'] }}</p>@endif
        <div class="cols">
            <div><h4>1. Not Included</h4><ul>@foreach ($lines($notes['not_included']) as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            <div><h4>2. Warranty Details</h4><ul>@foreach ($lines($notes['warranty']) as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            <div><h4>3. {{ $notes['availability_title'] }}</h4><span style="white-space:pre-line">{{ $notes['availability'] }}</span></div>
            @unless ($dr)<div><h4>4. Validity</h4>This quotation is valid for 1 week from the date of issuance, until <span data-q-valid-long>{{ $validUntil->format('F j, Y') }}</span>. Please confirm the availability with our JFL Solar Sales Staff at 0969 471 2098.</div>@endunless
        </div>
        @if ($paid !== '')
        <div class="pay paid"><h4>{{ $dr ? 4 : 5 }}. Payment <span class="paidtag">PAID IN FULL</span></h4>
            <span style="display:block">Paid in full: {{ $paid }}</span>
            <span style="display:block;margin-top:2px">Balance due: {{ $money(0) }}. Thank you for your payment.</span>
        </div>
        @else
        <div class="pay"><h4>{{ $dr ? 4 : 5 }}. Mode of Payment</h4>
            <div style="display:grid;grid-template-columns:1fr 1.25fr;column-gap:20px"><div>• Bank transfer or deposit{{ $hasBank ? ' (see Bank Details below)' : '' }}</div><div>• Cash or check (payable to JFL Solar &amp; Renewables Corporation)</div><div>• GCash{{ $hasGcash ? ' (see GCash Details below)' : '' }}</div><div>• Credit/debit card (additional charges apply)</div></div>
            <span style="display:block;margin-top:3px">{{ $notes['payment'] }} Please send a photo of the deposit slip or transfer confirmation to our Sales team at 0969 471 2098.</span>
        </div>
        @endif
        @if ($dr)
            <p class="ack">Received the above items in good order and condition.</p>
            <div class="drsig">
                <div>Prepared by<small>JFL Solar &amp; Renewables Corp.</small></div>
                <div>Released by<small>JFL Solar &amp; Renewables Corp.</small></div>
                <div>Delivered by<small>Driver / courier</small></div>
                <div>Received by<small>Signature over printed name and date</small></div>
            </div>
        @endif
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
    var FILE = @json($fileName);
    @if (! empty($standalone))
    // Package Office Copy / Materials Only Quotation (staff): the client's name and date entered on the package page (kept in this browser only).
    try {
        var c = JSON.parse(localStorage.getItem('jflQuoteClient') || '{}') || {};
        var set = function (sel, v) { src.querySelectorAll(sel).forEach(function (e) { e.textContent = v; }); };
        if (c.name) { set('[data-q-client]', c.name); FILE = FILE.replace(/^Client - /, c.name.replace(/[\\\/:*?"<>|]+/g, ' ') + ' - '); document.title = FILE.replace(/\.pdf$/, ''); var dn = document.getElementById('dlnote'); if (dn) dn.textContent = 'Saves “' + FILE + '”.'; }
        if (c.date && /^\d{4}-\d{2}-\d{2}$/.test(c.date)) {
            var d = new Date(c.date + 'T00:00:00Z'), v = new Date(d.getTime() + 7 * 86400000);
            var mdy = function (x) { return String(x.getUTCMonth() + 1).padStart(2, '0') + '/' + String(x.getUTCDate()).padStart(2, '0') + '/' + x.getUTCFullYear(); };
            set('[data-q-mdy]', mdy(d)); set('[data-q-valid-mdy]', mdy(v));
            set('[data-q-valid-long]', v.toLocaleDateString('en-US', { timeZone: 'UTC', month: 'long', day: 'numeric', year: 'numeric' }));
        }
    } catch (e) {}
    @endif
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
    function fit() { var z = Math.min(1, (document.documentElement.clientWidth - 16) / 720); document.documentElement.style.setProperty('--z', z.toFixed(4)); }
    window.addEventListener('resize', fit);
    var imgs = [].slice.call(src.querySelectorAll('img'));
    Promise.all(imgs.map(function (i) { return i.complete ? 0 : new Promise(function (ok) { i.onload = i.onerror = ok; }); })).then(layout);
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
