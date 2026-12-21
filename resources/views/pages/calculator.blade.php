@php
    use App\Support\SolarCalculator as Calc;
    use App\Support\Site;
    use App\Support\Ui;
    $field = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base text-steel-900 focus:border-steel-900';
    $label = 'mb-1 block text-sm font-semibold text-steel-900';
    $hint = 'mt-1 text-sm text-steel-600';
    $legend = 'text-xl font-bold text-steel-950';
    $n = fn ($v, $dp = 1) => Calc::num((float) $v, $dp);
    $plain = fn ($x) => rtrim(rtrim(number_format((float) $x, 2, '.', ''), '0'), '.');
    $r = $result;
    $quoteHref = '/contact?'.http_build_query(array_merge(request()->query(), ['from' => 'calculator'])).'#quote';
@endphp
<x-site-layout title="PV System Calculator" path="/pv-calculator" :reviews-above-footer="false" description="Estimate the solar panels, inverter and battery your home or business needs from your monthly electricity bill or appliance list, then request a JFL Solar quotation.">
    <x-slot:head>
        <style>
            .calc-opt { display: block; cursor: pointer; border: 1px solid var(--color-steel-300); border-radius: var(--radius-panel); background: #fff; padding: 1rem; }
            .calc-opt:hover { border-color: var(--color-steel-900); }
            .calc-opt:has(input:checked) { border-color: var(--color-gold-600); background: var(--color-gold-50); box-shadow: inset 0 0 0 1px var(--color-gold-600); }
            .calc-opt:has(input:focus-visible) { outline: 3px solid var(--color-steel-900); outline-offset: 2px; }
            .calc-opt input { accent-color: var(--color-steel-900); }
            .calc-seg { display: inline-flex; border: 1px solid var(--color-steel-500); border-radius: var(--radius-control); overflow: hidden; }
            .calc-seg label { display: inline-flex; align-items: center; min-height: 2.75rem; padding: 0 1rem; cursor: pointer; font-weight: 600; color: var(--color-steel-800); }
            .calc-seg label + label { border-left: 1px solid var(--color-steel-500); }
            .calc-seg label:has(input:checked) { background: var(--color-steel-900); color: #fff; }
            .calc-seg label:has(input:focus-visible) { outline: 3px solid var(--color-gold-500); outline-offset: -3px; }
            .calc-seg input { position: absolute; opacity: 0; width: 1px; height: 1px; }
            .calc-table input { min-height: 2.5rem; width: 4.5rem; border: 1px solid var(--color-steel-400); border-radius: var(--radius-control); padding: 0 .5rem; font-variant-numeric: tabular-nums; }
            .calc-table input.calc-name { width: 11rem; }
            .calc-table th, .calc-table td { padding: .4rem .5rem; text-align: left; vertical-align: middle; }
            .js [data-mode-panel][hidden] { display: none; }
            .calc-grid { grid-template-columns: minmax(0, 1fr); }
            .calc-grid fieldset { min-width: 0; }
            @media (min-width: 1024px) { .calc-grid { grid-template-columns: minmax(0, 1fr) 20rem; } }
            /* look: numbered steps, a richer results card, the PV-1 preview */
            .calc-step { display: flex; align-items: center; gap: .75rem; }
            .calc-step-n { display: inline-flex; flex: 0 0 2.25rem; height: 2.25rem; align-items: center; justify-content: center; border-radius: 999px; background: var(--color-gold-500); color: var(--color-steel-950); font-weight: 800; font-size: 1.05rem; box-shadow: 0 2px 0 rgb(0 0 0 / .08); }
            .calc-inputs > fieldset, .calc-inputs > details { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; padding: 1.25rem; box-shadow: 0 1px 2px rgb(16 24 40 / .04); }
            @media (min-width: 640px) { .calc-inputs > fieldset, .calc-inputs > details { padding: 1.5rem 1.75rem; } }
            .calc-inputs > details { background: var(--color-steel-50); }
            .calc-results { background: radial-gradient(120% 60% at 100% 0%, rgb(245 168 0 / .18), transparent 60%), var(--color-steel-950) !important; border-top: 4px solid var(--color-gold-500); box-shadow: 0 18px 40px -18px rgb(15 23 42 / .55); }
            @media (min-width: 1024px) { .calc-results { position: sticky; top: 6rem; } }
            .calc-results dl > div { border-left: 3px solid rgb(245 168 0 / .55); padding-left: .75rem; }
.calc-pv1-grid { display: grid; gap: 2rem; align-items: start; grid-template-columns: minmax(0, 1fr); }
            @media (min-width: 1024px) { .calc-pv1-grid { grid-template-columns: minmax(0, 1fr) 20rem; } .calc-pv1-cta { margin-top: 4rem; } }
            .calc-pv1 { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; padding: .5rem; box-shadow: 0 12px 30px -16px rgb(15 23 42 / .35); overflow: hidden; }
            .calc-pv1 svg { display: block; width: 100%; height: auto; }
            @keyframes cpvdraw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
            @keyframes cpvfade { from { opacity: 0; } to { opacity: 1; } }
            .cpv-draw path, .cpv-draw line, .cpv-draw rect, .cpv-draw circle { stroke-dasharray: 1; stroke-dashoffset: 1; animation: cpvdraw 1.8s ease-in-out both; }
            .cpv-draw text, .cpv-draw image { animation: cpvfade .7s 1s both; }
            @media (prefers-reduced-motion: reduce) { .cpv-draw * { animation: none !important; stroke-dasharray: none !important; } }
            .calc-print-only { display: none; }
            @media print {
                @page { size: A4; margin: 12mm; }
                header, footer, .calc-noprint, .calc-pv1-section, section[aria-labelledby="page-hero-title"], section[aria-labelledby="method-title"], [aria-label="Proposal preview notice"] { display: none !important; }
                .calc-print-only { display: block !important; }
                /* Printed estimate: the result only (no calculator inputs), in dark text on white. */
                .calc-inputs, .calc-results [data-print] { display: none !important; }
                .calc-grid { display: block !important; }
                section[aria-labelledby="calc-title"] { padding: 0 !important; }
                .calc-results { background: #fff !important; color: #111827 !important; border: 1px solid #d1d5db; padding: 16px !important; }
                .calc-results * { color: #111827 !important; border-color: #d1d5db !important; }
                .calc-results .text-gold-400 { color: #92400e !important; }
                .calc-results .bg-white\/5 { background: #f9fafb !important; }
                .calc-results h2 { font-size: 22px !important; }
                .calc-results dl { margin-top: 12px !important; padding-top: 10px !important; display: grid; grid-template-columns: 1fr 1fr; gap: 10px 24px; }
                .calc-results dl > div { margin: 0 !important; }
                .calc-results .text-xl, .calc-results .text-2xl { font-size: 17px !important; }
                .calc-print-foot { break-inside: avoid; page-break-inside: avoid; }
            }
        </style>
    </x-slot:head>

    <x-page-hero eyebrow="PV System Calculator" title="How much solar do you need?"
        intro="Start from your monthly electricity bill or your list of appliances. We'll estimate the panels, inverter and battery for your home or business, and how much you could save."
        image="/images/calculator-crew-1280.jpg" srcset="/images/calculator-crew-640.jpg 640w, /images/calculator-crew-960.jpg 960w, /images/calculator-crew-1280.jpg 1280w"
        imageAlt="Two JFL Solar technicians in hard hats installing solar panels on a metal rooftop at sunset" focus="55% 45%" :flip="true" />

    {{-- Printed estimate only: logo header (the photo banner is hidden when printing), like the Make a Quotation print. --}}
    <div class="calc-print-only" style="font-family:Arial,Helvetica,sans-serif;color:#111827;padding:0 0 4px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border-bottom:3px solid #f59e0b;">
            <tr><td style="padding:0 0 12px;vertical-align:middle;"><img src="/brand/jfl-renewables-logo-272.png" width="190" height="56" alt="{{ Site::NAME }}" style="display:block;width:190px;height:auto;border:0;"></td></tr>
        </table>
        <h1 style="margin:12px 0 2px;font-size:22px;">PV System Estimate</h1>
        <p style="margin:0;font-size:14px;color:#4b5563;">Date: {{ now()->timezone('Asia/Manila')->format('j F Y') }}</p>
    </div>

    <x-section labelledby="calc-title">
        <h2 id="calc-title" class="sr-only">Calculator</h2>
        <form action="/pv-calculator#results" method="get" class="calc-grid grid gap-10" data-calc-form>
            <div class="calc-inputs min-w-0 space-y-10">
                {{-- 1. System type --}}
                <fieldset>
                    <legend class="{{ $legend }} calc-step"><span class="calc-step-n" aria-hidden="true">1</span><span><span class="sr-only">1. </span>Choose a system type</span></legend>
                    <p class="{{ $hint }}">Not sure? Hybrid suits most homes that want backup during brownouts.</p>
                    <div class="mt-4 grid gap-3 md:grid-cols-3">
                        @foreach (Calc::TYPES as $key => $t)
                            <label class="calc-opt">
                                <span class="flex items-center gap-2 font-bold text-steel-950"><input type="radio" name="type" value="{{ $key }}" @checked($in['type'] === $key) class="size-5"> {{ $t['label'] }}</span>
                                <span class="mt-2 block text-sm text-steel-600">{{ $t['body'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                {{-- 2. Usage --}}
                <fieldset>
                    <legend class="{{ $legend }} calc-step"><span class="calc-step-n" aria-hidden="true">2</span><span><span class="sr-only">2. </span>Tell us how much electricity you use</span></legend>
                    <div class="mt-4 calc-seg" role="radiogroup" aria-label="Estimate from">
                        <label><input type="radio" name="mode" value="bill" @checked($in['mode'] === 'bill') data-mode>My monthly bill</label>
                        <label><input type="radio" name="mode" value="appliances" @checked($in['mode'] === 'appliances') data-mode>My appliances</label>
                    </div>

                    <div data-mode-panel="bill" class="mt-6 space-y-6">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="bill" class="{{ $label }}">Average monthly bill (₱)</label>
                                <input id="bill" name="bill" type="number" inputmode="decimal" min="0" step="any" value="{{ $plain($in['bill']) }}" class="{{ $field }} tabular" aria-describedby="bill-hint">
                                <p id="bill-hint" class="{{ $hint }}">The total on your Meralco or electric cooperative bill.</p>
                            </div>
                            <div>
                                <label for="rate" class="{{ $label }}">Electricity rate (₱ per kWh)</label>
                                <input id="rate" name="rate" type="number" inputmode="decimal" min="1" max="50" step="any" value="{{ $plain($in['rate']) }}" class="{{ $field }} tabular" aria-describedby="rate-hint">
                                <p id="rate-hint" class="{{ $hint }}">Bill total ÷ kWh used. Both are printed on your bill.</p>
                            </div>
                        </div>
                        <fieldset>
                            <legend class="{{ $label }}">When do you use the most electricity?</legend>
                            <p class="{{ $hint }}">Daytime is about 6 AM to 6 PM. Solar powers daytime use directly; evening use comes from a battery or the grid.</p>
                            <div class="mt-3 grid gap-3 md:grid-cols-3">
                                @foreach (Calc::PROFILES as $pct => $p)
                                    <label class="calc-opt">
                                        <span class="flex items-center gap-2 font-semibold text-steel-950"><input type="radio" name="day" value="{{ $pct }}" @checked($in['day'] === $pct) class="size-5"> {{ $p['label'] }}</span>
                                        <span class="mt-1 block text-sm text-steel-600"><span class="tabular">{{ $pct }}% day · {{ 100 - $pct }}% night.</span> {{ $p['body'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>

                    <div data-mode-panel="appliances" class="mt-6">
                        <p class="text-steel-700">Enter how many of each you have and the hours each one runs in the <strong>day</strong> (6 AM – 6 PM) and at <strong>night</strong>. Leave the quantity at 0 for things you don't have. Watts are typical values — check the label on your appliance if you know it.</p>
                        <div class="mt-4 overflow-x-auto rounded-[var(--radius-panel)] border border-steel-200">
                            <table class="calc-table w-full text-sm">
                                <caption class="sr-only">Appliance list</caption>
                                <thead class="bg-steel-50 text-steel-700">
                                    <tr><th scope="col">Appliance</th><th scope="col">Watts</th><th scope="col">Qty</th><th scope="col">Day hrs</th><th scope="col">Night hrs</th></tr>
                                </thead>
                                <tbody class="divide-y divide-steel-200">
                                    @foreach ($in['rows'] as $i => $row)
                                        @php $id = 'a'.$i; $rowName = $row['custom'] ? 'Other appliance '.($i - count(Calc::APPLIANCES) + 1) : $row['name']; @endphp
                                        <tr>
                                            <th scope="row" class="font-semibold text-steel-900">
                                                @if ($row['custom'])
                                                    <label for="{{ $id }}-name" class="sr-only">{{ $rowName }} name</label>
                                                    <input id="{{ $id }}-name" name="a[{{ $i }}][name]" type="text" maxlength="40" value="{{ $row['name'] }}" placeholder="Other appliance" class="calc-name font-normal">
                                                @else
                                                    {{ $row['name'] }}
                                                @endif
                                            </th>
                                            @foreach (['w' => ['Watts', 10000, 1], 'q' => ['Quantity', 50, 1], 'd' => ['Day hours', 12, 'any'], 'n' => ['Night hours', 12, 'any']] as $k => [$what, $max, $step])
                                                <td><input name="a[{{ $i }}][{{ $k }}]" type="number" inputmode="decimal" min="0" max="{{ $max }}" step="{{ $step }}" value="{{ $plain($row[$k]) }}" aria-label="{{ $rowName }}: {{ strtolower($what) }}"></td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="{{ $hint }}">Fridges cycle on and off, so their watts here are an average. Aircon hours count the time it is switched on.</p>
                    </div>
                </fieldset>

                {{-- 3. Advanced --}}
                <details open>
                    <summary class="inline-flex min-h-11 cursor-pointer items-center gap-3 font-semibold text-steel-900"><span class="calc-step-n" aria-hidden="true">3</span> Advanced settings</summary>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @php
                            $stock = \App\Support\SolarCalculator::stock();
                            $list = function (array $v, string $u) {
                                $v = array_map(fn ($x) => rtrim(rtrim(number_format((float) $x, 1, '.', ''), '0'), '.'), $v);
                                return (count($v) > 1 ? implode(', ', array_slice($v, 0, -1)).' and '.end($v) : ($v[0] ?? '')).' '.$u;
                            };
                            $panelHelp = $stock['panels'] ? 'Panels we have now: '.$list($stock['panels'], 'W').'.' : 'We usually supply 610–650 W panels.';
                            $unitHelp = $stock['batteries'] ? 'Batteries we have now: '.$list($stock['batteries'], 'kWh').' modules, added one at a time.' : 'Batteries are added one module at a time.';
                        @endphp
                        @foreach ([
                            'sun' => ['Peak sun hours per day', '4 to 5 hours is typical across the Philippines.', 'any'],
                            'eff' => ['System efficiency (%)', 'Covers heat, dust, wiring and inverter losses.', 1],
                            'panel' => ['Panel size (watts)', $panelHelp, 1],
                            'unit' => ['Battery module size (kWh)', $unitHelp, 'any'],
                            'export' => ['Export credit (₱ per kWh)', 'What the utility credits for solar sent back under net metering.', 'any'],
                            'days' => ['Off-grid backup (days)', 'How many days of full use the off-grid battery should hold.', 'any'],
                        ] as $k => [$text, $help, $step])
                            <div>
                                <label for="f-{{ $k }}" class="{{ $label }}">{{ $text }}</label>
                                <input id="f-{{ $k }}" name="{{ $k }}" type="number" inputmode="decimal" step="{{ $step }}" value="{{ $plain($in[$k]) }}" class="{{ $field }} tabular" aria-describedby="f-{{ $k }}-hint">
                                <p id="f-{{ $k }}-hint" class="{{ $hint }}">{{ $help }}</p>
                            </div>
                        @endforeach
                    </div>
                </details>

                <div class="calc-noprint flex flex-wrap items-center gap-3">
                    <button type="submit" class="{{ Ui::button('primary', 'lg') }}">Calculate</button>
                    @if ($submitted)<a href="/pv-calculator" class="{{ Ui::button('secondary', 'lg') }}">Start over</a>@endif
                </div>
            </div>

            {{-- Results --}}
            <aside id="results" aria-labelledby="results-title" aria-live="polite" class="calc-results self-start rounded-[var(--radius-panel)] bg-steel-950 p-6 text-white on-dark">
                <p class="text-sm font-semibold tracking-wide text-gold-400 uppercase">Your estimate</p>
                @if (! $submitted)
                    <h2 id="results-title" class="mt-2 text-2xl font-extrabold">Your results appear here</h2>
                    <p class="mt-3 text-steel-300">Fill in steps 1 and 2, then select <strong class="text-white">Calculate</strong>.</p>
                @elseif (! $r)
                    <h2 id="results-title" class="mt-2 text-2xl font-extrabold">We need a bit more</h2>
                    <p class="mt-3 text-steel-300">Enter your monthly bill, or at least one appliance with a quantity and hours, then select Calculate.</p>
                @else
                    {{-- Printed estimate: a one-line summary of what was entered (the calculator itself is not printed). --}}
                    <p class="calc-print-only mt-1 text-sm">
                        <strong>System type:</strong> {{ Calc::TYPES[$in['type']]['label'] }} — {{ Calc::TYPES[$in['type']]['body'] }}<br>
                        <strong>Based on:</strong> {{ $in['mode'] === 'appliances' ? 'your appliance list' : 'a monthly bill of ₱'.number_format((float) $in['bill']).' at ₱'.$plain($in['rate']).' per kWh' }}
                    </p>
                    <h2 id="results-title" class="mt-2 text-3xl font-extrabold"><span class="tabular">{{ $n($r['kwp'], 2) }} kWp</span> {{ Calc::TYPES[$in['type']]['short'] }} system</h2>
                    <p class="mt-2 text-sm text-steel-300">For about <span class="tabular">{{ $n($r['daily']) }} kWh</span> a day (<span class="tabular">{{ $n($r['monthly'], 0) }} kWh</span> a month){{ $in['mode'] === 'appliances' ? ' from your appliance list' : '' }}.</p>

                    <dl class="mt-6 space-y-4 border-t border-white/15 pt-5">
                        @php
                            $rows = [
                                ['Solar panels', $r['panels'].' × '.$r['panel'].' W', 'About '.$n($r['area'], 0).' m² of roof'],
                                ['Mounting (suggested)', collect(\App\Support\PackageBuilder::mountingFor((int) $r['panels']))->take(3)->map(fn ($m) => $m['quantity'].' '.mb_strtolower($m['label']))->implode(' · '),
                                    collect(\App\Support\PackageBuilder::mountingFor((int) $r['panels']))->skip(3)->map(fn ($m) => $m['quantity'].' '.mb_strtolower($m['label']))->implode(' · ').' — for a standard roof mount'],
                                ['Inverter', $r['inverter']['label'], $in['type'] === 'grid' ? 'Grid-tied' : 'Hybrid, with backup output'],
                            ];
                            if ($r['battery'] > 0) {
                                $rows[] = ['Battery', $n($r['battery']).' kWh', ($r['units'] > 1 ? $r['units'].' × '.$n($r['unit']).' kWh · ' : '').($r['backup'] ? 'about '.$n(min($r['backup'], 99), 0).' hrs of typical evening use' : '')];
                            }
                            $rows[] = ['Solar production', $n($r['output'], 0).' kWh / month', 'Estimated average'];
                        @endphp
                        @foreach ($rows as [$k, $v, $sub])
                            <div>
                                <dt class="text-xs font-semibold tracking-wide text-steel-300 uppercase">{{ $k }}</dt>
                                <dd class="mt-0.5 text-xl font-bold tabular">{{ $v }}</dd>
                                @if ($sub)<dd class="text-sm text-steel-300">{{ $sub }}</dd>@endif
                            </div>
                        @endforeach
                    </dl>

                    @if ($r['bill'] > 0)
                        <div class="mt-6 rounded-[var(--radius-control)] bg-white/5 border border-white/10 p-4">
                            <p class="text-xs font-semibold tracking-wide text-steel-300 uppercase">Estimated savings</p>
                            <p class="mt-1 text-2xl font-extrabold text-gold-400 tabular">₱{{ number_format($r['savings']) }} <span class="text-base font-semibold text-white">/ month</span></p>
                            <p class="mt-1 text-sm text-steel-300"><span class="tabular">₱{{ number_format($r['savings'] * 12) }}</span> a year · covers about <span class="tabular">{{ round(($r['offset'] ?? 0) * 100) }}%</span> of your bill</p>
                        </div>
                    @endif

                    <div class="mt-4 rounded-[var(--radius-control)] bg-white/5 border border-white/10 p-4">
                        <p class="text-xs font-semibold tracking-wide text-steel-300 uppercase">Indicative price, installed</p>
                        @if ($price)
                            <p class="mt-1 text-2xl font-extrabold text-white tabular">₱{{ number_format($price['low']) }} – ₱{{ number_format($price['high']) }}</p>
                            @if ($price['payback'])
                                <p class="mt-1 text-sm text-steel-300">Pays for itself in about <span class="tabular">{{ $n($price['payback'][0]) }}–{{ $n($price['payback'][1]) }}</span> years</p>
                            @endif
                            @if ($price['extraBattery'])
                                <p class="mt-2 text-sm text-gold-400">Covers the panels, inverter and {{ $n($r['battery'] - $price['extraBattery']) }} kWh of battery. The extra {{ $n($price['extraBattery']) }} kWh of battery is priced on quotation.</p>
                            @endif
                            <p class="mt-2 text-sm text-steel-300">Based on our listed {{ strtolower(Calc::TYPES[$in['type']]['label']) }} packages. Closest: <a href="/packages/{{ $price['closest']->slug }}" class="font-semibold text-white underline">{{ $price['closest']->name }}</a></p>
                        @else
                            <p class="mt-1 text-lg font-bold text-white">Price on quotation</p>
                            <p class="mt-1 text-sm text-steel-300">We don't have a listed {{ Calc::TYPES[$in['type']]['short'] }} package close to this size. Talk to us for a price.</p>
                        @endif
                    </div>

                    <div class="calc-noprint mt-6 space-y-3">
                        @if ($buildUrl)
                            <a href="{{ $buildUrl }}" class="{{ Ui::button('primary', 'md', 'w-full') }}"><x-icon name="cart" class="size-5" /> Build This System</a>
                            <p class="text-sm text-steel-300">Opens <strong class="text-white">Build Your Own</strong> with matching products we sell and the quantities above, priced per part. Change anything, then add it to your cart.</p>
                            <a href="{{ $quoteHref }}" class="{{ Ui::button('light', 'md', 'w-full') }}">Talk to Us About This</a>
                        @else
                            <a href="{{ $quoteHref }}" class="{{ Ui::button('primary', 'md', 'w-full') }}">Talk to Us About This</a>
                        @endif
                        @php
                            $planHref = '/services/sld-block-diagram?'.http_build_query(array_filter(['from' => 'calculator', 'type' => $in['type'], 'panels' => $r['panels'], 'panelW' => $r['panel'], 'invKw' => $r['inverter']['kw'] ?? null, 'invCount' => $r['inverter']['count'] ?? null, 'batUnit' => $r['battery'] > 0 ? $r['unit'] : null, 'batUnits' => $r['battery'] > 0 ? $r['units'] : null])).'#sld-maker';
                        @endphp
                        <a href="{{ $planHref }}" class="{{ Ui::button('light', 'md', 'w-full') }}">Make Your Solar PV System Plans</a>
                        <p class="text-sm text-steel-300">Opens the <strong class="text-white">SLD &amp; Block Diagram</strong> form with this system filled in, so your PV-1 to PV-3 plan sheets draw right away.</p>
                        <button type="button" data-print hidden class="w-full text-center text-sm font-semibold text-white underline">Print this estimate</button>
                    </div>
                    <p class="mt-4 text-xs text-steel-300">A planning estimate, not an offer. Your quotation follows a site assessment.</p>
                @endif
            </aside>
        </form>
    </x-section>

    @if ($submitted && $r)
        @php
            $pvType = ['grid' => 'gridtie', 'hybrid' => 'hybrid', 'offgrid' => 'offgrid'][$in['type']] ?? 'hybrid';
            $pvInput = [
                'type' => $pvType, 'panels' => (int) $r['panels'], 'panelWatts' => (float) $r['panel'],
                'invKw' => (float) ($r['inverter']['kw'] ?? 0), 'invCount' => (int) ($r['inverter']['count'] ?? 1),
                'batUnit' => $r['battery'] > 0 ? (float) $r['unit'] : 0, 'batUnits' => $r['battery'] > 0 ? (int) $r['units'] : 0,
            ];
            $planPrice = \App\Support\SldRequests::price();
        @endphp
        <x-section labelledby="pv1-title">
            <div class="calc-pv1-section calc-pv1-grid">
                <div class="min-w-0">
                    <p class="text-sm font-semibold tracking-wide uppercase" style="color:#a16207">Your Solar PV System Plans</p>
                    <h2 id="pv1-title" class="mt-1 text-3xl font-extrabold text-steel-950">Sheet PV-1, drawn from your results</h2>
                    <p class="mt-2 max-w-2xl text-steel-700">The wiring diagram, block diagram and legends of the {{ $n($r['kwp'], 2) }} kWp system above. Tap the sheet to see it full size.</p>
                    <div class="calc-pv1 mt-6"><div id="calc-pv1" role="img" aria-label="PV-1 sheet: wiring diagram and block diagram of your {{ $n($r['kwp'], 2) }} kWp Solar PV System"></div></div>
                </div>
                <aside class="calc-pv1-cta rounded-[var(--radius-panel)] border border-gold-300 bg-gold-50 p-6">
                    <p class="text-lg font-extrabold text-steel-950">Get the full plan set</p>
                    <p class="mt-2 text-steel-700">PV-1 to PV-3, clear and complete: wiring diagram, single-line diagram, design analysis and schedule of loads, with your name and site.</p>
                    <p class="mt-3 text-2xl font-extrabold text-steel-950 tabular">{{ \App\Support\SldRequests::peso($planPrice) }}</p>
                    @if (\App\Support\SldRequests::slotsLeft() > 0)<p class="text-sm text-steel-600">Launch price for the first {{ \App\Support\SldRequests::LAUNCH_SLOTS }} plan sets</p>@endif
                    <p class="mt-2 text-sm font-semibold text-steel-800">FREE when you buy your materials from us.</p>
                    <a href="{{ $planHref }}" class="{{ Ui::button('primary', 'md', 'mt-5 w-full') }}">Make Your Solar PV System Plans</a>
                </aside>
            </div>
        </x-section>
        <script src="/js/sld-maker.js?v={{ filemtime(public_path('js/sld-maker.js')) }}"></script>
        <script>
            (function () {
                var box = document.getElementById('calc-pv1'); if (!box || !window.JflSld) return;
                var q = @json($pvInput), CAT = window.JflSldCatalog || { panel: [], inverter: [], battery: [] };
                function pick(list, test) { return (list || []).filter(test)[0] || null; }
                var pn = Math.max(1, q.panels), n = Math.min(8, Math.max(1, Math.ceil(pn / 10))), per = [];
                for (var k = 0; k < n; k++) per.push(Math.floor(pn / n) + (k < pn % n ? 1 : 0));
                var pnl = pick(CAT.panel, function (x) { return x.w === q.panelWatts; });
                var inv = pick(CAT.inverter, function (x) { return x.kw === q.invKw && (q.type === 'offgrid' ? x.type === 'offgrid' : q.type === 'hybrid' ? x.type === 'hybrid' : true); });
                var bat = q.batUnit ? pick(CAT.battery, function (x) { return Math.abs(x.kwh - q.batUnit) < 0.05; }) : null;
                var kw = q.invKw * Math.max(1, q.invCount);
                function up(a, list) { for (var i = 0; i < list.length; i++) if (list[i] >= a) return list[i]; return list[list.length - 1]; }
                var acA = up(kw * 1000 / 230 * 1.25, [32, 40, 50, 63, 80, 100, 125, 160]), batA = up(kw * 1000 / 51.2 * 1.25, [100, 125, 160, 200, 250, 300, 400]);
                var input = {
                    type: q.type, strings: n, perString: per, panelWatts: q.panelWatts, panelModel: pnl ? pnl.name : '',
                    inverterKw: kw, inverterModel: inv ? inv.name : '', mppt: inv && inv.mppt ? inv.mppt : Math.min(2, n),
                    batteries: q.batUnits, batteryKwh: q.batUnit, batteryModel: bat ? bat.name : '', batteryVoltage: bat ? bat.v : '',
                    rsd: true, ats: q.type === 'hybrid', netMetering: q.type !== 'offgrid',
                    dcMcb: '20A, 2P, 600V DC', dcSpd: '600V DC', batMccb: batA + 'A, 2P, DC', acSpd: '275V',
                    backupMcb: acA + 'A, 2P', gridMcb: up(acA * 1.6, [40, 50, 63, 80, 100, 125, 160]) + 'A, 2P', atsRating: up(acA * 1.6, [40, 63, 80, 100, 125, 160]) + 'A, 2P'
                };
                var sheetSvg = window.JflSld.sheet(input);
                box.innerHTML = window.JflSld.watermark ? window.JflSld.watermark(sheetSvg, @json(optional(\App\Support\Members::current())->email ?? '')) : sheetSvg;
                var svg = box.querySelector('svg');
                function drawIn() {
                    if (!svg || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
                    var els = svg.querySelectorAll('path,line,rect,circle');
                    [].forEach.call(els, function (e, i) { e.setAttribute('pathLength', '1'); e.style.animationDelay = ((i % 60) * 0.015) + 's'; });
                    svg.classList.add('cpv-draw');
                    setTimeout(function () { svg.classList.remove('cpv-draw'); [].forEach.call(els, function (e) { e.removeAttribute('pathLength'); e.style.animationDelay = ''; }); }, 3300);
                }
                if ('IntersectionObserver' in window) {
                    var io = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { io.disconnect(); drawIn(); } }, { threshold: 0.2 });
                    io.observe(box);
                } else drawIn();
                box.style.cursor = 'zoom-in';
                box.addEventListener('click', function () {
                    var z = document.createElement('div');
                    z.setAttribute('role', 'dialog'); z.setAttribute('aria-label', 'PV-1 sheet, full size');
                    z.style.cssText = 'position:fixed;inset:0;z-index:100;background:rgba(15,23,42,.88);overflow:auto;padding:16px;cursor:zoom-out';
                    z.innerHTML = '<div style="min-width:1100px;max-width:1800px;margin:0 auto;background:#fff">' + box.innerHTML + '</div>';
                    document.body.appendChild(z);
                    var close = function () { z.remove(); document.removeEventListener('keydown', esc); };
                    var esc = function (e) { if (e.key === 'Escape') close(); };
                    z.addEventListener('click', close); document.addEventListener('keydown', esc);
                });
            })();
        </script>
    @endif

    <x-section tone="muted" labelledby="method-title">
        <x-section-heading id="method-title" eyebrow="How it works" title="How we estimate your system" intro="A first-pass sizing, the same way we start before a site visit. You can change the assumptions under Advanced settings." />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Daily energy use', 'From your bill: bill ÷ rate ÷ 30 days, split into day and night use. From appliances: watts × quantity × hours, added up for day and night.'],
                ['Panels', 'Energy needed ÷ (peak sun hours × efficiency) gives the array size, rounded up to whole panels. Battery systems add enough to recharge the battery; off-grid adds 25% for cloudy days.'],
                ['Inverter', 'The smallest standard size that matches the panels. If you listed appliances, it must also carry about 80% of them running at once.'],
                ['Battery', 'Hybrid batteries cover your evening use. Off-grid batteries hold your full daily use for the number of days you choose. Usable capacity is taken as 90%.'],
                ['Indicative price', 'Scaled from the installed prices of our listed packages of the same system type (price per kWp × your system size). Roof type, wiring distance and site conditions can move the final price either way.'],
                ['Savings', 'Solar first powers what you use during the day. Hybrid systems store the extra for the evening. With grid-tied and hybrid systems, any excess is exported and credited at the lower net-metering rate.'],
                ['What it doesn\'t include', 'Roof direction, shading, wiring distance and local weather. These are checked during the site assessment, and the final design and price come with your quotation.'],
            ] as [$title, $body])
                <section class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6">
                    <h3 class="text-lg font-bold text-steel-950">{{ $title }}</h3>
                    <p class="mt-2 text-steel-700">{{ $body }}</p>
                </section>
            @endforeach
        </div>
        <p class="mt-8 max-w-3xl text-sm text-steel-600">Results are estimates for planning only and are not a binding offer. Actual production depends on roof orientation, shading, weather and the equipment chosen.</p>
    </x-section>

    {{-- Printed estimate only: company addresses and contact details, same as the Make a Quotation print footer. --}}
    @php
        $printSettings = \App\Support\PublicContent::settings();
        $footHead = 'margin:0 0 4px;font-size:11px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;color:#111827;';
        $footText = 'margin:0;font-size:12px;line-height:1.5;color:#374151;';
    @endphp
    <div class="calc-print-only calc-print-foot" style="font-family:Arial,Helvetica,sans-serif;color:#111827;">
        <p style="margin:12px 0 0;padding-top:8px;border-top:1px solid #d1d5db;font-size:11px;color:#4b5563;line-height:1.45;">
            Estimate made with the PV System Calculator on {{ preg_replace('#^https?://|/$#', '', Site::publicUrl()) }}. It is a first estimate only, not a formal quotation. Final system size, prices and availability are confirmed by JFL Solar in writing after reviewing your bill and site.
        </p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:10px;border-top:3px solid #f59e0b;">
            <tr>
                @if ($printSettings->office_address)
                    <td style="padding:12px 14px 0 0;vertical-align:top;width:33%;"><p style="{{ $footHead }}">Office</p><p style="{{ $footText }}">{{ $printSettings->office_address }}</p></td>
                @endif
                @if ($printSettings->warehouse_address)
                    <td style="padding:12px 14px 0 0;vertical-align:top;width:33%;"><p style="{{ $footHead }}">Warehouse</p><p style="{{ $footText }}">{{ $printSettings->warehouse_address }}</p></td>
                @endif
                <td style="padding:12px 0 0;vertical-align:top;">
                    <p style="{{ $footHead }}">Contact</p>
                    @foreach (collect(\App\Support\Contact::channels($printSettings))->whereIn('key', ['phone', 'email', 'sales_email']) as $c)
                        <p style="{{ $footText }}"><span style="color:#6b7280;">{{ $c['label'] }}:</span> {{ $c['detail'] }}</p>
                    @endforeach
                    <p style="{{ $footText }}"><span style="color:#6b7280;">Website:</span> {{ preg_replace('#^https?://|/$#', '', Site::publicUrl()) }}</p>
                </td>
            </tr>
        </table>
    </div>

    <script>
        (function () {
            var form = document.querySelector('[data-calc-form]');
            if (!form) return;
            document.documentElement.classList.add('js');
            var panels = form.querySelectorAll('[data-mode-panel]');
            function sync() {
                var mode = (form.querySelector('[data-mode]:checked') || {}).value || 'bill';
                panels.forEach(function (p) { p.hidden = p.getAttribute('data-mode-panel') !== mode; });
            }
            form.querySelectorAll('[data-mode]').forEach(function (r) { r.addEventListener('change', sync); });
            sync();
            // Send only the section in use, so the results link stays short.
            form.addEventListener('submit', function () {
                panels.forEach(function (p) {
                    if (p.hidden) p.querySelectorAll('input').forEach(function (i) { i.disabled = true; });
                });
            });
            window.addEventListener('pageshow', function () { form.querySelectorAll('input:disabled').forEach(function (i) { i.disabled = false; }); });
            var print = document.querySelector('[data-print]');
            if (print) { print.hidden = false; print.addEventListener('click', function () { window.print(); }); }
        })();
    </script>
</x-site-layout>
