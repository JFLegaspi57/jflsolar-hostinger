@php
    use App\Support\Pricing;
    use App\Support\Site;
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 sm:p-8';
    $perKwp = $packages->map(fn ($p) => $p->price_php / $p->array_kwp);
    $minPer = $perKwp->min();
    $maxPer = $perKwp->max();
    $first = $packages->first();
@endphp
<x-site-layout title="Complete Package Pricing Explained" path="/packages/pricing" :reviews-above-footer="false"
    description="Why JFL Solar's complete solar PV packages may look higher at first glance: more solar panels (kWp) and battery (kWh) per package, full safety devices, installation and free technical support. Compare price per kWp, not inverter size.">
    @if ($cover)
        <x-page-hero eyebrow="Complete packages" title="Our package pricing, explained"
            intro="Why our complete packages can look higher at first glance, and what you actually get for the price."
            :image="$cover->url(1280)" :srcset="$cover->srcset()" imageAlt="" focus="50% 50%" :tilt="false" />
    @else
        <x-container class="pt-10"><h1 class="text-3xl font-bold text-steel-950">Our package pricing, explained</h1></x-container>
    @endif
    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-3xl space-y-8" data-package-pricing>

            <section aria-labelledby="pp-first-look" class="{{ $card }}">
                <h2 id="pp-first-look" class="text-2xl font-bold text-steel-950">Why our packages can look expensive at first</h2>
                <p class="mt-3 text-steel-700">Most people compare solar PV packages by the inverter size: a 6kW against a 6kW. But the inverter size alone says very little about what you get. Two “6kW” packages can come with very different amounts of solar panels and battery, and those two make up most of the cost and most of the savings.</p>
                <p class="mt-3 text-steel-700">Every solar PV system has three numbers worth comparing:</p>
                <ul class="mt-3 space-y-2 text-steel-700">
                    <li><b class="text-steel-950">Inverter (kW)</b>: how much power your home can draw at the same time.</li>
                    <li><b class="text-steel-950">Solar panels (kWp)</b>: how much energy you produce every day. More kWp means more kWh from the sun and a battery that still fills up on cloudy days.</li>
                    <li><b class="text-steel-950">Battery (kWh)</b>: how long your home keeps running at night and during a brownout.</li>
                </ul>
                @if ($first)
                    <p class="mt-3 text-steel-700">Our packages pair each inverter with more solar panels than a typical package. Our {{ rtrim(rtrim(number_format($first->inverter_kw, 1), '0'), '.') }}kW package, for example, comes with {{ rtrim(rtrim(number_format($first->array_kwp, 2), '0'), '.') }} kWp of solar panels. That makes the first number higher, but you get more energy for every peso.</p>
                @endif
            </section>

            @if ($packages->isNotEmpty())
                <section aria-labelledby="pp-table" class="{{ $card }}">
                    <h2 id="pp-table" class="text-2xl font-bold text-steel-950">What you get in each package</h2>
                    <p class="mt-2 text-steel-700">The fairest way to compare is the price per kWp of solar panels, for a complete, installed system.</p>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-steel-300 text-steel-600">
                                <tr><th class="py-2 pr-4">Package</th><th class="py-2 pr-4">Solar panels</th><th class="py-2 pr-4">Battery</th><th class="py-2 pr-4 text-right">Price</th><th class="py-2 text-right">Per kWp</th></tr>
                            </thead>
                            <tbody class="divide-y divide-steel-200">
                                @foreach ($packages as $p)
                                    <tr>
                                        <td class="py-2 pr-4"><a href="/packages/{{ $p->slug }}" class="font-bold text-steel-950 underline underline-offset-2">{{ $p->name }}</a></td>
                                        <td class="py-2 pr-4">{{ rtrim(rtrim(number_format($p->array_kwp, 2), '0'), '.') }} kWp</td>
                                        <td class="py-2 pr-4">{{ $p->battery_kwh ? rtrim(rtrim(number_format($p->battery_kwh, 1), '0'), '.').' kWh' : '—' }}</td>
                                        <td class="py-2 pr-4 text-right">{{ Pricing::formatPhp($p->price_php) }}</td>
                                        <td class="py-2 text-right font-bold text-steel-950" data-per-kwp>{{ Pricing::formatPhp(round($p->price_php / $p->array_kwp, -2)) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-steel-700">That works out to about <b class="text-steel-950">{{ Pricing::formatPhp(round($minPer, -3)) }} to {{ Pricing::formatPhp(round($maxPer, -3)) }} per kWp</b>, installed, with the battery included. Published 2026 price guides for the Philippines put a fully installed solar PV system at roughly ₱45,000 to ₱75,000 per kW, so our packages sit at the low end of that range, or just below it, while including more panels and battery than most.</p>
                    <p class="mt-3 text-sm text-steel-600">Prices shown are the current package prices on this website. The final price is confirmed after the site ocular inspection (see below).</p>
                </section>
            @endif

            <section aria-labelledby="pp-included" class="{{ $card }}">
                <h2 id="pp-included" class="text-2xl font-bold text-steel-950">What the price includes</h2>
                <ul class="mt-4 grid gap-x-6 gap-y-2 text-steel-700 sm:grid-cols-2">
                    <li>✔ Hybrid inverter (GoodWe or LuxPower)</li>
                    <li>✔ Jinko Solar 650W bifacial solar panels</li>
                    <li>✔ LiFePO4 battery (ATE or GoodWe Lynx A G4)</li>
                    <li>✔ Jinlai mounting system: railings, L-feet, clamps</li>
                    <li>✔ Rapid shutdown device (RSD)</li>
                    <li>✔ AC and DC breakers and surge protection (SPD)</li>
                    <li>✔ Battery breaker (MCCB)</li>
                    <li>✔ PV and battery cables, AC wires</li>
                    <li>✔ Powder-coated enclosure boxes and hinged cable tray</li>
                    <li>✔ Grounding rod</li>
                    <li>✔ Site assessment and system design</li>
                    <li>✔ Installation, testing and commissioning</li>
                    <li>✔ Orientation and app monitoring setup</li>
                    <li>✔ Free technical support. Sagot ka namin!</li>
                </ul>
            </section>

            <section aria-labelledby="pp-compare" class="{{ $card }}">
                <h2 id="pp-compare" class="text-2xl font-bold text-steel-950">How to compare quotations fairly</h2>
                <p class="mt-2 text-steel-700">When you put two quotations side by side, check these before you look at the total:</p>
                <ul class="mt-3 space-y-2 text-steel-700">
                    <li>☐ How many solar panels, and how many kWp in total?</li>
                    <li>☐ How many kWh of battery, and what battery chemistry (LiFePO4)?</li>
                    <li>☐ Which inverter, panel and battery brands, and their warranties?</li>
                    <li>☐ Is a rapid shutdown device included?</li>
                    <li>☐ Are there surge protection devices on both the AC and DC sides, and a breaker for the battery?</li>
                    <li>☐ Are the enclosures, cable tray, cables and grounding included, or extra?</li>
                    <li>☐ Is installation, testing and commissioning included?</li>
                    <li>☐ Who will help you after the installation, and is that support free?</li>
                </ul>
                <p class="mt-3 text-steel-700">A lower total often means fewer panels, a smaller battery, or safety devices left out. Divide each total by its kWp to see the real difference.</p>
            </section>

            <section aria-labelledby="pp-final" class="{{ $card }}">
                <h2 id="pp-final" class="text-2xl font-bold text-steel-950">Why the final price is confirmed after the site visit</h2>
                <p class="mt-2 text-steel-700">Every roof and every house is different. During the site ocular inspection we check your roof type and condition, where the inverter, battery and enclosures will go, and how far the cables have to run to your main panel. Longer cable runs or extra mounting work can change the materials needed, so we confirm the final price after the visit, before any work starts.</p>
            </section>

            <section aria-labelledby="pp-next" class="rounded-[var(--radius-panel)] bg-steel-900 p-6 text-white sm:p-8">
                <h2 id="pp-next" class="text-2xl font-bold">Not sure which size fits your home?</h2>
                <p class="mt-2 text-steel-200">Tell us your monthly electric bill and we will recommend the right solar PV system and send you a detailed quotation.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ Site::QUOTE_HREF }}" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] bg-gold-500 px-5 font-bold text-steel-950 hover:bg-gold-400">Get a quotation</a>
                    <a href="/packages?type=complete" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] px-5 font-bold text-white" style="border:1px solid rgba(255,255,255,.45)">See complete packages</a>
                </div>
            </section>
        </div>
    </x-container>
</x-site-layout>
