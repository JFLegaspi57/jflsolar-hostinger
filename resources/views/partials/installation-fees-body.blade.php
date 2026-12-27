{{-- Installation fees table, rule and notes (staff only): used on Admin → Installation fees and the staff page /installation-fees. Needs $rule, $rows, $asOf. --}}
@php
    $php = fn ($v) => '₱'.number_format((float) $v);
@endphp
<style>
    /* Fits the screen without sideways scrolling: a compact table on wide screens, one card per package on phones. */
    .if-wrap { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; overflow-x: auto; }
    .if-table { width: 100%; border-collapse: collapse; font-size: clamp(.78rem, .55rem + .45vw, .9rem); table-layout: auto; }
    .if-table th, .if-table td { padding: .55rem clamp(.3rem, .1rem + .4vw, .55rem); text-align: right; border-bottom: 1px solid var(--color-steel-200); vertical-align: middle; }
    .if-table td { white-space: nowrap; }
    .if-table th:first-child, .if-table td:first-child { text-align: left; }
    .if-table thead th { background: var(--color-steel-950); color: #fff; font-weight: 700; font-size: .8rem; line-height: 1.25; white-space: normal; }
    .if-table tbody th { font-weight: 600; }
    .if-table tbody tr { background: #fff; }
    .if-table tbody tr:nth-child(even) { background: var(--color-steel-50); }
    .if-table tbody tr:last-child > * { border-bottom: 0; }
    .if-fee { font-weight: 800; color: var(--color-steel-950); background: #fff4d6; }
    .if-profit { font-weight: 800; color: #166534; background: #ecfdf3; }
    .if-sub { display: block; font-size: .78rem; color: var(--color-steel-600); white-space: normal; }
    .if-cq { container: if-cq / inline-size; }
    @container if-cq (max-width: 1023.98px) {
        .if-wrap { border: 0; background: transparent; overflow: visible; }
        .if-table thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); }
        .if-table, .if-table tbody, .if-table tr, .if-table th, .if-table td { display: block; width: 100%; }
        .if-table tbody tr, .if-table tbody tr:nth-child(even) { background: #fff; border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); margin-bottom: .9rem; overflow: hidden; }
        .if-table tbody th { padding: .8rem 1rem; background: var(--color-steel-950); border: 0; }
        .if-table tbody th a { color: #fff; }
        .if-table td { display: flex; justify-content: space-between; gap: 1rem; padding: .55rem 1rem; white-space: normal; text-align: right; }
        .if-table td::before { content: attr(data-label); text-align: left; color: var(--color-steel-600); font-weight: 600; }
        .if-table tbody tr:last-child > * { border-bottom: 1px solid var(--color-steel-200); }
        .if-table tbody tr > :last-child { border-bottom: 0; }
    }
    .if-rule { display: grid; gap: .75rem; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr)); }
    .if-rule div { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; padding: 1rem; }
    .if-up-fee { font-size: 1.6rem; font-weight: 800; color: var(--color-steel-950); background: #fff4d6; padding: .1rem .5rem; border-radius: .4rem; }
    .if-rule b { display: block; font-size: 1.4rem; color: var(--color-steel-950); }
</style>

<div class="space-y-8">
    @php
        // Two groups, each with its own label: the Introductory Packages, then the Full Packages (smallest first).
        $feeGroups = collect($rows)->sortBy('kw')->groupBy(fn ($r) => str_ends_with($r['slug'], '-introductory') ? 'introductory' : 'full');
        $feeGroupMeta = [
            'introductory' => ['Introductory Package', 'Fewer solar panels and batteries to start with, at an entry-level price.', '#fff4d9', '#8a5300', '#e8a93a'],
            'full' => ['Full Package', 'The full solar array and battery storage.', '#1f2a3c', '#ffb800', '#1f2a3c'],
        ];
    @endphp
    <section aria-labelledby="if-table">
        <h2 id="if-table" class="text-xl font-bold text-steel-950">Fee per package</h2>
        <p class="mt-1 text-sm text-steel-600">Effective {{ \Illuminate\Support\Carbon::parse($asOf)->format('j M Y') }}.</p>
        @foreach ($feeGroupMeta as $gKey => [$gLabel, $gText, $gBg, $gFg, $gLine])
            @continue(! $feeGroups->has($gKey))
            <div style="margin-top: {{ $loop->first ? '1rem' : '2rem' }}" data-fee-group="{{ $gKey }}">
                <div class="flex flex-wrap items-center gap-y-2 pb-2" style="column-gap: .75rem; border-bottom: 3px solid {{ $gLine }}">
                    <h3 class="inline-flex items-center rounded-full px-4 text-base font-extrabold tracking-wide uppercase" style="min-height: 2.25rem; background: {{ $gBg }}; color: {{ $gFg }}; @if ($gKey === 'introductory') border: 2px solid #e8a93a; @endif">{{ $gLabel }}</h3>
                    <span class="text-sm text-steel-600">{{ $gText }}</span>
                </div>
                <div class="if-cq" style="margin-top: .75rem"><div class="if-wrap">
                    <table class="if-table">
                        <thead><tr>
                            <th scope="col">Package</th><th scope="col">Solar panels</th><th scope="col">Batteries<span class="if-sub" style="color:#cbd5e1">Dyness 16kWh</span></th><th scope="col">Batteries<span class="if-sub" style="color:#cbd5e1">ATE 16.5kWh</span></th>
                            <th scope="col">Installation fee</th><th scope="col">Fee per kWp</th><th scope="col">Materials<span class="if-sub" style="color:#cbd5e1">Unit Price</span></th><th scope="col">Materials<span class="if-sub" style="color:#cbd5e1">Selling Price</span></th><th scope="col">Materials profit</th><th scope="col">Package price</th>
                        </tr></thead>
                        <tbody>
                            @foreach ($feeGroups[$gKey] as $r)
                                <tr>
                                    <th scope="row"><a href="/packages/{{ $r['slug'] }}" class="font-semibold text-steel-950 underline">{{ $r['kw'] }}kW Hybrid PV System – {{ $gLabel }}</a>@if (! empty($r['note']))<span class="if-sub" style="font-weight:400">{{ $r['note'] }}</span>@endif</th>
                                    <td data-label="Solar panels">{{ $r['panels'] }} ({{ rtrim(rtrim(number_format($r['kwp'], 2), '0'), '.') }}kWp)</td>
                                    <td data-label="Batteries (Dyness 16kWh)">{{ $r['batteries'] }} ({{ $r['batteries'] * 16 }}kWh)</td><td data-label="Batteries (ATE 16.5kWh)">{{ $r['batteries'] }} ({{ rtrim(rtrim(number_format($r['batteries'] * 16.5, 1), '0'), '.') }}kWh)</td>
                                    <td class="if-fee" data-label="Installation fee">{{ $php($r['fee']) }}</td>
                                    <td data-label="Fee per kWp">{{ $php(round($r['per_kwp'], -2)) }}</td>
                                    <td data-label="Materials (Unit Price)">{{ $r['cost'] !== null ? $php($r['cost']) : '—' }}@if (($r['uncosted'] ?? 0) > 0 && $r['cost'] !== null)<span class="if-sub">{{ $r['uncosted'] }} {{ $r['uncosted'] === 1 ? 'part' : 'parts' }} without a Unit Price</span>@endif</td>
                                    <td data-label="Materials (Selling Price)">{{ $r['materials'] !== null ? $php($r['materials']) : '—' }}</td>
                                    <td class="if-profit" data-label="Materials profit">@if ($r['profit'] !== null){{ $php($r['profit']) }}<span class="if-sub">{{ $r['materials'] ? round($r['profit'] / $r['materials'] * 100) : 0 }}% of materials</span>@else — @endif</td>
                                    <td data-label="Package price" class="font-semibold">{{ $r['price'] !== null ? $php($r['price']) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div></div>
            </div>
        @endforeach
        <p class="mt-3 max-w-3xl text-sm text-steel-600">Package price = the website price of the complete package (supply, installation and commissioning, VAT exclusive). Materials (Selling Price) = package price minus the installation fee, the same as the Materials Only quotation. Materials (Unit Price) = every part of the package at its Unit Price; Materials profit = Selling Price minus Unit Price. On itemized quotations, the "Installation, testing and commissioning" line is the fee above.</p>
    </section>

    <section aria-labelledby="if-rule">
        <h2 id="if-rule" class="text-xl font-bold text-steel-950">How the fee is worked out</h2>
        <p class="mt-1 mb-3 text-sm text-steel-600">One rule for every system: a fee per watt of solar panels (kWp), in brackets like a tax table. Each rate applies only to the kWp inside its bracket, so a bigger system always costs more to install, at a lower rate per watt. Package price = materials + fee, rounded to the nearest ₱1,000.</p>
        @php $prev = 0; @endphp
        <div class="if-rule">
            @foreach ($rule['brackets'] as [$upTo, $perWatt])
                <div><b>₱{{ number_format($perWatt, 2) }} per watt</b><span class="font-semibold text-steel-900">@if ($upTo === null)Above {{ $prev }} kWp @elseif ($prev === 0)First {{ $upTo }} kWp @else{{ $prev }} to {{ $upTo }} kWp @endif</span><p class="mt-1 text-sm text-steel-600">₱{{ number_format($perWatt * 1000) }} per kWp @if ($upTo !== null)(up to {{ $php(($upTo - $prev) * 1000 * $perWatt) }} for this bracket)@else for the rest of the system @endif</p></div>
                @php $prev = $upTo ?? $prev; @endphp
            @endforeach
        </div>
        <p class="mt-3 text-sm text-steel-700">The fee covers site assessment, system design, roof work (railings, L-feet, clamps, string wiring, PV cable runs, rapid shutdown device), enclosures and AC wiring, ATS, battery set-up, testing and commissioning, app set-up and the handover briefing.</p>
        <p class="mt-2 text-sm text-steel-700">Example, 12kW (17.55kWp): 13 kWp × ₱19,000 + 4.55 kWp × ₱16,500 = ₱322,100. Custom 15kWp system: 13 × ₱19,000 + 2 × ₱16,500 = ₱280,000.</p>
    </section>

    <section aria-labelledby="if-upgrade" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 sm:p-6" style="border-left: 6px solid #ffb004">
        <h2 id="if-upgrade" class="text-xl font-bold text-steel-950">Battery upgrade</h2>
        <p class="mt-1 text-steel-700">Adding 1 or 2 batteries to a Solar PV System that is already installed: one fee for the job, not per battery.</p>
        <p class="mt-3"><span class="if-up-fee">{{ $php($batteryUpgrade ?? 25000) }}</span> <span class="font-semibold text-steel-900">installation fee for adding 1 or 2 batteries</span></p>
        <p class="mt-2 text-sm text-steel-600">Covers placing and mounting the batteries, the battery cables and lugs to the existing battery bus, inverter and BMS settings, and testing. The batteries themselves and any extra battery breaker are quoted separately; transportation outside Cavite and Metro Manila is to be quoted.</p>
    </section>

    <section aria-labelledby="if-not" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 sm:p-6">
        <h2 id="if-not" class="text-xl font-bold text-steel-950">Not included, and custom systems</h2>
        <ul class="mt-3 list-disc space-y-1 pl-5 text-steel-800">
            <li>Transportation and accommodation of the installation team outside Cavite and Metro Manila: a separate line, to be quoted.</li>
            <li>Electrical upgrades, a new main panel or meter base work, structural roof repairs, net-metering application fees, VAT.</li>
            <li>A system that differs from the package: same per-watt rule on its kWp; the final fee is confirmed after the site ocular inspection.</li>
        </ul>
    </section>
</div>
