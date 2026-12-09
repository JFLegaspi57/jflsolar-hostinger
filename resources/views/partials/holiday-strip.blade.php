{{-- Holiday greeting strip above the header (Christmas until 25 Dec, New Year until 6 Jan). See App\Support\Holiday.
     Navy and gold, the brand's own colours: an italic serif greeting between two fine gold ornaments. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <div class="holiday-strip" data-season="{{ $season }}">
        <span class="hs-orn" aria-hidden="true"></span>
        @if ($season === 'christmas')
            <span class="hs-main">Maligayang Pasko</span><span class="hs-dot" aria-hidden="true">✦</span><span class="hs-sub">Merry Christmas from the JFL Solar Team</span>
        @else
            <span class="hs-main">Manigong Bagong Taon</span><span class="hs-dot" aria-hidden="true">✦</span><span class="hs-sub">Happy New Year from the JFL Solar Team</span>
        @endif
        <span class="hs-orn hs-orn-r" aria-hidden="true"></span>
    </div>
    <style>
        .holiday-strip { position: relative; display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .25rem .8rem; padding: .55rem 1rem; text-align: center;
            background: #172033; color: #e7e2d4; border-bottom: 1px solid rgb(212 175 55 / .45); overflow: hidden; }
        .holiday-strip::before { content: ""; position: absolute; inset: 0; pointer-events: none;
            background-image: radial-gradient(circle, rgb(240 210 130 / .9) 0 .6px, transparent 1.2px), radial-gradient(circle, rgb(255 255 255 / .7) 0 .5px, transparent 1px);
            background-size: 110px 34px, 73px 34px; background-position: 0 6px, 40px 20px; opacity: .35; animation: hsTwinkle 4s ease-in-out infinite alternate; }
        @keyframes hsTwinkle { from { opacity: .15; } to { opacity: .45; } }
        .hs-main { position: relative; font-family: "Playfair Display", Georgia, "Times New Roman", serif; font-style: italic; font-weight: 600; font-size: 1.05rem; letter-spacing: .02em;
            background: linear-gradient(180deg, #f7e7b4, #d4af37 60%, #b8902a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hs-dot { position: relative; color: #d4af37; font-size: .65rem; }
        .hs-sub { position: relative; font-size: .8rem; letter-spacing: .14em; text-transform: uppercase; color: #cfc8b6; }
        .hs-orn { position: relative; width: 3.5rem; height: 1px; background: linear-gradient(90deg, transparent, #d4af37); }
        .hs-orn-r { background: linear-gradient(90deg, #d4af37, transparent); }
        @media (max-width: 640px) { .holiday-strip { flex-direction: column; gap: .1rem; padding: .45rem .75rem; } .hs-orn, .hs-dot { display: none; } .hs-sub { font-size: .68rem; letter-spacing: .1em; } }
        @media (prefers-reduced-motion: reduce) { .holiday-strip::before { animation: none; } }
    </style>
@endif
