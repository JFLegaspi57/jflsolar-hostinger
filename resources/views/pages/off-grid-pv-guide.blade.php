@php
    use App\Support\Site;
    use App\Support\Ui;
    $toc = [
        'short' => 'The short version', 'parts' => 'The parts of the system', 'inverter' => 'Inside the off-grid inverter',
        'day' => 'A day in the life', 'sizing' => 'Sizing: loads first', 'battery' => 'The battery bank',
        'generator' => 'Generator backup', 'protection' => 'Protection and safety', 'know' => 'Good to know',
        'compare' => 'Off-grid vs hybrid vs grid-tied',
    ];
@endphp
<x-site-layout title="How an Off-Grid Solar PV System Works" path="/off-grid-pv-system-guide" :reviews-above-footer="false"
    description="A technical guide to how an off-grid (independent power) Solar PV System works: solar array and MPPT, the grid-forming inverter, the 51.2V battery bank, sizing from your loads, generator backup, protection and the trade-offs against hybrid and grid-tied systems.">
    <x-slot:head>
        @include('partials.guide-styles')
        @include('partials.guide-hreflang', ['en' => '/off-grid-pv-system-guide'])
    </x-slot:head>
    <x-page-hero eyebrow="Technical guide" title="How an off-grid Solar PV System works"
        intro="Independent power with no utility connection: how the panels, the inverter and the battery bank keep your home or site running day and night, and how to size one properly."
        image="/images/services-rooftop-1280.jpg" srcset="/images/services-rooftop-640.jpg 640w, /images/services-rooftop-960.jpg 960w, /images/services-rooftop-1280.jpg 1280w"
        imageAlt="JFL Solar installer walking along a newly installed rooftop solar array under a blue sky" focus="45% 55%" flip />
    <x-container class="py-10 sm:py-14">
    <div class="gd-layout">
        <div class="hg space-y-10 text-steel-800" style="max-width: 48rem">
            <p class="text-sm"><a href="/lang/fil?back=/off-grid-pv-system-guide" hreflang="fil" lang="fil" class="inline">Basahin ang gabay na ito sa Tagalog</a></p>

            <nav aria-label="On this page" class="hg-toc hg-note">
                <p class="font-bold text-steel-950">On this page</p>
                <ul class="mt-1 grid sm:grid-cols-2" style="column-gap: 1.5rem">
                    @foreach ($toc as $id => $label)<li><a href="#{{ $id }}">{{ $label }}</a></li>@endforeach
                </ul>
            </nav>

            <section aria-labelledby="short">
                <h2 id="short">The short version</h2>
                <p>An <strong>off-grid Solar PV System</strong> (also called independent power or stand-alone) is not connected to Meralco or an electric cooperative at all. Solar panels charge a <strong>battery bank</strong>, and an <strong>off-grid inverter</strong> turns the stored DC power into 230V AC for your home. The sun is your power plant and the battery is your grid.</p>
                <p>Technically, the off-grid inverter works as a <strong>grid-forming voltage source</strong>: it creates its own 230V, 60Hz supply instead of following the utility’s. That is why it keeps running whatever happens outside, and why the battery bank and the inverter must be big enough to carry every load on their own.</p>
            </section>

            <section aria-labelledby="parts">
                <h2 id="parts">The parts of the system</h2>
                <div class="hg-diagram mt-4">
                    <svg viewBox="0 0 760 360" role="img" aria-labelledby="og-title og-desc">
                        <title id="og-title">Off-grid Solar PV System power-flow diagram</title>
                        <desc id="og-desc">Solar panels connect through DC protection to the MPPT charger inside the off-grid inverter. The inverter charges and draws from the 51.2V battery bank through a battery breaker, and feeds the household loads through the AC distribution panel. An optional generator connects to the inverter's AC input to charge the battery when solar is not enough.</desc>
                        <rect class="box" x="20" y="30" width="170" height="80" rx="10"/>
                        <text class="t" x="105" y="62" text-anchor="middle">Solar PV array</text>
                        <text class="s" x="105" y="82" text-anchor="middle">strings of panels</text>
                        <text class="s" x="105" y="98" text-anchor="middle">within MPPT range</text>
                        <rect class="box" x="20" y="150" width="170" height="60" rx="10"/>
                        <text class="t" x="105" y="176" text-anchor="middle">DC protection</text>
                        <text class="s" x="105" y="196" text-anchor="middle">isolator · SPD · breaker</text>
                        <rect class="box" x="20" y="260" width="170" height="70" rx="10"/>
                        <text class="t" x="105" y="290" text-anchor="middle">Generator</text>
                        <text class="s" x="105" y="310" text-anchor="middle">optional backup</text>
                        <rect class="box-main" x="240" y="30" width="250" height="300" rx="12"/>
                        <text class="t" x="365" y="56" text-anchor="middle">Off-grid inverter</text>
                        <rect class="inner" x="260" y="72" width="210" height="44" rx="6"/>
                        <text class="s" x="365" y="99" text-anchor="middle">MPPT solar charger</text>
                        <rect class="inner" x="260" y="132" width="210" height="44" rx="6"/>
                        <text class="s" x="365" y="159" text-anchor="middle">Battery charger / DC link</text>
                        <rect class="inner" x="260" y="192" width="210" height="44" rx="6"/>
                        <text class="s" x="365" y="219" text-anchor="middle">Inverter bridge (makes 230V)</text>
                        <rect class="inner" x="260" y="252" width="210" height="44" rx="6"/>
                        <text class="s" x="365" y="279" text-anchor="middle">AC input / transfer relay</text>
                        <rect class="box" x="560" y="30" width="180" height="80" rx="10"/>
                        <text class="t" x="650" y="62" text-anchor="middle">Battery bank</text>
                        <text class="s" x="650" y="82" text-anchor="middle">51.2V LiFePO4 + BMS</text>
                        <text class="s" x="650" y="98" text-anchor="middle">battery breaker</text>
                        <rect class="box" x="560" y="170" width="180" height="70" rx="10"/>
                        <text class="t" x="650" y="200" text-anchor="middle">AC panel</text>
                        <text class="s" x="650" y="220" text-anchor="middle">breakers · SPD</text>
                        <rect class="box" x="560" y="270" width="180" height="60" rx="10"/>
                        <text class="t" x="650" y="305" text-anchor="middle">Household loads</text>
                        <path class="dc" d="M105 110 V150"/>
                        <path class="dc" d="M190 180 H220 V94 H260"/>
                        <path class="dc" d="M470 154 H520 V70 H560"/>
                        <path class="ac" d="M470 214 H520 V205 H560"/>
                        <path class="ac" d="M650 240 V270"/>
                        <path class="ac" d="M190 295 H220 V274 H260"/>
                    </svg>
                    <p class="hg-legend" style="position: sticky; left: 0"><span class="l-dc">DC power</span><span class="l-ac">AC power</span></p>
                </div>
                <div class="hg-table-wrap mt-6">
                    <table class="hg-table">
                        <caption class="sr-only">Main components of an off-grid Solar PV System</caption>
                        <thead><tr><th scope="col">Part</th><th scope="col">What it does</th><th scope="col">Technical notes</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">Solar PV array</th><td>Turns sunlight into DC electricity.</td><td>Sized to cover the whole day’s energy <em>and</em> recharge the battery, with margin for cloudy days.</td></tr>
                            <tr><th scope="row">Off-grid inverter</th><td>Charges the battery from solar and turns battery power into 230V AC.</td><td>Has a built-in MPPT charger; must handle your highest load and the start-up surge of motors and pumps.</td></tr>
                            <tr><th scope="row">Battery bank</th><td>Stores energy for the night and for cloudy days.</td><td>51.2V LiFePO4 with its own battery management system (BMS); the most expensive part of the system.</td></tr>
                            <tr><th scope="row">AC panel</th><td>Distributes the inverter’s power to your circuits.</td><td>Breakers sized per circuit, with surge protection.</td></tr>
                            <tr><th scope="row">Generator (optional)</th><td>Charges the battery and carries loads when solar is not enough.</td><td>Connects to the inverter’s AC input; some inverters can start it automatically.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-labelledby="inverter">
                <h2 id="inverter">Inside the off-grid inverter</h2>
                <p>A grid-tied inverter only <em>follows</em> the utility’s voltage. An off-grid inverter has no utility to follow, so it <strong>forms its own</strong>: it holds the voltage at 230V and the frequency at 60Hz, whatever your appliances do. Every watt your loads draw has to come from the panels or the battery at that very moment.</p>
                <ul class="mt-3">
                    <li><strong>Continuous rating:</strong> the power it can deliver all day. Add up every load that can run at the same time.</li>
                    <li><strong>Surge rating:</strong> motors (pumps, refrigerators, aircon compressors, power tools) draw several times their running power for a moment when they start. The inverter must ride through that surge.</li>
                    <li><strong>Idle consumption:</strong> the inverter itself uses some power even with nothing switched on, which matters at night when every watt comes from the battery.</li>
                </ul>
            </section>

            <section aria-labelledby="day">
                <h2 id="day">A day in the life</h2>
                <ol class="steps mt-3">
                    <li><strong>Morning:</strong> the panels wake up; solar power runs the house and starts recharging the battery after the night.</li>
                    <li><strong>Midday:</strong> peak sun. Loads run on solar and the battery charges fastest. Once the battery is full, the charger has to <strong>hold back</strong> the panels: with no grid to export to, extra solar power is simply not used.</li>
                    <li><strong>Evening and night:</strong> the battery carries every load until morning.</li>
                    <li><strong>Cloudy days:</strong> solar output drops, so the battery has to cover more, or the generator starts to top it up.</li>
                </ol>
                <p class="mt-3">That is why good off-grid users run heavy loads (washing, pumping water, ironing) in the middle of the day, when the sun pays for them directly.</p>
            </section>

            <section aria-labelledby="sizing">
                <h2 id="sizing">Sizing: loads first</h2>
                <p>An off-grid Solar PV System is sized from your actual loads, never from guesses. List every appliance with its <strong>watts</strong> and the <strong>hours</strong> it runs each day, then:</p>
                <p class="hg-formula">Daily energy (Wh) = Σ (watts × hours per day) for every load</p>
                <p class="hg-formula">Battery (Wh) ≈ energy used from evening to morning × days of autonomy ÷ usable depth of discharge</p>
                <p class="hg-formula">Solar array (W) ≈ daily energy ÷ peak sun hours ÷ system efficiency</p>
                <p class="mt-3">The inverter is then chosen for the highest load that can run at the same time, plus the start-up surge of the biggest motor. If you are not sure what your loads are, we help you list them before anything is quoted.</p>
            </section>

            <section aria-labelledby="battery">
                <h2 id="battery">The battery bank</h2>
                <p>In an off-grid Solar PV System the battery is the heart of everything. We use <strong>51.2V lithium iron phosphate (LiFePO4)</strong> batteries: they handle deep daily cycles, last many years and have a built-in BMS that protects the cells.</p>
                <ul class="mt-3">
                    <li><strong>Usable capacity:</strong> plan on using most, but not all, of the rated kWh, so the battery is never run completely flat.</li>
                    <li><strong>Days of autonomy:</strong> how many cloudy days the system must survive without a generator. More days means a bigger, more expensive battery.</li>
                    <li><strong>Communication:</strong> the inverter and battery should talk to each other (CAN or RS485), so charging follows the battery’s own limits.</li>
                </ul>
            </section>

            <section aria-labelledby="generator">
                <h2 id="generator">Generator backup</h2>
                <p>Many off-grid homes and sites keep a generator for long rainy spells. Connected to the inverter’s AC input, it runs the loads and recharges the battery at the same time, then shuts off once the battery is full. A small generator that only runs now and then is far cheaper than a battery bank big enough for a whole rainy week.</p>
            </section>

            <section aria-labelledby="protection">
                <h2 id="protection">Protection and safety</h2>
                <ul>
                    <li><strong>Battery breaker or fuse:</strong> at 51.2V the battery cables carry high currents, so the cable size and the DC breaker are critical.</li>
                    <li><strong>DC side:</strong> PV isolator, DC breakers and surge protection between the panels and the inverter.</li>
                    <li><strong>AC side:</strong> breakers for every circuit and AC surge protection.</li>
                    <li><strong>Grounding:</strong> panel frames, mounting and equipment properly earthed.</li>
                </ul>
            </section>

            <section aria-labelledby="know">
                <h2 id="know">Good to know</h2>
                <ul>
                    <li><strong>No net metering:</strong> there is no grid to sell extra power to; unused solar is simply lost once the battery is full.</li>
                    <li><strong>Higher cost per kWh:</strong> the battery has to be big enough for every night, so off-grid costs more than a grid-tied or hybrid system for the same use.</li>
                    <li><strong>Best where the grid is far or unreliable:</strong> islands, farms, resorts, remote houses and sites where bringing in utility power costs too much.</li>
                    <li><strong>Grid coming soon?</strong> If the grid may reach you later, a <a href="/hybrid-pv-system-guide" class="inline">hybrid Solar PV System</a> can run off-grid now and connect later.</li>
                </ul>
            </section>

            <section aria-labelledby="compare">
                <h2 id="compare">Off-grid vs hybrid vs grid-tied</h2>
                <div class="hg-table-wrap">
                    <table class="hg-table">
                        <caption class="sr-only">Comparison of off-grid, hybrid and grid-tied Solar PV Systems</caption>
                        <thead><tr><th scope="col"></th><th scope="col">Off-grid</th><th scope="col">Hybrid</th><th scope="col">Grid-tied</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">Utility grid</th><td>None</td><td>Yes</td><td>Yes</td></tr>
                            <tr><th scope="row">Battery</th><td>Yes (essential)</td><td>Yes</td><td>None</td></tr>
                            <tr><th scope="row">Power in a brownout</th><td>Yes, no grid involved</td><td>Yes, on backup circuits</td><td>No (shuts down by law)</td></tr>
                            <tr><th scope="row">Net metering</th><td>No</td><td>Yes</td><td>Yes</td></tr>
                            <tr><th scope="row">Upfront cost</th><td>Highest per kWh needed</td><td>Medium to high</td><td>Lowest</td></tr>
                            <tr><th scope="row">Best for</th><td>Islands, farms and remote sites</td><td>Savings plus brownout backup</td><td>Daytime use, reliable grid, fastest payback</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="mt-3">Read <a href="/hybrid-pv-system-guide" class="inline">how a hybrid Solar PV System works</a> and <a href="/grid-tied-pv-system-guide" class="inline">how a grid-tied Solar PV System works</a>, or see our <a href="/services/installation#system-types" class="inline">system types</a>.</p>
            </section>

            <section class="hg-note">
                <h2>Planning an off-grid Solar PV System?</h2>
                <p>Send us the list of your loads, with the watts and the hours each one runs, and we’ll size the panels, inverter and battery bank for your site.</p>
                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                    <a href="{{ Site::QUOTE_HREF }}" class="{{ Ui::button('primary', 'lg') }}">Inquire Now</a>
                    <a href="/pv-calculator" class="{{ Ui::button('secondary', 'lg') }}">Try the PV Calculator</a>
                </div>
            </section>

            <p class="border-t border-steel-200 pt-4 text-sm text-steel-600">This guide describes how typical off-grid systems work; exact limits and settings differ by brand and model, so always follow the manufacturer’s datasheet and manual and the Philippine Electrical Code. Last updated December 2026.</p>
        </div>
    @include('partials.guide-sidebar', ['tl' => false])
    </div>
    </x-container>
</x-site-layout>
