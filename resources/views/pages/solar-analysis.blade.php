@php
    $nf = fn ($v, $d = 0) => number_format((float) $v, $d);
    $kwp = rtrim(rtrim(number_format($est['kwp'], 2), '0'), '.');
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 sm:p-8';
    $formula = 'mt-4 rounded-[var(--radius-control)] border border-steel-200 bg-steel-50 px-4 py-3 text-steel-950';
    $hasPrice = $est['price'] > 0;
    $panelW = (int) round($c['panel_kw'] * 1000);
    $year1 = 1 - $c['first_year_loss'];
    $yearN = 1 - $c['first_year_loss'] - $c['yearly_loss'] * ($c['years'] - 1);
@endphp
<x-site-layout :title="$pkg->name.' – Solar PV analysis'" :path="'/packages/'.$pkg->slug.'/solar-analysis'" :reviews-above-footer="false"
    :description="'How the estimated production, production cost, payback, array surface and CO2 savings of the '.$pkg->name.' are calculated.'">
    <div class="border-b border-steel-200 bg-steel-50">
        <x-container class="py-8 sm:py-10">
            <x-breadcrumbs :items="[['href' => '/', 'label' => 'Home'], ['href' => '/packages', 'label' => 'Packages'], ['href' => '/packages/'.$pkg->slug, 'label' => $pkg->name], ['label' => 'Solar PV analysis']]" />
            <h1 class="mt-6 max-w-3xl text-3xl font-extrabold text-steel-950 sm:text-4xl">{{ $pkg->name }}: how the figures are calculated</h1>
            <p class="mt-3 max-w-2xl text-lg text-steel-600">Each figure in the Solar PV System Overview, with the formula, this package's numbers worked out step by step, and where the assumptions come from.</p>
        </x-container>
    </div>

    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-3xl space-y-8" data-solar-analysis>

            <nav aria-label="Figures on this page" class="{{ $card }}">
                <h2 class="text-lg font-bold text-steel-950">Summary</h2>
                <dl class="mt-3 divide-y divide-steel-200">
                    @foreach ([
                        ['production', 'Estimated annual production', $nf($est['annual_kwh']).' kWh'],
                        ['output', 'PV system output', $kwp.' kWp'],
                        ['cost', 'Electricity production cost', $hasPrice ? '₱'.$nf($est['cost_per_kwh'], 2).' /kWh' : 'With the quotation'],
                        ['payback', 'Amortization period (ROI)', $hasPrice ? $nf($est['payback_low'], 1).' – '.$nf($est['payback_high'], 1).' years' : 'With the quotation'],
                        ['surface', 'PV array surface', $nf($est['area']).' m²'],
                        ['co2', 'CO₂ emissions avoided', $nf($est['co2']).' kg/year'],
                    ] as [$id, $label, $value])
                        <div class="flex items-center justify-between gap-4 py-2">
                            <dt><a href="#{{ $id }}" class="font-semibold text-steel-900 underline">{{ $label }}</a></dt>
                            <dd class="text-right font-semibold text-steel-950 tabular">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </nav>

            <section id="output" aria-labelledby="h-output" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-output" class="text-2xl font-bold text-steel-950">1. PV system output: {{ $kwp }} kWp</h2>
                <p class="mt-3 text-steel-700">The output is the total rated power of the solar panels, in kilowatt-peak (kWp): the power they deliver under standard test conditions (1,000 W of sunlight per m² at 25 °C). It is the size of the solar PV array, not of the inverter.</p>
                <div class="{{ $formula }}"><b>Formula:</b> output (kWp) = number of panels × panel power (kW)</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $est['panels'] }} panels × {{ $panelW }} W = {{ $nf($est['panels'] * $panelW) }} W = <b class="text-steel-950">{{ $kwp }} kWp</b> (Jinko Solar Tiger Neo 650W bifacial).</p>
            </section>

            <section id="production" aria-labelledby="h-production" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-production" class="text-2xl font-bold text-steel-950">2. Estimated annual production: {{ $nf($est['annual_kwh']) }} kWh</h2>
                <p class="mt-3 text-steel-700">How much electricity the panels produce in a year depends on how much sunlight reaches them and on the losses in a real system (heat, dust, wiring, inverter). This is expressed as the <b class="text-steel-950">specific yield</b>: kWh produced per kWp per year.</p>
                <div class="{{ $formula }}"><b>Formula:</b> annual production (kWh) = output (kWp) × specific yield (kWh per kWp per year)</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Specific yield used: {{ $nf($c['yield']) }} kWh per kWp per year.</b> The Global Solar Atlas gives a global horizontal irradiation of about 1,824.5 kWh per m² a year for Cavite. A well-installed system turns about 75% of that into electricity (its performance ratio), which gives roughly 1,370 kWh per kWp. We round down to {{ $nf($c['yield']) }} to stay on the safe side.</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $kwp }} kWp × {{ $nf($c['yield']) }} = <b class="text-steel-950">{{ $nf($est['annual_kwh']) }} kWh a year</b>, about {{ $nf($est['annual_kwh'] / 12) }} kWh a month or {{ $nf($est['annual_kwh'] / 365, 1) }} kWh a day on average. Summer months produce more and rainy months less.</p>
                <p class="mt-3 text-sm text-steel-600">The bifacial panels can produce some extra power from their back side; that extra is not counted here.</p>
            </section>

            <section id="cost" aria-labelledby="h-cost" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-cost" class="text-2xl font-bold text-steel-950">3. Electricity production cost: {{ $hasPrice ? '₱'.$nf($est['cost_per_kwh'], 2).' per kWh' : 'with the quotation' }}</h2>
                <p class="mt-3 text-steel-700">What each kWh of solar electricity costs you over the life of the panels: the package price divided by everything the system produces in {{ $c['years'] }} years.</p>
                <div class="{{ $formula }}"><b>Formula:</b> production cost (₱/kWh) = package price ÷ (annual production × lifetime factor)</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Lifetime factor: {{ $nf($est['life_factor'], 2) }}.</b> Panels lose a little output every year. Following the Jinko warranty, we take {{ $nf($c['first_year_loss'] * 100) }}% less in year 1 and {{ $nf($c['yearly_loss'] * 100, 2) }}% less each year after: year 1 produces {{ $nf($year1 * 100) }}% of the first-year estimate, year {{ $c['years'] }} produces {{ $nf($yearN * 100, 1) }}%. Adding the {{ $c['years'] }} years together gives {{ $nf($est['life_factor'], 2) }} times the annual production.</p>
                @if ($hasPrice)
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $nf($est['annual_kwh']) }} kWh × {{ $nf($est['life_factor'], 2) }} = {{ $nf($est['annual_kwh'] * $est['life_factor']) }} kWh in {{ $c['years'] }} years. ₱{{ $nf($est['price']) }} ÷ {{ $nf($est['annual_kwh'] * $est['life_factor']) }} kWh = <b class="text-steel-950">₱{{ $nf($est['cost_per_kwh'], 2) }} per kWh</b>, compared with ₱{{ $nf($c['tariff'], 2) }} per kWh from Meralco.</p>
                @else
                    <p class="mt-3 text-steel-700">This package does not have a published price yet, so the cost per kWh is worked out in your quotation.</p>
                @endif
                <p class="mt-3 text-sm text-steel-600">Not included: battery replacement during those {{ $c['years'] }} years, maintenance and financing costs.</p>
            </section>

            <section id="payback" aria-labelledby="h-payback" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-payback" class="text-2xl font-bold text-steel-950">4. Amortization period (ROI): {{ $hasPrice ? $nf($est['payback_low'], 1).' – '.$nf($est['payback_high'], 1).' years' : 'with the quotation' }}</h2>
                <p class="mt-3 text-steel-700">How many years the electricity savings take to pay back the package price (simple payback).</p>
                <div class="{{ $formula }}"><b>Formula:</b> payback (years) = package price ÷ yearly savings</div>
                <p class="mt-3 text-steel-700">The savings depend on how much of the solar power you use yourself:</p>
                <ul class="mt-2 space-y-2 text-steel-700">
                    <li><b class="text-steel-950">Shorter payback, all solar power used at home:</b> every kWh replaces a kWh you would buy from Meralco at ₱{{ $nf($c['tariff'], 4) }} ({{ $c['tariff_label'] }}). Savings = {{ $nf($est['annual_kwh']) }} kWh × ₱{{ $nf($c['tariff'], 4) }} = ₱{{ $nf($est['full_savings']) }} a year (₱{{ $nf($est['full_savings'] / 12) }} a month).</li>
                    <li><b class="text-steel-950">Longer payback, {{ $nf($c['self_use'] * 100) }}% used at home:</b> the other {{ $nf((1 - $c['self_use']) * 100) }}% goes to the grid through net metering and is credited at about the generation charge (₱{{ $nf($c['export_credit'], 4) }} per kWh). Average value = {{ $nf($c['self_use'] * 100) }}% × ₱{{ $nf($c['tariff'], 2) }} + {{ $nf((1 - $c['self_use']) * 100) }}% × ₱{{ $nf($c['export_credit'], 2) }} = ₱{{ $nf($est['mixed_rate'], 2) }} per kWh. Savings = {{ $nf($est['annual_kwh']) }} kWh × ₱{{ $nf($est['mixed_rate'], 2) }} = ₱{{ $nf($est['mixed_savings']) }} a year.</li>
                </ul>
                @if ($hasPrice)
                    <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> ₱{{ $nf($est['price']) }} ÷ ₱{{ $nf($est['full_savings']) }} = <b class="text-steel-950">{{ $nf($est['payback_low'], 1) }} years</b>; ₱{{ $nf($est['price']) }} ÷ ₱{{ $nf($est['mixed_savings']) }} = <b class="text-steel-950">{{ $nf($est['payback_high'], 1) }} years</b>.</p>
                @else
                    <p class="mt-3 text-steel-700">This package does not have a published price yet, so the payback is worked out in your quotation.</p>
                @endif
                <p class="mt-3 text-sm text-steel-600">Your savings can only be as high as what you use: a household that uses less electricity than the system produces exports more and pays back more slowly. Rate increases would shorten the payback; battery replacement is not included.</p>
            </section>

            <section id="surface" aria-labelledby="h-surface" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-surface" class="text-2xl font-bold text-steel-950">5. PV array surface: {{ $nf($est['area']) }} m²</h2>
                <p class="mt-3 text-steel-700">The area covered by the solar panels themselves.</p>
                <div class="{{ $formula }}"><b>Formula:</b> array surface (m²) = number of panels × panel length × panel width</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> one Jinko 650W panel measures 2.382 m × 1.134 m = {{ $nf($c['panel_area'], 2) }} m². {{ $est['panels'] }} panels × {{ $nf($c['panel_area'], 2) }} m² = <b class="text-steel-950">{{ $nf($est['area']) }} m²</b>.</p>
                <p class="mt-3 text-sm text-steel-600">Your roof needs a little more than this for the gaps between rows, walkways and clearance from the roof edges. We check this during the site visit.</p>
            </section>

            <section id="co2" aria-labelledby="h-co2" class="{{ $card }}" style="scroll-margin-top: 7rem">
                <h2 id="h-co2" class="text-2xl font-bold text-steel-950">6. CO₂ emissions avoided: {{ $nf($est['co2']) }} kg a year</h2>
                <p class="mt-3 text-steel-700">Every kWh of solar electricity is a kWh the power plants on the grid do not have to generate. The grid emission factor says how much CO₂ the grid releases per kWh.</p>
                <div class="{{ $formula }}"><b>Formula:</b> CO₂ avoided (kg/year) = annual production (kWh) × grid emission factor (kg CO₂ per kWh)</div>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">Emission factor used: {{ $nf($c['co2_per_kwh'], 4) }} kg per kWh ({{ $nf($c['co2_per_kwh'] * 1000) }} g per kWh)</b>, the Department of Energy's combined-margin factor for solar projects on the Luzon-Visayas grid.</p>
                <p class="mt-3 text-steel-700"><b class="text-steel-950">This package:</b> {{ $nf($est['annual_kwh']) }} kWh × {{ $nf($c['co2_per_kwh'], 4) }} = <b class="text-steel-950">{{ $nf($est['co2']) }} kg of CO₂ a year</b>, about {{ $nf($est['co2'] * $est['life_factor'] / 1000) }} tonnes over {{ $c['years'] }} years.</p>
            </section>

            <section aria-labelledby="h-sources" class="{{ $card }}">
                <h2 id="h-sources" class="text-2xl font-bold text-steel-950">Assumptions and sources</h2>
                <ul class="mt-3 space-y-2 text-steel-700">
                    <li><b class="text-steel-950">Electricity rate:</b> ₱{{ $nf($c['tariff'], 4) }} per kWh, {{ $c['tariff_label'] }}.</li>
                    <li><b class="text-steel-950">Net metering credit:</b> about ₱{{ $nf($c['export_credit'], 4) }} per kWh (Meralco generation charge, January 2026).</li>
                    <li><b class="text-steel-950">Sunlight:</b> Global Solar Atlas (World Bank / Solargis), global horizontal irradiation for Cavite, about 1,824.5 kWh per m² a year.</li>
                    <li><b class="text-steel-950">Panel ageing:</b> Jinko Tiger Neo linear power warranty: at most 1% loss in year 1, then 0.35% a year.</li>
                    <li><b class="text-steel-950">Grid emission factor:</b> Department of Energy, National Grid Emission Factor, Luzon-Visayas grid, combined margin for wind and solar ({{ $nf($c['co2_per_kwh'], 4) }} t CO₂ per MWh).</li>
                    <li><b class="text-steel-950">Package price:</b> {{ $hasPrice ? '₱'.$nf($est['price']).', supply, installation and commissioning, VAT exclusive' : 'not published yet' }}.</li>
                </ul>
                <p class="mt-4 text-sm text-steel-600">These are estimates for planning. Actual production and savings depend on your roof direction and tilt, shading, weather, your electricity use and future rates. We confirm the design and figures after the site ocular inspection.</p>
                <p class="mt-4"><a href="/packages/{{ $pkg->slug }}" class="font-semibold text-steel-900 underline">← Back to the {{ $pkg->name }}</a></p>
            </section>
        </div>
    </x-container>
</x-site-layout>
