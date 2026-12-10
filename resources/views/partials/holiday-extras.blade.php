{{-- Holiday touches (see App\Support\Holiday): light snow over the dark page
     banners, and a Santa hat on Buckny. All decorative (aria-hidden, no clicks); "reduce motion" users get them still,
     without the snow. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <style>
        .holiday-snow { position: absolute; inset: 0; z-index: 2; pointer-events: none; width: 100%; height: 100%; }
        .santa-hat { position: absolute; left: .35rem; top: -.95rem; width: 2.1rem; height: 1.7rem; transform: rotate(-18deg); pointer-events: none; filter: drop-shadow(0 1px 1px rgb(0 0 0 / .3)); }
        .peek-tree { position: fixed; right: 0; bottom: 6.5rem; z-index: 40; width: 7.5rem; pointer-events: auto; cursor: pointer; transform-origin: 100% 100%; transform: translateX(55%); animation: ptPeek 14s ease-in-out infinite; filter: drop-shadow(-4px 6px 10px rgb(0 0 0 / .25)); }
        .peek-tree svg { display: block; width: 100%; height: auto; }
        @keyframes ptPeek { 0%, 100% { transform: translateX(55%) rotate(0deg); } 12% { transform: translateX(30%) rotate(-9deg); } 16% { transform: translateX(32%) rotate(-6deg); } 20% { transform: translateX(30%) rotate(-9deg); } 34% { transform: translateX(30%) rotate(-8deg); } 44%, 90% { transform: translateX(55%) rotate(0deg); } }
        .peek-tree:hover, .peek-tree:focus-visible { animation-play-state: paused; transform: translateX(22%) rotate(-6deg); }
        .peek-tree:focus-visible { outline: 2px solid #d4af37; outline-offset: 2px; }
        .peek-tree .pt-l { animation: ptLight 1.8s ease-in-out infinite; animation-delay: var(--ld); }
        @keyframes ptLight { 0%, 100% { opacity: .35; } 50% { opacity: 1; } }
        .peek-tree .pt-star { transform-origin: 60px 14px; animation: ptStar 2.6s ease-in-out infinite alternate; }
        @keyframes ptStar { from { transform: scale(.92); opacity: .85; } to { transform: scale(1.08); opacity: 1; } }
        @media (max-width: 640px) { .peek-tree { width: 5.2rem; bottom: 5.5rem; } }
        @media (prefers-reduced-motion: reduce) { .peek-tree, .peek-tree .pt-l, .peek-tree .pt-star { animation: none; } }
    </style>
    @if ($season === 'christmas')
        {{-- A decorated Christmas tree peeking in from the right edge now and then (decorative only). --}}
        <a class="peek-tree" href="/blog/true-meaning-of-christmas" aria-label="Read: the true meaning of Christmas" title="The true meaning of Christmas"><svg viewBox="0 0 120 190" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="ptG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2f9e5b"/><stop offset=".55" stop-color="#1b7a44"/><stop offset="1" stop-color="#0f5a32"/></linearGradient><radialGradient id="ptS"><stop offset="0" stop-color="#fff7cc"/><stop offset=".5" stop-color="#ffd84d" stop-opacity=".55"/><stop offset="1" stop-color="#ffd84d" stop-opacity="0"/></radialGradient></defs><rect x="53" y="156" width="14" height="16" rx="2" fill="#7a4a24"/><rect x="30" y="166" width="22" height="18" rx="2" fill="#d7263d"/><rect x="39" y="166" width="4" height="18" fill="#f3cf63"/><rect x="30" y="173" width="22" height="4" fill="#f3cf63"/><rect x="70" y="170" width="20" height="14" rx="2" fill="#1e6fd9"/><rect x="78" y="170" width="4" height="14" fill="#fff"/><path d="M60 18 L90 58 Q84.0 64 78.0 58 Q72.0 64 66.0 58 Q60.0 64 54.0 58 Q48.0 64 42.0 58 Q36.0 64 30.0 58 Z" fill="url(#ptG)"/><path d="M60 18 L40.5 56" stroke="#0f5132" stroke-width="1.2" opacity=".35"/><path d="M60 40 L102 90 Q95.0 96 88.0 90 Q81.0 96 74.0 90 Q67.0 96 60.0 90 Q53.0 96 46.0 90 Q39.0 96 32.0 90 Q25.0 96 18.0 90 Z" fill="url(#ptG)"/><path d="M60 40 L32.7 88" stroke="#0f5132" stroke-width="1.2" opacity=".35"/><path d="M60 66 L112 124 Q104.6 130 97.1 124 Q89.7 130 82.3 124 Q74.9 130 67.4 124 Q60.0 130 52.6 124 Q45.1 130 37.7 124 Q30.3 130 22.9 124 Q15.4 130 8.0 124 Z" fill="url(#ptG)"/><path d="M60 66 L26.2 122" stroke="#0f5132" stroke-width="1.2" opacity=".35"/><path d="M60 96 L118 156 Q110.8 162 103.5 156 Q96.2 162 89.0 156 Q81.8 162 74.5 156 Q67.2 162 60.0 156 Q52.8 162 45.5 156 Q38.2 162 31.0 156 Q23.8 162 16.5 156 Q9.2 162 2.0 156 Z" fill="url(#ptG)"/><path d="M60 96 L22.3 154" stroke="#0f5132" stroke-width="1.2" opacity=".35"/><path d="M27.2 68.0 Q60 86.0 93.6 64.0" fill="none" stroke="#f3cf63" stroke-width="2.2" stroke-dasharray="1 3.2" stroke-linecap="round"/><path d="M19.4 102.0 Q60 120.0 101.6 98.0" fill="none" stroke="#f3cf63" stroke-width="2.2" stroke-dasharray="1 3.2" stroke-linecap="round"/><path d="M14.8 134.0 Q60 152.0 106.4 130.0" fill="none" stroke="#f3cf63" stroke-width="2.2" stroke-dasharray="1 3.2" stroke-linecap="round"/><circle cx="48" cy="48" r="4.2" fill="#d7263d"/><circle cx="46.6" cy="46.5" r="1.3" fill="#fff" opacity=".75"/><rect x="47" y="42.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="72" cy="52" r="4.2" fill="#f2b705"/><circle cx="70.6" cy="50.5" r="1.3" fill="#fff" opacity=".75"/><rect x="71" y="46.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="40" cy="78" r="4.2" fill="#1e6fd9"/><circle cx="38.6" cy="76.5" r="1.3" fill="#fff" opacity=".75"/><rect x="39" y="72.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="80" cy="76" r="4.2" fill="#d7263d"/><circle cx="78.6" cy="74.5" r="1.3" fill="#fff" opacity=".75"/><rect x="79" y="70.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="60" cy="70" r="4.2" fill="#c0c7d1"/><circle cx="58.6" cy="68.5" r="1.3" fill="#fff" opacity=".75"/><rect x="59" y="64.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="34" cy="108" r="4.2" fill="#f2b705"/><circle cx="32.6" cy="106.5" r="1.3" fill="#fff" opacity=".75"/><rect x="33" y="102.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="58" cy="104" r="4.2" fill="#d7263d"/><circle cx="56.6" cy="102.5" r="1.3" fill="#fff" opacity=".75"/><rect x="57" y="98.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="86" cy="110" r="4.2" fill="#f2b705"/><circle cx="84.6" cy="108.5" r="1.3" fill="#fff" opacity=".75"/><rect x="85" y="104.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="46" cy="136" r="4.2" fill="#1e6fd9"/><circle cx="44.6" cy="134.5" r="1.3" fill="#fff" opacity=".75"/><rect x="45" y="130.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="72" cy="140" r="4.2" fill="#d7263d"/><circle cx="70.6" cy="138.5" r="1.3" fill="#fff" opacity=".75"/><rect x="71" y="134.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="28" cy="146" r="4.2" fill="#c0c7d1"/><circle cx="26.6" cy="144.5" r="1.3" fill="#fff" opacity=".75"/><rect x="27" y="140.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="94" cy="144" r="4.2" fill="#f2b705"/><circle cx="92.6" cy="142.5" r="1.3" fill="#fff" opacity=".75"/><rect x="93" y="138.4" width="2" height="1.6" fill="#d9b44a"/><circle cx="62" cy="124" r="4.2" fill="#d7263d"/><circle cx="60.6" cy="122.5" r="1.3" fill="#fff" opacity=".75"/><rect x="61" y="118.4" width="2" height="1.6" fill="#d9b44a"/><circle class="pt-l" style="--ld:0.00s" cx="54" cy="34" r="2.1" fill="#fff3b0"/><circle class="pt-l" style="--ld:0.37s" cx="66" cy="38" r="2.1" fill="#ff6b6b"/><circle class="pt-l" style="--ld:0.74s" cx="46" cy="62" r="2.1" fill="#7ee0ff"/><circle class="pt-l" style="--ld:1.11s" cx="76" cy="64" r="2.1" fill="#b6ff8a"/><circle class="pt-l" style="--ld:1.48s" cx="56" cy="88" r="2.1" fill="#ffd166"/><circle class="pt-l" style="--ld:0.05s" cx="30" cy="94" r="2.1" fill="#fff3b0"/><circle class="pt-l" style="--ld:0.42s" cx="90" cy="96" r="2.1" fill="#ff6b6b"/><circle class="pt-l" style="--ld:0.79s" cx="42" cy="120" r="2.1" fill="#7ee0ff"/><circle class="pt-l" style="--ld:1.16s" cx="78" cy="118" r="2.1" fill="#b6ff8a"/><circle class="pt-l" style="--ld:1.53s" cx="24" cy="132" r="2.1" fill="#ffd166"/><circle class="pt-l" style="--ld:0.10s" cx="98" cy="130" r="2.1" fill="#fff3b0"/><circle class="pt-l" style="--ld:0.47s" cx="52" cy="150" r="2.1" fill="#ff6b6b"/><circle class="pt-l" style="--ld:0.84s" cx="70" cy="152" r="2.1" fill="#7ee0ff"/><g class="pt-star"><circle cx="60" cy="14" r="13" fill="url(#ptS)"/><path d="M60 3 L63 11 L71.5 11.3 L64.8 16.4 L67.2 24.6 L60 19.8 L52.8 24.6 L55.2 16.4 L48.5 11.3 L57 11 Z" fill="#ffd84d" stroke="#e0a800" stroke-width=".8"/></g></svg></a>
    @endif
    <script>
    (function () {
        var season = @js($season);
        // Santa hat on Buckny's chat button.
        var btn = document.getElementById('jfl-chat-btn');
        if (btn && !btn.querySelector('.santa-hat')) {
            var hat = document.createElement('span');
            hat.className = 'santa-hat'; hat.setAttribute('aria-hidden', 'true');
            hat.innerHTML = '<svg viewBox="0 0 64 52" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="sh-r" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#c81e3a"/><stop offset="1" stop-color="#8f1028"/></linearGradient></defs><path d="M8 40 C14 18 30 4 48 8 C40 14 44 26 50 34 Z" fill="url(#sh-r)"/><path d="M48 8 C56 12 60 22 58 30" fill="none" stroke="url(#sh-r)" stroke-width="6" stroke-linecap="round"/><circle cx="58" cy="32" r="5.5" fill="#f8f5ee"/><rect x="4" y="36" width="50" height="12" rx="6" fill="#f8f5ee"/><rect x="4" y="36" width="50" height="4" rx="2" fill="#fff" opacity=".8"/></svg>';
            btn.appendChild(hat);
        }
        // Snow over the dark page banners (home and inner pages), only for visitors who allow motion.
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        document.querySelectorAll('section[aria-labelledby="hero-title"], section[aria-labelledby="page-hero-title"]').forEach(function (sec) {
            var c = document.createElement('canvas'); c.className = 'holiday-snow'; c.setAttribute('aria-hidden', 'true');
            sec.appendChild(c);
            var ctx = c.getContext('2d'), flakes = [], w = 0, h = 0, dpr = Math.min(window.devicePixelRatio || 1, 2), running = false, raf = 0;
            function size() { w = sec.clientWidth; h = sec.clientHeight; c.width = w * dpr; c.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
            function make(top) { return { x: Math.random() * w, y: top ? -5 : Math.random() * h, r: 1 + Math.random() * 2.2, s: .3 + Math.random() * .8, d: Math.random() * 6.28, o: .45 + Math.random() * .45 }; }
            size(); var n = Math.round(Math.min(70, w / 14)); for (var i = 0; i < n; i++) flakes.push(make(false));
            function tick() {
                ctx.clearRect(0, 0, w, h);
                for (var i = 0; i < flakes.length; i++) {
                    var f = flakes[i]; f.y += f.s; f.d += .01; f.x += Math.sin(f.d) * .35;
                    if (f.y > h + 5) flakes[i] = f = make(true);
                    ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, 6.283); ctx.fillStyle = 'rgba(255,255,255,' + f.o + ')'; ctx.fill();
                }
                raf = requestAnimationFrame(tick);
            }
            new IntersectionObserver(function (es) {
                var vis = es[0].isIntersecting;
                if (vis && !running) { running = true; tick(); } else if (!vis && running) { running = false; cancelAnimationFrame(raf); }
            }).observe(sec);
            window.addEventListener('resize', size);
        });
    })();
    </script>
@endif
