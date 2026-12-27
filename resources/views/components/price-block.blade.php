@props(['price', 'promo' => 'none', 'promoLabel' => null, 'promoWindow' => null, 'size' => 'md'])
{{-- $price = Pricing::display(...) array; $promoWindow = Pricing::promoWindow(...) --}}
@php
    $headlineSize = $size === 'lg' ? ($price['hasAmount'] ? 'text-4xl' : 'text-2xl') : ($price['hasAmount'] ? 'text-2xl' : 'text-lg');
@endphp
<div class="space-y-1.5">
    @if (! empty($price['was']) && ! empty($price['save']))
        {{-- Duo/Trio combos: the parts total crossed out, the discount, then the pickup price (same as on the posters). --}}
        <dl class="space-y-1 text-base">
            <div class="flex items-baseline justify-between gap-3"><dt class="text-steel-700">{{ $price['wasLabel'] ?? 'Main parts total' }}</dt><dd class="font-display text-lg font-bold tabular text-red-600 line-through decoration-2" style="text-decoration-color:#dc2626"><span class="sr-only">Was </span>{{ $price['was'] }}</dd></div>
            <div class="flex items-baseline justify-between gap-3"><dt class="text-steel-700">Discount</dt><dd><span class="rounded-full px-2.5 py-0.5 text-sm font-extrabold tabular text-white uppercase" style="background:#16a34a">Save {{ $price['save'] }}</span></dd></div>
        </dl>
        <p class="pt-1 text-sm font-bold tracking-wide text-steel-700 uppercase">{{ $price['nowLabel'] ?? 'Discounted pickup price' }}</p>
    @elseif (! empty($price['was']))
        <p class="font-display text-lg font-bold tabular text-red-600 line-through decoration-red-600 decoration-2" style="text-decoration-color:#dc2626"><span class="sr-only">Was </span>{{ $price['was'] }}</p>
    @endif
    <p class="font-display font-extrabold tabular {{ $price['hasAmount'] ? 'text-steel-950' : 'text-steel-700' }} {{ $headlineSize }}">{{ $price['headline'] }}</p>
    @if ($price['basis'])
        <p class="text-sm text-steel-600">{{ $price['basis'] }}</p>
    @endif
    {{-- All prices on the website are VAT exclusive. --}}
    @if ($price['hasAmount'])
        <p class="text-xs font-semibold tracking-wide text-steel-600 uppercase" data-vat-note>VAT exclusive</p>
    @endif
    @if ($price['isSample'] || $promo !== 'none')
        <div class="flex flex-wrap gap-1.5 pt-0.5">
            @if ($price['isSample'])<x-badge tone="sample">Sample price — not a confirmed offer</x-badge>@endif
            @if ($promo === 'active')<x-badge tone="promo">{{ $promoLabel ?: 'Promotion' }}{{ $promoWindow ? ' · '.$promoWindow : '' }}</x-badge>@endif
            @if ($promo === 'upcoming')<x-badge tone="promo">Starts {{ $promoWindow }}</x-badge>@endif
            @if ($promo === 'ended')<x-badge tone="ended">Ended{{ $promoWindow ? ' · '.$promoWindow : '' }}</x-badge>@endif
        </div>
    @endif
</div>
