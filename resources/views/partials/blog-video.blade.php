{{-- A video player (Facebook reel/video or YouTube) for a blog post; $video comes from App\\Support\\VideoEmbed. --}}
<figure style="margin: 1.5rem auto; max-width: {{ $video['vertical'] ? '22rem' : '100%' }}">
    <div style="position: relative; width: 100%; padding-top: {{ $video['vertical'] ? '177.78%' : '56.25%' }}; border-radius: .75rem; overflow: hidden; background: #1f2733">
        <iframe src="{{ $video['src'] }}" title="{{ $video['title'] }}" loading="lazy" allowfullscreen
            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
            style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0"></iframe>
    </div>
    <figcaption style="margin-top: .5rem; text-align: center"><x-paragraphs :text="$video['line']" /></figcaption>
</figure>
