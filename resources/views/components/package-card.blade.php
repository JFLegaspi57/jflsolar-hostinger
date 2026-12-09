@props(['pkg', 'heading' => 'h3', 'compareForm' => null, 'showImage' => false, 'admin' => false])
@php
    use App\Support\Labels;
    use App\Support\Pricing;
    use App\Support\Site;
    $headingId = 'pkg-'.$pkg->slug;
    $promo = $pkg->promo_state ?? $pkg->promoState();
    $image = $showImage ? ($pkg->images->firstWhere('is_cover', true) ?? $pkg->images->first()) : null;
    $poster = $showImage ? $pkg->cardImage() : null;
@endphp
@if ($poster)
{{-- Poster card: the whole card is the package poster (it shows the specs, price and inclusions).
     sizes asks for a large file on purpose: the poster's small text stays sharp when the browser scales it down. --}}
<article aria-labelledby="{{ $headingId }}" class="row-span-7 self-start" data-poster-card>
    @php
        $num = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
        $specs = collect([
            $pkg->inverter_kw ? 'inverter '.$num($pkg->inverter_kw).' kW' : null,
            $pkg->array_kwp ? 'solar array '.$num($pkg->array_kwp).' kWp' : null,
            $pkg->battery_kwh ? 'battery '.$num($pkg->battery_kwh).' kWh' : null,
        ])->filter()->implode(', ');
    @endphp
    <{{ $heading }} id="{{ $headingId }}" class="sr-only">{{ $pkg->name }}</{{ $heading }}>
    {{-- Hot Selling: sits on the card's top edge, above the poster, so it never covers the poster's text. --}}
    @if ($pkg->isHotSelling())<x-hot-badge class="pkg-hot" />@endif
    <a href="/packages/{{ $pkg->slug }}" class="pkg-poster">
        <img src="{{ $poster->url($poster->bestWidth(1280), $admin) }}" srcset="{{ $poster->srcset($admin) }}" sizes="(min-width: 768px) 1280px, 200vw"
            alt="{{ $pkg->name }}: {{ $pkg->price($promo)['headline'] }}{{ $specs ? ', '.$specs : '' }}. View package."
            width="{{ $poster->width }}" height="{{ $poster->height }}" loading="lazy" decoding="async" class="block h-auto w-full">
    </a>
    @once
        <style>
            /* The poster is never zoomed or cropped (its text runs close to its edges): on hover the whole card lifts,
               gets a deeper shadow and a gold edge, and a light sheen sweeps across it. The frame is on the link (not the
               article), so this lift does not fight the page's loading motion, which moves the article.
               Loading: when the card comes into view (partials.card-motion), the same sheen sweeps across it once. */
            .pkg-poster { position: relative; display: block; overflow: hidden; border-radius: var(--radius-panel); border: 1px solid var(--color-steel-300); background: #fff;
                transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s ease, border-color .35s ease; }
            .pkg-poster::after { content: ""; position: absolute; inset: 0; pointer-events: none; transform: translateX(-130%);
                background: linear-gradient(115deg, transparent 30%, rgb(255 255 255 / .38) 50%, transparent 70%); }
            .pkg-poster:hover, .pkg-poster:focus-visible { transform: translateY(-8px) scale(1.015); box-shadow: 0 24px 44px -14px rgb(15 23 42 / .38); border-color: var(--color-gold-500); }
            .pkg-poster:hover::after { transform: translateX(130%); transition: transform .9s ease; }
            .pkg-poster:active { transform: translateY(-3px) scale(.995); }
            [data-poster-card] { position: relative; }
            [data-poster-card] .pkg-hot { position: absolute; top: -.8rem; right: .9rem; z-index: 3; pointer-events: none; transition: transform .35s cubic-bezier(.2, .7, .2, 1); }
            [data-poster-card]:hover .pkg-hot { transform: translateY(-8px); }
            [data-card-grid]:has(.pkg-hot) { padding-top: .8rem; }
            .js-pr [data-poster-card].is-in .pkg-poster::after { animation: pkgSheen 1.1s ease backwards; animation-delay: calc(var(--pr-delay, 0s) + .45s); }
            @keyframes pkgSheen { from { transform: translateX(-130%); } to { transform: translateX(130%); } }
            @media (prefers-reduced-motion: reduce) {
                .pkg-poster, .pkg-poster:hover::after { transition: none; }
                .pkg-poster:hover, .pkg-poster:focus-visible, .pkg-poster:active { transform: none; }
                [data-poster-card]:hover .pkg-hot { transform: none; }
                .pkg-poster::after, .js-pr [data-poster-card].is-in .pkg-poster::after { display: none; animation: none; }
            }
        </style>
    @endonce
</article>
@else
<article aria-labelledby="{{ $headingId }}"
    class="{{ $showImage ? 'row-span-7' : 'row-span-6' }} grid grid-rows-subgrid gap-y-0 overflow-hidden rounded-[var(--radius-panel)] border bg-white p-5 sm:p-6 {{ $pkg->package_type === 'installed_system' ? 'border-steel-300' : 'border-gold-200' }}">
    @if ($showImage)
        {{-- Fixed frame: the photo is positioned inside it, so every card's image area is the same height. --}}
        {{-- The photo opens the package too (a duplicate of the title link, so it is hidden from screen readers and skipped by Tab). --}}
        <a href="/packages/{{ $pkg->slug }}" tabindex="-1" aria-hidden="true" class="pkg-photo relative -mx-5 -mt-5 mb-5 block aspect-[16/10] overflow-hidden border-b border-steel-200 bg-white sm:-mx-6 sm:-mt-6">
            @if ($image)
                <x-media-image :asset="$image" :admin="$admin" sizes="(min-width: 1024px) 380px, (min-width: 768px) 50vw, 100vw" fit="contain" class="absolute inset-0" />
            @else
                <div class="absolute inset-0"><x-placeholder-image label="Package photo pending" /></div>
            @endif
        </a>
        @once
            <style>
                .pkg-photo img { transition: transform .25s ease; }
                .pkg-photo:hover img { transform: scale(1.03); }
                @media (prefers-reduced-motion: reduce) { .pkg-photo img { transition: none; } .pkg-photo:hover img { transform: none; } }
            </style>
        @endonce
    @endif
    <div class="flex flex-wrap items-center gap-2">
        <x-package-type-tag :type="$pkg->package_type" />
        @if ($pkg->system_type)<span class="text-xs font-semibold tracking-wide text-steel-600 uppercase">{{ Labels::SYSTEM_TYPE[$pkg->system_type] }}</span>@endif
        @if ($pkg->is_sample && ! Site::isProduction())<x-sample-badge />@endif
    </div>
    <{{ $heading }} id="{{ $headingId }}" class="mt-3 text-xl font-bold text-steel-950">
        <a href="/packages/{{ $pkg->slug }}" class="hover:underline">{{ $pkg->name }}</a>
    </{{ $heading }}>
    <p class="mt-2 text-[0.95rem] text-steel-600">{{ $pkg->summary }}</p>
    <div class="mt-4">
        <x-spec-row :inverter="$pkg->inverter_kw" :array="$pkg->array_kwp" :battery="$pkg->battery_kwh" dense />
    </div>
    <div class="mt-5 flex-1">
        <x-price-block :price="$pkg->price($promo)" :promo="$promo" :promo-label="$pkg->promo_label" :promo-window="Pricing::promoWindow($pkg->promoStart(), $pkg->promoEnd())" />
        <p class="mt-2 flex items-center gap-1.5 text-sm text-steel-700">
            <x-icon :name="$pkg->fulfillment === 'installed' ? 'tools' : 'warehouse'" class="size-4 text-steel-500" />
            {{ Labels::FULFILLMENT[$pkg->fulfillment] }}
        </p>
    </div>
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-steel-200 pt-4">
        <a href="/packages/{{ $pkg->slug }}" class="inline-flex min-h-11 items-center gap-1.5 font-semibold text-steel-900 hover:underline">
            View package <span class="sr-only">{{ $pkg->name }}</span>
            <x-icon name="arrow" class="size-4" />
        </a>
        @if ($compareForm)
            <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold text-steel-700">
                <input type="checkbox" name="p" value="{{ $pkg->slug }}" form="{{ $compareForm }}" class="size-5 rounded border-steel-500 accent-steel-900" data-compare>
                Compare <span class="sr-only">{{ $pkg->name }}</span>
            </label>
        @endif
    </div>
</article>
@endif
