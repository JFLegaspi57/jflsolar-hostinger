@props(['text', 'heading' => 'h2', 'videos' => false, 'photos' => null, 'admin' => false])
{{-- Plain-text body → paragraphs. No HTML is rendered.
     Each line is its own paragraph. Lines starting with "*", "-" or "•" become a ticked list.
     A line starting with "## " becomes a section heading (h2; pass heading="h3" when the page already uses h2).
     A short label before a colon ("Our Promise: ...") is shown in bold.
     [link text](https://example.com) becomes a link that opens in a new tab (http/https only; everything else stays escaped).
     With :videos="true" (blog posts), a line that is only a link to a Facebook video/reel or a YouTube video
     (an emoji in front is fine) also shows the video player above the link.
     With :photos (a blog post's photos), a line "[photo: words]" shows the post's photo whose caption or alt text
     contains those words, right there in the text (the line is hidden when no photo matches). --}}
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
        } elseif (preg_match('/^\[photo:\s*(.{2,80})\]$/iu', $line, $m)) {
            $needle = mb_strtolower(trim($m[1]));
            $asset = collect($photos ?? [])->first(fn ($a) => str_contains(mb_strtolower((string) $a->caption), $needle) || str_contains(mb_strtolower((string) $a->alt), $needle));
            if ($asset) {
                $groups[] = ['type' => 'photo', 'asset' => $asset];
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
    $inline = function (string $s): \Illuminate\Support\HtmlString {
        $out = '';
        $pos = 0;
        if (preg_match_all('/\[([^\]\n]{1,120})\]\((https?:\/\/[^\s)]{1,500})\)/u', $s, $ms, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
            foreach ($ms as $m) {
                $out .= e(substr($s, $pos, $m[0][1] - $pos));
                $out .= '<a href="'.e($m[2][0]).'" target="_blank" rel="noopener nofollow" class="font-semibold text-steel-900 underline">'.e($m[1][0]).'<span class="sr-only"> (opens in a new tab)</span></a>';
                $pos = $m[0][1] + strlen($m[0][0]);
            }
        }

        return new \Illuminate\Support\HtmlString($out.e(substr($s, $pos)));
    };
@endphp
<div {{ $attributes->merge(['class' => 'space-y-4']) }}>
    @foreach ($groups as $g)
        @if ($g['type'] === 'h')
            <{{ $heading }} class="text-2xl font-extrabold text-steel-950" style="padding-top: .75rem">{{ $g['text'] }}</{{ $heading }}>
        @elseif ($g['type'] === 'list')
            <ul class="space-y-2">
                @foreach ($g['items'] as $item)
                    @php [$label, $rest] = $split($item); @endphp
                    <li class="flex items-start gap-2.5"><x-icon name="check" class="mt-1 size-4 shrink-0 text-gold-800" /><span>@if ($label)<strong class="font-semibold text-steel-950">{{ $label }}</strong> @endif{{ $inline($rest) }}</span></li>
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
                </style>
            @endonce
            <figure style="margin: 1.5rem 0; width: 100%">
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
            <p>@if ($label)<strong class="font-semibold text-steel-950">{{ $label }}</strong> @endif{{ $inline($rest) }}</p>
        @endif
    @endforeach
</div>
