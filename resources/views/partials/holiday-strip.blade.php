{{-- Holiday greeting strip above the header (Christmas until 25 Dec, New Year until 6 Jan). See App\Support\Holiday. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <div class="holiday-strip" data-season="{{ $season }}">
        @if ($season === 'christmas')
            <span aria-hidden="true">🎄</span> <strong>Maligayang Pasko!</strong> <span class="hs-sub">Merry Christmas from the JFL Solar Team</span> <span class="hs-end" aria-hidden="true">✨</span>
        @else
            <span aria-hidden="true">🎆</span> <strong>Manigong Bagong Taon!</strong> <span class="hs-sub">Happy New Year from the JFL Solar Team</span> <span class="hs-end" aria-hidden="true">✨</span>
        @endif
    </div>
    <style>
        .holiday-strip { position: relative; overflow: hidden; padding: .45rem 1rem; text-align: center; font-size: .9rem; line-height: 1.35; color: #fff;
            background: linear-gradient(90deg, #7f1d1d, #b91c1c 30%, #14532d 70%, #166534); }
        .holiday-strip[data-season="newyear"] { background: linear-gradient(90deg, #1f2a3c, #2b3a55 50%, #1f2a3c); }
        .holiday-strip strong { color: #ffd34d; font-weight: 800; }
        .holiday-strip::before { content: ""; position: absolute; inset: 0; pointer-events: none; opacity: .35;
            background-image: radial-gradient(circle at 10% 50%, #fff 0 1px, transparent 1.5px), radial-gradient(circle at 60% 30%, #fff 0 1px, transparent 1.5px), radial-gradient(circle at 85% 70%, #ffd34d 0 1px, transparent 1.5px);
            background-size: 90px 30px, 130px 30px, 70px 30px; animation: hsTwinkle 3s ease-in-out infinite alternate; }
        @keyframes hsTwinkle { from { opacity: .15; } to { opacity: .5; } }
        @media (max-width: 480px) { .holiday-strip { font-size: .8rem; } .holiday-strip .hs-sub { display: block; } .holiday-strip .hs-end { display: none; } }
        @media (prefers-reduced-motion: reduce) { .holiday-strip::before { animation: none; } }
    </style>
@endif
