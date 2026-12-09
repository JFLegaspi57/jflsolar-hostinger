{{-- Holiday touches (see App\Support\Holiday): twinkling lights under the header, light snow over the dark page
     banners, and a Santa hat on Buckny. All decorative (aria-hidden, no clicks); "reduce motion" users get them still,
     without the snow. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <style>
        .holiday-lights { position: absolute; left: 0; right: 0; bottom: -10px; height: 16px; pointer-events: none; z-index: 1; overflow: hidden; }
        .holiday-lights svg { display: block; width: 100%; height: 16px; }
        .holiday-lights .b { animation: hlTw 2.4s ease-in-out infinite alternate; }
        .holiday-lights .b2 { animation-delay: -.8s; } .holiday-lights .b3 { animation-delay: -1.6s; } .holiday-lights .b4 { animation-delay: -.4s; } .holiday-lights .b5 { animation-delay: -1.2s; }
        @keyframes hlTw { 0% { opacity: .35; } 100% { opacity: 1; } }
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
            // Fine warm-gold fairy lights on a hair-thin wire (soft glow), one tile repeated across the header.
            var warm = season === 'christmas' ? ['#ffd88a', '#fff1c9', '#f5c25b', '#ffe6a8', '#fff8e1'] : ['#f7e7b4', '#ffffff', '#d4af37', '#fff1c9', '#e9d18a'];
            var tile = '<path d="M0 2 Q24 9 48 2 T96 2 T144 2 T192 2 T240 2" fill="none" stroke="#c9a94e" stroke-opacity=".55" stroke-width=".8"/>';
            [24, 72, 120, 168, 216].forEach(function (x, i) {
                tile += '<g class="b b' + (i + 1) + '"><circle cx="' + x + '" cy="8.5" r="5" fill="' + warm[i] + '" opacity=".25" filter="url(#hl-g)"/><circle cx="' + x + '" cy="8.5" r="1.8" fill="' + warm[i] + '"/></g>';
            });
            var el = document.createElement('div');
            el.className = 'holiday-lights'; el.setAttribute('aria-hidden', 'true');
            el.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg"><defs><filter id="hl-g" x="-1" y="-1" width="3" height="3"><feGaussianBlur stdDeviation="1.6"/></filter><pattern id="hl-p" width="240" height="16" patternUnits="userSpaceOnUse">' + tile + '</pattern></defs><rect width="100%" height="16" fill="url(#hl-p)"/></svg>';
            header.appendChild(el);
        }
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
            function make(top) { return { x: Math.random() * w, y: top ? -5 : Math.random() * h, r: .6 + Math.random() * 1.5, s: .15 + Math.random() * .45, d: Math.random() * 6.28, o: .25 + Math.random() * .45 }; }
            size(); var n = Math.round(Math.min(45, w / 24)); for (var i = 0; i < n; i++) flakes.push(make(false));
            function tick() {
                ctx.clearRect(0, 0, w, h);
                for (var i = 0; i < flakes.length; i++) {
                    var f = flakes[i]; f.y += f.s; f.d += .006; f.x += Math.sin(f.d) * .25;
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
