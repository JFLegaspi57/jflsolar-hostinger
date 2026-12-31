@props(['text', 'heading' => 'h2', 'videos' => false, 'photos' => null, 'admin' => false, 'standards' => false])
{{-- Plain-text body → paragraphs. No HTML is rendered.
     Each line is its own paragraph. Lines starting with "*", "-" or "•" become a ticked list.
     A line starting with "## " becomes a section heading (h2; pass heading="h3" when the page already uses h2).
     A short label before a colon ("Our Promise: ...") is shown in bold.
     [link text](https://example.com) becomes a link that opens in a new tab (http/https only; everything else stays escaped).
     With :videos="true" (blog posts), a line that is only a link to a Facebook video/reel or a YouTube video
     (an emoji in front is fine) also shows the video player above the link.
     With :photos (a blog post's photos), a line "[photo: words]" shows the post's photo whose caption or alt text
     contains those words, right there in the text (the line is hidden when no photo matches).
     "[photo-left: words]" does the same, but from tablet width up the photo sits on the left (40% wide) with the
     following text and lists beside it on the right, until the next heading.
     "[photo-left-hover: words]" (or "[photo-hover: words]") also pops the photo up large while the mouse is over it,
     and closes it when the mouse leaves. Other photos open only on click.
     A line "[sub: text]" shows the text small and italic, tight under the heading above it (e.g. "This post is based on ...").
     A line "[/photo]" ends a left-photo row early: what follows runs full width again (e.g. the cons under a photo + pros).
     With :standards="true" (blog posts), names of electrical codes and standards (NEC, PEC, IEC ..., BFP, RA 9514)
     are shown in colour so readers see at a glance what the text is based on; IEC references stand out the most. --}}
@php
    $groups = [];
    foreach (preg_split('/\R/', (string) $text) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (preg_match('/^##\s+(.+)$/u', $line, $m)) {
            $groups[] = ['type' => 'h', 'text' => $m[1]];
        } elseif (preg_match('/^[*\-•]\s+(.+)$/u', $line, $m)) {
            if (! $groups || end($groups)['type'] !== 'list') {
                // A list right after a "Cons:" / "Mga disbentahe:" line gets red crosses; one after "Pros:" / "Mga bentahe:" green checks.
                $prev = $groups ? end($groups) : null;
                $prevText = ($prev && $prev['type'] === 'p') ? mb_strtolower(trim((string) $prev['text'])) : '';
                $tone = preg_match('/^(cons|disadvantages|mga disbentahe|disbentahe)\s*:?$/u', $prevText) ? 'con'
                    : (preg_match('/^(pros|advantages|mga bentahe|bentahe)\s*:?$/u', $prevText) ? 'pro' : null);
                $groups[] = ['type' => 'list', 'items' => [], 'tone' => $tone];
            }
            $groups[array_key_last($groups)]['items'][] = $m[1];
        } elseif (preg_match('/^\[sub:\s*(.{2,300})\]$/iu', $line, $m)) {
            $groups[] = ['type' => 'sub', 'text' => trim($m[1])];
        } elseif (preg_match('/^\[\/photo(-left)?\]$/iu', $line)) {
            $groups[] = ['type' => 'rowend'];
        } elseif (preg_match('/^\[photo(-left)?(-hover)?:\s*(.{2,80})\]$/iu', $line, $m)) {
            $needle = mb_strtolower(trim($m[3]));
            $asset = collect($photos ?? [])->first(fn ($a) => str_contains(mb_strtolower((string) $a->caption), $needle) || str_contains(mb_strtolower((string) $a->alt), $needle));
            if ($asset) {
                $groups[] = ['type' => 'photo', 'asset' => $asset, 'left' => $m[1] !== '', 'hover' => $m[2] !== ''];
            }
        } elseif ($videos && ($embed = \App\Support\VideoEmbed::fromLine($line))) {
            $groups[] = ['type' => 'video', 'text' => $line] + $embed;
        } else {
            $groups[] = ['type' => 'p', 'text' => $line];
        }
    }
    $split = function (string $s): array {
        return preg_match('/^([^:]{2,40}):(\s+(.*))?$/u', $s, $m) && ! str_contains($m[1], '.')
            ? [$m[1].':', $m[3] ?? '']
            : [null, $s];
    };
    // Electrical codes and standards, highlighted in blog posts (:standards="true").
    $stdPattern = '/\b(IEC(?:\s\d{5}(?:-\d+)*)?|NEC|PEC|NFPA(?:\s\d{1,4})?|BFP|RA\s\d{4,5}|UL\s\d{3,4}[A-Z]?|National Electrical Code|Philippine Electrical Code|Fire Code of the Philippines|Bureau of Fire Protection)\b/u';
    // Which reference a standard's name points to (a list item labelled with it gets that id, e.g. "- NEC: NFPA 70 ...").
    $stdKey = function (string $name): string {
        if (str_starts_with($name, 'IEC')) {
            return $name === 'IEC' ? 'iec' : 'iec-'.strtolower(preg_replace('/\s+/', '-', trim(substr($name, 3))));
        }

        if (preg_match('/^NFPA\s(\d+)$/', $name, $nm) && $nm[1] !== '70') {
            return 'nfpa-'.$nm[1];
        }
        if (preg_match('/^RA\s(\d+)$/', $name, $nm) && $nm[1] !== '9514') {
            return 'ra-'.$nm[1];
        }
        if (preg_match('/^UL\s(\w+)$/', $name, $nm)) {
            return 'ul-'.strtolower($nm[1]);
        }

        return match (true) {
            in_array($name, ['NEC', 'NFPA', 'NFPA 70', 'National Electrical Code'], true) => 'nec',
            in_array($name, ['PEC', 'Philippine Electrical Code'], true) => 'pec',
            default => 'bfp',
        };
    };
    $refIds = [];
    if ($standards) {
        foreach ($groups as $gr) {
            foreach ($gr['type'] === 'list' ? $gr['items'] : [] as $it) {
                if (preg_match('/^([^:]{2,40}):\s/u', $it, $lm) && preg_match($stdPattern, $lm[1], $sm)) {
                    $refIds[$stdKey($sm[1])] ??= true;
                }
            }
        }
    }
    $refTarget = function (string $name) use ($stdKey, $refIds): ?string {
        $k = $stdKey($name);
        if ($k === 'iec') {
            $k = collect(array_keys($refIds))->first(fn ($x) => str_starts_with($x, 'iec-'));
        }

        return $k && isset($refIds[$k]) ? 'ref-'.$k : null;
    };
    $mark = function (string $escaped) use ($standards, $stdPattern, $refTarget): string {
        if (! $standards) {
            return $escaped;
        }

        return preg_replace_callback($stdPattern, function ($m) use ($refTarget) {
            $cls = 'std-ref'.(str_starts_with($m[1], 'IEC') ? ' std-iec' : '');
            $to = $refTarget($m[1]);

            return $to ? '<a href="#'.$to.'" class="'.$cls.'">'.$m[1].'</a>' : '<span class="'.$cls.'">'.$m[1].'</span>';
        }, $escaped);
    };
    $labelHtml = function (?string $l) use ($standards, $stdPattern): ?\Illuminate\Support\HtmlString {
        if ($l === null) {
            return null;
        }
        if ($standards && preg_match($stdPattern, $l, $m)) {
            return new \Illuminate\Support\HtmlString('<strong class="std-ref std-label'.(str_starts_with($m[1], 'IEC') ? ' std-iec' : '').'">'.e($l).'</strong>');
        }

        return new \Illuminate\Support\HtmlString('<strong class="font-semibold text-steel-950">'.e($l).'</strong>');
    };
    $inline = function (string $s) use ($mark): \Illuminate\Support\HtmlString {
        $out = '';
        $pos = 0;
        if (preg_match_all('/\[([^\]\n]{1,120})\]\((https?:\/\/[^\s)]{1,500})\)/u', $s, $ms, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
            foreach ($ms as $m) {
                $out .= $mark(e(substr($s, $pos, $m[0][1] - $pos)));
                $out .= '<a href="'.e($m[2][0]).'" target="_blank" rel="noopener nofollow" class="font-semibold text-steel-900 underline">'.e($m[1][0]).'<span class="sr-only"> (opens in a new tab)</span></a>';
                $pos = $m[0][1] + strlen($m[0][0]);
            }
        }

        return new \Illuminate\Support\HtmlString($out.$mark(e(substr($s, $pos))));
    };
@endphp
@if ($standards)
    @once
        <style>
            .std-ref { font-weight: 700; color: #0b4f8a; background: #e6f0fa; border-radius: .3em; padding: 0 .3em; box-decoration-break: clone; -webkit-box-decoration-break: clone; }
            .std-ref.std-iec { color: #6b3f00; background: #ffedbf; box-shadow: inset 0 0 0 1px #e9b949; }
            .std-label { display: inline; }
            a.std-ref { text-decoration: underline dotted; text-underline-offset: .2em; }
            a.std-ref:hover, a.std-ref:focus-visible { text-decoration-style: solid; }
            li[id^="ref-"] { scroll-margin-top: 7rem; }
            li[id^="ref-"]:target { background: #fff8e1; border-radius: .4rem; }
        </style>
    @endonce
@endif
<div {{ $attributes->merge(['class' => 'space-y-4']) }} style="display: flow-root">
    @php $rowOpen = false; @endphp
    @foreach ($groups as $g)
        @if ($rowOpen && ($g['type'] === 'h' || $g['type'] === 'rowend' || ($g['type'] === 'photo' && ($g['left'] ?? false))))
            {!! '</div></div>' !!}
            @php $rowOpen = false; @endphp
        @endif
        @if ($g['type'] === 'photo' && ($g['left'] ?? false))
            {!! '<div class="ip-row"><div class="ip-row-media">' !!}
        @endif
        @if ($g['type'] === 'sub')
            <p style="margin-top: -.6rem !important; line-height: 1.3; font-size: .95rem; font-style: italic; color: #52606d">{{ $inline($g['text']) }}</p>
        @elseif ($g['type'] === 'rowend')
            {{-- ends a left-photo row; shows nothing --}}
        @elseif ($g['type'] === 'h')
            <{{ $heading }} class="text-2xl font-extrabold text-steel-950" style="padding-top: .75rem; clear: both">{{ $g['text'] }}</{{ $heading }}>
        @elseif ($g['type'] === 'list')
            <ul class="space-y-2">
                @foreach ($g['items'] as $item)
                    @php
                        [$label, $rest] = $split($item);
                        $liId = null;
                        if ($standards && $label && preg_match($stdPattern, $label, $sm) && isset($refIds[$k = $stdKey($sm[1])]) && $refIds[$k] === true) {
                            $liId = 'ref-'.$k;
                            $refIds[$k] = 'used';
                        }
                    @endphp
                    <li @if ($liId) id="{{ $liId }}" @endif class="flex items-start gap-2.5">@if (($g['tone'] ?? null) === 'con')<x-icon name="x" class="mt-1 size-4 shrink-0" style="color: #c0392b" />@elseif (($g['tone'] ?? null) === 'pro')<x-icon name="check" class="mt-1 size-4 shrink-0" style="color: #2f8f5b" />@else<x-icon name="check" class="mt-1 size-4 shrink-0 text-gold-800" />@endif<span>@if ($label){{ $labelHtml($label) }} @endif{{ $inline($rest) }}</span></li>
                @endforeach
            </ul>
        @elseif ($g['type'] === 'photo')
            @once
                <style>
                    .ip-open { display: block; width: 100%; padding: 0; border: 0; background: none; cursor: zoom-in; }
                    .ip-dialog { max-width: none; max-height: none; width: 100%; height: 100%; margin: 0; padding: 1rem; border: 0; background: transparent; }
                    .ip-dialog::backdrop { background: rgb(10 14 20 / .92); }
                    .ip-dialog[open] { display: flex; align-items: center; justify-content: center; }
                    .ip-dialog img { max-width: min(96vw, 110rem); max-height: 88vh; width: auto; height: auto; border-radius: .5rem; background: #fff; }
                    .ip-close { position: fixed; top: 1rem; right: 1rem; display: inline-flex; align-items: center; gap: .4rem; min-height: 2.9rem; padding: 0 1rem; border: 1px solid rgb(255 255 255 / .6); border-radius: 999px; background: rgb(255 255 255 / .12); color: #fff; font-weight: 700; cursor: pointer; }
                    .ip-close:hover, .ip-close:focus-visible { background: rgb(255 255 255 / .25); }
                    /* [photo-left: ...]: the photo in a left column (40%), the text that follows it in the right column, until the next heading or left photo. */
                    .ip-row-text > * + * { margin-top: 1rem; }
                    .ip-left { margin: .25rem 0 1rem !important; }
                    @media (min-width: 40rem) { .ip-row { display: grid; grid-template-columns: 40% minmax(0, 1fr); gap: 1.75rem; align-items: start; } }
                    /* [photo-left-hover: ...] only: the picture pops up large on mouse hover, and closes when the mouse leaves it. The pop-up ignores the mouse, so the pointer stays on the picture underneath. */
                    .ip-hover { position: fixed; inset: 0; z-index: 70; display: flex; align-items: center; justify-content: center; padding: 2vh 2vw; background: rgb(15 20 28 / .55); pointer-events: none; opacity: 0; visibility: hidden; transition: opacity .15s ease, visibility 0s linear .15s; }
                    .ip-hover.is-on { opacity: 1; visibility: visible; transition: opacity .15s ease; }
                    .ip-hover img { max-width: min(92vw, 100rem); max-height: 90vh; width: auto; height: auto; border-radius: .5rem; background: #fff; box-shadow: 0 20px 60px rgb(0 0 0 / .45); }
                </style>
                <script>
                    (() => {
                        if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
                        let pop, timer;
                        const hide = () => { clearTimeout(timer); pop && pop.classList.remove('is-on'); };
                        document.addEventListener('mouseover', (e) => {
                            const btn = e.target.closest && e.target.closest('.ip-zoom');
                            if (!btn || btn.contains(e.relatedTarget)) return;
                            const src = btn.nextElementSibling && btn.nextElementSibling.querySelector('img');
                            if (!src) return;
                            if (!pop) { pop = document.createElement('div'); pop.className = 'ip-hover'; pop.setAttribute('aria-hidden', 'true'); pop.appendChild(document.createElement('img')); document.body.appendChild(pop); }
                            clearTimeout(timer);
                            timer = setTimeout(() => { const img = pop.firstChild; img.src = src.currentSrc || src.src; img.alt = ''; pop.classList.add('is-on'); }, 200);
                        });
                        document.addEventListener('mouseout', (e) => {
                            const btn = e.target.closest && e.target.closest('.ip-zoom');
                            if (btn && !btn.contains(e.relatedTarget)) hide();
                        });
                        document.addEventListener('click', (e) => { if (e.target.closest && e.target.closest('.ip-open')) hide(); }, true);
                        addEventListener('scroll', hide, { passive: true });
                    })();
                </script>
            @endonce
            <figure @class(['ip-left' => $g['left'] ?? false]) style="margin: 1.5rem 0; width: 100%">
                <button type="button" @class(['ip-open', 'ip-zoom' => $g['hover'] ?? false]) aria-label="Open the picture full size" onclick="this.nextElementSibling.showModal()">
                    <x-media-image :asset="$g['asset']" :admin="$admin" sizes="(min-width: 1024px) 760px, 100vw" fit="contain" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white" style="height: auto" />
                </button>
                <dialog class="ip-dialog" aria-label="{{ $g['asset']->alt }}" onclick="if (event.target === this) this.close()">
                    <img src="{{ $g['asset']->url($g['asset']->bestWidth(2400), $admin) }}" alt="{{ $g['asset']->alt }}" loading="lazy" />
                    <button type="button" class="ip-close" onclick="this.closest('dialog').close()"><span aria-hidden="true">✕</span> Close</button>
                </dialog>
                @if ($g['asset']->caption)<figcaption class="mt-2 text-center text-sm text-steel-600">{{ $g['asset']->caption }}</figcaption>@endif
            </figure>
        @elseif ($g['type'] === 'video')
            <figure style="margin: 1.5rem auto; max-width: {{ $g['vertical'] ? '22rem' : '100%' }}">
                <div style="position: relative; width: 100%; padding-top: {{ $g['vertical'] ? '177.78%' : '56.25%' }}; border-radius: .75rem; overflow: hidden; background: #1f2733">
                    <iframe src="{{ $g['src'] }}" title="{{ $g['title'] }}" loading="lazy" allowfullscreen
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                        style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0"></iframe>
                </div>
                <figcaption style="margin-top: .5rem; text-align: center">{{ $inline($g['text']) }}</figcaption>
            </figure>
        @else
            @php [$label, $rest] = $split($g['text']); @endphp
            <p>@if ($label){{ $labelHtml($label) }} @endif{{ $inline($rest) }}</p>
        @endif
        @if ($g['type'] === 'photo' && ($g['left'] ?? false))
            {!! '</div><div class="ip-row-text">' !!}
            @php $rowOpen = true; @endphp
        @endif
    @endforeach
    @if ($rowOpen)
        {!! '</div></div>' !!}
    @endif
</div>
