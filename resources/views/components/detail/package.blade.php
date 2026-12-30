@props(['pkg', 'settings', 'admin' => false])
@php
    use App\Support\Labels;
    use App\Support\Pricing;
    use App\Support\Site;
    use App\Support\Ui;
    $askHref = '/contact?package='.rawurlencode($pkg->slug).'#quote';
    $warranty = $pkg->warranty_terms ?: ($settings->general_warranty ?: 'Warranty terms to be confirmed.');
    $promo = $pkg->promo_state ?? $pkg->promoState();
    // Quote-only packages (no price shown) are not sold online: no Add to Cart or parts builder, just Ask About This Package.
    $build = $pkg->pricing_mode === 'quote' ? [] : \App\Support\PackageBuilder::lines($pkg);
    $custom = $build ? [] : \App\Support\PackageCustomizer::lines($pkg);
    $datasheets = \App\Support\PackageDatasheets::for($pkg);
    // Duo/Trio combos: the parts' separate price crossed out above the package price, with the saving.
    $shownPrice = $pkg->price($promo);
    if (str_ends_with((string) $pkg->slug, '-package-combo') && $shownPrice['hasAmount'] && empty($shownPrice['was']) && $pkg->pricing_mode === 'fixed') {
        $wasTotal = \App\Support\PackageBuilder::partsWasTotal($pkg);
        if ($wasTotal > (float) $pkg->price_php) {
            $shownPrice['was'] = Pricing::formatPhp($wasTotal);
            $shownPrice['save'] = Pricing::formatPhp($wasTotal - (float) $pkg->price_php);
            $shownPrice['wasLabel'] = $wasTotal > \App\Support\PackageBuilder::partsWasTotal($pkg, false) ? 'Regular price' : 'Main parts total';
        }
    }
    // GoodWe inverter + GoodWe Lynx battery (Full packages): 10 years replacement on both, shown under the price.
    $tenYear = false;
    if (! str_contains((string) $pkg->slug, 'diy-kit') && ! str_contains((string) $pkg->slug, 'introductory')) {
        $first = [];
        foreach ((array) $pkg->components as $c) {
            $first[strtolower(trim((string) ($c['label'] ?? '')))] = strtolower((string) (($c['products'] ?? [])[0] ?? ''));
        }
        $inv = $first['hybrid inverter'] ?? ($first['inverter'] ?? '');
        $bat = $first['battery'] ?? ($first['batteries'] ?? '');
        $tenYear = str_starts_with($inv, 'goodwe-') && str_starts_with($bat, 'goodwe-lynx');
    }
    $poster = $pkg->posterImage();
    $banner = $pkg->bannerImage();
    // Complete packages and Duo/Trio combos: About, Included, Not included and Installation in boxes in the side column.
    $boxed = $pkg->hasPosterLayout();
    // Duo/Trio combos: About, Included, Not included and Installation in the main column, to fill the space under the builder (JF, 27 Dec 2026).
    $combo = str_ends_with((string) $pkg->slug, '-package-combo');
    if ($combo) { $boxed = false; }
    // With a banner, the product photo (cover) is already shown at the top, so the gallery skips it too.
    $phoneHero = $pkg->phoneImage();
    // The list card poster ("-card" in its file name) is only for the package lists, not the gallery.
    $gallery = $pkg->images->reject(fn ($m) => ($poster && $m->id === $poster->id) || ($phoneHero && $m->id === $phoneHero->id) || ($banner && ($m->id === $banner->id || $m->is_cover)) || str_contains((string) $m->file_name, '-card'))->values();
@endphp
{{-- Shared by the public page and the admin draft preview ($admin = staff-only media URLs). --}}
<article aria-labelledby="pkg-title">
    <div class="border-b border-steel-200 bg-steel-50">
        <x-container class="py-8 sm:py-10">
            <x-breadcrumbs :items="[['href' => '/', 'label' => 'Home'], ['href' => '/packages', 'label' => 'Packages'], ['label' => $pkg->name]]" />
            @if ($banner)
                {{-- Banner: on computers the package name and summary sit inside the banner, over its empty left part;
                     on tablets the text is above the banner; on phones the poster (if any) replaces the banner. --}}
                <style>
                    .pkg-hero { margin-top: 1.75rem; display: block; width: 100%; margin-inline: auto; }
                    @media (min-width: 1024px) {
                        /* Text and banner share one grid cell: the box is as tall as whichever is taller, so the text is never
                           cut off at any width or zoom (a long name or summary makes the box grow; the banner stays centred). */
                        .pkg-herobox { position: relative; display: grid; margin-top: 1.5rem; overflow: hidden; border: 1px solid var(--color-steel-300); border-radius: var(--radius-panel); background: #fff; box-shadow: 0 1px 2px rgb(0 0 0 / .05); }
                        .pkg-herobox > * { grid-area: 1 / 1; min-width: 0; }
                        .pkg-herotext { position: relative; z-index: 1; width: 40%; padding: 1.75rem 2.5rem; display: flex; flex-direction: column; justify-content: center; }
                        .pkg-herotext > :first-child { margin-top: 0; }
                        .pkg-herotext h1 { font-size: clamp(1.75rem, 2.6vw, 2.25rem); line-height: 1.15; overflow-wrap: anywhere; }
                        .pkg-herotext h1 + p { font-size: clamp(1rem, 1.35vw, 1.125rem); }
                        .pkg-herobox .pkg-hero { align-self: center; margin-top: 0; border: 0; border-radius: 0; box-shadow: none; }
                    }
                </style>
                <div class="pkg-herobox" data-hero>
                    <div class="pkg-herotext">
            <div class="mt-6 flex flex-wrap items-center gap-2">
                <x-package-type-tag :type="$pkg->package_type" />
                @if ($pkg->system_type)<span class="text-sm font-semibold tracking-wide text-steel-600 uppercase">{{ Labels::SYSTEM_TYPE[$pkg->system_type] }}</span>@endif
                @if ($pkg->isHotSelling())<x-hot-badge />@endif
                @if ($pkg->is_sample && ! Site::isProduction())<x-sample-badge label="Sample package" />@endif
            </div>
            <h1 id="pkg-title" class="mt-3 max-w-3xl text-3xl font-extrabold text-steel-950 sm:text-4xl">{{ $pkg->name }}</h1>
            <p class="mt-3 max-w-2xl text-lg text-steel-600">{{ $pkg->summary }}</p>
            <p class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-steel-800"><x-icon name="check" class="size-4 text-gold-800" /> {{ Labels::PACKAGE_TYPE_HINT[$pkg->package_type] }}</p>
                    </div>
                    @php $phone = $phoneHero ?? $poster ?? $banner; @endphp
                    <div class="pkg-hero pkg-tilt overflow-hidden rounded-[var(--radius-panel)] border border-steel-300 bg-white shadow-sm" data-pkg-tilt data-wide-banner>
                        <picture>
                            <source media="(min-width: 640px)" srcset="{{ $banner->srcset($admin) }}" sizes="(min-width: 1216px) 1152px, 100vw" width="{{ $banner->width }}" height="{{ $banner->height }}">
                            <img src="{{ $phone->url($phone->bestWidth(1280), $admin) }}" srcset="{{ $phone->srcset($admin) }}" sizes="100vw"
                                alt="{{ $pkg->name }}: {{ $pkg->package_type === 'installed_system' ? 'the complete package materials' : 'the package equipment' }}" width="{{ $phone->width }}" height="{{ $phone->height }}" fetchpriority="high" decoding="async" class="block h-auto w-full">
                        </picture>
                        <span class="pkg-glare" aria-hidden="true"></span>
                    </div>
                </div>
            @else
                @if ($poster)
                    <style>
                        .pkg-banner-poster { margin-top: 1.75rem; width: 100%; margin-inline: auto; }
                        @media (min-width: 1024px) {
                            .pkg-banner { display: grid; grid-template-columns: minmax(0, 1fr) 22rem; gap: 2.5rem; align-items: center; }
                            .pkg-banner-poster { margin-top: 0; max-width: none; }
                        }
                    </style>
                @endif
                <div class="{{ $poster ? 'pkg-banner' : '' }}">
                    <div class="min-w-0">
            <div class="mt-6 flex flex-wrap items-center gap-2">
                <x-package-type-tag :type="$pkg->package_type" />
                @if ($pkg->system_type)<span class="text-sm font-semibold tracking-wide text-steel-600 uppercase">{{ Labels::SYSTEM_TYPE[$pkg->system_type] }}</span>@endif
                @if ($pkg->isHotSelling())<x-hot-badge />@endif
                @if ($pkg->is_sample && ! Site::isProduction())<x-sample-badge label="Sample package" />@endif
            </div>
            <h1 id="pkg-title" class="mt-3 max-w-3xl text-3xl font-extrabold text-steel-950 sm:text-4xl">{{ $pkg->name }}</h1>
            <p class="mt-3 max-w-2xl text-lg text-steel-600">{{ $pkg->summary }}</p>
            <p class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-steel-800"><x-icon name="check" class="size-4 text-gold-800" /> {{ Labels::PACKAGE_TYPE_HINT[$pkg->package_type] }}</p>
                    </div>
                    @if ($poster)
                        <div class="pkg-banner-poster pkg-tilt block overflow-hidden rounded-[var(--radius-panel)] border border-steel-300 bg-white shadow-sm" data-pkg-tilt data-poster-banner>
                            {{-- Phones: the "-phone" picture (no title or price box, both already on the page) when there is one. --}}
                            @if ($phoneHero)
                                <picture>
                                    <source media="(min-width: 640px)" srcset="{{ $poster->srcset($admin) }}" sizes="(min-width: 1024px) 352px, 100vw" width="{{ $poster->width }}" height="{{ $poster->height }}">
                                    <img src="{{ $phoneHero->url($phoneHero->bestWidth(1280), $admin) }}" srcset="{{ $phoneHero->srcset($admin) }}" sizes="100vw"
                                        alt="{{ $poster->alt }}" width="{{ $phoneHero->width }}" height="{{ $phoneHero->height }}" fetchpriority="high" decoding="async" class="block h-auto w-full">
                                </picture>
                            @else
                            <img src="{{ $poster->url($poster->bestWidth(1280), $admin) }}" srcset="{{ $poster->srcset($admin) }}" sizes="(min-width: 1024px) 352px, 100vw"
                                alt="{{ $poster->alt }}" width="{{ $poster->width }}" height="{{ $poster->height }}" fetchpriority="high" decoding="async" class="block h-auto w-full">
                            @endif
                            <span class="pkg-glare" aria-hidden="true"></span>
                        </div>
                    @endif
                </div>
            @endif
        </x-container>
    </div>
    @if ($banner || $poster)
        {{-- The banner / cover poster is not a link: it leans toward the mouse, zooms a little and shows a soft light
             reflection (mouse and trackpad only; phones and "reduce motion" users get the still picture). --}}
        <style>
            .pkg-tilt { position: relative; perspective: 1100px; }
            .pkg-tilt .pkg-glare { position: absolute; inset: 0; opacity: 0; pointer-events: none; }
            @media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
                .pkg-tilt img { transform: rotateX(var(--tilt-y, 0deg)) rotateY(var(--tilt-x, 0deg)) translate3d(var(--shift-x, 0px), var(--shift-y, 0px), 0) scale(var(--tilt-zoom, 1)); transition: transform .7s cubic-bezier(.2, .7, .2, 1); will-change: transform; }
                .pkg-tilt.is-tilting img { transition-duration: .15s; }
                .pkg-tilt .pkg-glare { background: radial-gradient(circle at var(--glare-x, 50%) var(--glare-y, 50%), rgb(255 255 255 / .3), transparent 45%); mix-blend-mode: soft-light; transition: opacity .5s; }
                .pkg-tilt.is-tilting .pkg-glare { opacity: 1; }
            }
        </style>
        <script>
            (function () {
                if (!window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)').matches) return;
                document.querySelectorAll('[data-pkg-tilt]').forEach(function (el) {
                    var zone = el.closest('[data-hero]') || el, frame = 0, px = 0, py = 0;
                    function apply() {
                        frame = 0;
                        el.style.setProperty('--tilt-x', (px * 6).toFixed(2) + 'deg');
                        el.style.setProperty('--tilt-y', (-py * 4).toFixed(2) + 'deg');
                        el.style.setProperty('--shift-x', (-px * 10).toFixed(1) + 'px');
                        el.style.setProperty('--shift-y', (-py * 8).toFixed(1) + 'px');
                        el.style.setProperty('--glare-x', ((px + 0.5) * 100).toFixed(1) + '%');
                        el.style.setProperty('--glare-y', ((py + 0.5) * 100).toFixed(1) + '%');
                    }
                    zone.addEventListener('pointermove', function (e) {
                        var r = el.getBoundingClientRect();
                        px = Math.max(-0.5, Math.min(0.5, (e.clientX - r.left) / r.width - 0.5));
                        py = Math.max(-0.5, Math.min(0.5, (e.clientY - r.top) / r.height - 0.5));
                        el.classList.add('is-tilting');
                        el.style.setProperty('--tilt-zoom', '1.05');
                        if (!frame) frame = requestAnimationFrame(apply);
                    });
                    zone.addEventListener('pointerleave', function () {
                        px = py = 0; el.classList.remove('is-tilting'); el.style.setProperty('--tilt-zoom', '1'); apply();
                    });
                });
            })();
        </script>
    @endif

    <x-container class="grid gap-10 py-10 lg:grid-cols-[1fr_22rem] lg:py-14">
        <aside aria-label="Price and inquiry" class="{{ $datasheets || ($pkg->description && $boxed) ? '' : 'lg:sticky lg:top-28' }} lg:col-start-2 lg:row-start-1 lg:self-start">
            <div class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                {{-- The package price; hidden once the visitor opens Customize This Package (the estimate is shown there). --}}
                <div data-aside-price>
                    <x-price-block :price="$shownPrice" :promo="$promo" :promo-label="$pkg->promo_label" :promo-window="Pricing::promoWindow($pkg->promoStart(), $pkg->promoEnd())" size="lg" />
                    {{-- Duo/Trio: the badge follows the chosen inverter and battery (10 years GoodWe + Lynx, 5 years GoodWe part only, none otherwise) (JF, 27 Dec 2026). --}}
                    @if ($tenYear || $combo)
                        <div data-warranty-badge class="mt-4 rounded-xl px-4 py-3 text-center" style="background:#F5A623;color:#1F2A3D" @unless ($tenYear) hidden @endunless>
                            <p data-wb-title class="font-display text-lg leading-tight font-extrabold uppercase">10-Year Replacement Warranty</p>
                            <p data-wb-sub class="text-sm font-semibold">GoodWe inverter + GoodWe Lynx battery</p>
                        </div>
                    @endif
                </div>
                @if ($build)
                    {{-- Buyable online: one action only (no inquiry or call buttons). --}}
                    {{-- Adds the package to the basket straight away, with the parts and quantities currently chosen in "Build your package". --}}
                    <button type="submit" form="pkg-build-form" class="{{ Ui::button('primary', 'lg', 'mt-6 w-full') }}"><x-icon name="cart" class="size-5" /> Add to Cart</button>
                    @if (! $admin && $pkg->price_php && config('package_quotations.'.$pkg->slug))
                        @include('partials.quotation-download', ['pkg' => $pkg, 'note' => 'Equipment only · pickup price · VAT exclusive'])
                    @endif
                @else
                    <a href="{{ $askHref }}" class="{{ Ui::button('primary', 'lg', 'mt-6 w-full') }}" data-ask-package>Ask About This Package</a>
                    {{-- No Customize button on the Introductory and Full packages (installed systems) (JF, 27 Dec 2026). --}}
                    @if ($custom && $pkg->package_type !== 'installed_system')<a href="#customize" class="{{ Ui::button('secondary', 'lg', 'mt-3 w-full') }}">Customize This Package</a>@endif
                    {{-- The same package's materials without installation (an equipment bundle whose slug is this slug + "-materials-only"). --}}
                    @php $materialsOnly = $pkg->package_type === 'installed_system' ? \App\Support\PublicContent::snapshot()['packages']->first(fn ($m) => $m->slug === $pkg->slug.'-materials-only' && $m->package_type === 'equipment_bundle') : null; @endphp
                    @if ($materialsOnly)<a href="/packages/{{ $materialsOnly->slug }}" class="{{ Ui::button('secondary', 'lg', 'mt-3 w-full') }}">Materials Only (without installation)</a>@endif
                    @if (! $admin && $pkg->price_php && config('package_quotations.'.$pkg->slug))
                        @include('partials.quotation-download', ['pkg' => $pkg, 'note' => 'Includes installation · VAT exclusive'])
                    @endif
                    <a href="{{ Site::telHref($settings->phone_e164) }}" class="mt-3 flex min-h-11 items-center justify-center gap-2 font-semibold text-steel-900 hover:underline"><x-icon name="phone" class="size-4" /> Call {{ $settings->phone_display }}</a>
                @endif
                @if ($settings->service_area_note && ! $combo)<p class="mt-4 border-t border-steel-200 pt-4 text-sm text-steel-600">{{ $settings->service_area_note }}</p>@endif
            </div>
                @if ($datasheets)
                    <section aria-labelledby="datasheets-title" data-package-datasheets class="mt-5 rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <style>
                            [data-package-datasheets] .ds-link { margin-inline: -.5rem; padding-inline: .5rem; border-radius: var(--radius-control); text-decoration-color: var(--color-steel-300); transition: background-color .15s ease, color .15s ease, text-decoration-color .15s ease; }
                            [data-package-datasheets] .ds-link svg { transition: transform .15s ease; }
                            [data-package-datasheets] .ds-link:hover, [data-package-datasheets] .ds-link:focus-visible { background: var(--color-gold-50); color: var(--color-steel-950); text-decoration-color: var(--color-gold-500); }
                            [data-package-datasheets] .ds-link:hover svg, [data-package-datasheets] .ds-link:focus-visible svg { transform: translateY(2px); }
                            @media (prefers-reduced-motion: reduce) { [data-package-datasheets] .ds-link, [data-package-datasheets] .ds-link svg { transition: none; } }
                        </style>
                        <h2 id="datasheets-title" class="mb-1 text-lg font-bold text-steel-950">Datasheets &amp; manuals</h2>
                        <p class="mb-3 text-sm text-steel-600">Datasheets and user manuals of the main components, from the manufacturers (PDF).</p>
                        <div class="divide-y divide-steel-200">
                            @foreach ($datasheets as $group)
                                <div class="py-3">
                                    <h3 class="text-xs font-semibold tracking-wide text-steel-600 uppercase">{{ $group['label'] }}</h3>
                                    <ul class="mt-1">
                                        @foreach ($group['products'] as $p)
                                            <li>
                                                <p class="mt-1 text-[0.95rem] font-semibold text-steel-900">{{ trim(($p->brand ? $p->brand.' ' : '').$p->name) }}</p>
                                                @if ($p->datasheet)
                                                    <a href="{{ $p->datasheet->url(null, $admin) }}" download class="ds-link inline-flex min-h-11 items-center gap-2 font-semibold text-steel-900 underline">
                                                        <x-icon name="file" class="size-5 shrink-0 text-gold-800" /><span>Datasheet<span class="sr-only"> of {{ $p->name }}</span> (PDF)</span>
                                                    </a>
                                                @endif
                                                @if ($p->manual)
                                                    <a href="{{ $p->manual->url(null, $admin) }}" @if ($p->manual->externalUrl()) target="_blank" rel="noopener" @else download @endif class="ds-link {{ $p->datasheet ? 'ml-4' : '' }} inline-flex min-h-11 items-center gap-2 font-semibold text-steel-900 underline">
                                                        <x-icon name="file" class="size-5 shrink-0 text-gold-800" /><span>User manual<span class="sr-only"> of {{ $p->name }}</span> (PDF)</span>
                                                    </a>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
                {{-- Complete packages: "About this package" in its own box under the datasheets. --}}
                @if ($pkg->description && $boxed)
                    <section aria-labelledby="about-title" data-about-package class="mt-5 rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <h2 id="about-title" class="mb-2 text-lg font-bold text-steel-950">About this package</h2>
                        <x-paragraphs :text="$pkg->description" class="text-[0.95rem] text-steel-700" />
                    </section>
                @endif
                {{-- Complete packages: Included and Not included, each in its own box under "About this package". --}}
                @if ($boxed)
                    @foreach ([['incl', 'Included', $pkg->inclusions ?? [], 'check', 'text-ok-700'], ['excl', 'Not included', $pkg->exclusions ?? [], 'x', 'text-danger-700']] as [$id, $label, $items, $icon, $tone])
                        <section aria-labelledby="{{ $id }}-title" data-{{ $id }}-box class="mt-5 rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                            <h2 id="{{ $id }}-title" class="text-lg font-bold text-steel-950">{{ $label }}</h2>
                            @if ($items)
                                <ul class="mt-3 space-y-2">
                                    @foreach ($items as $x)
                                        <li class="flex items-start gap-2 text-[0.95rem] text-steel-800"><x-icon :name="$icon" class="mt-1 size-4 {{ $tone }}" />{{ $x }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-3 text-steel-600">Confirmed in your quotation.</p>
                            @endif
                        </section>
                    @endforeach
                    {{-- Installation and pickup/delivery, in their own box under "Not included". --}}
                    <section aria-label="Installation, pickup and delivery" data-install-box class="mt-5 rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-bold tracking-wide text-steel-950 uppercase">Installation</dt>
                                <dd class="mt-1 text-[0.95rem] text-steel-700">{{ $pkg->installation_terms ?: 'Confirmed during quotation.' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-bold tracking-wide text-steel-950 uppercase">Pickup and delivery</dt>
                                <dd class="mt-1 text-[0.95rem] text-steel-700">{{ Labels::FULFILLMENT[$pkg->fulfillment] }}@if ($pkg->fulfillment_notes)<span class="block text-sm text-steel-600">{{ $pkg->fulfillment_notes }}</span>@endif</dd>
                            </div>
                        </dl>
                    </section>
                @endif
                {{-- Duo/Trio combos: only "Not included", at the bottom of the side column (JF, 27 Dec 2026). --}}
                @if ($combo)
                    <section aria-labelledby="excl-title" data-excl-box class="mt-5 rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <h2 id="excl-title" class="text-lg font-bold text-steel-950">Not included</h2>
                        @if ($pkg->exclusions ?? [])
                            <ul class="mt-3 space-y-2">
                                @foreach ($pkg->exclusions as $x)
                                    <li class="flex items-start gap-2 text-[0.95rem] text-steel-800"><x-icon name="x" class="mt-1 size-4 text-danger-700" />{{ $x }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-3 text-steel-600">Confirmed in your quotation.</p>
                        @endif
                    </section>
                @endif
        </aside>
        <div class="min-w-0 space-y-10 lg:col-start-1 lg:row-start-1">
            <section aria-labelledby="capacity-title">
                <h2 id="capacity-title" class="mb-3 text-xl font-bold text-steel-950">System capacity</h2>
                <x-spec-row :inverter="$pkg->inverter_kw" :array="$pkg->array_kwp" :battery="$pkg->battery_kwh" />
            </section>

            @if ($est = \App\Support\SolarEstimate::for($pkg))
                @php
                    $nf = fn ($v, $d = 0) => number_format($v, $d);
                    $analysis = '/packages/'.$pkg->slug.'/solar-analysis';
                    $hasPrice = $est['price'] > 0;
                    $tables = [
                        'Production Forecast' => [
                            ['expand', 'PV array power', rtrim(rtrim(number_format($est['kwp'], 2), '0'), '.').' kWp', 'output'],
                            ['panel', 'PV array surface', $nf($est['area'], 2).' m²', 'surface'],
                            ['bulb', 'Annual production', $nf($est['annual_kwh']).' kWh', 'production'],
                            ['sun', 'PV system coverage', '100% on average', 'coverage'],
                            ['leaf', 'CO₂ emissions avoided', $nf($est['co2'] / 1000, 2).' tons/yr', 'co2'],
                        ],
                        'Financial Analysis' => [
                            ['file', 'Total investment cost', $hasPrice ? '₱'.$nf($est['price']) : 'With the quotation', 'basis'],
                            ['chart', 'Assessment period', config('solar_estimate.years').' years', 'cost'],
                            ['chart', 'Internal Rate of Return', $hasPrice && $est['irr'] !== null ? $nf($est['irr'] * 100, 2).'%' : 'With the quotation', 'return'],
                            ['chart', 'Return On Investment', $hasPrice ? $nf($est['payback'], 1).' years' : 'With the quotation', 'payback'],
                            ['bolt', 'Electricity production cost', $hasPrice ? '₱'.$nf($est['cost_per_kwh'], 2).' /kWh' : 'With the quotation', 'cost'],
                        ],
                    ];
                @endphp
                <style>
                    [data-solar-overview] .ov-row { transition: background-color .15s ease; }
                    [data-solar-overview] .ov-row svg { transition: transform .2s ease, color .2s ease; }
                    [data-solar-overview] .ov-row:hover { background: var(--color-gold-50); }
                    [data-solar-overview] .ov-row:hover svg { transform: scale(1.2) rotate(-8deg); color: var(--color-gold-500); }
                    @media (prefers-reduced-motion: reduce) { [data-solar-overview] .ov-row, [data-solar-overview] .ov-row svg { transition: none; } [data-solar-overview] .ov-row:hover svg { transform: none; } }
                </style>
                <section aria-labelledby="overview-title" data-solar-overview>
                    <h2 id="overview-title" class="mb-1 text-xl font-bold text-steel-950">Production Forecast & Financial Analysis</h2>
                    <p class="mb-3 text-steel-600">Estimated figures for this package, with Meralco's current rate of ₱{{ $nf(config('solar_estimate.tariff'), 4) }}/kWh.</p>
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ($tables as $title => $rows)
                            <div>
                                <h3 class="mb-2 text-sm font-bold tracking-wide text-steel-600 uppercase">{{ $title }}</h3>
                                <dl class="divide-y divide-steel-200 rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                                    @foreach ($rows as [$icon, $label, $value])
                                        <div class="ov-row flex items-center gap-3 px-3 py-2.5">
                                            <x-icon :name="$icon" class="size-5 text-gold-800" />
                                            <dt class="min-w-0 flex-1 text-[0.95rem] text-steel-700">{{ $label }}</dt>
                                            <dd class="text-right text-[0.95rem] font-semibold text-steel-950 tabular">{{ $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-sm text-steel-600">Based on {{ config('solar_estimate.sun_hours') }} peak sun hours a day, an {{ round(config('solar_estimate.performance_ratio', 1) * 100) }}% performance ratio (weather, temperature and losses), the inverter's own consumption and a {{ config('solar_estimate.years') }}-year assessment period. Actual results depend on your roof, consumption and tariff.</p>
                    @auth
                        {{-- Staff only (signed in to the admin): the formulas and worked figures. --}}
                        <p class="mt-2"><a href="{{ $analysis }}" class="font-semibold underline" style="color:#b42318">How these figures are calculated → (staff only)</a></p>
                    @endauth
                </section>
            @endif

            @if ($vs = \App\Support\PackageVersus::for($pkg))
                @include('partials.package-versus', ['vs' => $vs])
            @endif

            {{-- Every package with online parts (Duo, Trio, DIY kits, materials) gets the parts builder: inverter, panels and battery can be changed. --}}
            @if ($build && str_contains((string) $pkg->slug, 'diy-kit'))
                {{-- DIY kits: the components list only, no part prices or drop-down menus (JF, 27 Dec 2026). The parts form stays hidden so Add to Cart adds the kit as listed. --}}
                @include('partials.package-components', ['pkg' => $pkg])
                <div hidden><x-package-builder :lines="$build" :action="'/packages/'.$pkg->slug.'/basket'" :package-price="$pkg->pricing_mode === 'fixed' && $pkg->price_php ? (float) $pkg->price_php : null" /></div>
            @elseif ($build)
                <x-package-builder :lines="$build" :no-addons="str_ends_with((string) $pkg->slug, '-package-combo')" :action="'/packages/'.$pkg->slug.'/basket'" :package-price="$pkg->pricing_mode === 'fixed' && $pkg->price_php ? (float) $pkg->price_php : null" />
            @elseif ($custom)
                @include('partials.package-components', ['pkg' => $pkg])
                <x-package-customizer :pkg="$pkg" :lines="$custom" />
            @endif

            @if ($gallery->isNotEmpty())
                <section aria-label="Package images" class="grid gap-3 sm:grid-cols-2">
                    @foreach ($gallery as $i => $img)
                        <figure class="overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 {{ $i === 0 ? 'sm:col-span-2' : '' }}">
                            @if ($img->width && $img->height && $img->height > $img->width)
                                {{-- Portrait (a package poster): shown whole, never cropped. --}}
                                <div class="bg-white" style="aspect-ratio: 3 / 4"><x-media-image :asset="$img" :admin="$admin" sizes="(min-width: 1024px) 700px, 100vw" :priority="$i === 0" fit="contain" /></div>
                            @else
                                <div class="aspect-[16/10]"><x-media-image :asset="$img" :admin="$admin" sizes="(min-width: 1024px) 700px, 100vw" :priority="$i === 0" /></div>
                            @endif
                            <figcaption class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 px-3 py-2 text-sm text-steel-600">
                                <span>{{ $img->caption }}</span>
                                <a href="{{ $img->url(max($img->widths ?: [640]), $admin) }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center font-semibold text-steel-900 underline">Open full-size image<span class="sr-only"> (opens in a new tab)</span></a>
                            </figcaption>
                        </figure>
                    @endforeach
                </section>
            @endif

            @if (! empty($pkg->components) && ! $custom && ! ($build && str_contains((string) $pkg->slug, 'diy-kit')) && ! str_ends_with((string) $pkg->slug, '-package-combo'))
                <section aria-labelledby="components-title" data-components-list>
                    <h2 id="components-title" class="mb-3 text-xl font-bold text-steel-950">Components</h2>
                    <div class="overflow-hidden rounded-[var(--radius-panel)] border border-steel-200">
                        <table class="w-full text-left text-[0.95rem]">
                            <caption class="sr-only">Components in {{ $pkg->name }}</caption>
                            <thead class="bg-steel-50 text-xs tracking-wide text-steel-600 uppercase">
                                <tr><th scope="col" class="px-4 py-2.5 font-semibold">Component</th><th scope="col" class="px-4 py-2.5 font-semibold">Details</th><th scope="col" class="px-4 py-2.5 text-right font-semibold">Qty</th></tr>
                            </thead>
                            <tbody class="divide-y divide-steel-200">
                                @foreach ($pkg->components as $c)
                                    <tr>
                                        <th scope="row" class="px-4 py-3 font-semibold text-steel-900">{{ $c['label'] ?? '' }}</th>
                                        <td class="px-4 py-3 text-steel-700">{{ $c['detail'] ?? '' }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap text-steel-700 tabular">{{ ($c['quantity'] ?? null) ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif


            @if (! $boxed && ! $combo)
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ([['incl', 'Included', $pkg->inclusions ?? [], 'check', 'text-ok-700'], ['excl', 'Not included', $pkg->exclusions ?? [], 'x', 'text-danger-700']] as [$id, $label, $items, $icon, $tone])
                    <section aria-labelledby="{{ $id }}-title" class="rounded-[var(--radius-panel)] border border-steel-200 p-5">
                        <h2 id="{{ $id }}-title" class="text-lg font-bold text-steel-950">{{ $label }}</h2>
                        @if ($items)
                            <ul class="mt-3 space-y-2">
                                @foreach ($items as $x)
                                    <li class="flex items-start gap-2 text-steel-800"><x-icon :name="$icon" class="mt-1 size-4 {{ $tone }}" />{{ $x }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-3 text-steel-600">Confirmed in your quotation.</p>
                        @endif
                    </section>
                @endforeach
            </div>
            @endif

            {{-- Duo/Trio: About, Installation, Pickup and delivery, and Warranty each in its own card (JF, 27 Dec 2026). --}}
            @if ($combo)
                <div class="grid gap-5 sm:grid-cols-2">
                    @if ($pkg->description)
                        <section aria-labelledby="about-title" data-about-package class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm sm:col-span-2">
                            <h2 id="about-title" class="mb-2 text-lg font-bold text-steel-950">About this package</h2>
                            <x-paragraphs :text="$pkg->description" class="text-[0.95rem] text-steel-700" />
                        </section>
                    @endif
                    <section aria-labelledby="inst-title" class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <h2 id="inst-title" class="text-lg font-bold text-steel-950">Installation</h2>
                        <p class="mt-2 text-[0.95rem] text-steel-700">{{ $pkg->installation_terms ?: 'Confirmed during quotation.' }}</p>
                    </section>
                    <section aria-labelledby="pick-title" class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm">
                        <h2 id="pick-title" class="text-lg font-bold text-steel-950">Pickup and delivery</h2>
                        <p class="mt-2 text-[0.95rem] text-steel-700">{{ Labels::FULFILLMENT[$pkg->fulfillment] }}@if ($pkg->fulfillment_notes)<span class="mt-1 block text-sm text-steel-600">{{ $pkg->fulfillment_notes }}</span>@endif</p>
                    </section>
                    <section aria-labelledby="warr-title" class="rounded-[var(--radius-panel)] border border-steel-300 bg-white p-6 shadow-sm sm:col-span-2">
                        <h2 id="warr-title" class="text-lg font-bold text-steel-950">Warranty</h2>
                        <div data-warranty-body class="mt-2 space-y-2 text-[0.95rem] text-steel-700"><x-paragraphs :text="$warranty" class="space-y-2" /></div>
                    </section>
                </div>
            @else
            @if ($pkg->description && ! $boxed)
                <section aria-labelledby="about-title">
                    <h2 id="about-title" class="mb-2 text-xl font-bold text-steel-950">About this package</h2>
                    <x-paragraphs :text="$pkg->description" class="max-w-2xl text-steel-700" />
                </section>
            @endif

            <dl class="grid gap-x-8 gap-y-5 border-t border-steel-200 pt-8 sm:grid-cols-2">
                @if (! $boxed)
                <div>
                    <dt class="text-sm font-bold tracking-wide text-steel-950 uppercase">Installation</dt>
                    <dd class="mt-1 text-steel-700">{{ $pkg->installation_terms ?: 'Confirmed during quotation.' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-bold tracking-wide text-steel-950 uppercase">Pickup and delivery</dt>
                    <dd class="mt-1 text-steel-700">{{ Labels::FULFILLMENT[$pkg->fulfillment] }}@if ($pkg->fulfillment_notes)<span class="block text-sm text-steel-600">{{ $pkg->fulfillment_notes }}</span>@endif</dd>
                </div>
                @endif
                <div class="sm:col-span-2">
                    <dt class="text-sm font-bold tracking-wide text-steel-950 uppercase">Warranty</dt>
                    <dd class="mt-1 text-steel-700"><x-paragraphs :text="$warranty" class="space-y-2" /></dd>
                </div>
            </dl>
            @endif
        </div>
    </x-container>
</article>
