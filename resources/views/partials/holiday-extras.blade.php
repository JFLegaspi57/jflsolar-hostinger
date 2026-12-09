{{-- Holiday touches (see App\Support\Holiday): light snow over the dark page
     banners, and a Santa hat on Buckny. All decorative (aria-hidden, no clicks); "reduce motion" users get them still,
     without the snow. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <style>
        .holiday-snow { position: absolute; inset: 0; z-index: 2; pointer-events: none; width: 100%; height: 100%; }
        .santa-hat { position: absolute; left: .35rem; top: -.95rem; width: 2.1rem; height: 1.7rem; transform: rotate(-18deg); pointer-events: none; filter: drop-shadow(0 1px 1px rgb(0 0 0 / .3)); }
    </style>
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
