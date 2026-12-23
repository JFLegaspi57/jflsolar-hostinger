@php
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6';
    $helps = [
        ['chart', 'Bill and load review', 'We go through your electricity bills and the appliances you run during the day and at night, so the system is sized to how you really use power.'],
        ['sun', 'System type and sizing', 'On-grid, hybrid or off-grid: we explain the trade-offs and size the inverter, the Solar PV array and the battery to your needs and budget.'],
        ['panel', 'Equipment selection', 'Inverters, batteries, solar panels and protection devices that are compatible with each other and right for your site.'],
        ['file', 'Second opinion on a quotation', 'Bring a quotation from any supplier. We explain what is in it, what is missing and whether the design makes sense.'],
        ['tools', 'Existing Solar PV Systems', 'Troubleshooting, inverter and battery parameter settings, adding batteries, and upgrading or expanding a system.'],
        ['bolt', 'Net metering', 'We explain how net metering works and install the hardware it needs. We do not process net metering applications or documents; you apply directly with Meralco or your electric cooperative.'],
    ];
    $steps = [
        ['Tell us about your project', 'Call us or send an inquiry with your location, your latest electricity bills and what you want the system to do.'],
        ['Consultation', 'We talk it through with you by phone, online or in person, and answer your questions in plain words.'],
        ['Site assessment', 'When needed, we inspect the roof or site (ocular inspection) to confirm what is feasible.'],
        ['Proposal and quotation', 'You receive a written proposal with the system design, equipment list, inclusions, exclusions and price.'],
    ];
@endphp
<x-site-layout title="Solar PV Consultation" path="/services/consultation" :reviews-above-footer="false"
    description="Talk to a Solar PV engineer before you buy: bill and load review, system sizing, equipment selection, a second opinion on quotations, help with existing systems and net metering.">
    <x-page-hero eyebrow="Services" title="Solar PV Consultation"
        intro="Talk to an engineer before you spend. We help you choose the right Solar PV System, size it to your bills and loads, and avoid costly mistakes."
        image="/images/service-consultation-banner-1280.jpg" srcset="/images/service-consultation-banner-640.jpg 640w, /images/service-consultation-banner-960.jpg 960w, /images/service-consultation-banner-1280.jpg 1280w, /images/service-consultation-banner-1920.jpg 1920w"
        imageAlt="A consultation at the JFL Solar office: clients seated across the desk from the engineer, with certificates and project photos on the wall" focus="48% 45%" />

    <x-section labelledby="help-title">
        <x-section-heading id="help-title" eyebrow="What we can help you with" title="Clear answers before you invest" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($helps as [$icon, $t, $b])
                <section class="{{ $card }}">
                    <h3 class="flex items-center gap-3 text-xl font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon :name="$icon" class="size-5" /></span>{{ $t }}</h3>
                    <p class="mt-2 text-steel-700">{{ $b }}</p>
                </section>
            @endforeach
        </div>
    </x-section>

    <x-section tone="muted" labelledby="who-title">
        <x-section-heading id="who-title" eyebrow="Who we advise" title="Homes, businesses and installers" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <section class="{{ $card }}">
                <h3 class="flex items-center gap-3 text-xl font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="building" class="size-5" /></span>Homeowners</h3>
                <p class="mt-2 text-steel-700">Lower bills and, with a battery, power during brownouts. We help you decide how much solar and battery you really need.</p>
            </section>
            <section class="{{ $card }}">
                <h3 class="flex items-center gap-3 text-xl font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="warehouse" class="size-5" /></span>Businesses and industry</h3>
                <p class="mt-2 text-steel-700">JF Legaspi designed and managed mostly commercial and industrial Solar PV installations as CTO of a solar company in Europe. That experience goes into every commercial project we advise on.</p>
            </section>
            <section class="{{ $card }}">
                <h3 class="flex items-center gap-3 text-xl font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="tools" class="size-5" /></span>Installers and new Solar PV companies</h3>
                <p class="mt-2 text-steel-700">Starting out or taking on a bigger project? Clients who buy their materials from us get free technical support, from installation guidance and commissioning to parameter settings and troubleshooting.</p>
            </section>
        </div>
    </x-section>

    <x-section labelledby="steps-title">
        <x-section-heading id="steps-title" eyebrow="How it works" title="From first call to proposal" />
        <ol class="mt-10 space-y-0 border-l-2 border-steel-300">
            @foreach ($steps as $i => [$t, $b])
                <li class="relative pb-8 pl-8 last:pb-0">
                    <span aria-hidden="true" class="absolute top-0 -left-[1.05rem] inline-flex size-8 items-center justify-center rounded-full bg-steel-900 font-display text-sm font-bold text-gold-400 tabular">{{ $i + 1 }}</span>
                    <h3 class="text-xl font-bold text-steel-950"><span class="sr-only">Step {{ $i + 1 }}: </span>{{ $t }}</h3>
                    <p class="mt-1 max-w-2xl text-steel-700">{{ $b }}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-8 max-w-3xl text-steel-700">Want a first estimate on your own? Try our free <a href="/pv-calculator" class="font-semibold text-steel-900 underline">PV Calculator</a>, build a quotation with <a href="/account/quotation" class="font-semibold text-steel-900 underline">Make a Quotation</a>, or read our guides on <a href="/hybrid-pv-system-guide" class="font-semibold text-steel-900 underline">hybrid</a> and <a href="/grid-tied-pv-system-guide" class="font-semibold text-steel-900 underline">grid-tied</a> Solar PV Systems and <a href="/net-metering" class="font-semibold text-steel-900 underline">net metering</a>.</p>
    </x-section>

    @include('partials.service-cta', ['ctaTitle' => 'Book a consultation', 'ctaText' => 'Tell us about your property, your bills and what you want your Solar PV System to do.'])
    @include('partials.page-motion')
</x-site-layout>
