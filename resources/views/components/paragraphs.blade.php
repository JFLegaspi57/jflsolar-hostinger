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
                $groups[] = ['type' => 'list', 'items' => []];
            }
            $groups[array_key_last($groups)]['items'][] = $m[1];
        } elseif (preg_match('/^\[photo(-left)?:\s*(.{2,80})\]$/iu', $line, $m)) {
            $needle = mb_strtolower(trim($m[2]));
            $asset = collect($photos ?? [])->first(fn ($a) => str_contains(mb_strtolower((string) $a->caption), $needle) || str_contains(mb_strtolower((string) $a->alt), $needle));
            if ($asset) {
                $groups[] = ['type' => 'photo', 'asset' => $asset, 'left' => $m[1] !== ''];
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
    $stdPattern = '/\b(IEC(?:\s\d{5}(?:-\d+)*)?|NEC|PEC|NFPA|BFP|RA\s9514|National Electrical Code|Philippine Electrical Code|Fire Code of the Philippines|Bureau of Fire Protection)\b/u';
    $mark = function (string $escaped) use ($standards, $stdPattern): string {
        if (! $standards) {
            return $escaped;
        }

        return preg_replace_callback($stdPattern, fn ($m) => '<span class="std-ref'.(str_starts_with($m[1], 'IEC') ? ' std-iec' : '').'">'.$m[1].'</span>', $escaped);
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
        </style>
    @endonce
@endif
<div {{ $attributes->merge(['class' => 'space-y-4']) }} style="display: flow-root">
    @foreach ($groups as $g)
        @if ($g['type'] === 'h')
            <{{ $heading }} class="text-2xl font-extrabold text-steel-950" style="padding-top: .75rem; clear: both">{{ $g['text'] }}</{{ $heading }}>
        @elseif ($g['type'] === 'list')
            <ul class="space-y-2">
                @foreach ($g['items'] as $item)
                    @php [$label, $rest] = $split($item); @endphp
                    <li class="flex items-start gap-2.5"><x-icon name="check" class="mt-1 size-4 shrink-0 text-gold-800" /><span>@if ($label){{ $labelHtml($label) }} @endif{{ $inline($rest) }}</span></li>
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
                    @media (min-width: 40rem) { .ip-left { float: left; width: 40% !important; margin: .25rem 1.75rem 1rem 0 !important; } }
                </style>
            @endonce
            <figure @class(['ip-left' => $g['left'] ?? false]) style="margin: 1.5rem 0; width: 100%">
                <button type="button" class="ip-open" aria-label="Open the picture full size" onclick="this.nextElementSibling.showModal()">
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
    @endforeach
</div>
