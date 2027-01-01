@props(['eyebrow' => null, 'title', 'intro' => null, 'image', 'srcset' => null, 'imageAlt' => '', 'focus' => '35% 60%', 'flip' => false, 'tilt' => true, 'titleClass' => null, 'protect' => false, 'tall' => false, 'imageHref' => null, 'imageLabel' => null, 'split' => false, 'wide' => false])
{{-- Photo banner for inner pages, same design as the home page hero:
     mobile/tablet = photo band above the text; desktop = photo fading into the slate panel.
     flip = photo on the right and text on the left (desktop only).
     tilt = the photo leans in 3D toward the mouse (on by default; see partials/hero-tilt).
     titleClass = smaller title for long titles (blog posts); protect = no right-click saving or dragging of the photo.
     tall = a taller banner that shows more of the photo (blog).
     wide = with split, for a very wide cover picture (about 3:1): photo 60%, text 40%, the banner kept at its ordinary height.
     split = from tablet width up, the whole photo (16:9, its right edge fading into the text panel) on the left and the text on the right, side by side (blog posts).
     imageHref / imageLabel = the photo links somewhere (e.g. the blog post it comes from); the label shows as a link just below the banner text. --}}
@if ($imageHref)
    @once
        <style>
            /* Linked photo: the text column lets clicks through to the photo, except on its own content. */
            .hero-linked .hero-content { pointer-events: none; }
            .hero-linked .hero-text { pointer-events: auto; }
            .hero-photo-link { position: absolute; inset: 0; z-index: 1; }
            .hero-photo-link:focus-visible { outline: 3px solid var(--color-gold-400); outline-offset: -3px; }
            .hero-read-link { margin-top: 1.25rem; display: inline-flex; min-height: 2.75rem; align-items: center; gap: .45rem; font-weight: 700; color: var(--color-gold-400); text-decoration: underline; text-underline-offset: .2em; }
            .hero-read-link:hover { color: #fff; }
        </style>
    @endonce
@endif
@if ($tall)
    @once
        <style>
            /* Taller banner: shows more of the photo (it still fills the space). */
            .hero-tall .hero-media { height: 18rem; }
            @media (min-width: 40rem) { .hero-tall .hero-media { height: 26rem; } }
            @media (min-width: 64rem) { .hero-tall { min-height: 32rem; display: flex; align-items: center; } .hero-tall .hero-media { height: auto; } }
        </style>
    @endonce
@endif
@if ($split)
    @once
        <style>
            @media (min-width: 48rem) {
                .hero-split { display: grid !important; grid-template-columns: minmax(0, 13fr) minmax(0, 7fr) !important; align-items: center; min-height: 0 !important; }
                /* Keep the banner at an ordinary height on wide screens: the photo column stops at 40rem (about 22.5rem tall at 16:9). */
                /* Picture 65%, text 35% at every width from tablet up (JF, Jan 2027). */
                .hero-split .hero-media { position: relative !important; inset: auto !important; width: auto !important; height: auto !important; aspect-ratio: 16 / 9; z-index: 0; }
                .hero-split .hero-media > .bg-gradient-to-t { display: none !important; }
                .hero-split .hero-fade { display: block !important; background-image: linear-gradient(to right, transparent 85%, var(--color-steel-950)) !important; }
                .hero-split .hero-content { margin: 0 !important; max-width: none !important; padding: 2rem clamp(1.25rem, 3vw, 3rem) !important; }
                .hero-split .hero-text { margin: 0 !important; max-width: 34rem !important; }
            }
        </style>
    @endonce
@endif
@if ($split && $wide)
    @once
        <style>
            @media (min-width: 48rem) {
                .hero-split.hero-wide { grid-template-columns: minmax(0, 13fr) minmax(0, 7fr) !important; }
                .hero-split.hero-wide .hero-media { aspect-ratio: auto !important; height: min(33vw, 22.5rem) !important; background: #fff; }
                .hero-split.hero-wide .hero-media img { object-position: 50% 50% !important; }
            }
        </style>
    @endonce
@endif
@if ($split)
    @once
        <style>
            /* Desktop: blog banners are the same height as the PV Calculator page banner (460px), the photo filling it (JF, Jan 2027). */
            @media (min-width: 64rem) { section.hero-split .hero-media, section.hero-split.hero-wide .hero-media { aspect-ratio: auto !important; height: 28.75rem !important; } }
            /* Whole picture always visible (JF, Jan 2027): the photo is never cropped; the space beside or above it is filled with
               the photo's own edge colours (sampled by the script below), so the 65% picture area still looks full. No blur. */
            section.hero-split .hero-media img { object-fit: contain !important; object-position: 50% 50% !important; }
            section.hero-split .hero-media { background-color: var(--color-steel-950); background-repeat: no-repeat; }
            /* Smooth fade from the photo into the dark text side (JF, Jan 2027). */
            @media (min-width: 48rem) { section.hero-split .hero-fade { background-image: linear-gradient(to right, transparent 0%, transparent 62%, color-mix(in srgb, var(--color-steel-950) 8%, transparent) 70%, color-mix(in srgb, var(--color-steel-950) 30%, transparent) 80%, color-mix(in srgb, var(--color-steel-950) 65%, transparent) 90%, color-mix(in srgb, var(--color-steel-950) 90%, transparent) 96%, var(--color-steel-950) 100%) !important; } }
        </style>
        <script>
            // Fill the space around a whole (uncropped) banner photo with its own edge colours: left/right halves get a
            // top-to-bottom gradient of the photo's left and right edges, top/bottom bands of its top and bottom edges.
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('section.hero-split .hero-media').forEach((box) => {
                    const img = box.querySelector('img');
                    if (!img) return;
                    const paint = () => {
                        try {
                            const w = 48, h = 48, c = document.createElement('canvas'); c.width = w; c.height = h;
                            const x = c.getContext('2d', { willReadFrequently: true }); x.drawImage(img, 0, 0, w, h);
                            const px = (a, b) => { const d = x.getImageData(a, b, 2, 2).data; let r = 0, g = 0, bl = 0; for (let i = 0; i < 16; i += 4) { r += d[i]; g += d[i + 1]; bl += d[i + 2]; } return `rgb(${r >> 2},${g >> 2},${bl >> 2})`; };
                            const col = (a) => [0, 8, 16, 24, 32, 40, 46].map((b) => px(a, b)).join(',');
                            const row = (b) => [0, 8, 16, 24, 32, 40, 46].map((a) => px(a, b)).join(',');
                            const ir = img.naturalWidth / img.naturalHeight, br = box.clientWidth / Math.max(1, box.clientHeight);
                            if (ir < br) {
                                box.style.backgroundImage = `linear-gradient(to bottom, ${col(0)}), linear-gradient(to bottom, ${col(46)})`;
                                box.style.backgroundSize = '50% 100%, 50% 100%'; box.style.backgroundPosition = 'left top, right top';
                            } else {
                                box.style.backgroundImage = `linear-gradient(to right, ${row(0)}), linear-gradient(to right, ${row(46)})`;
                                box.style.backgroundSize = '100% 50%, 100% 50%'; box.style.backgroundPosition = 'left top, left bottom';
                            }
                        } catch (e) {}
                    };
                    if (img.complete && img.naturalWidth) paint(); else img.addEventListener('load', paint, { once: true });
                    window.addEventListener('resize', () => { if (img.naturalWidth) paint(); });
                });
            });
        </script>
    @endonce
@endif
@if ($flip)
    <style>@media (width >= 64rem) { .hero-flip .hero-media { left: auto; right: 0 } .hero-flip .hero-fade { background-image: linear-gradient(to left, transparent 55%, var(--color-steel-950)) } .hero-flip .hero-text { margin-left: 0 } }</style>
@endif
<section aria-labelledby="page-hero-title" class="on-dark relative isolate overflow-hidden bg-steel-950 text-white {{ $flip ? 'hero-flip' : '' }} {{ $tilt ? 'hero-tilt' : '' }} {{ $tall ? 'hero-tall' : '' }} {{ $imageHref ? 'hero-linked' : '' }} {{ $split ? 'hero-split' : '' }} {{ $split && $wide ? 'hero-wide' : '' }}" @if ($tilt) data-hero-tilt @endif>
    <div class="hero-media relative h-56 sm:h-80 lg:absolute lg:inset-y-0 lg:left-0 lg:-z-20 lg:h-auto lg:w-[62%]">
        @php $webpSrcset = \App\Support\Ui::webpSrcset($srcset ?: $image.' 1280w'); @endphp
        <picture>
            @if ($webpSrcset)<source type="image/webp" srcset="{{ $webpSrcset }}" sizes="(min-width: 1024px) 62vw, 100vw">@endif
            <img src="{{ $image }}" @if ($srcset) srcset="{{ $srcset }}" sizes="(min-width: 1024px) 62vw, 100vw" @endif width="1280" height="577"
                fetchpriority="high" decoding="async" alt="{{ $imageAlt }}" style="object-position: {{ $focus }}@if ($protect); -webkit-touch-callout: none; user-select: none @endif" class="absolute inset-0 h-full w-full object-cover"
                @if ($protect) draggable="false" oncontextmenu="return false" @endif />
        </picture>
        @php
            // Drifting clouds: a photo with sky gets "<name>-sky.jpg" (sky strip) and "<name>-fg.webp" (photo, sky faded out) beside it.
            $skyBase = preg_match('#^/images/(.+)-\d+\.jpg$#', (string) $image, $mm) ? $mm[1] : null;
            $skyFg = $skyBase ? public_path('images/'.$skyBase.'-fg.webp') : null;
            $skyStrip = $skyBase ? public_path('images/'.$skyBase.'-sky.jpg') : null;
            $skyDims = ($skyFg && is_file($skyFg) && is_file($skyStrip)) ? [@getimagesize($skyFg), @getimagesize($skyStrip)] : null;
        @endphp
        @if ($skyDims && $skyDims[0] && $skyDims[1])
            <canvas data-hero-sky data-sky="/images/{{ $skyBase }}-sky.jpg?v={{ @filemtime($skyStrip) }}" data-fg="/images/{{ $skyBase }}-fg.webp?v={{ @filemtime($skyFg) }}" data-w="{{ $skyDims[0][0] }}" data-h="{{ $skyDims[0][1] }}" data-sh="{{ $skyDims[1][1] }}" data-pos="{{ $focus }}"
                aria-hidden="true" class="absolute inset-0 h-full w-full" style="opacity: 0; transition: opacity .6s; pointer-events: none"></canvas>
            @include('partials.hero-sky')
        @endif
        @if (! ($skyDims && $skyDims[0] && $skyDims[1]) && str_starts_with((string) $image, '/courses/banners/'))
            {{-- Uploaded course banner: the clouds are found in the browser (partials/hero-sky, data-src). --}}
            <canvas data-hero-sky data-src="{{ $image }}" data-speed="5" data-pos="{{ $focus }}"
                aria-hidden="true" class="absolute inset-0 h-full w-full" style="opacity: 0; transition: opacity .6s; pointer-events: none"></canvas>
            @include('partials.hero-sky')
        @endif
        @php $animCfg = $skyBase && is_file(public_path('images/'.$skyBase.'-anim.json')) ? '/images/'.$skyBase.'-anim.json' : null; @endphp
        @if ($animCfg)
            {{-- Breeze movement on parts of the photo (e.g. loose plastic wrap); see partials/hero-anim. --}}
            <canvas data-hero-anim data-src="{{ $image }}" data-cfg="{{ $animCfg }}" data-pos="{{ $focus }}"
                aria-hidden="true" class="absolute inset-0 h-full w-full" style="opacity: 0; transition: opacity .6s; pointer-events: none"></canvas>
            @include('partials.hero-anim')
        @endif
        @if ($tilt)<div aria-hidden="true" class="hero-glare absolute inset-0"></div>@endif
        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-steel-950 to-transparent lg:hidden"></div>
        <div aria-hidden="true" class="hero-fade absolute inset-0 hidden bg-gradient-to-r from-transparent from-55% to-steel-950 lg:block"></div>
        @if ($imageHref)
            {{-- The photo is clickable too; the "Read:" text link under the banner text is the one for keyboards and screen readers. --}}
            <a href="{{ $imageHref }}" class="hero-photo-link" tabindex="-1" aria-hidden="true"></a>
        @endif
    </div>
    <x-container class="hero-content relative pt-4 pb-14 sm:pb-16 lg:py-28">
        <div class="hero-text max-w-xl lg:ml-auto lg:max-w-[33rem]">
            @if ($eyebrow)
                <p class="mb-5 flex items-center gap-3 text-sm font-semibold tracking-wide text-gold-400 uppercase">
                    <span class="rule-gold" aria-hidden="true"></span>{{ $eyebrow }}
                </p>
            @endif
            <h1 id="page-hero-title" class="{{ $titleClass ?? 'text-[2.35rem] leading-[1.08] font-extrabold sm:text-5xl lg:text-[3.15rem]' }}">{{ $title }}</h1>
            @if ($intro)
                <p class="mt-6 text-lg text-steel-100">{{ $intro }}</p>
            @endif
            @if ($imageHref)
                <p><a href="{{ $imageHref }}" class="hero-read-link">{{ $imageLabel ?? 'Read more' }} <span aria-hidden="true">→</span></a></p>
            @endif
            {{ $slot }}
        </div>
    </x-container>
</section>
@if ($tilt)
    @include('partials.hero-tilt')
@endif
