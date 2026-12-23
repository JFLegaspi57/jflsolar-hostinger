@php
    use App\Support\PageText;
    use App\Support\Services;
    use App\Support\Site;
    use App\Support\Ui;
@endphp
<x-site-layout path="/" :reviews-above-footer="false" description="Solar PV installation, consultancy and equipment distribution for homes, businesses and installers across the Philippines. Inquire now with JFL Solar.">
    {{-- Hero — owner-supplied rooftop photo. Mobile/tablet: photo band above the text. Desktop: split, photo fading into the slate panel. --}}
    <section aria-labelledby="hero-title" class="hero-tilt on-dark relative isolate overflow-hidden bg-steel-950 text-white" data-hero-tilt>
        <div class="hero-media relative h-56 sm:h-80 lg:absolute lg:inset-y-0 lg:left-0 lg:-z-20 lg:h-auto lg:w-[62%]">
            <picture>
                <source type="image/webp" srcset="/images/home-roof2-640.webp 640w, /images/home-roof2-960.webp 960w, /images/home-roof2-1280.webp 1280w" sizes="(min-width: 1024px) 62vw, 100vw">
                <img src="/images/home-roof2-1280.jpg" srcset="/images/home-roof2-640.jpg 640w, /images/home-roof2-960.jpg 960w, /images/home-roof2-1280.jpg 1280w"
                    sizes="(min-width: 1024px) 62vw, 100vw" width="1280" height="577" fetchpriority="high" decoding="async"
                    alt="Two JFL Solar technicians in hard hats and safety vests installing panels on a large commercial rooftop"
                    class="absolute inset-0 h-full w-full object-cover" style="object-position: 5% 55%" />
            </picture>
            {{-- Slowly drifting clouds: the sky is redrawn on a canvas behind the photo's roof, people and buildings
                 (sky cut out). Starts only once both images are loaded; off for reduced motion and when scrolled away. --}}
            <canvas data-hero-sky aria-hidden="true" class="absolute inset-0 h-full w-full" style="opacity: 0; transition: opacity .6s"></canvas>
            <script>
            (() => {
                const c = document.querySelector('[data-hero-sky]');
                if (!c || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { c && c.remove(); return; }
                const W = 1280, H = 577, SH = 270, SPEED = 12, POS = [0.05, 0.55];
                const sky = new Image(), fg = new Image(); let left = 2, on = true, t0 = 0;
                const ready = () => { if (--left === 0) { c.style.opacity = '1'; requestAnimationFrame(draw); } };
                sky.onload = ready; fg.onload = ready; sky.src = '/images/home-roof2-sky.jpg'; fg.src = '/images/home-roof2-fg2.webp';
                const x = c.getContext('2d');
                function draw(ms) {
                    if (!on) return;
                    const r = c.getBoundingClientRect(), d = Math.min(window.devicePixelRatio || 1, 2);
                    const cw = Math.max(1, Math.round(r.width * d)), ch = Math.max(1, Math.round(r.height * d));
                    if (c.width !== cw || c.height !== ch) { c.width = cw; c.height = ch; }
                    // Same crop as the photo (object-fit: cover, object-position 5% 55%).
                    const s = Math.max(cw / W, ch / H), ox = (cw - W * s) * POS[0], oy = (ch - H * s) * POS[1];
                    x.setTransform(s, 0, 0, s, ox, oy);
                    const off = ((ms - t0) / 1000 * SPEED) % (2 * W);
                    for (let i = -1; i < 2; i++) {
                        const sx = i * 2 * W - off;
                        x.drawImage(sky, sx, 0, W, SH);
                        x.save(); x.translate(sx + 2 * W, 0); x.scale(-1, 1); x.drawImage(sky, 0, 0, W, SH); x.restore();
                    }
                    x.drawImage(fg, 0, 0, W, H);
                    requestAnimationFrame(draw);
                }
                new IntersectionObserver((es) => { const was = on; on = es.some((e) => e.isIntersecting); if (on && !was && left === 0) requestAnimationFrame(draw); }).observe(c);
            })();
            </script>
            <div aria-hidden="true" class="hero-glare absolute inset-0"></div>
            <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-steel-950 to-transparent lg:hidden"></div>
            <div aria-hidden="true" class="absolute inset-0 hidden bg-gradient-to-r from-transparent from-55% to-steel-950 lg:block"></div>
            {{-- GoodWe Sustainable Energy Impact Award 2026, standing on the rooftop photo --}}
            <figure class="hero-award absolute bottom-3 left-3 z-10 flex items-end gap-2 sm:bottom-5 sm:left-5 lg:bottom-10 lg:left-8 lg:gap-3">
                <picture>
                    <source type="image/webp" srcset="/images/award-goodwe-sei-2026-240.webp 1x, /images/award-goodwe-sei-2026-480.webp 2x">
                    <img src="/images/award-goodwe-sei-2026-240.png" srcset="/images/award-goodwe-sei-2026-480.png 2x" width="133" height="240" loading="eager" decoding="async"
                        alt="GoodWe Sustainable Energy Impact Award 2026 trophy received by JFL Solar &amp; Renewables Corporation"
                        class="h-[7.5rem] w-auto drop-shadow-[0_8px_14px_rgba(0,0,0,0.5)] sm:h-36 lg:h-60" />
                </picture>
                <figcaption class="mb-1 rounded-lg border border-sky-300/80 bg-steel-950/85 px-2 py-1.5 shadow-lg lg:mb-3 lg:px-2.5 lg:py-2">
                    <svg viewBox="0 0 200 60" class="block w-[7.25rem] sm:w-32 lg:w-40" role="img" aria-label="Sustainable Energy Impact Award 2026, GoodWe Global Installer Summit">
                        <text x="0" y="16" textLength="200" lengthAdjust="spacingAndGlyphs" font-size="19" font-weight="700" fill="#ffffff">Sustainable Energy</text>
                        <text x="0" y="38" textLength="200" lengthAdjust="spacingAndGlyphs" font-size="19" font-weight="700" fill="#ffffff">Impact Award 2026</text>
                        <text x="0" y="56" textLength="200" lengthAdjust="spacingAndGlyphs" font-size="12.5" font-weight="500" fill="#7dd3fc">GoodWe Global Installer Summit</text>
                    </svg>
                </figcaption>
            </figure>
        </div>
        <x-container class="relative pt-4 pb-14 sm:pb-16 lg:py-28">
            <div class="max-w-xl lg:ml-auto lg:max-w-[33rem]">
                <p class="mb-5 flex items-center gap-3 text-sm font-semibold tracking-wide text-gold-400 uppercase">
                    <span class="rule-gold" aria-hidden="true"></span>{{ PageText::get('home.hero.eyebrow') }}
                </p>
                <h1 id="hero-title" class="text-[2.35rem] leading-[1.08] font-extrabold sm:text-5xl lg:text-[3.15rem]">{{ PageText::get('home.hero.title') }}</h1>
                <p class="mt-6 text-lg text-steel-100">{{ PageText::get('home.hero.intro') }}</p>
                @if ($stats = \App\Support\Visitors::publicStats())
                    <style>#live-stats, #live-stats-2 { max-width: 33rem; } #live-stats-2 > div:last-child { grid-column: span 2; } @media (min-width: 640px) { #live-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } #live-stats-2 { grid-template-columns: repeat(3, minmax(0, 1fr)); } #live-stats-2 > div:last-child { grid-column: auto; } }</style>
                    <dl id="live-stats" aria-label="Website visitors so far, updated live" class="mt-6 grid grid-cols-2 gap-1.5">
                        @foreach (['today' => 'Today’s visitors', 'first' => 'First-time visitors', 'returning' => 'Returning visitors', 'visits' => 'Total visits'] as $key => $label)
                            <div style="display: flex; flex-direction: column-reverse" class="rounded-[var(--radius-control)] border border-white/15 bg-white/5 px-2 py-1">
                                <dt class="leading-tight text-steel-300" style="font-size: .65rem">{{ $label }}</dt>
                                <dd data-stat="{{ $key }}" class="font-display text-base font-extrabold text-white tabular">{{ number_format($stats[$key] ?? 0) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <dl id="live-stats-2" aria-label="JFL Solar community, updated live" class="mt-1.5 grid grid-cols-2 gap-1.5">
                        @foreach (['members' => 'Members', 'subscribers' => 'Subscribers', 'students' => 'Online Course Students'] as $key => $label)
                            <div style="display: flex; flex-direction: column-reverse" class="rounded-[var(--radius-control)] border border-white/15 bg-white/5 px-2 py-1">
                                <dt class="leading-tight text-steel-300" style="font-size: .65rem">{{ $label }}</dt>
                                <dd data-stat="{{ $key }}" class="font-display text-base font-extrabold text-white tabular">{{ number_format($stats[$key] ?? 0) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="mt-2 flex items-center gap-2 text-xs text-steel-300"><span aria-hidden="true" style="width: .5rem; height: .5rem; border-radius: 9999px; background: #34d399; display: inline-block"></span> Live</p>
                    <script>
                    (() => {
                        const box = document.getElementById('live-stats');
                        const fmt = new Intl.NumberFormat('en-PH');
                        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        const cells = () => document.querySelectorAll('#live-stats [data-stat], #live-stats-2 [data-stat]');
                        // Airport departure-board effect: every digit spins through random digits, then settles on the
                        // right one, left to right. Live updates do the same, quicker.
                        const roll = (el, to, dur) => {
                            const target = fmt.format(to);
                            const was = el.dataset.shown;
                            el.dataset.shown = to;
                            if (still || String(was) === String(to)) { el.textContent = target; return; }
                            const t0 = performance.now(), n = target.length, gap = dur / Math.max(n, 1);
                            let last = 0;
                            const step = (t) => {
                                const dt = t - t0;
                                if (t - last >= 90 || dt >= dur) {
                                    last = t;
                                    let out = '';
                                    for (let i = 0; i < n; i++) {
                                        const c = target[i];
                                        out += (/[0-9]/.test(c) && dt < gap * (i + 1)) ? String(Math.floor(Math.random() * 10)) : c;
                                    }
                                    el.textContent = out;
                                }
                                if (dt < dur) requestAnimationFrame(step); else el.textContent = target;
                            };
                            requestAnimationFrame(step);
                        };
                        const start = () => {
                            for (const el of cells()) {
                                const v = Number(el.textContent.replace(/[^0-9]/g, ''));
                                if (!Number.isFinite(v)) continue;
                                el.dataset.shown = '';
                                roll(el, v, 3500);
                            }
                        };
                        if ('IntersectionObserver' in window) {
                            const io = new IntersectionObserver((es) => { if (es.some((x) => x.isIntersecting)) { io.disconnect(); start(); } });
                            io.observe(box);
                        } else start();
                        const refresh = async () => {
                            if (document.hidden) return;
                            try {
                                const r = await fetch('/stats/visitors', { headers: { Accept: 'application/json' }, cache: 'no-store' });
                                if (!r.ok) return;
                                const d = await r.json();
                                for (const el of cells()) {
                                    const v = d[el.dataset.stat];
                                    if (Number.isFinite(v) && el.dataset.shown !== undefined) roll(el, v, 1800);
                                }
                            } catch (e) {}
                        };
                        setInterval(refresh, 20000);
                        document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
                    })();
                    </script>
                @endif
            </div>
        </x-container>
    </section>
    @include('partials.hero-tilt')
    @include('partials.job-opening-strip')

    {{-- New arrival: GoodWe 16kW hybrid inverter (ES G3), just before What's Hot. Phones: text, then the whole square product picture.
         900px and wider: picture left, text right (the mirror of What's Hot). The picture is never cropped. --}}
    <style>
        .new-arrival { background: linear-gradient(160deg, #f3f7ff 0%, #ffffff 60%, #fff8e8 100%); }
        .new-arrival-grid { display: grid; gap: 2rem; align-items: center; }
        @media (min-width: 900px) { .new-arrival-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); } .new-arrival-poster { order: -1; } } /* poster on the left, the mirror of What's Hot */
        .new-arrival-poster { display: block; width: 100%; max-width: 30rem; margin-inline: auto; }
        .new-arrival-poster img { display: block; width: 100%; height: auto; }
        .new-arrival-pill { display: inline-flex; align-items: center; gap: .4rem; padding: .3rem .85rem; border-radius: 999px; font-size: .8rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #fff; background: linear-gradient(135deg, #2563eb, #7c3aed); }
        .new-arrival-price { display: inline-flex; flex-wrap: wrap; align-items: baseline; gap: .5rem .75rem; margin-top: 1rem; padding: .7rem 1rem; border-radius: .9rem; background: #1f2a3c; color: #fff; }
        .new-arrival-price b { font-size: 1.75rem; line-height: 1.1; }
        /* Comes alive when scrolled into view: picture slides in from the left, text from the right, then the picture floats gently. */
        .new-arrival, .home-sld { overflow-x: clip; } /* the slide-in start positions must not widen the page */
        .new-arrival [data-na-anim] { opacity: 0; transition: opacity .8s ease, transform .9s cubic-bezier(.2,.7,.2,1); }
        .new-arrival .new-arrival-poster[data-na-anim] { transform: translateX(-40px) scale(.96); }
        .new-arrival .new-arrival-text[data-na-anim] { transform: translateX(40px); transition-delay: .15s; }
        .new-arrival.is-in [data-na-anim] { opacity: 1; transform: none; }
        .new-arrival.is-in .new-arrival-poster img { animation: naFloat 5s ease-in-out 1.2s infinite; }
        .new-arrival.is-in .new-arrival-pill { animation: naPulse 2.4s ease-in-out 1s infinite; }
        @keyframes naFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes naPulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(124, 58, 237, .45); } 50% { box-shadow: 0 0 0 8px rgba(124, 58, 237, 0); } }
        @media (prefers-reduced-motion: reduce) { .new-arrival [data-na-anim] { opacity: 1; transform: none; transition: none; } .new-arrival.is-in .new-arrival-poster img, .new-arrival.is-in .new-arrival-pill { animation: none; } }
        .new-arrival-price span { font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #ffb004; }
    </style>
    <section aria-labelledby="new-arrival-title" class="new-arrival" data-new-arrival>
        <x-container class="new-arrival-grid py-12 sm:py-14">
            <div class="new-arrival-text" data-na-anim>
                <p class="new-arrival-pill">✨ New · Latest model</p>
                <h2 id="new-arrival-title" class="mt-4 text-3xl font-extrabold text-steel-950">GoodWe 16kW Hybrid Inverter</h2>
                <p class="mt-2 font-semibold text-steel-600">ES G3 Series · GW16K-ES-G30 · Single phase · 48 V battery</p>
                <p class="mt-3 max-w-xl text-steel-700">Made for big homes and small businesses: power the whole house from one single-phase hybrid inverter, with room for more solar and more batteries.</p>
                <ul class="mt-3 text-steel-700" style="display: grid; gap: .15rem">
                    <li>Up to <strong>32 kW of solar</strong> (200% oversizing), 3 MPPTs</li>
                    <li><strong>2 battery inputs</strong>, 350 A total charge and discharge</li>
                    <li>Backup switching under 4 ms · up to 10 units in parallel</li>
                    <li><strong>10-year replacement warranty</strong> on both inverter and battery when paired with a GoodWe Lynx A G4</li>
                </ul>
                <div class="new-arrival-price"><span>Introductory price · limited time</span><b>₱106,000</b><em class="text-sm not-italic text-steel-300">VAT exclusive</em></div>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="/products/goodwe-gw16k-es-g30-hybrid-inverter" class="{{ \App\Support\Ui::button('primary', 'md') }}">View the 16kW inverter</a>
                    <a href="/products/goodwe-lynx-a-g4-16kwh-battery" class="{{ \App\Support\Ui::button('secondary', 'md') }}">GoodWe Lynx A G4 Battery</a>
                </div>
            </div>
            <a href="/products/goodwe-gw16k-es-g30-hybrid-inverter" data-na-anim class="new-arrival-poster overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white shadow-sm">
                <picture>
                    <source type="image/webp" srcset="/images/new-goodwe-16kw-sq-720.webp?v=2 720w, /images/new-goodwe-16kw-sq-1080.webp?v=2 1080w" sizes="(min-width: 900px) 30rem, 100vw">
                    <img src="/images/new-goodwe-16kw-sq-1080.jpg?v=2" srcset="/images/new-goodwe-16kw-sq-720.jpg?v=2 720w, /images/new-goodwe-16kw-sq-1080.jpg?v=2 1080w" sizes="(min-width: 900px) 30rem, 100vw" width="1080" height="1080" loading="lazy" decoding="async" alt="GoodWe 16kW Hybrid Inverter, ES G3 Series GW16K-ES-G30, single phase, 48 V battery">
                </picture>
            </a>
        </x-container>
    </section>

    <script>
    (() => {
        const sec = document.querySelector('[data-new-arrival]'); if (!sec) return;
        if (!('IntersectionObserver' in window)) { sec.classList.add('is-in'); return; }
        const io = new IntersectionObserver((es) => { es.forEach((e) => { if (e.isIntersecting) { sec.classList.add('is-in'); io.disconnect(); } }); }, { threshold: 0.2 });
        io.observe(sec);
    })();
    </script>

    {{-- What's Hot: the current featured promo poster, just before the customer reviews. --}}
    {{-- Side by side (900px and wider): the text is scaled to the poster's height at every width, so the badge is level with
         the poster's top and the buttons with its bottom. Phones and small tablets: text above, whole poster below.
         The poster is never cropped. --}}
    <style>
        @media (min-width: 900px) { .whats-hot-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); align-items: start; } .whats-hot-text { display: flex; flex-direction: column; justify-content: space-between; } }
        .whats-hot-poster { position: relative; display: block; }
        .whats-hot-poster::before { content: ""; display: block; padding-top: 62.5%; } /* the poster's 16:10 shape sets the minimum height */
        .whats-hot-poster picture, .whats-hot-poster img { position: absolute; inset: 0; width: 100%; height: 100%; }
        .whats-hot-poster img { object-fit: contain; object-position: center; } /* never cropped */
    </style>
    <section aria-labelledby="hot-title" data-whats-hot class="bg-white">
        <x-container class="whats-hot-grid grid gap-8 py-12 sm:py-14">
            <div class="whats-hot-text">
                <div>
                <p class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-bold tracking-wide text-steel-950 uppercase" style="background: #ffaf00">🔥 What's Hot</p>
                <h2 id="hot-title" class="mt-4 text-3xl font-extrabold text-steel-950">Perfect Pair! GoodWe Inverter + GoodWe Battery</h2>
                <p class="mt-3 max-w-xl text-steel-700">Pair a GoodWe ES-C10 hybrid inverter (6, 8, 10 or 12kW) with the GoodWe Lynx A G4 16kWh LiFePO4 battery and get a <strong>10-year replacement warranty on both</strong>.</p>
                <ul class="mt-3 text-steel-700" style="display: grid; gap: .15rem">
                    <li>Duo Package Combos from <strong>₱162,000</strong> (inverter + battery, pickup price)</li>
                    <li>Backup switching under 4 ms · battery expandable up to 30 units</li>
                    <li>Free technical support · Sagot ka namin!</li>
                </ul>
                </div>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="/packages?type=materials" class="{{ \App\Support\Ui::button('primary', 'md') }}">See the Duo Package Combos</a>
                    <a href="/products/goodwe-lynx-a-g4-16kwh-battery" class="{{ \App\Support\Ui::button('secondary', 'md') }}">GoodWe Lynx A G4 Battery</a>
                </div>
            </div>
            <a href="/packages?type=materials" class="whats-hot-poster overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white shadow-sm">
                <picture>
                    <source type="image/webp" srcset="/images/whats-hot-perfect-pair-web9-960.webp 960w, /images/whats-hot-perfect-pair-web9-1600.webp 1600w" sizes="(min-width: 768px) 46rem, 100vw">
                    <img src="/images/whats-hot-perfect-pair-web9-1600.jpg" srcset="/images/whats-hot-perfect-pair-web9-960.jpg 960w, /images/whats-hot-perfect-pair-web9-1600.jpg 1600w" sizes="(min-width: 768px) 46rem, 100vw" width="1600" height="1000" loading="lazy" decoding="async" class="h-auto w-full" alt="Perfect Pair! Duo Package Combo: GoodWe ES-C10 hybrid inverter plus GoodWe Lynx A G4 16kWh LiFePO4 battery, with a 10-year replacement warranty on both when installed together. 6kW Duo ₱162,000, 8kW Duo ₱177,000, 10kW Duo ₱188,000 (inverter + battery), 12kW Duo ₱194,000 (inverter + battery). Free technical support, from installation to troubleshooting. Sagot ka namin! Call Sales 0969 471 2098.">
                </picture>
            </a>
        </x-container>
    </section>

    <script>
    (() => {
        const sec = document.querySelector('[data-whats-hot]'); if (!sec) return;
        const text = sec.querySelector('.whats-hot-text'), poster = sec.querySelector('.whats-hot-poster');
        const side = matchMedia('(min-width: 900px)');
        const fit = () => {
            text.style.zoom = ''; text.style.height = '';
            if (!side.matches) return;                       // stacked: nothing to match
            const ph = poster.getBoundingClientRect().height; // the poster keeps its own 16:10 shape
            const top = text.firstElementChild, btns = text.lastElementChild;
            const need = top.getBoundingClientRect().height + btns.getBoundingClientRect().height + 16;
            const z = Math.max(0.7, Math.min(1, ph / need));
            if (z < 1) text.style.zoom = String(z);
            text.style.height = (ph / (z < 1 ? z : 1)) + 'px';  // spread over the poster's height: badge at top, buttons at bottom
        };
        let raf = 0; const again = () => { cancelAnimationFrame(raf); raf = requestAnimationFrame(fit); };
        addEventListener('resize', again); side.addEventListener('change', again);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(again);
        new ResizeObserver(again).observe(poster);
        again();
    })();
    </script>

    {{-- Featured packages --}}
    @if ($featuredPackages->isNotEmpty())
        <x-section tone="muted" labelledby="packages-title">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading id="packages-title" :eyebrow="PageText::get('home.packages.eyebrow')" :title="PageText::get('home.packages.title')" :intro="PageText::get('home.packages.intro')" />
                <a href="/packages" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">{{ PageText::get('home.packages.button') }}</a>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredPackages as $pkg)
                    <x-package-card :pkg="$pkg" :show-image="true" />
                @endforeach
            </div>
        </x-section>
    @endif

    {{-- DIYer's Favorite: the materials-only 6kW DIY Kit, right under "Start from a package" (shown once it is published).
         Side by side from 900px (text left, the kit's 4:5 poster right); phones and small tablets: text above, poster below.
         The poster is never cropped. --}}
    @if ($diyKit)
        @php
            $diyPoster = $diyKit->posterImage();
            $diyPrice = $diyKit->price($diyKit->promo_state ?? $diyKit->promoState());
        @endphp
        <style>
            .diy-fav-grid { display: grid; gap: 2rem; }
            @media (min-width: 900px) { .diy-fav-grid { grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); align-items: center; } }
            .diy-fav-poster { display: block; width: 100%; max-width: 34rem; justify-self: center; transition: box-shadow .2s ease; }
            .diy-fav-poster:hover, .diy-fav-poster:focus-visible { box-shadow: 0 10px 28px rgb(15 23 42 / .16); }
            @media (prefers-reduced-motion: reduce) { .diy-fav-poster { transition: none; } }
        </style>
        <section aria-labelledby="diy-title" data-diy-favorite class="bg-white">
            <x-container class="diy-fav-grid py-12 sm:py-14">
                <div>
                    <p class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-bold tracking-wide text-steel-950 uppercase" style="background: #ffaf00">⭐ DIYer's Favorite</p>
                    @if ($diyKit->isHotSelling())<x-hot-badge style="margin-left: .35rem; vertical-align: middle; font-size: .85rem; padding: .4rem .8rem" />@endif
                    <h2 id="diy-title" class="mt-4 text-3xl font-extrabold text-steel-950">{{ $diyKit->name }}</h2>
                    <p class="mt-2 text-xl font-extrabold text-steel-950">Kumpleto na. <span style="color: #c98200">Install na lang!</span></p>
                    <p class="mt-3 max-w-xl text-steel-700">All 31 items of a 6kW hybrid Solar PV System, ready to install. Materials only, no installation: DIY or hire your own installer.</p>
                    <ul class="mt-3 text-steel-700" style="display: grid; gap: .3rem">
                        <li>GoodWe 6kW hybrid inverter + GoodWe Lynx A G4 16kWh battery: <strong>10-year replacement warranty on both</strong></li>
                        <li>10 × Jinko Tiger Neo 650W panels (6.5 kWp), rapid shutdown, breakers, SPDs, ATS, enclosure, mounting and cables</li>
                        <li><strong>FREE</strong> <strong>technical support</strong>, <strong>wiring diagram</strong>, <strong>single line diagram</strong>, <strong>system design analysis</strong>, <strong>BOS</strong> and <strong>datasheet</strong></li>
                    </ul>
                    <p class="mt-4 text-3xl font-extrabold text-steel-950">{{ $diyPrice['headline'] }}</p>
                    @if ($diyKit->price_basis)<p class="text-sm text-steel-600">{{ $diyKit->price_basis }}</p>@endif
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="/packages/{{ $diyKit->slug }}" class="{{ Ui::button('primary', 'md') }}">See the DIY Kit</a>
                        <a href="/packages?type=materials" class="{{ Ui::button('secondary', 'md') }}">All Materials Only packages</a>
                    </div>
                </div>
                @if ($diyPoster)
                    <a href="/packages/{{ $diyKit->slug }}" class="diy-fav-poster overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                        <img src="{{ $diyPoster->url($diyPoster->bestWidth(1280)) }}" srcset="{{ $diyPoster->srcset() }}" sizes="(min-width: 900px) 34rem, 100vw"
                            width="{{ $diyPoster->width }}" height="{{ $diyPoster->height }}" loading="lazy" decoding="async" class="block h-auto w-full"
                            alt="{{ $diyKit->name }} poster: {{ $diyPrice['headline'] }}, materials only. View the DIY Kit.">
                    </a>
                @endif
            </x-container>
        </section>
    @endif

    {{-- Make your Solar PV System Plans (SLD & Block Diagram), right under the DIY Kit: launch offer, free with our materials; the sample sheet draws itself in when scrolled into view. --}}
    @php
        $sldSlotsHome = \App\Support\SldRequests::slotsLeft();
        $sldFeeHome = \App\Support\SldRequests::peso(\App\Support\SldRequests::price());
    @endphp
    <style>
        .home-sld { background-color: #e3e7ec; background-image: linear-gradient(rgba(51,63,79,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(51,63,79,.06) 1px, transparent 1px); background-size: 48px 48px; }
        .home-sld-grid { display: grid; gap: 2rem; }
        /* Wide screens: the sample sheet on the LEFT, so it alternates with the DIYer's Favorite poster (on the right) above it. */
        @media (min-width: 900px) { .home-sld-grid { grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); align-items: center; } .home-sld-grid > .home-sld-sheet { order: -1; } }
        .home-sld-sheet { display: block; background: #fff; border-radius: var(--radius-panel); padding: .6rem; box-shadow: 0 14px 32px rgb(31 39 51 / .18); border: 1px solid #c9d0d9; }
        .home-sld-sheet svg, .home-sld-sheet img { display: block; width: 100%; height: auto; }
        @keyframes hsdraw { from { stroke-dashoffset: 1 } to { stroke-dashoffset: 0 } }
        @keyframes hsfade { from { opacity: 0 } to { opacity: 1 } }
        .hs-draw path, .hs-draw line, .hs-draw polyline, .hs-draw polygon, .hs-draw rect, .hs-draw circle, .hs-draw ellipse { stroke-dasharray: 1; stroke-dashoffset: 1; animation: hsdraw 1.8s ease-in-out both; }
        .hs-draw text, .hs-draw image { animation: hsfade .7s 1s both; }
        /* Comes alive in view: text slides in, "drawn as you type" types itself out, the sheet rises in and draws itself. */
        .home-sld [data-hs-anim] { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .8s cubic-bezier(.2,.7,.2,1); }
        .home-sld .home-sld-sheet[data-hs-anim] { transform: translateY(30px) scale(.97); transition-delay: .15s; }
        .home-sld.is-in [data-hs-anim] { opacity: 1; transform: none; }
        .hs-type.is-typing::after { content: ""; display: inline-block; width: .08em; height: .9em; margin-left: .06em; background: currentColor; vertical-align: -.08em; animation: hsCaret .7s steps(1) infinite; }
        @keyframes hsCaret { 50% { opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .home-sld [data-hs-anim] { opacity: 1; transform: none; transition: none; } .hs-type.is-typing::after { display: none; } }
        .home-sld-offer { display: inline-block; border-radius: .75rem; background: #ffb004; color: #1f2733; padding: .75rem 1rem; line-height: 1.35; }
    </style>
    <section aria-labelledby="home-sld-title" class="home-sld text-steel-950" data-home-sld>
        <x-container class="home-sld-grid py-12 sm:py-14">
            <div data-hs-anim>
                <p class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-bold tracking-wide text-steel-950 uppercase" style="background: #ffaf00">New for members</p>
                <h2 id="home-sld-title" class="mt-4 text-3xl font-extrabold text-steel-950 sm:text-4xl">Make your Solar PV System Plans, <span class="hs-type text-gold-800" data-hs-type>drawn as you type</span></h2>
                <p class="mt-3 max-w-xl text-steel-700">Fill in your solar panels, inverter, batteries and site, and your PV-1 to PV-3 sheets draw themselves in our plan template: wiring and block diagram, single-line diagram and design analysis.</p>
                @if ($sldSlotsHome > 0)
                    <p class="home-sld-offer mt-5"><strong>Launch offer: {{ $sldFeeHome }}</strong> instead of ₱5,000 for the first 100 members · {{ $sldSlotsHome }} {{ $sldSlotsHome === 1 ? 'slot' : 'slots' }} left</p>
                @else
                    <p class="mt-5 text-lg font-bold text-steel-950">Plan set {{ $sldFeeHome }} (VAT exclusive)</p>
                @endif
                <p class="mt-3 max-w-xl text-steel-700"><strong class="text-steel-950">Bought your materials from us?</strong> Your plans are free: just message us on WhatsApp or Viber.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="/services/sld-block-diagram#sld-maker" class="{{ Ui::button('primary', 'md') }}">Make Your Solar PV System Plans</a>
                    <a href="/pv-calculator" class="{{ Ui::button('secondary', 'md') }}">Size It First: PV Calculator</a>
                </div>
            </div>
            <a href="/services/sld-block-diagram#sld-maker" class="home-sld-sheet" data-hs-anim data-home-sld-sheet aria-label="Sample PV-2 sheet: single-line diagram. Make your Solar PV System Plans.">
                <img src="/images/sld-sample-pv2.svg?v={{ filemtime(public_path('images/sld-sample-pv2.svg')) }}" width="1191" height="842" loading="lazy" decoding="async" alt="Sample PV-2 plan sheet with a single-line diagram, from the JFL Solar plan template">
            </a>
        </x-container>
    </section>
    <script>
        (function () {
            var sec = document.querySelector('[data-home-sld]'); if (!sec) return;
            var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!('IntersectionObserver' in window) || reduce) { sec.classList.add('is-in'); return; }
            var t = sec.querySelector('[data-hs-type]'), full = t ? t.textContent : '';
            if (t) { t.setAttribute('aria-label', full); t.textContent = ''; t.classList.add('is-typing'); }
            var io = new IntersectionObserver(function (es) {
                if (!es[0].isIntersecting) return; io.disconnect(); sec.classList.add('is-in');
                if (!t) return; var i = 0;
                setTimeout(function step() { t.textContent = full.slice(0, ++i); if (i < full.length) setTimeout(step, 70); else setTimeout(function () { t.classList.remove('is-typing'); t.removeAttribute('aria-label'); }, 1400); }, 600);
            }, { threshold: 0.25 });
            io.observe(sec);
        })();
        (function () {
            var box = document.querySelector('[data-home-sld-sheet]');
            if (!box || !window.fetch || !('IntersectionObserver' in window) || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
            var io = new IntersectionObserver(function (es) {
                if (!es[0].isIntersecting) return; io.disconnect();
                fetch('/images/sld-sample-pv2.svg?v={{ filemtime(public_path('images/sld-sample-pv2.svg')) }}').then(function (r) { return r.ok ? r.text() : ''; }).then(function (t) {
                    if (t.indexOf('<svg') < 0) return;
                    var tmp = document.createElement('div'); tmp.innerHTML = t.slice(t.indexOf('<svg'));
                    var svg = tmp.querySelector('svg'); if (!svg) return;
                    svg.removeAttribute('width'); svg.removeAttribute('height'); svg.setAttribute('role', 'img'); svg.setAttribute('aria-hidden', 'true');
                    [].forEach.call(svg.querySelectorAll('script,foreignObject'), function (n) { n.remove(); });
                    var els = svg.querySelectorAll('path,line,polyline,polygon,rect,circle,ellipse');
                    [].forEach.call(els, function (e, i) { e.setAttribute('pathLength', '1'); e.style.animationDelay = ((i % 60) * 0.015) + 's'; });
                    svg.classList.add('hs-draw');
                    var img = box.querySelector('img'); img.replaceWith(svg);
                    setTimeout(function () { svg.classList.remove('hs-draw'); [].forEach.call(els, function (e) { e.removeAttribute('pathLength'); e.style.animationDelay = ''; }); }, 3200);
                }).catch(function () {});
            }, { threshold: 0.3 });
            io.observe(box);
        })();
    </script>

    {{-- The "Two pathways" panels (I want solar installed / I'm buying equipment) were removed from the home page at JF's request (Dec 2026); their texts stay in Page text. --}}

    {{-- Project installations: photo cards with the system size and town on the photo, on a strip that scrolls
         slowly from left to right by itself (the latest project first). Stops while hovered, touched or focused. --}}
    @if ($installProjects->isNotEmpty())
        <x-section labelledby="latest-project-title" data-latest-project>
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading id="latest-project-title" eyebrow="Projects" title="Project installations" />
                <a href="/projects" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">All projects</a>
            </div>
            <div class="sc mt-10" data-scroller data-sc-dir="right" aria-label="Project installations">
                <div class="sc-track" data-sc-track>
                    @foreach ($installProjects as $i => $lp)
                        @php $lpSize = $lp->system_size_confirmed ? \App\Support\Pricing::formatCapacity($lp->system_size_kwp, 'kWp') : null; $lpType = \App\Support\Labels::PROJECT_TYPE[$lp->project_type] ?? ''; @endphp
                        <article class="sc-card sc-card-pj group relative overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                            <div class="sc-photo sc-photo-pj bg-steel-100">
                                @if ($lp->cover)
                                    <x-media-image :asset="$lp->cover" sizes="400px" class="h-full w-full transition-transform duration-500 group-hover:scale-[1.04]" />
                                @else
                                    <x-placeholder-image label="Project photo pending" />
                                @endif
                                <div class="sc-shade" aria-hidden="true"></div>
                                @if ($i === 0)<span class="sc-new">Latest project</span>@endif
                                <div class="sc-over">
                                    @if ($lpSize)<p class="sc-big tabular">{{ $lpSize }}</p>@endif
                                    <p class="sc-where">{{ $lpType }}@if ($lp->location)<span aria-hidden="true"> · </span>{{ $lp->location }}@endif</p>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="sc-title text-lg font-bold text-steel-950"><a href="/projects/{{ $lp->slug }}" class="after:absolute after:inset-0 hover:underline">{{ $lp->title }}</a></h3>
                                <p class="mt-3 text-sm font-semibold text-steel-900">View project <span aria-hidden="true">→</span></p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="sc-nav"><button type="button" class="sc-btn" data-sc-prev aria-label="Scroll back">‹</button><button type="button" class="sc-btn" data-sc-next aria-label="Scroll forward">›</button></div>
            </div>
        </x-section>
    @endif

    <style>
        .sc { position: relative; }
        .sc-track { display: flex; gap: 1.25rem; overflow-x: auto; overscroll-behavior-x: contain; scrollbar-width: none; padding: .25rem .25rem 1rem; }
        .sc-track::-webkit-scrollbar { display: none; }
        .sc-card { flex: 0 0 min(80vw, 21rem); box-shadow: 0 8px 22px rgb(31 39 51 / .08); transition: transform .3s ease, box-shadow .3s ease; }
        .sc-card-pj { flex-basis: min(84vw, 24rem); }
        .sc-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgb(31 39 51 / .16); }
        .sc-photo { position: relative; aspect-ratio: 3 / 2; overflow: hidden; }
        .sc-photo-pj { aspect-ratio: 4 / 3; }
        .sc-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .sc-chip { position: absolute; left: .75rem; bottom: .75rem; border-radius: 999px; background: rgb(255 255 255 / .94); color: #1f2733; font-size: .75rem; font-weight: 700; padding: .25rem .65rem; }
        .sc-new { position: absolute; left: .75rem; top: .75rem; border-radius: 999px; background: #ffb004; color: #1f2733; font-size: .7rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; padding: .25rem .6rem; }
        .sc-shade { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 45%, rgb(15 23 34 / .78)); }
        .sc-over { position: absolute; left: 1rem; right: 1rem; bottom: .85rem; color: #fff; }
        .sc-big { font-size: 1.75rem; font-weight: 800; line-height: 1.1; }
        .sc-where { font-size: .85rem; font-weight: 600; opacity: .95; }
        .sc-title, .sc-text { display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; }
        .sc-title { -webkit-line-clamp: 2; } .sc-text { -webkit-line-clamp: 3; }
        .sc-nav { display: flex; justify-content: center; gap: .75rem; margin-top: .75rem; }
        .sc-btn { display: inline-flex; width: 2.75rem; height: 2.75rem; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid #c9ced6; background: #fff; color: #1f2733; font-size: 1.25rem; }
        .sc-btn:hover { background: #fff4d6; border-color: #ffb004; }
        @media (prefers-reduced-motion: reduce) { .sc-card, .sc-card:hover { transition: none; transform: none; } }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Each strip drifts on its own (blog right-to-left, projects left-to-right) and loops without end:
        // the cards are copied once so the strip can wrap around. Hover, touch or focus stops it; the arrows jump one card.
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.querySelectorAll('[data-scroller]').forEach((root) => {
            const track = root.querySelector('[data-sc-track]');
            const cards = [...track.children];
            const nav = root.querySelector('.sc-nav');
            if (track.scrollWidth <= track.clientWidth + 4) { nav.hidden = true; return; } // everything fits: nothing to scroll
            // Endless strip: two copies of the cards follow the originals (three sets in a row), and the strip is always
            // kept in the middle set, so scrolling, swiping or the arrows can go left or right forever.
            // The copies stay clickable, but screen readers and the Tab key skip them.
            for (let n = 0; n < 2; n++) cards.forEach((c) => { const k = c.cloneNode(true); k.setAttribute('aria-hidden', 'true'); k.querySelectorAll('a, button').forEach((el) => el.tabIndex = -1); track.appendChild(k); });
            // Pictures in a sideways strip are off screen until it drifts to them, so lazy loading would leave blank
            // cards: as soon as the strip is near the screen, every picture in it is loaded (the copies share the cache).
            const loadAll = () => track.querySelectorAll('img[loading="lazy"]').forEach((im) => im.loading = 'eager');
            new IntersectionObserver((es, ob) => { if (es.some((e) => e.isIntersecting)) { loadAll(); ob.disconnect(); } }, { rootMargin: '600px 0px' }).observe(root);
            const loop = () => track.children[cards.length].offsetLeft - cards[0].offsetLeft; // width of one full set
            const dir = root.dataset.scDir === 'right' ? -1 : 1; // 1: content moves right to left
            const centre = (x) => { const L = loop(); while (x < L * 0.5) x += L; while (x >= L * 1.5) x -= L; return x; };
            let pos = loop(), paused = false, visible = false, hold = 0, last = 0, busy = false, idle = 0;
            track.scrollLeft = pos;
            const tick = (t) => {
                const dt = last ? Math.min(t - last, 50) : 0; last = t;
                if (!paused && visible && !reduce && !busy && Date.now() > hold) {
                    if (Math.abs(track.scrollLeft - Math.round(pos)) > 2) pos = track.scrollLeft; // the visitor swiped
                    pos = centre(pos + dir * dt * 0.035); track.scrollLeft = pos;
                }
                requestAnimationFrame(tick);
            };
            // After the visitor scrolls or swipes (and the strip has come to rest), jump back into the middle set.
            track.addEventListener('scroll', () => {
                clearTimeout(idle);
                idle = setTimeout(() => { if (busy) return; const x = centre(track.scrollLeft); if (Math.abs(x - track.scrollLeft) > 1) track.scrollLeft = x; pos = track.scrollLeft; }, 150);
            }, { passive: true });
            const step = (n) => {
                const w = cards[0].getBoundingClientRect().width + 20;
                if (busy) return;
                busy = true; hold = Date.now() + 2500;
                const from = centre(track.scrollLeft), to = from + n * w, t0 = performance.now(), dur = reduce ? 0 : 450;
                // Animated by hand: some browsers ignore or cut short a smooth scrollTo while the strip is moving.
                const frame = (t) => {
                    const k = dur ? Math.min(Math.max(t - t0, 0) / dur, 1) : 1, e = 1 - Math.pow(1 - k, 3);
                    track.scrollLeft = from + (to - from) * e;
                    if (k < 1) return requestAnimationFrame(frame);
                    pos = centre(to); track.scrollLeft = pos; busy = false;
                };
                requestAnimationFrame(frame);
            };
            root.querySelector('[data-sc-prev]').addEventListener('click', () => step(-1));
            root.querySelector('[data-sc-next]').addEventListener('click', () => step(1));
            track.addEventListener('mouseenter', () => paused = true); track.addEventListener('mouseleave', () => { paused = false; pos = track.scrollLeft; });
            track.addEventListener('touchstart', () => paused = true, { passive: true }); track.addEventListener('touchend', () => { hold = Date.now() + 2500; paused = false; pos = track.scrollLeft; }, { passive: true });
            track.addEventListener('focusin', () => paused = true); track.addEventListener('focusout', () => { paused = false; pos = track.scrollLeft; });
            new IntersectionObserver((es) => es.forEach((e) => visible = e.isIntersecting), { threshold: 0.1 }).observe(root);
            requestAnimationFrame(tick);
        });
    });
    </script>

    {{-- How a project works, right after Project installations. --}}
    {{-- Process --}}
    <x-section tone="dark" labelledby="process-title">
        <x-section-heading dark id="process-title" :eyebrow="PageText::get('home.process.eyebrow')" :title="PageText::get('home.process.title')" :intro="PageText::get('home.process.intro')" />
        <ol class="mt-12 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (Services::processSteps() as $i => $step)
                <li class="relative border-t border-white/15 pt-5">
                    <span class="font-display text-sm font-bold text-gold-400 tabular">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-1 text-xl font-bold text-white">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-steel-300">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-section>

    {{-- Latest blog posts, right after How a project works (JF, Dec 2026). Newest first as photo cards on a strip that scrolls slowly from right to left by itself.
         Stops while hovered, touched or focused; visitors can swipe or use the arrows. --}}
    @if ($latestPosts->isNotEmpty())
        <x-section labelledby="blog-title" data-latest-blog>
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading id="blog-title" eyebrow="Blog" title="Latest from our blog" intro="Notes, lessons and stories from the field: Solar PV Systems, projects and operations." />
                <a href="/blog" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">All blog posts</a>
            </div>
            <div class="sc mt-10" data-scroller aria-label="Latest blog posts">
                <div class="sc-track" data-sc-track>
                    @foreach ($latestPosts as $i => $post)
                        <article class="sc-card group relative overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                            <div class="sc-photo bg-steel-100">
                                @if ($post->cover)
                                    <x-media-image :asset="$post->cover" sizes="360px" class="h-full w-full transition-transform duration-500 group-hover:scale-[1.04]" style="object-position: {{ \App\Support\Blog::focus($post->cover) }}" />
                                @else
                                    <x-placeholder-image label="Blog photo" />
                                @endif
                                <span class="sc-chip"><time datetime="{{ $post->published_at?->timezone('Asia/Manila')->toDateString() }}">{{ \App\Support\Blog::date($post) }}</time></span>
                                @if ($i === 0)<span class="sc-new">Newest</span>@endif
                            </div>
                            <div class="p-5">
                                <h3 class="sc-title text-lg font-bold text-steel-950"><a href="/blog/{{ $post->slug }}" class="after:absolute after:inset-0 hover:underline">{{ $post->title }}</a></h3>
                                @if ($post->excerpt)<p class="sc-text mt-2 text-sm text-steel-600">{{ $post->excerpt }}</p>@endif
                                <p class="mt-4 text-sm font-semibold text-steel-900">Read more <span aria-hidden="true">→</span></p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="sc-nav"><button type="button" class="sc-btn" data-sc-prev aria-label="Scroll back">‹</button><button type="button" class="sc-btn" data-sc-next aria-label="Scroll forward">›</button></div>
            </div>
        </x-section>
    @endif

    {{-- Congratulations to the online course graduates, right after the latest blog posts. --}}
    @include('partials.course-graduates')

    {{-- Customer reviews, right after the graduates (on other pages they sit above the footer). --}}
    @include('partials.reviews')

    {{-- "What we do" (Installation, consultancy and equipment supply) was removed from the home page at JF's request (Dec 2026). --}}

    {{-- Projects --}}
    @if ($featuredProjects->isNotEmpty())
        <x-section labelledby="projects-title">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <x-section-heading id="projects-title" :eyebrow="PageText::get('home.projects.eyebrow')" :title="PageText::get('home.projects.title')" />
                <a href="/projects" class="{{ Ui::button('secondary', 'md', 'self-start md:self-auto') }}">{{ PageText::get('home.projects.button') }}</a>
            </div>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredProjects as $p)
                    <x-project-card :project="$p" />
                @endforeach
            </div>
        </x-section>
    @endif

    {{-- "Why JFL Solar / Support that continues after handover" was removed from the home page at JF's request (Dec 2026); its blocks stay editable in Site content. --}}


    {{-- Scroll motion: sections and their cards fade and slide in as they come into view, and play again
         when scrolled back up. Off for visitors who prefer reduced motion; without JavaScript everything just shows. --}}
    <style>
        .js-reveal [data-reveal] { opacity: 0; transform: translateY(32px); transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1); transition-delay: var(--reveal-delay, 0s); will-change: opacity, transform; }
        .js-reveal [data-reveal].is-in { opacity: 1; transform: none; }
        .js-reveal [data-reveal="left"] { transform: translateX(-40px); }
        .js-reveal [data-reveal="right"] { transform: translateX(40px); }
        .js-reveal [data-reveal="zoom"] { transform: scale(.94); }
        .js-reveal [data-reveal].is-in { transform: none; }
        @media (prefers-reduced-motion: reduce) { .js-reveal [data-reveal] { opacity: 1; transform: none; transition: none; } }
    </style>
    <script>
    (() => {
        if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const main = document.getElementById('main');
        if (!main) return;
        document.documentElement.classList.add('js-reveal');
        const sections = [...main.querySelectorAll(':scope > section')].slice(1); // the hero stays put
        const targets = [];
        sections.forEach((sec) => {
            // Headings and intro text first, then each card in a grid one after another.
            // The scrolling strips (blog, projects) move by themselves, so their cards are left out.
            const cards = [...sec.querySelectorAll('[data-poster-card], article, .grid > li, .grid > div, ul.grid > li')].filter((c) => !c.closest('[data-pj-carousel]') && !c.closest('[data-scroller]'));
            const cardSet = new Set(cards);
            // Pictures inside the sideways strips (blog, projects) are left alone: off to the side they never "come into
            // view" vertically, so they stayed invisible (blank cards) and their copies were never watched at all.
            const blocks = [...sec.querySelectorAll('h2, h2 + p, .section-heading, picture, img')].filter((el) => !el.closest('[data-scroller]') && ![...cardSet].some((c) => c.contains(el)));
            if (!cards.length && !blocks.length) { sec.dataset.reveal = ''; targets.push(sec); return; }
            blocks.forEach((el, i) => { if (!el.closest('[data-reveal]')) { el.dataset.reveal = el.tagName === 'IMG' || el.tagName === 'PICTURE' ? 'zoom' : ''; el.style.setProperty('--reveal-delay', (i * 0.08) + 's'); targets.push(el); } });
            cards.filter((c) => !cards.some((o) => o !== c && o.contains(c))).forEach((el, i) => { el.dataset.reveal = ''; el.style.setProperty('--reveal-delay', (0.1 + (i % 3) * 0.12) + 's'); targets.push(el); });
        });
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) e.target.classList.add('is-in');
                else if (e.boundingClientRect.top > 0 || e.boundingClientRect.bottom < 0) e.target.classList.remove('is-in'); // fully out: play again next time
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        targets.forEach((t) => io.observe(t));
    })();
    </script>
</x-site-layout>
