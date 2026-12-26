@php
    use App\Support\SolarCalculator as Calc;
    use App\Support\Site;
    use App\Support\Ui;
    $field = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base text-steel-900 focus:border-steel-900';
    $label = 'mb-1 block text-sm font-semibold text-steel-900';
    $hint = 'mt-1 text-sm text-steel-600';
    $n = fn ($v, $dp = 1) => Calc::num((float) $v, $dp);
    $plain = fn ($x) => rtrim(rtrim(number_format((float) $x, 2, '.', ''), '0'), '.');
    $r = $result;
    $quoteHref = '/contact?'.http_build_query(array_merge(request()->query(), ['from' => 'calculator'])).'#quote';
    $typeIcons = [
        'grid' => '<svg viewBox="0 0 54 54" aria-hidden="true"><rect x="3" y="20" width="27" height="18" rx="2" fill="#2b3a52"/><path d="M3 26h27M3 32h27M12 20v18M21 20v18" stroke="#7d8da6"/><path d="M42 8l-6 38M42 8l6 38M37 24h10M38 16h8" stroke="#333f4f" stroke-width="2" fill="none"/></svg>',
        'hybrid' => '<svg viewBox="0 0 54 54" aria-hidden="true"><rect x="2" y="18" width="25" height="16" rx="2" fill="#2b3a52"/><path d="M2 24h25M2 29h25M10 18v16M18 18v16" stroke="#7d8da6"/><rect x="32" y="14" width="18" height="28" rx="3" fill="#fff" stroke="#333f4f" stroke-width="2"/><rect x="36" y="30" width="10" height="8" rx="1" fill="#ffb004"/><rect x="36" y="22" width="10" height="6" rx="1" fill="#ffb004"/><path d="M38 9h6" stroke="#333f4f" stroke-width="3"/></svg>',
        'offgrid' => '<svg viewBox="0 0 54 54" aria-hidden="true"><circle cx="14" cy="13" r="6" fill="#ffb004"/><path d="M14 2v4M14 20v4M3 13h4M21 13h4" stroke="#ffb004" stroke-width="2"/><path d="M30 30l12-10 12 10v18H30z" fill="#fff" stroke="#333f4f" stroke-width="2"/><rect x="6" y="32" width="16" height="17" rx="2" fill="#fff" stroke="#333f4f" stroke-width="2"/><rect x="9" y="40" width="10" height="6" fill="#ffb004"/></svg>',
    ];
    $profileIcons = [
        70 => '<svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="8" fill="#ffb004"/><path d="M17 3v4M17 27v4M3 17h4M27 17h4" stroke="#ffb004" stroke-width="2"/></svg>',
        50 => '<svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="12" cy="13" r="6" fill="#ffb004"/><path d="M22 27a7 7 0 1 1 6-10 6 6 0 0 0-6 10z" fill="#333f4f"/></svg>',
        30 => '<svg viewBox="0 0 34 34" aria-hidden="true"><path d="M22 29a11 11 0 1 1 7-17 9 9 0 0 0-7 17z" fill="#333f4f"/></svg>',
    ];
@endphp
<x-site-layout title="PV System Calculator" path="/pv-calculator" :reviews-above-footer="false" description="Estimate the solar panels, inverter and battery your home or business needs from your monthly electricity bill or appliance list, then request a JFL Solar quotation.">
    <x-slot:head>
        <style>
            /* same blueprint-grid background as the home page Solar PV System Plans section */
            section[aria-labelledby="calc-title"] { background-color: #e3e7ec; background-image: linear-gradient(rgba(51,63,79,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(51,63,79,.06) 1px, transparent 1px); background-size: 48px 48px; }
            @media print { section[aria-labelledby="calc-title"] { background: #fff !important; } }
            .calc-card { border: 1px solid var(--color-steel-200); border-radius: 1.1rem; background: #fff; padding: 1.25rem; box-shadow: 0 1px 2px rgb(16 24 40 / .04); min-width: 0; }
            @media (min-width: 640px) { .calc-card { padding: 1.75rem 1.9rem; } }
            .calc-step { display: flex; align-items: center; gap: .75rem; font-size: 1.35rem; font-weight: 800; color: var(--color-steel-950); }
            .calc-step-n { display: inline-flex; flex: 0 0 2.1rem; height: 2.1rem; align-items: center; justify-content: center; border-radius: 999px; background: var(--color-gold-500); color: var(--color-steel-950); font-weight: 800; font-size: 1rem; }
            .calc-pad { margin-left: 0; }
            @media (min-width: 640px) { .calc-pad { margin-left: 2.85rem; } }
            .calc-opt { display: flex; gap: .85rem; align-items: flex-start; cursor: pointer; border: 1.5px solid var(--color-steel-200); border-radius: 1rem; background: #fff; padding: 1rem; height: 100%; }
            .calc-opt:hover { border-color: var(--color-steel-500); }
            .calc-opt:has(input:checked) { border-color: var(--color-gold-600); background: var(--color-gold-50); box-shadow: inset 0 0 0 1px var(--color-gold-600); }
            .calc-opt:has(input:focus-visible) { outline: 3px solid var(--color-steel-900); outline-offset: 2px; }
            .calc-opt input { position: absolute; opacity: 0; width: 1px; height: 1px; }
            .calc-opt svg { flex: 0 0 3.2rem; width: 3.2rem; height: 3.2rem; }
            .calc-opt.sm svg { flex-basis: 2.1rem; width: 2.1rem; height: 2.1rem; }
            .calc-badge { display: inline-block; margin-left: .35rem; border-radius: 999px; background: var(--color-steel-950); color: #fff; font-size: .7rem; font-weight: 700; padding: .1rem .5rem; vertical-align: .15rem; }
            .calc-seg { display: inline-flex; gap: .25rem; border-radius: .8rem; background: var(--color-steel-100); padding: .25rem; }
            .calc-seg label { display: inline-flex; align-items: center; min-height: 2.6rem; padding: 0 1rem; cursor: pointer; border-radius: .6rem; font-weight: 700; color: var(--color-steel-700); }
            .calc-seg label:has(input:checked) { background: #fff; color: var(--color-steel-950); box-shadow: 0 1px 3px rgb(0 0 0 / .12); }
            .calc-seg label:has(input:focus-visible) { outline: 3px solid var(--color-gold-500); }
            .calc-seg input { position: absolute; opacity: 0; width: 1px; height: 1px; }
            .calc-bill-num { display: flex; align-items: baseline; gap: .35rem; }
            .calc-bill-num span { font-size: 2.4rem; font-weight: 800; color: var(--color-steel-950); line-height: 1; }
            .calc-bill-num input { width: 9.5rem; font-size: 2.4rem; font-weight: 800; color: var(--color-steel-950); border: 0; border-bottom: 2px dashed var(--color-steel-300); background: transparent; padding: 0; line-height: 1.1; }
            .calc-bill-num input:focus { outline: none; border-bottom-color: var(--color-gold-600); }
            .calc-range { -webkit-appearance: none; appearance: none; width: 100%; height: .6rem; border-radius: 999px; margin: 1.1rem 0 .4rem; background: linear-gradient(90deg, var(--color-gold-500) 0 var(--fill, 25%), var(--color-steel-200) var(--fill, 25%) 100%); cursor: pointer; }
            .calc-range::-webkit-slider-thumb { -webkit-appearance: none; width: 1.6rem; height: 1.6rem; border-radius: 999px; background: #fff; border: 4px solid var(--color-gold-600); box-shadow: 0 2px 6px rgb(0 0 0 / .2); }
            .calc-range::-moz-range-thumb { width: 1.2rem; height: 1.2rem; border-radius: 999px; background: #fff; border: 4px solid var(--color-gold-600); }
            .calc-range:focus-visible { outline: 3px solid var(--color-steel-900); outline-offset: 4px; }
            .calc-table input { min-height: 2.5rem; width: 4.5rem; border: 1px solid var(--color-steel-400); border-radius: var(--radius-control); padding: 0 .5rem; font-variant-numeric: tabular-nums; }
            .calc-table input.calc-name { width: 11rem; }
            .calc-table th, .calc-table td { padding: .4rem .5rem; text-align: left; vertical-align: middle; }
            .js [data-mode-panel][hidden] { display: none; }
            .calc-more > summary { list-style: none; cursor: pointer; font-weight: 700; color: var(--color-steel-900); min-height: 2.75rem; display: inline-flex; align-items: center; gap: .4rem; }
            .calc-more > summary::-webkit-details-marker { display: none; }
            .calc-more > summary::after { content: "▾"; font-size: .8rem; transition: transform .2s; }
            .calc-more[open] > summary::after { transform: rotate(180deg); }
            /* results */
            .calc-results { border-radius: 1.4rem; color: #fff; padding: 1.5rem; background: radial-gradient(90% 70% at 100% 0%, rgb(255 176 4 / .2), transparent 60%), var(--color-steel-950); border-top: 5px solid var(--color-gold-500); box-shadow: 0 24px 50px -24px rgb(15 23 42 / .6); }
            @media (min-width: 640px) { .calc-results { padding: 2.25rem 2.4rem; } }
            .calc-flow { display: grid; gap: .75rem; margin-top: 1.75rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .calc-node { position: relative; text-align: center; border-radius: 1rem; background: rgb(255 255 255 / .06); border: 1px solid rgb(255 255 255 / .13); padding: 1rem .75rem; }
            .calc-node svg { display: block; margin: 0 auto; height: 3.6rem; width: 100%; }
            .calc-node b { display: block; margin-top: .5rem; font-size: 1.15rem; }
            .calc-node span { display: block; margin-top: .15rem; font-size: .82rem; color: var(--color-steel-300); }
            @media (min-width: 900px) {
                .calc-flow { grid-template-columns: repeat(var(--nodes, 4), minmax(0, 1fr)); gap: 2.4rem; }
                .calc-node + .calc-node::before { content: ""; position: absolute; left: -2.15rem; top: 50%; width: 1.9rem; height: 2px; background: repeating-linear-gradient(90deg, var(--color-gold-500) 0 7px, transparent 7px 12px); }
                .calc-node + .calc-node::after { content: ""; position: absolute; left: -.55rem; top: calc(50% - 5px); border: 6px solid transparent; border-left-color: var(--color-gold-500); }
            }
            .calc-stats { display: grid; gap: .75rem; margin-top: 1.25rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            @media (min-width: 900px) { .calc-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
            .calc-stat { border-radius: 1rem; background: #fff; color: var(--color-steel-950); padding: 1rem 1.1rem; }
            .calc-stat p { margin: 0; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--color-steel-600); }
            .calc-stat b { display: block; margin-top: .25rem; font-size: 1.6rem; line-height: 1.15; font-variant-numeric: tabular-nums; }
            .calc-stat span { font-size: .82rem; color: var(--color-steel-600); }
            .calc-stat.hi { background: var(--color-gold-500); }
            .calc-stat.hi p, .calc-stat.hi span { color: #5a3d00; }
            .calc-two { display: grid; gap: 1rem; margin-top: 1rem; grid-template-columns: minmax(0, 1fr); }
            @media (min-width: 900px) { .calc-two { grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); } }
            .calc-box { border-radius: 1rem; background: rgb(255 255 255 / .06); border: 1px solid rgb(255 255 255 / .13); padding: 1.25rem; }
            .calc-bars { display: flex; align-items: flex-end; gap: 2.5rem; height: 10rem; margin-top: 2rem; padding: 0 .5rem; border-bottom: 1px solid rgb(255 255 255 / .25); }
            .calc-bars div { position: relative; flex: 1; border-radius: .4rem .4rem 0 0; background: var(--color-gold-500); min-height: 4px; }
            .calc-bars div.now { background: #6b7789; }
            .calc-bars em { position: absolute; top: -1.4rem; left: 0; right: 0; text-align: center; font-style: normal; font-size: .85rem; font-weight: 700; color: #fff; }
            .calc-barlab { display: flex; gap: 2.5rem; padding: .4rem .5rem 0; font-size: .8rem; color: var(--color-steel-300); }
            .calc-barlab span { flex: 1; text-align: center; }
            .calc-pkg { border-radius: 1rem; background: #fff; color: var(--color-steel-950); padding: 1.25rem; }
            .calc-pkg .calc-tag { font-size: .72rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #a16207; }
            /* results sit straight on the light grid background: no dark box */
            .calc-results { color: var(--color-steel-950) !important; background: none !important; border: 0 !important; box-shadow: none !important; padding: 0 !important; }
            .calc-results .text-steel-300 { color: var(--color-steel-600) !important; }
            .calc-results .text-gold-400 { color: #a16207 !important; }
            .calc-results .text-white { color: var(--color-steel-950) !important; }
            .calc-results .calc-node, .calc-results .calc-box { background: #fff; border: 1px solid var(--color-steel-200); box-shadow: 0 6px 18px -10px rgb(31 39 51 / .25); }
            .calc-results .calc-node span { color: var(--color-steel-600); }
            .calc-results .calc-stat, .calc-results .calc-pkg { border: 1px solid var(--color-steel-200); box-shadow: 0 6px 18px -10px rgb(31 39 51 / .25); }
            .calc-results .calc-stat.hi { border-color: var(--color-gold-500); }
            .calc-results .calc-bars { border-bottom-color: var(--color-steel-300); }
            .calc-results .calc-bars em { color: var(--color-steel-950); }
            .calc-results .calc-bars div.now { background: #9aa5b4; }
            .calc-results .calc-barlab { color: var(--color-steel-600); }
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
                .calc-inputs, .calc-results [data-print] { display: none !important; }
                section[aria-labelledby="calc-title"] { padding: 0 !important; }
                .calc-results { background: #fff !important; color: #111827 !important; border: 1px solid #d1d5db; padding: 16px !important; box-shadow: none !important; }
                .calc-results *, .calc-stat, .calc-pkg { color: #111827 !important; border-color: #d1d5db !important; }
                .calc-node, .calc-box, .calc-stat, .calc-stat.hi, .calc-pkg { background: #fff !important; border: 1px solid #d1d5db !important; }
                .calc-node svg, .calc-bars, .calc-barlab, .calc-node::before, .calc-node::after { display: none !important; }
                .calc-flow, .calc-stats { grid-template-columns: repeat(4, 1fr) !important; gap: 8px !important; }
                .calc-two { grid-template-columns: 1fr 1fr !important; }
                .calc-print-foot { break-inside: avoid; page-break-inside: avoid; }
            }
        </style>
    </x-slot:head>

    <x-page-hero eyebrow="PV System Calculator" title="How much solar do you need?"
        intro="Answer two quick questions. We'll size your panels, inverter and battery, and show what you could save."
        image="/images/calculator-crew-1280.jpg" srcset="/images/calculator-crew-640.jpg 640w, /images/calculator-crew-960.jpg 960w, /images/calculator-crew-1280.jpg 1280w"
        imageAlt="Two JFL Solar technicians in hard hats installing solar panels on a metal rooftop at sunset" focus="55% 45%" :flip="true" />

    {{-- Printed estimate only: logo header (the photo banner is hidden when printing). --}}
    <div class="calc-print-only" style="font-family:Arial,Helvetica,sans-serif;color:#111827;padding:0 0 4px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border-bottom:3px solid #f59e0b;">
            <tr><td style="padding:0 0 12px;vertical-align:middle;"><img src="/brand/jfl-renewables-logo-272.png" width="190" height="56" alt="{{ Site::NAME }}" style="display:block;width:190px;height:auto;border:0;"></td></tr>
        </table>
        <h1 style="margin:12px 0 2px;font-size:22px;">PV System Estimate</h1>
        <p style="margin:0;font-size:14px;color:#4b5563;">Date: {{ now()->timezone('Asia/Manila')->format('j F Y') }}</p>
    </div>

    <x-section labelledby="calc-title">
        <h2 id="calc-title" class="sr-only">Calculator</h2>
        <form action="/pv-calculator#results" method="get" class="calc-inputs space-y-6" data-calc-form>
            {{-- 1. System type --}}
            <fieldset class="calc-card">
                <legend class="sr-only">1. Choose a system type</legend>
                <p class="calc-step" aria-hidden="true"><span class="calc-step-n">1</span>Choose a system type</p>
                <p class="calc-pad mt-1 text-steel-600">Not sure? Hybrid suits most homes that want backup during brownouts.</p>
                <div class="mt-5 grid gap-3 md:grid-cols-3">
                    @foreach (Calc::TYPES as $key => $t)
                        <label class="calc-opt">
                            <input type="radio" name="type" value="{{ $key }}" @checked($in['type'] === $key)>
                            {!! $typeIcons[$key] ?? '' !!}
                            <span><span class="block text-lg font-bold text-steel-950">{{ $t['label'] }}@if ($key === 'hybrid')<span class="calc-badge">Most popular</span>@endif</span>
                            <span class="mt-1 block text-sm text-steel-600">{{ $t['body'] }}</span></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            {{-- 2. Usage --}}
            <fieldset class="calc-card">
                <legend class="sr-only">2. How much electricity do you use?</legend>
                <p class="calc-step" aria-hidden="true"><span class="calc-step-n">2</span>How much electricity do you use?</p>
                <p class="calc-pad mt-1 text-steel-600">Slide to your average monthly bill, or list your appliances instead.</p>
                <div class="calc-pad mt-4 calc-seg" role="radiogroup" aria-label="Estimate from">
                    <label><input type="radio" name="mode" value="bill" @checked($in['mode'] === 'bill') data-mode>My monthly bill</label>
                    <label><input type="radio" name="mode" value="appliances" @checked($in['mode'] === 'appliances') data-mode>My appliances</label>
                </div>

                <div data-mode-panel="bill" class="calc-pad mt-6 space-y-6">
                    <div class="grid items-center gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
                        <div>
                            <label for="bill" class="{{ $label }}">Average monthly bill</label>
                            <div class="calc-bill-num"><span aria-hidden="true">₱</span><input id="bill" name="bill" type="number" inputmode="decimal" min="5000" max="50000" step="any" value="{{ $plain($in['bill']) }}" class="tabular" aria-describedby="bill-hint" data-bill><span class="text-base font-semibold text-steel-600" style="font-size:1rem">/ month</span></div>
                            <input type="range" min="5000" max="50000" step="500" value="{{ max(5000, min(50000, (int) $in['bill'])) }}" class="calc-range" aria-label="Average monthly bill slider" data-bill-range tabindex="-1">
                            <div class="flex justify-between text-sm text-steel-600" aria-hidden="true"><span>₱5,000</span><span>₱20,000</span><span>₱35,000</span><span>₱50,000</span></div>
                            <p id="bill-hint" class="{{ $hint }}">The total on your Meralco or electric cooperative bill. Type it, or slide.</p>
                        </div>
                        <div class="rounded-xl border border-steel-300 p-4">
                            <label for="rate" class="{{ $label }}">Electricity rate (₱ per kWh)</label>
                            <input id="rate" name="rate" type="number" inputmode="decimal" min="1" max="50" step="any" value="{{ $plain($in['rate']) }}" class="{{ $field }} tabular" aria-describedby="rate-hint">
                            <p id="rate-hint" class="{{ $hint }}">Bill total ÷ kWh used. Both are printed on your bill.</p>
                        </div>
                    </div>
                    <fieldset>
                        <legend class="{{ $label }}">When do you use the most electricity?</legend>
                        <div class="mt-2 grid gap-3 md:grid-cols-3">
                            @foreach ([50, 70, 30] as $pct)
                                @php $p = Calc::PROFILES[$pct]; @endphp
                                <label class="calc-opt sm items-center">
                                    <input type="radio" name="day" value="{{ $pct }}" @checked($in['day'] === $pct)>
                                    {!! $profileIcons[$pct] !!}
                                    <span><span class="block font-bold text-steel-950">{{ $p['label'] }}</span><span class="block text-sm text-steel-600"><span class="tabular">{{ $pct }}% day · {{ 100 - $pct }}% night</span></span></span>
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

                {{-- More options (folded away) --}}
                <details class="calc-more calc-pad mt-6">
                    <summary>More options (sun hours, panel and battery size)</summary>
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

                <div class="calc-noprint mt-6 flex flex-wrap items-center gap-3">
                    <button type="submit" class="{{ Ui::button('primary', 'lg') }}">Show my Solar PV System →</button>
                    @if ($submitted)<a href="/pv-calculator" class="{{ Ui::button('secondary', 'lg') }}">Start over</a>@else<span class="text-sm text-steel-600">Takes 2 seconds. No sign-up needed.</span>@endif
                </div>
            </fieldset>
        </form>

        {{-- Results --}}
        @if ($submitted)
            <section id="results" aria-labelledby="results-title" aria-live="polite" class="calc-results mt-10">
                <p class="text-sm font-bold tracking-wide text-gold-400 uppercase">Your estimate</p>
                @if (! $r)
                    <h2 id="results-title" class="mt-2 text-2xl font-extrabold">We need a bit more</h2>
                    <p class="mt-3 text-steel-300">Enter your monthly bill, or at least one appliance with a quantity and hours, then select Show my Solar PV System.</p>
                @else
                    <p class="calc-print-only mt-1 text-sm">
                        <strong>System type:</strong> {{ Calc::TYPES[$in['type']]['label'] }} — {{ Calc::TYPES[$in['type']]['body'] }}<br>
                        <strong>Based on:</strong> {{ $in['mode'] === 'appliances' ? 'your appliance list' : 'a monthly bill of ₱'.number_format((float) $in['bill']).' at ₱'.$plain($in['rate']).' per kWh' }}
                    </p>
                    <h2 id="results-title" class="mt-1 text-3xl font-extrabold sm:text-4xl">Your <span class="tabular">{{ $n($r['kwp'], 2) }} kWp</span> {{ Calc::TYPES[$in['type']]['label'] }} Solar PV System</h2>
                    <p class="mt-2 text-steel-300">Sized for about <span class="tabular">{{ $n($r['daily']) }} kWh</span> a day (<span class="tabular">{{ $n($r['monthly'], 0) }} kWh</span> a month){{ $in['mode'] === 'appliances' ? ' from your appliance list' : '' }}.</p>

                    @php
                        $mount = collect(\App\Support\PackageBuilder::mountingFor((int) $r['panels']));
                        $nodes = 3 + ($r['battery'] > 0 ? 1 : 0);
                    @endphp
                    <div class="calc-flow" style="--nodes: {{ $nodes }}">
                        <div class="calc-node">
                            <svg viewBox="0 0 120 64" aria-hidden="true"><g fill="#2b3a52" stroke="#7d8da6"><rect x="6" y="6" width="34" height="24" rx="2"/><rect x="43" y="6" width="34" height="24" rx="2"/><rect x="80" y="6" width="34" height="24" rx="2"/><rect x="6" y="34" width="34" height="24" rx="2"/><rect x="43" y="34" width="34" height="24" rx="2"/><rect x="80" y="34" width="34" height="24" rx="2"/></g></svg>
                            <b class="tabular">{{ $r['panels'] }} × {{ $r['panel'] }} W</b>
                            <span>Solar panels · about {{ $n($r['area'], 0) }} m² of roof</span>
                        </div>
                        <div class="calc-node">
                            <svg viewBox="0 0 120 64" aria-hidden="true"><rect x="36" y="4" width="48" height="56" rx="6" fill="#e9edf2"/><rect x="48" y="26" width="24" height="12" rx="3" fill="#1f2733"/><rect x="52" y="29" width="10" height="6" fill="#4fd1c5"/></svg>
                            <b>{{ $r['inverter']['label'] }}</b>
                            <span>{{ $in['type'] === 'grid' ? 'Grid-tied inverter' : 'Hybrid inverter, with backup output' }}</span>
                        </div>
                        @if ($r['battery'] > 0)
                            <div class="calc-node">
                                <svg viewBox="0 0 120 64" aria-hidden="true"><rect x="38" y="4" width="44" height="56" rx="5" fill="#e9edf2"/><rect x="44" y="12" width="32" height="5" rx="2" fill="#ffb004"/><circle cx="60" cy="40" r="7" fill="none" stroke="#1f2733" stroke-width="3"/></svg>
                                <b class="tabular">{{ $n($r['battery']) }} kWh</b>
                                <span>51.2V battery{{ $r['units'] > 1 ? ' · '.$r['units'].' × '.$n($r['unit']).' kWh' : '' }}{{ $r['backup'] ? ' · about '.$n(min($r['backup'], 99), 0).' hrs of evening use' : '' }}</span>
                            </div>
                        @endif
                        <div class="calc-node">
                            <svg viewBox="0 0 120 64" aria-hidden="true"><path d="M30 34L60 8l30 26v26H30z" fill="#e9edf2"/><rect x="52" y="40" width="16" height="20" fill="#ffb004"/></svg>
                            <b>Your {{ $in['type'] === 'offgrid' ? 'home, off the grid' : 'home' }}</b>
                            <span>Lights, fridge, aircon, Wi-Fi</span>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-steel-300">Mounting (suggested): {{ $mount->map(fn ($m) => $m['quantity'].' '.mb_strtolower($m['label']))->implode(' · ') }}, for a standard roof mount.</p>

                    <div class="calc-stats">
                        @if ($r['bill'] > 0)
                            <div class="calc-stat hi"><p>You save</p><b>₱{{ number_format($r['savings']) }} / mo</b><span>₱{{ number_format($r['savings'] * 12) }} a year</span></div>
                        @endif
                        @if ($price && $price['payback'])
                            <div class="calc-stat"><p>Pays for itself in</p><b>{{ $n($price['payback'][0]) }}–{{ $n($price['payback'][1]) }} yrs</b><span>then free power for 20+ years</span></div>
                        @endif
                        <div class="calc-stat"><p>Solar production</p><b>{{ $n($r['output'], 0) }} kWh</b><span>per month, estimated</span></div>
                        @if ($r['bill'] > 0)
                            <div class="calc-stat"><p>Bill covered</p><b>≈{{ round(($r['offset'] ?? 0) * 100) }}%</b><span>of your current bill</span></div>
                        @elseif ($r['battery'] > 0)
                            <div class="calc-stat"><p>Battery</p><b>{{ $n($r['battery']) }} kWh</b><span>usable storage</span></div>
                        @endif
                    </div>

                    <div class="calc-two">
                        @if ($r['bill'] > 0)
                            @php $after = max(0, $r['bill'] - $r['savings']); $afterPct = max(2, round($after / max(1, $r['bill']) * 100)); @endphp
                            <div class="calc-box">
                                <h3 class="font-bold">Your electricity bill, before and after</h3>
                                <div class="calc-bars" role="img" aria-label="Monthly bill now ₱{{ number_format($r['bill']) }}, with solar about ₱{{ number_format($after) }}">
                                    <div class="now" style="height:100%"><em>₱{{ number_format($r['bill']) }}</em></div>
                                    <div style="height:{{ $afterPct }}%"><em>≈₱{{ number_format($after) }}</em></div>
                                </div>
                                <div class="calc-barlab" aria-hidden="true"><span>Your bill now</span><span>With your Solar PV System</span></div>
                                <p class="mt-4 text-sm text-steel-300">10-year savings: about <strong class="text-white tabular">₱{{ number_format($r['savings'] * 120) }}</strong>, before any electricity price increases.</p>
                            </div>
                        @else
                            <div class="calc-box">
                                <h3 class="font-bold">What this system covers</h3>
                                <p class="mt-2 text-steel-300">Sized from your appliance list: about <span class="tabular">{{ $n($r['daily']) }} kWh</span> a day. Add your monthly bill instead to see your savings.</p>
                            </div>
                        @endif
                        <div class="calc-pkg">
                            @if ($price)
                                <p class="calc-tag">Closest package</p>
                                <a href="/packages/{{ $price['closest']->slug }}" class="mt-1 block text-lg font-bold text-steel-950 hover:underline">{{ $price['closest']->name }}</a>
                                <p class="mt-2 text-2xl font-extrabold tabular">₱{{ number_format($price['low']) }} – ₱{{ number_format($price['high']) }}</p>
                                <p class="text-sm text-steel-600">Indicative price, installed · VAT exclusive</p>
                                @if ($price['extraBattery'])
                                    <p class="mt-2 text-sm text-steel-700">Covers the panels, inverter and {{ $n($r['battery'] - $price['extraBattery']) }} kWh of battery. The extra {{ $n($price['extraBattery']) }} kWh of battery is priced on quotation.</p>
                                @endif
                            @else
                                <p class="calc-tag">Price</p>
                                <p class="mt-1 text-xl font-bold">Price on quotation</p>
                                <p class="mt-1 text-sm text-steel-600">We don't have a listed {{ Calc::TYPES[$in['type']]['short'] }} package close to this size. Talk to us for a price.</p>
                            @endif
                            @php
                                $planHref = '/services/sld-block-diagram?'.http_build_query(array_filter(['from' => 'calculator', 'type' => $in['type'], 'panels' => $r['panels'], 'panelW' => $r['panel'], 'invKw' => $r['inverter']['kw'] ?? null, 'invCount' => $r['inverter']['count'] ?? null, 'batUnit' => $r['battery'] > 0 ? $r['unit'] : null, 'batUnits' => $r['battery'] > 0 ? $r['units'] : null])).'#sld-maker';
                            @endphp
                            <div class="calc-noprint mt-4 space-y-2">
                                @if ($buildUrl)
                                    <a href="{{ $buildUrl }}" class="{{ Ui::button('primary', 'md', 'w-full') }}"><x-icon name="cart" class="size-5" /> Build This System</a>
                                    <a href="{{ $quoteHref }}" class="{{ Ui::button('secondary', 'md', 'w-full') }}">Talk to Us About This</a>
                                @else
                                    <a href="{{ $quoteHref }}" class="{{ Ui::button('primary', 'md', 'w-full') }}">Talk to Us About This</a>
                                @endif
                                <a href="{{ $planHref }}" class="{{ Ui::button('secondary', 'md', 'w-full') }}">Make Your Solar PV System Plans</a>
                                <button type="button" data-print hidden class="w-full pt-1 text-center text-sm font-semibold text-steel-900 underline">Print this estimate</button>
                            </div>
                        </div>
                    </div>
                    <p class="mt-5 text-xs text-steel-300">A planning estimate, not an offer. Your quotation follows a site assessment.</p>
                @endif
            </section>
        @endif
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
        <x-section-heading id="method-title" eyebrow="How it works" title="How we estimate your system" intro="A first-pass sizing in six steps, the same way we start before a site visit. You can change the assumptions under More options." />
        @php
            $ico = [
                'use' => '<path d="M13 3 5 14h6l-1 7 8-11h-6l1-7z" fill="#ffb004"/>',
                'panel' => '<rect x="3" y="6" width="18" height="12" rx="1.5" fill="#2b3a52"/><path d="M3 10h18M3 14h18M9 6v12M15 6v12" stroke="#7d8da6"/>',
                'inv' => '<rect x="6" y="3" width="12" height="18" rx="2" fill="#e3e7ec" stroke="#333f4f" stroke-width="1.5"/><rect x="9" y="9" width="6" height="4" rx="1" fill="#1f2733"/>',
                'bat' => '<rect x="7" y="4" width="10" height="17" rx="2" fill="#e3e7ec" stroke="#333f4f" stroke-width="1.5"/><rect x="9" y="12" width="6" height="7" rx="1" fill="#ffb004"/><path d="M10 2h4" stroke="#333f4f" stroke-width="2"/>',
                'save' => '<circle cx="12" cy="12" r="9" fill="#ffb004"/><text x="12" y="16.5" text-anchor="middle" font-size="12" font-weight="800" fill="#1f2733">₱</text>',
                'price' => '<path d="M4 12V4h8l8 8-8 8z" fill="#e3e7ec" stroke="#333f4f" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.6" fill="#333f4f"/>',
            ];
            $steps = [
                ['use', 'Your daily energy use', 'From your bill: bill ÷ rate ÷ 30 days, split into day and night use. From appliances: watts × quantity × hours, added up.', 'kWh a day'],
                ['panel', 'Solar panels', 'Energy needed ÷ (peak sun hours × efficiency), rounded up to whole panels. Battery systems add enough to recharge the battery; off-grid adds 25% for cloudy days.', 'Number of panels'],
                ['inv', 'Inverter', 'The smallest standard size that matches the panels. With an appliance list, it must also carry about 80% of them running at once.', 'kW size'],
                ['bat', 'Battery', 'Hybrid: enough to cover your evening use. Off-grid: your full daily use for the days you choose. 90% of the battery is counted as usable.', 'kWh of storage'],
                ['save', 'Savings', 'Solar first powers what you use by day. Hybrid stores the extra for the evening. Any excess is exported and credited at the lower net-metering rate.', '₱ saved a month'],
                ['price', 'Indicative price', 'Scaled from our listed packages of the same system type (price per kWp × your system size). Roof, wiring distance and site conditions can move it either way.', '₱ installed'],
            ];
        @endphp
        <style>
            .calc-how { display: grid; gap: 1rem; margin-top: 2.5rem; grid-template-columns: minmax(0, 1fr); counter-reset: how; }
            @media (min-width: 700px) { .calc-how { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
            @media (min-width: 1100px) { .calc-how { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
            .calc-how > li { position: relative; list-style: none; border-radius: 1rem; background: #fff; border: 1px solid var(--color-steel-200); padding: 1.25rem 1.25rem 1.1rem; box-shadow: 0 6px 18px -12px rgb(31 39 51 / .3); }
            .calc-how-top { display: flex; align-items: center; gap: .75rem; }
            .calc-how-ico { flex: 0 0 2.75rem; height: 2.75rem; border-radius: .8rem; background: var(--color-gold-50); display: inline-flex; align-items: center; justify-content: center; }
            .calc-how-ico svg { width: 1.6rem; height: 1.6rem; }
            .calc-how-n { position: absolute; top: .9rem; right: 1rem; font-size: 1.8rem; font-weight: 800; color: var(--color-steel-200); line-height: 1; }
            .calc-how-out { display: inline-block; margin-top: .75rem; border-radius: 999px; background: var(--color-steel-100); color: var(--color-steel-800); font-size: .78rem; font-weight: 700; padding: .2rem .65rem; }
        </style>
        <ol class="calc-how">
            @foreach ($steps as $k => [$icon, $title, $body, $out])
                <li>
                    <span class="calc-how-n" aria-hidden="true">{{ $k + 1 }}</span>
                    <div class="calc-how-top">
                        <span class="calc-how-ico" aria-hidden="true"><svg viewBox="0 0 24 24">{!! $ico[$icon] !!}</svg></span>
                        <h3 class="text-lg font-bold text-steel-950" style="padding-right:2rem">{{ $title }}</h3>
                    </div>
                    <p class="mt-3 text-steel-700">{{ $body }}</p>
                    <span class="calc-how-out">Gives you: {{ $out }}</span>
                </li>
            @endforeach
        </ol>
        <div class="mt-6 flex gap-3 rounded-2xl border border-gold-300 bg-gold-50 p-5">
            <span aria-hidden="true" class="text-2xl" style="line-height:1">📋</span>
            <div>
                <p class="font-bold text-steel-950">What the calculator can't see</p>
                <p class="mt-1 text-steel-700">Roof direction, shading, wiring distance and local weather. We check these during the site assessment, and the final design and price come with your quotation. Results are estimates for planning only, not a binding offer.</p>
            </div>
        </div>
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
            var bill = form.querySelector('[data-bill]'), range = form.querySelector('[data-bill-range]');
            if (bill && range) {
                range.tabIndex = 0;
                var fill = function () { range.style.setProperty('--fill', ((range.value - range.min) / (range.max - range.min) * 100) + '%'); };
                range.addEventListener('input', function () { bill.value = range.value; fill(); });
                bill.addEventListener('input', function () { var v = parseFloat(bill.value) || 0; range.value = Math.max(range.min, Math.min(range.max, v)); fill(); });
                fill();
            }
            var print = document.querySelector('[data-print]');
            if (print) { print.hidden = false; print.addEventListener('click', function () { window.print(); }); }
        })();
    </script>
</x-site-layout>
