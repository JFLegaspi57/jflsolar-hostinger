@php
    use App\Support\PageText;
    use App\Support\Services;
    use App\Support\Site;
    use App\Support\Ui;
    $t = fn (string $key) => PageText::get($key);
@endphp
<x-site-layout title="Solar Services" path="/services" :reviews-above-footer="false" description="Solar PV assessment, consultancy, proposal, installation, commissioning and after-sales support for residential, commercial and industrial customers in the Philippines.">
    <x-page-hero :eyebrow="$t('services.header.eyebrow')" :title="$t('services.header.title')" :intro="$t('services.header.intro')"
        image="/images/services-rooftop-1280.jpg" srcset="/images/services-rooftop-640.jpg 640w, /images/services-rooftop-960.jpg 960w, /images/services-rooftop-1280.jpg 1280w"
        imageAlt="JFL Solar installer walking along a newly installed rooftop solar array under a blue sky" focus="45% 55%" :flip="true" />

    {{-- Services hub: one card per service page (Dec 2026). --}}
    <x-section labelledby="list-title" id="our-services">
        <x-section-heading id="list-title" eyebrow="Our services" title="Choose a service" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['/services/installation', 'Installation', 'Complete Solar PV System installation, from site survey and design to commissioning and after-sales support.', '/images/services-rooftop-640.jpg'],
                ['/services/supply', 'Supply', 'Solar panels, inverters, 51.2V batteries, mounting and protection from our warehouse in Dasmariñas, Cavite.', '/images/packages-stock-640.jpg'],
                ['/services/consultation', 'Consultation', 'Expert advice for homes, businesses and installers: how much solar and battery you really need.', '/images/service-consultation-banner-640.jpg'],
                ['/services/training-seminars', 'Training & Seminars', 'Learn from the best... learn it the right way! Solar PV training for installers, engineers and students.', '/images/service-training-center-640.jpg'],
                ['/services/sld-block-diagram', 'SLD & Block Diagram', 'Single Line Diagrams and block diagrams for your Solar PV System plans and permits.', '/images/service-sld-plan-640.jpg'],
                ['/courses/solar-pv-system-design', 'Online Course', 'Learn Solar PV System design step by step with JF Legaspi, online at your own pace. For JFL Solar members.', \App\Support\Course::hasBanner('course') ? '/courses/banners/course-640.jpg' : '/images/training-photo-01-640.jpg'],
            ] as [$href, $name, $body, $img])
                <a href="{{ $href }}" class="group flex flex-col overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white" style="box-shadow: 0 1px 2px rgb(0 0 0 / .05)">
                    <img src="{{ $img }}" alt="" loading="lazy" class="w-full object-cover" style="aspect-ratio: 16 / 9">
                    <span class="flex flex-1 flex-col p-6">
                        <span class="text-xl font-bold text-steel-950">{{ $name }}</span>
                        <span class="mt-2 flex-1 text-steel-700">{{ $body }}</span>
                        <span class="mt-4 font-semibold text-steel-900 underline">Learn more →</span>
                    </span>
                </a>
            @endforeach
        </div>
    </x-section>

    <x-section labelledby="types-title" id="system-types">
        <x-section-heading id="types-title" :eyebrow="$t('services.types.eyebrow')" :title="$t('services.types.title')" :intro="$t('services.types.intro')" />
        <div class="mt-10 grid gap-px overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-steel-200 lg:grid-cols-3">
            @foreach (Services::systemTypes() as $st)
                <section aria-labelledby="type-{{ $st['key'] }}" class="bg-white p-6 sm:p-8">
                    <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $st['lead'] }}</p>
                    <h3 id="type-{{ $st['key'] }}" class="mt-1 text-2xl font-extrabold text-steel-950">{{ $st['title'] }}</h3>
                    <p class="mt-3 text-steel-700">{{ $st['body'] }}</p>
                    <p class="mt-4 border-t border-steel-200 pt-4 text-sm text-steel-600"><strong class="text-steel-900">{{ $t('services.types.suits_label') }} </strong>{{ $st['suits'] }}</p>
                </section>
            @endforeach
        </div>
        <p class="mt-6 max-w-3xl text-sm text-steel-600">{{ $t('services.types.note') }}</p>
        <p class="mt-3 max-w-3xl text-sm text-steel-600">Want to send your extra solar power to the grid? Read our <a href="/net-metering" class="font-semibold text-steel-900 underline">net metering guide</a>, <a href="/hybrid-pv-system-guide" class="font-semibold text-steel-900 underline">how a hybrid Solar PV System works</a> and <a href="/grid-tied-pv-system-guide" class="font-semibold text-steel-900 underline">how a grid-tied Solar PV System works</a>, or see the <a href="/faq" class="font-semibold text-steel-900 underline">frequently asked questions</a>.</p>
    </x-section>

    <x-section tone="cta" labelledby="cta-title">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 id="cta-title" class="text-3xl font-extrabold text-steel-950">{{ $t('services.cta.title') }}</h2>
                <p class="mt-2 text-steel-800">{{ $t('services.cta.text') }} {{ $t('services.cta.call') }} <a href="{{ Site::telHref($settings->phone_e164) }}" class="font-semibold text-steel-950 underline">{{ $settings->phone_display }}</a>.</p>
            </div>
        </div>
        <p class="mt-6 text-sm text-steel-700">{{ $t('services.cta.equipment') }} <a href="/products" class="font-semibold text-steel-950 underline">{{ $t('services.cta.equipment_link') }}</a>.</p>
    </x-section>
    @include('partials.page-motion')
</x-site-layout>
