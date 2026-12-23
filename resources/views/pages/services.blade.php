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

    <x-section labelledby="who-title" id="installation">
        <x-section-heading id="who-title" :eyebrow="$t('services.who.eyebrow')" :title="$t('services.who.title')" />
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach (Services::audiences() as $a)
                <section id="{{ $a['id'] }}" aria-labelledby="{{ $a['id'] }}-title" class="rounded-[var(--radius-panel)] border border-steel-200 p-6">
                    <h3 id="{{ $a['id'] }}-title" class="text-xl font-bold text-steel-950">{{ $a['title'] }}</h3>
                    <p class="mt-2 text-steel-600">{{ $a['body'] }}</p>
                    <ul class="mt-4 space-y-1.5">
                        @foreach ($a['points'] as $p)
                            <li class="flex items-start gap-2 text-steel-800"><x-icon name="check" class="mt-1 size-4 text-gold-800" />{{ $p }}</li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
        @if (($projects ?? collect())->isNotEmpty())
            <div class="mt-14 flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <p class="text-sm font-semibold tracking-wide uppercase" style="color:#a16207">Our installations</p>
                    <h3 class="mt-1 text-2xl font-extrabold text-steel-950 sm:text-3xl">Solar PV Systems we have installed</h3>
                </div>
                <a href="/projects" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">All projects</a>
            </div>
            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $p)
                    <x-project-card :project="$p" />
                @endforeach
            </div>
        @endif
    </x-section>

    <x-section tone="muted" labelledby="process-title" id="consultancy">
        <x-section-heading id="process-title" :eyebrow="$t('services.process.eyebrow')" :title="$t('services.process.title')" :intro="$settings->service_area_note" />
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

    <x-section tone="dark" labelledby="cta-title">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 id="cta-title" class="text-3xl font-extrabold text-white">{{ $t('services.cta.title') }}</h2>
                <p class="mt-2 text-steel-300">{{ $t('services.cta.text') }} {{ $t('services.cta.call') }} <a href="{{ Site::telHref($settings->phone_e164) }}" class="font-semibold text-white underline">{{ $settings->phone_display }}</a>.</p>
            </div>
        </div>
        <p class="mt-6 text-sm text-steel-400">{{ $t('services.cta.equipment') }} <a href="/products" class="font-semibold text-white underline">{{ $t('services.cta.equipment_link') }}</a>.</p>
    </x-section>
    {{-- What we do: installation, consultancy and equipment supply (moved here from the home page, Dec 2026). --}}
    <x-section labelledby="services-title">
        <x-section-heading id="services-title" :eyebrow="PageText::get('home.services.eyebrow')" :title="PageText::get('home.services.title')" />
        <ul class="mt-10 grid gap-px overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-steel-200 md:grid-cols-3">
            @foreach (Services::services() as $s)
                <li class="flex flex-col bg-white p-6 sm:p-8">
                    <span class="inline-flex size-11 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon :name="$s['icon']" class="size-5" /></span>
                    <h3 class="mt-5 text-xl font-bold text-steel-950">{{ $s['title'] }}</h3>
                    <p class="mt-2 flex-1 text-steel-600">{{ $s['body'] }}</p>
                    <a href="{{ $s['href'] }}" class="mt-5 inline-flex min-h-11 items-center gap-1.5 font-semibold text-steel-900 hover:underline">{{ $s['cta'] }} <x-icon name="arrow" class="size-4" /></a>
                </li>
            @endforeach
        </ul>
    </x-section>
    @include('partials.page-motion')
</x-site-layout>
