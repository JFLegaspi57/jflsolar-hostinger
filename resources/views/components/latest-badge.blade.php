{{-- "Latest" badge: shown for newly added products in Product::LATEST. A soft shine sweeps across it;
     visitors who prefer reduced motion get the still badge. --}}
<span {{ $attributes->merge(['class' => 'latest-badge']) }}><span aria-hidden="true">✨</span><span>Latest</span></span>
@once
    <style>
        .latest-badge { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .7rem .3rem .55rem; border-radius: 999px; font-size: .75rem; line-height: 1; font-weight: 800;
            letter-spacing: .02em; color: #fff; white-space: nowrap; isolation: isolate;
            background: linear-gradient(135deg, #2563eb, #7c3aed); box-shadow: 0 4px 12px -4px rgb(37 99 235 / .6); }
        .latest-badge::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(110deg, transparent 30%, rgb(255 255 255 / .45) 50%, transparent 70%);
            transform: translateX(-120%); animation: latestShine 2.8s ease-in-out infinite; }
        @keyframes latestShine { 0% { transform: translateX(-120%); } 60%, 100% { transform: translateX(120%); } }
        @media (prefers-reduced-motion: reduce) { .latest-badge::after { animation: none; display: none; } }
    </style>
@endonce
