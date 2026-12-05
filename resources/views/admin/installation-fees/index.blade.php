@php
    $php = fn ($v) => '₱'.number_format((float) $v);
    $signed = fn ($v) => ($v > 0 ? '+' : ($v < 0 ? '−' : '')).'₱'.number_format(abs((float) $v));
@endphp
<x-admin.layout title="Installation fees">
    <x-admin.page-title title="Installation fees" intro="Installation, testing and commissioning fee for each complete hybrid PV system package, VAT exclusive. Staff only: never shown on the public website." />
    <style>
        .if-wrap { overflow-x: auto; border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; }
        .if-table { width: 100%; min-width: 56rem; border-collapse: collapse; font-size: .95rem; }
        .if-table th, .if-table td { padding: .7rem .9rem; text-align: right; white-space: nowrap; border-bottom: 1px solid var(--color-steel-200); }
        .if-table th:first-child, .if-table td:first-child { text-align: left; position: sticky; left: 0; background: inherit; }
        .if-table thead th, .if-table thead th:first-child { background: var(--color-steel-950); color: #fff; font-weight: 700; font-size: .85rem; }
        .if-table tbody th { font-weight: 600; }
        .if-table tbody tr { background: #fff; }
        .if-table tbody tr:nth-child(even) { background: var(--color-steel-50); }
        .if-table tbody tr:last-child td { border-bottom: 0; }
        .if-fee { font-weight: 800; color: var(--color-steel-950); background: #fff4d6; }
        .if-up { color: #b42318; font-weight: 700; }
        .if-down { color: #067647; font-weight: 700; }
        .if-note { font-weight: 400; font-size: .8rem; color: var(--color-steel-600); white-space: normal; max-width: 16rem; margin-top: .2rem; }
        .if-rule { display: grid; gap: .75rem; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr)); }
        .if-rule div { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; padding: 1rem; }
        .if-rule b { display: block; font-size: 1.4rem; color: var(--color-steel-950); }
    </style>

    <div class="space-y-8">
        <section aria-labelledby="if-table">
            <h2 id="if-table" class="text-xl font-bold text-steel-950">Fee per package</h2>
            <p class="mt-1 mb-3 text-sm text-steel-600">As of {{ \Illuminate\Support\Carbon::parse($asOf)->format('j M Y') }}. Swipe sideways on a phone to see every column.</p>
            <div class="if-wrap">
                <table class="if-table">
                    <thead><tr>
                        <th scope="col">Package</th><th scope="col">Solar panels</th><th scope="col">Batteries (ATE 16.5kWh)</th><th scope="col">Installation fee</th>
                        <th scope="col">Fee per kWp</th><th scope="col">Materials (selling prices)</th><th scope="col">Package price with this fee</th>
                        <th scope="col">Current price, same set-up</th><th scope="col">Difference</th>
                    </tr></thead>
                    <tbody>
                        @foreach ($rows as $r)
                            <tr>
                                <th scope="row"><a href="/admin/packages/{{ $r['slug'] }}/office-copy" class="font-semibold text-steel-950 underline">{{ $r['kw'] }}kW Hybrid PV System</a>
                                    @if (! empty($r['note']))<div class="if-note">{{ $r['note'] }}</div>@endif</th>
                                <td>{{ $r['panels'] }} ({{ rtrim(rtrim(number_format($r['kwp'], 2), '0'), '.') }}kWp)</td>
                                <td>{{ $r['batteries'] }} ({{ rtrim(rtrim(number_format($r['batteries'] * 16.5, 1), '0'), '.') }}kWh)</td>
                                <td class="if-fee">{{ $php($r['fee']) }}</td>
                                <td>{{ $php(round($r['per_kwp'], -2)) }}</td>
                                <td>{{ $php($r['materials']) }}</td>
                                <td>{{ $php($r['price']) }}</td>
                                <td>{{ $php($r['current']) }}</td>
                                <td class="{{ $r['diff'] > 0 ? 'if-up' : ($r['diff'] < 0 ? 'if-down' : '') }}">{{ $signed($r['diff']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 max-w-3xl text-sm text-steel-600">Materials are the Office Copy selling prices; the "1 lot" items (splices and ground lugs, PV and battery cables, AC wire, cable tray, conduits and fittings) are estimated the way Ayop's 8kW quotation (JFL-Q-20261204-03) lists them. The 8kW uses ₱57,500 for the GoodWe 8kW inverter (product list price); its package lists ₱55,000.</p>
        </section>

        <section aria-labelledby="if-rule">
            <h2 id="if-rule" class="text-xl font-bold text-steel-950">How the fee is worked out</h2>
            <p class="mt-1 mb-3 text-sm text-steel-600">One rule for every package, so a bigger system always costs more to install, at a lower rate per kWp.</p>
            <div class="if-rule">
                <div><b>{{ $php($rule['base']) }}</b><span class="font-semibold text-steel-900">Base fee, per site</span><p class="mt-1 text-sm text-steel-600">Site assessment, system design, enclosure and AC wiring, ATS, testing and commissioning, app set-up and handover briefing.</p></div>
                <div><b>{{ $php($rule['per_panel']) }}</b><span class="font-semibold text-steel-900">Per solar panel</span><p class="mt-1 text-sm text-steel-600">Roof work: railings, L-feet, clamps, string wiring, PV cable runs, rapid shutdown device.</p></div>
                <div><b>{{ $php($rule['per_extra_battery']) }}</b><span class="font-semibold text-steel-900">Per battery after the first</span><p class="mt-1 text-sm text-steel-600">Placing, wiring and setting up each added battery.</p></div>
                <div><b>{{ $php($rule['large_extra']) }}</b><span class="font-semibold text-steel-900">{{ $rule['large_from_kw'] }}kW and up</span><p class="mt-1 text-sm text-steel-600">Two enclosures, two battery MCCBs, heavier cables and the 2m cable tray.</p></div>
            </div>
            <p class="mt-3 text-sm text-steel-700">Example, 12kW: ₱100,000 + 27 panels × ₱5,000 + 2 extra batteries × ₱5,000 + ₱20,000 = ₱265,000.</p>
        </section>

        <section aria-labelledby="if-not" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 sm:p-6">
            <h2 id="if-not" class="text-xl font-bold text-steel-950">Not included, and custom systems</h2>
            <ul class="mt-3 list-disc space-y-1 pl-5 text-steel-800">
                <li>Transportation and accommodation of the installation team outside Cavite and Metro Manila: a separate line, to be quoted.</li>
                <li>Electrical upgrades, a new main panel or meter base work, structural roof repairs, net-metering application fees, VAT.</li>
                <li>A system that differs from the package: same rule. Add or remove ₱5,000 per solar panel and per extra battery; the final fee is confirmed after the site ocular inspection.</li>
            </ul>
        </section>
    </div>
</x-admin.layout>
