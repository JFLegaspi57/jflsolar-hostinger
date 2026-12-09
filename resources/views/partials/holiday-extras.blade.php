{{-- Holiday touches (see App\Support\Holiday): twinkling lights under the header, light snow over the dark page
     banners, and a Santa hat on Buckny. All decorative (aria-hidden, no clicks); "reduce motion" users get them still,
     without the snow. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <style>
        .holiday-lights { position: absolute; left: 0; right: 0; bottom: -14px; height: 22px; pointer-events: none; z-index: 1; overflow: hidden; }
        .holiday-lights svg { display: block; width: 100%; height: 22px; }
        .holiday-lights .b { animation: hlTw 1.6s ease-in-out infinite alternate; }
        .holiday-lights .b2 { animation-delay: -.55s; } .holiday-lights .b3 { animation-delay: -1.1s; } .holiday-lights .b4 { animation-delay: -.3s; }
        @keyframes hlTw { 0% { opacity: .45; } 100% { opacity: 1; } }
        .holiday-snow { position: absolute; inset: 0; z-index: 2; pointer-events: none; width: 100%; height: 100%; }
        .santa-hat { position: absolute; left: .35rem; top: -.95rem; width: 2.1rem; height: 1.7rem; transform: rotate(-18deg); pointer-events: none; filter: drop-shadow(0 1px 1px rgb(0 0 0 / .3)); }
        @media (prefers-reduced-motion: reduce) { .holiday-lights .b { animation: none; } }
    </style>
    <script>
    (function () {
        var season = @js($season);
        // Lights: a sagging wire with bulbs, repeated across the header's bottom edge.
        var header = document.querySelector('body > header');
        if (header && !header.querySelector('.holiday-lights')) {
            var colors = season === 'christmas' ? ['#ef4444', '#facc15', '#22c55e', '#60a5fa'] : ['#facc15', '#fde68a', '#f59e0b', '#ffffff'];
            var tile = '<path d="M0 3 Q20 12 40 3 T80 3 T120 3 T160 3" fill="none" stroke="#334155" stroke-width="1.2"/>';
            [[20, 0], [60, 1], [100, 2], [140, 3]].forEach(function (p, i) {
                tile += '<g class="b b' + (i + 1) + '"><rect x="' + (p[0] - 2) + '" y="6.5" width="4" height="3" rx="1" fill="#475569"/><ellipse cx="' + p[0] + '" cy="13.5" rx="3.6" ry="5" fill="' + colors[p[1]] + '"/><ellipse cx="' + (p[0] - 1.2) + '" cy="11.5" rx="1" ry="1.6" fill="#fff" opacity=".7"/></g>';
            });
            var el = document.createElement('div');
            el.className = 'holiday-lights'; el.setAttribute('aria-hidden', 'true');
            el.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg"><defs><pattern id="hl-p" width="160" height="22" patternUnits="userSpaceOnUse">' + tile + '</pattern></defs><rect width="100%" height="22" fill="url(#hl-p)"/></svg>';
            header.appendChild(el);
        }
        // Santa hat on Buckny's chat button.
        var btn = document.getElementById('jfl-chat-btn');
        if (btn && !btn.querySelector('.santa-hat')) {
            var hat = document.createElement('span');
            hat.className = 'santa-hat'; hat.setAttribute('aria-hidden', 'true');
            hat.innerHTML = '<svg viewBox="0 0 64 52" xmlns="http://www.w3.org/2000/svg"><path d="M8 40 C14 18 30 4 48 8 C40 14 44 26 50 34 Z" fill="#dc2626"/><path d="M48 8 C56 12 60 22 58 30" fill="none" stroke="#dc2626" stroke-width="6" stroke-linecap="round"/><circle cx="58" cy="32" r="6" fill="#fff"/><rect x="4" y="36" width="50" height="12" rx="6" fill="#fff"/></svg>';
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
