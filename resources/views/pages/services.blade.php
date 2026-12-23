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

    <style>
        #our-services a img { transition: transform .6s cubic-bezier(.2, .7, .2, 1); }
        #our-services a:hover img, #our-services a:focus-visible img { transform: scale(1.06); }
        #our-services .svc-more span { display: inline-block; transition: transform .3s ease; }
        #our-services a:hover .svc-more span, #our-services a:focus-visible .svc-more span { transform: translateX(6px); }
        @media (prefers-reduced-motion: reduce) { #our-services a img, #our-services .svc-more span { transition: none; } }
    </style>
    {{-- Services hub: one card per service page (Dec 2026). --}}
    <x-section labelledby="list-title" id="our-services">
        <x-section-heading id="list-title" eyebrow="Our services" title="Choose a service" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['/services/installation', 'Installation', 'Complete Solar PV System installation, from site survey and design to commissioning and after-sales support.', '/images/services-rooftop-640.jpg'],
                ['/services/supply', 'Supply', 'Solar panels, inverters, 51.2V batteries, mounting and protection from our warehouse in Dasmariñas, Cavite.', '/images/supply-warehouse-640.jpg'],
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
                        <span class="svc-more mt-4 font-semibold text-steel-900 underline">Learn more <span aria-hidden="true">→</span></span>
                    </span>
                </a>
            @endforeach
        </div>
    </x-section>


    <x-section tone="muted" labelledby="why-title">
        <x-section-heading id="why-title" eyebrow="Why JFL Solar" title="Why work with us" />
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['check', 'Tested by us', 'We only sell products we have tested ourselves: JF Legaspi himself and the JFL Solar team.'],
                ['tools', 'Free technical support', 'Buy your materials from us and get free help after the sale: installation guidance, inverter and battery settings, and troubleshooting.'],
                ['bolt', 'Experience from Europe', 'JF Legaspi designed and managed commercial and industrial Solar PV installations as CTO of a solar company in Europe.'],
                ['sun', 'GoodWe award', 'Sustainable Energy Impact award, received at the GoodWe Global Installer Summit 2026 at GoodWe headquarters.'],
                ['bulb', 'Our own Training Center', 'Learn from the best... learn it the right way! Hands-on Solar PV training at our Training Center in Dasmariñas, Cavite.'],
                ['warehouse', 'Pick up or delivery', 'Reserve your order and pick it up at our warehouse in Dasmariñas, Cavite, or have it delivered by Lalamove.'],
            ] as [$icon, $title, $body])
                <section class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6">
                    <span class="inline-flex size-11 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon :name="$icon" class="size-5" /></span>
                    <h3 class="mt-4 text-lg font-bold text-steel-950">{{ $title }}</h3>
                    <p class="mt-2 text-steel-700">{{ $body }}</p>
                </section>
            @endforeach
        </div>
    </x-section>

    @include('partials.page-motion')
</x-site-layout>
