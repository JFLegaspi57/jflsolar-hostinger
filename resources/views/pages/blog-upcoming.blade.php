{{-- A scheduled blog post opened before its date: only the title and the planned date, never the post itself. --}}
@php
    use App\Support\Ui;
    $title = $tagalog ? ($tl['title'] ?? $post->title) : $post->title;
    $date = $tagalog ? \App\Support\Blog::dateTl($post) : \App\Support\Blog::date($post);
    $path = '/blog/'.$post->slug.($tagalog ? '/tagalog' : '');
    // A very short teaser: the excerpt cut to about 25 words.
    $teaser = \Illuminate\Support\Str::words(trim((string) ($tagalog ? ($tl['excerpt'] ?? '') : $post->excerpt)), 25, '…');
@endphp
<x-site-layout :title="$title" :path="$path" :noindex="true" :reviews-above-footer="false" :lang="$tagalog ? 'fil' : 'en-PH'">
    <x-container class="py-16 sm:py-24">
        <div class="mx-auto w-full max-w-2xl overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white text-center">
            @if ($post->cover)
                <x-media-image :asset="$post->cover" sizes="(min-width: 672px) 672px, 100vw" class="block h-auto w-full" style="aspect-ratio: 16 / 9; object-fit: cover; object-position: {{ \App\Support\Blog::focus($post->cover) }}" />
            @endif
            <div class="p-6 sm:p-10">
            <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $tagalog ? 'Malapit na' : 'Coming soon' }}</p>
            <h1 class="mt-2 text-2xl font-extrabold text-steel-950 sm:text-3xl">{{ $title }}</h1>
            @if ($teaser !== '')
                <p class="mt-4 text-lg text-steel-800">{{ $teaser }}</p>
            @endif
            <p class="mt-6 inline-block rounded-full bg-gold-50 px-4 py-1.5 font-semibold text-gold-800">{{ $tagalog ? 'Malapit na: ilalathala sa' : 'Coming soon: to be published on' }} {{ $date }}</p>
            <div class="mt-8 flex flex-col justify-center gap-2 sm:flex-row">
                <a href="/blog" class="{{ Ui::button('primary', 'lg') }}">{{ $tagalog ? 'Basahin ang ibang post' : 'Read other posts' }}</a>
            </div>
            </div>
        </div>
    </x-container>
</x-site-layout>
