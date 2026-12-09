{{-- Holiday touches (see App\Support\Holiday): Christmas baubles hanging from the header, light snow over the dark page
     banners, and a Santa hat on Buckny. All decorative (aria-hidden, no clicks); "reduce motion" users get them still,
     without the snow. --}}
@php $season = \App\Support\Holiday::season(); @endphp
@if ($season)
    <style>
        .holiday-baubles { position: absolute; left: 0; right: 0; top: 100%; height: 0; pointer-events: none; z-index: 1; }
        .hb { position: absolute; top: 0; width: 24px; margin-left: -12px; transform-origin: 50% 0; animation: hbSway var(--hb-d, 4s) ease-in-out var(--hb-o, 0s) infinite alternate; }
        .hb svg { display: block; width: 24px; overflow: visible; filter: drop-shadow(0 2px 2px rgb(0 0 0 / .25)); }
        @keyframes hbSway { from { transform: rotate(-5deg); } to { transform: rotate(5deg); } }
        .holiday-snow { position: absolute; inset: 0; z-index: 2; pointer-events: none; width: 100%; height: 100%; }
        .santa-hat { position: absolute; left: .35rem; top: -.95rem; width: 2.1rem; height: 1.7rem; transform: rotate(-18deg); pointer-events: none; filter: drop-shadow(0 1px 1px rgb(0 0 0 / .3)); }
        @media (prefers-reduced-motion: reduce) { .hb { animation: none; } }
    </style>
    <script>
    (function () {
        var season = @js($season);
        // A few Christmas baubles (red, gold, green) hanging from the header on fine gold threads, gently swaying,
        // spaced about every 190px so phones get two or three and wide screens six or seven.
        var header = document.querySelector('body > header');
        if (header && !header.querySelector('.holiday-baubles')) {
            var wrap = document.createElement('div');
            wrap.className = 'holiday-baubles'; wrap.setAttribute('aria-hidden', 'true');
            var colors = season === 'christmas' ? [['#c81e3a', '#7f1023'], ['#e9c45a', '#a8801f'], ['#1f6b3a', '#0f3d20']] : [['#e9c45a', '#a8801f'], ['#dfe3ea', '#9aa3b1'], ['#e9c45a', '#a8801f']];
            var lens = [18, 34, 24, 40, 22, 30, 26, 36];
            function draw() {
                wrap.innerHTML = '';
                var w = header.clientWidth, n = Math.max(2, Math.round(w / 190));
                for (var i = 0; i < n; i++) {
                    var c = colors[i % 3], L = lens[i % lens.length], x = (i + .5) * w / n;
                    var el = document.createElement('div');
                    el.className = 'hb';
                    el.style.left = x + 'px';
                    el.style.setProperty('--hb-d', (3.2 + Math.random() * 2).toFixed(2) + 's');
                    el.style.setProperty('--hb-o', '-' + (Math.random() * 4).toFixed(2) + 's');
                    el.innerHTML = '<svg viewBox="0 0 24 ' + (L + 26) + '" height="' + (L + 26) + '"><defs><radialGradient id="hbg' + i + '" cx=".35" cy=".35" r=".75"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset=".25" stop-color="' + c[0] + '"/><stop offset="1" stop-color="' + c[1] + '"/></radialGradient></defs>'
                        + '<line x1="12" y1="0" x2="12" y2="' + L + '" stroke="#c9a94e" stroke-width="1"/>'
                        + '<rect x="9" y="' + L + '" width="6" height="4" rx="1" fill="#c9a94e"/>'
                        + '<circle cx="12" cy="' + (L + 14) + '" r="10" fill="url(#hbg' + i + ')"/></svg>';
                    wrap.appendChild(el);
                }
            }
            header.appendChild(wrap); draw();
            var rt; window.addEventListener('resize', function () { clearTimeout(rt); rt = setTimeout(draw, 200); });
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
