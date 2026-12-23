@php
    use App\Support\Services;
    use App\Support\Ui;
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6';
    $includes = [
        ['search', 'Site survey and design', 'We inspect your roof or site, check the structure, shading and wiring route, then design the Solar PV System and its plans.'],
        ['panel', 'Mounting and solar panels', 'Railings, L-feet and clamps fixed properly to your roof, and the solar panels installed in neat, even strings.'],
        ['battery', 'Inverter and battery', 'The hybrid, grid-tied or off-grid inverter and the 51.2V battery mounted, connected and labelled.'],
        ['bolt', 'Wiring and protection', 'DC and AC wiring sized to the system, with breakers, surge protection devices and grounding done to code.'],
        ['check', 'Commissioning', 'We switch the system on, test it, and set the inverter and battery parameters for how you use power.'],
        ['tools', 'Handover and support', 'We show you how the system and its monitoring app work, and stay with you for after-sales technical support.'],
    ];
@endphp
<x-site-layout title="Solar PV Installation" path="/services/installation" :reviews-above-footer="false"
    description="Complete Solar PV System installation for homes and businesses: site survey, design, mounting, inverter and battery, wiring and protection, commissioning and after-sales support.">
    <x-page-hero eyebrow="Services" title="Solar PV Installation"
        intro="From site survey to switch-on: our team designs and installs your Solar PV System properly, then stays with you after handover."
        image="/images/services-rooftop-1280.jpg" srcset="/images/services-rooftop-640.jpg 640w, /images/services-rooftop-960.jpg 960w, /images/services-rooftop-1280.jpg 1280w"
        imageAlt="JFL Solar installer walking along a newly installed rooftop solar array under a blue sky" focus="45% 55%" />

    <x-section labelledby="inc-title">
        <x-section-heading id="inc-title" eyebrow="What's included" title="A complete installation, done right" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($includes as [$icon, $t, $b])
                <section class="{{ $card }}">
                    <h3 class="flex items-center gap-3 text-xl font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon :name="$icon" class="size-5" /></span>{{ $t }}</h3>
                    <p class="mt-2 text-steel-700">{{ $b }}</p>
                </section>
            @endforeach
        </div>
    </x-section>

    @if ($projects->isNotEmpty())
        <x-section tone="muted" labelledby="proj-title">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading id="proj-title" eyebrow="Our installations" title="Solar PV Systems we have installed" />
                <a href="/projects" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">All projects</a>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $p)
                    <x-project-card :project="$p" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-section labelledby="steps-title">
        <x-section-heading id="steps-title" eyebrow="How it works" title="From first call to switch-on" />
        <ol class="mt-10 space-y-0 border-l-2 border-steel-300">
            @foreach (Services::processSteps() as $i => $step)
                <li class="relative pb-8 pl-8 last:pb-0">
                    <span aria-hidden="true" class="absolute top-0 -left-[1.05rem] inline-flex size-8 items-center justify-center rounded-full bg-steel-900 font-display text-sm font-bold text-gold-400 tabular">{{ $i + 1 }}</span>
                    <h3 class="text-xl font-bold text-steel-950"><span class="sr-only">Step {{ $i + 1 }}: </span>{{ $step['title'] }}</h3>
                    <p class="mt-1 max-w-2xl text-steel-700">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-section>

    <x-section tone="muted" labelledby="good-title">
        <x-section-heading id="good-title" eyebrow="Good to know" title="Payment and warranty" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="card" class="size-5" /></span>Payment</h3><p class="mt-2 text-steel-700">60% down payment, 40% upon completion, by bank transfer, cash or credit card (plus 4–4.5% depending on the card). No installment plans.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="battery" class="size-5" /></span>Equipment warranty</h3><p class="mt-2 text-steel-700">GoodWe inverters and batteries: 5 years replacement, or 10 years on both when paired with a GoodWe Lynx battery.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="tools" class="size-5" /></span>Workmanship</h3><p class="mt-2 text-steel-700">1 year workmanship warranty on our installation. It can be extended for an extra fee; ask our Sales team.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="bolt" class="size-5" /></span>Net metering</h3><p class="mt-2 text-steel-700">We install the hardware net metering needs. The application with Meralco or your electric cooperative is yours to file.</p></section>
        </div>
    </x-section>


    <x-section labelledby="types-title" id="system-types">
        <x-section-heading id="types-title" :eyebrow="\App\Support\PageText::get('services.types.eyebrow')" :title="\App\Support\PageText::get('services.types.title')" :intro="\App\Support\PageText::get('services.types.intro')" />
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach (Services::systemTypes() as $st)
                <section aria-labelledby="type-{{ $st['key'] }}" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 sm:p-8" style="box-shadow: 0 1px 2px rgb(0 0 0 / .05)">
                    <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $st['lead'] }}</p>
                    <h3 id="type-{{ $st['key'] }}" class="mt-1 text-2xl font-extrabold text-steel-950">{{ $st['title'] }}</h3>
                    <p class="mt-3 text-steel-700">{{ $st['body'] }}</p>
                    <p class="mt-4 border-t border-steel-200 pt-4 text-sm text-steel-600"><strong class="text-steel-900">{{ \App\Support\PageText::get('services.types.suits_label') }} </strong>{{ $st['suits'] }}</p>
                    @php($guide = ['on_grid' => ['/grid-tied-pv-system-guide', 'How a grid-tied Solar PV System works'], 'hybrid' => ['/hybrid-pv-system-guide', 'How a hybrid Solar PV System works'], 'off_grid' => ['/off-grid-pv-system-guide', 'How an off-grid Solar PV System works']][$st['key']] ?? null)
                    @if ($guide)<a href="{{ $guide[0] }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-steel-900 underline">{{ $guide[1] }} →</a>@endif
                </section>
            @endforeach
        </div>
        <p class="mt-6 max-w-3xl text-sm text-steel-600">{{ \App\Support\PageText::get('services.types.note') }}</p>
        <p class="mt-3 max-w-3xl text-sm text-steel-600">Want to send your extra solar power to the grid? Read our <a href="/net-metering" class="font-semibold text-steel-900 underline">net metering guide</a>, or see the <a href="/faq" class="font-semibold text-steel-900 underline">frequently asked questions</a>.</p>
    </x-section>

    @include('partials.service-cta', ['ctaTitle' => 'Get your Solar PV System installed', 'ctaText' => 'Tell us about your property and your bills, and we will set up a site survey. Try the PV Calculator for a first estimate.'])
    @include('partials.page-motion')
</x-site-layout>
