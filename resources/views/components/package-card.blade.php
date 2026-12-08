@props(['pkg', 'heading' => 'h3', 'compareForm' => null, 'showImage' => false, 'admin' => false])
@php
    use App\Support\Labels;
    use App\Support\Pricing;
    use App\Support\Site;
    $headingId = 'pkg-'.$pkg->slug;
    $promo = $pkg->promo_state ?? $pkg->promoState();
    $image = $showImage ? ($pkg->images->firstWhere('is_cover', true) ?? $pkg->images->first()) : null;
    $poster = $showImage ? $pkg->posterImage() : null;
@endphp
@if ($poster)
{{-- Poster card: the whole card is the package poster (it shows the specs, price and inclusions).
     sizes asks for a large file on purpose: the poster's small text stays sharp when the browser scales it down. --}}
<article aria-labelledby="{{ $headingId }}" class="row-span-7 self-start overflow-hidden rounded-[var(--radius-panel)] border border-steel-300 bg-white" data-poster-card>
    @php
        $num = fn ($v) => rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
        $specs = collect([
            $pkg->inverter_kw ? 'inverter '.$num($pkg->inverter_kw).' kW' : null,
            $pkg->array_kwp ? 'solar array '.$num($pkg->array_kwp).' kWp' : null,
            $pkg->battery_kwh ? 'battery '.$num($pkg->battery_kwh).' kWh' : null,
        ])->filter()->implode(', ');
    @endphp
    <{{ $heading }} id="{{ $headingId }}" class="sr-only">{{ $pkg->name }}</{{ $heading }}>
    {{-- The poster itself is not a link (it only reacts to the mouse); the "View package" bar under it opens the package. --}}
    <div class="pkg-poster block overflow-hidden">
        <img src="{{ $poster->url($poster->bestWidth(1280), $admin) }}" srcset="{{ $poster->srcset($admin) }}" sizes="(min-width: 768px) 1280px, 200vw"
            alt="{{ $pkg->name }}: {{ $pkg->price($promo)['headline'] }}{{ $specs ? ', '.$specs : '' }}."
            width="{{ $poster->width }}" height="{{ $poster->height }}" loading="lazy" decoding="async" class="block h-auto w-full">
    </div>
    <a href="/packages/{{ $pkg->slug }}" class="flex min-h-11 items-center justify-center gap-1.5 border-t border-steel-200 px-4 font-semibold text-steel-900 hover:bg-steel-50 hover:underline">
        View package <span class="sr-only">{{ $pkg->name }}</span> <span aria-hidden="true">→</span>
    </a>
    @once
        <style>
            /* The poster is never zoomed or cropped (its text runs close to its edges): on hover the card lifts instead. */
            /* On hover the whole card lifts and the poster lights up a little; nothing is cropped. */
            [data-poster-card] { transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
            [data-poster-card] .pkg-poster img { transition: filter .25s ease; }
            [data-poster-card]:hover, [data-poster-card]:focus-within { transform: translateY(-6px); box-shadow: 0 16px 34px rgb(15 23 42 / .18); border-color: var(--color-gold-500); }
            [data-poster-card]:hover .pkg-poster img { filter: brightness(1.04) saturate(1.08); }
            @media (prefers-reduced-motion: reduce) { [data-poster-card], [data-poster-card] .pkg-poster img { transition: none; } [data-poster-card]:hover, [data-poster-card]:focus-within { transform: none; } }
        </style>
    @endonce
</article>
@else
<article aria-labelledby="{{ $headingId }}"
    class="{{ $showImage ? 'row-span-7' : 'row-span-6' }} grid grid-rows-subgrid gap-y-0 overflow-hidden rounded-[var(--radius-panel)] border bg-white p-5 sm:p-6 {{ $pkg->package_type === 'installed_system' ? 'border-steel-300' : 'border-gold-200' }}">
    @if ($showImage)
        {{-- Fixed frame: the photo is positioned inside it, so every card's image area is the same height. --}}
        {{-- The photo is not a link: it only zooms a little on hover (the title and "View package" open the package). --}}
        <div class="pkg-photo relative -mx-5 -mt-5 mb-5 block aspect-[16/10] overflow-hidden border-b border-steel-200 bg-white sm:-mx-6 sm:-mt-6">
            @if ($image)
                <x-media-image :asset="$image" :admin="$admin" sizes="(min-width: 1024px) 380px, (min-width: 768px) 50vw, 100vw" fit="contain" class="absolute inset-0" />
            @else
                <div class="absolute inset-0"><x-placeholder-image label="Package photo pending" /></div>
            @endif
        </div>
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
