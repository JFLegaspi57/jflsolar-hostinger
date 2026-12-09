{{-- "Hot Selling" badge: shown for a product marked Hot Selling in the admin (the product's "featured" flag). --}}
<span {{ $attributes->merge(['class' => 'hot-badge']) }}><span aria-hidden="true">🔥</span> Hot Selling</span>
@once
    <style>
        .hot-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .65rem; border-radius: 999px; font-size: .75rem; line-height: 1; font-weight: 800;
            letter-spacing: .02em; color: #fff; background: linear-gradient(135deg, #ff7a00, #e11d48); box-shadow: 0 4px 12px -4px rgb(225 29 72 / .6); white-space: nowrap; }
    </style>
@endonce
