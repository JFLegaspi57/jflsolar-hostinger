@php
    use App\Support\Site;
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6';
    $byCategory = $products->groupBy('category_id');
@endphp
<x-site-layout title="Solar PV Supply" path="/services/supply" :reviews-above-footer="false"
    description="Solar PV equipment supply from our warehouse in Dasmariñas, Cavite: solar panels, inverters, 51.2V batteries, mounting and protection, with free technical support for buyers.">
    {{-- Taller banner on this page so the whole stack (boxes and crates) shows. --}}
    <style>
        section.hero-tall .hero-media img { object-fit: contain !important; object-position: left center !important; }
        @media (min-width: 64rem) { section.hero-tall { min-height: min(46rem, 88vh); } }
        @media (max-width: 63.99rem) { section.hero-tall .hero-media { height: auto; aspect-ratio: 8 / 9; } }
    </style>
    <x-page-hero eyebrow="Services" title="Solar PV Supply"
        intro="Solar panels, inverters, 51.2V batteries, mounting and protection, from our warehouse in Dasmariñas, Cavite. For Pro-DIYers, installers and Solar PV companies, with free technical support."
        image="/images/supply-stack4-1280.jpg" srcset="/images/supply-stack4-640.jpg 640w, /images/supply-stack4-960.jpg 960w, /images/supply-stack4-1280.jpg 1280w, /images/supply-stack4-1920.jpg 1920w"
        imageAlt="GoodWe batteries and crated battery packs on pallets in the JFL Solar warehouse in Dasmariñas" focus="50% 30%" :tall="true" />

    <x-section labelledby="cat-title">
        <x-section-heading id="cat-title" eyebrow="What we supply" title="Our products" intro="Choose a category to see all its products, prices and datasheets." />
        <style>
            #supply-cards a .sc-img img { transition: transform .6s cubic-bezier(.2, .7, .2, 1); }
            #supply-cards a:hover .sc-img img, #supply-cards a:focus-visible .sc-img img { transform: scale(1.06); }
            #supply-cards .svc-more span { display: inline-block; transition: transform .3s ease; }
            #supply-cards a:hover .svc-more span, #supply-cards a:focus-visible .svc-more span { transform: translateX(6px); }
            .brand-chip { transition: transform .25s cubic-bezier(.2, .7, .2, 1), box-shadow .25s ease, background-color .25s ease, border-color .25s ease; animation: chipIn .5s cubic-bezier(.2, .7, .2, 1) backwards; animation-delay: calc(var(--i, 0) * 40ms); }
            .brand-chip:hover, .brand-chip:focus-visible { transform: translateY(-4px) scale(1.06); background: var(--color-gold-500); border-color: var(--color-gold-500); color: var(--color-steel-950); box-shadow: 0 10px 20px -10px rgb(15 23 42 / .45); }
            .brand-chip:active { transform: translateY(-1px) scale(.98); }
            @keyframes chipIn { from { opacity: 0; transform: translateY(12px); } }
            @media (prefers-reduced-motion: reduce) { .brand-chip { transition: none; animation: none; } .brand-chip:hover { transform: none; } }
            @media (prefers-reduced-motion: reduce) { #supply-cards a .sc-img img, #supply-cards .svc-more span { transition: none; } }
        </style>
        <div id="supply-cards" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $c)
                @continue(! $byCategory->has($c->id))
                @php
                    $items = $byCategory->get($c->id);
                    $goodwe = in_array($c->slug, ['inverters', 'batteries'], true) ? $items->filter(fn ($p) => strcasecmp((string) $p->brand, 'GoodWe') === 0) : collect();
                    $pool = $goodwe->isNotEmpty() ? $goodwe : $items;
                    $pick = $pool->first(fn ($p) => $p->isHotSelling()) ?? $pool->firstWhere('featured', true) ?? $pool->first();
                    $img = $pick->images->firstWhere('is_cover', true) ?? $pick->images->first();
                @endphp
                <a href="/products?category={{ $c->slug }}#categories" class="group flex flex-col overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white" style="box-shadow: 0 1px 2px rgb(0 0 0 / .05)">
                    <span class="sc-img relative block overflow-hidden bg-white" style="aspect-ratio: 4 / 3">
                        @if ($img)
                            <x-media-image :asset="$img" sizes="(min-width: 1024px) 280px, (min-width: 640px) 45vw, 100vw" fit="contain" class="absolute inset-0 bg-white" />
                        @endif
                    </span>
                    <span class="flex flex-1 flex-col border-t border-steel-200 p-5">
                        <span class="text-xl font-bold text-steel-950">{{ $c->name }}</span>
                        <span class="mt-1 flex-1 text-sm text-steel-600">{{ $items->count() }} {{ $items->count() === 1 ? 'product' : 'products' }}, such as {{ $pick->name }}</span>
                        <span class="svc-more mt-4 font-semibold text-steel-900 underline">See all <span aria-hidden="true">→</span></span>
                    </span>
                </a>
            @endforeach
        </div>
        @if ($brands)
            <h3 class="mt-12 text-lg font-bold text-steel-950">Brands we carry</h3>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($brands as $b)
                    <a href="/products?brand={{ rawurlencode($b) }}#categories" class="brand-chip inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-4 text-sm font-semibold text-steel-900" style="--i: {{ $loop->index }}">{{ $b }}</a>
                @endforeach
            </div>
        @endif
    </x-section>

    <x-section tone="muted" labelledby="order-title">
        <x-section-heading id="order-title" eyebrow="How to order" title="Order, pay and pick up" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="cart" class="size-5" /></span>Order</h3><p class="mt-2 text-steel-700">Call or text Sales on <a href="{{ Site::telHref($settings->phone_e164) }}" class="font-semibold text-steel-900 underline">{{ $settings->phone_display }}</a>, or add products to your cart here on the website.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="warehouse" class="size-5" /></span>Pick up or delivery</h3><p class="mt-2 text-steel-700">Reserve and pick up at our warehouse in Dasmariñas, Cavite, or have it delivered by Lalamove. See <a href="/delivery-rates" class="font-semibold text-steel-900 underline">delivery rates</a>.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="card" class="size-5" /></span>Payment</h3><p class="mt-2 text-steel-700">Bank transfer before pickup, cash at pickup, or credit card (plus 4–4.5%). See <a href="/payment-methods" class="font-semibold text-steel-900 underline">payment methods</a>.</p></section>
            <section class="{{ $card }}"><h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950"><x-icon name="tools" class="size-5" /></span>Free technical support</h3><p class="mt-2 text-steel-700">Buy your materials from us and get free help with installation, inverter and battery settings, and troubleshooting.</p></section>
        </div>
        <p class="mt-6 max-w-3xl text-sm text-steel-600">Prices are VAT exclusive; 12% VAT is added. Need a full set? See our <a href="/packages" class="font-semibold text-steel-900 underline">packages</a> or build your own with <a href="/account/quotation" class="font-semibold text-steel-900 underline">Make a Quotation</a>.</p>
    </x-section>

    @include('partials.service-cta', ['ctaTone' => 'white', 'ctaTitle' => 'Need help choosing?', 'ctaText' => 'Tell us what you are building and we will help you pick the right solar panels, inverter and battery.'])
    @include('partials.page-motion')
</x-site-layout>
