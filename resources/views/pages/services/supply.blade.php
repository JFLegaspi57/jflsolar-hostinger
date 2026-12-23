@php
    use App\Support\Site;
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6';
    $byCategory = $products->groupBy('category_id');
@endphp
<x-site-layout title="Solar PV Supply" path="/services/supply" :reviews-above-footer="false"
    description="Solar PV equipment supply from our warehouse in Dasmariñas, Cavite: solar panels, inverters, 51.2V batteries, mounting and protection, with free technical support for buyers.">
    <x-page-hero eyebrow="Services" title="Solar PV Supply"
        intro="Solar panels, inverters, 51.2V batteries, mounting and protection, from our warehouse in Dasmariñas, Cavite. For Pro-DIYers, installers and Solar PV companies, with free technical support."
        image="/images/packages-stock-1280.jpg" srcset="/images/packages-stock-640.jpg 640w, /images/packages-stock-960.jpg 960w, /images/packages-stock-1280.jpg 1280w, /images/packages-stock-1470.jpg 1470w"
        imageAlt="Solar PV equipment boxes stocked in the JFL Solar warehouse" focus="50% 50%" />

    <x-section labelledby="cat-title">
        <x-section-heading id="cat-title" eyebrow="What we supply" title="Our products" intro="Tap a product for its price, specs and datasheet, or open a whole category." />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $c)
                @continue(! $byCategory->has($c->id))
                @php $items = $byCategory->get($c->id); @endphp
                <section aria-labelledby="sc-{{ $c->slug }}" class="{{ $card }} flex flex-col">
                    <h3 id="sc-{{ $c->slug }}" class="text-xl font-bold text-steel-950">{{ $c->name }} <span class="text-base font-normal text-steel-600">({{ $items->count() }})</span></h3>
                    <ul class="mt-3 flex-1 space-y-1.5 text-steel-700">
                        @foreach ($items as $p)
                            <li><a href="/products/{{ $p->slug }}" class="underline underline-offset-2 hover:text-steel-950">{{ $p->name }}</a></li>
                        @endforeach
                    </ul>
                    <a href="/products?category={{ $c->slug }}#categories" class="mt-4 inline-flex min-h-11 items-center font-semibold text-steel-900 underline">All {{ $c->name }} →</a>
                </section>
            @endforeach
        </div>
        @if ($brands)
            <h3 class="mt-12 text-lg font-bold text-steel-950">Brands we carry</h3>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($brands as $b)
                    <a href="/products?brand={{ rawurlencode($b) }}#categories" class="inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-4 text-sm font-semibold text-steel-900">{{ $b }}</a>
                @endforeach
            </div>
        @endif
    </x-section>

    <x-section tone="muted" labelledby="order-title">
        <x-section-heading id="order-title" eyebrow="How to order" title="Order, pay and pick up" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <section class="{{ $card }}"><h3 class="text-lg font-bold text-steel-950">Order</h3><p class="mt-2 text-steel-700">Call or text Sales on <a href="{{ Site::telHref($settings->phone_e164) }}" class="font-semibold text-steel-900 underline">{{ $settings->phone_display }}</a>, or add products to your cart here on the website.</p></section>
            <section class="{{ $card }}"><h3 class="text-lg font-bold text-steel-950">Pick up or delivery</h3><p class="mt-2 text-steel-700">Reserve and pick up at our warehouse in Dasmariñas, Cavite, or have it delivered by Lalamove. See <a href="/delivery-rates" class="font-semibold text-steel-900 underline">delivery rates</a>.</p></section>
            <section class="{{ $card }}"><h3 class="text-lg font-bold text-steel-950">Payment</h3><p class="mt-2 text-steel-700">Bank transfer before pickup, cash at pickup, or credit card (plus 4–4.5%). See <a href="/payment-methods" class="font-semibold text-steel-900 underline">payment methods</a>.</p></section>
            <section class="{{ $card }}"><h3 class="text-lg font-bold text-steel-950">Free technical support</h3><p class="mt-2 text-steel-700">Buy your materials from us and get free help with installation, inverter and battery settings, and troubleshooting.</p></section>
        </div>
        <p class="mt-6 max-w-3xl text-sm text-steel-600">Prices are VAT exclusive; 12% VAT is added. Need a full set? See our <a href="/packages" class="font-semibold text-steel-900 underline">packages</a> or build your own with <a href="/account/quotation" class="font-semibold text-steel-900 underline">Make a Quotation</a>.</p>
    </x-section>

    @include('partials.service-cta', ['ctaTitle' => 'Need help choosing?', 'ctaText' => 'Tell us what you are building and we will help you pick the right solar panels, inverter and battery.'])
    @include('partials.page-motion')
</x-site-layout>
