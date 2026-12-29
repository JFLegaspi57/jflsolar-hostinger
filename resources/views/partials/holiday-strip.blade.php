{{-- Holiday greeting strip above the header (Christmas until 25 Dec, New Year until 6 Jan). See App\Support\Holiday.
     Navy and gold, the brand's own colours: an italic serif greeting between two fine gold ornaments. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <div class="holiday-strip" data-season="{{ $season }}"><a class="hs-cover" href="{{ $season === 'christmas' ? '/blog/true-meaning-of-christmas' : '/blog/the-sniper-from-the-sky' }}" tabindex="-1" aria-hidden="true"></a><span class="hs-inner">
        @if ($season === 'christmas')
            <svg class="hs-art hs-manger" viewBox="0 0 64 40" aria-hidden="true" focusable="false">
<defs><linearGradient id="hsGoldL" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f7e7b4"/><stop offset=".6" stop-color="#d4af37"/><stop offset="1" stop-color="#b8902a"/></linearGradient>
<radialGradient id="hsHalo"><stop offset="0" stop-color="#fff6d6" stop-opacity=".95"/><stop offset=".45" stop-color="#f0d27a" stop-opacity=".35"/><stop offset="1" stop-color="#f0d27a" stop-opacity="0"/></radialGradient></defs>
<g fill="none" stroke="url(#hsGoldL)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
<path d="M4 17 L32 2 L60 17"/><path d="M9 14.5 L9 39 M55 14.5 L55 39"/>
<path d="M18 39 L24 31 M46 39 L40 31 M24 39 L18 31 M40 39 L46 31"/>
</g>
<circle class="hs-halo" cx="32" cy="22" r="10" fill="url(#hsHalo)"/>
<g fill="url(#hsGoldL)">
<path d="M16 27 L48 27 L45 32 L19 32 Z"/>
<ellipse cx="32" cy="25.2" rx="8.5" ry="3"/>
<circle cx="25.2" cy="23.6" r="2.6"/>
<path d="M17 27 L19 24.8 M21 27 L22 25 M43 27 L44.6 24.6 M47 27 L45.2 25" stroke="url(#hsGoldL)" stroke-width="1" stroke-linecap="round"/>
</g>
</svg>
            <svg class="hs-art hs-kings" viewBox="0 0 96 40" aria-hidden="true" focusable="false">
<defs><linearGradient id="hsGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f7e7b4"/><stop offset=".6" stop-color="#d4af37"/><stop offset="1" stop-color="#b8902a"/></linearGradient>
<radialGradient id="hsGlow"><stop offset="0" stop-color="#fff6d6" stop-opacity=".9"/><stop offset=".35" stop-color="#f0d27a" stop-opacity=".35"/><stop offset="1" stop-color="#f0d27a" stop-opacity="0"/></radialGradient></defs>
<g class="hs-star"><circle cx="11" cy="9" r="9" fill="url(#hsGlow)"/>
<path d="M11 0.5 L12.3 7.7 L19.5 9 L12.3 10.3 L11 17.5 L9.7 10.3 L2.5 9 L9.7 7.7 Z" fill="#fff3c8"/>
<path d="M11 4.5 L11.7 8.3 L15.5 9 L11.7 9.7 L11 13.5 L10.3 9.7 L6.5 9 L10.3 8.3 Z" fill="#ffffff"/></g>
<g fill="url(#hsGold)"><g transform="translate(26 6) scale(1.000)">
<path d="M9 34 L11.5 14 Q12 11 15 11 L19 11 Q22 11 22.5 14 L25 34 Z"/>
<circle cx="17" cy="7.4" r="3.4"/>
<path d="M13.4 4.6 L13.4 0.6 L15.2 2.6 L17 0 L18.8 2.6 L20.6 0.6 L20.6 4.6 Z"/>
<path d="M12.5 17 L7 20.5 L6 19" stroke="url(#hsGold)" stroke-width="1.6" fill="none" stroke-linecap="round"/>
<rect x="2.6" y="16.4" width="4.4" height="3.8" rx=".6"/>
</g><g transform="translate(48 9) scale(0.912)">
<path d="M9 34 L11.5 14 Q12 11 15 11 L19 11 Q22 11 22.5 14 L25 34 Z"/>
<circle cx="17" cy="7.4" r="3.4"/>
<path d="M13.4 4.6 L13.4 0.6 L15.2 2.6 L17 0 L18.8 2.6 L20.6 0.6 L20.6 4.6 Z"/>
<path d="M12.5 17 L7 20.5 L6 19" stroke="url(#hsGold)" stroke-width="1.6" fill="none" stroke-linecap="round"/>
<path d="M3 20.5 Q4.8 15 6.6 20.5 Z"/><rect x="3" y="20" width="3.6" height="1.4"/>
</g><g transform="translate(70 7) scale(0.971)">
<path d="M9 34 L11.5 14 Q12 11 15 11 L19 11 Q22 11 22.5 14 L25 34 Z"/>
<circle cx="17" cy="7.4" r="3.4"/>
<path d="M13.4 4.6 L13.4 0.6 L15.2 2.6 L17 0 L18.8 2.6 L20.6 0.6 L20.6 4.6 Z"/>
<path d="M12.5 17 L7 20.5 L6 19" stroke="url(#hsGold)" stroke-width="1.6" fill="none" stroke-linecap="round"/>
<ellipse cx="4.8" cy="18.4" rx="2.4" ry="2"/>
</g></g>
</svg>
        @else
            <svg class="hs-art hs-fw hs-fw-l" viewBox="0 0 96 40" aria-hidden="true" focusable="false"><g class="hs-burst" style="--d:0s;transform-origin:18px 15px" stroke="#f7e7b4" fill="#f7e7b4" stroke-width="1.3" stroke-linecap="round"><line x1="21.9" y1="15.0" x2="29.0" y2="15.0"/><line x1="21.3" y1="16.9" x2="27.5" y2="20.5"/><line x1="19.9" y1="18.3" x2="23.5" y2="24.5"/><line x1="18.0" y1="18.9" x2="18.0" y2="26.0"/><line x1="16.1" y1="18.3" x2="12.5" y2="24.5"/><line x1="14.7" y1="16.9" x2="8.5" y2="20.5"/><line x1="14.2" y1="15.0" x2="7.0" y2="15.0"/><line x1="14.7" y1="13.1" x2="8.5" y2="9.5"/><line x1="16.1" y1="11.7" x2="12.5" y2="5.5"/><line x1="18.0" y1="11.2" x2="18.0" y2="4.0"/><line x1="19.9" y1="11.7" x2="23.5" y2="5.5"/><line x1="21.3" y1="13.1" x2="27.5" y2="9.5"/><circle cx="29.9" cy="18.2" r=".9"/><circle cx="26.7" cy="23.7" r=".9"/><circle cx="21.2" cy="26.9" r=".9"/><circle cx="14.8" cy="26.9" r=".9"/><circle cx="9.3" cy="23.7" r=".9"/><circle cx="6.1" cy="18.2" r=".9"/><circle cx="6.1" cy="11.8" r=".9"/><circle cx="9.3" cy="6.3" r=".9"/><circle cx="14.8" cy="3.1" r=".9"/><circle cx="21.2" cy="3.1" r=".9"/><circle cx="26.7" cy="6.3" r=".9"/><circle cx="29.9" cy="11.8" r=".9"/></g><g class="hs-burst" style="--d:1.1s;transform-origin:46px 22px" stroke="#ffffff" fill="#ffffff" stroke-width="1.3" stroke-linecap="round"><line x1="49.1" y1="22.0" x2="55.0" y2="22.0"/><line x1="48.7" y1="23.6" x2="53.8" y2="26.5"/><line x1="47.6" y1="24.7" x2="50.5" y2="29.8"/><line x1="46.0" y1="25.1" x2="46.0" y2="31.0"/><line x1="44.4" y1="24.7" x2="41.5" y2="29.8"/><line x1="43.3" y1="23.6" x2="38.2" y2="26.5"/><line x1="42.9" y1="22.0" x2="37.0" y2="22.0"/><line x1="43.3" y1="20.4" x2="38.2" y2="17.5"/><line x1="44.4" y1="19.3" x2="41.5" y2="14.2"/><line x1="46.0" y1="18.9" x2="46.0" y2="13.0"/><line x1="47.6" y1="19.3" x2="50.5" y2="14.2"/><line x1="48.7" y1="20.4" x2="53.8" y2="17.5"/><circle cx="55.7" cy="24.6" r=".9"/><circle cx="53.1" cy="29.1" r=".9"/><circle cx="48.6" cy="31.7" r=".9"/><circle cx="43.4" cy="31.7" r=".9"/><circle cx="38.9" cy="29.1" r=".9"/><circle cx="36.3" cy="24.6" r=".9"/><circle cx="36.3" cy="19.4" r=".9"/><circle cx="38.9" cy="14.9" r=".9"/><circle cx="43.4" cy="12.3" r=".9"/><circle cx="48.6" cy="12.3" r=".9"/><circle cx="53.1" cy="14.9" r=".9"/><circle cx="55.7" cy="19.4" r=".9"/></g><g class="hs-burst" style="--d:0.55s;transform-origin:74px 13px" stroke="#f3b8c4" fill="#f3b8c4" stroke-width="1.3" stroke-linecap="round"><line x1="77.5" y1="13.0" x2="84.0" y2="13.0"/><line x1="77.0" y1="14.8" x2="82.7" y2="18.0"/><line x1="75.8" y1="16.0" x2="79.0" y2="21.7"/><line x1="74.0" y1="16.5" x2="74.0" y2="23.0"/><line x1="72.2" y1="16.0" x2="69.0" y2="21.7"/><line x1="71.0" y1="14.8" x2="65.3" y2="18.0"/><line x1="70.5" y1="13.0" x2="64.0" y2="13.0"/><line x1="71.0" y1="11.3" x2="65.3" y2="8.0"/><line x1="72.2" y1="10.0" x2="69.0" y2="4.3"/><line x1="74.0" y1="9.5" x2="74.0" y2="3.0"/><line x1="75.8" y1="10.0" x2="79.0" y2="4.3"/><line x1="77.0" y1="11.2" x2="82.7" y2="8.0"/><circle cx="84.8" cy="15.9" r=".9"/><circle cx="81.9" cy="20.9" r=".9"/><circle cx="76.9" cy="23.8" r=".9"/><circle cx="71.1" cy="23.8" r=".9"/><circle cx="66.1" cy="20.9" r=".9"/><circle cx="63.2" cy="15.9" r=".9"/><circle cx="63.2" cy="10.1" r=".9"/><circle cx="66.1" cy="5.1" r=".9"/><circle cx="71.1" cy="2.2" r=".9"/><circle cx="76.9" cy="2.2" r=".9"/><circle cx="81.9" cy="5.1" r=".9"/><circle cx="84.8" cy="10.1" r=".9"/></g></svg>
            <svg class="hs-art hs-fw hs-fw-r" viewBox="0 0 96 40" aria-hidden="true" focusable="false"><g class="hs-burst" style="--d:0.8s;transform-origin:22px 13px" stroke="#f3b8c4" fill="#f3b8c4" stroke-width="1.3" stroke-linecap="round"><line x1="25.5" y1="13.0" x2="32.0" y2="13.0"/><line x1="25.0" y1="14.8" x2="30.7" y2="18.0"/><line x1="23.8" y1="16.0" x2="27.0" y2="21.7"/><line x1="22.0" y1="16.5" x2="22.0" y2="23.0"/><line x1="20.2" y1="16.0" x2="17.0" y2="21.7"/><line x1="19.0" y1="14.8" x2="13.3" y2="18.0"/><line x1="18.5" y1="13.0" x2="12.0" y2="13.0"/><line x1="19.0" y1="11.3" x2="13.3" y2="8.0"/><line x1="20.2" y1="10.0" x2="17.0" y2="4.3"/><line x1="22.0" y1="9.5" x2="22.0" y2="3.0"/><line x1="23.8" y1="10.0" x2="27.0" y2="4.3"/><line x1="25.0" y1="11.2" x2="30.7" y2="8.0"/><circle cx="32.8" cy="15.9" r=".9"/><circle cx="29.9" cy="20.9" r=".9"/><circle cx="24.9" cy="23.8" r=".9"/><circle cx="19.1" cy="23.8" r=".9"/><circle cx="14.1" cy="20.9" r=".9"/><circle cx="11.2" cy="15.9" r=".9"/><circle cx="11.2" cy="10.1" r=".9"/><circle cx="14.1" cy="5.1" r=".9"/><circle cx="19.1" cy="2.2" r=".9"/><circle cx="24.9" cy="2.2" r=".9"/><circle cx="29.9" cy="5.1" r=".9"/><circle cx="32.8" cy="10.1" r=".9"/></g><g class="hs-burst" style="--d:0.25s;transform-origin:50px 23px" stroke="#f7e7b4" fill="#f7e7b4" stroke-width="1.3" stroke-linecap="round"><line x1="53.1" y1="23.0" x2="59.0" y2="23.0"/><line x1="52.7" y1="24.6" x2="57.8" y2="27.5"/><line x1="51.6" y1="25.7" x2="54.5" y2="30.8"/><line x1="50.0" y1="26.1" x2="50.0" y2="32.0"/><line x1="48.4" y1="25.7" x2="45.5" y2="30.8"/><line x1="47.3" y1="24.6" x2="42.2" y2="27.5"/><line x1="46.9" y1="23.0" x2="41.0" y2="23.0"/><line x1="47.3" y1="21.4" x2="42.2" y2="18.5"/><line x1="48.4" y1="20.3" x2="45.5" y2="15.2"/><line x1="50.0" y1="19.9" x2="50.0" y2="14.0"/><line x1="51.6" y1="20.3" x2="54.5" y2="15.2"/><line x1="52.7" y1="21.4" x2="57.8" y2="18.5"/><circle cx="59.7" cy="25.6" r=".9"/><circle cx="57.1" cy="30.1" r=".9"/><circle cx="52.6" cy="32.7" r=".9"/><circle cx="47.4" cy="32.7" r=".9"/><circle cx="42.9" cy="30.1" r=".9"/><circle cx="40.3" cy="25.6" r=".9"/><circle cx="40.3" cy="20.4" r=".9"/><circle cx="42.9" cy="15.9" r=".9"/><circle cx="47.4" cy="13.3" r=".9"/><circle cx="52.6" cy="13.3" r=".9"/><circle cx="57.1" cy="15.9" r=".9"/><circle cx="59.7" cy="20.4" r=".9"/></g><g class="hs-burst" style="--d:1.4s;transform-origin:78px 14px" stroke="#ffffff" fill="#ffffff" stroke-width="1.3" stroke-linecap="round"><line x1="81.8" y1="14.0" x2="89.0" y2="14.0"/><line x1="81.3" y1="15.9" x2="87.5" y2="19.5"/><line x1="79.9" y1="17.3" x2="83.5" y2="23.5"/><line x1="78.0" y1="17.9" x2="78.0" y2="25.0"/><line x1="76.1" y1="17.3" x2="72.5" y2="23.5"/><line x1="74.7" y1="15.9" x2="68.5" y2="19.5"/><line x1="74.2" y1="14.0" x2="67.0" y2="14.0"/><line x1="74.7" y1="12.1" x2="68.5" y2="8.5"/><line x1="76.1" y1="10.7" x2="72.5" y2="4.5"/><line x1="78.0" y1="10.2" x2="78.0" y2="3.0"/><line x1="79.9" y1="10.7" x2="83.5" y2="4.5"/><line x1="81.3" y1="12.1" x2="87.5" y2="8.5"/><circle cx="89.9" cy="17.2" r=".9"/><circle cx="86.7" cy="22.7" r=".9"/><circle cx="81.2" cy="25.9" r=".9"/><circle cx="74.8" cy="25.9" r=".9"/><circle cx="69.3" cy="22.7" r=".9"/><circle cx="66.1" cy="17.2" r=".9"/><circle cx="66.1" cy="10.8" r=".9"/><circle cx="69.3" cy="5.3" r=".9"/><circle cx="74.8" cy="2.1" r=".9"/><circle cx="81.2" cy="2.1" r=".9"/><circle cx="86.7" cy="5.3" r=".9"/><circle cx="89.9" cy="10.8" r=".9"/></g></svg>
        @endif
        <span class="hs-orn" aria-hidden="true"></span>
        @if ($season === 'christmas')
            <a class="hs-link" href="/blog/true-meaning-of-christmas"><span class="hs-main">Maligayang Pasko</span><span class="hs-dot" aria-hidden="true">✦</span><span class="hs-sub">Merry Christmas from the JFL Solar Team</span><span class="sr-only"> — read: the true meaning of Christmas</span></a>
        @else
            <a class="hs-link" href="/blog/the-sniper-from-the-sky"><span class="hs-main">Manigong Bagong Taon</span><span class="hs-dot" aria-hidden="true">✦</span><span class="hs-sub">Happy New Year from the JFL Solar Team</span><span class="sr-only"> — read: the sniper from the sky, fireworks and your Solar PV System</span></a>
        @endif
        <span class="hs-orn hs-orn-r" aria-hidden="true"></span>
    </span></div>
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
        /* The whole Christmas bar opens the blog post (the greeting stays the keyboard/screen-reader link). */
        .hs-cover { position: absolute; inset: 0; z-index: 3; cursor: pointer; }
        .holiday-strip:has(.hs-cover:hover) .hs-sub { color: #f7e7b4; }
        .hs-link { display: contents; color: inherit; text-decoration: none; }
        .hs-link:hover .hs-sub, .hs-link:focus-visible .hs-sub { color: #f7e7b4; }
        .hs-link:focus-visible .hs-main { outline: 2px solid #d4af37; outline-offset: 3px; }
        .hs-orn { position: relative; width: 3.5rem; height: 1px; background: linear-gradient(90deg, transparent, #d4af37); }
        .hs-orn-r { background: linear-gradient(90deg, #d4af37, transparent); }
        /* Nativity: the manger on the left, the three kings following the star on the right. Absolutely placed, so the bar keeps its height. */
        .hs-art { position: absolute; top: 50%; transform: translateY(-50%); height: 2.15rem; width: auto; pointer-events: none; }
        .hs-manger { left: clamp(.6rem, 4vw, 3rem); }
        .hs-kings { right: clamp(.6rem, 4vw, 3rem); }
        .hs-star { transform-origin: 11px 9px; animation: hsStar 3.2s ease-in-out infinite alternate; }
        .hs-halo { animation: hsHalo 3.6s ease-in-out infinite alternate; }
        @keyframes hsStar { from { opacity: .75; transform: scale(.92); } to { opacity: 1; transform: scale(1.08); } }
        @keyframes hsHalo { from { opacity: .55; } to { opacity: 1; } }
        /* New Year: fireworks bursting on both sides, out of step. */
        .hs-fw { height: 2.3rem; }
        .hs-fw-l { left: clamp(.4rem, 4vw, 3rem); } .hs-fw-r { right: clamp(.4rem, 4vw, 3rem); }
        .hs-burst { opacity: 0; animation: hsBurst 2.4s ease-out infinite; animation-delay: var(--d); }
        @keyframes hsBurst { 0% { opacity: 0; transform: scale(.15); } 12% { opacity: 1; } 55% { opacity: .9; transform: scale(1); } 100% { opacity: 0; transform: scale(1.12) translateY(2px); } }
        /* Wider screens: the art sits just outside the gold lines, close to the greeting, not at the far edges. */
        .hs-inner { position: relative; display: inline-flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .25rem .8rem; }
        @media (min-width: 641px) and (max-width: 760px) { .hs-inner { position: static; } .hs-orn { display: none; } .hs-sub { font-size: .72rem; letter-spacing: .06em; } .hs-art { height: 1.9rem; } .hs-manger, .hs-fw-l { left: .5rem; } .hs-kings, .hs-fw-r { right: .5rem; } .hs-art.hs-fw { height: 1.6rem; } }
        @media (min-width: 761px) and (max-width: 1099px) { .hs-orn { display: none; } .hs-art.hs-fw { height: 1.9rem; } }
        @media (min-width: 761px) { .hs-manger, .hs-fw-l { left: auto; right: calc(100% + 1.1rem); } .hs-kings, .hs-fw-r { right: auto; left: calc(100% + 1.1rem); } }
        @media (max-width: 640px) { .holiday-strip { flex-direction: column; gap: .1rem; padding: .45rem .75rem; } .hs-inner { position: static; display: flex; flex-direction: column; gap: .1rem; } .holiday-strip[data-season=christmas] { padding-inline: 3.9rem 4.6rem; }  .hs-orn, .hs-dot { display: none; } .hs-sub { font-size: .68rem; letter-spacing: .1em; } .holiday-strip .hs-sub { font-size: .6rem; letter-spacing: .05em; } .hs-art { height: 1.85rem; } .hs-manger { left: .45rem; } .hs-kings { right: .4rem; } .holiday-strip[data-season=newyear] { padding-inline: 4.1rem; } .hs-art.hs-fw { height: 1.6rem; } .hs-fw-l { left: .25rem; } .hs-fw-r { right: .25rem; } }
        @media (max-width: 380px) { .holiday-strip[data-season=christmas] { padding-inline: 3.3rem 3.9rem; } .hs-art { height: 1.55rem; } .hs-art.hs-fw { height: 1.45rem; } .holiday-strip[data-season=newyear] { padding-inline: 3.7rem; } .holiday-strip .hs-sub { font-size: .56rem; letter-spacing: .04em; } }
        @media (prefers-reduced-motion: reduce) { .holiday-strip::before, .hs-star, .hs-halo { animation: none; } .hs-burst { animation: none; opacity: .85; transform: none; } }
    </style>
@endif
