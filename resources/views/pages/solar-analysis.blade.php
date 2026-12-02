@php
    $nf = fn ($v, $d = 0) => number_format((float) $v, $d);
    $kwp = rtrim(rtrim(number_format($est['kwp'], 2), '0'), '.');
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 sm:p-8';
    $formula = 'mt-4 rounded-[var(--radius-control)] border border-steel-200 bg-steel-50 px-4 py-3 text-steel-950';
    $hasPrice = $est['price'] > 0;
    $panelW = (int) round($c['panel_kw'] * 1000);
@endphp
<x-site-layout :title="$pkg->name.' – Production forecast and financial analysis'" :path="'/packages/'.$pkg->slug.'/solar-analysis'" :reviews-above-footer="false"
    :description="'Production forecast and financial analysis of the '.$pkg->name.': annual production, array surface, CO2 avoided, return, payback and production cost, with formulas.'">
    <div class="border-b border-steel-200 bg-steel-50">
        <x-container class="py-8 sm:py-10">
            <x-breadcrumbs :items="[['href' => '/', 'label' => 'Home'], ['href' => '/packages', 'label' => 'Packages'], ['href' => '/packages/'.$pkg->slug, 'label' => $pkg->name], ['label' => 'Production forecast and financial analysis']]" />
            <h1 class="mt-6 max-w-3xl text-3xl font-extrabold text-steel-950 sm:text-4xl">{{ $pkg->name }}: production forecast and financial analysis</h1>
            <p class="mt-3 max-w-2xl text-lg text-steel-600">How each figure is calculated, with the formula and this package's numbers worked out step by step.</p>
        </x-container>
    </div>

    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-3xl space-y-8" data-solar-analysis>

            <nav aria-label="Figures on this page" class="{{ $card }}">
                <h2 class="text-lg font-bold text-steel-950">Summary</h2>
                <dl class="mt-3 divide-y divide-steel-200">
                    @foreach ([
                        ['output', 'PV array power', $kwp.' kWp'],
                        ['surface', 'PV array surface', $nf($est['area'], 2).' m²'],
                        ['production', 'Annual production', $nf($est['annual_kwh']).' kWh'],
                        ['co2', 'CO₂ emissions avoided', $nf($est['co2']).' kg/year'],
                        ['return', 'Internal rate of return (IRR)', $hasPrice && $est['irr'] !== null ? $nf($est['irr'] * 100, 2).'%' : 'With the quotation'],
                        ['payback', 'Amortization period (ROI)', $hasPrice ? $nf($est['payback'], 1).' years' : 'With the quotation'],
                        ['cost', 'Electricity production cost', $hasPrice ? '₱'.$nf($est['cost_per_kwh'], 2).' /kWh' : 'With the quotation'],
                    ] as [$id, $label, $value])
                        <div class="flex items-center justify-between gap-4 py-2">
                            <dt><a href="#{{ $id }}" class="font-semibold text-steel-900 underline">{{ $label }}</a></dt>
                            <dd class="text-right font-semibold text-steel-950 tabular">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </nav>

            <h2 class="text-2xl font-extrabold text-steel-950">Production forecast</h2>

            <section id="output" aria-labelledby="h-output" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-output" class="text-xl font-bold text-steel-950">PV array power: {{ $kwp }} kWp</h3>
                <p class="mt-3 text-steel-700">The total rated power of the solar panels (modules), in kilowatt-peak.</p>
                <div class="{{ $formula }}"><b>Formula:</b> PV array power = number of modules × module Pmax</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $est['panels'] }} modules × {{ $panelW }} W (Jinko Solar Tiger Neo 650W) = {{ $nf($est['panels'] * $panelW) }} W = <b class="text-steel-950">{{ $kwp }} kWp</b>.</p>
            </section>

            <section id="surface" aria-labelledby="h-surface" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-surface" class="text-xl font-bold text-steel-950">PV array surface: {{ $nf($est['area'], 2) }} m²</h3>
                <p class="mt-3 text-steel-700">The area covered by the solar panels.</p>
                <div class="{{ $formula }}"><b>Formula:</b> PV array surface = module width × module height × number of modules</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> width {{ $nf($c['panel_width'], 3) }} m × height {{ $nf($c['panel_length'], 3) }} m × {{ $est['panels'] }} = <b class="text-steel-950">{{ $nf($est['area'], 2) }} m²</b>.</p>
                <p class="mt-3 text-sm text-steel-600">Your roof needs a little more room for gaps, walkways and edge clearance; we check this during the site visit.</p>
            </section>

            <section id="production" aria-labelledby="h-production" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-production" class="text-xl font-bold text-steel-950">Annual production: {{ $nf($est['annual_kwh']) }} kWh</h3>
                <p class="mt-3 text-steel-700">What the solar panels produce in a year, less the electricity the inverter itself uses day and night.</p>
                <div class="{{ $formula }}"><b>Formula:</b> annual production = (PV array power × {{ $c['sun_hours'] }} peak sun hours × 365 days × {{ $nf($est['performance_ratio'] * 100) }}%) − inverter annual consumption</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Solar production:</b> {{ $kwp }} kWp × {{ $c['sun_hours'] }} hrs × 365 days = {{ $nf($est['gross_kwh']) }} kWh.</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Performance ratio ({{ $nf($est['performance_ratio'] * 100) }}%):</b> {{ $nf($est['gross_kwh']) }} kWh × {{ $nf($est['performance_ratio'] * 100) }}% = {{ $nf($est['net_kwh']) }} kWh. Real production is lower than the ideal figure because of the weather, the rainy season, the panels' temperature coefficient (hot panels produce less in the summer months), dust, and cable and inverter conversion losses.</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Inverter annual consumption:</b> {{ $c['inverter_w'] }} W × 24 hrs × 365 days = {{ $nf($est['inverter_kwh']) }} kWh (the exact figure is in the inverter's datasheet).</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $nf($est['net_kwh']) }} kWh − {{ $nf($est['inverter_kwh']) }} kWh = <b class="text-steel-950">{{ $nf($est['annual_kwh']) }} kWh a year</b>, about {{ $nf($est['annual_kwh'] / 12) }} kWh a month.</p>
                <p class="mt-3 text-sm text-steel-600">{{ $c['sun_hours'] }} peak sun hours means the sunlight of a whole day is equal to {{ $c['sun_hours'] }} hours of full sun (1,000 W per m²). Sunny months produce more, rainy months less.</p>
            </section>

            <section id="coverage" aria-labelledby="h-coverage" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-coverage" class="text-xl font-bold text-steel-950">PV system coverage</h3>
                <p class="mt-3 text-steel-700">How much of your yearly electricity use the system covers. Your annual consumption is on your Meralco bills: add up the kWh of the last 12 months.</p>
                <div class="{{ $formula }}"><b>Formula:</b> PV system coverage = PV system annual production ÷ annual consumption</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package</b> covers 100% of a home that uses about {{ $nf(round($est['annual_kwh'] / 12, -1)) }} kWh a month ({{ $nf($est['annual_kwh']) }} kWh a year), about ₱{{ $nf(round($est['annual_kwh'] / 12 * $c['tariff'], -2)) }} a month at Meralco's current rate.</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Example:</b> if your home uses {{ $nf(round($est['annual_kwh'], -3)) }} kWh a year: {{ $nf($est['annual_kwh']) }} kWh ÷ {{ $nf(round($est['annual_kwh'], -3)) }} kWh = {{ $nf($est['annual_kwh'] / max(1, round($est['annual_kwh'], -3)), 3) }}, or about {{ $nf(min(100, 100 * $est['annual_kwh'] / max(1, round($est['annual_kwh'], -3)))) }}%.</p>
            </section>

            <section id="co2" aria-labelledby="h-co2" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-co2" class="text-xl font-bold text-steel-950">CO₂ emissions avoided: {{ $nf($est['co2']) }} kg a year</h3>
                <p class="mt-3 text-steel-700">Every kWh from your panels is a kWh the power plants do not have to generate.</p>
                <div class="{{ $formula }}"><b>Formula:</b> CO₂ avoided = annual production × {{ $c['co2_per_kwh'] }} kg per kWh</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $nf($est['annual_kwh']) }} kWh × {{ $c['co2_per_kwh'] }} kg = <b class="text-steel-950">{{ $nf($est['co2'], 2) }} kg</b>, or {{ $nf($est['co2'] / 1000, 2) }} tons a year.</p>
            </section>

            <h2 class="text-2xl font-extrabold text-steel-950">Financial analysis</h2>

            <section id="return" aria-labelledby="h-return" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-return" class="text-xl font-bold text-steel-950">Internal rate of return (IRR): {{ $hasPrice && $est['irr'] !== null ? $nf($est['irr'] * 100, 2).'%' : 'with the quotation' }}</h3>
                <p class="mt-3 text-steel-700">The yearly interest rate your investment earns. Think of the package price as money put in the bank: the IRR is the interest rate that would pay you the same savings every year for the {{ $c['years'] }}-year assessment period.</p>
                <div class="{{ $formula }}"><b>Step 1, annual cash flow</b> = annual production × grid tariff<br><b>Step 2, quick estimate</b> = annual cash flow ÷ total investment cost<br><b>Step 3, IRR</b> = the rate r where total investment cost = Σ annual cash flow ÷ (1 + r)<sup>t</sup>, for t = 1 to {{ $c['years'] }} years</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Annual cash flow:</b> {{ $nf($est['annual_kwh']) }} kWh × ₱{{ $nf($c['tariff'], 4) }} ({{ $c['tariff_label'] }}) = ₱{{ $nf($est['cash_flow'], 2) }} a year, about ₱{{ $nf($est['cash_flow'] / 12) }} a month.</p>
                @if ($hasPrice)
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">Quick estimate:</b> ₱{{ $nf($est['cash_flow'], 2) }} ÷ ₱{{ $nf($est['price'], 2) }} = {{ $nf($est['yearly_return'] * 100, 2) }}% a year.</p>
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">IRR over {{ $c['years'] }} years:</b> <b class="text-steel-950">{{ $est['irr'] !== null ? $nf($est['irr'] * 100, 2).'%' : '—' }}</b>. It is a little lower than the quick estimate because it counts the {{ $c['years'] }} years as the whole life of the investment; the longer the period, the closer the two figures are.</p>
                @else
                    <p class="mt-3 text-steel-700">This package does not have a published price yet; the IRR is worked out in your quotation.</p>
                @endif
            </section>

            <section id="payback" aria-labelledby="h-payback" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-payback" class="text-xl font-bold text-steel-950">Amortization period (ROI): {{ $hasPrice ? $nf($est['payback'], 1).' years' : 'with the quotation' }}</h3>
                <p class="mt-3 text-steel-700">How many years the savings take to pay back the investment.</p>
                <div class="{{ $formula }}"><b>Formula:</b> amortization period = total investment cost ÷ annual cash flow</div>
                @if ($hasPrice)
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> ₱{{ $nf($est['price'], 2) }} ÷ ₱{{ $nf($est['cash_flow'], 2) }} = <b class="text-steel-950">{{ $nf($est['payback'], 1) }} years</b>.</p>
                @else
                    <p class="mt-3 text-steel-700">This package does not have a published price yet; the amortization period is worked out in your quotation.</p>
                @endif
                <p class="mt-3 text-sm text-steel-600">This assumes you use the solar power yourself. Power exported to the grid through net metering is credited at a lower rate, so a home that uses less than the system produces pays back more slowly.</p>
            </section>

            <section id="cost" aria-labelledby="h-cost" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h3 id="h-cost" class="text-xl font-bold text-steel-950">Electricity production cost: {{ $hasPrice ? '₱'.$nf($est['cost_per_kwh'], 2).' per kWh' : 'with the quotation' }}</h3>
                <p class="mt-3 text-steel-700">What each kWh of your own solar electricity costs over the {{ $c['years'] }}-year assessment period.</p>
                <div class="{{ $formula }}"><b>Formula:</b> production cost = total investment cost ÷ (assessment period × annual production)</div>
                @if ($hasPrice)
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $c['years'] }} years × {{ $nf($est['annual_kwh']) }} kWh = {{ $nf($c['years'] * $est['annual_kwh']) }} kWh. ₱{{ $nf($est['price']) }} ÷ {{ $nf($c['years'] * $est['annual_kwh']) }} = <b class="text-steel-950">₱{{ $nf($est['cost_per_kwh'], 2) }} per kWh</b>, compared with ₱{{ $nf($c['tariff'], 2) }} per kWh from Meralco.</p>
                @else
                    <p class="mt-3 text-steel-700">This package does not have a published price yet; the production cost is worked out in your quotation.</p>
                @endif
            </section>

            <section id="basis" aria-labelledby="h-basis" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-basis" class="text-xl font-bold text-steel-950">Values used</h2>
                <ul class="mt-3 space-y-2 text-steel-700">
                    <li><b class="text-steel-950">Total investment cost:</b> {{ $hasPrice ? '₱'.$nf($est['price']).' (package price: supply, installation and commissioning, VAT exclusive)' : 'not published yet' }}.</li>
                    <li><b class="text-steel-950">Grid tariff:</b> ₱{{ $nf($c['tariff'], 4) }} per kWh, {{ $c['tariff_label'] }}.</li>
                    <li><b class="text-steel-950">Peak sun hours:</b> {{ $c['sun_hours'] }} hours a day.</li>
                    <li><b class="text-steel-950">Performance ratio:</b> {{ $nf($est['performance_ratio'] * 100) }}% of the ideal PV production (weather, temperature, rainy season and losses).</li>
                    <li><b class="text-steel-950">Inverter consumption:</b> {{ $c['inverter_w'] }} W, 24 hours a day.</li>
                    <li><b class="text-steel-950">Assessment period:</b> {{ $c['years'] }} years.</li>
                    <li><b class="text-steel-950">CO₂ factor:</b> {{ $c['co2_per_kwh'] }} kg per kWh.</li>
                    <li><b class="text-steel-950">Module:</b> Jinko Solar Tiger Neo {{ $panelW }}W, {{ $nf($c['panel_width'], 3) }} m × {{ $nf($c['panel_length'], 3) }} m.</li>
                </ul>
                <p class="mt-4 text-sm text-steel-600">These are estimates for planning. Actual production and savings depend on your roof, shading, weather, your electricity use and future rates. Battery replacement is not included. We confirm the design and figures after the site ocular inspection.</p>
                <p class="mt-4"><a href="/packages/{{ $pkg->slug }}" class="font-semibold text-steel-900 underline">← Back to the {{ $pkg->name }}</a></p>
            </section>
        </div>
    </x-container>
</x-site-layout>
