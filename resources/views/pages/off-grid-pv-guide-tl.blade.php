@php
    use App\Support\Site;
    use App\Support\Ui;
    // Tagalog version of pages/off-grid-pv-guide.blade.php: same sections and ids. Technical terms stay in English, as Filipino installers use them.
    $toc = [
        'short' => 'Ang maikling paliwanag', 'parts' => 'Mga bahagi ng sistema', 'inverter' => 'Sa loob ng off-grid inverter',
        'day' => 'Isang araw ng sistema', 'sizing' => 'Sizing: load muna', 'battery' => 'Ang battery bank',
        'generator' => 'Generator bilang backup', 'protection' => 'Proteksyon at kaligtasan', 'know' => 'Dapat mong malaman',
        'compare' => 'Off-grid vs hybrid vs grid-tied',
    ];
@endphp
<x-site-layout title="Paano Gumagana ang Off-Grid Solar PV System" path="/off-grid-pv-system-guide/tagalog" lang="fil" :reviews-above-footer="false"
    description="Teknikal na gabay sa Tagalog kung paano gumagana ang off-grid (independent power) Solar PV System: solar array at MPPT, grid-forming inverter, 51.2V battery bank, sizing batay sa load, generator backup, proteksyon at paghahambing sa hybrid at grid-tied.">
    <x-slot:head>
        @include('partials.guide-styles')
        @include('partials.guide-hreflang', ['en' => '/off-grid-pv-system-guide'])
    </x-slot:head>
    <x-page-hero eyebrow="Teknikal na gabay" title="Paano gumagana ang off-grid Solar PV System"
        intro="Sariling kuryente na walang koneksyon sa utility: paano pinapatakbo ng mga panel, ng inverter at ng battery bank ang bahay o site mo araw at gabi, at paano ito i-size nang tama."
        image="/images/services-rooftop-1280.jpg" srcset="/images/services-rooftop-640.jpg 640w, /images/services-rooftop-960.jpg 960w, /images/services-rooftop-1280.jpg 1280w"
        imageAlt="Installer ng JFL Solar na naglalakad sa bagong kabit na solar array sa bubong, sa ilalim ng asul na langit" focus="45% 55%" flip />
    <x-container class="py-10 sm:py-14">
    <div class="gd-layout">
        <div class="hg space-y-10 text-steel-800" style="max-width: 48rem">
            <p class="text-sm"><a href="/lang/en?back=/off-grid-pv-system-guide" hreflang="en" lang="en" class="inline">Read this guide in English</a></p>

            <nav aria-label="Sa pahinang ito" class="hg-toc hg-note">
                <p class="font-bold text-steel-950">Sa pahinang ito</p>
                <ul class="mt-1 grid sm:grid-cols-2" style="column-gap: 1.5rem">
                    @foreach ($toc as $id => $label)<li><a href="#{{ $id }}">{{ $label }}</a></li>@endforeach
                </ul>
            </nav>

            <section aria-labelledby="short">
                <h2 id="short">Ang maikling paliwanag</h2>
                <p>Ang <strong>off-grid Solar PV System</strong> (tinatawag ding independent power o stand-alone) ay hindi nakakonekta sa Meralco o sa electric cooperative. Ang mga solar panel ang nagcha-charge ng <strong>battery bank</strong>, at ang <strong>off-grid inverter</strong> ang nagko-convert ng naka-imbak na DC power para maging 230V AC sa bahay mo. Ang araw ang power plant mo, at ang battery ang grid mo.</p>
                <p>Sa teknikal na paliwanag, ang off-grid inverter ay gumagana bilang <strong>grid-forming voltage source</strong>: gumagawa ito ng sarili nitong 230V, 60Hz na supply sa halip na sumunod sa utility. Kaya tuloy-tuloy itong gumagana anuman ang mangyari sa labas, at kaya dapat sapat ang laki ng battery bank at ng inverter para kayanin ang lahat ng load nang mag-isa.</p>
            </section>

            <section aria-labelledby="parts">
                <h2 id="parts">Mga bahagi ng sistema</h2>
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
                    <p class="hg-legend" style="position: sticky; left: 0"><span class="l-dc">DC na kuryente</span><span class="l-ac">AC na kuryente</span></p>
                </div>
                <div class="hg-table-wrap mt-6">
                    <table class="hg-table">
                        <caption class="sr-only">Mga pangunahing bahagi ng off-grid Solar PV System</caption>
                        <thead><tr><th scope="col">Bahagi</th><th scope="col">Ano ang ginagawa</th><th scope="col">Teknikal na tala</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">Solar PV array</th><td>Ginagawang DC na kuryente ang sikat ng araw.</td><td>Sinusukat para masakop ang energy ng buong araw <em>at</em> ma-recharge ang battery, may palugit para sa maulap na araw.</td></tr>
                            <tr><th scope="row">Off-grid inverter</th><td>Nagcha-charge ng battery mula sa solar at ginagawang 230V AC ang kuryente ng battery.</td><td>May built-in na MPPT charger; dapat kayanin ang pinakamataas mong load at ang surge ng mga motor at pump kapag umaandar.</td></tr>
                            <tr><th scope="row">Battery bank</th><td>Nag-iimbak ng energy para sa gabi at sa maulap na araw.</td><td>51.2V LiFePO4 na may sariling battery management system (BMS); ang pinakamahal na bahagi ng sistema.</td></tr>
                            <tr><th scope="row">AC panel</th><td>Ipinapamahagi ang kuryente ng inverter sa mga circuit mo.</td><td>Breaker na naka-size bawat circuit, may surge protection.</td></tr>
                            <tr><th scope="row">Generator (opsyonal)</th><td>Nagcha-charge ng battery at nagpapatakbo ng load kapag kulang ang solar.</td><td>Nakakonekta sa AC input ng inverter; may mga inverter na kayang paandarin ito nang kusa.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-labelledby="inverter">
                <h2 id="inverter">Sa loob ng off-grid inverter</h2>
                <p>Ang grid-tied inverter ay <em>sumusunod</em> lang sa voltage ng utility. Ang off-grid inverter ay walang sinusundang utility, kaya <strong>gumagawa ito ng sarili</strong>: pinapanatili nito ang voltage sa 230V at ang frequency sa 60Hz, anuman ang gawin ng mga appliance mo. Bawat watt na kinukuha ng load mo ay dapat manggaling sa panel o sa battery sa mismong sandaling iyon.</p>
                <ul class="mt-3">
                    <li><strong>Continuous rating:</strong> ang kuryenteng kaya nitong ibigay buong araw. Pagsamahin ang lahat ng load na puwedeng sabay-sabay na tumakbo.</li>
                    <li><strong>Surge rating:</strong> ang mga motor (pump, ref, compressor ng aircon, power tools) ay kumukuha ng ilang ulit ng normal nilang kuryente sa sandaling umaandar sila. Dapat kayanin ito ng inverter.</li>
                    <li><strong>Idle consumption:</strong> gumagamit din ng kaunting kuryente ang inverter kahit walang nakabukas, at mahalaga ito sa gabi kung kailan galing sa battery ang bawat watt.</li>
                </ul>
            </section>

            <section aria-labelledby="day">
                <h2 id="day">Isang araw ng sistema</h2>
                <ol class="steps mt-3">
                    <li><strong>Umaga:</strong> gumigising ang mga panel; ang solar ang nagpapatakbo ng bahay at nagsisimulang mag-recharge ng battery pagkatapos ng gabi.</li>
                    <li><strong>Tanghali:</strong> pinakamalakas ang araw. Sa solar tumatakbo ang load at pinakamabilis mag-charge ang battery. Kapag puno na ang battery, kailangang <strong>pigilan</strong> ng charger ang mga panel: walang grid na mapagpapadalhan, kaya hindi na nagagamit ang sobrang solar.</li>
                    <li><strong>Gabi:</strong> ang battery ang nagpapatakbo ng lahat ng load hanggang umaga.</li>
                    <li><strong>Maulap na araw:</strong> bumababa ang solar, kaya mas malaki ang kailangang sakupin ng battery, o pinapaandar ang generator para punuin ito.</li>
                </ol>
                <p class="mt-3">Kaya ang matalinong off-grid user ay nagpapatakbo ng mabibigat na load (paglalaba, pag-pump ng tubig, pamamalantsa) sa tanghali, kung kailan ang araw mismo ang nagbabayad.</p>
            </section>

            <section aria-labelledby="sizing">
                <h2 id="sizing">Sizing: load muna</h2>
                <p>Ang off-grid Solar PV System ay sinusukat batay sa totoong load mo, hindi sa hula. Ilista ang bawat appliance kasama ang <strong>watts</strong> nito at ilang <strong>oras</strong> itong tumatakbo bawat araw, saka:</p>
                <p class="hg-formula">Energy bawat araw (Wh) = Σ (watts × oras bawat araw) ng bawat load</p>
                <p class="hg-formula">Battery (Wh) ≈ energy na gamit mula gabi hanggang umaga × days of autonomy ÷ usable depth of discharge</p>
                <p class="hg-formula">Solar array (W) ≈ energy bawat araw ÷ peak sun hours ÷ system efficiency</p>
                <p class="mt-3">Saka pinipili ang inverter para sa pinakamataas na load na puwedeng sabay-sabay, dagdag ang surge ng pinakamalaking motor. Kung hindi ka sigurado sa load mo, tutulungan ka naming ilista ito bago kami mag-quote.</p>
            </section>

            <section aria-labelledby="battery">
                <h2 id="battery">Ang battery bank</h2>
                <p>Sa off-grid Solar PV System, ang battery ang puso ng lahat. Gumagamit kami ng <strong>51.2V lithium iron phosphate (LiFePO4)</strong> na battery: kaya nito ang malalim na charge at discharge araw-araw, tumatagal ng maraming taon, at may built-in na BMS na nagpoprotekta sa mga cell.</p>
                <ul class="mt-3">
                    <li><strong>Usable capacity:</strong> planuhin na gamitin ang karamihan, pero hindi lahat, ng rated kWh, para hindi kailanman tuluyang maubos ang battery.</li>
                    <li><strong>Days of autonomy:</strong> ilang maulap na araw ang kailangang kayanin ng sistema nang walang generator. Mas maraming araw, mas malaki at mas mahal na battery.</li>
                    <li><strong>Communication:</strong> dapat nag-uusap ang inverter at battery (CAN o RS485), para sundin ng pag-charge ang sariling limit ng battery.</li>
                </ul>
            </section>

            <section aria-labelledby="generator">
                <h2 id="generator">Generator bilang backup</h2>
                <p>Maraming off-grid na bahay at site ang may generator para sa mahabang tag-ulan. Nakakonekta sa AC input ng inverter, pinapatakbo nito ang load at nire-recharge ang battery nang sabay, saka namamatay kapag puno na ang battery. Mas mura ang maliit na generator na paminsan-minsan lang umaandar kaysa sa battery bank na kayang tumagal ng isang buong linggo ng ulan.</p>
            </section>

            <section aria-labelledby="protection">
                <h2 id="protection">Proteksyon at kaligtasan</h2>
                <ul>
                    <li><strong>Battery breaker o fuse:</strong> sa 51.2V, malaki ang current sa mga battery cable, kaya kritikal ang laki ng cable at ang DC breaker.</li>
                    <li><strong>DC side:</strong> PV isolator, DC breaker at surge protection sa pagitan ng mga panel at ng inverter.</li>
                    <li><strong>AC side:</strong> breaker sa bawat circuit at AC surge protection.</li>
                    <li><strong>Grounding:</strong> maayos na naka-ground ang frame ng panel, ang mounting at ang mga equipment.</li>
                </ul>
            </section>

            <section aria-labelledby="know">
                <h2 id="know">Dapat mong malaman</h2>
                <ul>
                    <li><strong>Walang net metering:</strong> walang grid na mabebentahan ng sobrang kuryente; nasasayang ang hindi nagamit na solar kapag puno na ang battery.</li>
                    <li><strong>Mas mataas ang gastos bawat kWh:</strong> dapat sapat ang battery para sa bawat gabi, kaya mas mahal ang off-grid kaysa sa grid-tied o hybrid para sa parehong gamit.</li>
                    <li><strong>Bagay kung malayo o hindi maaasahan ang grid:</strong> mga isla, bukid, resort, liblib na bahay at site na masyadong magastos dalhan ng kuryente ng utility.</li>
                    <li><strong>Darating na ang grid?</strong> Kung may grid na posibleng makarating sa inyo, ang <a href="/hybrid-pv-system-guide/tagalog" class="inline">hybrid Solar PV System</a> ay puwedeng mag-off-grid ngayon at kumonekta sa grid sa susunod.</li>
                </ul>
            </section>

            <section aria-labelledby="compare">
                <h2 id="compare">Off-grid vs hybrid vs grid-tied</h2>
                <div class="hg-table-wrap">
                    <table class="hg-table">
                        <caption class="sr-only">Paghahambing ng off-grid, hybrid at grid-tied Solar PV System</caption>
                        <thead><tr><th scope="col"></th><th scope="col">Off-grid</th><th scope="col">Hybrid</th><th scope="col">Grid-tied</th></tr></thead>
                        <tbody>
                            <tr><th scope="row">Utility grid</th><td>Wala</td><td>Mayroon</td><td>Mayroon</td></tr>
                            <tr><th scope="row">Battery</th><td>Mayroon (kailangan)</td><td>Mayroon</td><td>Wala</td></tr>
                            <tr><th scope="row">Kuryente kapag brownout</th><td>Oo, walang grid na kasali</td><td>Oo, sa mga backup circuit</td><td>Wala (namamatay ayon sa batas)</td></tr>
                            <tr><th scope="row">Net metering</th><td>Hindi</td><td>Oo</td><td>Oo</td></tr>
                            <tr><th scope="row">Paunang gastos</th><td>Pinakamataas bawat kWh na kailangan</td><td>Katamtaman hanggang mataas</td><td>Pinakamababa</td></tr>
                            <tr><th scope="row">Bagay para sa</th><td>Isla, bukid at liblib na lugar</td><td>Tipid at backup kapag brownout</td><td>Gamit sa araw, maaasahang grid, pinakamabilis na payback</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="mt-3">Basahin kung <a href="/hybrid-pv-system-guide/tagalog" class="inline">paano gumagana ang hybrid Solar PV System</a> at <a href="/grid-tied-pv-system-guide/tagalog" class="inline">paano gumagana ang grid-tied Solar PV System</a>, o tingnan ang aming <a href="/services/installation#system-types" class="inline">mga uri ng sistema</a>.</p>
            </section>

            <section class="hg-note">
                <h2>Nagpaplano ng off-grid Solar PV System?</h2>
                <p>Ipadala sa amin ang listahan ng load mo, kasama ang watts at ilang oras tumatakbo ang bawat isa, at kami ang magsa-size ng panel, inverter at battery bank para sa site mo.</p>
                <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                    <a href="{{ Site::QUOTE_HREF }}" class="{{ Ui::button('primary', 'lg') }}">Inquire Now</a>
                    <a href="/pv-calculator" class="{{ Ui::button('secondary', 'lg') }}">Subukan ang PV Calculator</a>
                </div>
            </section>

            <p class="border-t border-steel-200 pt-4 text-sm text-steel-600">Inilalarawan ng gabay na ito kung paano gumagana ang karaniwang off-grid na sistema; iba-iba ang eksaktong limit at setting ayon sa brand at model, kaya laging sundin ang datasheet at manual ng manufacturer at ang Philippine Electrical Code. Huling na-update noong Disyembre 2026.</p>
        </div>
    @include('partials.guide-sidebar', ['tl' => true])
    </div>
    </x-container>
</x-site-layout>
