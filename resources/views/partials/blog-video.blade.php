{{-- A video player (Facebook reel/video or YouTube) for a blog post; $video comes from App\\Support\\VideoEmbed. --}}
<figure style="margin: 1.5rem auto; max-width: {{ $video['vertical'] ? '22rem' : '100%' }}">
    <div style="position: relative; width: 100%; padding-top: {{ $video['vertical'] ? '177.78%' : '56.25%' }}; border-radius: .75rem; overflow: hidden; background: #1f2733">
        <iframe src="{{ $video['src'] }}" title="{{ $video['title'] }}" loading="lazy" allowfullscreen
            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
            style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0"></iframe>
    </div>
    @php
        // Viewers see the video's title only, never its web address.
        $capLine = trim((string) $video['line']);
        if (preg_match('~^\[(.+)\]\(\s*https?://[^)\s]+\s*\)$~u', $capLine, $capM)) {
            $capText = trim($capM[1]); $capPlain = true;
        } elseif (preg_match('~^<?https?://\S+>?$~u', $capLine)) {
            $capText = ''; $capPlain = true;
        } else {
            $capText = $capLine; $capPlain = false;
        }
    @endphp
    @if ($capText !== '')
        <figcaption style="margin-top: .5rem; text-align: center">@if ($capPlain)<p class="text-sm text-steel-600">{{ $capText }}</p>@else<x-paragraphs :text="$capText" />@endif</figcaption>
    @endif
</figure>
