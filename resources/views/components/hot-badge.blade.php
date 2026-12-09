{{-- "Hot Selling" badge: shown for the products and packages in Product::HOT_SELLING / Package::HOT_SELLING.
     Alive: the flame flickers, the badge glows in a slow pulse and a light shine runs across the text.
     Visitors who prefer reduced motion get the still badge. --}}
<span {{ $attributes->merge(['class' => 'hot-badge']) }}><span class="hot-fire" aria-hidden="true">🔥</span><span class="hot-text">Hot Selling</span></span>
@once
    <style>
        .hot-badge { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .7rem .3rem .55rem; border-radius: 999px; font-size: .75rem; line-height: 1; font-weight: 800;
            letter-spacing: .02em; color: #fff; white-space: nowrap; isolation: isolate;
            background: linear-gradient(135deg, #ff9a00, #ff5a1f 45%, #e11d48); background-size: 180% 180%;
            box-shadow: 0 4px 12px -4px rgb(225 29 72 / .6);
            animation: hotGlow 1.8s ease-in-out infinite, hotBg 3s ease-in-out infinite; }
        .hot-badge::after { content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none; transform: translateX(-120%);
            background: linear-gradient(110deg, transparent 30%, rgb(255 255 255 / .55) 50%, transparent 70%); animation: hotShine 2.6s ease-in-out infinite; }
        .hot-fire { display: inline-block; transform-origin: 50% 90%; animation: hotFlame .9s ease-in-out infinite alternate; }
        .hot-text { text-shadow: 0 0 6px rgb(255 214 120 / .7); animation: hotText 1.8s ease-in-out infinite; }
        @keyframes hotFlame {
            0% { transform: scale(1) rotate(-6deg); filter: brightness(1) drop-shadow(0 0 1px #ffb000); }
            35% { transform: scale(1.18, 1.08) rotate(4deg); filter: brightness(1.25) drop-shadow(0 0 4px #ffcc33); }
            70% { transform: scale(.94, 1.12) rotate(-3deg); filter: brightness(1.1) drop-shadow(0 0 3px #ff8a00); }
            100% { transform: scale(1.12) rotate(7deg); filter: brightness(1.35) drop-shadow(0 0 6px #ffd23f); }
        }
        @keyframes hotGlow { 0%, 100% { box-shadow: 0 4px 12px -4px rgb(225 29 72 / .6); } 50% { box-shadow: 0 0 0 3px rgb(255 122 0 / .25), 0 6px 18px -2px rgb(255 90 31 / .75); } }
        @keyframes hotBg { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
        @keyframes hotShine { 0%, 35% { transform: translateX(-120%); } 75%, 100% { transform: translateX(120%); } }
        @keyframes hotText { 0%, 100% { text-shadow: 0 0 4px rgb(255 214 120 / .5); } 50% { text-shadow: 0 0 10px rgb(255 236 170 / .95); } }
        @media (prefers-reduced-motion: reduce) {
            .hot-badge, .hot-badge::after, .hot-fire, .hot-text { animation: none; }
            .hot-badge::after { display: none; }
        }
    </style>
@endonce
