@props(['product', 'admin' => false, 'heading' => 'h3'])
@php
    use App\Support\Labels;
    use App\Support\Site;
    $price = $product->price();
    $image = $product->images->firstWhere('is_cover', true) ?? $product->images->first();
    $slug = $product->category?->slug;
    $glyph = match ($slug) { 'inverters' => 'inverter', 'batteries' => 'battery', 'solar-panels' => 'panel', default => 'hardware' };
@endphp
<article class="pcard group relative flex w-full flex-col overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
    <div class="relative aspect-[4/3] overflow-hidden bg-steel-100">
        @if ($image)
            <x-media-image :asset="$image" :admin="$admin" sizes="(min-width: 1024px) 280px, (min-width: 640px) 45vw, 100vw" fit="contain" class="absolute inset-0 bg-white" />
        @else
            <x-placeholder-image label="Product photo pending" :icon="$glyph" />
        @endif
        @if ($product->isHotSelling())
            <x-hot-badge style="position: absolute; top: .65rem; left: .65rem; z-index: 3" />
        @elseif ($product->isLatest())
            <x-latest-badge style="position: absolute; top: .65rem; left: .65rem; z-index: 3" />
        @endif
    </div>
    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs font-semibold tracking-wide text-steel-600 uppercase">{{ $product->category?->name }}@if ($product->brand) · {{ $product->brand }}@endif</p>
        <{{ $heading }} class="mt-1 line-clamp-2 min-h-[2lh] text-base leading-snug font-bold text-steel-950">
            <a href="/products/{{ $product->slug }}" class="after:absolute after:inset-0 hover:underline">{{ $product->name }}</a>
        </{{ $heading }}>
        <p class="mt-0.5 min-h-[1lh] truncate font-mono text-xs text-steel-600">{{ $product->model ?? '' }}</p>
        <div class="mt-3 flex flex-1 flex-wrap items-end justify-between gap-2">
            @if (! empty($price['was']))<p class="text-xs font-semibold tabular text-red-600 line-through" style="text-decoration-color:#dc2626"><span class="sr-only">Was </span>{{ $price['was'] }}</p>@endif
            <p class="font-semibold {{ $price['hasAmount'] ? 'text-steel-950 tabular' : 'text-steel-700' }} text-sm">{{ $price['hasAmount'] ? $price['headline'] : 'Request price' }}@if ($price['hasAmount']) <span class="text-xs font-normal text-steel-600">VAT excl.</span>@endif</p>
            {{-- A small coloured dot before the availability: green = available to order, orange = ask about availability, yellow (the logo's) = available on pre-order, red = currently unavailable. --}}
            <p class="inline-flex items-center gap-1.5 text-xs text-steel-600">@if (in_array($product->availability, ['available', 'on_request', 'preorder', 'unavailable'], true))<span aria-hidden="true" data-availability-dot="{{ $product->availability }}" style="display: inline-block; width: .5rem; height: .5rem; border-radius: 999px; flex: none; background: {{ ['available' => '#16a34a', 'on_request' => '#f97316', 'preorder' => '#ffaf00', 'unavailable' => '#dc2626'][$product->availability] }}"></span>@endif{{ Labels::AVAILABILITY[$product->availability] }}</p>
        </div>
        @if ($product->is_sample && ! Site::isProduction())
            <div class="mt-2"><x-sample-badge label="Sample listing" /></div>
        @endif
    </div>
</article>
@once
    <style>
        /* Same hover as the package cards (poster cards): the card lifts, gets a deeper shadow and a gold edge, the photo zooms a little
           and a light sheen sweeps across; a light press on tap. When the card loads into view (partials.card-motion),
           the sheen sweeps across it once. Off for visitors who prefer reduced motion. */
        .pcard { transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s ease, border-color .35s ease; }
        .pcard::after { content: ""; position: absolute; inset: 0; z-index: 2; pointer-events: none; transform: translateX(-130%);
            background: linear-gradient(115deg, transparent 30%, rgb(255 255 255 / .45) 50%, transparent 70%); }
        .pcard:hover, .pcard:focus-within { transform: translateY(-6px) scale(1.015); box-shadow: 0 22px 40px -14px rgb(15 23 42 / .35); border-color: var(--color-gold-500); }
        .pcard:hover::after { transform: translateX(130%); transition: transform .9s ease; }
        .pcard:active { transform: translateY(-2px) scale(.995); }
        .pcard .aspect-\[4\/3\] img { transition: transform .35s ease; }
        .pcard:hover .aspect-\[4\/3\] img { transform: scale(1.05); }
        .js-pr [data-pr].is-in .pcard::after { animation: pcardSheen 1.1s ease backwards; animation-delay: calc(var(--pr-delay, 0s) + .45s); }
        @keyframes pcardSheen { from { transform: translateX(-130%); } to { transform: translateX(130%); } }
        @media (prefers-reduced-motion: reduce) {
            .pcard, .pcard:hover::after, .pcard .aspect-\[4\/3\] img { transition: none; }
            .pcard:hover, .pcard:focus-within, .pcard:active, .pcard:hover .aspect-\[4\/3\] img { transform: none; }
            .pcard::after { display: none; }
        }
    </style>
@endonce
