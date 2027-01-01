{{-- Job openings strip above the header, shown whenever there is no holiday greeting (see App\Support\Holiday). Navy and gold, like the holiday strip. --}}
@if (! \App\Support\Holiday::season())
    <div class="jobs-strip"><a class="js-link" href="/job-opening">
        <span class="js-main">We're hiring!</span><span class="js-dot" aria-hidden="true">✦</span><span class="js-sub">Solar PV Engineer · Sales Assistant · Installer Driver</span><span class="js-dot" aria-hidden="true">✦</span><span class="js-cta">🚭 Non-smokers only · See job openings →</span>
    </a></div>
    <style>
        .jobs-strip { background: #172033; border-bottom: 1px solid rgb(212 175 55 / .45); text-align: center; }
        .js-link { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .2rem .8rem; padding: .5rem 1rem; color: #e7e2d4; text-decoration: none; }
        .js-main { font-family: "Playfair Display", Georgia, "Times New Roman", serif; font-style: italic; font-weight: 600; font-size: 1.05rem;
            background: linear-gradient(180deg, #f7e7b4, #d4af37 60%, #b8902a); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .js-dot { color: #d4af37; font-size: .65rem; }
        .js-sub { font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; color: #cfc8b6; }
        .js-cta { font-size: .82rem; font-weight: 700; color: #f7e7b4; }
        .js-link:hover .js-cta, .js-link:focus-visible .js-cta { text-decoration: underline; }
        .js-link:focus-visible { outline: 2px solid #d4af37; outline-offset: -2px; }
        @media (max-width: 640px) { .js-link { flex-direction: column; gap: .1rem; padding: .45rem .75rem; } .js-dot { display: none; } .js-sub { font-size: .68rem; letter-spacing: .05em; } .js-cta { font-size: .76rem; } }
    </style>
@endif
